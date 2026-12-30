import { mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { HEADER_RULES } from '../config/security-headers.ts';
import {
  renderCloudflareHeaders,
  renderNginxSnippets,
} from '../src/lib/headers.ts';
import { main, postbuild } from './postbuild.ts';
let root: string;
beforeEach(() => {
  root = mkdtempSync(join(tmpdir(), 'postbuild-'));
});
afterEach(() => {
  rmSync(root, { recursive: true, force: true });
  vi.restoreAllMocks();
});
describe('postbuild', () => {
  it('writes _headers and both nginx snippets from the rules', () => {
    const distDir = join(root, 'dist');
    const nginxDir = join(root, 'nginx');
    const written = postbuild({ distDir, nginxDir, rules: HEADER_RULES });
    const nginx = renderNginxSnippets(HEADER_RULES);
    expect(written).toEqual([
      join(distDir, '_headers'),
      join(nginxDir, 'security-headers.conf'),
      join(nginxDir, 'cache-immutable.conf'),
    ]);
    expect(readFileSync(join(distDir, '_headers'), 'utf8')).toBe(
      renderCloudflareHeaders(HEADER_RULES),
    );
    expect(readFileSync(join(nginxDir, 'security-headers.conf'), 'utf8')).toBe(
      nginx.securityHeaders,
    );
    expect(readFileSync(join(nginxDir, 'cache-immutable.conf'), 'utf8')).toBe(
      nginx.cacheImmutable,
    );
  });
  it('overwrites files of an earlier run', () => {
    const options = {
      distDir: join(root, 'dist'),
      nginxDir: join(root, 'nginx'),
    };
    postbuild({ ...options, rules: HEADER_RULES });
    postbuild({
      ...options,
      rules: [
        { pattern: '/*', headers: { 'X-Test': '1' } },
        { pattern: '/_astro/*', headers: { 'Cache-Control': 'no-store' } },
      ],
    });
    expect(readFileSync(join(options.distDir, '_headers'), 'utf8')).toContain(
      'X-Test: 1',
    );
    expect(
      readFileSync(join(options.nginxDir, 'cache-immutable.conf'), 'utf8'),
    ).toContain('add_header Cache-Control "no-store" always;');
  });
});
describe('main', () => {
  it('writes below the given root and reports every file', () => {
    const log = vi.spyOn(console, 'log').mockImplementation(() => undefined);
    expect(main(root)).toBe(0);
    expect(log).toHaveBeenCalledTimes(3);
    expect(readFileSync(join(root, 'dist', '_headers'), 'utf8')).toContain(
      'Content-Security-Policy',
    );
    expect(
      readFileSync(
        join(root, '.generated', 'nginx', 'security-headers.conf'),
        'utf8',
      ),
    ).toContain('add_header Content-Security-Policy');
  });
});
