export const SITE_URL = 'https://www.team-df.org';
export const LOCALES = ['fr', 'en'] as const;
export type Locale = (typeof LOCALES)[number];
export const DEFAULT_LOCALE: Locale = 'fr';
export const TEAM_NAME = 'Team [*DF*]';
