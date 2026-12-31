import { describe, expect, it } from 'vitest';
import {
  formatPercent,
  gaugeSegments,
  statsSummary,
  winRate,
} from './stats.ts';

const final = { matches: 649, wins: 408, losses: 204, draws: 37 };

describe('winRate', () => {
  it('gives the share of wins of the final statistics', () => {
    expect(winRate(final)).toBeCloseTo(62.87, 2);
  });

  it('is 0 when no match was played', () => {
    expect(winRate({ matches: 0, wins: 0, losses: 0, draws: 0 })).toBe(0);
  });

  it('is 100 when every match was won', () => {
    expect(winRate({ matches: 5, wins: 5, losses: 0, draws: 0 })).toBe(100);
  });
});

describe('gaugeSegments', () => {
  it('adds up to 100 for the final statistics', () => {
    expect(gaugeSegments(final)).toEqual({ wins: 63, losses: 31, draws: 6 });
  });

  it('gives each outcome its whole share when it divides evenly', () => {
    expect(gaugeSegments({ wins: 1, losses: 1, draws: 2 })).toEqual({
      wins: 25,
      losses: 25,
      draws: 50,
    });
  });

  it('gives the missing points to the largest remainders', () => {
    // 33.33 each: one point is left over and goes to the first outcome.
    expect(gaugeSegments({ wins: 1, losses: 1, draws: 1 })).toEqual({
      wins: 34,
      losses: 33,
      draws: 33,
    });
  });

  it('is all zero when no match was played', () => {
    expect(gaugeSegments({ wins: 0, losses: 0, draws: 0 })).toEqual({
      wins: 0,
      losses: 0,
      draws: 0,
    });
  });
});

describe('formatPercent', () => {
  it('writes one decimal with the separator of the language', () => {
    expect(formatPercent(winRate(final), 'en')).toBe('62.9%');
    expect(formatPercent(winRate(final), 'fr')).toMatch(/^62,9\s%$/u);
  });

  it('keeps the trailing zero', () => {
    expect(formatPercent(50, 'en')).toBe('50.0%');
    expect(formatPercent(0, 'en')).toBe('0.0%');
    expect(formatPercent(100, 'en')).toBe('100.0%');
  });
});

describe('statsSummary', () => {
  const stats = { ...final, asOf: '2009-08-11' };

  it('says the figures, the win rate and the day in French', () => {
    expect(statsSummary(stats, 'fr')).toMatch(
      /^649 matches\u00a0: 408 victoires, 204 défaites et 37 nuls, soit 62,9\s% de victoires\. Stats arrêtées le 11 août 2009\.$/u,
    );
  });

  it('says them in English', () => {
    expect(statsSummary(stats, 'en')).toBe(
      '649 matches: 408 wins, 204 losses and 37 draws, a win rate of 62.9%. Stats stopped on August 11, 2009.',
    );
  });
});
