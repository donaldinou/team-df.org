import type { APIRoute } from 'astro';
import { CONTENT_SIGNAL, CRAWLERS } from '../../config/crawlers.ts';
import { SITE_URL } from '../../config/site.ts';
import { buildRobotsTxt } from '../lib/robots.ts';

export const GET: APIRoute = () =>
  new Response(
    buildRobotsTxt({
      crawlers: CRAWLERS,
      siteUrl: SITE_URL,
      contentSignal: CONTENT_SIGNAL,
    }),
    { headers: { 'Content-Type': 'text/plain; charset=utf-8' } },
  );
