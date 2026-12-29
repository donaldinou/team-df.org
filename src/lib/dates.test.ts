import { describe, expect, it } from 'vitest';
import { formatDate, isValidIsoDay, isValidIsoYear } from './dates.ts';

describe('isValidIsoDay', () => {
  it.each(['2000-01-01', '2004-02-29', '9999-12-31', '1000-01-01'])(
    'accepts %s',
    (value) => {
      expect(isValidIsoDay(value)).toBe(true);
    },
  );

  it.each([
    '2001-02-29',
    '2000-13-01',
    '2000-00-10',
    '2000-01-32',
    '0999-01-01',
    '2000-1-1',
    '2000',
    '',
    'not a date',
    '2000-01-01T00:00:00Z',
  ])('rejects %j', (value) => {
    expect(isValidIsoDay(value)).toBe(false);
  });
});

describe('isValidIsoYear', () => {
  it('accepts four-digit years from 1000', () => {
    expect(isValidIsoYear('2002')).toBe(true);
    expect(isValidIsoYear('1000')).toBe(true);
  });

  it('rejects short, long and out-of-range years', () => {
    expect(isValidIsoYear('999')).toBe(false);
    expect(isValidIsoYear('0999')).toBe(false);
    expect(isValidIsoYear('20020')).toBe(false);
  });
});

describe('formatDate', () => {
  it('formats a year in both languages', () => {
    expect(formatDate('2002', 'fr', 'year')).toBe('2002');
    expect(formatDate('2002', 'en', 'year')).toBe('2002');
  });

  it('formats a full day in French and English', () => {
    expect(formatDate('2007-09-22', 'fr', 'day')).toBe('22 septembre 2007');
    expect(formatDate('2007-09-22', 'en', 'day')).toBe('September 22, 2007');
  });

  it('reduces a day to its year with year precision', () => {
    expect(formatDate('2009-08-11', 'fr', 'year')).toBe('2009');
  });

  it('falls back to the year when a year-only value is asked as a day', () => {
    expect(formatDate('2009', 'en', 'day')).toBe('2009');
  });

  it('does not shift the day around midnight UTC', () => {
    expect(formatDate('2000-01-01', 'en', 'day')).toBe('January 1, 2000');
    expect(formatDate('2000-12-31', 'en', 'day')).toBe('December 31, 2000');
  });

  it('throws a RangeError on an invalid date', () => {
    expect(() => formatDate('2001-02-29', 'fr', 'day')).toThrow(RangeError);
    expect(() => formatDate('soon', 'fr', 'year')).toThrow(RangeError);
  });
});
