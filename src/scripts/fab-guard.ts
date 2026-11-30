// O WhatsApp flutuante sai da frente enquanto cobriria os botões de uma área (ex.: quantidade e
// "Orçamento" na página do produto) e volta assim que deixa de cobrir. O contato continua na página.
// O agente do Leadster (src/scripts/leadster.ts), no mesmo canto, faz o mesmo com as mesmas áreas.
import { areaDoAgente, LEADSTER_MUDOU, recolherAgente } from './leadster';

export const overlaps = (a: DOMRect, b: DOMRect) => a.left < b.right && a.right > b.left && a.top < b.bottom && a.bottom > b.top;

export function guardFab(areas: () => (Element | null | undefined)[]) {
  const fab = document.querySelector<HTMLElement>('[data-wa-fab]');
  const covers = (box: DOMRect) =>
    areas().some((el) => {
      const r = el?.getBoundingClientRect();
      return !!r && r.height > 0 && overlaps(box, r);
    });
  const check = () => {
    if (fab) {
      const tuck = covers(fab.getBoundingClientRect());
      fab.style.opacity = tuck ? '0' : '';
      fab.style.transform = tuck ? 'translateY(14px) scale(0.92)' : '';
      fab.style.pointerEvents = tuck ? 'none' : '';
      fab.inert = tuck;
    }
    const agente = areaDoAgente();
    recolherAgente(!!agente && covers(agente));
  };
  let frame = 0;
  const schedule = () => {
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(check);
  };
  window.addEventListener('scroll', schedule, { passive: true });
  window.addEventListener('resize', schedule);
  window.addEventListener(LEADSTER_MUDOU, schedule);
  // O WhatsApp sobe acima do agente com uma transição: confere de novo no fim dela.
  fab?.addEventListener('transitionend', (e) => e.propertyName === 'bottom' && schedule());
  schedule();
  return schedule;
}
