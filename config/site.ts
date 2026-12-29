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
