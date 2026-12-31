// Zod schemas of the content collections. This file must not import
// `astro:content` so Vitest and Node can load it; `src/content.config.ts`
// only wires loaders to these schemas.
import { z } from 'astro/zod';
import { isValidIsoDay, isValidIsoYear } from '../lib/dates.ts';

const text = z.string().trim().min(1);

/** A value written once per language. */
export function localized<T extends z.ZodType>(schema: T) {
  return z.object({ fr: schema, en: schema });
}

/** Marks sample data. Fixtures are fake and must never be published as content. */
const fixture = z.boolean().default(false);

const slug = z.string().regex(/^[a-z0-9]+(-[a-z0-9]+)*$/);
const isoDay = z
  .string()
  .refine(isValidIsoDay, 'Expected a valid YYYY-MM-DD day');
const count = z.number().int().nonnegative();

/**
 * The id of an entry (its file name) is the slug of the pseudo. It names the
 * illustration `src/assets/mascot/members/<id>.svg` and the anchor of the card.
 */
export const memberSchema = z.object({
  pseudo: text,
  /** Other names the history uses for the member (`Flag`, `Gont`...). */
  aliases: z.array(text).default([]),
  category: slug,
  /** DRAFT(C-15): position on the Team page, 1 for the first member of the first category. */
  order: z.number().int().positive(),
  /** The pun is untranslatable: both languages hold the same verbatim text. */
  rank: localized(text),
  bio: localized(text).optional(),
  /** Accessible description of the illustration of the member. */
  alt: localized(text),
  fixture,
});

export const quoteSchema = z.object({
  text: localized(text),
  author: text,
  context: localized(text).optional(),
  fixture,
});

export interface MatchTotals {
  matches: number;
  wins: number;
  losses: number;
  draws: number;
}

/** True when wins + losses + draws equals the number of matches. */
export function isConsistentStats(stats: MatchTotals): boolean {
  return stats.wins + stats.losses + stats.draws === stats.matches;
}

export const statsSchema = z
  .object({
    matches: count,
    wins: count,
    losses: count,
    draws: count,
    asOf: isoDay,
    fixture,
  })
  .refine(isConsistentStats, {
    error: 'wins + losses + draws must equal matches',
    path: ['matches'],
  });

export const timelineSchema = z.object({
  date: z
    .string()
    .refine(
      (value) => isValidIsoYear(value) || isValidIsoDay(value),
      'Expected YYYY or a valid YYYY-MM-DD day',
    ),
  text: localized(text),
  participants: z.array(text).default([]),
  fixture,
});
