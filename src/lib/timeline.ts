import type { Locale } from '../../config/site.ts';
import { formatDate } from './dates.ts';

/**
 * Timeline entries in the order of the history: by date, then by id. A
 * year-only date (`2007`) sorts before a day of that year (`2007-09-22`), and
 * the ids (`2009-1-spirit-lan`, `2009-2-on-pause`) settle the rest. The input
 * is left untouched.
 */
export function sortTimeline<T extends { id: string; date: string }>(
  entries: readonly T[],
): T[] {
  return [...entries].sort((a, b) => {
    if (a.date !== b.date) return a.date < b.date ? -1 : 1;
    if (a.id === b.id) return 0;
    return a.id < b.id ? -1 : 1;
  });
}

/** The date of an entry as shown to the reader: `2007`, or `22 septembre 2007`. */
export function timelineLabel(date: string, locale: Locale): string {
  return formatDate(date, locale, 'day');
}
