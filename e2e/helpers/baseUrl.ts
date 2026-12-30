import { SITE_URL } from '../../config/site.ts';
/** Origin of the server under test (the compose `preview` service by default). */
export const BASE_URL = process.env.BASE_URL ?? 'http://localhost:8080';
/** Maps a production URL (sitemap, llms.txt, canonical) onto the server under test. */
export function toLocalUrl(url: string): string {
  return url === SITE_URL || url.startsWith(`${SITE_URL}/`)
    ? BASE_URL + url.slice(SITE_URL.length)
    : url;
}
