import { expect, test, type APIRequestContext } from '@playwright/test';
import robotsParser from 'robots-parser';
import { CONTENT_SIGNAL, CRAWLERS } from '../config/crawlers.ts';
import { HEADER_RULES } from '../config/security-headers.ts';
import { LOCALES, PAGE_IDS, SITE_URL } from '../config/site.ts';
import { getDictionary } from '../src/i18n/index.ts';
import { ogImagePath } from '../src/lib/ogImage.ts';
import { pageUrl } from '../src/lib/routes.ts';
import { toLocalUrl } from './helpers/baseUrl.ts';
import { watchBrowserProblems } from './helpers/collector.ts';
import { internalLinks, linkStatus } from './helpers/links.ts';
import { readSitemapPaths } from './helpers/sitemap.ts';

const paths = await readSitemapPaths();
const rule = (pattern: string) =>
  HEADER_RULES.find((candidate) => candidate.pattern === pattern)?.headers ??
  {};
const BASE_HEADERS = rule('/*');
const ASSET_HEADERS = rule('/_astro/*');

/** Every base security header must carry exactly the value of config/security-headers.ts. */
const EXPECTED_BASE_HEADERS = Object.fromEntries(
  Object.entries(BASE_HEADERS).map(([name, value]) => [
    name.toLowerCase(),
    value,
  ]),
);

test.describe('sitemap pages', () => {
  test('the sitemap lists every page in every language and not the 404', () => {
    expect(paths).toEqual(expect.arrayContaining(['/', '/en/']));
    expect(paths).toHaveLength(PAGE_IDS.length * LOCALES.length);
    expect(new Set(paths).size, 'no duplicate').toBe(paths.length);
    expect(paths.some((path) => path.includes('404'))).toBe(false);
  });

  for (const path of paths) {
    test(`${path} answers 200 without console error or broken link`, async ({
      page,
      request,
    }) => {
      const problems = await watchBrowserProblems(page);
      const response = await page.goto(path);
      expect(response?.status()).toBe(200);
      await problems.collectCsp();
      expect(problems.list).toEqual([]);

      const links = await internalLinks(page);
      expect(links.length, 'the page has internal links').toBeGreaterThan(0);
      for (const url of links) {
        expect(
          await linkStatus(request, url),
          `internal link ${url}`,
        ).toBeLessThan(400);
      }
    });
  }
});

test.describe('404', () => {
  test('an unknown path answers 404 with the 404 page', async ({ page }) => {
    const response = await page.goto('/nope/');
    expect(response?.status()).toBe(404);
    const t = getDictionary('fr').notFound;
    await expect(page.getByRole('heading', { level: 1 })).toHaveText(t.title);
    await expect(page.locator('meta[name="robots"]')).toHaveAttribute(
      'content',
      'noindex',
    );
  });
});

test.describe('security headers', () => {
  const asset = async (request: APIRequestContext) => {
    const home = await (await request.get('/')).text();
    const href = /href="(\/_astro\/[^"]+\.css)"/.exec(home)?.[1];
    expect(href, 'hashed stylesheet linked from /').toBeDefined();
    return href ?? '';
  };

  for (const path of ['/', '/en/', '/robots.txt', '/nope/', '/404.html']) {
    test(`${path} carries the base security headers`, async ({ request }) => {
      const headers = (await request.get(path)).headers();
      expect(headers).toMatchObject(EXPECTED_BASE_HEADERS);
      expect(
        headers['x-robots-tag'],
        'noindex rules are host-scoped',
      ).toBeUndefined();
    });
  }

  test('a hashed /_astro asset carries the base headers and the immutable cache', async ({
    request,
  }) => {
    const response = await request.get(await asset(request));
    expect(response.status()).toBe(200);
    expect(response.headers()).toMatchObject({
      ...EXPECTED_BASE_HEADERS,
      'cache-control': ASSET_HEADERS['Cache-Control'],
    });
  });

  test('pages are not cached as immutable', async ({ request }) => {
    for (const path of ['/', '/en/', '/theme-init.js']) {
      const response = await request.get(path);
      expect(response.headers()['cache-control'] ?? '', path).not.toContain(
        'immutable',
      );
    }
  });

  test('/_headers is not served', async ({ request }) => {
    const response = await request.get('/_headers');
    expect(response.status()).toBe(404);
    expect(await response.text()).not.toContain('Content-Security-Policy:');
  });

  test('/en redirects to /en/', async ({ request }) => {
    const response = await request.get('/en', { maxRedirects: 0 });
    expect([301, 302, 307, 308]).toContain(response.status());
    expect(response.headers().location).toMatch(/\/en\/$/);
  });
});

test.describe('robots.txt', () => {
  test('applies the policy of config/crawlers.ts', async ({ request }) => {
    const response = await request.get('/robots.txt');
    expect(response.status()).toBe(200);
    expect(response.headers()['content-type']).toContain('text/plain');
    const text = await response.text();
    const robots = robotsParser(`${SITE_URL}/robots.txt`, text);
    const url = `${SITE_URL}/`;
    for (const { token } of CRAWLERS.filter(
      ({ purpose }) => purpose === 'training',
    )) {
      expect(robots.isAllowed(url, token), `${token} is blocked`).toBe(false);
    }
    for (const { token } of CRAWLERS.filter(
      ({ purpose }) => purpose !== 'training',
    )) {
      expect(robots.isAllowed(url, token), `${token} is allowed`).toBe(true);
    }
    expect(robots.isAllowed(`${SITE_URL}/`, 'SomeOtherBot')).toBe(true);
    expect(robots.getSitemaps()).toEqual([`${SITE_URL}/sitemap-index.xml`]);
    const signal = Object.entries(CONTENT_SIGNAL)
      .map(([name, allowed]) => `${name}=${allowed ? 'yes' : 'no'}`)
      .join(', ');
    expect(text).toContain(`Content-Signal: ${signal}`);
  });
});

test.describe('Open Graph images', () => {
  for (const locale of LOCALES) {
    test(`the ${locale} image answers 200 as a PNG`, async ({ request }) => {
      const response = await request.get(ogImagePath(locale));
      expect(response.status()).toBe(200);
      expect(response.headers()['content-type']).toBe('image/png');
      const body = await response.body();
      expect(body.subarray(1, 4).toString('latin1')).toBe('PNG');
    });
  }
  for (const path of paths) {
    test(`${path} points og:image and twitter:image at a served PNG`, async ({
      page,
      request,
    }) => {
      await page.goto(path);
      for (const selector of [
        'meta[property="og:image"]',
        'meta[name="twitter:image"]',
      ]) {
        const content = await page.locator(selector).getAttribute('content');
        expect(content, selector).toMatch(new RegExp(`^${SITE_URL}/og/`));
        const response = await request.get(toLocalUrl(content ?? ''));
        expect(response.status(), content ?? '').toBe(200);
        expect(response.headers()['content-type']).toBe('image/png');
      }
    });
  }
});

test.describe('llms.txt and security.txt', () => {
  test('llms.txt has a title, a summary and only working links', async ({
    request,
  }) => {
    const response = await request.get('/llms.txt');
    expect(response.status()).toBe(200);
    const text = await response.text();
    const lines = text.split('\n');
    expect(lines[0]).toMatch(/^# \S/);
    expect(lines.some((line) => line.startsWith('> '))).toBe(true);
    const links = [...text.matchAll(/\]\((https?:\/\/[^)\s]+)\)/g)].map(
      (match) => match[1] ?? '',
    );
    expect(links.length).toBeGreaterThan(0);
    for (const link of links) {
      const linked = await request.get(toLocalUrl(link));
      expect(linked.status(), link).toBe(200);
    }
    // Every page of the registry is listed in every language.
    for (const id of PAGE_IDS) {
      for (const locale of LOCALES) {
        expect(links, `${id} ${locale}`).toContain(pageUrl(id, locale));
      }
    }
  });

  test('llms-full.txt is not empty', async ({ request }) => {
    const response = await request.get('/llms-full.txt');
    expect(response.status()).toBe(200);
    const text = await response.text();
    expect(text.trim().length).toBeGreaterThan(0);
    expect(text).toMatch(/^# \S/);
  });

  test('security.txt has Contact, a future Expires and Canonical (RFC 9116)', async ({
    request,
  }) => {
    const response = await request.get('/.well-known/security.txt');
    expect(response.status()).toBe(200);
    expect(response.headers()['content-type']).toContain('text/plain');
    const text = await response.text();
    const field = (name: string) =>
      new RegExp(`^${name}: (.+)$`, 'm').exec(text)?.[1];
    expect(field('Contact')).toMatch(/^https:\/\//);
    const expires = new Date(field('Expires') ?? '');
    expect(expires.getTime()).toBeGreaterThan(Date.now());
    expect(field('Canonical')).toBe(`${SITE_URL}/.well-known/security.txt`);
  });
});
