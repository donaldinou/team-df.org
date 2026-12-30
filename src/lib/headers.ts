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
