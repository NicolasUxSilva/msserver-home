# Política de privacidade e consentimento de cookies

## 1. O que está pronto e o que depende de aprovação

| Item | Estado |
| --- | --- |
| Página `/politica-de-privacidade/` | **Estrutura pronta.** As seções têm títulos, mas o conteúdo está marcado como pendente (`[Conteúdo jurídico pendente de aprovação]`). A página mostra um aviso de "em preparação" e sai com `noindex`. Não afirma conformidade com a LGPD. |
| Texto jurídico | **Pendente.** Precisa ser redigido ou aprovado pelo jurídico da MSSERVER. Nenhum texto foi inventado. |
| Inventário técnico das tecnologias | **Pronto** (`TECHNOLOGIES` em `src/data/privacidade.ts`). São fatos da implementação, exibidos na seção "Cookies", para orientar a redação. |
| Aviso de cookies | **Pronto, aparece só com `PUBLIC_TRACKING=true`.** Sem rastreamento, o site só usa armazenamento necessário e não mostra aviso. |
| Link nos formulários | **Pronto** ("Consulte a Política de privacidade") no Orçamento, nos formulários das soluções, no configurador da Nuvem Privada e na finalização. |
| Link no rodapé | **Pronto**, junto com "Preferências de cookies", que só aparece com rastreamento. |

## 2. Como publicar o texto aprovado

1. Em `src/data/privacidade.ts`, preencha o `body` de cada seção (HTML simples: `<p>`, `<ul>`, `<a>`).
   - As seções seguem a estrutura usual: controlador, dados coletados, finalidades, bases legais, compartilhamento, cookies, direitos do titular, retenção, segurança, encarregado e alterações.
   - Seções podem ser renomeadas, incluídas ou removidas conforme o texto aprovado.
2. Preencha `updatedAt` com a data da versão aprovada e mude `approved` para `true`.
3. Com `approved: true`, a página:
   - deixa de mostrar o aviso de "em preparação";
   - mostra a data da versão;
   - passa a ser indexável.
4. Revise os textos do aviso de cookies (`CONSENT_TEXT`), que também dependem de aprovação.
5. Rode `npm run build` e `npm run test:e2e`.
   - O teste "política de privacidade" confere a estrutura.
   - Com `approved: true`, ajuste nesse teste a expectativa de `noindex`.

Hoje o WordPress não tem página nesse endereço: `/politica-de-privacidade/` respondeu 404 em 17/11/2026. O endereço passa a ser servido pelo site novo (`docs/ROTEAMENTO.md`).

## 3. Consentimento: o que o site faz

- **Antes da escolha, nada de rastreamento.** Só o armazenamento necessário funciona: o cookie do carrinho do WooCommerce, o `localStorage` e o `sessionStorage` do próprio site, e o login do suporte.
- **Consent Mode v2** com todos os sinais em `denied` até a escolha (`docs/TRACKING.md`).
- **Categorias:**
  - **Necessários:** sempre ativos.
  - **Análise:** GTM e Clarity.
  - **Publicidade:** Google Ads, Meta Pixel e RD Station.

  - **Fora do aviso, como no WordPress:** o agente de atendimento do Leadster (ponto 6 abaixo).

  A classificação é uma **proposta técnica**. A final depende do jurídico. Para mudar, edite `CONSENT.categories` em `src/config/site.ts` e incremente `CONSENT.version`: todos os visitantes escolhem de novo.
- **Recusar é tão fácil quanto aceitar.** "Só os necessários" fica na primeira camada do aviso, ao lado de "Aceitar todos" e com o mesmo tamanho. "Aceitar todos" tem a cor de destaque; se o jurídico pedir o mesmo destaque visual para os dois, troque a classe em `src/components/CookieConsent.astro`.
- **A escolha pode ser revista** pelo link "Preferências de cookies", no rodapé. Retirar um consentimento recarrega a página, para descarregar as ferramentas.
- **Vídeos do YouTube:**
  - nas soluções, só carregam quando a pessoa clica para assistir (capa estática antes do clique);
  - na home, o player carrega quando a seção se aproxima da tela, como no WordPress hoje (`src/components/VideoSection.astro`);
  - nos artigos do blog, os vídeos incorporados no WordPress continuam como `iframe` do YouTube (carregamento preguiçoso), como no site atual. Se o jurídico pedir, troque para `youtube-nocookie.com` ou para capa com clique (`src/lib/post-html.ts`).

## 4. Pontos de atenção para o jurídico e para o marketing

1. **Landings de Soluções Cloud e Servidores Físicos.** Desde 18/11/2026 são páginas do site (`docs/LANDINGS.md`) e seguem o mesmo consentimento: o GTM próprio delas saiu, e as ferramentas só carregam com `PUBLIC_TRACKING=true` e a escolha da pessoa. A versão de Servidores Físicos que está no ar hoje, pelo plugin do WordPress, carrega Meta Pixel, Clarity, Google Ads e GTM sem consentimento; isso termina quando o roteamento passar a servir a página do site.
2. **Páginas que continuam no WordPress.** Continuam com os scripts atuais, sem gestor de consentimento. Isso inclui as páginas de suporte, mesmo com a identidade nova: a medição delas é a que o WordPress imprime hoje. O mesmo aviso precisa ser instalado no WordPress (plugin de consentimento ou o mesmo script), para que o domínio inteiro tenha uma política só.
3. **RD Station.** Carrega com o consentimento de publicidade. O convite "Quer receber a Melhor Proposta…" que aparece no celular não é dele: é do agente do Leadster (ponto 6).
4. **Formulários.** Os dados enviados vão para o WordPress (Elementor). Quem recebe, por quanto tempo os dados ficam guardados e as integrações (e-mail, RD Station) estão configurados no WordPress e devem constar da política.
5. **Finalização pelo WhatsApp.** Os dados de contato digitados ficam na sessão do navegador (`sessionStorage`) até a aba ser fechada, e vão na mensagem do WhatsApp que a própria pessoa envia. O site não grava esses dados em servidor.
6. **Agente de atendimento do Leadster.** Mantido a pedido da MSSERVER, com o mesmo script e a mesma conta do WordPress (`docs/PRESERVACAO.md`, "Agente de atendimento"). Como no WordPress hoje, ele carrega em **toda visita, sem depender do aviso de cookies**. Conferido em 30/11/2026 no site atual, sem interagir com a conversa:
   - em todas as páginas, no computador e no celular, o script do Leadster carrega o **Google Analytics da própria Leadster** (`G-43W2WYML5H`) e guarda um identificador no navegador (`neuroleadUser`, no `localStorage`);
   - com um `gclid` no endereço (anúncio do Google), o script grava o cookie `_gcl_aw` (90 dias);
   - os dados digitados na conversa vão para o Leadster;
   - o contato novo é avisado no `dataLayer` (evento `new_lead`); ele só chega às contas da MSSERVER pelo GTM, que no site novo depende do rastreamento ligado e do consentimento.

   **Para o jurídico decidir:** se o agente pode continuar fora do aviso de cookies (atendimento pedido pela pessoa) ou se deve esperar o consentimento. O Leadster tem uma opção para não carregar o Google Analytics dele (`window.disableLeadsterGa4 = true` antes do script, em `src/scripts/leadster.ts`); ela muda as métricas do painel do Leadster e por isso não foi ligada. A política deve citar o Leadster (o inventário técnico em `src/data/privacidade.ts` já cita).
