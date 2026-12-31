// Client module: a bullet impact where a fine pointer presses the main button.
// The impacts live in the aria-hidden overlay of the layout, at most 8 at a
// time, each removed after 4 s. They are fixed on the screen, never part of the
// page flow, so they cannot change its height. No impact without motion.
import {
  canShowImpact,
  capImpacts,
  IMPACT_LIFETIME_MS,
  MAX_IMPACTS,
} from '../lib/effects.ts';
import { motionAllowed, onMotionChange } from './motion.ts';

const overlay = document.querySelector<HTMLElement>('[data-fx-overlay]');

if (overlay) {
  let impacts: HTMLElement[] = [];
  let count = 0;

  const drop = (impact: HTMLElement): void => {
    impact.remove();
    impacts = impacts.filter((other) => other !== impact);
  };

  document.addEventListener(
    'pointerdown',
    (event) => {
      const allowed = canShowImpact({
        pointerType: event.pointerType,
        button: event.button,
        motionAllowed: motionAllowed(),
      });
      if (!allowed) return;
      const impact = document.createElement('span');
      impact.className = 'fx-impact';
      impact.style.setProperty('--fx-x', `${String(event.clientX)}px`);
      impact.style.setProperty('--fx-y', `${String(event.clientY)}px`);
      // Each hole turns a different way (no random: the same click, the same hole).
      count += 1;
      impact.style.setProperty(
        '--fx-angle',
        `${String((count * 137) % 360)}deg`,
      );
      overlay.append(impact);
      const kept = capImpacts([...impacts, impact], MAX_IMPACTS);
      for (const old of impacts) {
        if (!kept.includes(old)) old.remove();
      }
      impacts = kept;
      window.setTimeout(() => {
        drop(impact);
      }, IMPACT_LIFETIME_MS);
    },
    { passive: true },
  );
  onMotionChange((allowed) => {
    if (!allowed) for (const impact of [...impacts]) drop(impact);
  });
}
