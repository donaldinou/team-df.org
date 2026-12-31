// Guards the build output: the zero-inline CSP strategy (decision D4), the SEO
// head of every page, the files other tools expect, that no fixture text of the
// content collections reaches the site and that the contact address is nowhere in
// clear. Run: node scripts/check-dist.ts dist
import { existsSync, readdirSync, readFileSync, statSync } from 'node:fs';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { parse, type DefaultTreeAdapterMap } from 'parse5';
import { CONTACT_PARTS, SITE_URL } from '../config/site.ts';
import { joinAddress, type ContactParts } from '../src/lib/contact.ts';

type Element = DefaultTreeAdapterMap['element'];
type ParentNode = DefaultTreeAdapterMap['parentNode'];

/** Files that must exist in the build output. */
export const REQUIRED_FILES = [
  'robots.txt',
  'llms.txt',
  'llms-full.txt',
  'sitemap-index.xml',
  '404.html',
  '.well-known/security.txt',
] as const;

const REQUIRED_HREFLANGS = ['fr', 'en', 'x-default'] as const;
const NOT_FOUND_FILE = '404.html';

/** Content collections, whose entries flagged `fixture: true` must never be published. */
const CONTENT_PATH = fileURLToPath(new URL('../src/content', import.meta.url));

/** Years and days (`2000`, `2000-01-01`) would match unrelated text, so they are not searched. */
const DATE_LIKE = /^\d{4}(-\d{2}-\d{2})?$/;
const MIN_FIXTURE_TEXT_LENGTH = 4;

function* elementsOf(parent: ParentNode): Generator<Element> {
  for (const child of parent.childNodes) {
    if ('tagName' in child) {
      yield child;
      yield* elementsOf(child);
    }
  }
}

function attribute(
  element: Element | undefined,
  name: string,
): string | undefined {
  return element?.attrs.find((attr) => attr.name === name)?.value;
}

function textOf(element: Element): string {
  return element.childNodes
    .map((child) => ('value' in child ? child.value : ''))
    .join('')
    .trim();
}

function isUnderSite(url: string | undefined): boolean {
  return (
    url !== undefined && (url === SITE_URL || url.startsWith(`${SITE_URL}/`))
  );
}

/**
 * Anything a strict CSP (`script-src 'self'; style-src 'self'`) would block:
 * inline scripts (JSON-LD data blocks are fine), `<style>`, `style=` and `on*=`.
 */
export function findCspViolations(html: string): string[] {
  const problems: string[] = [];
  for (const element of elementsOf(parse(html))) {
    const tag = element.tagName;
    if (tag === 'script') {
      const type = attribute(element, 'type')?.trim().toLowerCase();
      if (
        attribute(element, 'src') === undefined &&
        type !== 'application/ld+json'
      ) {
        problems.push(
          'inline <script> without src (only application/ld+json is allowed)',
        );
      }
    }
    if (tag === 'style') problems.push('<style> element');
    for (const { name } of element.attrs) {
      if (name === 'style') problems.push(`style attribute on <${tag}>`);
      if (name.startsWith('on'))
        problems.push(`event handler attribute ${name} on <${tag}>`);
    }
  }
  return problems;
}

/** Head and heading requirements of one built page. `file` decides the 404 exemptions. */
export function findSeoProblems(html: string, file: string): string[] {
  const problems: string[] = [];
  const elements = [...elementsOf(parse(html))];
  const withTag = (tag: string) =>
    elements.filter((element) => element.tagName === tag);
  const links = (rel: string) =>
    withTag('link').filter((link) => attribute(link, 'rel') === rel);
  const isNotFound = (file.split(/[\\/]/).pop() ?? file) === NOT_FOUND_FILE;

  if (!attribute(withTag('html')[0], 'lang')) {
    problems.push('missing lang attribute on <html>');
  }
  if (!withTag('title').some((title) => textOf(title) !== '')) {
    problems.push('missing or empty <title>');
  }
  const description = withTag('meta').find(
    (meta) => attribute(meta, 'name') === 'description',
  );
  if (!attribute(description, 'content'))
    problems.push('missing meta description');
  const h1Count = withTag('h1').length;
  if (h1Count !== 1)
    problems.push(`expected exactly one <h1>, found ${String(h1Count)}`);

  if (isNotFound) {
    const robots = withTag('meta').find(
      (meta) => attribute(meta, 'name') === 'robots',
    );
    if (!attribute(robots, 'content')?.includes('noindex')) {
      problems.push(
        '404 page must carry <meta name="robots" content="noindex">',
      );
    }
    return problems;
  }

  const canonicals = links('canonical');
  if (canonicals.length !== 1) {
    problems.push(
      `expected exactly one canonical link, found ${String(canonicals.length)}`,
    );
  }
  for (const canonical of canonicals) {
    const href = attribute(canonical, 'href');
    if (!isUnderSite(href))
      problems.push(`canonical is not under ${SITE_URL}: ${href ?? ''}`);
  }
  const alternates = links('alternate').filter(
    (link) => attribute(link, 'hreflang') !== undefined,
  );
  const present = new Set(
    alternates.map((link) => attribute(link, 'hreflang')),
  );
  for (const hreflang of REQUIRED_HREFLANGS) {
    if (!present.has(hreflang)) problems.push(`missing hreflang ${hreflang}`);
  }
  for (const link of alternates) {
    const href = attribute(link, 'href');
    if (!isUnderSite(href)) {
      problems.push(
        `hreflang ${attribute(link, 'hreflang') ?? ''} is not under ${SITE_URL}: ${href ?? ''}`,
      );
    }
  }
  return problems;
}

const IMAGE_METAS = ['og:image', 'twitter:image'] as const;
/**
 * Images that a page announces for sharing (`og:image`, `twitter:image`) and
 * that are not a file of `distPath`: a link preview would show nothing. Both
 * must point at the site itself (no third-party image).
 */
export function findMissingImages(distPath: string, html: string): string[] {
  const problems: string[] = [];
  for (const meta of elementsOf(parse(html))) {
    if (meta.tagName !== 'meta') continue;
    const key = attribute(meta, 'property') ?? attribute(meta, 'name') ?? '';
    if (!(IMAGE_METAS as readonly string[]).includes(key)) continue;
    const url = attribute(meta, 'content');
    if (url === undefined || !isUnderSite(url)) {
      problems.push(`${key} is not under ${SITE_URL}: ${url ?? ''}`);
      continue;
    }
    const file = join(distPath, decodeURIComponent(new URL(url).pathname));
    if (!existsSync(file) || !statSync(file).isFile()) {
      problems.push(`${key} points at a file missing from dist: ${url}`);
    }
  }
  return problems;
}
/** Required files that are absent from `distPath`. */
export function findMissingFiles(distPath: string): string[] {
  return REQUIRED_FILES.filter((file) => !existsSync(join(distPath, file)));
}

function distFiles(distPath: string): string[] {
  return readdirSync(distPath, { recursive: true, encoding: 'utf8' })
    .filter((entry) => statSync(join(distPath, entry)).isFile())
    .sort();
}

function htmlFiles(distPath: string): string[] {
  return distFiles(distPath).filter((entry) => entry.endsWith('.html'));
}

function stringsOf(value: unknown): string[] {
  if (typeof value === 'string') return [value];
  if (Array.isArray(value)) return value.flatMap(stringsOf);
  if (typeof value === 'object' && value !== null) {
    return Object.values(value).flatMap(stringsOf);
  }
  return [];
}

/**
 * Every text of the entries flagged `fixture: true` in `contentPath` (JSON files),
 * sorted and without duplicates. Years and days are left out (see DATE_LIKE).
 */
export function fixtureTexts(contentPath: string = CONTENT_PATH): string[] {
  if (!existsSync(contentPath)) return [];
  const texts = new Set<string>();
  for (const entry of readdirSync(contentPath, {
    recursive: true,
    encoding: 'utf8',
  })) {
    if (!entry.endsWith('.json')) continue;
    const data: unknown = JSON.parse(
      readFileSync(join(contentPath, entry), 'utf8'),
    );
    if (
      typeof data !== 'object' ||
      data === null ||
      (data as Record<string, unknown>).fixture !== true
    ) {
      continue;
    }
    for (const text of stringsOf(data)) {
      if (text.length >= MIN_FIXTURE_TEXT_LENGTH && !DATE_LIKE.test(text)) {
        texts.add(text);
      }
    }
  }
  return [...texts].sort();
}

/**
 * Files of `distPath` that contain a fixture text, one problem line per file and text.
 * The raw text is searched, so a fixture string with `&`, `<` or `"` (written escaped
 * in HTML) would not be found: keep fixture texts plain.
 */
export function findFixtureLeaks(
  distPath: string,
  contentPath: string = CONTENT_PATH,
): string[] {
  const texts = fixtureTexts(contentPath);
  if (texts.length === 0) return [];
  const problems: string[] = [];
  for (const file of distFiles(distPath)) {
    const content = readFileSync(join(distPath, file));
    for (const text of texts) {
      if (content.includes(text)) {
        problems.push(`${file}: contains the fixture text "${text}"`);
      }
    }
  }
  return problems;
}

/** Ways to write the at sign in a file: plain, percent-encoded, HTML entities, JSON escape. */
const AT_SIGNS = [
  '@',
  '%40',
  '&#64;',
  '&#x40;',
  '&commat;',
  '\\u0040',
] as const;
/**
 * Files of `distPath` that contain the contact address, joined, whatever the
 * case and however the at sign is written. The address is protected against
 * harvesters: it must appear in no page, JSON-LD block, script, llms file or
 * security.txt. One problem line per file.
 */
export function findAddressLeaks(
  distPath: string,
  parts: ContactParts = CONTACT_PARTS,
): string[] {
  const address = joinAddress(parts).toLowerCase();
  const needles = AT_SIGNS.map((at) => address.replace('@', at));
  const problems: string[] = [];
  for (const file of distFiles(distPath)) {
    const content = readFileSync(join(distPath, file))
      .toString('latin1')
      .toLowerCase();
    if (needles.some((needle) => content.includes(needle))) {
      problems.push(`${file}: contains the contact address`);
    }
  }
  return problems;
}
/** Every problem of a build output directory, one line each. */
export function checkDist(
  distPath: string,
  contentPath: string = CONTENT_PATH,
): string[] {
  if (!existsSync(distPath))
    return [`${distPath} does not exist, run yarn build first`];
  const problems = [
    ...findMissingFiles(distPath).map((file) => `missing file: ${file}`),
    ...findFixtureLeaks(distPath, contentPath),
    ...findAddressLeaks(distPath),
  ];
  const files = htmlFiles(distPath);
  if (files.length === 0) problems.push('no HTML file found');
  for (const file of files) {
    const html = readFileSync(join(distPath, file), 'utf8');
    for (const problem of [
      ...findCspViolations(html),
      ...findSeoProblems(html, file),
      ...findMissingImages(distPath, html),
    ]) {
      problems.push(`${file}: ${problem}`);
    }
  }
  return problems;
}

/** CLI body: prints the result and returns the process exit code. */
export function main(args: readonly string[]): number {
  const distPath = args[0] ?? 'dist';
  const problems = checkDist(distPath);
  if (problems.length > 0) {
    console.error(problems.map((problem) => `- ${problem}`).join('\n'));
    console.error(
      `check-dist: ${String(problems.length)} problem(s) in ${distPath}`,
    );
    return 1;
  }
  console.log(`check-dist: ${distPath} is clean`);
  return 0;
}

if (import.meta.main) process.exitCode = main(process.argv.slice(2));
