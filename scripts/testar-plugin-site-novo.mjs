// Testa o plugin empacotado (dist-plugins/msserver-site-novo) com um WordPress simulado
// (tests/wp-simulado) no servidor embutido do PHP: os arquivos do plugin saem direto, como no
// servidor real; o resto passa pelo "WordPress", que carrega o plugin. Confere o fluxo completo:
// site original, prévia (botão do painel e link), regras de endereço, publicação, arquivos,
// retorno ao original, desligamento de emergência, permissões e a página do painel — e abre a
// prévia num navegador para conferir que páginas, imagens, fontes e scripts carregam.
//
// Requisitos: php no PATH e o pacote gerado (npm run build:site-novo).
// Uso: npm run test:plugin
import { spawn, spawnSync } from 'node:child_process';
import { cp, mkdir, mkdtemp, readdir, readFile, rm, symlink, writeFile } from 'node:fs/promises';
import os from 'node:os';
import path from 'node:path';

const ROOT = path.resolve(import.meta.dirname, '..');
const PLUGIN = path.join(ROOT, 'dist-plugins', 'msserver-site-novo');
const PORT = Number(process.env.PLUGIN_TEST_PORT || 8095);
const BASE = `http://127.0.0.1:${PORT}`;

if (spawnSync('php', ['-v']).error) {
  console.log('php não encontrado no PATH: teste do plugin não executado.');
  process.exit(2);
}
await readFile(path.join(PLUGIN, 'rotas.php')).catch(() => {
  console.error('Pacote não encontrado: rode "npm run build:site-novo" antes.');
  process.exit(1);
});

// ——— WordPress simulado numa pasta temporária ———
const tmp = await mkdtemp(path.join(os.tmpdir(), 'msserver-wp-'));
await cp(path.join(ROOT, 'tests', 'wp-simulado'), tmp, { recursive: true });
await mkdir(path.join(tmp, 'wp-content', 'plugins'), { recursive: true });
await symlink(PLUGIN, path.join(tmp, 'wp-content', 'plugins', 'msserver-site-novo'), 'dir');
const opcoes = path.join(tmp, 'opcoes.json');
const servidor = spawn('php', ['-S', `127.0.0.1:${PORT}`, 'router.php'], {
  cwd: tmp,
  env: { ...process.env, PHP_CLI_SERVER_WORKERS: '6', MSSERVER_TESTE_OPCOES: opcoes },
  stdio: ['ignore', 'ignore', 'pipe'],
});
let logPhp = '';
servidor.stderr.on('data', (d) => (logPhp += d));
for (let i = 0; i < 50; i++) {
  try {
    await fetch(BASE + '/__pronto');
    break;
  } catch {
    await new Promise((r) => setTimeout(r, 100));
  }
}

const falhas = [];
const conferir = (ok, msg) => {
  console.log(`${ok ? '✓' : '✗'} ${msg}`);
  if (!ok) falhas.push(msg);
};
/** Requisição sem seguir redirecionamentos; cookies passados à mão. */
const req = async (metodo, url, { cookie = '', corpo } = {}) => {
  const r = await fetch(BASE + url, {
    method: metodo,
    redirect: 'manual',
    headers: { ...(cookie ? { Cookie: cookie } : {}), ...(corpo ? { 'Content-Type': 'application/x-www-form-urlencoded' } : {}) },
    body: corpo,
  });
  const texto = metodo === 'HEAD' ? '' : await r.text();
  return { status: r.status, h: r.headers, texto, cookies: r.headers.getSetCookie() };
};
const origem = (r) => (r.h.get('x-msserver-origem') === 'site-novo' ? 'novo' : r.h.get('x-msserver-origem') === 'suporte' ? 'suporte' : r.h.get('x-teste-origem') === 'wordpress' ? 'wp' : String(r.status));
const acao = (nome, cookie = 'teste_admin=1') => req('POST', '/wp-admin/admin-post.php', { cookie, corpo: `action=msserver_sn_${nome}&_wpnonce=nonce-msserver_sn_${nome}` });
const estado = async () => JSON.parse(await readFile(opcoes, 'utf8')).msserver_site_novo;
const cookieDe = (r) => (r.cookies.find((c) => c.startsWith('msserver_site_novo_previa=')) ?? '').split(';')[0];

try {
  // ——— 1. Ativação: nada muda para os visitantes ———
  await req('GET', '/__ativar');
  const e0 = await estado();
  conferir(e0.modo === 'original' && /^[0-9a-f]{64}$/.test(e0.token), 'ativação: modo original e token de prévia de 64 caracteres');
  for (const p of ['/', '/servidores/', '/solucoes-cloud/', '/servidores-fisicos/', '/busca.json']) {
    const r = await req('GET', p);
    conferir(origem(r) === 'wp', `original, sem prévia: ${p} → WordPress`);
  }

  const supOriginal = await req('GET', '/obter-suporte/');
  conferir(origem(supOriginal) === 'wp' && supOriginal.texto.includes('Submit</button>') && !supOriginal.texto.includes('%%MS_'), 'original, sem prévia: suporte com o tema atual e o Awesome Support como está');

  // ——— 2. Prévia pelo painel ———
  const semPermissao = await acao('previa_entrar', '');
  conferir(semPermissao.status === 403 && !cookieDe(semPermissao), 'sem permissão de administrador: a ação é recusada (403)');
  const nonceErrado = await req('POST', '/wp-admin/admin-post.php', { cookie: 'teste_admin=1', corpo: 'action=msserver_sn_publicar&_wpnonce=x' });
  conferir(nonceErrado.status === 403 && (await estado()).modo === 'original', 'nonce inválido: publicar é recusado');
  const entrar = await acao('previa_entrar');
  const previa = cookieDe(entrar);
  conferir(entrar.status === 302 && entrar.h.get('location') === `${BASE}/` && previa === `msserver_site_novo_previa=${e0.token}`, '"Ver prévia": cookie da prévia e volta para a home');
  conferir(/HttpOnly/i.test(entrar.cookies.join(';')) && /SameSite=Lax/i.test(entrar.cookies.join(';')), 'cookie da prévia: HttpOnly e SameSite=Lax');
  const home = await req('GET', '/', { cookie: previa });
  conferir(origem(home) === 'novo' && home.status === 200, 'prévia: / → site novo');
  conferir(home.texto.includes('id="msserver-previa"') && home.texto.includes('Sair da prévia'), 'prévia: faixa de prévia na página');
  conferir(/no-store/.test(home.h.get('cache-control') ?? '') && /noindex/.test(home.h.get('x-robots-tag') ?? ''), 'prévia: sem cache e fora dos buscadores');
  conferir(home.texto.includes('<meta name="generator" content="Astro'), 'prévia: a home servida é a do build');
  conferir(origem(await req('GET', '/')) === 'wp', 'prévia: sem o cookie, o mesmo endereço continua no WordPress');

  // Suporte na prévia: casca do site novo, conteúdo e nonces do Awesome Support, medição do WordPress uma vez.
  const sup = await req('GET', '/obter-suporte/', { cookie: previa });
  const t = sup.texto;
  conferir(origem(sup) === 'suporte' && sup.status === 200, 'prévia: /obter-suporte/ com a identidade nova (continua no WordPress)');
  conferir(t.includes('class="site-header') && t.includes('<h1 id="sup-title" class="cat-title">Obter suporte</h1>') && t.includes('data-sup-content'), 'suporte na prévia: cabeçalho, abertura e área de conteúdo do site novo');
  conferir(t.includes('Entrar</button>') && t.includes('Criar cadastro') && t.includes('value="nonce-login"'), 'suporte na prévia: login do Awesome Support em português, com o nonce intacto');
  conferir(!/%%MS_|msserver-wp-head|data-msserver-wp-footer/.test(t), 'suporte na prévia: nenhum marcador da casca sobrando');
  conferir(!/hello-elementor|elementor-frontend|global-styles-css|ht_ctc_app_js/.test(t) && /awesome-support\/assets\/public\/css\/public\.css/.test(t) && /public-dist\.js/.test(t) && /jquery\.min\.js/.test(t), 'suporte na prévia: sem os arquivos do tema e de outros plugins; com os do Awesome Support e do WordPress');
  conferir((t.match(/<!-- Google Tag Manager -->/g) ?? []).length === 1 && (t.match(/BEGIN LEADSTER SCRIPT/g) ?? []).length === 1, 'suporte na prévia: a medição e o Leadster do WordPress, uma vez cada');
  conferir(!t.includes("gtag('consent'") && t.includes('<script type="application/json" data-consent-config>{"enabled":false'), 'suporte na prévia: sem a medição e o aviso de cookies do site novo (nada em dobro)');
  conferir(t.includes('id="msserver-previa"') && /no-store/.test(sup.h.get('cache-control') ?? ''), 'suporte na prévia: faixa de prévia e sem cache');
  const supEnviar = await req('GET', '/enviar-chamado/', { cookie: previa });
  conferir(supEnviar.texto.includes('>Enviar chamado</h1>') && supEnviar.texto.includes('Assunto</label>') && supEnviar.texto.includes('value="nonce-chamado"') && supEnviar.texto.includes('Enviar</button>'), 'suporte na prévia: /enviar-chamado/ com o formulário do Awesome Support');
  const supLista = await req('GET', '/meus-chamados/', { cookie: previa });
  conferir(supLista.texto.includes('>Meus chamados</h1>') && supLista.texto.includes('id="wpas_ticketlist"') && !supLista.texto.includes('class="elementor"'), 'suporte na prévia: /meus-chamados/ com a lista (o shortcode, sem o layout do Elementor)');
  const supChamado = await req('GET', '/ticket/servidor-nao-liga/', { cookie: previa });
  conferir(origem(supChamado) === 'suporte' && supChamado.texto.includes('>Servidor não liga</h1>') && supChamado.texto.includes('Escreva uma resposta') && supChamado.texto.includes('value="nonce-resposta"'), 'suporte na prévia: um chamado, com histórico e resposta');
  conferir(origem(await req('GET', '/obter-suporte/')) === 'wp', 'suporte: sem o cookie da prévia, continua com o tema atual');

  // ——— 3. Link de prévia ———
  const link = await req('GET', `/servidores/?msserver-previa=${e0.token}&utm_source=equipe`);
  conferir(link.status === 302 && link.h.get('location') === '/servidores/?utm_source=equipe' && cookieDe(link) === previa, 'link de prévia: grava o cookie e tira o token do endereço');
  const errado = await req('GET', '/?msserver-previa=' + 'a'.repeat(64));
  conferir(!cookieDe(errado) || cookieDe(errado) === 'msserver_site_novo_previa=', 'link com token errado: não ativa a prévia');
  const sair = await req('GET', '/?msserver-previa=sair', { cookie: previa });
  conferir(sair.status === 302 && /msserver_site_novo_previa=(deleted)?;/.test(sair.cookies.join(';') + ';'), '"Sair da prévia": apaga o cookie');

  // ——— 4. Publicar ———
  const pub = await acao('publicar');
  conferir(pub.status === 302 && /msserver-sn=publicado/.test(pub.h.get('location') ?? ''), '"Publicar site novo": volta ao painel com a confirmação');
  conferir((await estado()).modo === 'publicado', 'publicado: modo gravado');
  const CASOS = [
    ['GET', '/', 'novo'],
    ['HEAD', '/', 'novo'],
    ['GET', '/?utm_source=google&gclid=1', 'novo'],
    ['GET', '/?s=r740', 'wp'],
    ['GET', '/?p=123', 'wp'],
    ['GET', '/?wc-ajax=get_refreshed_fragments', 'wp'],
    ['POST', '/', 'wp'],
    ['GET', '/sobre/', 'novo'],
    ['GET', '/servidores/', 'novo'],
    ['GET', '/servidores/?busca=r740&orderby=price', 'novo'],
    ['GET', '/servidores/?add-to-cart=7828', 'wp'],
    ['GET', '/servidores', 'wp'],
    ['GET', '/servidor/servidor-dell-r740/', 'novo'],
    ['GET', '/carrinho/', 'novo'],
    ['GET', '/carrinho/?add-to-cart=7828', 'novo'],
    ['POST', '/carrinho/', 'wp'],
    ['GET', '/finalizar-compra/', 'novo'],
    ['POST', '/finalizar-compra/', 'wp'],
    ['GET', '/finalizar-compra/order-received/1/?key=x', 'wp'],
    ['GET', '/solucoes-cloud/', 'novo'],
    ['GET', '/servidores-fisicos/', 'novo'],
    ['GET', '/blog/', 'novo'],
    ['GET', '/minha-conta/', 'wp'],
    ['GET', '/obter-suporte/', 'suporte'],
    ['POST', '/obter-suporte/', 'suporte'],
    ['GET', '/ticket/servidor-nao-liga/', 'suporte'],
    ['GET', '/aplicativo-ms-server/', 'wp'],
    ['GET', '/wp-json/wc/store/v1/cart', 'wp'],
    ['GET', '/sitemap.xml', 'wp'],
    ['GET', '/artigo-publicado-depois-do-pacote/', 'wp'],
    ['GET', '/parciais/suporte/', 'wp'],
    ['GET', '/busca.json', 'novo'],
    ['GET', '/robots.txt', 'novo'],
    ['GET', '/sitemap-site.xml', 'novo'],
    ['GET', '/favicon-32.png', 'novo'],
  ];
  for (const [m, url, esperado] of CASOS) {
    const r = await req(m, url);
    conferir(origem(r) === esperado, `publicado: ${m} ${url} → ${origem(r)} (esperado: ${esperado})`);
  }
  const pubHome = await req('GET', '/');
  conferir(!pubHome.texto.includes('msserver-previa') && /public, max-age=300/.test(pubHome.h.get('cache-control') ?? ''), 'publicado: sem a faixa de prévia, com cache curto');
  const supPub = await req('GET', '/meus-chamados/');
  conferir(supPub.texto.includes('>Meus chamados</h1>') && !supPub.texto.includes('msserver-previa'), 'publicado: suporte com a identidade nova para todos, sem a faixa de prévia');
  const head = await req('HEAD', '/sobre/');
  conferir(Number(head.h.get('content-length')) > 1000, 'HEAD: cabeçalhos com o tamanho da página, sem corpo');
  conferir(/^application\/json/.test((await req('GET', '/busca.json')).h.get('content-type') ?? ''), '/busca.json com Content-Type JSON');
  const robots = (await req('GET', '/robots.txt')).texto;
  conferir(robots.includes('Disallow: /wp-content/plugins/msserver-site-novo/site/*.html'), 'robots.txt: páginas pelo caminho do plugin fora dos buscadores');

  // Arquivos estáticos do build, servidos direto da pasta do plugin.
  const astro = (await readdir(path.join(PLUGIN, 'site', '_astro'))).filter((f) => /\.(js|woff2|webp)$/.test(f));
  for (const f of [astro.find((x) => x.endsWith('.js')), astro.find((x) => x.endsWith('.woff2')), astro.find((x) => x.endsWith('.webp'))]) {
    const r = await req('GET', `/wp-content/plugins/msserver-site-novo/site/_astro/${f}`);
    conferir(r.status === 200 && origem(r) === '200', `arquivo estático do plugin: ${f} → ${r.status}`);
  }

  // ——— 5. Painel ———
  const painel = await req('GET', '/wp-admin/admin.php?page=msserver-site-novo');
  for (const t of ['Site novo publicado', 'Voltar ao site original', 'Conferências antes de publicar', 'Pasta do plugin', 'Medição', 'Agente de atendimento do Leadster', 'Suporte na identidade nova', 'Histórico', 'Site novo publicado', 'MSSERVER_SITE_NOVO_DESLIGADO']) {
    conferir(painel.texto.includes(t), `painel: "${t}"`);
  }
  conferir(!/dashicons-dismiss/.test(painel.texto), 'painel: nenhuma conferência obrigatória com problema');

  // ——— 6. Desligamento de emergência (wp-config) ———
  await writeFile(path.join(tmp, 'desligado.flag'), '1');
  conferir(origem(await req('GET', '/')) === 'wp', 'MSSERVER_SITE_NOVO_DESLIGADO: publicado, mas o WordPress responde');
  conferir(origem(await req('GET', '/obter-suporte/')) === 'wp', 'MSSERVER_SITE_NOVO_DESLIGADO: o suporte volta ao tema atual');
  await rm(path.join(tmp, 'desligado.flag'));
  conferir(origem(await req('GET', '/')) === 'novo', 'sem a constante: o site novo volta');

  // Reativar o plugin (por exemplo, depois de uma desativação de emergência) não publica sozinho.
  await req('GET', '/__ativar');
  const reativado = await estado();
  conferir(reativado.modo === 'original' && reativado.token === e0.token && origem(await req('GET', '/')) === 'wp', 'reativar o plugin: volta ao site original, mantendo o link de prévia');
  await acao('publicar');

  // Plugin separado do suporte ainda ativo: este não age nas páginas de suporte, e o painel avisa.
  await writeFile(path.join(tmp, 'suporte-separado.flag'), '1');
  conferir(origem(await req('GET', '/obter-suporte/')) === 'wp', 'plugin separado do suporte ativo: o módulo de suporte deste plugin fica de lado');
  conferir((await req('GET', '/wp-admin/admin.php?page=msserver-site-novo')).texto.includes('Desative-o'), 'plugin separado do suporte ativo: o painel pede para desativá-lo');
  await rm(path.join(tmp, 'suporte-separado.flag'));
  conferir(origem(await req('GET', '/obter-suporte/')) === 'suporte', 'sem o plugin separado: o suporte volta à identidade nova');

  // ——— 7. Navegador: prévia com páginas, imagens, fontes e scripts do plugin ———
  await acao('original');
  conferir((await estado()).modo === 'original' && origem(await req('GET', '/')) === 'wp', '"Voltar ao site original": o WordPress volta na hora');
  conferir(origem(await req('GET', '/obter-suporte/')) === 'wp' && (await req('GET', '/obter-suporte/')).texto.includes('Submit</button>'), '"Voltar ao site original": o suporte volta ao tema atual (e o Awesome Support ao texto original)');
  const { chromium } = await import(path.join(ROOT, 'node_modules/playwright/index.mjs'));
  const browser = await chromium.launch(process.env.PW_CHROMIUM ? { executablePath: process.env.PW_CHROMIUM } : {});
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
  await ctx.addCookies([{ name: 'msserver_site_novo_previa', value: e0.token, url: BASE }]);
  const page = await ctx.newPage();
  await page.route(/^https?:\/\/(?!127\.0\.0\.1)/, (r) => r.abort());
  const erros = [];
  // Agente do Leadster: o script é pedido (e bloqueado aqui; nada chega ao Leadster).
  const leadster = [];
  page.on('request', (r) => r.url() === 'https://cdn.leadster.com.br/neurolead/neurolead.min.js' && leadster.push(r.url()));
  page.on('response', (r) => r.url().startsWith(BASE) && r.status() >= 400 && erros.push(`${r.status()} ${r.url()}`));
  page.on('pageerror', (e) => erros.push(String(e)));
  for (const p of ['/', '/servidor/servidor-dell-r740/', '/solucoes-cloud/', '/servidores-fisicos/', '/blog/', '/obter-suporte/']) {
    await page.goto(BASE + p);
    await page.evaluate(async () => {
      for (let y = 0; y < document.documentElement.scrollHeight; y += 700) {
        window.scrollTo(0, y);
        await new Promise((r) => setTimeout(r, 30));
      }
    });
    await page.waitForLoadState('networkidle');
    const info = await page.evaluate(() => ({
      // Imagens visíveis que não carregaram (a da janela de ampliação do produto fica vazia e oculta
      // até alguém abrir uma foto).
      quebradas: [...document.images].filter((i) => i.offsetParent !== null && i.complete && i.naturalWidth === 0).length,
      imagens: [...document.images].filter((i) => i.complete && i.naturalWidth > 0).length,
      fontes: [...document.fonts].filter((f) => f.status === 'loaded').length,
      faixa: !!document.querySelector('#msserver-previa[data-barra-inferior]'),
      neuroleadId: window.neuroleadId ?? null,
      doPlugin: [...document.images].filter((i) => i.currentSrc.includes('/wp-content/plugins/msserver-site-novo/site/_astro/')).length,
    }));
    conferir(info.quebradas === 0 && info.imagens > 0 && info.doPlugin > 0 && info.fontes >= 2 && info.faixa, `navegador, prévia ${p}: ${info.imagens} imagens (do plugin: ${info.doPlugin}), ${info.fontes} fontes, faixa de prévia`);
    conferir(info.neuroleadId === 'I3pl9UvfHdBTdQx6dyiMZXYlX' && leadster.length === 1, `navegador, prévia ${p}: agente do Leadster com o código do site atual (id da conta e o script pedido uma vez)`);
    leadster.length = 0;
  }
  // Busca do cabeçalho: o índice /busca.json sai pelo plugin.
  await page.goto(BASE + '/');
  await page.locator('#busca-produtos').fill('r740');
  await page.locator('[data-search-list] [role="option"]').first().waitFor({ timeout: 5000 }).catch(() => {});
  conferir((await page.locator('[data-search-list] [role="option"]').count()) > 0, 'navegador: sugestões da busca carregam (/busca.json pelo plugin)');
  // "Sair da prévia" na faixa.
  await page.locator('#msserver-previa a', { hasText: 'Sair da prévia' }).click();
  await page.waitForLoadState('load');
  conferir((await page.locator('h1').textContent())?.trim() === 'WordPress original', 'navegador: "Sair da prévia" volta ao site original');
  conferir(erros.length === 0, `navegador: nenhum erro de carregamento ou de script${erros.length ? ` (${erros.slice(0, 3).join(' | ')})` : ''}`);
  await browser.close();
} finally {
  servidor.kill();
  await rm(tmp, { recursive: true, force: true });
  if (/Fatal|Parse error|Warning|Deprecated|Notice/.test(logPhp)) console.log(logPhp.split('\n').filter((l) => /Fatal|Parse|Warning|Deprecated|Notice/.test(l)).slice(0, 10).join('\n'));
}
console.log(falhas.length ? `\n${falhas.length} verificação(ões) falharam.` : '\nPlugin conferido.');
process.exit(falhas.length ? 1 : 0);
