import { test } from '@fast-check/vitest';
import * as fc from 'fast-check';
import { expect } from 'vitest';
import { valueAt } from './countUp.ts';

const target = fc.integer({ min: 1, max: 100_000 });
const duration = fc.integer({ min: 1, max: 10_000 });
const elapsed = fc.double({ min: -1000, max: 20_000, noNaN: true });

test.prop([elapsed, duration, target])(
  'the figure is a whole number between 0 and the target',
  (time, total, goal) => {
    const value = valueAt(time, total, goal);
    expect(Number.isInteger(value)).toBe(true);
    expect(value).toBeGreaterThanOrEqual(0);
    expect(value).toBeLessThanOrEqual(goal);
  },
);

test.prop([elapsed, elapsed, duration, target])(
  'the figure never decreases as time goes on',
  (first, second, total, goal) => {
    const [early, late] = first <= second ? [first, second] : [second, first];
    expect(valueAt(early, total, goal)).toBeLessThanOrEqual(
      valueAt(late, total, goal),
    );
  },
);

test.prop([duration, target, fc.double({ min: 0, max: 50_000, noNaN: true })])(
  'the figure is exactly the target once the duration has passed',
  (total, goal, extra) => {
    expect(valueAt(total + extra, total, goal)).toBe(goal);
  },
);

test.prop([duration, target])(
  'the figure is below the target while time remains',
  (total, goal) => {
    expect(valueAt(0, total, goal)).toBe(0);
    expect(valueAt(total / 10, total, goal)).toBeLessThan(goal);
  },
);
