import { mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { afterEach, describe, expect, it, vi } from 'vitest';
import { main, parseArgs, validateChangelog } from './check-changelog.ts';

const HEADER = '# Changelog\n\nAll notable changes are documented here.\n\n';
const VALID = `${HEADER}## [Unreleased]

### Added

- **home:** Add the hero

## [2.1.0] - 2027-02-01

### Fixed

- Handle an empty slug

## [2.0.0] - 2027-01-01

### Removed

- **BREAKING:** Replace the old site

[Unreleased]: https://example.invalid/compare/v2.1.0...HEAD
[2.1.0]: https://example.invalid/compare/v2.0.0...v2.1.0
[2.0.0]: https://example.invalid/releases/tag/v2.0.0
`;

describe('validateChangelog', () => {
  it('accepts a valid changelog', () => {
    expect(validateChangelog(VALID)).toEqual([]);
  });

  it('accepts a changelog without Unreleased and a header-only changelog', () => {
    expect(
      validateChangelog(
        VALID.replace(/## \[Unreleased\][\s\S]*?(?=## \[2\.1)/, ''),
      ),
    ).toEqual([]);
    expect(validateChangelog(HEADER)).toEqual([]);
  });

  it('rejects Unreleased that is not first', () => {
    const moved = `${HEADER}## [2.0.0] - 2027-01-01\n\n### Added\n\n- A\n\n## [Unreleased]\n\n### Added\n\n- B\n`;
    expect(validateChangelog(moved)).toContain(
      'Unreleased must be the first section',
    );
  });

  it('rejects a section outside the six names, in any case', () => {
    for (const name of ['Features', 'added', 'Bug Fixes']) {
      const text = `${HEADER}## [Unreleased]\n\n### ${name}\n\n- A\n`;
      expect(validateChangelog(text).join('\n')).toContain(
        'is not one of Added, Changed, Deprecated, Removed, Fixed, Security',
      );
    }
  });

  it('rejects a 1.x release', () => {
    const text = `${HEADER}## [1.7.7] - 2012-01-01\n\n### Added\n\n- A\n`;
    expect(validateChangelog(text).join('\n')).toContain('below 2.0.0');
  });

  it('rejects a version that is not SemVer', () => {
    const text = `${HEADER}## [2.0] - 2027-01-01\n\n### Added\n\n- A\n`;
    expect(validateChangelog(text)).toContain(
      'a dated release has no valid SemVer version',
    );
  });

  it('rejects a date that is not ISO', () => {
    for (const heading of [
      '## [2.0.0] - 2027-1-1',
      '## [2.0.0] - 01/01/2027',
      '## [2.0.0]',
    ]) {
      const text = `${HEADER}${heading}\n\n### Added\n\n- A\n`;
      expect(validateChangelog(text).join('\n')).toContain(
        'release heading must be',
      );
    }
  });

  it('rejects an impossible date', () => {
    const text = `${HEADER}## [2.0.0] - 2027-13-45\n\n### Added\n\n- A\n`;
    expect(validateChangelog(text).join('\n')).toContain('no valid ISO date');
  });

  it('rejects duplicated and misordered versions', () => {
    const duplicated = `${HEADER}## [2.0.0] - 2027-01-01\n\n### Added\n\n- A\n\n## [2.0.0] - 2027-01-01\n\n### Added\n\n- B\n`;
    expect(validateChangelog(duplicated).join('\n')).toContain('appears twice');
    const misordered = `${HEADER}## [2.0.0] - 2027-01-01\n\n### Added\n\n- A\n\n## [2.1.0] - 2027-02-01\n\n### Added\n\n- B\n`;
    expect(validateChangelog(misordered).join('\n')).toContain('newest first');
  });

  it('reports a text that is not a changelog', () => {
    expect(validateChangelog('no title here').length).toBeGreaterThan(0);
  });

  it('checks that the requested tag exists', () => {
    expect(validateChangelog(VALID, { tag: 'v2.1.0' })).toEqual([]);
    expect(validateChangelog(VALID, { tag: 'v2.2.0' })).toEqual([
      'release v2.2.0 is missing',
    ]);
  });
});

describe('parseArgs', () => {
  it('reads --tag', () => {
    expect(parseArgs(['--tag', 'v2.0.0'])).toEqual({
      tag: 'v2.0.0',
      error: undefined,
    });
    expect(parseArgs([])).toEqual({ tag: undefined, error: undefined });
  });

  it('rejects a missing or malformed tag', () => {
    expect(parseArgs(['--tag']).error).toContain('--tag needs');
    expect(parseArgs(['--tag', '2.0.0']).error).toContain('--tag needs');
  });
});

describe('main', () => {
  const dirs: string[] = [];
  afterEach(() => {
    vi.restoreAllMocks();
    for (const dir of dirs.splice(0))
      rmSync(dir, { recursive: true, force: true });
  });

  function fixture(changelog: string | undefined): string {
    const dir = mkdtempSync(join(tmpdir(), 'team-df-check-changelog-'));
    dirs.push(dir);
    if (changelog !== undefined)
      writeFileSync(join(dir, 'CHANGELOG.md'), changelog);
    // A stand-in for git-cliff that prints a valid changelog.
    const cliff = join(dir, 'fake-cliff.sh');
    writeFileSync(cliff, `#!/bin/sh\ncat <<'EOF'\n${VALID}EOF\n`, {
      mode: 0o755,
    });
    return dir;
  }

  it('passes when the committed file and the generated output are valid', () => {
    const log = vi.spyOn(console, 'log').mockImplementation(() => undefined);
    const root = fixture(VALID);
    expect(main([], { root, cliff: join(root, 'fake-cliff.sh') })).toBe(0);
    expect(log.mock.calls[0]?.[0]).toContain('valid Keep a Changelog 1.1.0');
    expect(
      main(['--tag', 'v2.0.0'], { root, cliff: join(root, 'fake-cliff.sh') }),
    ).toBe(0);
  });

  it('fails when CHANGELOG.md is missing or invalid', () => {
    const error = vi
      .spyOn(console, 'error')
      .mockImplementation(() => undefined);
    const missing = fixture(undefined);
    expect(
      main([], { root: missing, cliff: join(missing, 'fake-cliff.sh') }),
    ).toBe(1);
    const invalid = fixture(`${HEADER}## [1.0.0] - 2012-01-01\n`);
    expect(
      main([], { root: invalid, cliff: join(invalid, 'fake-cliff.sh') }),
    ).toBe(1);
    expect(error.mock.calls.flat().join('\n')).toContain(
      'CHANGELOG.md does not exist',
    );
  });

  it('fails on a bad --tag argument', () => {
    const error = vi
      .spyOn(console, 'error')
      .mockImplementation(() => undefined);
    expect(main(['--tag'])).toBe(2);
    expect(error).toHaveBeenCalled();
  });
});
