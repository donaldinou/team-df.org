import { XMLParser } from 'fast-xml-parser';
import { BASE_URL, toLocalUrl } from './baseUrl.ts';
interface Locations {
  loc: string;
}
interface SitemapIndex {
  sitemapindex: { sitemap: Locations[] };
}
interface UrlSet {
  urlset: { url: Locations[] };
}
const parser = new XMLParser({
  isArray: (name) => name === 'sitemap' || name === 'url',
});
async function fetchXml(url: string): Promise<unknown> {
  const response = await fetch(url);
  if (!response.ok) {
    throw new Error(`${url} answered ${String(response.status)}`);
  }
  return parser.parse(await response.text());
}
/**
 * Paths of every page of the sitemap (sitemap index -> child sitemaps -> loc),
 * read from the server under test. Production origins are mapped to BASE_URL.
 */
export async function readSitemapPaths(): Promise<string[]> {
  const index = (await fetchXml(
    `${BASE_URL}/sitemap-index.xml`,
  )) as SitemapIndex;
  const paths: string[] = [];
  for (const { loc } of index.sitemapindex.sitemap) {
    const set = (await fetchXml(toLocalUrl(loc))) as UrlSet;
    for (const page of set.urlset.url) {
      paths.push(new URL(toLocalUrl(page.loc)).pathname);
    }
  }
  return paths;
}
