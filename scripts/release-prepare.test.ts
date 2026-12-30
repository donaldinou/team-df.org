import { describe, expect, it } from 'vitest';
import {
  assertReleasable,
  parseReleaseVersion,
  readPackageVersion,
  releaseCommand,
  releaseCommitMessage,
  setPackageVersion,
} from './release-prepare.ts';

describe('parseReleaseVersion', () => {
  it('accepts x.y.z', () => {
    expect(parseReleaseVersion('2.10.3')).toBe('2.10.3');
  });

  it.each([undefined, '', 'v2.0.0', '2.0', '2.0.0-rc.1', '02.0.0', 'latest'])(
    'rejects %s',
    (input) => {
      expect(() => parseReleaseVersion(input)).toThrow(
        /must look like|valid SemVer/,
      );
    },
  );
});

describe('assertReleasable', () => {
  it('allows the version already in package.json when no release exists yet', () => {
    expect(() => {
      assertReleasable('2.0.0', '2.0.0', ['v1.7.7']);
    }).not.toThrow();
  });

  it('allows a higher version than the latest release', () => {
    expect(() => {
      assertReleasable('2.1.0', '2.0.1', ['v1.7.7', 'v2.0.0', 'v2.0.1']);
    }).not.toThrow();
  });

  it('rejects a version below package.json', () => {
    expect(() => {
      assertReleasable('2.0.0', '2.1.0', []);
    }).toThrow('lower than the current');
  });

  it('rejects a version that is not above the latest release', () => {
    expect(() => {
      assertReleasable('2.0.1', '2.0.0', ['v2.0.1', 'v2.0.0']);
    }).toThrow('greater than the latest release v2.0.1');
  });

  it('ignores 1.x and non-SemVer tags', () => {
    expect(() => {
      assertReleasable('2.0.0', '2.0.0', ['v1.99.0', 'vNext', 'v1.7.7']);
    }).not.toThrow();
  });
});

describe('package.json helpers', () => {
  const text =
    '{\n  "name": "x",\n  "version": "2.0.0",\n  "scripts": { "version": "echo" }\n}\n';

  it('replaces only the version field', () => {
    expect(setPackageVersion(text, '2.1.0')).toBe(
      text.replace('"version": "2.0.0"', '"version": "2.1.0"'),
    );
  });

  it('reads the version', () => {
    expect(readPackageVersion(text)).toBe('2.0.0');
  });

  it('fails without a version', () => {
    expect(() => setPackageVersion('{}', '2.0.0')).toThrow('no "version"');
    expect(() => readPackageVersion('{}')).toThrow('no "version"');
  });
});

describe('follow-up text', () => {
  it('prints the release commit message and the gh command', () => {
    expect(releaseCommitMessage('2.1.0')).toBe('chore(release): v2.1.0');
    expect(releaseCommand('2.1.0')).toContain(
      'gh release create v2.1.0 --target 2.x',
    );
  });
});
