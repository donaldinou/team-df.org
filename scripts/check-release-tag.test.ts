import { mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { pathToFileURL } from 'node:url';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { main, releaseTagProblems } from './check-release-tag.ts';

describe('releaseTagProblems', () => {
  it.each(['v2.0.0', 'v0.0.0'])('accepts the final tag %s', (tag) => {
    const version = tag.slice(1);
    expect(releaseTagProblems(tag, version)).toEqual([]);
    expect(releaseTagProblems(tag, version, true)).toEqual([]);
  });

  it.each([
    'v2.0.0-rc.1',
    'v2.0.0-beta',
    'v2.0.0-alpha.1.2',
    'v2.0.0-0',
    'v2.0.0-x-y.7',
    'v2.0.0-rc-1',
  ])('accepts the pre-release tag %s only when allowed', (tag) => {
    expect(releaseTagProblems(tag, '2.0.0', true)).toEqual([]);
    expect(releaseTagProblems(tag, '2.0.0')).toEqual([
      `the tag ${tag} is a pre-release, only a vX.Y.Z tag is accepted here`,
    ]);
  });

  it.each([
    '',
    '2.0.0',
    'v2',
    'v2.0',
    'v2.0.0.1',
    'v02.0.0',
    'v2.00.0',
    'v2.0.0-',
    'v2.0.0-01',
    'v2.0.0-rc..1',
    'v2.0.0-rc.',
    'v2.0.0+build',
    'v2.0.0-rc.1+build',
    'V2.0.0',
    'v2.0.0 ',
    'main',
    'refs/tags/v2.0.0',
    'v2.0.0\nv2.0.1',
  ])('refuses the malformed tag %j', (tag) => {
    for (const allowPrerelease of [false, true]) {
      expect(releaseTagProblems(tag, '2.0.0', allowPrerelease)).toEqual([
        `the tag ${tag} is not a SemVer vX.Y.Z tag`,
      ]);
    }
  });

  it('refuses a tag that differs from the package.json version', () => {
    expect(releaseTagProblems('v2.0.1', '2.0.0')).toEqual([
      'the tag v2.0.1 does not match package.json version 2.0.0 (run yarn release:prepare)',
    ]);
    expect(releaseTagProblems('v2.0.1-rc.1', '2.0.0', true)).toEqual([
      'the tag v2.0.1-rc.1 does not match package.json version 2.0.0 (run yarn release:prepare)',
    ]);
  });
});

describe('main', () => {
  let root: string;
  let packageJson: URL;

  beforeEach(() => {
    root = mkdtempSync(join(tmpdir(), 'check-release-tag-'));
    const file = join(root, 'package.json');
    writeFileSync(file, '{ "name": "x", "version": "2.3.4" }\n');
    packageJson = pathToFileURL(file);
  });

  afterEach(() => {
    rmSync(root, { recursive: true, force: true });
    vi.restoreAllMocks();
  });

  it('returns 0 for an acceptable tag and says so', () => {
    const log = vi.spyOn(console, 'log').mockImplementation(() => undefined);
    expect(main(['v2.3.4'], packageJson)).toBe(0);
    expect(log).toHaveBeenCalledWith('check-release-tag: v2.3.4 is acceptable');
  });

  it('accepts a pre-release only with --allow-prerelease, before or after the tag', () => {
    vi.spyOn(console, 'log').mockImplementation(() => undefined);
    const error = vi
      .spyOn(console, 'error')
      .mockImplementation(() => undefined);
    expect(main(['v2.3.4-rc.1'], packageJson)).toBe(1);
    expect(error).toHaveBeenCalledWith(
      '::error::the tag v2.3.4-rc.1 is a pre-release, only a vX.Y.Z tag is accepted here',
    );
    expect(main(['v2.3.4-rc.1', '--allow-prerelease'], packageJson)).toBe(0);
    expect(main(['--allow-prerelease', 'v2.3.4-rc.1'], packageJson)).toBe(0);
  });

  it('returns 1 and prints a workflow error for a refused tag', () => {
    const error = vi
      .spyOn(console, 'error')
      .mockImplementation(() => undefined);
    expect(main(['v9.9.9'], packageJson)).toBe(1);
    expect(error).toHaveBeenCalledWith(
      '::error::the tag v9.9.9 does not match package.json version 2.3.4 (run yarn release:prepare)',
    );
  });

  it('returns 2 with the usage when no tag is given', () => {
    const error = vi
      .spyOn(console, 'error')
      .mockImplementation(() => undefined);
    expect(main([], packageJson)).toBe(2);
    expect(main(['--allow-prerelease'], packageJson)).toBe(2);
    expect(error).toHaveBeenCalledWith(expect.stringContaining('usage:'));
  });

  it('throws when package.json has no version', () => {
    const file = join(root, 'package.json');
    writeFileSync(file, '{ "name": "x" }\n');
    expect(() => main(['v2.3.4'], pathToFileURL(file))).toThrow(
      'package.json has no "version" field',
    );
  });

  it('reads the real package.json by default', () => {
    vi.spyOn(console, 'error').mockImplementation(() => undefined);
    vi.spyOn(console, 'log').mockImplementation(() => undefined);
    expect(main(['v0.0.0-not-the-version', '--allow-prerelease'])).toBe(1);
  });
});
