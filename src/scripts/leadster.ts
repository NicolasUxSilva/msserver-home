// Agente de atendimento do Leadster ("Ana - Msserver"), como no WordPress: o mesmo código de
// instalação (o script do Leadster com o id da conta) em todas as páginas. Se o agente aparece, em
// que telas (hoje, só no celular), quando e o que ele pergunta continua sendo decidido no painel do
// Leadster; nada disso fica no site.
//
// O agente fica no canto inferior direito, o mesmo do WhatsApp flutuante. Para os dois caberem:
//  - o WhatsApp fica acima do agente enquanto o agente está na tela (como no WordPress, em que o
//    WhatsApp fica mais alto que o agente);
//  - o agente sobe acima das barras fixas no rodapé da tela (marcadas com data-barra-inferior:
//    barra de envio da finalização, barra do simulador da landing Cloud, aviso de cookies e a faixa
//    da prévia do plugin), para não cobrir os botões delas;
//  - nas áreas de que o WhatsApp sai da frente (src/scripts/fab-guard.ts e o formulário de
//    orçamento), o agente também sai enquanto as cobriria, e volta em seguida;
//  - com o menu do celular aberto, o agente sai, como o WhatsApp.
// A conversa aberta nunca é escondida nem mexida: fica exatamente como o Leadster a desenha.

type Config = { enabled: boolean; id: string; src: string };

/** Avisado (em window) quando o agente aparece, some, muda de lugar ou abre o convite. */
export const LEADSTER_MUDOU = 'leadster:mudou';

const AVATAR = '.nld-chatbot > :is(.nld-avatar, .nld-avatar-medium, .nld-avatar-small)';
const FECHADO = '.nld-nodisplay, .nld-hidden-slide';
/** Espaço entre o agente e o que fica acima ou abaixo dele. */
const FOLGA = 12;

export function initLeadster() {
  const el = document.querySelector('[data-leadster-config]');
  if (!el) return;
  let cfg: Config;
  try {
    cfg = JSON.parse(el.textContent || '');
  } catch {
    return;
  }
  if (!cfg.enabled || !cfg.id || !cfg.src) return;
  carregar(cfg);
  acompanhar();
}

/** O mesmo código de instalação do WordPress (bloco "BEGIN LEADSTER SCRIPT"). */
function carregar({ id, src }: Config) {
  if (document.querySelector(`script[src="${src}"]`)) return;
  try {
    const head = document.head || document.getElementsByTagName('head')[0];
    const s = document.createElement('script');
    s.defer = true;
    s.setAttribute('type', 'text/javascript');
    s.setAttribute('src', src);
    (window as unknown as { neuroleadId: string }).neuroleadId = id;
    head.appendChild(s);
  } catch {
    /* como no código original: uma falha aqui não afeta a página */
  }
}

const temCaixa = (el: Element) => el.getClientRects().length > 0;

/** O botão do agente (com o convite), quando está na tela; null sem o agente ou com a conversa aberta. */
export function avatarDoAgente(): HTMLElement | null {
  const el = document.querySelector<HTMLElement>(AVATAR);
  return el && !el.matches(FECHADO) && temCaixa(el) ? el : null;
}

/** Conversa com o agente aberta (o Leadster esconde o botão enquanto ela está aberta). */
export function conversaAberta() {
  return [...document.querySelectorAll('.nld-chatbot .nld-conversation')].some((el) => !el.matches(FECHADO) && temCaixa(el));
}

/** Área do agente na tela: o botão e, quando aberto, o convite ao lado dele. */
export function areaDoAgente(): DOMRect | null {
  const avatar = avatarDoAgente();
  if (!avatar) return null;
  const r = avatar.getBoundingClientRect();
  let { left, top, right, bottom } = r;
  for (const el of avatar.querySelectorAll('.nld-chatbot-invite-container')) {
    const c = el.getBoundingClientRect();
    if (!c.width || !c.height || el.matches(FECHADO) || getComputedStyle(el).visibility === 'hidden') continue;
    left = Math.min(left, c.left);
    top = Math.min(top, c.top);
    right = Math.max(right, c.right);
    bottom = Math.max(bottom, c.bottom);
  }
  return new DOMRect(left, top, right - left, bottom - top);
}

/** Tira o agente da frente (sem fechar nada) enquanto ele cobriria uma área da página. */
export function recolherAgente(recolher: boolean) {
  document.documentElement.classList.toggle('leadster-recolhido', recolher && !conversaAberta());
}

function definir(nome: string, valor: string) {
  const s = document.documentElement.style;
  if (s.getPropertyValue(nome) === valor) return;
  if (valor) s.setProperty(nome, valor);
  else s.removeProperty(nome);
}

let ultimo = '';

/**
 * Posição do agente e do WhatsApp. As distâncias vêm do CSS do agente (bottom e altura), e não da
 * posição na tela, que muda durante as animações de entrada do Leadster.
 */
function ajustar() {
  const avatar = avatarDoAgente();
  if (!avatar) {
    // Com a conversa aberta, tudo fica como estava (o WhatsApp não desce para baixo da conversa).
    if (!conversaAberta()) {
      definir('--leadster-sobe', '');
      definir('--leadster-topo', '');
    }
    avisar('sem');
    return;
  }
  const base = parseFloat(getComputedStyle(avatar).bottom) || 0;
  const altura = avatar.offsetHeight;
  const vh = window.innerHeight;

  // Barras fixas no rodapé da tela (ocupam a largura da tela): o agente fica logo acima delas.
  // Uma barra que rola com a página (sticky fora da posição fixa) não conta.
  let sobe = 0;
  for (const barra of document.querySelectorAll<HTMLElement>('[data-barra-inferior]')) {
    const r = barra.getBoundingClientRect();
    if (!r.width || !r.height) continue;
    if (getComputedStyle(barra).position !== 'fixed' && r.bottom < vh - 2) continue;
    const topoDaBarra = vh - r.top;
    const pe = vh - r.bottom;
    if (topoDaBarra <= base || pe >= base + altura) continue;
    sobe = Math.max(sobe, Math.ceil(topoDaBarra + FOLGA - base));
  }
  definir('--leadster-sobe', sobe ? `${sobe}px` : '');

  // WhatsApp flutuante acima do agente, quando os dois ficam no mesmo lado da tela.
  const a = avatar.getBoundingClientRect();
  const mesmoLado = [...document.querySelectorAll('[data-wa-fab], [data-lp-fab]')].some((f) => {
    const r = f.getBoundingClientRect();
    return r.width > 0 && r.left < a.right && r.right > a.left;
  });
  definir('--leadster-topo', mesmoLado ? `${Math.ceil(base + sobe + altura)}px` : '');

  const area = areaDoAgente()!;
  avisar(`${sobe}|${mesmoLado}|${Math.round(area.left)}|${Math.round(area.top)}`);
}

function avisar(estado: string) {
  if (estado === ultimo) return;
  ultimo = estado;
  window.dispatchEvent(new Event(LEADSTER_MUDOU));
}

function acompanhar() {
  let quadro = 0;
  const agendar = () => {
    cancelAnimationFrame(quadro);
    quadro = requestAnimationFrame(ajustar);
  };

  // O Leadster acrescenta o agente ao fim do <body> depois de buscar a configuração no painel.
  let raiz: Element | null = null;
  const naRaiz = new MutationObserver(agendar);
  const procurar = () => {
    const r = document.querySelector('.nld-chatbot');
    if (!r || r === raiz) return;
    raiz = r;
    naRaiz.disconnect();
    naRaiz.observe(r, { subtree: true, childList: true, attributes: true, attributeFilter: ['class', 'style'] });
    r.addEventListener('animationend', agendar);
    agendar();
  };
  new MutationObserver(procurar).observe(document.body, { childList: true });
  procurar();

  // Barras que aparecem e somem (hidden) ou mudam de tamanho.
  const nasBarras = new MutationObserver(agendar);
  for (const el of document.querySelectorAll('[data-barra-inferior]')) nasBarras.observe(el, { attributes: true, attributeFilter: ['hidden', 'class', 'style'] });
  window.addEventListener('scroll', () => raiz && agendar(), { passive: true });
  window.addEventListener('resize', agendar);
}
