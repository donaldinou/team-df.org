import type { APIRequestContext, Page } from '@playwright/test';
import { BASE_URL, toLocalUrl } from './baseUrl.ts';
/** Same-origin links of the page, fragments removed, production origin mapped to BASE_URL. */
export async function internalLinks(page: Page): Promise<string[]> {
  const hrefs = await page
    .locator('a[href]')
    .evaluateAll((anchors) =>
      anchors.map((anchor) => (anchor as HTMLAnchorElement).href),
    );
  const urls = hrefs
    .map((href) => new URL(toLocalUrl(href)))
    .filter((url) => url.origin === BASE_URL);
  for (const url of urls) url.hash = '';
  return [...new Set(urls.map((url) => url.href))];
}
const statuses = new Map<string, number>();
/** Status of a URL after redirects, requested once per worker. */
export async function linkStatus(
  request: APIRequestContext,
  url: string,
): Promise<number> {
  const known = statuses.get(url);
  if (known !== undefined) return known;
  const status = (await request.get(url)).status();
  statuses.set(url, status);
  return status;
}
