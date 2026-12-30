import { describe, expect, it } from 'vitest';
import {
  evaluateLicenses,
  licenseExpression,
  packageName,
  parsePolicy,
} from './check-licenses.ts';
import type { LicensePolicy } from './check-licenses.ts';

const policy: LicensePolicy = {
  allowed: ['MIT', 'ISC', 'Apache-2.0'],
  exceptions: [
    {
      package: '@img/sharp-libvips-*',
      licenses: 'LGPL-3.0-or-later',
      reason: 'Build-time binary, never shipped in dist/.',
    },
    {
      package: 'font-pkg',
      licenses: 'OFL-1.1',
      reason: 'Self-hosted font, redistributable.',
    },
    {
      package: 'gone-pkg',
      licenses: 'MPL-2.0',
      reason: 'Not installed any more here.',
    },
  ],
};

describe('evaluateLicenses', () => {
  it('accepts allowed licenses and SPDX expressions that an allowed license satisfies', () => {
    const result = evaluateLicenses(
      {
        'a@1.0.0': { licenses: 'MIT' },
        'b@1.0.0': { licenses: '(MIT OR GPL-3.0-only)' },
        'c@1.0.0': { licenses: 'MIT OR CC0-1.0' },
        'd@1.0.0': { licenses: ['ISC', 'Apache-2.0'] },
        '@scope/e@2.0.0': { licenses: '(ISC AND MIT)' },
      },
      policy,
    );
    expect(result.violations).toEqual([]);
    expect(result.total).toBe(5);
  });

  it('rejects an AND expression with a license that is not allowed', () => {
    const result = evaluateLicenses(
      { 'a@1.0.0': { licenses: '(MIT AND CC-BY-3.0)' } },
      policy,
    );
    expect(result.violations).toEqual([
      'a@1.0.0: (MIT AND CC-BY-3.0) is not in the allowlist and has no exception in config/licenses.json',
    ]);
  });

  it('rejects a license that is not allowed', () => {
    const result = evaluateLicenses(
      { 'a@1.0.0': { licenses: 'GPL-3.0-only' } },
      policy,
    );
    expect(result.violations).toHaveLength(1);
  });

  it('rejects missing, unknown, guessed and UNLICENSED licenses', () => {
    const result = evaluateLicenses(
      {
        'none@1.0.0': {},
        'empty@1.0.0': { licenses: [] },
        'unknown@1.0.0': { licenses: 'UNKNOWN' },
        'guessed@1.0.0': { licenses: 'MIT*' },
        'unlicensed@1.0.0': { licenses: 'UNLICENSED' },
        'custom@1.0.0': { licenses: 'Custom: https://example.invalid/license' },
        'seeFile@1.0.0': { licenses: 'SEE LICENSE IN LICENSE.md' },
      },
      policy,
    );
    expect(result.violations).toHaveLength(7);
  });

  it('rejects an invalid SPDX expression', () => {
    const result = evaluateLicenses(
      { 'a@1.0.0': { licenses: 'MIT OR OR' } },
      policy,
    );
    expect(result.violations[0]).toContain('not a valid SPDX expression');
  });

  it('accepts a package through its exception, by name or prefix, and keeps the reason', () => {
    const result = evaluateLicenses(
      {
        '@img/sharp-libvips-linux-x64@1.3.5': { licenses: 'LGPL-3.0-or-later' },
        'font-pkg@6.0.1': { licenses: 'OFL-1.1' },
      },
      policy,
    );
    expect(result.violations).toEqual([]);
    expect(result.excepted.map(({ name }) => name)).toEqual([
      '@img/sharp-libvips-linux-x64@1.3.5',
      'font-pkg@6.0.1',
    ]);
    expect(result.excepted[1]?.reason).toContain('font');
  });

  it('fails when an excepted package changes license', () => {
    const result = evaluateLicenses(
      { 'font-pkg@7.0.0': { licenses: 'GPL-3.0-only' } },
      policy,
    );
    expect(result.violations[0]).toContain('written for OFL-1.1');
  });

  it('lists exceptions that matched nothing', () => {
    const result = evaluateLicenses({ 'a@1.0.0': { licenses: 'MIT' } }, policy);
    expect(result.unusedExceptions).toEqual([
      '@img/sharp-libvips-*',
      'font-pkg',
      'gone-pkg',
    ]);
  });
});

describe('helpers', () => {
  it('strips the version from a package id', () => {
    expect(packageName('left-pad@1.0.0')).toBe('left-pad');
    expect(packageName('@scope/pkg@2.0.0-beta.1')).toBe('@scope/pkg');
    expect(packageName('@scope/pkg')).toBe('@scope/pkg');
  });

  it('turns license lists into one expression', () => {
    expect(licenseExpression(undefined)).toBeUndefined();
    expect(licenseExpression([])).toBeUndefined();
    expect(licenseExpression('MIT')).toBe('MIT');
    expect(licenseExpression(['MIT', 'ISC'])).toBe('(MIT) AND (ISC)');
  });
});

describe('parsePolicy', () => {
  it('accepts a complete policy', () => {
    expect(parsePolicy(JSON.stringify(policy))).toEqual(policy);
  });

  it('rejects a policy without arrays', () => {
    expect(() => parsePolicy('{}')).toThrow('"allowed" and "exceptions"');
  });

  it('rejects an exception without a written reason', () => {
    const bad = {
      allowed: [],
      exceptions: [{ package: 'x', licenses: 'MPL-2.0', reason: 'ok' }],
    };
    expect(() => parsePolicy(JSON.stringify(bad))).toThrow('written reason');
  });
});
