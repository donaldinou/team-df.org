import { test } from '@fast-check/vitest';
import * as fc from 'fast-check';
import { expect } from 'vitest';
import { isConsistentStats } from '../content/schemas.ts';
import { gaugeSegments, winRate } from './stats.ts';

const count = fc.integer({ min: 0, max: 100_000 });
const played = fc
  .tuple(count, count, count)
  .filter(([wins, losses, draws]) => wins + losses + draws > 0);

test.prop([count, count, count])(
  'the win rate stays between 0 and 100',
  (wins, losses, draws) => {
    const matches = wins + losses + draws;
    const rate = winRate({ matches, wins, losses, draws });
    expect(rate).toBeGreaterThanOrEqual(0);
    expect(rate).toBeLessThanOrEqual(100);
  },
);

test.prop([count, count, count])(
  'the win rate times the matches gives back the wins',
  (wins, losses, draws) => {
    const stats = { matches: wins + losses + draws, wins, losses, draws };
    expect(isConsistentStats(stats)).toBe(true);
    expect((winRate(stats) * stats.matches) / 100).toBeCloseTo(wins, 6);
  },
);

test.prop([played])(
  'the gauge segments are whole numbers that add up to 100',
  ([wins, losses, draws]) => {
    const segments = gaugeSegments({ wins, losses, draws });
    const values = [segments.wins, segments.losses, segments.draws];
    expect(values.reduce((sum, value) => sum + value, 0)).toBe(100);
    for (const value of values) {
      expect(Number.isInteger(value)).toBe(true);
      expect(value).toBeGreaterThanOrEqual(0);
    }
  },
);

test.prop([played])(
  'a gauge segment is within one point of its exact share',
  ([wins, losses, draws]) => {
    const total = wins + losses + draws;
    const segments = gaugeSegments({ wins, losses, draws });
    expect(Math.abs(segments.wins - (wins * 100) / total)).toBeLessThan(1);
    expect(Math.abs(segments.losses - (losses * 100) / total)).toBeLessThan(1);
    expect(Math.abs(segments.draws - (draws * 100) / total)).toBeLessThan(1);
  },
);
