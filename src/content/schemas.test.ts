import { describe, expect, it } from 'vitest';
import {
  isConsistentStats,
  localized,
  memberSchema,
  quoteSchema,
  statsSchema,
  timelineSchema,
} from './schemas.ts';
import { z } from 'astro/zod';

const both = (value: string) => ({ fr: value, en: value });

const validStats = {
  matches: 10,
  wins: 6,
  losses: 3,
  draws: 1,
  asOf: '2000-01-01',
};

describe('localized', () => {
  it('requires both languages', () => {
    const schema = localized(z.string());
    expect(schema.safeParse({ fr: 'a', en: 'b' }).success).toBe(true);
    expect(schema.safeParse({ fr: 'a' }).success).toBe(false);
  });
});

describe('memberSchema', () => {
  const valid = {
    pseudo: 'fixture-member',
    category: 'fixture-category',
    rank: both('rank'),
  };

  it('accepts a minimal member and applies defaults', () => {
    const parsed = memberSchema.parse(valid);
    expect(parsed.aliases).toEqual([]);
    expect(parsed.fixture).toBe(false);
  });

  it('accepts a bio and an illustration path', () => {
    expect(
      memberSchema.safeParse({
        ...valid,
        bio: both('bio'),
        illustration: '/images/member.svg',
      }).success,
    ).toBe(true);
  });

  it.each([
    ['an empty pseudo', { pseudo: '  ' }],
    ['a category that is not a slug', { category: 'Vieilles Branches' }],
    ['a rank missing English', { rank: { fr: 'rang' } }],
  ])('rejects %s', (_label, override) => {
    expect(memberSchema.safeParse({ ...valid, ...override }).success).toBe(
      false,
    );
  });
});

describe('quoteSchema', () => {
  const valid = { text: both('quote'), author: 'someone' };

  it('accepts a quote with and without context', () => {
    expect(quoteSchema.safeParse(valid).success).toBe(true);
    expect(
      quoteSchema.safeParse({ ...valid, context: both('where') }).success,
    ).toBe(true);
  });

  it('rejects a missing author or a one-language quote', () => {
    expect(quoteSchema.safeParse({ text: both('quote') }).success).toBe(false);
    expect(
      quoteSchema.safeParse({ ...valid, text: { fr: 'quote' } }).success,
    ).toBe(false);
  });
});

describe('statsSchema', () => {
  it('accepts consistent totals', () => {
    expect(statsSchema.safeParse(validStats).success).toBe(true);
  });

  it('rejects inconsistent totals', () => {
    const result = statsSchema.safeParse({ ...validStats, matches: 11 });
    expect(result.success).toBe(false);
  });

  it.each([
    ['a negative count', { wins: -1, matches: 2 }],
    ['a fractional count', { wins: 5.5, matches: 9.5 }],
    ['an invalid day', { asOf: '2000-02-30' }],
  ])('rejects %s', (_label, override) => {
    expect(statsSchema.safeParse({ ...validStats, ...override }).success).toBe(
      false,
    );
  });
});

describe('isConsistentStats', () => {
  it('compares the sum with the number of matches', () => {
    expect(
      isConsistentStats({ matches: 3, wins: 1, losses: 1, draws: 1 }),
    ).toBe(true);
    expect(
      isConsistentStats({ matches: 4, wins: 1, losses: 1, draws: 1 }),
    ).toBe(false);
  });
});

describe('timelineSchema', () => {
  const valid = { date: '2002', text: both('event') };

  it.each(['2002', '2007-09-22', '2004-02-29'])(
    'accepts the date %s',
    (date) => {
      expect(timelineSchema.safeParse({ ...valid, date }).success).toBe(true);
    },
  );

  it.each(['22/09/2007', '2007-9-22', '2007-02-30', '2007-13-01', '07', ''])(
    'rejects the date %j',
    (date) => {
      expect(timelineSchema.safeParse({ ...valid, date }).success).toBe(false);
    },
  );

  it('defaults participants to an empty list', () => {
    expect(timelineSchema.parse(valid).participants).toEqual([]);
  });
});

describe('fixtures on disk', () => {
  const load = (files: Record<string, unknown>) => Object.entries(files);
  const collections = {
    members: [
      memberSchema,
      load(
        import.meta.glob('./members/*.json', {
          eager: true,
          import: 'default',
        }),
      ),
    ],
    quotes: [
      quoteSchema,
      load(
        import.meta.glob('./quotes/*.json', { eager: true, import: 'default' }),
      ),
    ],
    stats: [
      statsSchema,
      load(
        import.meta.glob('./stats/*.json', { eager: true, import: 'default' }),
      ),
    ],
    timeline: [
      timelineSchema,
      load(
        import.meta.glob('./timeline/*.json', {
          eager: true,
          import: 'default',
        }),
      ),
    ],
  } as const;

  for (const [name, [schema, files]] of Object.entries(collections)) {
    describe(name, () => {
      it('has at least one fixture', () => {
        expect(files.length).toBeGreaterThan(0);
      });

      it.each(files)('%s parses and is marked fixture: true', (file, data) => {
        expect(file).toMatch(/\/fixture-[^/]+\.json$/);
        const parsed = schema.parse(data) as { fixture: boolean };
        expect(parsed.fixture).toBe(true);
      });
    });
  }
});
