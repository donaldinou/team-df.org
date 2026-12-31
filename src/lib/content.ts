// The content of the site as plain data, built from the entries of the four
// collections. No Astro import: the pages and the llms files share it, and the
// tests build it from sample data.
import type { z } from 'astro/zod';
import type {
  memberSchema,
  quoteSchema,
  statsSchema,
  timelineSchema,
} from '../content/schemas.ts';
import { resolveParticipants } from './members.ts';
import { sortTimeline } from './timeline.ts';

/** An entry of a collection: its id (the file name) and its validated data. */
interface Entry<T> {
  id: string;
  data: T;
}

type ContentMember = z.infer<typeof memberSchema> & { id: string };
type ContentQuote = z.infer<typeof quoteSchema> & { id: string };
type ContentStats = z.infer<typeof statsSchema>;
type ContentEvent = Omit<
  z.infer<typeof timelineSchema> & { id: string },
  'participants'
> & {
  /** The members behind the names of the entry, without duplicates. */
  participants: ContentMember[];
};

export interface SiteContent {
  /** In the order of the Team page (`order`). */
  members: readonly ContentMember[];
  /** In reading order: the first one is the last cult quote. */
  quotes: readonly ContentQuote[];
  stats: ContentStats;
  /** In the order of the history. */
  timeline: readonly ContentEvent[];
}

export interface CollectionEntries {
  members: readonly Entry<z.infer<typeof memberSchema>>[];
  quotes: readonly Entry<z.infer<typeof quoteSchema>>[];
  stats: readonly Entry<ContentStats>[];
  timeline: readonly Entry<z.infer<typeof timelineSchema>>[];
}

/**
 * Plain content from the entries of the collections: members sorted by
 * `order`, quotes by id, the timeline by date, the participants of each event
 * resolved to members. Throws when a participant is unknown or when there is
 * not exactly one statistics entry.
 */
export function buildSiteContent(entries: CollectionEntries): SiteContent {
  const members = entries.members
    .map(({ id, data }) => ({ id, ...data }))
    .sort((a, b) => a.order - b.order);
  const [stats, ...otherStats] = entries.stats;
  if (stats === undefined || otherStats.length > 0) {
    throw new Error(
      `Expected exactly one statistics entry, found ${String(entries.stats.length)}`,
    );
  }
  return {
    members,
    quotes: entries.quotes
      .map(({ id, data }) => ({ id, ...data }))
      .sort((a, b) => (a.id < b.id ? -1 : a.id > b.id ? 1 : 0)),
    stats: stats.data,
    timeline: sortTimeline(
      entries.timeline.map(({ id, data }) => ({ id, ...data })),
    ).map(({ participants, ...event }) => ({
      ...event,
      participants: resolveParticipants(members, participants),
    })),
  };
}
