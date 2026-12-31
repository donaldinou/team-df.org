import { describe, expect, it } from 'vitest';
import { SITE_URL } from '../../config/site.ts';
import { pageAlternates, pageIdFromPath, pagePath, pageUrl } from './routes.ts';

describe('pagePath', () => {
  it.each([
    ['home', 'fr', '/'],
    ['home', 'en', '/en/'],
    ['team', 'fr', '/team/'],
    ['team', 'en', '/en/team/'],
    ['history', 'fr', '/histoire/'],
    ['history', 'en', '/en/history/'],
    ['legal', 'fr', '/mentions-legales/'],
    ['legal', 'en', '/en/legal-notice/'],
  ] as const)('%s in %s is %s', (id, locale, expected) => {
    expect(pagePath(id, locale)).toBe(expected);
  });
});

describe('pageUrl', () => {
  it('is the absolute URL under the site origin', () => {
    expect(pageUrl('history', 'en')).toBe(`${SITE_URL}/en/history/`);
    expect(pageUrl('home', 'fr')).toBe(`${SITE_URL}/`);
  });
});

describe('pageAlternates', () => {
  it('lists the page in each language and x-default on the French URL', () => {
    expect(pageAlternates('history')).toEqual([
      { hreflang: 'fr', href: `${SITE_URL}/histoire/` },
      { hreflang: 'en', href: `${SITE_URL}/en/history/` },
      { hreflang: 'x-default', href: `${SITE_URL}/histoire/` },
    ]);
  });

  it('keeps the home pair', () => {
    expect(pageAlternates('home').map(({ href }) => href)).toEqual([
      `${SITE_URL}/`,
      `${SITE_URL}/en/`,
      `${SITE_URL}/`,
    ]);
  });
});

describe('pageIdFromPath', () => {
  it.each([
    ['/', 'home'],
    ['/en/', 'home'],
    ['/team/', 'team'],
    ['/en/team/', 'team'],
    ['/histoire/', 'history'],
    ['/en/history/', 'history'],
    ['/mentions-legales/', 'legal'],
    ['/en/legal-notice/', 'legal'],
  ])('reads %s as %s', (path, id) => {
    expect(pageIdFromPath(path)).toBe(id);
  });

  it('accepts a path without its trailing slash', () => {
    expect(pageIdFromPath('/en/history')).toBe('history');
    expect(pageIdFromPath('/histoire')).toBe('history');
  });

  it.each([
    '/404/',
    '/nope/',
    // The slug of one language does not exist in the other.
    '/en/histoire/',
    '/history/',
    '/en/mentions-legales/',
    '/robots.txt',
  ])('knows no page at %s', (path) => {
    expect(pageIdFromPath(path)).toBeUndefined();
  });
});
