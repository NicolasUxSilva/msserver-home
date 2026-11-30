import { expect, test, type Page } from '@playwright/test';
import catalog from '../../src/data/catalog.json' with { type: 'json' };
import { line, mockStore } from './store-mock';

// Agente do Leadster ("Ana - Msserver"). O build dos testes sai sem o agente (PUBLIC_LEADSTER=false,
// playwright.config.ts); aqui a configuração da página é ligada na resposta e o script do Leadster é
// trocado por um simulado, com as classes e o CSS de posição do original (neurolead.min.js): nada
// chega ao Leadster e nenhuma conversa ou contato é criado.

const ID = 'I3pl9UvfHdBTdQx6dyiMZXYlX';
const SCRIPT = 'https://cdn.leadster.com.br/neurolead/neurolead.min.js';
const PRODUCTS = catalog.products as unknown as Record<string, { slug: string }>;

// Mesmo HTML e mesmas regras de posição do agente original (fixo à direita: 24px do rodapé da tela
// no computador e 48px no celular; conversa em tela cheia no celular).
const SIMULADO = `
(() => {
  const css = document.createElement('style');
  css.textContent = \`
    .nld-nodisplay { display: none !important; }
    .nld-chatbot { all: initial; font-size: initial; position: absolute; z-index: 9999999999; top: 0; left: 0; }
    .nld-chatbot > .nld-avatar { border-radius: 30px; display: inline-block; position: fixed; z-index: 32767; bottom: 24px; right: 18px; width: 60px; height: 60px; background: #f5a623; }
    .nld-chatbot .nld-chatbot-invite-container { position: absolute; right: 74px; top: 50%; width: 254px; height: 37px; transform: translateY(-50%); background: #eee; }
    .nld-chatbot .nld-conversation { width: 420px; height: 370px; z-index: 32767; position: fixed; bottom: 48px; right: 24px; background: #fff; }
    @media (max-width: 768px) {
      .nld-chatbot .nld-avatar { bottom: 48px; }
      .nld-chatbot .nld-conversation { width: auto; height: auto; left: 0; right: 0; top: 0; bottom: 0; }
    }\`;
  document.head.appendChild(css);
  const box = document.createElement('div');
  box.innerHTML = '<div class="nld-chatbot nld-nodisplay"><div class="nld-avatar nld-nodisplay nld-shown-slide"><div class="nld-chatbot-invite-container nld-nodisplay"></div></div><div class="nld-conversation nld-hidden-slide nld-nodisplay"></div></div>';
  const root = document.body.appendChild(box.firstElementChild);
  const avatar = root.querySelector('.nld-avatar');
  const conv = root.querySelector('.nld-conversation');
  window.__leadster = {
    id: window.neuroleadId,
    convite: () => root.querySelector('.nld-chatbot-invite-container').classList.remove('nld-nodisplay'),
    abrir: () => {
      conv.classList.remove('nld-hidden-slide', 'nld-nodisplay');
      conv.classList.add('nld-shown-slide');
      avatar.classList.add('nld-nodisplay', 'nld-hidden-slide');
      avatar.classList.remove('nld-shown-slide');
    },
    fechar: () => {
      conv.classList.remove('nld-shown-slide');
      conv.classList.add('nld-hidden-slide', 'nld-nodisplay');
      avatar.classList.remove('nld-nodisplay', 'nld-hidden-slide');
      avatar.classList.add('nld-shown-slide');
    },
  };
  setTimeout(() => {
    root.classList.remove('nld-nodisplay');
    avatar.classList.remove('nld-nodisplay');
  }, 300);
})();`;

type Leadster = { id: string; convite: () => void; abrir: () => void; fechar: () => void };
const agente = (page: Page) => page.locator('.nld-chatbot > .nld-avatar');
const chamar = (page: Page, fn: keyof Omit<Leadster, 'id'>) => page.evaluate((f) => (window as unknown as { __leadster: Leadster }).__leadster[f](), fn);

/** Liga o agente na página (como no build de produção) com o script simulado. */
async function ligar(page: Page) {
  const pedidos: string[] = [];
  page.on('request', (r) => /leadster\.com\.br/.test(r.url()) && pedidos.push(r.url()));
  await page.route(/leadster\.com\.br/, (r) => (r.request().url() === SCRIPT ? r.fulfill({ contentType: 'text/javascript', body: SIMULADO }) : r.abort()));
  await page.route(/^http:\/\/localhost:\d+\//, async (route) => {
    if (route.request().resourceType() !== 'document') return route.fallback();
    const res = await route.fetch();
    const html = (await res.text()).replace(/(data-leadster-config[^>]*>\{"enabled":)false/, '$1true');
    await route.fulfill({ response: res, body: html });
  });
  return pedidos;
}

type Caixa = { top: number; bottom: number; left: number; right: number };
const caixa = (page: Page, sel: string) =>
  page.locator(sel).first().evaluate((el) => {
    const r = el.getBoundingClientRect();
    return { top: r.top, bottom: r.bottom, left: r.left, right: r.right };
  });
const cruzam = (a: Caixa, b: Caixa) => a.left < b.right && a.right > b.left && a.top < b.bottom && a.bottom > b.top;

/** O WhatsApp flutuante (do site ou da landing) fica inteiro acima do agente, com folga. */
async function whatsappAcima(page: Page, fab: string) {
  await expect
    .poll(async () => {
      const [w, a] = [await caixa(page, fab), await caixa(page, '.nld-chatbot > .nld-avatar')];
      return w.bottom <= a.top - 8 && w.left < a.right && w.right > a.left;
    })
    .toBe(true);
}

test.beforeEach(async ({ page }) => {
  await page.route(/googletag|google-analytics|facebook|clarity|cloudfront|youtube|ytimg|msserver\.com\.br|wa\.me/, (r) => r.abort());
});

test('build dos testes: sem o agente (nada é pedido ao Leadster)', async ({ page }) => {
  const pedidos: string[] = [];
  page.on('request', (r) => /leadster\.com\.br/.test(r.url()) && pedidos.push(r.url()));
  await page.goto('/sobre/');
  const cfg = JSON.parse((await page.locator('[data-leadster-config]').textContent())!);
  expect(cfg).toEqual({ enabled: false, id: ID, src: SCRIPT });
  await page.waitForTimeout(800);
  expect(pedidos).toEqual([]);
  expect(await page.evaluate(() => 'neuroleadId' in window)).toBe(false);
});

test('mesmo código do WordPress: o script do Leadster com o id da conta, uma vez por página', async ({ page }) => {
  const pedidos = await ligar(page);
  for (const url of ['/', '/servidores-fisicos/', '/solucoes-cloud/', '/blog/', '/carrinho/']) {
    pedidos.length = 0;
    await page.goto(url);
    await expect(agente(page)).toBeVisible();
    expect(pedidos, url).toEqual([SCRIPT]);
    const script = page.locator(`script[src="${SCRIPT}"]`);
    await expect(script).toHaveCount(1);
    expect(await script.evaluate((s: HTMLScriptElement) => [s.defer, s.type, s.parentElement!.tagName])).toEqual([true, 'text/javascript', 'HEAD']);
    expect(await page.evaluate(() => (window as unknown as { __leadster: Leadster }).__leadster.id)).toBe(ID);
  }
});

test('o WhatsApp flutuante fica acima do agente (páginas, home e landings), sem cobrir nem ser coberto', async ({ page }) => {
  await ligar(page);
  for (const url of ['/sobre/', '/']) {
    await page.goto(url);
    await expect(agente(page)).toBeVisible();
    await whatsappAcima(page, '[data-wa-fab]');
  }
  for (const url of ['/servidores-fisicos/', '/solucoes-cloud/']) {
    await page.goto(url);
    await expect(agente(page)).toBeVisible();
    // O botão da landing aparece depois do hero.
    await page.locator('#inicio').evaluate((el) => window.scrollTo(0, el.getBoundingClientRect().bottom + window.scrollY + 40));
    await expect(page.locator('[data-lp-fab]')).toBeVisible();
    await whatsappAcima(page, '[data-lp-fab]');
  }
});

test('sem o agente na tela, o WhatsApp volta ao lugar de sempre; a conversa aberta não é mexida', async ({ page }) => {
  await ligar(page);
  await page.goto('/sobre/');
  const fab = page.locator('[data-wa-fab]');
  await expect(fab).toHaveClass(/is-visible/);
  const vh = page.viewportSize()!.height;
  await expect(agente(page)).toBeVisible();
  await whatsappAcima(page, '[data-wa-fab]');
  await page.waitForTimeout(700); // fim da transição de subida do WhatsApp
  const acima = await caixa(page, '[data-wa-fab]');

  // Conversa aberta (o Leadster esconde o botão): nada muda no WhatsApp e a conversa fica visível.
  await chamar(page, 'abrir');
  await expect(page.locator('.nld-conversation')).toBeVisible();
  await page.waitForTimeout(600);
  expect((await caixa(page, '[data-wa-fab]')).bottom).toBeCloseTo(acima.bottom, 0);
  await expect(page.locator('html')).not.toHaveClass(/leadster-recolhido/);

  await chamar(page, 'fechar');
  await expect(agente(page)).toBeVisible();
  await whatsappAcima(page, '[data-wa-fab]');

  // Agente fora da página: o WhatsApp desce para o canto.
  await page.evaluate(() => document.querySelector('.nld-chatbot')!.remove());
  await page.evaluate(() => window.dispatchEvent(new Event('resize')));
  await expect.poll(async () => vh - (await caixa(page, '[data-wa-fab]')).bottom).toBeLessThan(40);
});

test('o agente fica acima da barra de envio da finalização (celular)', async ({ page, isMobile }) => {
  test.skip(!isMobile, 'a barra de envio só existe no celular e no tablet');
  await ligar(page);
  await mockStore(page, { lines: [line(5421, 2)] });
  await page.goto('/finalizar-compra/');
  await expect(page.locator('[data-fo]')).toHaveAttribute('data-state', 'ready');
  await page.evaluate(() => window.scrollTo(0, 0));
  const barra = page.locator('[data-fo-bar]');
  await expect(barra).toBeVisible();
  await expect(agente(page)).toBeVisible();
  await expect.poll(async () => (await caixa(page, '.nld-chatbot > .nld-avatar')).bottom <= (await caixa(page, '[data-fo-bar]')).top - 8).toBe(true);
  await whatsappAcima(page, '[data-wa-fab]');
  // O botão da barra fica livre: o que está no centro dele é o próprio botão.
  expect(
    await page.locator('[data-fo-bar-cta]').evaluate((b) => {
      const r = b.getBoundingClientRect();
      return b.contains(document.elementFromPoint(r.right - 8, r.top + r.height / 2));
    }),
  ).toBe(true);

  // Sem a barra, o agente volta ao lugar dele (48px do rodapé da tela).
  await page.locator('[data-fo-cta]').scrollIntoViewIfNeeded();
  await expect(barra).toBeHidden();
  const vh = page.viewportSize()!.height;
  await expect.poll(async () => Math.round(vh - (await caixa(page, '.nld-chatbot > .nld-avatar')).bottom)).toBe(48);
});

test('o agente fica acima da barra do simulador da landing Cloud enquanto ela está presa ao rodapé (celular)', async ({ page, isMobile }) => {
  test.skip(!isMobile, 'a barra do simulador só existe no celular');
  await ligar(page);
  await page.goto('/solucoes-cloud/');
  await expect(agente(page)).toBeVisible();
  await page.locator('#simulador').evaluate((el) => window.scrollTo(0, el.getBoundingClientRect().top + window.scrollY + 200));
  const vh = page.viewportSize()!.height;
  await expect.poll(async () => Math.round((await caixa(page, '[data-mobilebar]')).bottom)).toBe(vh);
  await expect.poll(async () => (await caixa(page, '.nld-chatbot > .nld-avatar')).bottom <= (await caixa(page, '[data-mobilebar]')).top - 8).toBe(true);
  // Depois do simulador, a barra rola com a página e o agente volta ao lugar dele.
  await page.locator('#simulador').evaluate((el) => window.scrollTo(0, el.getBoundingClientRect().bottom + window.scrollY + 200));
  await expect.poll(async () => Math.round(vh - (await caixa(page, '.nld-chatbot > .nld-avatar')).bottom)).toBe(48);
});

test('o agente sai da frente dos botões do produto (como o WhatsApp) e volta em seguida', async ({ page, isMobile }) => {
  test.skip(!isMobile, 'no computador a área de compra fica fixa no alto da coluna, longe do agente');
  await ligar(page);
  await page.goto(`/servidor/${PRODUCTS[4827].slug}/`);
  await expect(agente(page)).toHaveCount(1);
  // No pé da página, longe da área de compra, o agente está na tela.
  const pe = () => page.evaluate(() => window.scrollTo({ top: document.documentElement.scrollHeight, behavior: 'instant' }));
  await pe();
  await expect(agente(page)).toBeVisible();
  await chamar(page, 'convite');
  const html = page.locator('html');
  // Rola até a área de compra ficar sob o agente.
  await page.evaluate(() => {
    const area = document.querySelector('.pd-actions')!.getBoundingClientRect();
    const a = document.querySelector('.nld-chatbot > .nld-avatar')!.getBoundingClientRect();
    window.scrollBy({ top: area.top + area.height / 2 - (a.top + a.height / 2), behavior: 'instant' });
  });
  expect(cruzam(await caixa(page, '.pd-actions'), await caixa(page, '.nld-chatbot > .nld-avatar'))).toBe(true);
  await expect(html).toHaveClass(/leadster-recolhido/);
  await expect(agente(page)).toBeHidden();
  // A área fica clicável: o que está sob o lugar do agente é a própria página.
  const a = await caixa(page, '.nld-chatbot > .nld-avatar');
  expect(await page.evaluate(([x, y]) => !document.elementFromPoint(x, y)?.closest('.nld-chatbot'), [(a.left + a.right) / 2, (a.top + a.bottom) / 2])).toBe(true);
  // Longe da área, volta.
  await pe();
  await expect(html).not.toHaveClass(/leadster-recolhido/);
  await expect(agente(page)).toBeVisible();
});

test('formulário de orçamento: o agente sai enquanto a pessoa digita no celular', async ({ page, isMobile }) => {
  test.skip(!isMobile, 'só em telas de toque');
  await ligar(page);
  await page.goto('/orcamento/');
  await expect(agente(page)).toBeVisible();
  await page.locator('[data-quote-form] input:visible').first().focus();
  await expect(page.locator('html')).toHaveClass(/leadster-recolhido/);
  await page.evaluate(() => (document.activeElement as HTMLElement).blur());
  await expect(page.locator('html')).not.toHaveClass(/leadster-recolhido/);
  await expect(agente(page)).toBeVisible();
});

test('menu do celular aberto: o agente sai, como o WhatsApp', async ({ page, isMobile }) => {
  test.skip(!isMobile, 'menu do celular');
  await ligar(page);
  await page.goto('/sobre/');
  await expect(agente(page)).toBeVisible();
  await page.locator('[data-menu-toggle]').click();
  await expect(page.locator('html')).toHaveClass(/menu-open/);
  await expect(agente(page)).toBeHidden();
  await page.keyboard.press('Escape');
  await expect(page.locator('html')).not.toHaveClass(/menu-open/);
  await expect(agente(page)).toBeVisible();
});

test('convite do agente não cria rolagem lateral nem cobre o WhatsApp', async ({ page }) => {
  await ligar(page);
  await page.goto('/sobre/');
  await expect(agente(page)).toBeVisible();
  await chamar(page, 'convite');
  await whatsappAcima(page, '[data-wa-fab]');
  expect(cruzam(await caixa(page, '.nld-chatbot-invite-container'), await caixa(page, '[data-wa-fab]'))).toBe(false);
  expect(await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth)).toBeLessThanOrEqual(0);
});
