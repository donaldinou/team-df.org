import { test } from '@fast-check/vitest';
import * as fc from 'fast-check';
import { expect } from 'vitest';
import { LOCALES, PAGE_IDS, SITE_URL } from '../../config/site.ts';
import { pageAlternates, pageIdFromPath, pagePath, pageUrl } from './routes.ts';
import { stripLocale } from './urls.ts';

const pageId = fc.constantFrom(...PAGE_IDS);
const locale = fc.constantFrom(...LOCALES);

test.prop([pageId, locale])(
  'a page path reads back as the same page',
  (id, language) => {
    expect(pageIdFromPath(pagePath(id, language))).toBe(id);
  },
);

test.prop([pageId, locale])(
  'a page path is rooted, ends with a slash and carries its language',
  (id, language) => {
    const path = pagePath(id, language);
    expect(path.startsWith('/')).toBe(true);
    expect(path.endsWith('/')).toBe(true);
    expect(path).not.toContain('//');
    expect(stripLocale(path).locale).toBe(language);
  },
);

test.prop([pageId, locale])(
  'a page URL is its path under the site origin',
  (id, language) => {
    expect(pageUrl(id, language)).toBe(`${SITE_URL}${pagePath(id, language)}`);
  },
);

test.prop([pageId])(
  'every alternate of a page leads back to that page, once per language',
  (id) => {
    const alternates = pageAlternates(id);
    for (const { href } of alternates) {
      expect(pageIdFromPath(new URL(href).pathname), href).toBe(id);
    }
    expect(alternates.map(({ hreflang }) => hreflang)).toEqual([
      ...LOCALES,
      'x-default',
    ]);
  },
);

test.prop([pageId])('x-default is the URL in the default language', (id) => {
  expect(
    pageAlternates(id).find(({ hreflang }) => hreflang === 'x-default')?.href,
  ).toBe(pageUrl(id, 'fr'));
});

test.prop([fc.constantFrom(...PAGE_IDS), fc.constantFrom(...PAGE_IDS)])(
  'two different pages never share a path',
  (a, b) => {
    for (const language of LOCALES) {
      if (a !== b)
        expect(pagePath(a, language)).not.toBe(pagePath(b, language));
    }
  },
);
