import { getCollection } from 'astro:content';
import { buildSiteContent, type SiteContent } from '../lib/content.ts';

/** The content of the site, read from the four collections (build time only). */
export async function loadSiteContent(): Promise<SiteContent> {
  const [members, quotes, stats, timeline] = await Promise.all([
    getCollection('members'),
    getCollection('quotes'),
    getCollection('stats'),
    getCollection('timeline'),
  ]);
  return buildSiteContent({ members, quotes, stats, timeline });
}
