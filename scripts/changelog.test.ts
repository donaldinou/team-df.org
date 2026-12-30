// Integration test: builds a throwaway Git repository with one commit per mapping rule,
// runs the real git-cliff with the real cliff.toml and checks the generated sections.
import { execFileSync } from 'node:child_process';
import {
  copyFileSync,
  mkdtempSync,
  readFileSync,
  rmSync,
  writeFileSync,
} from 'node:fs';
import { tmpdir } from 'node:os';
import { join, resolve } from 'node:path';
import { afterAll, beforeAll, describe, expect, it, vi } from 'vitest';
import { runCliff, validateChangelog } from './check-changelog.ts';
import { main as prepare } from './release-prepare.ts';

const CLIFF = resolve('node_modules/.bin/git-cliff');
let root = '';

function git(args: string[], input?: string): string {
  return execFileSync('git', args, {
    cwd: root,
    encoding: 'utf8',
    input,
    env: {
      ...process.env,
      GIT_AUTHOR_NAME: 'Test',
      GIT_AUTHOR_EMAIL: 'test@example.invalid',
      GIT_COMMITTER_NAME: 'Test',
      GIT_COMMITTER_EMAIL: 'test@example.invalid',
      GIT_COMMITTER_DATE: '2027-03-04T10:00:00Z',
      GIT_AUTHOR_DATE: '2027-03-04T10:00:00Z',
    },
  });
}

function commit(message: string): void {
  git(['commit', '--allow-empty', '--no-gpg-sign', '-F', '-'], message);
}

function changelog(args: string[] = []): string {
  return runCliff(args, { root, cliff: CLIFF });
}

/** Bullet lines of one section of one release heading. */
function entries(markdown: string, heading: string, section: string): string[] {
  const release = markdown
    .split(/^## /m)
    .find((part) => part.startsWith(heading));
  const body = release
    ?.split(/^### /m)
    .find((part) => part.startsWith(`${section}\n`));
  return (body ?? '')
    .split('\n')
    .filter((line) => line.startsWith('- '))
    .map((line) => line.slice(2));
}

beforeAll(() => {
  root = mkdtempSync(join(tmpdir(), 'team-df-changelog-'));
  git(['init', '--quiet', '--initial-branch=main']);
  copyFileSync('cliff.toml', join(root, 'cliff.toml'));
  writeFileSync(
    join(root, 'package.json'),
    '{\n  "name": "fixture",\n  "version": "2.0.0"\n}\n',
  );
  // 1.x history: not conventional commits, then the v1.7.7 tag.
  commit('first commit');
  commit('feat : v1.7.7');
  git(['tag', 'v1.7.7']);
  // 2.x history, one commit per mapping rule.
  commit(
    'feat!: replace the old site\n\nBREAKING CHANGE: the old site is gone.\n\nChangelog: Removed',
  );
  commit('feat(home): add the hero');
  commit('fix(lib): handle an empty slug');
  commit('perf: cache the sitemap');
  commit('refactor(i18n): split the dictionaries');
  commit('refactor: replace the old helper\n\nChangelog: Deprecated');
  commit('fix(deps): bump a vulnerable package\n\nChangelog: Security');
  commit('feat: internal toggle\n\nChangelog: skip');
  commit('chore: tidy the scripts');
  commit('docs: explain the flow');
  commit('test: cover the helper');
  commit('ci: pin the actions');
  commit('build: update the image');
  commit('style: align quotes');
  commit('chore: surface a note\n\nChangelog: added');
  commit('build!: drop Node 24');
  commit('revert: undo the hero');
  commit('wip: unknown type');
  commit('Merge branch somewhere');
});

afterAll(() => {
  rmSync(root, { recursive: true, force: true });
});

describe('git-cliff mapping on a throwaway repository', () => {
  it('maps every commit type and trailer to the right section', () => {
    const output = changelog();
    expect(entries(output, '[Unreleased]', 'Added')).toEqual([
      '**home:** Add the hero',
      'Surface a note',
    ]);
    expect(entries(output, '[Unreleased]', 'Fixed')).toEqual([
      '**lib:** Handle an empty slug',
    ]);
    expect(entries(output, '[Unreleased]', 'Changed')).toEqual([
      'Cache the sitemap',
      '**i18n:** Split the dictionaries',
      '**BREAKING:** Drop Node 24',
      'Undo the hero',
    ]);
    expect(entries(output, '[Unreleased]', 'Deprecated')).toEqual([
      'Replace the old helper',
    ]);
    expect(entries(output, '[Unreleased]', 'Removed')).toEqual([
      '**BREAKING:** Replace the old site',
    ]);
    expect(entries(output, '[Unreleased]', 'Security')).toEqual([
      '**deps:** Bump a vulnerable package',
    ]);
  });

  it('hides chore, docs, test, ci, build and style, the skip trailer and unknown types', () => {
    const output = changelog();
    for (const hidden of [
      'tidy the scripts',
      'explain the flow',
      'cover the helper',
      'pin the actions',
      'update the image',
      'align quotes',
      'internal toggle',
      'unknown type',
      'Merge branch',
    ]) {
      expect(output.toLowerCase()).not.toContain(hidden.toLowerCase());
    }
  });

  it('never lists the 1.x history', () => {
    const output = changelog();
    expect(output).not.toContain('first commit');
    expect(output).not.toContain('v1.7.7 ');
    expect(output).not.toMatch(/^## \[1\./m);
  });

  it('orders the sections as Keep a Changelog does', () => {
    const headings = changelog()
      .split('\n')
      .filter((line) => line.startsWith('### '));
    expect(headings).toEqual([
      '### Added',
      '### Changed',
      '### Deprecated',
      '### Removed',
      '### Fixed',
      '### Security',
    ]);
  });

  it('produces output the validator accepts', () => {
    expect(validateChangelog(changelog())).toEqual([]);
  });

  it('renders tagged releases newest first, with compare links', () => {
    git(['tag', 'v2.0.0']);
    commit('fix: patch the hero');
    git(['tag', 'v2.0.1']);
    commit('feat: add a page');
    const output = changelog();
    expect(output).toMatch(
      /^## \[Unreleased\][\s\S]*^## \[2\.0\.1\] - 2027-03-04[\s\S]*^## \[2\.0\.0\] - 2027-03-04/m,
    );
    expect(output).toContain(
      '[2.0.1]: https://github.com/donaldinou/team-df.org/compare/v2.0.0...v2.0.1',
    );
    expect(output).toContain(
      '[2.0.0]: https://github.com/donaldinou/team-df.org/releases/tag/v2.0.0',
    );
    expect(output).toContain(
      '[Unreleased]: https://github.com/donaldinou/team-df.org/compare/v2.0.1...HEAD',
    );
    expect(entries(output, '[2.0.0]', 'Removed')).toEqual([
      '**BREAKING:** Replace the old site',
    ]);
    expect(validateChangelog(output)).toEqual([]);
  });
});

describe('release-prepare on the throwaway repository', () => {
  it('writes package.json and CHANGELOG.md and does not commit, tag or push', () => {
    const headBefore = git(['rev-parse', 'HEAD']);
    const log = vi.spyOn(console, 'log').mockImplementation(() => undefined);
    const code = prepare(['2.1.0'], { root, cliff: CLIFF });
    log.mockRestore();
    expect(code).toBe(0);
    expect(readFileSync(join(root, 'package.json'), 'utf8')).toBe(
      '{\n  "name": "fixture",\n  "version": "2.1.0"\n}\n',
    );
    const written = readFileSync(join(root, 'CHANGELOG.md'), 'utf8');
    expect(written).toMatch(/^## \[2\.1\.0\] - \d{4}-\d{2}-\d{2}$/m);
    expect(written).not.toContain('[Unreleased]');
    expect(validateChangelog(written, { tag: 'v2.1.0' })).toEqual([]);
    expect(git(['rev-parse', 'HEAD'])).toBe(headBefore);
    expect(git(['tag', '--list', 'v2.1.0'])).toBe('');
  });

  it('refuses a version that is not above the latest release, and writes nothing', () => {
    const before = readFileSync(join(root, 'package.json'), 'utf8');
    const error = vi
      .spyOn(console, 'error')
      .mockImplementation(() => undefined);
    expect(prepare(['2.0.1'], { root, cliff: CLIFF })).toBe(1);
    expect(prepare(['2.0.0'], { root, cliff: CLIFF })).toBe(1);
    expect(prepare(['v2.2.0'], { root, cliff: CLIFF })).toBe(1);
    error.mockRestore();
    expect(readFileSync(join(root, 'package.json'), 'utf8')).toBe(before);
  });
});
