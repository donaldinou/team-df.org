/** Time between two automatic slides (DRAFT(C-04): 6 s). */
export const AUTOPLAY_INTERVAL_MS = 6000;

/** Index brought back into 0..count-1 (the slider is circular). 0 when empty. */
function wrap(index: number, count: number): number {
  if (count <= 0) return 0;
  return ((index % count) + count) % count;
}

/** The slide after `current`; the last one is followed by the first. */
export function nextIndex(current: number, count: number): number {
  return wrap(current + 1, count);
}

/** The slide before `current`; the first one is preceded by the last. */
export function previousIndex(current: number, count: number): number {
  return wrap(current - 1, count);
}

/** What can stop the slider from advancing by itself. */
export interface AutoplayState {
  /** Motion is allowed (see src/lib/motion.ts). */
  motionAllowed: boolean;
  /** The visitor pressed the pause button. */
  paused: boolean;
  /** A mouse pointer is over the slider. */
  hovered: boolean;
  /** Keyboard focus is inside the slider. */
  focused: boolean;
  /** Number of slides. */
  count: number;
}

/**
 * Whether the slider advances by itself: only with motion allowed, more than
 * one slide, and while nothing (pause button, pointer, focus) holds it.
 */
export function shouldAutoplay(state: AutoplayState): boolean {
  return (
    state.count > 1 &&
    state.motionAllowed &&
    !state.paused &&
    !state.hovered &&
    !state.focused
  );
}

/**
 * Index of the slide that shows the most, from the intersection ratio of every
 * slide with the track. The first one wins a tie; 0 when there is no slide.
 */
export function mostVisibleIndex(ratios: readonly number[]): number {
  let best = 0;
  let bestRatio = -1;
  ratios.forEach((ratio, index) => {
    if (ratio > bestRatio) {
      best = index;
      bestRatio = ratio;
    }
  });
  return best;
}
