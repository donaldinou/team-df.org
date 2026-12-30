import { readFileSync } from 'node:fs';
import { runInNewContext } from 'node:vm';
import { describe, expect, it } from 'vitest';
import { MOTION_KEY, THEME_KEY } from './preferences.ts';

const script = readFileSync(
  new URL('../../public/theme-init.js', import.meta.url),
  'utf8',
);

/** Runs public/theme-init.js against a fake document and storage. */
function run(
  storage: Record<string, string> | 'throws',
): Record<string, string> {
  const dataset: Record<string, string> = {};
  runInNewContext(script, {
    document: { documentElement: { dataset } },
    localStorage: {
      getItem: (key: string) => {
        if (storage === 'throws') throw new Error('blocked');
        return storage[key] ?? null;
      },
    },
  });
  return dataset;
}

describe('public/theme-init.js', () => {
  it('uses the same storage keys as src/lib/preferences.ts', () => {
    expect(script).toContain(`'${THEME_KEY}'`);
    expect(script).toContain(`'${MOTION_KEY}'`);
  });

  it('applies a saved theme and motion choice', () => {
    expect(run({ [THEME_KEY]: 'dark', [MOTION_KEY]: 'off' })).toEqual({
      theme: 'dark',
      motion: 'off',
    });
    expect(run({ [THEME_KEY]: 'light' })).toEqual({ theme: 'light' });
  });

  it('leaves data-theme unset for auto, unknown values and no value', () => {
    expect(run({ [THEME_KEY]: 'auto' })).toEqual({});
    expect(run({ [THEME_KEY]: 'neon', [MOTION_KEY]: 'on' })).toEqual({});
    expect(run({})).toEqual({});
  });

  it('does not throw when the storage is blocked', () => {
    expect(run('throws')).toEqual({});
  });
});
