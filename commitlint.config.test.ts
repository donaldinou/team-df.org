import lint from '@commitlint/lint';
import load from '@commitlint/load';
import { describe, expect, it } from 'vitest';
import { invalidTrailerValues, trailerValues } from './config/changelog.ts';

// The reset commit of FEAT-001: a breaking change with a footer paragraph and a trailer.
const RESET_COMMIT = `feat!: replace the Nuked-Klan 1.x PHP site with a static 2.x site

Remove the whole Nuked-Klan 1.7.7 PHP tree. The 1.x history stays on
branch 1.x and tag v1.7.7.

BREAKING CHANGE: the Nuked-Klan 1.7.7 PHP application is no longer part of 2.x.

Changelog: Removed
`;

async function problems(message: string): Promise<string[]> {
  const config = await load({}, { file: 'commitlint.config.mjs', cwd: '.' });
  const report = await lint(message, config.rules, {
    plugins: config.plugins,
    parserOpts: config.parserPreset?.parserOpts ?? {},
  });
  return report.errors.map((error) => error.name);
}

describe('commitlint changelog trailer rule', () => {
  it.each([
    'Added',
    'changed',
    'DEPRECATED',
    'Removed',
    'fixed',
    'Security',
    'skip',
  ])('accepts the trailer value %s', async (value) => {
    expect(
      await problems(`feat: add a thing\n\nChangelog: ${value}\n`),
    ).toEqual([]);
  });

  it('rejects an unknown trailer value', async () => {
    expect(await problems('feat: add a thing\n\nChangelog: Bogus\n')).toContain(
      'changelog-trailer-valid',
    );
  });

  it('rejects an empty trailer value', async () => {
    expect(await problems('feat: add a thing\n\nChangelog:\n')).toContain(
      'changelog-trailer-valid',
    );
  });

  it('accepts a commit without trailer', async () => {
    expect(await problems('fix(lib): handle an empty slug\n')).toEqual([]);
  });

  it('accepts the reset commit message', async () => {
    expect(await problems(RESET_COMMIT)).toEqual([]);
  });

  it('still rejects a non-conventional header', async () => {
    expect(await problems('first commit')).toEqual(
      expect.arrayContaining(['type-empty', 'subject-empty']),
    );
  });

  it('still rejects a header longer than 72 characters', async () => {
    expect(await problems(`feat: ${'a'.repeat(70)}`)).toContain(
      'header-max-length',
    );
  });
});

describe('trailer helpers', () => {
  it('reads every trailer value, whatever the case or spacing', () => {
    expect(
      trailerValues('x\n\nchangelog:Added\nCHANGELOG:   Fixed  \n'),
    ).toEqual(['Added', 'Fixed']);
  });

  it('lists only the invalid values', () => {
    expect(
      invalidTrailerValues('x\n\nChangelog: Added\nChangelog: nope\n'),
    ).toEqual(['nope']);
  });

  it('reads CRLF messages', () => {
    expect(trailerValues('x\r\n\r\nChangelog: Added\r\n')).toEqual(['Added']);
  });
});
