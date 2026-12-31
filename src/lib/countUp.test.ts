import { describe, expect, it } from 'vitest';
import { COUNT_UP_DURATION_MS, easeOutCubic, valueAt } from './countUp.ts';

describe('easeOutCubic', () => {
  it('goes from 0 to 1', () => {
    expect(easeOutCubic(0)).toBe(0);
    expect(easeOutCubic(1)).toBe(1);
  });

  it('is already past the middle at half the time', () => {
    expect(easeOutCubic(0.5)).toBeCloseTo(0.875, 10);
  });

  it('clamps what is out of range and what is not a number', () => {
    expect(easeOutCubic(-3)).toBe(0);
    expect(easeOutCubic(7)).toBe(1);
    expect(easeOutCubic(Number.NaN)).toBe(0);
  });
});

describe('valueAt', () => {
  it('starts at 0 and ends exactly on the target', () => {
    expect(valueAt(0, COUNT_UP_DURATION_MS, 408)).toBe(0);
    expect(valueAt(COUNT_UP_DURATION_MS, COUNT_UP_DURATION_MS, 408)).toBe(408);
    expect(valueAt(COUNT_UP_DURATION_MS * 5, COUNT_UP_DURATION_MS, 408)).toBe(
      408,
    );
  });

  it('shows a whole number in between', () => {
    const value = valueAt(400, COUNT_UP_DURATION_MS, 649);
    expect(Number.isInteger(value)).toBe(true);
    expect(value).toBeGreaterThan(0);
    expect(value).toBeLessThan(649);
  });

  it('answers 0 before the start and for a target that is not positive', () => {
    expect(valueAt(-50, COUNT_UP_DURATION_MS, 37)).toBe(0);
    expect(valueAt(Number.NaN, COUNT_UP_DURATION_MS, 37)).toBe(0);
    expect(valueAt(500, COUNT_UP_DURATION_MS, 0)).toBe(0);
    expect(valueAt(500, COUNT_UP_DURATION_MS, -4)).toBe(0);
  });

  it('jumps to the target when there is no duration', () => {
    expect(valueAt(0, 0, 37)).toBe(37);
    expect(valueAt(10, -1, 37)).toBe(37);
  });

  it('lasts 1.6 seconds', () => {
    expect(COUNT_UP_DURATION_MS).toBe(1600);
  });
});
