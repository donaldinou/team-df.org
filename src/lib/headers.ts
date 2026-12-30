import type { HeaderRule } from '../../config/security-headers.ts';

/**
 * Renders rules as a Cloudflare `_headers` file: one block per rule, the
 * pattern on its own line, each header indented by two spaces, blocks
 * separated by a blank line.
 */
export function renderCloudflareHeaders(rules: readonly HeaderRule[]): string {
  const blocks = rules.map(({ pattern, headers }) => {
    const lines = Object.entries(headers).map(
      ([name, value]) => `  ${name}: ${value}`,
    );
    return [pattern, ...lines].join('\n');
  });
  return `# Generated from config/security-headers.ts. Do not edit.\n\n${blocks.join('\n\n')}\n`;
}
/** Rule that holds the headers sent on every response. */
const BASE_PATTERN = '/*';
/** Rule that holds the long cache lifetime of fingerprinted assets. */
const ASSETS_PATTERN = '/_astro/*';
interface NginxSnippets {
  /** `add_header` lines of the base rule, to include in every location. */
  securityHeaders: string;
  /** `add_header` lines of the fingerprinted assets rule. */
  cacheImmutable: string;
}
/**
 * Quotes a value as an nginx double-quoted string. nginx expands `$name` in
 * `add_header` values and has no escape for it, and a line break would end
 * the directive, so both are refused instead of being written silently.
 */
export function quoteNginx(value: string): string {
  if (/[\r\n\0]/.test(value)) {
    throw new Error('A header value cannot contain a line break');
  }
  if (value.includes('$')) {
    throw new Error(`nginx would expand "$" in the header value: ${value}`);
  }
  return `"${value.replaceAll('\\', '\\\\').replaceAll('"', '\\"')}"`;
}
function renderNginxRule(rule: HeaderRule | undefined, pattern: string) {
  if (rule === undefined) {
    throw new Error(`No header rule for ${pattern}`);
  }
  const lines = Object.entries(rule.headers).map(
    ([name, value]) => `add_header ${name} ${quoteNginx(value)} always;`,
  );
  return `# Generated from config/security-headers.ts (${pattern}). Do not edit.\n${lines.join('\n')}\n`;
}
/**
 * Renders the rules the nginx preview needs. Host-scoped rules (the
 * workers.dev and staging noindex) only exist on Cloudflare and are skipped.
 * nginx does not inherit `add_header` into a location that sets its own, so
 * the two snippets are kept apart and the security one is included wherever
 * the cache one is.
 */
export function renderNginxSnippets(
  rules: readonly HeaderRule[],
): NginxSnippets {
  const find = (pattern: string) =>
    rules.find((rule) => rule.pattern === pattern);
  return {
    securityHeaders: renderNginxRule(find(BASE_PATTERN), BASE_PATTERN),
    cacheImmutable: renderNginxRule(find(ASSETS_PATTERN), ASSETS_PATTERN),
  };
}
