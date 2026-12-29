import { describe, expect, it } from 'vitest';
import {
  canonicalUrl,
  hreflangAlternates,
  localizePath,
  slugify,
  stripLocale,
  switchLocalePath,
} from './urls.ts';

describe('stripLocale', () => {
  it('treats the root as the default locale', () => {
    expect(stripLocale('/')).toEqual({ locale: 'fr', path: '/' });
  });

  it('detects the English prefix on the English root, with or without slash', () => {
    expect(stripLocale('/en/')).toEqual({ locale: 'en', path: '/' });
    expect(stripLocale('/en')).toEqual({ locale: 'en', path: '/' });
  });

  it('strips the prefix of nested paths', () => {
    expect(stripLocale('/en/history/2002/')).toEqual({
      locale: 'en',
      path: '/history/2002/',
    });
  });

  it('keeps nested default-locale paths untouched', () => {
    expect(stripLocale('/history/2002/')).toEqual({
      locale: 'fr',
      path: '/history/2002/',
    });
  });

  it('does not mistake a segment that merely starts with the prefix', () => {
    expect(stripLocale('/english/')).toEqual({
      locale: 'fr',
      path: '/english/',
    });
  });

  it('normalizes missing and repeated slashes', () => {
    expect(stripLocale('team//members')).toEqual({
      locale: 'fr',
      path: '/team/members/',
    });
  });

  it('keeps file-like paths without trailing slash', () => {
    expect(stripLocale('/robots.txt')).toEqual({
      locale: 'fr',
      path: '/robots.txt',
    });
  });
});

describe('localizePath', () => {
  it('leaves the default locale unprefixed', () => {
    expect(localizePath('/', 'fr')).toBe('/');
    expect(localizePath('/team', 'fr')).toBe('/team/');
  });

  it('prefixes the English locale', () => {
    expect(localizePath('/', 'en')).toBe('/en/');
    expect(localizePath('/team/', 'en')).toBe('/en/team/');
  });

  it('re-localizes an already localized path', () => {
    expect(localizePath('/en/team/', 'fr')).toBe('/team/');
    expect(localizePath('/en/team/', 'en')).toBe('/en/team/');
  });
});

describe('switchLocalePath', () => {
  it('switches between languages', () => {
    expect(switchLocalePath('/team/', 'en')).toBe('/en/team/');
    expect(switchLocalePath('/en/team/', 'fr')).toBe('/team/');
  });
});

describe('canonicalUrl', () => {
  it('is absolute, on the site origin, with a trailing slash', () => {
    expect(canonicalUrl('/', 'fr')).toBe('https://www.team-df.org/');
    expect(canonicalUrl('/team', 'en')).toBe(
      'https://www.team-df.org/en/team/',
    );
  });
});

describe('hreflangAlternates', () => {
  it('lists fr, en and an x-default that points to fr', () => {
    expect(hreflangAlternates('/team/')).toEqual([
      { hreflang: 'fr', href: 'https://www.team-df.org/team/' },
      { hreflang: 'en', href: 'https://www.team-df.org/en/team/' },
      { hreflang: 'x-default', href: 'https://www.team-df.org/team/' },
    ]);
  });

  it('gives the same set from the English page', () => {
    expect(hreflangAlternates('/en/team/')).toEqual(
      hreflangAlternates('/team/'),
    );
  });
});

describe('slugify', () => {
  it('lowercases, drops accents and symbols and joins words with hyphens', () => {
    expect(slugify('  Canard Râleur !  ')).toBe('canard-raleur');
    expect(slugify('Les [*DF*] mettent les pieds')).toBe(
      'les-df-mettent-les-pieds',
    );
  });

  it('returns an empty string when nothing is left', () => {
    expect(slugify('***')).toBe('');
  });
});
