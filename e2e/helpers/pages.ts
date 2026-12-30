import { readSitemapPaths } from './sitemap.ts';
/** Served by the preview as a regular page; not in the sitemap on purpose. */
const NOT_FOUND_PATH = '/404.html';
/** Every page worth checking: the sitemap pages plus the 404 page. */
export async function readCheckedPaths(): Promise<string[]> {
  return [...(await readSitemapPaths()), NOT_FOUND_PATH];
}
