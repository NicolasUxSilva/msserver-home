# Publicar o site novo pelo WordPress (plugin "MSSERVER — Site novo")

O plugin `msserver-site-novo` leva o site novo inteiro para dentro do WordPress de msserver.com.br, **sem mexer no servidor (nginx)**.

- **Prévia primeiro:** só você ou quem recebeu o link de prévia vê o site novo.
- **Depois, publicar:** todos passam a ver o site novo.
- **Voltar ao site original:** um clique, na hora.
- **Nada é apagado ou alterado no WordPress:** páginas, produtos, pedidos e configurações continuam como estão.

Esta é a alternativa ao roteamento por nginx (`docs/ROTEAMENTO.md`). As duas seguem as mesmas regras; use **uma** das duas.

## 1. O que vem no pacote

`dist-plugins/msserver-site-novo.zip` tem cerca de 58 MB e é gerado por `npm run build:site-novo`:

| Parte | Conteúdo |
| --- | --- |
| `msserver-site-novo.php`, `includes/` | Código do plugin: roteador, painel e estado |
| `site/` | O build do site novo. As imagens, fontes e scripts (`site/_astro/`) saem direto pelo servidor; as páginas, pelo plugin. |
| `rotas.php` | A lista de endereços do build: 183 páginas e 9 arquivos |
| `build.json` | Dados do pacote: data, commit, número de páginas, datas do catálogo e do blog, se inclui medição |

## 2. Instalar

1. Faça **backup** do WordPress (arquivos e banco). É boa prática, mesmo que o plugin não altere nada.
2. Instale o plugin, por um destes caminhos:
   - **Pelo painel:** *Plugins → Adicionar novo → Enviar plugin*, escolha `msserver-site-novo.zip` e ative.
   - **Pelo FTP ou gerenciador de arquivos,** se o WordPress recusar o envio pelo tamanho: o limite aparece na própria tela de envio ("Tamanho máximo do arquivo"). Descompacte o zip no computador, envie a pasta `msserver-site-novo` para `wp-content/plugins/` e ative em *Plugins*.
3. **Ao ativar, nada muda para os visitantes:** o site original continua no ar. Isso vale também ao **reativar**: se o plugin foi desativado com o site novo publicado, ele volta no modo original, e publicar é sempre uma ação no painel.

**Requisitos:**
- a pasta precisa se chamar exatamente `msserver-site-novo`;
- o WordPress precisa estar na raiz do domínio.

O painel confere os dois antes de liberar a publicação.

## 3. Usar (menu "Site novo")

1. **Ver prévia do site novo.** O botão abre o site novo neste navegador, com os dados reais: carrinho, formulários, suporte e conta continuam no WordPress, como depois de publicado. Uma faixa no canto inferior esquerdo lembra que é a prévia e tem os links "Publicar ou voltar" e "Sair da prévia".
2. **Link de prévia para a equipe.** Quem abrir o link vê a prévia no próprio navegador por 7 dias, sem login. "Gerar novo link" cancela os links já enviados.
3. **Conferências antes de publicar:**
   - **Obrigatórias:**
     - arquivos do pacote;
     - pasta do plugin;
     - WordPress na raiz do domínio.
   - **Avisos:**
     - links permanentes terminados em barra;
     - **pagamento online ainda ativo**;
     - **medição** (se o pacote inclui GTM e ferramentas);
     - plugin do suporte.
4. **Publicar site novo.** Pede confirmação e vale para todos os visitantes na hora.
5. **Voltar ao site original.** Pede confirmação. O WordPress volta a responder por todos os endereços na hora, e o site novo continua disponível na prévia.

O painel mostra o histórico (quem publicou ou voltou, e quando). Enquanto o site novo estiver publicado, todo o painel exibe um aviso.

## 4. O que o site novo assume e o que continua no WordPress

O plugin atende um endereço **somente** quando todas estas condições valem (as mesmas do nginx):
- o endereço está na lista do pacote;
- a requisição é GET ou HEAD;
- não há parâmetro do WordPress (`?s=`, `?p=`, `?page_id=`, `?wc-ajax=`, `?preview=` …);
- `?add-to-cart=` só vale em `/carrinho/`.

| Site novo | WordPress |
| --- | --- |
| Home, Sobre nós, Orçamento, catálogo e categorias, 74 produtos, carrinho, finalização de orçamento, 4 soluções, Soluções Cloud, Servidores Físicos, blog (listagem, categorias e artigos), Cases, política de privacidade, `busca.json`, `sitemap-site.xml`, `robots.txt` | `/wp-admin/`, login, Minha conta, suporte e chamados, Aplicativo de Gestão, landings antigas e de campanha, `/wp-json/` (Store API do carrinho), `admin-ajax.php` (formulários), POST em qualquer endereço, busca do WordPress (`/?s=`), sitemap do All in One SEO, feed e **postagens publicadas depois do pacote** (até o próximo pacote) |

**Comportamento das respostas:**
- **Prévia:** sem cache (`no-store`), fora dos buscadores (`X-Robots-Tag: noindex`) e com a faixa de prévia.
- **Publicado:** cache curto (5 minutos) e o cabeçalho `X-Msserver-Origem: site-novo`. O verificador de roteamento usa esse cabeçalho: `node scripts/verificar-roteamento.mjs https://msserver.com.br`.

## 5. Emergência

Se o painel não abrir, qualquer um destes devolve o site original na hora:
1. desativar o plugin em *Plugins*;
2. pelo FTP, renomear `wp-content/plugins/msserver-site-novo`;
3. acrescentar ao `wp-config.php`: `define( 'MSSERVER_SITE_NOVO_DESLIGADO', true );`. Isso vale mesmo publicado; a prévia também para.

## 6. Atualizar o site novo (novo pacote)

O pacote é uma fotografia do site no dia em que foi gerado: produtos, preços e postagens. Para atualizar:

```bash
npm run sync:all
```

```bash
npm run validate:data -- --online
```

```bash
npm run build:site-novo
```

```bash
npm run test:plugin
```

Depois, envie o zip novo:
- pelo painel, *Plugins → Adicionar novo → Enviar plugin*, e o WordPress oferece "Substituir o atual pelo enviado";
- ou pelo FTP, substituindo a pasta.

O modo (publicado ou original), o link de prévia e o histórico ficam na opção do plugin e **continuam valendo** depois da troca.

`PUBLIC_TRACKING=true npm run build:site-novo` gera o pacote **com** as ferramentas de medição (GTM, Google Ads, Meta, Clarity e RD Station), carregadas depois do consentimento de cookies. Gere assim somente depois da aprovação de `docs/TRACKING.md` e `docs/PRIVACIDADE.md`.

## 7. Atenção antes de publicar

- **Agente do Leadster ("Ana"):** vem no pacote, em todas as páginas, com o mesmo código e a mesma conta do WordPress. Na prévia ele aparece como no site atual (hoje, só no celular). Não converse com ele na prévia sem combinar com o comercial: um contato de teste chega ao Leadster como um contato real.
- **Medição:** o pacote padrão sai **sem** as ferramentas de medição. Publicado assim, as páginas do site novo deixam de enviar dados ao GTM, Google Ads, Meta, Clarity e RD Station. As páginas que continuam no WordPress seguem como hoje. O painel avisa.
- **Pagamento:** o WooCommerce ainda oferece pagamento online. O site novo não leva a ele, mas o checkout do WordPress continua acessível por fora. Recomendado: o plugin `msserver-orcamento` (`docs/SEGURANCA-WORDPRESS.md`).
- **Postagens novas:** aparecem no WordPress na hora; no site novo, no próximo pacote. Até lá, o endereço da postagem nova abre pelo WordPress, com o tema atual.
- **Cache:** hoje o site não usa cache de página (`Cache-Control: no-store` em 30/11/2026). Se um plugin ou o servidor passar a usar, limpe o cache depois de publicar ou de voltar ao original.
- **Plugin `msserver-landing-servidores-fisicos`:** publicado o site novo, `/servidores-fisicos/` passa a ser a página do site novo. O plugin antigo deixa de ser usado, mas não precisa ser desativado.
- **Formulários e carrinho:** funcionam porque o site novo fica no mesmo domínio do WordPress (`admin-ajax.php` e Store API). Mesmo assim, faça o roteiro de `docs/HOMOLOGACAO.md`, seções 4 e 5, na prévia, avisando o comercial antes de qualquer envio de teste.

## 8. Testes

`npm run test:plugin` (`scripts/testar-plugin-site-novo.mjs`) testa o pacote com um WordPress simulado (`tests/wp-simulado/`), no servidor embutido do PHP. Os arquivos do plugin saem direto, como no servidor real.

São 81 verificações:
- **Ativação:** nada muda para os visitantes.
- **Prévia:** pelo painel e pelo link, com cookie HttpOnly, sem cache e `noindex`; link com token errado; "Sair da prévia".
- **Permissões:** usuário sem permissão e nonce inválido são recusados.
- **Publicação:** as regras de endereço (33 casos), os arquivos estáticos do plugin, `HEAD`, `robots.txt` e o painel.
- **Emergência e volta:** a constante de emergência, reativar o plugin sem publicar sozinho e "Voltar ao site original".
- **No navegador:** home, produto, as duas landings e o blog, com as imagens, fontes e scripts vindos da pasta do plugin, a busca do cabeçalho e a faixa de prévia.

Executado em 30/11/2026 com PHP 8.3: **81 de 81**.

**Não testado aqui:** um WordPress real com os plugins da MSSERVER (Elementor, WooCommerce, All in One SEO e os demais). A prévia existe para essa conferência: ative-a e percorra o roteiro de `docs/HOMOLOGACAO.md` antes de publicar.
