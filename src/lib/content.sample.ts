// Invented content for the tests. It is not the content of the site.
import {
  buildSiteContent,
  type CollectionEntries,
  type SiteContent,
} from './content.ts';

const both = (value: string) => ({ fr: value, en: value });

const member = (
  id: string,
  category: string,
  order: number,
  aliases: string[] = [],
) => ({
  id,
  data: {
    pseudo: `Sample_${id.slice(-1).toUpperCase()}`,
    aliases,
    category,
    order,
    rank: both(`Rang ${id}`),
    alt: both(`Duck ${id}`),
    fixture: false,
  },
});

/** Entries as the collections give them: out of order on purpose. */
export const sampleEntries: CollectionEntries = {
  members: [
    member('sample-c', 'fans', 3),
    member('sample-a', 'vieilles-branches', 1, ['Ay']),
    member('sample-b', 'fugitifs', 2, ['Bee']),
  ],
  quotes: [
    {
      id: '02-second',
      data: {
        text: { fr: 'deuxième phrase', en: 'second sentence' },
        author: 'Sample_B',
        fixture: false,
      },
    },
    {
      id: '01-first',
      data: {
        text: { fr: 'première phrase', en: 'first sentence' },
        author: 'Sample_A',
        fixture: false,
      },
    },
  ],
  stats: [
    {
      id: 'final',
      data: {
        matches: 10,
        wins: 6,
        losses: 3,
        draws: 1,
        asOf: '2001-02-03',
        fixture: false,
      },
    },
  ],
  timeline: [
    {
      id: '2002-late',
      data: {
        date: '2002-05-06',
        text: { fr: 'événement tardif', en: 'late event' },
        participants: ['Bee', 'Sample_B', 'Ay'],
        fixture: false,
      },
    },
    {
      id: '2002-early',
      data: {
        date: '2002',
        text: { fr: 'événement précoce', en: 'early event' },
        participants: [],
        fixture: false,
      },
    },
  ],
};

export const sampleContent: SiteContent = buildSiteContent(sampleEntries);
