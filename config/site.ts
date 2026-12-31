export const SITE_URL = 'https://www.team-df.org';
export const LOCALES = ['fr', 'en'] as const;
export type Locale = (typeof LOCALES)[number];
export const DEFAULT_LOCALE: Locale = 'fr';
export const TEAM_NAME = 'Team [*DF*]';
/**
 * How a screen reader says the brand (content brief, Identity): the tag is
 * shown as `[*DF*]` and read "Team DF", in both languages. Only the brand of
 * the header and of the footer carries it (`TeamName.astro`).
 * DRAFT(C-17): the tag inside running text and headings (the h1 slogan, the
 * descriptions) is read as written, brackets and stars included, so that the
 * owner's verbatim texts stay untouched. The alternative is to render every
 * tag through `TeamName.astro`, which splits the dictionary strings.
 */
export const TEAM_NAME_ACCESSIBLE = 'Team DF';

/** BCP 47 tags for Intl formatting and Open Graph (`fr_FR` style derives from these). */
export const LOCALE_TAGS: Readonly<Record<Locale, string>> = {
  fr: 'fr-FR',
  en: 'en-US',
};

/** Localized site names: the team tag is the same in both languages. */
export const SITE_NAMES: Readonly<Record<Locale, string>> = {
  fr: TEAM_NAME,
  en: TEAM_NAME,
};

/**
 * PROVISIONAL other names of the team, sent as `alternateName` in the JSON-LD
 * of every page. The owner agreed that "Disney Family" may be cited as the
 * original name in prose, not that it is asserted to search engines, and has
 * raised copyright concerns about it: decide in the content phase.
 */
export const ALTERNATE_NAMES = ['Duck Family', 'Disney Family'] as const;

export const REPOSITORY_URL = 'https://github.com/donaldinou/team-df.org';
/** Private vulnerability reporting: the only contact channel (no e-mail). */
export const SECURITY_CONTACT_URL = `${REPOSITORY_URL}/security/advisories/new`;
export const SECURITY_POLICY_URL = `${REPOSITORY_URL}/security/policy`;

/** Pages of the site. The slug of each one, per language, is in `PAGE_SLUGS`. */
export const PAGE_IDS = ['home', 'team', 'history', 'legal'] as const;
export type PageId = (typeof PAGE_IDS)[number];
/**
 * DRAFT(C-02): URL segment of each page in each language, `''` for the home
 * page. The French pages carry French slugs and the English ones English
 * slugs, except Team, which reads the same. The alternative is one slug per
 * page for both languages: change the values here, nothing else.
 * `src/lib/routes.ts` builds the paths and `src/pages/[page].astro` the routes.
 */
export const PAGE_SLUGS: Readonly<
  Record<PageId, Readonly<Record<Locale, string>>>
> = {
  home: { fr: '', en: '' },
  team: { fr: 'team', en: 'team' },
  history: { fr: 'histoire', en: 'history' },
  legal: { fr: 'mentions-legales', en: 'legal-notice' },
};
/** Permanent invite of the Discord server, used for the reunions. The only place of the URL. */
export const DISCORD_URL = 'https://discord.gg/TThXDzZeBa';
/**
 * Public contact address, split in two: the joined address must not appear in
 * any file of the site. `src/lib/contact.ts` joins and obfuscates it.
 */
export const CONTACT_PARTS = {
  local: 'donald_duck',
  domain: 'team-df.org',
} as const;
/**
 * DRAFT(C-11): hosting provider named in the legal notice. Source of the
 * address: section 20 of https://www.cloudflare.com/terms/ (read on
 * 2026-12-31). Neither that page nor https://www.cloudflare.com/privacypolicy/
 * publishes a telephone number for Cloudflare, Inc., so none is given: the
 * owner has to decide whether the legal notice needs one.
 */
export const HOSTING = {
  name: 'Cloudflare, Inc.',
  address: '101 Townsend St., San Francisco, California 94107, USA',
  url: 'https://www.cloudflare.com/',
  privacyUrl: 'https://www.cloudflare.com/privacypolicy/',
} as const;
