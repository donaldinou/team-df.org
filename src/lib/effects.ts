/** Most bullet impacts on screen at once (DRAFT(C-04): 8). */
export const MAX_IMPACTS = 8;

/** How long an impact stays on screen (DRAFT(C-04): 4 s). */
export const IMPACT_LIFETIME_MS = 4000;

/** What decides whether the crosshair follows the pointer. */
export interface CrosshairSignals {
  /** `(pointer: fine)` matches: a mouse or a trackpad is the main pointer. */
  finePointer: boolean;
  /** `(hover: hover)` matches: the pointer can hover. */
  hover: boolean;
  /** Motion is allowed (see src/lib/motion.ts). */
  motionAllowed: boolean;
}

/** The crosshair needs a fine, hovering pointer and motion. */
export function canShowCrosshair(signals: CrosshairSignals): boolean {
  return signals.finePointer && signals.hover && signals.motionAllowed;
}

/** What decides whether a press leaves a bullet impact. */
export interface ImpactSignals {
  /** `PointerEvent.pointerType`. */
  pointerType: string;
  /** `PointerEvent.button`: 0 is the main button. */
  button: number;
  /** Motion is allowed (see src/lib/motion.ts). */
  motionAllowed: boolean;
}

const FINE_POINTER_TYPES: readonly string[] = ['mouse', 'pen'];

/** Only the main button of a fine pointer (not a finger) leaves an impact. */
export function canShowImpact(signals: ImpactSignals): boolean {
  return (
    signals.motionAllowed &&
    signals.button === 0 &&
    FINE_POINTER_TYPES.includes(signals.pointerType)
  );
}

/** The newest `max` items of a list that is ordered from the oldest. */
export function capImpacts<T>(list: readonly T[], max: number): T[] {
  return max <= 0 ? [] : list.slice(-max);
}
