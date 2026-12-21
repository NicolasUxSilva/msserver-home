# Medição: eventos, consentimento e mapeamento no GTM

## 1. Estado

- **Desligado por padrão.** Sem `PUBLIC_TRACKING=true` no build, nenhuma ferramenta de medição é incluída e nenhum aviso de cookies aparece. É o caso dos previews e dos testes.
- **Os eventos existem sempre.** O site registra os eventos no `dataLayer` do navegador, mas eles só saem do navegador se o GTM ou o gtag.js forem carregados. Isso exige `PUBLIC_TRACKING=true` **e** o consentimento da pessoa na categoria da ferramenta.
- **Ligar depende de autorização.** A MSSERVER precisa autorizar e fazer o mapeamento do GTM (seção 4). O texto da política e a classificação das ferramentas dependem do jurídico (`docs/PRIVACIDADE.md`).
- **Nada foi ligado em produção nem enviado a nenhuma conta.**

## 2. Ferramentas e consentimento

As ferramentas são as mesmas instaladas hoje na home do WordPress. Os IDs ficam em `src/config/site.ts` (`TRACKING`).

| Ferramenta | ID | Categoria (proposta) | Carrega quando |
| --- | --- | --- | --- |
| Google Tag Manager | `GTM-KTDRRP3` | Análise | A pessoa aceita "Análise" |
| Microsoft Clarity | `hfpiyea4bu` | Análise | A pessoa aceita "Análise" |
| Google Ads (gtag.js) | `AW-715484072` | Publicidade (`marketing`) | A pessoa aceita "Publicidade" |
| Meta Pixel | `4553103271463659` | Publicidade (`marketing`) | A pessoa aceita "Publicidade" |
| RD Station (loader) | `df434ab1-…-loader.js` | Publicidade (`marketing`) | A pessoa aceita "Publicidade" |

Como o consentimento funciona (`src/scripts/consent.ts` e `src/components/CookieConsent.astro`):

- **Consent Mode v2.** Antes de qualquer script, o site define `ad_storage`, `ad_user_data`, `ad_personalization` e `analytics_storage` como `denied`. A escolha da pessoa atualiza esses valores (`gtag('consent', 'update', …)`).
- **Escolha guardada.** Fica em `localStorage` (`msserver:consent`), com a versão em `CONSENT.version`. Mudar a versão pede a escolha de novo a todos os visitantes.
- **Botões.** O aviso oferece "Aceitar todos", "Só os necessários" e "Personalizar". O link "Preferências de cookies", no rodapé, reabre o painel com a escolha atual.
- **Retirar o consentimento** recarrega a página para descarregar as ferramentas já carregadas.
- **Cobertura dos testes** (`tests/e2e/rastreamento.spec.ts`):
  - nenhuma ferramenta carrega antes da escolha;
  - "Só os necessários" mantém tudo desligado, mesmo depois de recarregar;
  - aceitar só "Análise" carrega apenas o GTM e o Clarity;
  - "Aceitar todos" carrega as cinco.

> **Atenção, GTM.** Hoje o GTM é carregado em "Análise". Se o contêiner disparar tags de marketing (Ads, Meta etc.), elas precisam respeitar o Consent Mode, com as tags configuradas para exigir `ad_storage`. Isso deve ser conferido no próprio GTM antes de ligar (seção 4).

## 3. Eventos do site

### 3.1 Comércio (padrão GA4)

Cada evento envia `{ event, ecommerce: { currency: 'BRL', value, items: [...] } }`, precedido de `{ ecommerce: null }`, como o GA4 recomenda. Cada item tem:
- `item_id`: id do produto no WooCommerce; nas variações, o do produto pai;
- `variation_id`;
- `item_name`;
- `item_brand`: Dell, HP ou IBM, quando a categoria existe;
- `item_variant`: a opção escolhida, por exemplo "32GB";
- `price`;
- `quantity`.

| Evento | Quando | Onde (código) | Parâmetros extras |
| --- | --- | --- | --- |
| `view_item` | Ao abrir a página de um produto (uma vez) | `src/scripts/product.ts` | — |
| `add_to_cart` | A Store API confirmou a adição: pela página do produto, pelo link do catálogo (`/carrinho/?add-to-cart=`) ou pelo aumento de quantidade no carrinho | `product.ts`, `cart.ts` | `location`: `produto`, `catalogo`, `carrinho` |
| `remove_from_cart` | Remoção ou redução de quantidade confirmada | `cart.ts` | `location`: `carrinho` |
| `view_cart` | Ao abrir o carrinho com itens (uma vez) | `cart.ts` | — |
| `begin_checkout` | Ao abrir a finalização de orçamento com itens (uma vez) | `src/scripts/finalizacao.ts` | — |
| `generate_lead` | Pedido de orçamento enviado pelo WhatsApp, a partir da finalização (dados conferidos) ou do botão "Orçamento pelo WhatsApp" do carrinho | `finalizacao.ts`, `cart.ts` | `form`: `finalizacao-orcamento` ou `carrinho`; `method`: `whatsapp` |

`view_item` e `add_to_cart` **também** saem no formato do plugin Google Listings & Ads do WordPress, se o gtag.js estiver carregado (consentimento de publicidade). O formato é:
- `gtag('event', …, { send_to: 'GLA', ecomm_pagetype, value, items })`;
- itens com `id: 'gla_<id da variação ou do produto>'`, `google_business_vertical: 'retail'`, `name` e `category`.

Assim, o remarketing e o Merchant Center continuam recebendo os mesmos dados que recebem hoje.

### 3.2 Leads de formulário

| Evento | Quando | Parâmetros |
| --- | --- | --- |
| `generate_lead` | O WordPress confirmou o envio do formulário (resposta de sucesso do `admin-ajax.php`). Nunca dispara no clique, só com a confirmação. | `form`: `orcamento`, `solucao` ou `nuvem-privada`; `form_id` (o do widget do Elementor); `method`: `formulario` |
| `quote_step`, `quote_submit`, `quote_submit_error` | Etapas, envio e falha do formulário de Orçamento | `step`, `form_id`, `reason` |
| `quote_validation_error` | Dados incompletos na finalização de orçamento | `fields` (quantidade de campos com erro) |
| `solution_form_submit`, `solution_form_error`, `solution_form_invalid` | Formulários das soluções e configurador da Nuvem Privada | `form_id`, `reason`, `fields` |

### 3.3 Cliques e buscas

| Evento | Quando | Parâmetros |
| --- | --- | --- |
| `contact_whatsapp_click` | Qualquer botão de WhatsApp: flutuante, rodapé, cases, soluções, produto sem preço, loja indisponível | `location`: o lugar do botão |
| `cart_checkout_click` | "Avançar para o orçamento", no carrinho | `location` |
| `catalog_product_click` | Card de produto no catálogo | `location` |
| `hero_click`, `cta_click`, `app_click`, `app_store_click`, `social_click`, `share_click` | Banners, chamadas, aplicativo, redes sociais e compartilhamento | `location` |
| `search_submit` | Busca do cabeçalho enviada | `from`: `cabecalho` |
| `search_suggestion_click` | Escolha de uma sugestão da busca do cabeçalho | `target`: o nome do produto ou da categoria escolhida |
| `catalog_search`, `catalog_sort` | Busca e ordenação no catálogo | `listing`, `results`, `orderby` |
| `blog_search` | Busca nos artigos | — |

### 3.4 Landings de Servidores Físicos e Soluções Cloud

As landings integradas (`docs/LANDINGS.md`) mantêm os eventos dos repositórios delas. Não há mais o GTM próprio de cada landing: os eventos vão para o mesmo `dataLayer` e só saem do navegador nas condições da seção 1.

| Evento | Quando | Parâmetros |
| --- | --- | --- |
| `contact_whatsapp_click` | Qualquer CTA de WhatsApp das landings: hero, modelos, processo, dúvidas, chamada final, botão flutuante e envio do simulador | `location` (ex.: `hero`, `modelo-servidor-dell-r740`, `processo`, `simulador-envio`) |
| `cta_click` | CTAs que abrem o simulador de Cloud (hero, desafios, soluções, chamada final) | `location` |
| `simulation_start` | Primeira interação com o simulador de Cloud | `entry` (por onde entrou) |
| `simulation_step_complete` | Cada etapa concluída do simulador (uma vez por etapa) | `step_id` |
| `simulation_complete` | Simulação completa (uma vez) | `cloud_model` |
| `simulation_summary_copy` | "Copiar resumo" no simulador | `ok` |

Nenhum desses eventos é uma conversão confirmada: o envio pelo WhatsApp é feito pela própria pessoa no aplicativo. Para o Google Ads, a decisão sobre contar ou não `contact_whatsapp_click` está na seção 4.

**Regras:**
- Nenhum evento leva nome, e-mail, telefone ou texto digitado (nem o termo buscado).
- Nenhuma conversão é disparada sem a ação real: o envio confirmado pelo servidor, ou o envio ao WhatsApp depois da conferência dos dados.
- Os testes conferem que cada evento sai uma única vez por ação.

## 4. Mapeamento no GTM (a fazer pela MSSERVER)

> **O que já funciona sem mexer no GTM.** O contêiner publicado hoje (seção 6) conta as conversões do Google Ads com os eventos "Click to Chat" (WhatsApp flutuante) e "Leadster-Novo-Lead" (Leadster). O site novo manda os dois, no mesmo formato do WordPress. Por isso, as mesmas conversões continuam contando, sem alteração no contêiner. O mapeamento abaixo serve para aproveitar os eventos novos do site (comércio e formulários).

O painel do contêiner `GTM-KTDRRP3` não é acessível daqui; só a versão publicada, que todo visitante carrega (seção 6). Antes de ligar o rastreamento, um responsável pelo GTM deve:

1. **GA4.** Criar ou conferir a tag de configuração do GA4 e uma tag de evento GA4 que use os eventos `view_item`, `add_to_cart`, `remove_from_cart`, `view_cart`, `begin_checkout` e `generate_lead`, com "Enviar dados de comércio eletrônico", origem `dataLayer`.
2. **Google Ads, conversões.** O WordPress tem hoje três funções `gtag_report_conversion`, no HTML publicado, com estes rótulos da conta `AW-715484072`:
   - `AW-715484072/G0gwCJWtl70YEKjXldUC`
   - `AW-715484072/KerECNflyo0DEKjXldUC`
   - `AW-715484072/zp8DCOuG0fMCEKjXldUC`

   Essas funções estão no HTML, mas nada no WordPress as chama (conferido em 21/12/2026: nem o HTML das páginas, nem os scripts do tema e dos plugins, nem o Click to Chat, que só chamaria com a opção "ads" ligada). As conversões que contam hoje vêm do GTM, com outros rótulos (seção 6). A associação mais provável dos três rótulos acima, pelo lugar onde aparecem, é Orçamento, Leadster e WhatsApp, respectivamente. **Confirme no Google Ads** (Metas → Conversões) qual ação cada rótulo representa. Depois, crie no GTM:
   - Conversão de **orçamento/lead**: acionador `generate_lead`, com valor `{{ecommerce.value}}` quando existir.
   - Conversão de **WhatsApp**: decidir se conta só o pedido de orçamento enviado (`generate_lead` com `method = whatsapp`, recomendado) ou também cada clique em `contact_whatsapp_click`. Contar os cliques infla as conversões.
   - **Leadster:** o agente do Leadster está no site novo desde 30/11/2026, com o mesmo código do WordPress (`src/scripts/leadster.ts`). Quando um contato termina a conversa, o script do Leadster avisa no `dataLayer` com o evento `new_lead` (a configuração do agente no painel do Leadster tem ainda os nomes `Leadster`/`Lead` para o Google e `Leadster-Novo-Lead` para a Meta). Para contar essa conversão no Google Ads, crie no GTM um acionador do evento `new_lead` com a tag de conversão do rótulo do Leadster. O script do Leadster também carrega o Google Analytics da própria Leadster, sem depender do consentimento (`docs/PRIVACIDADE.md`, ponto 6).
3. **Remarketing dinâmico:** já atendido pelos eventos `GLA`. Se o GTM tiver uma tag de remarketing própria, use os eventos GA4 para não duplicar.
4. **Consent Mode:** confira, em cada tag de marketing, "Configurações de consentimento → Exigir consentimento adicional: `ad_storage`".
5. **Teste no modo de visualização do GTM,** sem gerar conversão real (seção 5).

## 5. Como validar sem gerar dados reais

1. Num build de homologação com `PUBLIC_TRACKING=true` e `PUBLIC_NOINDEX=true`, abra o site com o **modo de visualização do GTM** (Tag Assistant).
2. Percorra o fluxo **produto → carrinho → finalização**. Confira a sequência `view_item` → `add_to_cart` → `view_cart` → `begin_checkout`.
3. **Não** envie pedido pelo WhatsApp nem formulário com dados reais. Para conferir `generate_lead`, use o ambiente de homologação com o WordPress de homologação, ou o teste automático (`tests/e2e/rastreamento.spec.ts`, `finalizacao.spec.ts`), que simula o servidor.
4. No Google Ads, filtre as conversões de teste pelo modo de visualização, ou use um rótulo de teste.

## 6. O que o contêiner `GTM-KTDRRP3` faz hoje

Lido em 21/12/2026 na versão publicada (versão 8, `https://www.googletagmanager.com/gtm.js?id=GTM-KTDRRP3`, o mesmo arquivo que todo visitante carrega). O painel do GTM não foi acessado.

| Quando | O que dispara | No site novo |
| --- | --- | --- |
| Toda página (`gtm.js`) | GA4 `G-DB1XW72S9T` (visualizações de página), vinculador de conversões, remarketing do Google Ads (`715484072`), Meta Pixel `301228099052294` (PageView, por modelo do GTM), o script do Leadster (tag HTML) e os ouvintes de cliques, rolagem, vídeo e erros | Igual, depois do consentimento de "Análise" (o GTM inteiro carrega nessa categoria; ver o aviso da seção 2) |
| Evento `Click to Chat` | **Conversão do Google Ads** `z674COuki-UYEKjXldUC`, GA4 `ClickWhatsapp` e Meta `Lead` | **Igual.** No WordPress, quem manda é o plugin Click to Chat, no clique do WhatsApp flutuante. No site novo, o WhatsApp flutuante manda o mesmo evento, no mesmo formato (`trackClickToChat`, em `src/scripts/analytics.ts`). Isso vale nas páginas que hoje têm o plugin, inclusive Soluções Cloud, e não em Servidores Físicos, que não tem. Ele também manda o `gtag('event', 'chat: …')` e o `fbq('trackCustom', 'Click to Chat by HoliThemes')` do plugin. Os outros botões de WhatsApp continuam só com `contact_whatsapp_click`, como no WordPress. Teste: `tests/e2e/rastreamento.spec.ts`. |
| Evento `Leadster-Novo-Lead` | **Conversão do Google Ads** `vzTKCK-Cje0YEKjXldUC`, GA4 `leadster_lead` e Meta `Lead` | **Igual:** quem manda é o script do Leadster, o mesmo nos dois sites |
| Evento `form_submit` | **Conversão do Google Ads** `8DUBCLDyg-UYEKjXldUC`, GA4 `EnvioFormulario` e Meta `Lead` | **Não dispara hoje nem no site novo.** Nada no WordPress manda esse evento: nem as páginas, nem os 24 scripts de `/orcamento/`, nem o RD Station ou o Leadster. Contar os formulários (`generate_lead`) seria uma conversão nova, a decidir com quem cuida das campanhas (seção 4). |
| Cliques em links do Facebook, Instagram, Waze e `mailto:` | GA4 `Click_Facebook`, `Click_Instagram`, `Click_Waze`, `click_email` | Iguais onde os links existem (rodapé) |
| Clique em `#infochat_byline` (Leadster) | GA4 `Click_Chat` | Igual (o agente é o mesmo) |
| Rolagem, vídeo do YouTube, erro de JavaScript, 1 minuto na home | GA4 `Scroll`, evento de vídeo, `js_error`, `timer_1min` | Iguais. Exceção possível: o vídeo da home só vira player no clique, e o ouvinte de vídeo do GTM pode não ver um player criado depois do carregamento. Confira no modo de visualização. |

