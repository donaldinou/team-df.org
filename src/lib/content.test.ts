import { describe, expect, it } from 'vitest';
import { buildSiteContent } from './content.ts';
import { sampleEntries } from './content.sample.ts';

describe('buildSiteContent', () => {
  const content = buildSiteContent(sampleEntries);

  it('sorts the members by order and gives each one its id', () => {
    expect(content.members.map(({ id, order }) => [id, order])).toEqual([
      ['sample-a', 1],
      ['sample-b', 2],
      ['sample-c', 3],
    ]);
  });

  it('sorts the quotes by id', () => {
    expect(content.quotes.map(({ id }) => id)).toEqual([
      '01-first',
      '02-second',
    ]);
  });

  it('sorts the timeline by date, a year before a day of that year', () => {
    expect(content.timeline.map(({ id }) => id)).toEqual([
      '2002-early',
      '2002-late',
    ]);
  });

  it('resolves the participants to members, once each', () => {
    expect(content.timeline[1]?.participants.map(({ id }) => id)).toEqual([
      'sample-b',
      'sample-a',
    ]);
    expect(content.timeline[0]?.participants).toEqual([]);
  });

  it('keeps the statistics as they are', () => {
    expect(content.stats).toMatchObject({ matches: 10, asOf: '2001-02-03' });
  });

  it('does not change the entries it is given', () => {
    const ids = sampleEntries.members.map(({ id }) => id);
    buildSiteContent(sampleEntries);
    expect(sampleEntries.members.map(({ id }) => id)).toEqual(ids);
  });

  it('throws on a participant that is no member', () => {
    expect(() =>
      buildSiteContent({
        ...sampleEntries,
        timeline: [
          {
            id: 'x',
            data: {
              date: '2002',
              text: { fr: 'a', en: 'a' },
              participants: ['Nobody'],
              fixture: false,
            },
          },
        ],
      }),
    ).toThrow('Unknown participant "Nobody"');
  });

  it.each([
    ['no statistics', []],
    ['two statistics', [...sampleEntries.stats, ...sampleEntries.stats]],
  ])('throws on %s', (_label, stats) => {
    expect(() => buildSiteContent({ ...sampleEntries, stats })).toThrow(
      'Expected exactly one statistics entry',
    );
  });
});
