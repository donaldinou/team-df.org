import { describe, expect, it } from 'vitest';
import {
  CONTACT_PARTS,
  DEFAULT_LOCALE,
  DISCORD_URL,
  HOSTING,
  LOCALES,
  PAGE_IDS,
  PAGE_SLUGS,
  SITE_URL,
  TEAM_NAME,
  TEAM_NAME_ACCESSIBLE,
} from './site.ts';

describe('site configuration', () => {
  it('lists the default locale among the locales', () => {
    expect(LOCALES).toContain(DEFAULT_LOCALE);
  });

  it('uses an https origin without a trailing slash', () => {
    expect(SITE_URL).toMatch(/^https:\/\/[^/]+$/);
  });

  it('keeps the star-decorated team tag', () => {
    expect(TEAM_NAME).toBe('Team [*DF*]');
  });
  it('reads the tag as "Team DF", without brackets or stars', () => {
    expect(TEAM_NAME_ACCESSIBLE).toBe('Team DF');
  });
});

describe('PAGE_SLUGS', () => {
  it('gives every page a slug in every language and nothing else', () => {
    expect(Object.keys(PAGE_SLUGS).sort()).toEqual([...PAGE_IDS].sort());
    for (const id of PAGE_IDS) {
      expect(Object.keys(PAGE_SLUGS[id]).sort(), id).toEqual(
        [...LOCALES].sort(),
      );
    }
  });

  it('keeps the home page at the root and every other slug lower-case ASCII', () => {
    for (const locale of LOCALES) {
      expect(PAGE_SLUGS.home[locale]).toBe('');
    }
    for (const id of PAGE_IDS.filter((page) => page !== 'home')) {
      for (const locale of LOCALES) {
        expect(PAGE_SLUGS[id][locale], `${id} ${locale}`).toMatch(
          /^[a-z0-9]+(-[a-z0-9]+)*$/,
        );
      }
    }
  });

  it('never gives two pages the same slug in one language', () => {
    for (const locale of LOCALES) {
      const slugs = PAGE_IDS.map((id) => PAGE_SLUGS[id][locale]);
      expect(new Set(slugs).size, locale).toBe(slugs.length);
    }
  });

  it('keeps the slug of a page out of the language prefixes', () => {
    for (const id of PAGE_IDS) {
      for (const locale of LOCALES) {
        expect(LOCALES as readonly string[]).not.toContain(
          PAGE_SLUGS[id][locale],
        );
      }
    }
  });
});

describe('contact and links', () => {
  it('keeps the Discord invite on discord.gg over https', () => {
    expect(DISCORD_URL).toMatch(/^https:\/\/discord\.gg\/[A-Za-z0-9]+$/);
  });

  it('splits the contact address in two non-empty parts on the site domain', () => {
    expect(CONTACT_PARTS.local).not.toBe('');
    expect(CONTACT_PARTS.local).not.toContain('@');
    expect(new URL(SITE_URL).hostname.endsWith(CONTACT_PARTS.domain)).toBe(
      true,
    );
  });

  it('names the host with a postal address and an https site', () => {
    expect(HOSTING.name).not.toBe('');
    expect(HOSTING.address).not.toBe('');
    expect(HOSTING.url).toMatch(/^https:\/\//);
    expect(HOSTING.privacyUrl).toMatch(/^https:\/\//);
  });
});
