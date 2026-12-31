// Client helper shared by the scripts that animate: reads the two things that
// can forbid motion (prefers-reduced-motion and the "stop animations" toggle)
// at the time of the call, and tells the listeners when either one changes.
// DRAFT(C-03): no animation library, see the header of src/styles/motion.css.
import { motionAllowed as decide } from '../lib/motion.ts';

const root = document.documentElement;
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

/** Whether scripted motion may run right now. */
export function motionAllowed(): boolean {
  return decide({
    reducedMotion: reducedMotion.matches,
    motionOff: root.dataset.motion === 'off',
  });
}

/** Calls `listener` with the new answer each time the visitor or the system changes it. */
export function onMotionChange(listener: (allowed: boolean) => void): void {
  const notify = (): void => {
    listener(motionAllowed());
  };
  reducedMotion.addEventListener('change', notify);
  new MutationObserver(notify).observe(root, {
    attributes: true,
    attributeFilter: ['data-motion'],
  });
}
