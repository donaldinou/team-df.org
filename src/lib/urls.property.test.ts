import { test } from '@fast-check/vitest';
import * as fc from 'fast-check';
import { expect } from 'vitest';
import { LOCALES, type Locale } from '../../config/site.ts';
import {
  canonicalUrl,
  hreflangAlternates,
  localizePath,
  slugify,
  stripLocale,
  switchLocalePath,
} from './urls.ts';

const locale = fc.constantFrom<Locale>(...LOCALES);

/** Site paths without a leading locale segment (that segment is reserved). */
const sitePath = fc
  .array(fc.stringMatching(/^[a-z0-9][a-z0-9-]{0,8}$/), { maxLength: 4 })
  .filter((segments) => segments[0] !== 'en')
  .map((segments) => (segments.length === 0 ? '/' : `/${segments.join('/')}/`));

test.prop([sitePath, locale])(
  'stripLocale undoes localizePath',
  (path, target) => {
    expect(stripLocale(localizePath(path, target))).toEqual({
      locale: target,
      path,
    });
  },
);

test.prop([sitePath, locale])('localizePath is idempotent', (path, target) => {
  const once = localizePath(path, target);
  expect(localizePath(once, target)).toBe(once);
});

test.prop([sitePath, locale, locale])(
  'switching language twice returns the original path',
  (path, from, to) => {
    const original = localizePath(path, from);
    expect(switchLocalePath(switchLocalePath(original, to), from)).toBe(
      original,
    );
  },
);

test.prop([sitePath, locale])(
  'hreflang alternates are reciprocal',
  (path, pageLocale) => {
    const page = localizePath(path, pageLocale);
    const alternates = hreflangAlternates(page);
    const pageUrl = canonicalUrl(page, pageLocale);

    // The set is the same whichever language version computes it.
    for (const other of LOCALES) {
      expect(hreflangAlternates(localizePath(path, other))).toEqual(alternates);
    }
    // Every alternate lists the original page among its own alternates.
    for (const alternate of alternates) {
      const own = hreflangAlternates(new URL(alternate.href).pathname);
      expect(own.map((entry) => entry.href)).toContain(pageUrl);
    }
    // x-default points to the default locale.
    expect(alternates.at(-1)?.hreflang).toBe('x-default');
  },
);

test.prop([fc.string({ unit: 'binary' })])(
  'slugify is idempotent and only emits hyphenated [a-z0-9] groups',
  (text) => {
    const slug = slugify(text);
    expect(slugify(slug)).toBe(slug);
    expect(slug === '' || /^[a-z0-9]+(-[a-z0-9]+)*$/.test(slug)).toBe(true);
  },
);
