import { describe, expect, it } from 'vitest';
import { sortTimeline, timelineLabel } from './timeline.ts';

const entry = (id: string, date: string) => ({ id, date });

describe('sortTimeline', () => {
  it('sorts by date', () => {
    expect(
      sortTimeline([
        entry('c', '2009'),
        entry('a', '2002'),
        entry('b', '2005'),
      ]),
    ).toEqual([entry('a', '2002'), entry('b', '2005'), entry('c', '2009')]);
  });

  it('puts a year before a day of the same year', () => {
    expect(
      sortTimeline([entry('b', '2007-09-22'), entry('a', '2007')]).map(
        (item) => item.date,
      ),
    ).toEqual(['2007', '2007-09-22']);
  });

  it('settles equal dates by id', () => {
    expect(
      sortTimeline([
        entry('2009-2-on-pause', '2009'),
        entry('2009-1-spirit-lan', '2009'),
      ]).map((item) => item.id),
    ).toEqual(['2009-1-spirit-lan', '2009-2-on-pause']);
  });

  it('keeps identical entries and extra fields', () => {
    const twin = { id: 'a', date: '2002', text: 'x' };
    expect(sortTimeline([twin, twin])).toEqual([twin, twin]);
  });

  it('does not change its input', () => {
    const input = [entry('b', '2005'), entry('a', '2002')];
    sortTimeline(input);
    expect(input.map((item) => item.id)).toEqual(['b', 'a']);
  });
});

describe('timelineLabel', () => {
  it('shows only the year of a year', () => {
    expect(timelineLabel('2007', 'fr')).toBe('2007');
    expect(timelineLabel('2007', 'en')).toBe('2007');
  });

  it('writes a day in full in the language of the reader', () => {
    expect(timelineLabel('2007-09-22', 'fr')).toBe('22 septembre 2007');
    expect(timelineLabel('2007-09-22', 'en')).toBe('September 22, 2007');
  });

  it('rejects a date that is not an ISO year or day', () => {
    expect(() => timelineLabel('22/09/2007', 'fr')).toThrow(RangeError);
  });
});
