/** What decides whether decorative motion may run. */
export interface MotionSignals {
  /** `prefers-reduced-motion: reduce` matches. */
  reducedMotion: boolean;
  /** The "stop animations" toggle is on (`html[data-motion='off']`). */
  motionOff: boolean;
}

/**
 * Whether scripted motion (auto-advance, count-up, crosshair, impacts) may
 * run. Same rule as the CSS gates in src/styles/motion.css: the system asks
 * for no reduced motion and the visitor did not stop the animations.
 */
export function motionAllowed(signals: MotionSignals): boolean {
  return !signals.reducedMotion && !signals.motionOff;
}
