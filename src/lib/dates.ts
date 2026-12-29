import { LOCALE_TAGS, type Locale } from '../../config/site.ts';

export type DatePrecision = 'year' | 'day';

const YEAR = /^(\d{4})$/;
const DAY = /^(\d{4})-(\d{2})-(\d{2})$/;

function isValidYear(year: number): boolean {
  return year >= 1000 && year <= 9999;
}

/** True for `YYYY` (1000-9999). */
export function isValidIsoYear(value: string): boolean {
  return YEAR.test(value) && isValidYear(Number(value));
}

/** True for a real calendar day written `YYYY-MM-DD` (year 1000-9999). */
export function isValidIsoDay(value: string): boolean {
  const match = DAY.exec(value);
  if (match === null) return false;
  const [year, month, day] = match.slice(1).map(Number) as [
    number,
    number,
    number,
  ];
  if (!isValidYear(year)) return false;
  const date = new Date(Date.UTC(year, month - 1, day));
  return (
    date.getUTCFullYear() === year &&
    date.getUTCMonth() === month - 1 &&
    date.getUTCDate() === day
  );
}

/**
 * Formats `YYYY` or `YYYY-MM-DD` for a locale, in UTC so the result does not
 * depend on the machine time zone. `day` precision on a year-only value falls
 * back to the year. Throws a RangeError on anything else.
 */
export function formatDate(
  iso: string,
  locale: Locale,
  precision: DatePrecision,
): string {
  const tag = LOCALE_TAGS[locale];
  if (isValidIsoYear(iso)) {
    return formatYear(Number(iso), tag);
  }
  if (!isValidIsoDay(iso)) {
    throw new RangeError(`Invalid ISO date: ${iso}`);
  }
  const [year, month, day] = iso.split('-').map(Number) as [
    number,
    number,
    number,
  ];
  if (precision === 'year') return formatYear(year, tag);
  return new Intl.DateTimeFormat(tag, {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    timeZone: 'UTC',
  }).format(new Date(Date.UTC(year, month - 1, day)));
}

function formatYear(year: number, tag: string): string {
  return new Intl.DateTimeFormat(tag, {
    year: 'numeric',
    timeZone: 'UTC',
  }).format(new Date(Date.UTC(year, 0, 1)));
}
