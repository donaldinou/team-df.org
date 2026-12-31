// The real content of the site: the DECIDED texts of the content brief, word
// for word. A change of one of them has to be a deliberate edit of this table.
import { readdirSync, readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { describe, expect, it } from 'vitest';
import { buildSiteContent } from '../lib/content.ts';
import {
  groupMembers,
  resolveMemberName,
  resolveParticipants,
} from '../lib/members.ts';
import {
  isConsistentStats,
  memberSchema,
  quoteSchema,
  statsSchema,
  timelineSchema,
} from './schemas.ts';

interface Entry<T> {
  id: string;
  data: T;
}

/** Parses the JSON files of a glob; the id of an entry is its file name. */
function load<T>(
  files: Record<string, unknown>,
  parse: (data: unknown) => T,
): Entry<T>[] {
  return Object.entries(files)
    .map(([file, data]) => ({
      id: /([^/]+)\.json$/.exec(file)?.[1] ?? file,
      data: parse(data),
    }))
    .sort((a, b) => (a.id < b.id ? -1 : a.id > b.id ? 1 : 0));
}

const raw = {
  members: import.meta.glob('./members/*.json', {
    eager: true,
    import: 'default',
  }),
  quotes: import.meta.glob('./quotes/*.json', {
    eager: true,
    import: 'default',
  }),
  stats: import.meta.glob('./stats/*.json', {
    eager: true,
    import: 'default',
  }),
  timeline: import.meta.glob('./timeline/*.json', {
    eager: true,
    import: 'default',
  }),
};

const members = load(raw.members, (data) => memberSchema.parse(data));
const quotes = load(raw.quotes, (data) => quoteSchema.parse(data));
const stats = load(raw.stats, (data) => statsSchema.parse(data));
const timeline = load(raw.timeline, (data) => timelineSchema.parse(data));

/** id, pseudo, rank and category, in the order of the content brief. */
const MEMBERS = [
  ['donald-duck', 'Donald_Duck', 'Canard Râleur', 'vieilles-branches'],
  ['flagada-jones', 'Flagada_Jones', 'Canard Grognon', 'vieilles-branches'],
  ['gontran-bonheur', 'Gontran_Bonheur', 'Canard Laqué', 'vieilles-branches'],
  ['popop-duck', 'Popop_Duck', 'Canard Brancardier', 'vieilles-branches'],
  ['balthazar-picsou', 'Balthazar_Picsou', 'Canard Radin', 'vieilles-branches'],
  ['joseph-duck', 'Joseph_Duck', 'Canard Couillu', 'vieilles-branches'],
  ['miss-tick', 'Miss_Tick', 'Apprenti Canette', 'vieilles-branches'],
  ['cresus-flairsou', 'Cresus_Flairsou', 'Canard Avare', 'fugitifs'],
  ['archibald-gripsou', 'Archibald_Gripsou', 'Canard Suceur', 'fugitifs'],
  ['darkwing-duck', 'DarkWing_Duck', 'Canard En Sucre', 'fugitifs'],
  ['gus-glouton', 'Gus_Glouton', 'Canard Brailleur', 'fugitifs'],
  ['riri-duck', 'Riri_Duck', 'Canard Péripatéticien', 'fugitifs'],
  ['geo-trouvetou', 'Geo_Trouvetou', 'Canard Perdu', 'fugitifs'],
  ['kyoukou', 'Kyoukou', 'Canard Chic', 'fans'],
  ['w33zer', 'w33zer', 'Canard Cissique', 'fans'],
  ['kiwi', 'Kiwi', 'Canard val', 'fans'],
  ['popol-be', 'PoPoL.Be', 'Canard balète', 'fans'],
] as const;

const QUOTES = [
  ['01-on-war', 'on war?', 'w33zer'],
  ['02-je-veux-ouar', 'Je veux OUAR', 'Kyoukou'],
  [
    '03-il-a-pas-disparu',
    'il a pas disparu il est à gauche',
    'Gontran_Bonheur',
  ],
  ['04-j-ai-le-radar', "J'ai le radar...", 'Darkwing_Duck'],
] as const;

/** id and date of the timeline, in the order of the history. */
const TIMELINE = [
  ['2002', '2002'],
  ['2003', '2003'],
  ['2004', '2004'],
  ['2005', '2005'],
  ['2006', '2006'],
  ['2007-nexen', '2007'],
  ['2007-09-22', '2007-09-22'],
  ['2009-1-spirit-lan', '2009'],
  ['2009-2-on-pause', '2009'],
] as const;

function byDateThenId(
  a: Entry<{ date: string }>,
  b: Entry<{ date: string }>,
): number {
  if (a.data.date !== b.data.date) return a.data.date < b.data.date ? -1 : 1;
  return a.id < b.id ? -1 : a.id > b.id ? 1 : 0;
}

const DESIGN_MEMBERS = (
  JSON.parse(
    readFileSync(
      new URL('../../design/mascot/tools/members.json', import.meta.url),
      'utf8',
    ),
  ) as {
    members: { id: string; pseudo?: string; rank?: string; desc?: string }[];
  }
).members;

describe('members', () => {
  it('has the 17 members of the brief, with the pseudo, rank and category verbatim', () => {
    const byOrder = [...members].sort((a, b) => a.data.order - b.data.order);
    expect(
      byOrder.map(({ id, data }) => [
        id,
        data.pseudo,
        data.rank.fr,
        data.category,
      ]),
    ).toEqual(MEMBERS.map((row) => [...row]));
  });

  it('numbers the members from 1 to 17 without a gap', () => {
    expect(members.map(({ data }) => data.order).sort((a, b) => a - b)).toEqual(
      Array.from({ length: 17 }, (_, index) => index + 1),
    );
  });

  it('keeps the rank pun untouched in both languages', () => {
    for (const { data } of members) expect(data.rank.en).toBe(data.rank.fr);
  });

  it('puts 7, 6 and 4 members in the three categories', () => {
    expect(
      groupMembers(members.map(({ id, data }) => ({ id, ...data }))).map(
        (group) => [group.category, group.members.length],
      ),
    ).toEqual([
      ['vieilles-branches', 7],
      ['fugitifs', 6],
      ['fans', 4],
    ]);
  });

  it('has no name (pseudo, id or alias) shared by two members', () => {
    const names = members.flatMap(({ id, data }) =>
      // The id of a one-word pseudo is that pseudo in lower case: one name.
      [
        ...new Set(
          [data.pseudo, id, ...data.aliases].map((name) => name.toLowerCase()),
        ),
      ],
    );
    expect(new Set(names).size).toBe(names.length);
  });

  it('lists the aliases of the brief', () => {
    const aliases = (id: string) =>
      members.find((member) => member.id === id)?.data.aliases;
    expect(aliases('flagada-jones')).toEqual(
      expect.arrayContaining(['Flag', 'Flagada', 'Flagadou']),
    );
    expect(aliases('donald-duck')).toEqual(
      expect.arrayContaining(['Do', 'DoDo', 'Donald', 'Donaldinou']),
    );
    expect(aliases('gontran-bonheur')).toEqual(
      expect.arrayContaining(['Gont', 'Gontran', 'Gontraninet']),
    );
  });

  it('has an illustration for every member and a member for every illustration', () => {
    const illustrations = readdirSync(
      fileURLToPath(new URL('../assets/mascot/members/', import.meta.url)),
    )
      .filter((file) => file.endsWith('.svg'))
      .map((file) => file.replace(/\.svg$/, ''))
      .sort();
    expect(illustrations).toEqual(members.map(({ id }) => id).sort());
  });

  it('describes each illustration with the French text of the design work', () => {
    for (const { id, data } of members) {
      const design = DESIGN_MEMBERS.find((member) => member.id === id);
      expect(design, id).toBeDefined();
      expect(data.alt.fr, id).toBe(design?.desc);
      expect(data.pseudo, id).toBe(design?.pseudo);
      expect(data.rank.fr, id).toBe(design?.rank);
    }
  });

  it('has no biography yet: the owner will provide them', () => {
    for (const { id, data } of members) expect(data.bio, id).toBeUndefined();
  });
});

describe('quotes', () => {
  it('has the four quotes of the brief, w33zer first', () => {
    expect(
      quotes.map(({ id, data }) => [id, data.text.fr, data.author]),
    ).toEqual(QUOTES.map((row) => [...row]));
  });

  it('writes the accent of "à gauche"', () => {
    expect(quotes[2]?.data.text.fr).toContain('est à gauche');
  });

  it('gives every quote an English text', () => {
    for (const { id, data } of quotes) expect(data.text.en, id).not.toBe('');
  });

  it('is signed by members of the team', () => {
    const people = members.map(({ id, data }) => ({ id, ...data }));
    for (const { id, data } of quotes) {
      expect(resolveMemberName(people, data.author), id).toBeDefined();
    }
  });
});

describe('stats', () => {
  it('has the final statistics, as of 2009-08-11', () => {
    expect(stats).toHaveLength(1);
    expect(stats[0]?.data).toMatchObject({
      matches: 649,
      wins: 408,
      losses: 204,
      draws: 37,
      asOf: '2009-08-11',
    });
  });

  it('adds up: wins + losses + draws = matches', () => {
    const data = stats[0]?.data;
    expect(data).toBeDefined();
    if (data !== undefined) {
      expect(data.wins + data.losses + data.draws).toBe(data.matches);
      expect(isConsistentStats(data)).toBe(true);
    }
  });
});

describe('timeline', () => {
  const sorted = [...timeline].sort(byDateThenId);

  it('has the nine events of the history, in order', () => {
    expect(sorted.map(({ id, data }) => [id, data.date])).toEqual(
      TIMELINE.map((row) => [...row]),
    );
  });

  it('ends with the pause', () => {
    expect(sorted.at(-1)?.id).toBe('2009-2-on-pause');
  });

  it('gives every event a French and an English text', () => {
    for (const { id, data } of timeline) {
      expect(data.text.fr, id).not.toBe('');
      expect(data.text.en, id).not.toBe('');
    }
  });

  it('only names participants that resolve to a member', () => {
    const people = members.map(({ id, data }) => ({ id, ...data }));
    for (const { id, data } of timeline) {
      expect(
        () => resolveParticipants(people, data.participants),
        id,
      ).not.toThrow();
    }
  });

  it('names the quartet of 2003 and the five of the 2005 meeting', () => {
    const people = members.map(({ id, data }) => ({ id, ...data }));
    const ids = (entryId: string) =>
      resolveParticipants(
        people,
        timeline.find((entry) => entry.id === entryId)?.data.participants ?? [],
      ).map((member) => member.id);
    expect(ids('2003')).toEqual([
      'geo-trouvetou',
      'gontran-bonheur',
      'donald-duck',
      'flagada-jones',
    ]);
    expect(ids('2005')).toEqual([
      'donald-duck',
      'gontran-bonheur',
      'flagada-jones',
      'popop-duck',
      'darkwing-duck',
    ]);
  });
});

describe('site content', () => {
  const content = buildSiteContent({ members, quotes, stats, timeline });

  it('builds from the real entries, in the order of the pages', () => {
    expect(content.members.map(({ id }) => id)).toEqual(
      MEMBERS.map(([id]) => id),
    );
    expect(content.quotes.map(({ id }) => id)).toEqual(
      QUOTES.map(([id]) => id),
    );
    expect(content.timeline.map(({ id }) => id)).toEqual(
      TIMELINE.map(([id]) => id),
    );
    expect(content.stats.matches).toBe(649);
  });
});

describe('fixtures', () => {
  it('leaves no entry flagged fixture: true', () => {
    const all = [...members, ...quotes, ...stats, ...timeline];
    expect(all.length).toBeGreaterThan(0);
    for (const { id, data } of all) {
      expect((data as { fixture: boolean }).fixture, id).toBe(false);
    }
  });
});
