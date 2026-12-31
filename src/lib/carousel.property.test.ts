import { test } from '@fast-check/vitest';
import * as fc from 'fast-check';
import { expect } from 'vitest';
import { mostVisibleIndex, nextIndex, previousIndex } from './carousel.ts';

const count = fc.integer({ min: 1, max: 50 });
const anyIndex = fc.integer({ min: -1000, max: 1000 });

test.prop([anyIndex, count])(
  'next and previous always land inside the slider',
  (current, total) => {
    for (const index of [
      nextIndex(current, total),
      previousIndex(current, total),
    ]) {
      expect(Number.isInteger(index)).toBe(true);
      expect(index).toBeGreaterThanOrEqual(0);
      expect(index).toBeLessThan(total);
    }
  },
);

test.prop([fc.nat(49), count])('previous undoes next', (current, total) => {
  const start = current % total;
  expect(previousIndex(nextIndex(start, total), total)).toBe(start);
  expect(nextIndex(previousIndex(start, total), total)).toBe(start);
});

test.prop([fc.nat(49), count])(
  'going next as many times as there are slides comes back to the start',
  (current, total) => {
    const start = current % total;
    let index = start;
    for (let step = 0; step < total; step += 1) index = nextIndex(index, total);
    expect(index).toBe(start);
  },
);

test.prop([
  fc.array(fc.double({ min: 0, max: 1, noNaN: true }), { minLength: 1 }),
])('the most visible slide has the largest ratio', (ratios) => {
  const index = mostVisibleIndex(ratios);
  expect(index).toBeGreaterThanOrEqual(0);
  expect(index).toBeLessThan(ratios.length);
  expect(ratios[index]).toBe(Math.max(...ratios));
  expect(ratios.indexOf(Math.max(...ratios))).toBe(index);
});
