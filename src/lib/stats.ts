import { LOCALE_TAGS, type Locale } from '../../config/site.ts';
import { getDictionary, interpolate } from '../i18n/index.ts';
import { formatDate } from './dates.ts';

export interface MatchCounts {
  wins: number;
  losses: number;
  draws: number;
}

/** Share of won matches, from 0 to 100 (not rounded). 0 when no match was played. */
export function winRate(stats: MatchCounts & { matches: number }): number {
  if (stats.matches === 0) return 0;
  return (stats.wins / stats.matches) * 100;
}

/**
 * Whole percentages of wins, losses and draws that add up to exactly 100
 * (largest remainder method), for the widths of a gauge. All zero when no
 * match was played.
 */
export function gaugeSegments(stats: MatchCounts): MatchCounts {
  const counts = [stats.wins, stats.losses, stats.draws];
  const total = counts.reduce((sum, count) => sum + count, 0);
  if (total === 0) return { wins: 0, losses: 0, draws: 0 };
  const shares = counts.map((count) => ({
    floor: Math.floor((count * 100) / total),
    remainder: (count * 100) % total,
  }));
  const missing = 100 - shares.reduce((sum, { floor }) => sum + floor, 0);
  const byRemainder = shares
    .map((share, index) => ({ index, remainder: share.remainder }))
    .sort((a, b) => b.remainder - a.remainder || a.index - b.index);
  for (const { index } of byRemainder.slice(0, missing)) {
    const share = shares[index];
    if (share !== undefined) share.floor += 1;
  }
  const [wins = 0, losses = 0, draws = 0] = shares.map(({ floor }) => floor);
  return { wins, losses, draws };
}

/** A percentage (0 to 100) with one decimal in the format of the language. */
export function formatPercent(value: number, locale: Locale): string {
  return new Intl.NumberFormat(LOCALE_TAGS[locale], {
    style: 'percent',
    minimumFractionDigits: 1,
    maximumFractionDigits: 1,
  }).format(value / 100);
}

/**
 * The statistics as one sentence: the figures, the win rate and the day they
 * stopped. It is the text alternative of the stats block and its text in the
 * llms files.
 */
export function statsSummary(
  stats: MatchCounts & { matches: number; asOf: string },
  locale: Locale,
): string {
  return interpolate(getDictionary(locale).home.stats.summary, {
    matches: stats.matches,
    wins: stats.wins,
    losses: stats.losses,
    draws: stats.draws,
    rate: formatPercent(winRate(stats), locale),
    date: formatDate(stats.asOf, locale, 'day'),
  });
}
