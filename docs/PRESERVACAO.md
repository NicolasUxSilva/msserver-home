# Preservação da home original

Referência: HTML publicado em `https://msserver.com.br/` (WordPress 7.1.2 + Elementor 3.31 +
WooCommerce 8.2.5), capturado em 02/11/2026. A lista de links e textos usada nos testes está em
`tests/fixtures/original-home.json`.

## Estrutura (mesma ordem da home atual)

| # | Home no WordPress | Nesta versão | Componente |
| --- | --- | --- | --- |
| 1 | Header: logo + busca de produtos (FiboSearch) e barra de menu fixa | Header fixo único: logo, menu com submenus, busca | `Header.astro` |
| 2 | Slider de 3 banners (versão desktop e versão celular) | Slider de 3 banners, com os textos e destinos de cada versão | `HeroSlider.astro` |
| 3 | "Nossa linha": abas Rack / Torre / Escala Nuvem, 6 produtos cada, "Ver todos" | Mesmas abas, produtos, preços, estrelas e botões | `ProductLine.astro` |
| 4 | Acordeão de imagens (Consultoria, Migração para Nuvem, Cibersegurança) ao lado de "Conheça nosso app" | Mesma faixa em duas colunas | `SolutionsApp.astro` |
| 5 | Vídeo do YouTube (1MQYjMeyX6w, playlist do canal), automático e sem som | Mesmo vídeo, automático e sem som, carregado ao se aproximar | `VideoSection.astro` |
| 6 | "Confira nossas últimas postagens" (3 posts) | Mesmos 3 posts (REST API do WordPress) | `LatestPosts.astro` |
| 7 | "Acompanhe nossas redes" | Mesmos 4 links | `SocialClients.astro` |
| 8 | "Alguns clientes" (10 logos em carrossel) | Mesmos 10 logos em grade | `SocialClients.astro` |
| 9 | Rodapé: contato, certificações, Menu, Nossas redes, Projetos socioambientais, copyright | Mesmos blocos | `Footer.astro` |
| 10 | Botão flutuante do WhatsApp (Click to Chat) | Mesmo número e mensagem | `pages/index.astro` |

## Textos

As palavras, a pontuação e a ordem foram mantidas. A única alteração é tipográfica: textos
publicados em CAIXA ALTA passam a usar caixa de frase, padrão das landings. Originais:

| Original (WordPress) | Exibido |
| --- | --- |
| SERVIDORES USADOS E SEMI-NOVOS | Servidores usados e semi-novos |
| CONFIRA MODELOS COM SUPORTE ON-SITE E GARANTIA ESTENDIDA DE ATÉ 5 ANOS. | Confira modelos com suporte on-site e garantia estendida de até 5 anos. |
| CONFIRA NOSSOS MODELOS COM SUPORTE ON-SITE E GARANTIA ESTENDIDA DE ATÉ 5 ANOS. | Confira nossos modelos com suporte on-site e garantia estendida de até 5 anos. |
| VER MODELOS / BAIXAR O APP / NUVEM / OBTER SUPORTE | Ver modelos / Baixar o app / Nuvem / Obter suporte |
| O UNICO COM APP GRATUITO PARA GESTÃO DE SERVIDORES | O unico com app gratuito para gestão de servidores |
| RECURSOS E SERVIÇOS PARA MITIGAR INDISPONIBILIDADES. | Recursos e serviços para mitigar indisponibilidades. |
| NUVEM PRIVADA SUPORTE E MONITORAMENTO 24H | Nuvem privada suporte e monitoramento 24h |
| O RECURSO CERTO PARA SEU PROJETO VOCÊ ENCONTRA AQUI. | O recurso certo para seu projeto você encontra aqui. |
| GERENCIE SEUS SERVIDORES COM O APP DA MSSERVER | Gerencie seus servidores com o app da MSSERVER |
| SUPORTE E MONITORAMENTO 24H | Suporte e monitoramento 24h |
| FORNECIMENTO DE SERVIDORES E PEÇAS PARA EMPRESAS E DATACENTERS EM TODO O BRASIL, O RECURSO CERTO PARA SEU PROJETO VOCÊ ENCONTRA AQUI. | Fornecimento de servidores e peças para empresas e datacenters em todo o Brasil, o recurso certo para seu projeto você encontra aqui. |
| NOSSA LINHA / VER TODOS | Nossa linha / Ver todos |
| CONHEÇA / NOSSO APP / QUERO CONHECER | Conheça / Nosso app / Quero conhecer |
| CONFIRA NOSSAS ÚLTIMAS POSTAGENS | Confira nossas últimas postagens |
| ACOMPANHE NOSSAS REDES / ALGUNS CLIENTES | Acompanhe nossas redes / Alguns clientes |
| MENU / NOSSAS REDES / PROJETOS SOCIOAMBIENTAIS | Menu / Nossas redes / Projetos socioambientais (rótulos em fonte mono maiúscula via CSS) |

Textos mantidos exatamente como estão, inclusive com possíveis erros, porque corrigir copy
não faz parte desta etapa (sugestões para a MSSERVER decidir):

- "O **unico** com app gratuito…" (sem acento).
- Placeholder da busca "**Perquisar** produtos...". *(Corrigido para "Pesquisar" na etapa de conclusão, 17/11/2026: ver o fim deste documento.)*
- "Horário de funcionamento: **8 am as 18 pm**."
- "© **2023** MSServer." *(Passou a ser o ano corrente na etapa de conclusão, 17/11/2026.)*
- "No Comments" nos posts (texto do widget do Elementor, em inglês).

## Correções técnicas feitas (sem mudar conteúdo)

- **Links para páginas reconstruídas:** "Início" (menu e rodapé), as logos e "Sobre nós" / "Quem
  somos" apontavam para `https://msserver.com.br/` e `https://msserver.com.br/sobre(/)`, isto é,
  para as versões antigas no WordPress. Agora levam às rotas deste projeto (`/` e `/sobre/`), para
  que a Home e a "Sobre nós" reconstruídas se liguem uma à outra. Os demais itens mantêm os
  destinos do WordPress. (06/11/2026)
- **Data dos posts:** o WordPress exibe "31 de **October** de 2026" (locale em inglês). Aqui a
  mesma data aparece como "31 de outubro de 2026".
- **Idioma do documento:** `lang="en-US"` → `lang="pt-BR"`; `og:locale` `en_US` → `pt_BR`.
- **H1:** a home atual não tem H1. O título do primeiro slide ("Servidores usados e semi-novos")
  passou a ser o H1. Os títulos de seção continuam H2.
- **Texto alternativo:** o logo da McDonald's tinha `alt="Design sem nome - 2023-05-23T161719.488 (1)"`;
  agora tem o nome do cliente. Os demais logos usam o nome do cliente.
- **Shortcode quebrado:** a home exibe o texto cru
  `[automatic_youtube_gallery playlist=”PLD5Luy6JY9pB9oSb0IRJZsyHrZEDxRqQW” cache=”604800″]`
  (plugin inativo ou aspas tipográficas no shortcode). O texto não foi reproduzido. A playlist
  continua acessível pelo player, que é carregado com `list=PLD5Luy…`. Se a galeria for desejada,
  o plugin precisa ser corrigido no WordPress.
- **Painel "Cibersegurança":** no WordPress aponta para `#/` (não leva a lugar nenhum). Aqui é um
  painel sem link, com o mesmo conteúdo. No celular, os três painéis do WordPress apontavam para
  `#/`; aqui usam os destinos da versão desktop (Consultoria e Migração para Nuvem).
- **"Soluções" e "Servidores em Nuvem"** no menu eram links `href="#"` que só abriam submenus;
  aqui são botões que abrem os mesmos submenus.
- **Telefones do rodapé** passaram a ser links `tel:` (antes eram texto).
- **"Alguns clientes":** o carrossel automático (4 por vez) virou uma grade com os 10 logos
  visíveis ao mesmo tempo, padrão das landings. Mesmos arquivos, mesma ordem.
- **Vídeo:** mantido automático e sem som; os controles do player ficam visíveis para que seja
  possível pausar (acessibilidade). Com "reduzir movimento" ativado no sistema, não começa sozinho.
- **Busca:** o formulário envia para a mesma busca do WooCommerce
  (`/?s=…&post_type=product&dgwt_wcas=1`). As sugestões instantâneas do FiboSearch dependem do
  AJAX do WordPress e só funcionarão quando esta página for servida dentro do WordPress.

## Materiais visuais

Todos os arquivos vêm da home atual (`npm run assets` e `npm run sync`): logo, 6 banners do
slider (3 desktop + 3 celular), 6 imagens do acordeão, colagem do app, selos das lojas,
certificações, projetos socioambientais, 10 logos de clientes, 16 fotos de produto e 3 imagens
dos posts. Nenhum foi substituído ou gerado. As fotos de produto foram apenas recortadas no fundo
branco e enquadradas na mesma área (mesmo tratamento da landing de servidores físicos).

## Rastreamento

GTM `GTM-KTDRRP3`, Google Ads `AW-715484072`, Meta Pixel `4553103271463659`, Clarity
`hfpiyea4bu` e loader do RD Station são os mesmos da home. Só carregam com `PUBLIC_TRACKING=true` e,
desde a etapa de conclusão, depois do consentimento de cookies (`docs/TRACKING.md`).

> **Correção (30/11/2026).** O convite "Quer receber a Melhor Proposta para seu Servidor Ideal?" que
> aparece no celular é do **agente do Leadster**, e não do RD Station: ele aparece com o RD Station
> bloqueado, e o texto é o da configuração do agente no Leadster. Veja "Agente de atendimento
> (Leadster)", abaixo. Os eventos de conversão
do Google Ads (`gtag_report_conversion`) presentes no HTML do WordPress não estão ligados a nenhum
elemento da home; se forem usados via GTM, continuam funcionando pelo container.

## Agente de atendimento (Leadster, 30/11/2026)

O WordPress tem, em todas as páginas, o agente de conversa do Leadster ("Ana - Msserver", no canto
inferior direito). O site novo instala o mesmo agente, com o mesmo código e o mesmo id da conta
(`I3pl9UvfHdBTdQx6dyiMZXYlX`, `src/config/site.ts` → `LEADSTER`, carregado por
`src/scripts/leadster.ts`), em todas as páginas, inclusive as landings.

- **O que continua no painel do Leadster:** se o agente aparece, em que telas, depois de quanto
  tempo, o convite e as perguntas. Em 30/11/2026, conferido sem interagir com a conversa: o agente
  aparece só no celular (no computador o Leadster não devolve agente para o site), cerca de 1 s
  depois de abrir a página, à direita, com o convite "Quer receber a Melhor Proposta para seu
  Servidor Ideal?" depois de 16 s. No site novo vale o mesmo, porque a decisão é do Leadster.
- **Convivência com o site** (o canto é o mesmo do WhatsApp flutuante):
  - com o agente na tela, o WhatsApp fica logo acima dele (no WordPress o WhatsApp também fica mais
    alto que o agente);
  - o agente sobe acima das barras fixas no rodapé da tela, para não cobrir os botões delas: barra
    "Solicitar pelo WhatsApp" da finalização, barra "Resumo / Continuar" do simulador da landing
    Cloud, aviso de cookies e faixa da prévia do plugin (atributo `data-barra-inferior`);
  - nas áreas de que o WhatsApp já saía da frente (opções e botões do produto, total e botões do
    carrinho, envio da finalização, botões do formulário de orçamento e digitação no celular), o
    agente também sai enquanto as cobriria e volta em seguida;
  - com o menu do celular aberto, o agente sai, como o WhatsApp;
  - a conversa aberta nunca é escondida nem mexida.
- **Privacidade:** como no WordPress, o agente carrega em toda visita, sem depender do aviso de
  cookies, e o script do Leadster mede o uso do agente no Google Analytics da própria Leadster
  (`docs/PRIVACIDADE.md`, ponto 6).
- **Testes:** `tests/e2e/leadster.spec.ts`, com um agente simulado (nada chega ao Leadster). O
  build dos testes sai sem o agente (`PUBLIC_LEADSTER=false`).

## Etapa 02 (refinamento visual e de interação)

Nada de conteúdo, link ou funcionalidade foi removido. Mudanças de apresentação que vale saber:

- **Cartões de produto e de post:** o cartão inteiro passou a ser clicável. O link da foto do
  produto/post virou parte do link do título (mesmo destino); o botão "Selecionar opções" e o
  "Leia mais »" continuam como links próprios.
- **Slider:** o contador "01 / 03" saiu de dentro do texto; a barra de controle (progresso,
  número e título de cada slide, pausa e setas) foi para dentro do banner.
- **App:** o cartão "Conheça nosso app" voltou a ter fundo claro, para o qual a colagem
  original de telas foi desenhada (no WordPress ela também fica sobre branco).
- **Clientes:** os mesmos 10 logos, na versão monocromática usada nas landings
  (`scripts/client-logos.mjs` gera `src/assets/clients-mono/` a partir dos originais, que
  continuam em `src/assets/clients/`).
- **Redes sociais:** os nomes (Facebook, Instagram, Linkedin, Youtube), que no WordPress eram
  texto para leitores de tela, agora aparecem ao lado dos ícones.
- **Vídeo:** enquanto o player carrega, a moldura mostra a miniatura do próprio vídeo no
  YouTube (`i.ytimg.com`). Se ela não carregar, some sem deixar ícone quebrado.
- **Rodapé:** as certificações passaram da coluna de contato para a coluna de projetos
  socioambientais, formando um bloco de selos.
- **WhatsApp flutuante:** mostra o rótulo "WhatsApp" (texto do plugin Click to Chat) no hover
  e dá um pulso discreto ao aparecer.

## Seção de servidores (trazida da etapa 03)

Da etapa 03 foi mantida apenas a apresentação da seção "Nossa linha". O restante da página
segue a etapa 02.

- **Desktop:** título, abas e "Ver todos" ficam numa coluna lateral fixa durante a rolagem pela
  grade de cartões: 3 colunas × 2 fileiras a partir de 1180 px (2 colunas entre 1100 e 1179 px).
  As abas ficam na vertical; cada cartão ganhou o índice (01–06).
- **Celular:** os 6 cartões de cada aba deslizam na horizontal (rolagem nativa com encaixe).
  Todos continuam no HTML.

## Hero de fundo inteiro (substitui o slider)

Os 3 banners do slider passaram a ser 3 temas de uma mesma seção (`src/components/Hero.astro`,
que substitui `HeroSlider.astro`). Textos, imagens (versão larga e versão vertical do celular)
e destinos de cada banner continuam os mesmos.

- **Fundo inteiro, altura de hero comum:** a seção ocupa a tela inteira abaixo do header e a arte
  do banner a preenche de ponta a ponta com recorte proporcional (`object-fit: cover`), sem
  deformar, com o texto por cima, como nos banners do WordPress. Texto à direita no desktop (a
  arte fica na metade esquerda) e no topo no celular e no tablet em pé (que usam o banner
  vertical). No celular, a faixa de cima do banner vertical, com o logotipo desenhado, sai do
  enquadramento para não ficar atrás do título.
- **Troca automática a cada 7 s, sem botão de play/pause nem setas:** a arte nova surge por
  esmaecimento lento (nada desliza), com uma aproximação muito leve enquanto o tema está ativo,
  e a mensagem entra em cascata. A troca não desloca a página.
- **Pontos centralizados na base (um por banner; 4 desde o banner de locação):** indicam o tema
  exibido (o ativo em laranja) e permitem escolher um; setas do teclado também funcionam. Os nomes
  "Servidores", "App", "Data Center" e "Locação para IA" ficam só como rótulo acessível dos pontos. No celular, deslizar o dedo também troca.
- **Resolução:** os banners originais têm 1713 px (largos) e 941 px (verticais) de largura. Em
  telas muito grandes ou de alta densidade eles são ampliados um pouco; não há versão maior no
  WordPress.
- **Pausas automáticas:** com o mouse ou o foco sobre a seção, quando ela sai da tela e com
  "reduzir movimento" ativado (nesse caso não troca sozinha).
- **Clique na arte:** no desktop leva ao destino do tema (no WordPress o banner inteiro era um
  link); no celular, o botão é o link, como no slider móvel do WordPress.

## Banner "Locação para IA" (08/11/2026)

Quarto tema da hero, depois de "Data Center", a pedido da MSSERVER. Os três banners anteriores
não mudaram (comparação pixel a pixel com a versão anterior em 7 resoluções, fora a faixa dos
pontos, que passou de 3 para 4).

- **Artes:** as duas enviadas pela MSSERVER, usadas sem nenhuma alteração:
  `src/assets/hero/slide-4-desktop.webp` (1714 × 918, só desktop) e
  `src/assets/hero/slide-4-mobile.webp` (941 × 1672, só celular e telas em pé). Chegaram como
  WebP, no mesmo tamanho dos outros banners; para usar os PNG originais, basta colocá-los na mesma
  pasta com o mesmo nome (`slide-4-desktop.png`, `slide-4-mobile.png`) e apagar os WebP.
  **18/11/2026:** a arte do desktop foi trocada, a pedido da MSSERVER, pela foto do servidor com placas
  de GPU, com o mesmo modelo (logo, palavra "LOCAÇÃO" na mesma posição, 1713 × 918, WebP enviado,
  sem alteração). A arte do celular continua a mesma. O texto alternativo passou a servir às duas
  ("Servidores sob a palavra “Locação”, em fundo azul escuro"). O teste que garante que o texto não
  cobre a palavra nem os servidores usa as áreas medidas na foto nova.
- **Copy:** título "Potência para IA. / Sua infraestrutura por locação.", texto "Tenha acesso a
  servidores equipados com GPUs de alto desempenho para inteligência artificial, sem precisar
  investir na aquisição dos equipamentos." e botão "Conheça a locação". Sem a sigla HaaS.
- **Destino do botão (e da arte, no desktop):** `https://msserver.com.br/orcamento/`. Não há página
  publicada específica de locação (menu, rodapé e links da home atual conferidos); o pedido de
  orçamento é o caminho comercial existente para contratar. Quando houver uma página de locação,
  troque o `href` do slide `locacao` em `src/data/content.ts`.
- **Composição:** a arte larga deste banner ocupa mais da largura que as outras (servidores até
  ~61%), então o texto não usa a coluna fixa dos outros banners: é posicionado a partir do
  enquadramento real da arte, à direita dos servidores. Na vertical, o texto fica na mesma
  altura das mensagens dos outros banners (centrado na mesma linha no desktop; no mesmo ponto do
  topo no celular).
  Em paisagem mais "quadrada" (tablets deitados, 16:10, celular deitado) a arte aparece inteira
  na largura e o piso continua abaixo dela na mesma cor. Em telas em pé, a arte vertical é
  enquadrada pelo logotipo (que fica fora do quadro, como nos outros banners) e o texto ocupa a
  área livre acima da palavra "LOCAÇÃO", com tamanhos ajustados à altura disponível. Conferido
  sem sobreposição em 26 resoluções, de 360 × 640 a 2560 × 1305 (teste automático
  `banner de locação para IA` na suíte).
- **Limitação conhecida:** celular deitado com menos de 768 px de largura (ex.: 667 × 375) usa a
  arte vertical numa tela deitada, como todos os banners da hero; ali o texto cobre parte da arte.
  É um comportamento anterior da hero, não deste banner.

## Menu móvel (painel do topo)

- **Correção:** o menu não abria nos celulares. O painel ficava dentro do `<header>`, que usa
  desfoque (`backdrop-filter`); nos navegadores dos celulares isso faz o painel fixo se
  posicionar dentro do header, com altura zero. Agora ele é um elemento próprio da página
  (fora do header). O teste do menu simula esse comportamento para o defeito não voltar.
- **Formato:** painel que desce do topo e cobre metade da tela (em telas muito baixas, o mínimo
  que cabe o menu); a outra metade fica escurecida e tocar nela fecha. Logo da MSSERVER
  centralizada no topo do painel, com ✕ à direita; itens centralizados em duas colunas.
- **Organização:** em cada camada, os itens que abrem submenu vêm primeiro, como botões de mesma
  largura lado a lado (Servidores e Soluções; dentro deles, Componentes e Servidores em Nuvem), e
  os links vêm abaixo, nas mesmas duas colunas. É a única mudança de ordem em relação ao
  WordPress, e só no menu do celular.
- **Submenus:** abrem em camadas dentro do painel, com "Voltar". Os nomes e destinos são os do
  menu do WordPress. Servidores e Componentes, que no WordPress eram ao mesmo tempo link e
  submenu, viraram botões de abrir; os destinos continuam no título da camada aberta (que leva à
  página do item) e, em Servidores, também em "Ver todos".
- **Rolagem preservada:** abrir e fechar o menu (ou a busca, ou um submenu do desktop com Esc)
  não move mais a página; antes, ao devolver o foco ao botão do header, a página voltava ao topo.

## Soluções e postagens no celular

- **Soluções:** o acordeão do desktop também no celular, na horizontal. As três soluções ficam
  sempre na tela: a aberta ocupa a maior parte e as outras viram faixas estreitas que mostram o
  título desenhado na própria imagem (como as faixas recolhidas do desktop). Tocar numa faixa
  abre a solução (sem seguir o link); deslizar para o lado abre a vizinha; tocar na solução
  aberta segue o link. No tablet (768–1099 px) os painéis continuam empilhados.
- **Postagens:** no celular, as três postagens deslizam na horizontal, como a linha de
  servidores; todas continuam no HTML.

## Ajustes finais (06/11/2026)

- **"Nossa linha":** a partir de 1180 px, os 6 produtos de cada aba ficam em 3 colunas × 2
  fileiras. A coluna lateral (título, abas, "Ver todos") ficou mais estreita e os cartões,
  proporcionalmente menores (foto, nome, nota, faixa de preço numa linha e botão mantidos).
  Produtos, abas e informações não mudaram; tablet e celular seguem como antes.
- **Rótulos de seção** ("01 Servidores —", "02 Soluções —", "03 Blog —") e o título "Alguns
  clientes": passaram da fonte mono para a Inter, a mesma dos textos da home. Caixa alta,
  números, traço, posição e tamanho foram mantidos.
- **Banner do app (2º tema da hero):** copy reescrita a pedido da MSSERVER para apresentar o app
  como plataforma (SaaS). Usa só o que o site já publica em `/aplicativo-ms-server/` e na home:
  monitoramento em tempo real, suporte, backups em nuvem, upgrades e extensão de garantia; app
  gratuito para iPhone e Android. Nada de planos, preços ou recursos novos. Layout, imagens,
  cores, destinos dos botões e o rótulo "App" do seletor não mudaram.

| | Antes | Agora |
| --- | --- | --- |
| Título (desktop) | O unico com app gratuito para gestão de servidores | Controle total dos seus servidores em uma só plataforma |
| Descrição (desktop) | Acompanhamento em tempo real do seu servidor. | Monitore em tempo real, acione o suporte, faça backups em nuvem, solicite upgrades e estenda a garantia, tudo pelo app da MSSERVER. |
| Destaque (desktop) | Recursos e serviços para mitigar indisponibilidades. | Gratuita, para iPhone e Android, com as ferramentas para garantir a continuidade dos seus serviços. |
| Palavras-chave (desktop) | Servidores Dell, Servidores HP, Servidores Ibm | Monitoramento · Suporte · Backups · Upgrades · Extensão de garantia |
| Título (celular) | Gerencie seus servidores com o app da MSSERVER | Controle total dos seus servidores em uma só plataforma |
| Descrição (celular) | Acompanhamento em tempo real do seu servidor. Recursos e Serviços para mitigar indisponibilidades. | Monitore em tempo real, acione o suporte, faça backups e estenda a garantia pelo app gratuito da MSSERVER. |
| Botão (desktop e celular) | Baixar o app | Conhecer a plataforma |
| Destino do botão | `/aplicativo-ms-server/` (nova aba) no desktop; `#appmobile` no celular | Os mesmos |

# Página "Sobre nós" (`/sobre/`)

Referência: HTML publicado em `https://msserver.com.br/sobre/` (página 480 do WordPress),
capturado em 05/11/2026. Textos, títulos, links e imagens usados nos testes estão em
`tests/fixtures/original-sobre.json`.

## Estrutura (mesma ordem da página original)

| # | WordPress | Nesta versão | Componente |
| --- | --- | --- | --- |
| 1 | Faixa "QUEM SOMOS" (fundo próprio) | Faixa escura com o mesmo fundo, título centralizado | `sobre/SobreBand.astro` |
| 2 | Duas colunas: retrato, PROPÓSITO, foto do evento / VISÃO E MISSÃO, foto da equipe, FOCO NO ATENDIMENTO, botão | Mesmas colunas e mesma ordem; no celular, a coluna da esquerda inteira antes da direita | `sobre/SobreHistoria.astro` |
| 3 | "ESPECIALIDADES" + 8 cartões (2 fileiras de 4) | Mesmos 8 cartões e ícones, na mesma ordem | `sobre/Especialidades.astro` |
| 4 | "O QUE OS CLIENTES DIZEM" (fundo próprio) + carrossel de 4 depoimentos | Mesmo título, fundo e carrossel, agora com as avaliações públicas do Google; oculta enquanto não houver avaliações sincronizadas (ver "Ajustes finais") | `sobre/Depoimentos.astro` |
| — | Header, rodapé e WhatsApp flutuante | Os mesmos da home; no menu, "Sobre nós" marcado como página atual | `Header.astro`, `Footer.astro`, `WhatsAppFab.astro` |

## Textos

Palavras, pontuação e erros de digitação mantidos ("precisamoss", "oumigração", "mas ágil",
"Servidores fisicos", "tecnologico" etc.). Como na home, a única mudança é tipográfica: o que
estava em CAIXA ALTA passou para caixa de frase.

| Original | Exibido |
| --- | --- |
| QUEM SOMOS | Quem somos |
| PROPÓSITO / VISÃO E MISSÃO / FOCO NO ATENDIMENTO | Propósito / Visão e missão / Foco no atendimento |
| CONTE CONOSCO | Conte conosco |
| ESPECIALIDADES | Especialidades |
| SERVIDORES FISICOS, SERVIDORES EM NUVEM PRIVADA, CIBERSEGURANÇA, EXTENSÃO DE GARANTIA, MONITORAMENTO, SUPORTE E MANUTENÇÃO, RECOMPRA, ROTINAS DE BACKUP | Servidores fisicos, Servidores em nuvem privada, Cibersegurança, Extensão de garantia, Monitoramento, Suporte e manutenção, Recompra, Rotinas de backup |
| O QUE OS CLIENTES DIZEM | O que os clientes dizem |

## Imagens

Os mesmos arquivos da página (`node scripts/prepare-sobre-assets.mjs`), na maior resolução
publicada: retrato (1709 × 2560), foto do evento (1071 × 827), foto da equipe (2048 × 1367), os 8
ícones das especialidades (200 × 200) e os 2 fundos das faixas. Nenhum foi substituído ou gerado.
A foto do evento aparece inteira (o texto do painel fica na base); o retrato é enquadrado em 4:5
(quadrado no tablet) com o rosto preservado.

## Funcionalidades

- **Botão "Conte conosco":** mesmo destino (WhatsApp com a mensagem original), mesma aba.
- **Carrossel de avaliações:** 3 por vez no desktop (2 no tablet, 1 no celular), setas, pontos,
  troca automática a cada 5 s, volta ao início depois do último, pausa com o mouse ou o foco e,
  depois que a pessoa usa os controles, deixa de trocar sozinho (como no Elementor). Os pontos
  mostram as posições possíveis do carrossel (com 5 avaliações: 3 no desktop, 5 no celular); se
  todas cabem de uma vez, setas e pontos somem. Com "reduzir movimento", não troca sozinho.

## Ajustes finais (06/11/2026)

- **Depoimentos → avaliações do Google:** a pedido da MSSERVER, os 4 depoimentos fixos do
  WordPress saíram da página e do código, para não serem exibidos como atuais. A seção passa a
  mostrar só avaliações públicas do Perfil da Empresa no Google, lidas pela API oficial no build
  (`scripts/sync-google-reviews.mjs` → `src/data/google-reviews.json`; ver o README). Cada
  cartão mantém o padrão anterior (aspas, texto, nome) e mostra a nota em estrelas, o texto
  original, o nome público do autor (com link para o perfil dele no Google, quando houver) e o
  mês da avaliação; acima do carrossel, a nota geral e o link "Ver no Google Maps". Sem
  credenciais da API no ambiente desta etapa, o arquivo está vazio e a seção não aparece.
  Depoimentos retirados, para registro: Fernando (Perfilados Nardi), Sara (RD Concretos),
  Jessica (Senior Engenharia) e Pedro Hermano (Attri); textos em
  `tests/fixtures/original-sobre.json`.
- **Especialidades:** hover discreto em cada cartão (só com mouse): leve elevação, fundo e
  borda que se destacam, filete laranja no topo e ícone que sobe um pouco. Sem mudar conteúdo,
  tamanhos ou cursor (os cartões continuam sem link). Desligado com "reduzir movimento".
- **Faixa "Quem somos":** só o fundo mudou, para o azul profundo dos banners escuros da home
  (`--c-navy-950` → `--c-navy-900`, com a textura original em luminosidade e uma luz azul no
  topo). Texto, losango, tamanho e o retrato sobre a borda continuam iguais.

## Correções técnicas (sem mudar conteúdo)

- **H1:** a página original não tem H1 (todos os títulos são H2); "Quem somos" passou a ser o H1.
- **Texto alternativo:** as fotos não tinham `alt`; agora descrevem o que mostram. Os ícones
  continuam decorativos (o título do cartão diz o que é).
- **Idioma e Open Graph:** `lang="pt-BR"` e `og:locale` `pt_BR`; `og:type` `article`, como no
  All in One SEO. Title, description, canonical e JSON-LD são os da página publicada.
- **Textos justificados** passaram a alinhados à esquerda (legibilidade).

# Página "Orçamento" (`/orcamento/`)

Referência: HTML publicado em `https://msserver.com.br/orcamento/` (página 509 do WordPress,
Elementor Pro 3.32), capturado em 08/11/2026 pelo endereço `http://` (o certificado HTTPS do site
estava vencido). Etapas, campos, textos, campos ocultos e endpoint usados nos testes estão em
`tests/fixtures/original-orcamento.json`, gerado automaticamente a partir desse HTML.

## O que a página original tinha

- Título "ORÇAMENTO" sobre uma imagem de fundo com camada roxa e, abaixo, o formulário de várias
  etapas do Elementor Pro, em duas cópias com as mesmas perguntas: o widget `3c9067f` (desktop e
  tablet) e o `65ca7d8` (celular, com os nomes das etapas vazios).
- Indicador de etapas com número e nome; botões "Próximo" e "Anterior" (a primeira etapa só tem
  "Próximo"; a última tem "Anterior" e "Enviar").
- "Próximo" valida os campos da etapa (validação do navegador); "Anterior" volta sem validar; os
  dados ficam nos campos enquanto a pessoa navega.
- Envio por AJAX para `https://msserver.com.br/wp-admin/admin-ajax.php` com os campos do
  formulário mais `action=elementor_pro_forms_send_form` e `referrer` (endereço da página). Na
  resposta: sucesso mostra a mensagem do servidor e limpa o formulário (e redireciona, se houver
  `redirect_url`); erro marca os campos devolvidos pelo servidor e mostra a mensagem geral.
- Sem reCAPTCHA nem campo-armadilha. Rastreamento da página: GTM, Google Ads, Meta Pixel, Clarity
  e o script do RD Station, os mesmos da home.

## Etapas e campos (todos obrigatórios, como no original)

| Etapa | Campo (`name`) | Rótulo | Texto de exemplo | Controle |
| --- | --- | --- | --- | --- |
| 1 Dados Pessoais | `form_fields[name]` | Nome e Sobrenome | Digite seu nome e Sobrenome | texto |
| 2 Dados da Empresa | `form_fields[field_ba71415]` | Razão Social | Digite a razão social da sua empresa | texto |
| 3 Email e Telefone | `form_fields[field_f66ed12]` | Email | Digite seu email | email |
| 3 Email e Telefone | `form_fields[field_2e1002c]` | Telefone | Digite seu telefone | telefone |
| 4 Aplicação | `form_fields[field_1d74bd8]` | Nos dê uma breve descrição da aplicação de uso do seu servidor ou configuração desejada. | Digite aqui... | área de texto (era texto de uma linha) |
| 5 Serviço especializado | `form_fields[field_9919f95]` | Necessita de mão de obra especializada para o projeto? | Digite aqui... | texto |

Campos ocultos mantidos: `post_id=509`, `form_id`, `referer_title=Orçamento - MSSERVER`,
`queried_id=509`. O envio usa `form_id=3c9067f` em telas acima de 767 px e `65ca7d8` até 767 px
(o mesmo ponto em que o Elementor alterna os dois widgets), porque as ações do servidor (email,
integrações) são configuradas em cada widget. O pedido foi comparado com o do formulário original,
preenchido com os mesmos dados no desktop e no celular, com os dois envios interceptados no
navegador: mesmas 12 partes, na mesma ordem e com os mesmos valores.

## Textos

| Original | Exibido |
| --- | --- |
| ORÇAMENTO | Orçamento |
| Próximo / Anterior | Próximo / Anterior |
| Enviar | Enviar solicitação de orçamento (deixa claro o que o botão envia) |
| Nomes das etapas, rótulos e textos de exemplo | Iguais (tabela acima) |
| — | "Cinco passos rápidos para a equipe comercial da MSSERVER entender o seu projeto." (contexto curto, novo) |
| — | "Todos os campos são obrigatórios." (todos já eram) |
| Mensagens padrão do navegador ("Preencha este campo") | Mensagens em português por campo (ex.: "Informe seu nome e sobrenome.") |
| "Only numbers and phone characters (#, -, *, etc) are accepted." (título do campo de telefone) | "Use apenas números e caracteres de telefone, como ( ) - + # *." |
| Mensagem de sucesso | A mesma que o servidor devolver (configurada no Elementor), sob o título "Solicitação de orçamento enviada" |

Novos, sem mudar o que é pedido: resumo do que foi enviado na confirmação; bloco "Prefere falar
com a equipe?" com o WhatsApp (mesma mensagem do botão "Conte conosco" de "Sobre nós") e o email
comercial do rodapé; aviso de falha com os mesmos contatos.

## Correções técnicas (sem mudar o que é coletado)

- **Telefone:** o `pattern` do campo no Elementor (`[0-9()#&+*-=.]+`) é inválido para os
  navegadores atuais, que o ignoram; a regra só valia no servidor, que recusa espaços. Aqui a
  mesma regra é conferida antes do envio, e os espaços digitados são retirados no envio
  ("(11) 98599-1837" chega como "(11)98599-1837").
- **Espaços:** espaços no início/fim e repetidos são retirados dos demais campos (o servidor do
  WordPress também os remove em campos de texto).
- **Aplicação:** área de texto em vez de campo de uma linha; quebras de linha são enviadas como
  espaço, como o servidor já faria.
- **Rascunho:** as respostas ficam guardadas na sessão do navegador enquanto a pessoa preenche
  (sobrevivem a recarregar a página) e são apagadas depois de um envio confirmado.
- **Envio duplicado:** o botão fica bloqueado enquanto o envio está em andamento.
- **Falha de rede ou resposta inesperada:** aviso com o motivo, dados preservados e novo envio
  pelo mesmo botão (no original aparecia só o código do erro do jQuery).
- **Fora do domínio do site:** o pedido leva o cabeçalho `X-Requested-With` (o mesmo do jQuery do
  Elementor); em outra origem, isso exige uma autorização de CORS que o WordPress não dá, então o
  pedido não sai e nada chega ao servidor sem confirmação.
- **Compatibilidade de rastreamento:** a mensagem de sucesso mantém as classes
  `elementor-message elementor-message-success`, caso o GTM use a visibilidade dela como gatilho;
  o `dataLayer` recebe `quote_step`, `quote_submit`, `quote_submit_success` e `quote_submit_error`
  (sem dados pessoais). O `<form>` continua disparando o evento de envio só na última etapa, como
  no original (relevante se o script do RD Station estiver configurado para capturar formulários;
  isso não é visível no código da página e deve ser conferido no RD Station).
- **Links:** "Orçamento" no menu e no rodapé, e o banner de locação da home, passaram a levar à
  página nova (`/orcamento/`), como as outras páginas reconstruídas. Home e "Sobre nós" não
  mudaram em nada além desses endereços.

# Catálogo de servidores (`/servidores/` e categorias Dell, HP e IBM)

Referência: as 11 páginas publicadas (lidas pelo endereço `http://` em 08/11/2026, com o HTTPS do
site fora do ar) e a Store API do WooCommerce. O retrato usado nos testes, gerado do HTML, está em
`tests/fixtures/original-catalog.json`.

## O que as páginas originais tinham

| Página | Origem no WordPress | Produtos | Por página | Paginação | Ordenação |
| --- | --- | --- | --- | --- | --- |
| `/servidores/` (título "SERVIDORES") | Página 4829 com o widget de produtos do Elementor (mais recentes primeiro) | 74 | 12 | `?product-page=2` … `7` | não tinha |
| `/categoria-produto/dell/` ("DELL") | Arquivo de categoria do WooCommerce (template 4851) | 31 | 16 | `/page/2/` | 6 opções |
| `/categoria-produto/hp/` ("HP") | Idem | 15 | 16 | — | 6 opções |
| `/categoria-produto/ibm/` ("IBM") | Idem | 4 | 16 | — | 6 opções |

- Card: miniatura da imagem destacada (recortada em 300 px), nome, estrelas de avaliação (todas
  em 0, nenhum produto avaliado), preço ou faixa de preço e o botão do WooCommerce.
- Botões: "Selecionar opções" nos 50 servidores (produtos variáveis; leva à página do produto,
  onde se escolhe a memória); "Orçamento" nos 24 componentes: em 19 sem preço leva à página do
  produto; em 5 com preço adiciona ao carrinho (`?add-to-cart=ID`).
- Barra lateral: busca de produtos (FiboSearch), busca no site, categorias do blog, postagens
  recentes e redes sociais. Categorias: breadcrumb "Home / DELL" (e "Page 2"), contagem em inglês
  ("Showing 1–16 of 31 results") e ordenação em inglês.
- Todos os produtos em estoque, nenhum em promoção, nenhuma avaliação, nenhuma descrição de
  categoria.

## O que foi preservado

- Os 74 produtos, os 31 da Dell, os 15 da HP e os 4 da IBM, com as mesmas páginas (cada página
  tem os mesmos produtos, na mesma ordem, que a página correspondente do WordPress), os mesmos
  nomes, links, preços e faixas de preço, os mesmos textos e destinos dos botões e a imagem
  destacada original de cada produto (a imagem inteira, sem o recorte quadrado da miniatura).
- As 6 ordenações das categorias (padrão, popularidade, média de classificação, mais recentes,
  preço crescente e decrescente), conferidas uma a uma contra as páginas do WordPress
  (`?orderby=`): 15 de 15 idênticas.
- Título, canonical, Open Graph e JSON-LD (CollectionPage, BreadcrumbList) de cada página; sem
  meta description, como no original.
- A classificação do WooCommerce: o "Servidor HP Proliant ML310 G8" está na categoria IBM no
  WooCommerce e continua aparecendo em IBM (provável erro de cadastro, a corrigir no WooCommerce).
- O conteúdo da barra lateral: postagens recentes, categorias do blog e busca no site, num bloco
  "Blog" ao fim da página; a busca de produtos virou a busca do próprio catálogo; as redes sociais
  já estão no rodapé.

## O que mudou

- **Textos traduzidos** do WooCommerce: contagem ("Mostrando 1–16 de 31 resultados"), ordenação
  ("Ordenação padrão", "Popularidade", "Média de classificação", "Mais recentes", "Preço: menor
  para maior", "Preço: maior para menor"), breadcrumb ("Início / Servidores / Dell / Página 2"),
  "Postagens recentes", "Categorias".
- **Títulos** em caixa de frase, como no resto do site: "Servidores", "Dell", "HP", "IBM".
- **Novos recursos sobre os mesmos dados:** busca instantânea no catálogo (nome, categorias,
  memória), filtro pelas categorias reais do WooCommerce (Rack, Torre, Escala nuvem e as de
  componentes, com a contagem; retirado depois — ver "Ferramentas mais enxutas"), ordenação também no catálogo geral (padrão "Mais recentes", a
  ordem original dele) e navegação entre Todos, Dell, HP e IBM em todas as páginas.
- **Paginação do catálogo geral:** `/servidores/page/N/`, como nas categorias. O endereço antigo
  (`/servidores/?product-page=N`) continua funcionando e é convertido.
- **Card:** etiquetas de fabricante e tipo (categorias reais), as configurações de memória das
  variações ("Memoria RAM: 8GB · 16GB · 32GB…", como cadastradas, em ordem crescente) e "Sob
  consulta" no lugar do preço vazio. As estrelas só aparecem em produtos com avaliações (hoje,
  nenhum). "Sem categoria" não aparece como filtro nem etiqueta.
- **Imagens:** a imagem destacada inteira (no lugar da miniatura recortada), enquadrada em fundo
  branco como em "Nossa linha"; fotos muito pequenas são ampliadas até 3×, a mesma escala que o
  card original aplicava. A do "Servidor Dell PowerEdge R430" tem só 100 × 100 px no WooCommerce
  (a galeria do produto tem fotos maiores): vale trocar a imagem destacada lá.
- **Adicionar ao carrinho:** nos 5 componentes com preço, o botão "Orçamento" leva a
  `página-do-produto/?add-to-cart=ID` (o WooCommerce adiciona ao carrinho e mostra a página do
  produto), em vez do pedido AJAX feito de dentro da página do WordPress.
- **Links:** "Servidores" (menu, submenu "Ver todos", rodapé, "Ver modelos" e "Ver todos" da
  home) e Dell, HP e IBM no submenu passaram a levar ao catálogo novo. As páginas de produto
  seguem no WordPress. (As categorias de componentes foram reconstruídas depois; ver abaixo.)

# Categorias de componentes (Componentes, Baterias, Dissipadores, Fans, Fontes, Gavetas, Placas de Rede)

Continuação do catálogo: as 7 páginas usam o mesmo sistema (`CatalogPage.astro`, `catalog.css`,
`catalog.ts`) e os mesmos dados (`catalog.json`, sincronizado do WooCommerce). Referência: as 8
páginas publicadas (lidas pelo endereço `http://` em 08/11/2026, com o HTTPS fora do ar), as 40
páginas de ordenação (`?orderby=`) e a Store API. O retrato está em
`tests/fixtures/original-catalog.json`, junto das listagens anteriores (que não mudaram).

## O que as páginas originais tinham

Todas no mesmo template das categorias de fabricante (arquivo de categoria do WooCommerce,
Elementor 4851): título da categoria, breadcrumb "Home / Fans", contagem e ordenação em inglês
(6 opções), 16 produtos por página, a mesma barra lateral, sem descrição de categoria.

| Página | Título publicado | Produtos | Páginas | Preços | Botão |
| --- | --- | --- | --- | --- | --- |
| `/categoria-produto/componentes/` | Componentes | 18 (dissipadores, fans, fontes, gavetas) | 2 (`/page/2/`) | nenhum publicado | "Orçamento" → página do produto |
| `/categoria-produto/baterias/` | Baterias | 3 | 1 | R$ 350,00, R$ 430,00, R$ 950,00 | "Orçamento" → adiciona ao carrinho |
| `/categoria-produto/dissipadores/` | Dissipadores | 5 | 1 | nenhum | "Orçamento" → página do produto |
| `/categoria-produto/fans/` | Fans | 5 | 1 | nenhum | idem |
| `/categoria-produto/fontes/` | Fontes | 4 | 1 | nenhum | idem |
| `/categoria-produto/gavetas/` | Gavetas | 4 | 1 | nenhum | idem |
| `/categoria-produto/placas-de-rede/` | Placas de Rede | 2 | 1 | R$ 350,00, R$ 950,00 | "Orçamento" → adiciona ao carrinho |

- 23 produtos distintos: as 18 de Componentes estão também numa subcategoria (Dissipadores, Fans,
  Fontes ou Gavetas); Baterias e Placas de Rede são categorias à parte no WooCommerce, mas ficam
  sob "Componentes" no menu do site.
- Produtos simples, sem variações, atributos, SKU, avaliações ou promoção; todos em estoque. Os
  códigos das peças estão nos nomes (ex.: "723595-101", "0hr6c0"); a descrição longa só aparece
  na página do produto.
- Imagens destacadas de 300 × 300 px (duas maiores), já com fundo branco.

## O que foi preservado

- Os 23 produtos, com a contagem de cada categoria (18, 3, 5, 5, 4, 4, 2), as mesmas páginas
  (Componentes: 16 + 2), a mesma ordem, os mesmos nomes completos, links, preços, textos e
  destinos dos botões e a imagem destacada original de cada um.
- As 6 ordenações de cada categoria, conferidas uma a uma contra o WordPress: 42 de 42 idênticas.
- Título, canonical, Open Graph e JSON-LD (CollectionPage, BreadcrumbList) de cada página; sem meta
  description, como no original. O título continua "Placas de Rede", como publicado e como no
  menu do site.
- A classificação do WooCommerce, sem ajustes: o "Fan Dell R520 05fx8x-5fx8x" (id 7856) não tem
  nenhuma categoria no WooCommerce, por isso não aparece em Fans nem em Componentes (no WordPress
  também não); continua no catálogo geral. Vale classificá-lo no WooCommerce.

## O que mudou

- **Textos traduzidos** como nas demais listagens; trilha como no menu do site: "Início /
  Servidores / Componentes / Baterias".
- **Navegação do catálogo em dois grupos** (depois, só o grupo da página — ver "Ferramentas mais
  enxutas"), os mesmos do menu do site, em todas as 11 listagens:
  Servidores (Todos, Dell, HP, IBM) e Componentes (Componentes, Baterias, Dissipadores, Fans,
  Fontes, Gavetas, Placas de Rede), com a contagem e a atual em destaque. No desktop, uma linha
  por grupo (com o nome do grupo a partir de 1200 px); no celular, uma linha que desliza, já
  posicionada na categoria atual. Trocar de categoria mantém a busca digitada.
- **Filtros só quando filtram** (depois retirados — ver "Ferramentas mais enxutas"): em Componentes, o seletor "Categoria" trazia as 4 subcategorias
  (Dissipadores 5, Fans 5, Fontes 4, Gavetas 4). Nas outras 6, todos os produtos têm as mesmas
  categorias; um filtro "Fans" dentro de Fans não mudaria nada, então a página não mostra o
  seletor. A busca e as 6 ordenações funcionam em todas.

## Ferramentas mais enxutas (09/11/2026)

A pedido da MSSERVER, nas 11 listagens:

- A linha de categorias em chips do cartão de busca saiu; depois, o seletor "Categoria" que a
  substituiu também saiu. O cartão tem só a busca e "Ordenar por". Endereços antigos com `?tipo=`
  abrem a listagem inteira (o parâmetro é ignorado e sai do endereço).
- A navegação da abertura mostra só as categorias do grupo da página: nos servidores (`/servidores/`,
  Dell, HP, IBM), Todos, Dell, HP e IBM; nos componentes, Componentes e as 6 subcategorias. Os dois
  grupos continuam no menu do site (Servidores › Componentes).
- A palavra em contorno ao fundo da abertura ("SERVIDORES", "DELL", "FANS"…) saiu — também das
  páginas de produto e do carrinho, que usam a mesma abertura: o fundo fica só com a cor.

Cards, busca, ordenação, paginação e dados não mudaram.
- **Card:** o mesmo dos servidores. A etiqueta de categoria aparece só quando informa algo (em
  Componentes, a subcategoria; em Fans, nenhuma, já que todos são fans e componentes). "Sob
  consulta" no lugar do preço vazio, como no restante do catálogo.
- **Imagens:** a imagem destacada inteira, enquadrada no fundo branco do card como as dos
  servidores, sem corte nem distorção (peças largas, como fontes e gavetas, ocupam a largura;
  peças altas, como a bateria H710, a altura).
- **Menu:** Componentes e suas 6 subcategorias, no menu do desktop e no do celular de todas as
  páginas reconstruídas, passaram a levar às páginas novas.

## Efeitos nas listagens já entregues (`/servidores/`, Dell, HP, IBM)

Conferido no HTML e na geometria de cada card, antes e depois: cards, ferramentas, paginação,
bloco do blog, rodapé, `<head>` e a configuração do navegador continuam idênticos. Mudou:

- a abertura, que ganhou a segunda linha de navegação (Componentes) e passou a mostrar a contagem
  ao lado do título;
- no celular, os 13 cards de componentes de `/servidores/page/5/` a `7/` mostram o nome completo
  (antes, os mais longos eram cortados na 3ª linha, escondendo o código da peça);
- os links de componentes no menu (agora internos).

# Páginas de produto (`/servidor/slug/`)

Referência: as 74 páginas publicadas (lidas pelo endereço `http://` em 09/11/2026, com o HTTPS fora
do ar) e a Store API do WooCommerce. O retrato usado nos testes está em
`tests/fixtures/original-products.json`.

## O que as páginas originais tinham

Todas no mesmo modelo do Elementor (4844), com os mesmos blocos:

- Galeria do WooCommerce (1 a 4 fotos; miniaturas e zoom), título, descrição do produto, preço.
- Formulário do WooCommerce, com o botão "Orçamento" (o "Adicionar ao carrinho", renomeado pelo
  plugin Woo Add to Cart Text Change), que adiciona ao carrinho (`/carrinho/`):
  - 50 servidores variáveis: "Memoria RAM" (seletor "Choose an option" e "Clear"), quantidade e o
    botão; envia `attribute_pa_memoria-ram` (num produto, `attribute_memoria-ram`), `quantity`,
    `add-to-cart`, `product_id` e `variation_id`. O preço muda conforme a memória escolhida.
  - 5 componentes com preço: quantidade e o botão (`quantity` e `add-to-cart`).
  - 19 componentes sem preço: sem formulário nem botão.
- Bloco "GARANTIA PADRÃO DE 1 ANO." com 3 itens e "Precisa de uma configuração especifica ou ficou
  com duvida? Fale com um consultor." (sem link), repetido para o celular abaixo da descrição.
- Breadcrumb do WooCommerce ("Home / Rack / …"), JSON-LD do All in One SEO (BreadcrumbList,
  ItemPage, Organization, WebSite) e o BreadcrumbList do WooCommerce, em blocos separados.
- Sem abas, avaliações, produtos relacionados, SKU ou descrição curta à vista.

## O que foi preservado

- As 74 páginas, nos mesmos endereços, com o mesmo título, meta description, canonical e os dois
  blocos de JSON-LD.
- Nome, fotos (as mesmas 157, na mesma ordem), preço ou faixa de preço, o texto da descrição (com
  títulos, listas, tabelas e links) e o bloco de garantia, com os textos como publicados.
- O formulário do WooCommerce: os mesmos campos, com os mesmos nomes e valores, enviados por POST
  ao carrinho; as mesmas 157 variações (ids, opções e preços) que o WordPress oferece.
- O comportamento de compra: escolher a memória mostra o preço dela; sem escolher, a mensagem do
  WooCommerce; quantidade a partir de 1; produtos sem preço sem formulário.

## O que mudou

- **Visual** no sistema do site: abertura azul-marinho com trilha, categorias e o nome; galeria em
  estúdio claro; caixa de compra ao lado (acompanha a rolagem no desktop); descrição em cartão.
- **Memória em botões** (em vez da lista "Choose an option"), em ordem crescente, com "Limpar".
  Opções sem variação com preço não aparecem — no WordPress, o script do WooCommerce também as
  remove (ex.: HP DL380 G10 só tem 32GB à venda; 8GB e 16GB estão sem preço). Quando sobra uma
  opção só, ela já vem marcada.
- **Destino do formulário:** o carrinho (`/carrinho/`), que continua no WordPress, em vez da própria
  página do produto (que agora é estática). O WooCommerce adiciona o item da mesma forma.
- **Textos do WooCommerce traduzidos:** "Quantidade", "Limpar", "Selecione uma das opções do
  produto antes de adicioná-lo ao carrinho.".
- **Produtos sem preço:** além do texto do bloco de garantia, um botão "Fale com um consultor"
  (WhatsApp do site), já que o WordPress não oferecia nenhuma ação na página. "Fale com um
  consultor." no bloco de garantia passou a ser link para o mesmo WhatsApp.
- **Trilha** do catálogo deste site ("Início / Servidores / Dell"), no lugar da categoria escolhida
  pelo WooCommerce ("Home / Rack"); o JSON-LD continua o original.
- **Fotos** enquadradas como as do catálogo (fundo branco aparado, sem cortar nem distorcer), na
  resolução que o original permite; a imagem ampliada abre numa janela própria.
- **Descrição:** marcação limpa no build (sem mudar o texto). Um `<h1>` vazio (gaveta 7872) foi
  removido; títulos `<h1>`/`<h2>` da descrição viram `<h3>`; o link do R410 com endereço quebrado
  (`http://Especificações do fabricante`) passou a usar o endereço que ele mostra (a ficha da Dell).
- **Links do site:** cards do catálogo e da home levam às páginas novas; os 5 "Orçamento" com preço
  do catálogo adicionam ao carrinho pelo endereço do carrinho (`/carrinho/?add-to-cart=ID`).

## Correção no catálogo

Os cards mostravam as opções de memória cadastradas no atributo, inclusive as que não têm variação
à venda (ex.: R210 "8GB · 16GB · 32GB", mas o WordPress só oferece 8GB e 16GB). Agora card, busca
e página do produto usam as mesmas opções reais. Mudou em 10 cards: R210, R230, T110 e ML310 G8
(sem 32GB), R540, R640 (5632) e R740 (sem 8GB), DL360 G10 (16GB e 32GB), DL380 G10 e R640 (7502)
(só 32GB).

## Para revisar no WooCommerce (não alterado)

- Textos do bloco de garantia com erros de digitação ("especifica", "duvida", "Todos equipamento").
- Descrições de componentes com o texto de outra empresa: "Somos GPC | PECASDATACENTER — Maior
  estoque de peças para seu DataCenter".
- Variações sem preço (DL380 G10: 8GB e 16GB; DL360 G10: 8GB).
- 21 das 23 imagens destacadas de componentes têm só 300 × 300 px (as fotos ficam ampliadas e um pouco suaves).

# Carrinho (`/carrinho/`)

Referência: a página publicada (lida pelo endereço `http://` em 09/11/2026, com o carrinho vazio), a
Store API do WooCommerce (lista de rotas e o carrinho vazio, só leitura), o código da Store API do
WooCommerce 8.2 e o do plugin "WooCommerce Order on WhatsApp" 2.3.2 (públicos). Nenhum produto foi
adicionado a carrinho algum da loja real; as alterações foram validadas com a Store API simulada no
formato do WooCommerce (`tests/e2e/store-mock.ts`).

## O que a página original tinha

- Página 5290 do WordPress ("Carrinho"), com o widget de carrinho do Elementor Pro (uma coluna):
  o carrinho clássico do WooCommerce. Vazio: "Your cart is currently empty." e "Return to shop"
  (para `/servidores/`).
- Com itens (o All in One SEO guardou um retrato na descrição da página): colunas "Remover item,
  Imagem de miniatura, Produto, Preço, Quantidade, Subtotal", "Atualizar o carrinho", o botão
  "Orçamento pelo WhatsApp" (plugin "WooCommerce Order on WhatsApp"), "Total no carrinho" com
  Subtotal e Total, e "Avançar para o pagamento" (para `/finalizar-compra/`). Sem campo de cupom e
  sem cálculo de frete.
- `noindex`, título "Carrinho - MSSERVER", canonical e JSON-LD (BreadcrumbList, Organization,
  WebPage, WebSite).
- Finalização de compra (`/finalizar-compra/`) no WordPress, com o meio de pagamento
  `woo_paypal_stripe_gateway_set`.

## O que foi preservado

- O endereço, o título, o `noindex`, o canonical e o JSON-LD.
- O mesmo carrinho: os itens são os da sessão do WooCommerce (a mesma da finalização de compra),
  lidos e alterados pela Store API; preços, subtotais e total são os que o WooCommerce calcula.
- As colunas (Produto, Preço, Quantidade, Subtotal, remover), "Total no carrinho" com Subtotal e
  Total, "Avançar para o pagamento" (hoje "Avançar para o orçamento", que leva à finalização de orçamento), "Orçamento pelo WhatsApp" e, vazio,
  a mensagem e o caminho para `/servidores/`, com os textos do WooCommerce em português.
- Sem cupom e sem frete na tela, como no original (se a loja passar a aplicar cupom, taxa, frete ou
  imposto, as linhas aparecem no total com os valores do WooCommerce).

## O que mudou

- **Visual** no sistema do site: abertura azul-marinho, lista em cartão (tabela no desktop, cartões
  no celular), resumo ao lado que acompanha a rolagem, estados de carregando, vazio e loja
  indisponível.
- **Quantidade e remoção sem "Atualizar o carrinho":** a alteração vai à loja ao parar de clicar, e
  os totais voltam dela; remover mostra "“Produto” removido. Desfazer?", como no WooCommerce.
- **Itens levam às páginas de produto deste site**, com a foto do catálogo.
- **"Orçamento pelo WhatsApp":** a mensagem no formato do plugin ("-> quantidade x produto = preço"
  por item e o total). O número e a mensagem de abertura configurados no plugin não são públicos;
  foram usados o WhatsApp e a mensagem que o site já usa ("Ola! Mensagem vinda do site.") —
  confirmar com a MSSERVER (`src/data/carrinho.ts`). O rótulo do total ficou em português ("Total do
  carrinho:"; o plugin escreve "Cart Total:") e a opção vai uma vez só ("R210 - 16GB", em vez de
  "R210 - 16GB 16gb").
- **"Orçamento" nas páginas de produto:** adiciona pela Store API e abre o carrinho (com o aviso
  "“Produto” foi adicionado ao seu carrinho."). Sem JavaScript, ou sem a loja no mesmo endereço, o
  formulário original vai para a finalização de compra do WordPress (que adiciona e mostra a
  finalização), já que `/carrinho/` passa a ser esta página. *(Substituído em 17/11/2026: sem a loja,
  o pedido do produto vai pelo WhatsApp; nenhum caminho leva ao checkout. Ver o fim deste documento.)*
- **"Orçamento" do catálogo** (5 produtos com preço): `/carrinho/?add-to-cart=ID` neste site; o
  carrinho adiciona ao abrir e limpa o endereço (recarregar não adiciona de novo).
- **Descrição de SEO:** a do All in One SEO era o retrato de um carrinho antigo ("Rack Dell r610 -
  8GB R$ 1.200,00…"), com produto e preço de outra época; saiu da meta description e do JSON-LD.

# Finalização de orçamento (`/finalizar-compra/`)

A MSSERVER não recebe pagamentos pelo site: o objetivo é gerar solicitações de orçamento para o
comercial. O fluxo é catálogo → carrinho (revisar, mudar quantidades, remover) → finalização de
orçamento (resumo e dados de contato) → WhatsApp do comercial, com a solicitação montada.

## O que a página original tinha

- Página 4822 do WordPress ("Finalização de compra"): a finalização clássica do WooCommerce, com dados
  de cobrança, a forma de pagamento `woo_paypal_stripe_gateway_set` ("Credit Card", com número, validade
  e código do cartão) e "Place order". Título "Finalização de compra - MSSERVER", robots
  `max-image-preview:large`, canonical e JSON-LD.

## O que foi mantido

- O endereço (`/finalizar-compra/`), o canonical, o robots e o JSON-LD do All in One SEO (com o nome
  da página atualizado para "Finalização de orçamento", como o título).
- O carrinho do WooCommerce como fonte: os itens, as opções escolhidas, as quantidades, os preços, os
  subtotais e o total são os que a Store API devolve para a sessão do carrinho; a marca é a categoria
  Dell, HP ou IBM do produto no WooCommerce (sincronizada no catálogo). Nada é calculado ou digitado à
  mão, e a página não altera nada na loja (só lê o carrinho).
- O WhatsApp do site: o mesmo número de todos os botões de WhatsApp (plugin Click to Chat, rodapé e o
  "Orçamento pelo WhatsApp" do carrinho, `5511985991837`).

## O que mudou

- **Propósito:** de finalização de compra para solicitação de orçamento. Saíram os dados de cobrança e
  endereço, a forma de pagamento, os campos de cartão, o cupom, o frete e o envio do pedido ao
  WooCommerce (nenhum pedido é criado). Entraram o resumo da solicitação, os dados de contato (nome
  completo, empresa, e-mail corporativo, WhatsApp e observações opcionais) e "Solicitar orçamento pelo
  WhatsApp".
- **Mensagem:** "Olá! Gostaria de solicitar um orçamento…", dados do solicitante, cada produto (nome,
  marca e código quando existem, configuração, quantidade, valor unitário, subtotal e o link da
  página), resumo (quantidade de itens e valor total estimado, com as linhas de cupom, taxa, entrega ou
  imposto se o carrinho tiver), observações ("Nenhuma." se em branco) e "Gostaria de receber mais
  informações e condições comerciais sobre esses produtos."
- **Carrinho:** o botão passou de "Avançar para o pagamento" para "Avançar para o orçamento"; sem
  JavaScript, o aviso do carrinho oferece o WhatsApp em vez da finalização de compra do WordPress.
- **Título:** "Finalização de orçamento - MSSERVER" (era "Finalização de compra - MSSERVER").

## Dados que não existem no WooCommerce (não foram inventados)

- **Código/modelo:** nenhum dos 74 produtos nem das 100 variações tem SKU cadastrado (consulta à Store
  API em 12/11/2026). O modelo faz parte do nome ("Servidor Dell PowerEdge R210"). A linha
  "Código/modelo" aparece sozinha, no resumo e na mensagem, quando o SKU for cadastrado.
- **Marca:** só os servidores estão nas categorias Dell, HP ou IBM (50 de 74 produtos). Nos
  componentes, a marca aparece só no nome ("Bateria Dell…"), então a linha "Marca" não aparece.

## Pontos para decidir (não alterados)

- **Caminhos de reserva que ainda levam à finalização de compra do WordPress** (com a forma de
  pagamento): o "Orçamento" das páginas de produto sem JavaScript (POST em `/finalizar-compra/`) e o
  carrinho quando a Store API não responde no endereço (`?add-to-cart=`). Ficam como estavam nas páginas
  já aprovadas; podem passar a oferecer o WhatsApp. *(Resolvido em 17/11/2026: os dois passaram a
  oferecer o WhatsApp.)*
- **"Orçamento pelo WhatsApp" do carrinho** continua (envio direto, no formato do plugin do
  WordPress); a finalização de orçamento é o caminho com os dados de contato.
- **Número do comercial:** confirmar que é o `5511985991837` (o do site); o do plugin "WooCommerce
  Order on WhatsApp" não é público.

## Teste real (12/11/2026)

- **Primeira versão (finalização de compra, já substituída):** um pedido de teste foi enviado à loja,
  autorizado ("Pedido teste sem pagar"), às 09:47 (horário de Brasília), com o cartão de teste de
  recusa 4000 0000 0000 0002: nome "TESTE NOVA FINALIZACAO – NAO PROCESSAR",
  `teste-finalizacao@example.com`, 1 × Bateria Dell nu209, R$ 350,00. A forma de pagamento respondeu
  "Error processing checkout" sem número de pedido. **Para a equipe:** o pedido deve estar em
  WooCommerce → Pedidos como "Pendente" (ou "Malsucedido"); cancele ou exclua.
- **Finalização de orçamento:** com a sessão de carrinho de teste (1 × Bateria Dell nu209) e a Store
  API de produção, só leitura (qualquer requisição que não fosse leitura era bloqueada no teste): o
  resumo mostrou o item, R$ 350,00 (o preço da Store API para o produto 7820: 35000 BRL), 1 item e o
  total; sem dados, o WhatsApp não abriu; com os dados, a mensagem foi montada para
  `wa.me/5511985991837` (interceptada: nada foi enviado ao comercial). Também no celular, com a barra de
  envio. Esse teste mostrou que os nomes guardados na sessão do WooCommerce vêm com entidades HTML
  ("&#8211;"); a página passou a convertê-los. A jornada com vários produtos e quantidades foi testada
  com a Store API simulada (alterar o carrinho real exigiria gravar na loja).

## Atenção: forma de pagamento `woo_paypal_stripe_gateway_set` no WordPress

A finalização de orçamento não usa forma de pagamento. Ainda assim, a finalização de compra do
WordPress continua no ar (e é o destino dos caminhos de reserva acima), com uma forma de pagamento que
recebe número do cartão, validade e código direto no servidor da loja, sem script do Stripe nem do
PayPal, por um plugin que não foi possível identificar de fora; com o certificado HTTPS vencido, pelo
`http://` esses dados trafegam sem criptografia. Recomendação: quem administra o WordPress deve
identificar o plugin, confirmar se é legítimo (ou desativar essa forma de pagamento, já que o site não
recebe pagamentos), verificar se há código malicioso e renovar o certificado HTTPS.

# Páginas de soluções (Nuvem Privada, Extensão de Garantia, Backup em Nuvem, Consultoria)

Referência: as quatro páginas publicadas, localizadas pelo menu "Soluções" do site e lidas em
12/11/2026 pelo endereço `http://` (só leitura: HTML, CSS do Elementor de cada página e imagens).
Validadas com `tests/e2e/solucoes.spec.ts` contra `tests/fixtures/original-solucoes.json`.

| Página | Endereço (mantido) | Página no WordPress |
| --- | --- | --- |
| Nuvem Privada | `/nuvem-privada/` | 7016 |
| Extensão de Garantia | `/extencao-de-garantia/` (o menu publicado aponta para `/extencao-de-garantia`, que redireciona) | 6727 |
| Backup em Nuvem | `/backup-em-nuvem/` | 6641 |
| Consultoria | `/consultoria-em-implantacao-de-servidores/` | 7247 |

## O que foi preservado (nas quatro)

- Título, descrição, robots, canonical e JSON-LD do All in One SEO.
- **Todos os textos**, na ordem de cada página, com as palavras, a pontuação e os erros (ver abaixo);
  a única mudança é tipográfica (CAIXA ALTA em caixa de frase), como na home e em "Sobre nós".
- **Todas as imagens** publicadas (`scripts/prepare-solucoes-assets.mjs`), inclusive os fundos de
  desktop e de celular: nenhuma substituída ou gerada; fotos e fundos em JPG, ícones e logos em PNG; a
  faixa de parceiros do Backup só perdeu a margem branca vazia em volta dos logos.
- **Botões e links**: mesmos textos e destinos (WhatsApp com a mensagem publicada; âncoras).
- **Âncoras**: `#funciona` (Garantia, "Porque contratar…"), `#orcamento` (Garantia, formulário) e
  `#contato` (Consultoria, formulário).
- **Vídeos**: os mesmos do YouTube (Garantia: `SgYdjULsbBg`; Backup: `ZebwXutm2Po`, começando aos 46 s,
  como no link publicado), com controles e sem tocar sozinhos.
- **Formulários**: o mesmo destino e os mesmos dados do widget do Elementor (`admin-ajax.php`,
  `post_id`, `form_id`, `referer_title`, `queried_id`, `form_fields[...]` com os ids publicados,
  `referrer`), os mesmos campos, nomes, textos de exemplo e obrigatórios, e a mensagem de sucesso que o
  servidor devolver. Quem recebe e o que acontece depois continua configurado no Elementor.

## Nuvem Privada

| Original | Exibido |
| --- | --- |
| Abertura "Nuvem Privada" + frase, sobre a arte da nuvem (desktop e celular) | Mesma arte e textos; botões "Monte a configuração ideal" (leva ao formulário) e "Entrar em contato" (o WhatsApp do fim da página) |
| "NUVEM PRIVADA / Monte a configuração ideal…" + formulário em etapas | "Nuvem privada" + o mesmo título; o formulário vira um configurador com resumo ao lado (ver abaixo) |
| "Uma nuvem feita para você" + texto + foto | Mesmo texto e foto; abaixo, as expressões que o texto manda especificar ("Latência de storage"…) |
| "A melhor performance pelo menor custo" + 3 itens com ícones | Mesmos itens e ícones, numerados |
| "Nossos Diferenciais": carrossel com 6 itens e ícones | Os 6 itens e ícones, todos à vista (grade 3 × 2) |
| "PARCEIROS / Juntos fazemos acontecer" + carrossel de 11 logos | "Parceiros" + o mesmo título; os 11 logos em faixa contínua (em grade, com redução de movimento) |
| "FALE COM UM ESPECIALISTA / Converse com um consultor…" + "ENTRAR EM CONTATO" | Mesmos textos e destino, sobre a mesma foto |

**Formulário (configurador).** Como no WordPress, são dois widgets: no desktop e no tablet, `1b2c23a`,
com listas suspensas (uma opção por etapa; a primeira já vem marcada, como numa lista suspensa); no
celular (até 767 px), `74046a9`, com caixas de seleção (várias por etapa). As etapas (Processador,
Memória, Armazenamento, IP, Contato), as opções e os valores enviados são os publicados — inclusive
os espaços que fazem parte dos valores ("8  Cores - 16 Threads", " 32 GB"). "Próximo" e "Anterior"
navegam como no Elementor (as etapas de configuração não são obrigatórias); Nome, E-mail e Telefone são
conferidos antes do envio.

## Extensão de Garantia

| Original | Exibido |
| --- | --- |
| "EXTENÇÃO DE GARANTIA" + título + "SAIBA MAIS" (`#funciona`), sobre a foto do rack (celular: arte da nuvem) | "Extenção de garantia" + o mesmo título (com o trecho "cobertura adicional de até 5 anos" grifado e um medidor de 5 anos) + "Saiba mais"; "Fale conosco" (o WhatsApp do fim) ao lado; as duas imagens |
| "PORQUE CONTRATAR A EXTENSÃO DE GARANTIA DA MSSERVER?" + 4 itens | Mesmo título e itens (com ícones), sobre o mesmo fundo |
| "FACILIDADE NA AQUISIÇÃO" + texto + celular com o app + QR code + "BAXE AGORA O APP!" | Mesmos textos e imagens; além do QR code, os selos da App Store e do Google Play com os links que o site já usa |
| "SAIBA MAIS SOBRE A EXTENSÃO DE GARANTIA MSSERVER!" + vídeo | Mesmo título e vídeo, sobre o mesmo fundo |
| "Ficou interessado…" + texto + formulário (Nome, Email, Telefone) | Mesmos textos e formulário (`f07f805`) |
| "Tem alguma dúvida sobre extensão de garantia?" + "FALE CONOSCO" | Mesmos textos e destino |

## Backup em Nuvem

| Original | Exibido |
| --- | --- |
| "CLOUD / BACKUP EM NUVEM" + texto + "SAIBA MAIS" (`#funciona`), sobre a capa (celular: arte da nuvem) | Mesmos textos e botão; a capa num círculo com anéis e as expressões "Criptografia de dados", "Redundância" e "Backups automáticos" (dos textos das vantagens); a arte do celular ao fundo no celular; "Fale conosco" (o WhatsApp do fim) ao lado |
| "5 VANTAGENS DE CONTRATAR O BACKUP EM NUVEM MSSERVER" + 5 itens com ícones | Mesmos itens e ícones, numerados, ligados por uma linha |
| "Evite perdas…" + 3 textos + formulário (Nome, Email, Telefone, Armazenamento) | Mesmos textos (o das certificações em destaque) e formulário (`58d3284`) |
| "SAIBA MAIS SOBRE NOSSA SOLUÇÃO DE BACKUP EM NUVEM" + vídeo | Mesmo título e vídeo |
| "Alguns de nossos parceiros" + faixa de logos | Mesmo título e imagem |
| "Tem alguma dúvida sobre nosso backup em nuvem?" + "FALE CONOSCO" | Mesmos textos e destino |

## Consultoria

| Original | Exibido |
| --- | --- |
| "CONSULTORIA" + título + texto + "Saiba mais" (`#contato`), sobre a foto (celular: outra) | Mesmos textos e botão; ao lado, a foto num quadro com as quatro frentes (com as fotos de cada uma) |
| Foto + "Eficiência Operacional:" + texto | Mesma foto e textos, em destaque |
| 4 frentes com fotos (Continuidade de Serviços, Projetos Personalizados, Multicloud e Nuvem Híbrida, Segurança de Dados) | Mesmas fotos e textos, numerados, com um ícone de apoio |
| "Ficou interessado…" + texto + formulário, sobre a foto de fundo (desktop e celular) | Mesmos textos, formulário (`716f78c`) e fotos |

## Textos em CAIXA ALTA (exibidos em caixa de frase)

| Original | Exibido |
| --- | --- |
| NUVEM PRIVADA / PARCEIROS / FALE COM UM ESPECIALISTA / ENTRAR EM CONTATO | Nuvem privada / Parceiros / Fale com um especialista / Entrar em contato |
| EXTENÇÃO DE GARANTIA / SAIBA MAIS / FALE CONOSCO | Extenção de garantia / Saiba mais / Fale conosco |
| PORQUE CONTRATAR A EXTENSÃO DE GARANTIA DA MSSERVER? | Porque contratar a extensão de garantia da MSSERVER? |
| FACILIDADE NA AQUISIÇÃO / BAXE AGORA O APP! | Facilidade na aquisição / Baxe agora o app! |
| SAIBA MAIS SOBRE A EXTENSÃO DE GARANTIA MSSERVER! | Saiba mais sobre a extensão de garantia MSSERVER! |
| CLOUD / BACKUP EM NUVEM / 5 VANTAGENS DE CONTRATAR O BACKUP EM NUVEM MSSERVER | Cloud / Backup em nuvem / 5 vantagens de contratar o backup em nuvem MSSERVER |
| SAIBA MAIS SOBRE NOSSA SOLUÇÃO DE BACKUP EM NUVEM | Saiba mais sobre nossa solução de backup em nuvem |
| CONSULTORIA | Consultoria |

## Erros mantidos (sugestões para a MSSERVER decidir)

- "**Extenção**" (título da página, rótulo e "Extenção de garantia da MSServer!"; o endereço também é
  `/extencao-de-garantia/`), "Proteja seu **servidore tenha**…", "**Non -Stop**", "os componentes **se**
  seu servidor", "usuários que **dispõe**", "**Porque** contratar…", "**Baxe** agora o app!".
- Backup: "Você não precisa **de** preocupar", "fazer o **dowload**".
- Nuvem Privada: "a prova de falhas" (sem crase); opção "**16 Cores, - 32 Threads**".
- "Preencha o formulário **ao lado**" (Garantia): no celular o formulário fica abaixo.

## Problemas encontrados (documentados, não corrigidos)

- **Backup: o "Saiba mais" da abertura aponta para `#funciona`, que não existe na página** (a página
  parece copiada da de Garantia, onde a âncora existe). O botão continua com o mesmo destino e não leva a
  lugar nenhum, como hoje.
- **Garantia e Backup: o "Fale conosco" abre o WhatsApp com "…gostaria de saber mais sobre Cloud"**,
  embora as páginas sejam de extensão de garantia e de backup.
- **Nuvem Privada: os dois formulários oferecem opções diferentes.** No desktop/tablet, núcleos
  (4 a 22 Cores), memória de 8 a 64 GB ou "OUTRO" e armazenamento de 300 GB a 2 TB ou "OUTRO"; no
  celular, modelos de processador (E3, E5, Silver, Platinum, Gold), memória de 16 a 64 GB e discos
  (SSD, NVME, HDD), várias opções por etapa, e as etapas sem nome. A página nova mantém cada conjunto
  na sua tela (o nome das etapas aparece também no celular).
- **Descrições de SEO** geradas automaticamente pelo All in One SEO a partir do começo do texto (com os
  títulos em caixa alta), e `og:image` em `http://`.
- **Menu do WordPress**: ainda aponta para "Servidores Dedicados" (`/servidores-dedicados/`, que
  continua no ar) e para a Soluções Cloud antiga (`/solucoes-cloud/`, no Elementor).

## O que mudou

- **Visual** na identidade do site, com composição própria por página (infraestrutura e configuração
  na Nuvem Privada; proteção e confiança na Garantia; proteção e recuperação no Backup; autoridade
  técnica na Consultoria): aberturas com as imagens publicadas, rótulos numerados das seções, cartões,
  ícones de apoio, animações discretas (que param com "reduzir movimento").
- **Carrosséis** (diferenciais e parceiros da Nuvem Privada) passam a mostrar todo o conteúdo.
- **Botões a mais, com textos e destinos que a página já tinha**: na abertura da Nuvem Privada ("Monte
  a configuração ideal", que leva ao formulário, e "Entrar em contato"); "Fale conosco" nas aberturas de
  Garantia e Backup.
- **Garantia**: selos da App Store e do Google Play (os links do app que o site já usa), já que o QR
  code não serve para quem está no celular.
- **Vídeos**: a capa do próprio vídeo; o player do YouTube carrega no clique.
- **Formulários**: conferência antes do envio (obrigatórios, e-mail e telefone, com a mesma regra do
  servidor do Elementor), estados de envio, sucesso e falha (dados mantidos e WhatsApp como
  alternativa); nada é dado como enviado sem a confirmação do servidor. O envio real não foi testado
  (não foram disparadas solicitações fictícias ao comercial): foi validado com o WordPress simulado, no
  formato de resposta do Elementor.

## Menu "Soluções" (todas as páginas)

Uma lista só, na ordem definida pela MSSERVER: Soluções Cloud (`/solucoes-cloud/`), Nuvem Privada,
Servidores Físicos (`/servidores-fisicos/`, no lugar de "Servidores Dedicados"), Aplicativo de Gestão
(`/aplicativo-ms-server/`, sem nenhuma alteração), Extensão de Garantia, Backup em Nuvem e Consultoria.
*(Em 18/11/2026, o Aplicativo de Gestão saiu deste menu, e Servidores Físicos passou a ser página do site: ver o fim deste documento.)*
O grupo "Servidores em Nuvem" saiu. As quatro páginas reconstruídas são links internos; na home, o
cartão "Consultoria" também passou a levar à página reconstruída (mesmo endereço em produção). O
conteúdo das páginas não foi alterado em relação a "servidores dedicados" (o termo não aparece nelas).

# Etapa de conclusão (17/11/2026)

Esta etapa partiu da auditoria de 15/11/2026 (`docs/AUDITORIA-2026-11-15.md`). Nenhuma página aprovada foi redesenhada. Abaixo, o que mudou e o que foi preservado em cada área. As decisões de escopo estão em `docs/ESTADO-DO-PROJETO.md`.

## Jornada comercial sem pagamento

- **Produto, sem a loja no endereço** (ou sem JavaScript): o formulário passou a abrir o WhatsApp do comercial (GET em `wa.me`) com o nome, a opção, a quantidade e o link do produto (`productQuoteText`, `src/data/produto.ts`). Antes, fazia POST para o checkout do WordPress. A página mostra o aviso "a loja não respondeu".
- **Carrinho, sem a loja no endereço:** o aviso oferece "Tentar de novo" e o pedido pelo WhatsApp. Se a pessoa veio de um link do catálogo, o produto vai na mensagem. Não há mais redirecionamento para o checkout do WordPress.
- **Finalização:** `noindex`. Continua sem nenhum campo de pagamento.
- **Atalho do carrinho no cabeçalho,** com a quantidade de itens. Ela é lida da Store API e acompanha as alterações, inclusive entre abas.
- **O que foi preservado:** sessão e nonce da Store API, produtos simples e variáveis, quantidades, totais do WooCommerce e a mensagem do WhatsApp.

## Cabeçalho e rodapé

- **Busca:**
  - continua no catálogo (`/servidores/?busca=`), agora com sugestões (`/busca.json`) e com os estados carregando, resultados, sem resultados e erro;
  - funciona com teclado e no celular (lupa que abre o campo);
  - o placeholder passou a "Pesquisar produtos…".
- **Rodapé:**
  - o ano do copyright é o corrente, atualizado também no navegador;
  - link "Política de privacidade" e, com rastreamento, "Preferências de cookies";
  - respiro à direita para o WhatsApp flutuante não cobrir textos.
- **WhatsApp flutuante:** dentro de uma região identificada ("Atendimento pelo WhatsApp"), para leitores de tela. Visual igual.

## Catálogo: formatos

- **Rack (37), Torre (13) e Escala Nuvem (8)** ganharam listagem própria nos endereços do WooCommerce (`/categoria-produto/rack/` etc.). Têm as mesmas ferramentas, paginação e ordenações das demais e entram no menu Servidores, no grupo "Por formato".
- **Contagens:** conferidas com a categoria do WooCommerce na sincronização.
- **Etiquetas de formato** nas páginas de produto levam à listagem.
- **`sem-categoria` e o produto "Fan Dell R520"** (sem categoria): não foram reconstruídos nem recategorizados (`docs/PENDENCIAS-EXTERNAS.md`, item 18).

## Blog

- **Páginas novas:**
  - listagem `/blog/`, com 12 por página e busca nos artigos;
  - categorias `/category/{slug}/`;
  - os 51 artigos em `/{slug}/`, nos mesmos endereços do WordPress.
- **Conteúdo sincronizado do WordPress** (`npm run sync:blog`): texto completo, imagem destacada, data, categorias e o SEO de cada artigo (título, descrição, canonical e JSON-LD do All in One SEO).
- **Conteúdo preservado:**
  - o texto não é editado: o HTML é limpo no build (`src/lib/post-html.ts`), sem scripts nem estilos embutidos;
  - imagens responsivas;
  - vídeos do YouTube mantidos.
- **Acréscimos:**
  - compartilhar;
  - anterior e seguinte;
  - leitura relacionada (mesma categoria);
  - chamada para orçamento.
- **Postagem 2116** ("servidores-usados-dell"), vazia no WordPress: publicada com `noindex` e um aviso.
- **Home e catálogo:** a seção de postagens da home e a barra do catálogo passaram a usar os mesmos dados do blog.

## Cases de sucesso

- **Conteúdo preservado:** textos, números, os seis cases e as imagens publicadas, conferidos contra `tests/fixtures/original-cases.json`.
- **Hierarquia:** abertura com os números, os cases em cartões (foto, setor, cliente e texto publicado), "como trabalhamos" e a chamada final com as certificações.
- **WhatsApp:** o botão apontava para `5511999999999`, um número fictício. Passou ao WhatsApp comercial do site. A confirmação está em `docs/PENDENCIAS-EXTERNAS.md`, item 15.
- **Certificações:** mantidas como publicadas. A confirmação está no item 17 das pendências.

## Suporte

Continua no Awesome Support do WordPress, com a identidade nova e em português pelo plugin `msserver-suporte` (`docs/SUPORTE.md`). Nenhuma tela ou campo do sistema de chamados foi removido.

## Soluções Cloud

- **Endereço oficial:** `/solucoes-cloud/` passou a ser a landing aprovada (`cloud-ms`, commit `3199d6f`), copiada para o build **sem alteração**, com canonical e `og:url` do endereço oficial.
- **Links atualizados:** o menu e o banner "Nuvem" da home, que levava a `/solucoes-cloud-msserver/`, passaram a apontar para ele.
- **URLs antigas:** recomendações de 301 em `docs/ROTEAMENTO.md`, seção 4. Os redirecionamentos não foram aplicados.

## Páginas novas do site

- **404:** mensagem, busca no catálogo e atalhos para as páginas principais.
- **Política de privacidade:** só a estrutura, com o conteúdo pendente marcado e `noindex` (`docs/PRIVACIDADE.md`).
- **Formulários:** link para a política ao lado do Orçamento, das soluções, do configurador e da finalização.

## Correções técnicas nas soluções (sem redesenho)

- **Consultoria:** a órbita animada aumentava a largura da página no celular, para 411 px, e deslocava o WhatsApp flutuante. Corrigido com `overflow-x: clip` na seção.
- **Medição:** os nomes de eventos dos botões seguem o padrão de `docs/TRACKING.md`.

## SEO

- **Indexação:**
  - `noindex` no carrinho, na finalização, na 404 e na política pendente;
  - canonical próprio nas páginas 2+ das listagens;
  - descrição em todas as listagens.
- **Arquivos gerados:**
  - `robots.txt` do site;
  - `sitemap-site.xml` com as páginas indexáveis do site novo.

  O sitemap do All in One SEO continua no WordPress.
- **Títulos:** os títulos duplicados entre produtos, como o R640, **não foram alterados**. Eles vêm do WooCommerce e do All in One SEO, e mudar nome ou slug exige avaliação.

# Landings de Servidores Físicos e Soluções Cloud (18/11/2026)

As duas landings aprovadas passaram a ser páginas do site (`docs/LANDINGS.md`).

**Preservado, sem alteração:**
- seções, ordem, textos, imagens, ilustrações, animações, simulador, CTAs e mensagens de WhatsApp;
- botão flutuante e responsividade.

A comparação pixel a pixel com os builds dos repositórios, em quatro larguras, deu 80 seções idênticas.

**O que mudou:**
- **Cabeçalho e rodapé:** são os do site. Saíram a navegação por âncoras, os botões do cabeçalho próprio e o rodapé próprio, com o link "Versão para Portugal".
- **Links para páginas que existem no site:** passaram a ser internos (Extensão de Garantia, Nuvem Privada, Consultoria, Backup), com os mesmos destinos.
- **Canonical:** o publicado, `/servidores-fisicos/` e `/solucoes-cloud/`.
- **Rastreamento:** segue o consentimento do site, sem o GTM próprio das landings.

**Menu Soluções:** o Aplicativo de Gestão saiu do menu, por decisão da MSSERVER. A página continua no WordPress, sem alteração, e com os links da home.

