import type {
  BreadcrumbList,
  CollectionPage,
  Organization,
  WebPage,
  WebSite,
  WithContext,
} from 'schema-dts';
import {
  ALTERNATE_NAMES,
  LOCALE_TAGS,
  SITE_NAMES,
  SITE_URL,
  TEAM_NAME,
  type Locale,
} from '../../config/site.ts';
import { getDictionary } from '../i18n/index.ts';
import { canonicalUrl } from './urls.ts';

const CONTEXT = 'https://schema.org';
const ORGANIZATION_ID = `${SITE_URL}/#organization`;
const websiteId = (locale: Locale) => `${canonicalUrl('/', locale)}#website`;

export interface BreadcrumbItem {
  name: string;
  /** Absolute URL. */
  url: string;
}

export function organizationJsonLd(): WithContext<Organization> {
  return {
    '@context': CONTEXT,
    '@type': 'Organization',
    '@id': ORGANIZATION_ID,
    name: TEAM_NAME,
    alternateName: [...ALTERNATE_NAMES],
    url: `${SITE_URL}/`,
  };
}

export function webSiteJsonLd(locale: Locale): WithContext<WebSite> {
  return {
    '@context': CONTEXT,
    '@type': 'WebSite',
    '@id': websiteId(locale),
    name: SITE_NAMES[locale],
    description: getDictionary(locale).site.description,
    url: canonicalUrl('/', locale),
    inLanguage: LOCALE_TAGS[locale],
    publisher: { '@id': ORGANIZATION_ID },
  };
}

export function webPageJsonLd(options: {
  path: string;
  locale: Locale;
  name: string;
  description?: string;
}): WithContext<WebPage> {
  const { path, locale, name, description } = options;
  return {
    '@context': CONTEXT,
    '@type': 'WebPage',
    name,
    ...(description === undefined ? {} : { description }),
    url: canonicalUrl(path, locale),
    inLanguage: LOCALE_TAGS[locale],
    isPartOf: { '@id': websiteId(locale) },
  };
}

export interface CollectionItem {
  name: string;
  /** Absolute URL of the item (a fragment of the page for a card). */
  url: string;
}

/**
 * DRAFT(C-08): a page that lists things, here the pseudonyms of the Team page.
 * Each item is a name and a URL: there is no `Person` markup on purpose, the
 * members are known by their pseudonym only.
 */
export function collectionPageJsonLd(options: {
  path: string;
  locale: Locale;
  name: string;
  description?: string;
  items: readonly CollectionItem[];
}): WithContext<CollectionPage> {
  const { path, locale, name, description, items } = options;
  return {
    '@context': CONTEXT,
    '@type': 'CollectionPage',
    name,
    ...(description === undefined ? {} : { description }),
    url: canonicalUrl(path, locale),
    inLanguage: LOCALE_TAGS[locale],
    isPartOf: { '@id': websiteId(locale) },
    mainEntity: {
      '@type': 'ItemList',
      numberOfItems: items.length,
      itemListElement: items.map((item, index) => ({
        '@type': 'ListItem',
        position: index + 1,
        name: item.name,
        url: item.url,
      })),
    },
  };
}

export function breadcrumbListJsonLd(
  items: readonly BreadcrumbItem[],
): WithContext<BreadcrumbList> {
  return {
    '@context': CONTEXT,
    '@type': 'BreadcrumbList',
    itemListElement: items.map((item, index) => ({
      '@type': 'ListItem',
      position: index + 1,
      name: item.name,
      item: item.url,
    })),
  };
}

/**
 * JSON for an `application/ld+json` script. `<`, `>`, `&` and the line
 * separators U+2028/U+2029 are escaped so no value can close the script
 * element or break a JavaScript parser.
 */
export function serializeJsonLd(value: object): string {
  return JSON.stringify(value)
    .replace(/</g, '\\u003c')
    .replace(/>/g, '\\u003e')
    .replace(/&/g, '\\u0026')
    .replace(/\u2028/g, '\\u2028')
    .replace(/\u2029/g, '\\u2029');
}
