import type { APIRoute } from 'astro';
import { buildSecurityTxt } from '../../lib/securityTxt.ts';

// Expires is build time + 364 days: the site must be rebuilt at least yearly.
export const GET: APIRoute = () =>
  new Response(buildSecurityTxt({ now: new Date() }), {
    headers: { 'Content-Type': 'text/plain; charset=utf-8' },
  });
