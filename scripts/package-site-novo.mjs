// Empacota o site novo como plugin do WordPress (wordpress/msserver-site-novo): gera o build com os
// arquivos (/_astro/: imagens, fontes, scripts) apontando para a pasta do plugin, copia o build para
// site/, grava a lista de páginas (rotas.php) e os dados do pacote (build.json) e cria
// dist-plugins/msserver-site-novo.zip, pronto para "Plugins > Adicionar novo > Enviar plugin".
// Prévia, publicação e retorno ao site original ficam no painel do plugin (docs/PLUGIN-PUBLICACAO.md).
//
// Variáveis: PUBLIC_TRACKING=true inclui as ferramentas de medição (depois do consentimento); padrão
// false. O pacote sai sempre indexável (PUBLIC_NOINDEX=false): só é visto por todos quando publicado.
//
// Uso: npm run build:site-novo   (rode antes npm run sync:all e npm run validate:data -- --online)
import { execFileSync } from 'node:child_process';
import { cp, mkdir, readdir, readFile, rm, stat, writeFile } from 'node:fs/promises';
import path from 'node:path';

const ROOT = path.resolve(import.meta.dirname, '..');
const SLUG = 'msserver-site-novo';
const PREFIXO = `/wp-content/plugins/${SLUG}/site`;
const BUILD = path.join(ROOT, 'dist-wp');
const OUT_DIR = path.join(ROOT, 'dist-plugins');
const OUT = path.join(OUT_DIR, SLUG);
const rastreamento = process.env.PUBLIC_TRACKING === 'true';
// Agente do Leadster: no pacote, como no WordPress, a menos que PUBLIC_LEADSTER=false.
const leadster = process.env.PUBLIC_LEADSTER !== 'false';

// 1. Build com os arquivos na pasta do plugin.
await rm(BUILD, { recursive: true, force: true });
execFileSync(process.execPath, [path.join(ROOT, 'node_modules/astro/bin/astro.mjs'), 'build'], {
  cwd: ROOT,
  stdio: ['ignore', 'inherit', 'inherit'],
  env: { ...process.env, ASSETS_PREFIX: PREFIXO, OUT_DIR: './dist-wp', PUBLIC_NOINDEX: 'false', PUBLIC_TRACKING: rastreamento ? 'true' : 'false', PUBLIC_LEADSTER: leadster ? 'true' : 'false' },
});

// 2. Páginas e arquivos (as mesmas regras de scripts/routes.mjs): página = pasta com index.html;
//    arquivo = qualquer outro arquivo fora de /_astro/ (busca.json, sitemap, robots.txt, ícones).
//    Ficam de fora: /parciais/ (casca do plugin de suporte) e a 404.
const rotas = new Map();
async function walk(dir, rel) {
  for (const e of await readdir(dir, { withFileTypes: true })) {
    if (e.isDirectory()) {
      if (['_astro', 'parciais', '_rotas'].includes(e.name)) continue;
      await walk(path.join(dir, e.name), `${rel}${e.name}/`);
    } else if (e.name === 'index.html') rotas.set(rel, `${rel.slice(1)}index.html`);
    else if (e.name !== '404.html') rotas.set(`${rel}${e.name}`, `${rel.slice(1)}${e.name}`);
  }
}
await walk(BUILD, '/');
for (const r of ['/', '/servidores/', '/carrinho/', '/finalizar-compra/', '/solucoes-cloud/', '/servidores-fisicos/']) {
  if (!rotas.has(r)) throw new Error(`Build incompleto: falta ${r}`);
}
// Nada no HTML pode apontar para /_astro/ na raiz (só a pasta do plugin tem esses arquivos).
for (const [, arquivo] of rotas) {
  if (!/\.(html|json)$/.test(arquivo)) continue;
  const s = await readFile(path.join(BUILD, arquivo), 'utf8');
  if (/["'(,\s]\/_astro\//.test(s)) throw new Error(`${arquivo}: referência a /_astro/ fora da pasta do plugin`);
}

// 3. Plugin: código + build.
await rm(OUT, { recursive: true, force: true });
await rm(`${OUT}.zip`, { force: true });
await mkdir(OUT, { recursive: true });
await cp(path.join(ROOT, 'wordpress', SLUG), OUT, { recursive: true });
await cp(BUILD, path.join(OUT, 'site'), {
  recursive: true,
  filter: (src) => !/[\\/](parciais|_rotas)([\\/]|$)/.test(src) && !src.endsWith(`${path.sep}404.html`),
});

// Páginas do build fora dos buscadores pelo caminho do plugin (o endereço certo é o do site).
const robots = path.join(OUT, 'site', 'robots.txt');
const textoRobots = await readFile(robots, 'utf8');
await writeFile(robots, textoRobots.replace('Disallow: /parciais/\n', `Disallow: /parciais/\nDisallow: ${PREFIXO}/*.html\n`));
// Servidores Apache: as páginas só saem pelo plugin (no nginx, o canonical de cada página aponta o
// endereço certo).
await writeFile(path.join(OUT, 'site', '.htaccess'), '<FilesMatch "\\.(html|json|xml|txt)$">\n  Require all denied\n</FilesMatch>\n');
await writeFile(path.join(OUT, 'site', 'index.php'), '<?php\n// Silêncio.\n');

const php = (s) => `'${s.replace(/\\/g, '\\\\').replace(/'/g, "\\'")}'`;
const linhas = [...rotas].sort(([a], [b]) => a.localeCompare(b)).map(([r, f]) => `\t${php(r)} => ${php(f)},`);
await writeFile(
  path.join(OUT, 'rotas.php'),
  `<?php\n// Gerado por scripts/package-site-novo.mjs — não edite. Endereço do site => arquivo em site/.\ndefined( 'ABSPATH' ) || exit;\n\nreturn array(\n${linhas.join('\n')}\n);\n`,
);

const json = async (rel) => JSON.parse(await readFile(path.join(ROOT, rel), 'utf8'));
const dia = (iso) => (iso ? new Date(iso).toLocaleDateString('pt-BR', { timeZone: 'America/Sao_Paulo' }) : '—');
const paginas = [...rotas.keys()].filter((r) => r.endsWith('/')).length;
const build = {
  gerado_em: new Date().toISOString(),
  commit: execFileSync('git', ['rev-parse', '--short', 'HEAD'], { cwd: ROOT, encoding: 'utf8' }).trim(),
  paginas,
  arquivos: rotas.size - paginas,
  prefixo: PREFIXO,
  rastreamento,
  leadster,
  dados: {
    catalogo: dia((await json('src/data/catalog.json')).fetchedAt),
    blog: dia((await json('src/data/blog.json')).fetchedAt),
  },
};
await writeFile(path.join(OUT, 'build.json'), JSON.stringify(build, null, 2) + '\n');

// 4. Zip.
execFileSync('zip', ['-qr', `${SLUG}.zip`, SLUG], { cwd: OUT_DIR });
const mb = ((await stat(`${OUT}.zip`)).size / 1024 / 1024).toFixed(1);
console.log(`Plugin empacotado: dist-plugins/${SLUG}.zip (${mb} MB; ${paginas} páginas e ${build.arquivos} arquivos; medição ${rastreamento ? 'incluída' : 'desligada'}; agente do Leadster ${leadster ? 'incluído' : 'desligado'}; commit ${build.commit})`);
