import { describe, expect, it } from 'vitest';
import {
  canShowCrosshair,
  canShowImpact,
  capImpacts,
  IMPACT_LIFETIME_MS,
  MAX_IMPACTS,
} from './effects.ts';

describe('canShowCrosshair', () => {
  const all = { finePointer: true, hover: true, motionAllowed: true };

  it('shows for a fine, hovering pointer when motion is allowed', () => {
    expect(canShowCrosshair(all)).toBe(true);
  });

  it('does not show for a coarse pointer', () => {
    expect(canShowCrosshair({ ...all, finePointer: false })).toBe(false);
  });

  it('does not show when the pointer cannot hover', () => {
    expect(canShowCrosshair({ ...all, hover: false })).toBe(false);
  });

  it('does not show when motion is not allowed', () => {
    expect(canShowCrosshair({ ...all, motionAllowed: false })).toBe(false);
  });
});

describe('canShowImpact', () => {
  const click = { pointerType: 'mouse', button: 0, motionAllowed: true };

  it('leaves an impact for the main button of a mouse or a pen', () => {
    expect(canShowImpact(click)).toBe(true);
    expect(canShowImpact({ ...click, pointerType: 'pen' })).toBe(true);
  });

  it('leaves none for a finger', () => {
    expect(canShowImpact({ ...click, pointerType: 'touch' })).toBe(false);
  });

  it('leaves none for another button', () => {
    expect(canShowImpact({ ...click, button: 1 })).toBe(false);
    expect(canShowImpact({ ...click, button: 2 })).toBe(false);
  });

  it('leaves none when motion is not allowed', () => {
    expect(canShowImpact({ ...click, motionAllowed: false })).toBe(false);
  });
});

describe('capImpacts', () => {
  it('keeps the list when it is short enough', () => {
    expect(capImpacts([1, 2, 3], 8)).toEqual([1, 2, 3]);
    expect(capImpacts([1, 2, 3], 3)).toEqual([1, 2, 3]);
  });

  it('drops the oldest first', () => {
    expect(capImpacts([1, 2, 3, 4, 5], 3)).toEqual([3, 4, 5]);
  });

  it('keeps nothing when the cap is not positive', () => {
    expect(capImpacts([1, 2], 0)).toEqual([]);
    expect(capImpacts([1, 2], -1)).toEqual([]);
  });

  it('does not change the list it is given', () => {
    const list = [1, 2, 3, 4];
    capImpacts(list, 2);
    expect(list).toEqual([1, 2, 3, 4]);
  });
});

describe('parameters', () => {
  it('cap the impacts at 8 for 4 seconds', () => {
    expect(MAX_IMPACTS).toBe(8);
    expect(IMPACT_LIFETIME_MS).toBe(4000);
  });
});
