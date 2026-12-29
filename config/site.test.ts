import { describe, expect, it } from 'vitest';
import { DEFAULT_LOCALE, LOCALES, SITE_URL, TEAM_NAME } from './site.ts';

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
});
