// Guards the build output: the zero-inline CSP strategy (decision D4), the SEO
// head of every page and the files other tools expect. Run: node scripts/check-dist.ts dist
import { existsSync, readdirSync, readFileSync, statSync } from 'node:fs';
import { join } from 'node:path';
import { parse, type DefaultTreeAdapterMap } from 'parse5';
import { SITE_URL } from '../config/site.ts';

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

/** Required files that are absent from `distPath`. */
export function findMissingFiles(distPath: string): string[] {
  return REQUIRED_FILES.filter((file) => !existsSync(join(distPath, file)));
}

function htmlFiles(distPath: string): string[] {
  return readdirSync(distPath, { recursive: true, encoding: 'utf8' })
    .filter(
      (entry) =>
        entry.endsWith('.html') && statSync(join(distPath, entry)).isFile(),
    )
    .sort();
}

/** Every problem of a build output directory, one line each. */
export function checkDist(distPath: string): string[] {
  if (!existsSync(distPath))
    return [`${distPath} does not exist, run yarn build first`];
  const problems = findMissingFiles(distPath).map(
    (file) => `missing file: ${file}`,
  );
  const files = htmlFiles(distPath);
  if (files.length === 0) problems.push('no HTML file found');
  for (const file of files) {
    const html = readFileSync(join(distPath, file), 'utf8');
    for (const problem of [
      ...findCspViolations(html),
      ...findSeoProblems(html, file),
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
