import { defineCollection } from 'astro:content';
import { glob } from 'astro/loaders';
import {
  memberSchema,
  quoteSchema,
  statsSchema,
  timelineSchema,
} from './content/schemas.ts';

const jsonLoader = (name: string) =>
  glob({ base: `./src/content/${name}`, pattern: '**/*.json' });

export const collections = {
  members: defineCollection({
    loader: jsonLoader('members'),
    schema: memberSchema,
  }),
  quotes: defineCollection({
    loader: jsonLoader('quotes'),
    schema: quoteSchema,
  }),
  stats: defineCollection({
    loader: jsonLoader('stats'),
    schema: statsSchema,
  }),
  timeline: defineCollection({
    loader: jsonLoader('timeline'),
    schema: timelineSchema,
  }),
};
