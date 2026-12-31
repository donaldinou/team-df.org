// Client module: a reticle that follows a fine, hovering pointer. It sits in
// the aria-hidden overlay of the layout, never takes the pointer (pointer-events
// none) and never replaces the native cursor. Nothing happens without motion
// (prefers-reduced-motion, "stop animations"): the overlay is also hidden by CSS.
import { canShowCrosshair } from '../lib/effects.ts';
import { motionAllowed, onMotionChange } from './motion.ts';

const overlay = document.querySelector<HTMLElement>('[data-fx-overlay]');
const crosshair = overlay?.querySelector<HTMLElement>('[data-fx-crosshair]');

if (overlay && crosshair) {
  const finePointer = window.matchMedia('(pointer: fine)');
  const hover = window.matchMedia('(hover: hover)');
  let frame: number | undefined;
  let x = 0;
  let y = 0;

  const hide = (): void => {
    delete overlay.dataset.crosshair;
  };

  const place = (): void => {
    frame = undefined;
    crosshair.style.setProperty('--fx-x', `${String(x)}px`);
    crosshair.style.setProperty('--fx-y', `${String(y)}px`);
  };

  document.addEventListener(
    'pointermove',
    (event) => {
      const allowed = canShowCrosshair({
        finePointer: finePointer.matches,
        hover: hover.matches,
        motionAllowed: motionAllowed(),
      });
      if (!allowed || event.pointerType !== 'mouse') {
        hide();
        return;
      }
      x = event.clientX;
      y = event.clientY;
      overlay.dataset.crosshair = 'on';
      frame ??= requestAnimationFrame(place);
    },
    { passive: true },
  );
  // The pointer left the page: nothing to point at.
  document.documentElement.addEventListener('pointerleave', hide);
  onMotionChange((allowed) => {
    if (!allowed) hide();
  });
}
