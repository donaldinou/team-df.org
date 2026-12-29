import slugifyText from 'slugify';
import {
  DEFAULT_LOCALE,
  LOCALES,
  SITE_URL,
  type Locale,
} from '../../config/site.ts';

/** Locales that live under a path prefix (`/en/...`); the default one does not. */
const PREFIXED_LOCALES: readonly Locale[] = LOCALES.filter(
  (locale) => locale !== DEFAULT_LOCALE,
);

export interface HreflangAlternate {
  hreflang: Locale | 'x-default';
  href: string;
}

/**
 * Normalizes a site path: leading slash, single slashes, trailing slash.
 * A last segment that looks like a file (`robots.txt`) keeps no trailing slash.
 * Query strings and fragments are not supported.
 */
function normalizePath(path: string): string {
  const segments = path.split('/').filter((segment) => segment !== '');
  if (segments.length === 0) return '/';
  const last = segments[segments.length - 1] ?? '';
  const isFile = last.includes('.');
  return `/${segments.join('/')}${isFile ? '' : '/'}`;
}

/** Splits a path into its locale and the locale-free path. `/en/x/` -> en, `/x/`. */
export function stripLocale(path: string): { locale: Locale; path: string } {
  const normalized = normalizePath(path);
  const [, first = ''] = normalized.split('/');
  const locale = PREFIXED_LOCALES.find((candidate) => candidate === first);
  if (locale === undefined) return { locale: DEFAULT_LOCALE, path: normalized };
  return { locale, path: normalizePath(normalized.slice(first.length + 1)) };
}

/**
 * Path of a page in a locale. A path that already carries a locale prefix is
 * re-localized, so the function is idempotent. A root-level page named like a
 * prefixed locale (`/en/`) is reserved and cannot exist in the default locale.
 */
export function localizePath(path: string, locale: Locale): string {
  const { path: bare } = stripLocale(path);
  return locale === DEFAULT_LOCALE ? bare : normalizePath(`/${locale}${bare}`);
}

/** The same page in another locale. */
export function switchLocalePath(path: string, target: Locale): string {
  return localizePath(path, target);
}

/** Absolute canonical URL of a page in a locale. */
export function canonicalUrl(path: string, locale: Locale): string {
  return `${SITE_URL}${localizePath(path, locale)}`;
}

/**
 * hreflang alternates of a page, whatever locale `path` is written in:
 * one entry per locale plus `x-default`, which points to the default locale.
 */
export function hreflangAlternates(path: string): HreflangAlternate[] {
  const alternates: HreflangAlternate[] = LOCALES.map((locale) => ({
    hreflang: locale,
    href: canonicalUrl(path, locale),
  }));
  alternates.push({
    hreflang: 'x-default',
    href: canonicalUrl(path, DEFAULT_LOCALE),
  });
  return alternates;
}

/** Lowercase ASCII slug made of `[a-z0-9]` groups joined by single hyphens. */
export function slugify(text: string): string {
  return slugifyText(text, { lower: true, strict: true, trim: true });
}
