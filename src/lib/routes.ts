// Paths of the pages of the site. A page is known by its id; its slug depends
// on the language (config/site.ts, PAGE_SLUGS), so a path is never written by
// hand outside this file. `urls.ts` only knows prefixes and trailing slashes.
import {
  DEFAULT_LOCALE,
  LOCALES,
  PAGE_IDS,
  PAGE_SLUGS,
  type Locale,
  type PageId,
} from '../../config/site.ts';
import {
  canonicalUrl,
  localizePath,
  stripLocale,
  type HreflangAlternate,
} from './urls.ts';

/** Path of a page in a language: `/`, `/team/`, `/en/`, `/en/history/`. */
export function pagePath(id: PageId, locale: Locale): string {
  return localizePath(`/${PAGE_SLUGS[id][locale]}`, locale);
}

/** Absolute canonical URL of a page in a language. */
export function pageUrl(id: PageId, locale: Locale): string {
  return canonicalUrl(pagePath(id, locale), locale);
}

/**
 * hreflang alternates of a page: its URL in every language plus `x-default`,
 * which is the URL in the default language.
 */
export function pageAlternates(id: PageId): HreflangAlternate[] {
  const alternates: HreflangAlternate[] = LOCALES.map((locale) => ({
    hreflang: locale,
    href: pageUrl(id, locale),
  }));
  alternates.push({
    hreflang: 'x-default',
    href: pageUrl(id, DEFAULT_LOCALE),
  });
  return alternates;
}

/**
 * The page a site path belongs to, in whatever language it is written.
 * `undefined` for a path that is no page (`/404/`, `/nope/`, `/en/histoire/`).
 */
export function pageIdFromPath(path: string): PageId | undefined {
  const { locale } = stripLocale(path);
  const normalized = localizePath(path, locale);
  return PAGE_IDS.find((id) => pagePath(id, locale) === normalized);
}
