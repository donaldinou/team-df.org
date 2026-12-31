import { describe, expect, it } from 'vitest';
import { LOCALES, PAGE_IDS } from '../../config/site.ts';
import { getDictionary } from '../i18n/index.ts';
import { PAGES } from './pages.ts';

describe('the page registry', () => {
  it('holds every page once, in the order of PAGE_IDS', () => {
    expect(PAGES.map(({ id }) => id)).toEqual([...PAGE_IDS]);
  });

  it.each(LOCALES)(
    'gives each page its own title and description in %s',
    (locale) => {
      const dictionary = getDictionary(locale);
      const titles = PAGES.map((page) => page.title(dictionary));
      const descriptions = PAGES.map((page) => page.description(dictionary));
      for (const text of [...titles, ...descriptions]) {
        expect(text.trim()).not.toBe('');
      }
      expect(new Set(titles).size).toBe(titles.length);
      expect(new Set(descriptions).size).toBe(descriptions.length);
    },
  );

  it('puts the home, team and history pages in the navigation, not the legal notice', () => {
    expect(
      PAGES.filter(({ navLabel }) => navLabel !== undefined).map(
        ({ id }) => id,
      ),
    ).toEqual(['home', 'team', 'history']);
  });
});
