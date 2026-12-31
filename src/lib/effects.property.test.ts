import { test } from '@fast-check/vitest';
import * as fc from 'fast-check';
import { expect } from 'vitest';
import { capImpacts } from './effects.ts';

test.prop([fc.array(fc.integer()), fc.integer({ min: 0, max: 20 })])(
  'the cap never keeps more than the maximum and keeps the newest',
  (list, max) => {
    const kept = capImpacts(list, max);
    expect(kept.length).toBeLessThanOrEqual(max);
    expect(kept.length).toBe(Math.min(list.length, max));
    expect(kept).toEqual(list.slice(list.length - kept.length));
  },
);
