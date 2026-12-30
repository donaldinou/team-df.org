export const SITE_URL = 'https://www.team-df.org';
export const LOCALES = ['fr', 'en'] as const;
export type Locale = (typeof LOCALES)[number];
export const DEFAULT_LOCALE: Locale = 'fr';
export const TEAM_NAME = 'Team [*DF*]';

/** BCP 47 tags for Intl formatting and Open Graph (`fr_FR` style derives from these). */
export const LOCALE_TAGS: Readonly<Record<Locale, string>> = {
  fr: 'fr-FR',
  en: 'en-US',
};

/** PROVISIONAL localized site names. */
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
