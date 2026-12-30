import type { ContentSignal, Crawler } from '../../config/crawlers.ts';

export interface RobotsOptions {
  crawlers: readonly Crawler[];
  /** Origin of the site, without trailing slash. */
  siteUrl: string;
  contentSignal?: ContentSignal;
}

const yesNo = (value: boolean) => (value ? 'yes' : 'no');

/** `search=yes, ai-input=yes, ai-train=no` (contentsignals.org syntax). */
function contentSignalValue(signal: ContentSignal): string {
  return (['search', 'ai-input', 'ai-train'] as const)
    .map((key) => `${key}=${yesNo(signal[key])}`)
    .join(', ');
}

function group(tokens: readonly string[], rules: readonly string[]): string[] {
  return [...tokens.map((token) => `User-agent: ${token}`), ...rules, ''];
}

/**
 * Builds robots.txt: one group that disallows every training crawler, one
 * group that explicitly allows every search and user-triggered crawler, then
 * the catch-all group with the optional Content-Signal line, and the sitemap.
 */
export function buildRobotsTxt(options: RobotsOptions): string {
  const { crawlers, siteUrl, contentSignal } = options;
  const blocked = crawlers
    .filter(({ purpose }) => purpose === 'training')
    .map(({ token }) => token);
  const allowed = crawlers
    .filter(({ purpose }) => purpose !== 'training')
    .map(({ token }) => token);
  const catchAll = ['Allow: /'];
  if (contentSignal !== undefined) {
    catchAll.unshift(`Content-Signal: ${contentSignalValue(contentSignal)}`);
  }
  return [
    '# AI training crawlers are blocked. Search and assistant crawlers are allowed.',
    ...group(blocked, ['Disallow: /']),
    ...group(allowed, ['Allow: /']),
    ...group(['*'], catchAll),
    `Sitemap: ${siteUrl}/sitemap-index.xml`,
    '',
  ].join('\n');
}
