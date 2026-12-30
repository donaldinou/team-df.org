import { mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import {
  checkConsistency,
  main,
  parseFroms,
  type Source,
} from './check-consistency.ts';
const D = `sha256:${'a'.repeat(64)}`;
const E = `sha256:${'b'.repeat(64)}`;
const DOCKERFILE = `# comment
FROM node:26.15.1-alpine3.25@${D} AS base
RUN true
FROM mcr.microsoft.com/playwright:v1.66.1-noble@${E} AS e2e
FROM base AS deps
FROM nginxinc/nginx-unprivileged:1.30.6-alpine@${D} AS runtime
`;
const PACKAGE = JSON.stringify({
  devDependencies: { '@playwright/test': '1.66.1' },
});
const GOOD: Source = {
  nvmrc: '26\n',
  dockerfile: DOCKERFILE,
  packageJson: PACKAGE,
};
describe('parseFroms', () => {
  it('reads name, tag and digest of every FROM', () => {
    expect(
      parseFroms(DOCKERFILE).map(({ name, tag, digest }) => [
        name,
        tag,
        digest,
      ]),
    ).toEqual([
      ['node', '26.15.1-alpine3.25', D],
      ['mcr.microsoft.com/playwright', 'v1.66.1-noble', E],
      ['nginxinc/nginx-unprivileged', '1.30.6-alpine', D],
    ]);
  });
  it('skips a FROM that starts from an earlier stage', () => {
    expect(parseFroms(DOCKERFILE).map(({ name }) => name)).not.toContain(
      'base',
    );
  });
  it('handles a platform flag, a missing tag and a registry port', () => {
    const froms = parseFroms(
      'FROM --platform=linux/amd64 alpine\nFROM localhost:5000/team/app:1.2@' +
        D,
    );
    expect(froms).toEqual([
      {
        reference: 'alpine',
        name: 'alpine',
        tag: undefined,
        digest: undefined,
      },
      {
        reference: `localhost:5000/team/app:1.2@${D}`,
        name: 'localhost:5000/team/app',
        tag: '1.2',
        digest: D,
      },
    ]);
  });
});
describe('checkConsistency', () => {
  it('accepts consistent files', () => {
    expect(checkConsistency(GOOD)).toEqual([]);
  });
  it('accepts a v-prefixed or full .nvmrc', () => {
    expect(checkConsistency({ ...GOOD, nvmrc: 'v26.15.1\n' })).toEqual([]);
  });
  it('reports a Node major that differs from .nvmrc', () => {
    expect(checkConsistency({ ...GOOD, nvmrc: '24\n' })).toEqual([
      '.nvmrc says Node 24 but the Dockerfile uses node:26.15.1-alpine3.25',
    ]);
  });
  it('reports a Playwright image that differs from @playwright/test', () => {
    const packageJson = JSON.stringify({
      devDependencies: { '@playwright/test': '1.67.0' },
    });
    expect(checkConsistency({ ...GOOD, packageJson })).toEqual([
      '@playwright/test is 1.67.0 but the Dockerfile uses mcr.microsoft.com/playwright:v1.66.1-noble',
    ]);
  });
  it('reports a missing @playwright/test dependency', () => {
    expect(checkConsistency({ ...GOOD, packageJson: '{}' })).toEqual([
      '@playwright/test is missing but the Dockerfile uses mcr.microsoft.com/playwright:v1.66.1-noble',
    ]);
  });
  it('reports a Playwright tag without a version', () => {
    const dockerfile = DOCKERFILE.replace('v1.66.1-noble', 'noble');
    expect(checkConsistency({ ...GOOD, dockerfile })).toHaveLength(1);
  });
  it('reports a FROM without digest or with a malformed one', () => {
    const dockerfile = DOCKERFILE.replace(`@${D} AS base`, ' AS base').replace(
      `@${E}`,
      '@sha256:abc',
    );
    expect(checkConsistency({ ...GOOD, dockerfile })).toEqual([
      'FROM node:26.15.1-alpine3.25 is not pinned by a sha256 digest',
      'FROM mcr.microsoft.com/playwright:v1.66.1-noble@sha256:abc is not pinned by a sha256 digest',
    ]);
  });
  it('reports a Dockerfile without node or Playwright image', () => {
    const dockerfile = `FROM alpine@${D}\n`;
    expect(checkConsistency({ ...GOOD, dockerfile })).toEqual([
      'No node image in the Dockerfile',
      'No Playwright image in the Dockerfile',
    ]);
  });
  it('reports an empty Dockerfile', () => {
    expect(checkConsistency({ ...GOOD, dockerfile: '' })).toContain(
      'The Dockerfile has no FROM instruction',
    );
  });
});
describe('main', () => {
  let root: string;
  beforeEach(() => {
    root = mkdtempSync(join(tmpdir(), 'consistency-'));
    writeFileSync(join(root, 'Dockerfile'), DOCKERFILE);
    writeFileSync(join(root, 'package.json'), PACKAGE);
  });
  afterEach(() => {
    rmSync(root, { recursive: true, force: true });
    vi.restoreAllMocks();
  });
  it('returns 0 for consistent files', () => {
    writeFileSync(join(root, '.nvmrc'), '26\n');
    const log = vi.spyOn(console, 'log').mockImplementation(() => undefined);
    expect(main(root)).toBe(0);
    expect(log).toHaveBeenCalledOnce();
  });
  it('returns 1 and prints each problem when .nvmrc drifts', () => {
    writeFileSync(join(root, '.nvmrc'), '24\n');
    const error = vi
      .spyOn(console, 'error')
      .mockImplementation(() => undefined);
    expect(main(root)).toBe(1);
    expect(error).toHaveBeenCalledTimes(2);
  });
});
