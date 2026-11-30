// @ts-check
import { defineConfig } from 'astro/config';

export default defineConfig({
  site: 'https://msserver.com.br',
  base: process.env.BASE_PATH || '/',
  // Pasta de saída: dist/ (padrão). O pacote do plugin do WordPress gera em dist-wp/
  // (scripts/package-site-novo.mjs), sem tocar no dist/ dos testes.
  outDir: process.env.OUT_DIR || './dist',
  trailingSlash: 'ignore',
  devToolbar: { enabled: false },
  build: {
    // CSS inline: uma requisição bloqueante a menos na primeira dobra.
    inlineStylesheets: 'always',
    // Prefixo dos arquivos gerados (/_astro/: imagens, fontes e scripts). Vazio: na raiz do site. No
    // plugin do WordPress, a pasta do plugin (/wp-content/plugins/msserver-site-novo/app), servida
    // como arquivo estático pelo servidor, sem passar pelo WordPress.
    ...(process.env.ASSETS_PREFIX ? { assetsPrefix: process.env.ASSETS_PREFIX } : {}),
  },
});
