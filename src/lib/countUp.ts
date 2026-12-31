/** Duration of the count-up of the stats figures (DRAFT(C-04): 1.6 s). */
export const COUNT_UP_DURATION_MS = 1600;

/** Easing that starts fast and settles (cubic, same curve as the CSS gauge). */
export function easeOutCubic(progress: number): number {
  if (!(progress > 0)) return 0;
  if (progress >= 1) return 1;
  return 1 - (1 - progress) ** 3;
}

/**
 * The figure shown `elapsed` ms after the start of a count-up to `target`
 * (a whole number): a whole number that never decreases, never exceeds the
 * target, and is exactly the target once `duration` has passed.
 */
export function valueAt(
  elapsed: number,
  duration: number,
  target: number,
): number {
  if (target <= 0) return 0;
  if (duration <= 0 || elapsed >= duration) return target;
  if (!(elapsed > 0)) return 0;
  return Math.min(
    target,
    Math.floor(target * easeOutCubic(elapsed / duration)),
  );
}
