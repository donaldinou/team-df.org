import { test } from '@fast-check/vitest';
import * as fc from 'fast-check';
import { expect } from 'vitest';
import { isConsistentStats, statsSchema } from './schemas.ts';

const count = fc.integer({ min: 0, max: 100_000 });

test.prop([count, count, count])(
  'accepts a total equal to wins + losses + draws',
  (wins, losses, draws) => {
    const stats = { matches: wins + losses + draws, wins, losses, draws };
    expect(isConsistentStats(stats)).toBe(true);
    expect(
      statsSchema.safeParse({ ...stats, asOf: '2009-08-11' }).success,
    ).toBe(true);
  },
);

test.prop([count, count, count, fc.integer({ min: 1, max: 1000 })])(
  'rejects any other total',
  (wins, losses, draws, offset) => {
    const matches = wins + losses + draws + offset;
    const stats = { matches, wins, losses, draws };
    expect(isConsistentStats(stats)).toBe(false);
    expect(
      statsSchema.safeParse({ ...stats, asOf: '2009-08-11' }).success,
    ).toBe(false);
  },
);

test.prop([count, count, count, count])(
  'isConsistentStats agrees with the schema',
  (matches, wins, losses, draws) => {
    const stats = { matches, wins, losses, draws };
    const parsed = statsSchema.safeParse({ ...stats, asOf: '2009-08-11' });
    expect(parsed.success).toBe(isConsistentStats(stats));
  },
);
