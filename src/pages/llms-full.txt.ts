import type { APIRoute } from 'astro';
import { loadSiteContent } from '../content/loadContent.ts';
import { buildLlmsFullTxt } from '../lib/llms.ts';

export const GET: APIRoute = async () =>
  new Response(buildLlmsFullTxt(await loadSiteContent()), {
    headers: { 'Content-Type': 'text/plain; charset=utf-8' },
  });
