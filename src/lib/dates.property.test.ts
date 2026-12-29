import { test } from '@fast-check/vitest';
import * as fc from 'fast-check';
import { afterEach, expect, vi } from 'vitest';
import { LOCALES, type Locale } from '../../config/site.ts';
import { formatDate } from './dates.ts';

const locale = fc.constantFrom<Locale>(...LOCALES);
const isoDay = fc
  .date({
    min: new Date('1000-01-01T00:00:00Z'),
    max: new Date('9999-12-31T00:00:00Z'),
    noInvalidDate: true,
  })
  .map((date) => date.toISOString().slice(0, 10));
const isoYear = fc.integer({ min: 1000, max: 9999 }).map(String);
afterEach(() => {
  vi.unstubAllEnvs();
});

test.prop([isoDay, locale])(
  'formats any valid day without throwing and keeps its year',
  (day, target) => {
    const year = day.slice(0, 4);
    expect(formatDate(day, target, 'day')).toContain(year);
    expect(formatDate(day, target, 'year')).toContain(year);
  },
);

test.prop([isoYear, locale])(
  'year precision output contains the four-digit year',
  (year, target) => {
    expect(formatDate(year, target, 'year')).toContain(year);
  },
);

test.prop([
  isoDay,
  locale,
  fc.constantFrom('Pacific/Kiritimati', 'America/Los_Angeles', 'UTC'),
])('does not depend on the process time zone', (day, target, zone) => {
  const expected = formatDate(day, target, 'day');
  vi.stubEnv('TZ', zone);
  expect(formatDate(day, target, 'day')).toBe(expected);
  vi.stubEnv('TZ', 'Pacific/Honolulu');
  expect(formatDate(day, target, 'day')).toBe(expected);
});
