import { expect, test, type Page } from '@playwright/test';
import { DEFAULT_LOCALE, LOCALES } from '../config/site.ts';
import {
  pageAlternates,
  pageIdFromPath,
  pagePath,
  pageUrl,
} from '../src/lib/routes.ts';
import { stripLocale } from '../src/lib/urls.ts';
import { toLocalUrl } from './helpers/baseUrl.ts';
import { readSitemapPaths } from './helpers/sitemap.ts';

const paths = await readSitemapPaths();

/** Every sitemap path with its page id and language; a path outside the registry fails the run. */
const pages = paths.map((path) => {
  const id = pageIdFromPath(path);
  if (id === undefined) {
    throw new Error(`${path} belongs to no page of the registry`);
  }
  return { path, id, locale: stripLocale(path).locale };
});

interface Head {
  lang: string | null;
  title: string;
  description: string;
  canonical: string | null;
  /** hreflang -> href of every `link rel="alternate" hreflang`. */
  alternates: Record<string, string>;
}

/** Language, title, description, canonical and alternates of the current page. */
const readHead = (page: Page): Promise<Head> =>
  page.evaluate(() => ({
    lang: document.documentElement.getAttribute('lang'),
    title: document.title,
    description:
      document
        .querySelector('meta[name="description"]')
        ?.getAttribute('content') ?? '',
    canonical:
      document.querySelector('link[rel="canonical"]')?.getAttribute('href') ??
      null,
    alternates: Object.fromEntries(
      [...document.querySelectorAll('link[rel="alternate"][hreflang]')].map(
        (link) => [
          link.getAttribute('hreflang') ?? '',
          link.getAttribute('href') ?? '',
        ],
      ),
    ),
  }));

test('the sitemap holds the same pages in every language', () => {
  for (const locale of LOCALES) {
    const count = paths.filter(
      (path) => stripLocale(path).locale === locale,
    ).length;
    expect(count, `pages in ${locale}`).toBe(paths.length / LOCALES.length);
  }
});

test.describe('head of every page', () => {
  for (const { path, id, locale } of pages) {
    test(`${path} declares its language, canonical and reciprocal alternates`, async ({
      page,
    }) => {
      await page.goto(path);
      const head = await readHead(page);
      expect(head.lang).toBe(locale);
      expect(head.canonical).toBe(pageUrl(id, locale));
      // One alternate per language plus x-default, which is the French URL.
      const expected = Object.fromEntries(
        pageAlternates(id).map(({ hreflang, href }) => [hreflang, href]),
      );
      expect(head.alternates).toEqual(expected);
      expect(head.alternates['x-default']).toBe(pageUrl(id, DEFAULT_LOCALE));
      // Reciprocity: the sibling pages list this page as their alternate too.
      for (const other of LOCALES) {
        const sibling = pagePath(id, other);
        await page.goto(sibling);
        const siblingHead = await readHead(page);
        expect(siblingHead.alternates[locale], `${sibling} -> ${locale}`).toBe(
          pageUrl(id, locale),
        );
        expect(siblingHead.canonical).toBe(pageUrl(id, other));
      }
    });
  }

  // The home title "Team [*DF*] - Duck Family" is the same in both languages by
  // decision (plan T-11), so titles must differ inside a language, not across them.
  test('every page has a title and a description, shared with no other page', async ({
    page,
  }) => {
    const heads: (Head & { locale: string })[] = [];
    for (const { path, locale } of pages) {
      await page.goto(path);
      const head = await readHead(page);
      expect(head.title.trim(), `${path} title`).not.toBe('');
      expect(head.description.trim(), `${path} description`).not.toBe('');
      expect(head.title, `${path} title differs from its description`).not.toBe(
        head.description,
      );
      heads.push({ ...head, locale });
    }
    for (const locale of LOCALES) {
      const own = heads.filter((head) => head.locale === locale);
      expect(
        new Set(own.map(({ title }) => title)).size,
        `${locale} titles`,
      ).toBe(own.length);
    }
    expect(
      new Set(heads.map(({ description }) => description)).size,
      'descriptions',
    ).toBe(paths.length);
  });
});

test.describe('language switch', () => {
  for (const { path, id, locale } of pages) {
    test(`${path} leads to the same page in the other language`, async ({
      page,
    }) => {
      const target =
        LOCALES.find((candidate) => candidate !== locale) ?? locale;
      await page.goto(path);
      const link = page.locator('body > header a[hreflang]');
      await expect(link).toHaveCount(1);
      await expect(link).toHaveAttribute('hreflang', target);
      await expect(link).toHaveAttribute('lang', target);
      await link.click();
      await page.waitForURL(toLocalUrl(pageUrl(id, target)));
      expect(new URL(page.url()).pathname).toBe(pagePath(id, target));
      await expect(page.locator('html')).toHaveAttribute('lang', target);
    });
  }
});
