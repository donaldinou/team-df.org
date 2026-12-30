// Runs after `astro build`: renders config/security-headers.ts to
// dist/_headers (Cloudflare) and .generated/nginx/*.conf (preview server).
// Run: node scripts/postbuild.ts
import { mkdirSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { HEADER_RULES, type HeaderRule } from '../config/security-headers.ts';
import {
  renderCloudflareHeaders,
  renderNginxSnippets,
} from '../src/lib/headers.ts';
export interface PostbuildOptions {
  distDir: string;
  nginxDir: string;
  rules: readonly HeaderRule[];
}
/** Writes the generated files and returns their paths. */
export function postbuild({
  distDir,
  nginxDir,
  rules,
}: PostbuildOptions): string[] {
  const nginx = renderNginxSnippets(rules);
  const files: [string, string][] = [
    [join(distDir, '_headers'), renderCloudflareHeaders(rules)],
    [join(nginxDir, 'security-headers.conf'), nginx.securityHeaders],
    [join(nginxDir, 'cache-immutable.conf'), nginx.cacheImmutable],
  ];
  for (const [path, content] of files) {
    mkdirSync(join(path, '..'), { recursive: true });
    writeFileSync(path, content);
  }
  return files.map(([path]) => path);
}
/** CLI body: works below `root`, prints what was written, returns the exit code. */
export function main(root: string): number {
  const written = postbuild({
    distDir: join(root, 'dist'),
    nginxDir: join(root, '.generated', 'nginx'),
    rules: HEADER_RULES,
  });
  for (const path of written) console.log(`postbuild: wrote ${path}`);
  return 0;
}
if (import.meta.main) process.exitCode = main('.');
