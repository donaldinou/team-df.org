import { describe, expect, it } from 'vitest';
import {
  DEFAULT_PREFERENCES,
  MOTION_KEY,
  THEME_KEY,
  nextTheme,
  parseMotion,
  parseTheme,
  readPreferences,
  writeMotion,
  writeTheme,
  type StorageLike,
} from './preferences.ts';

function memoryStorage(initial: Record<string, string> = {}): StorageLike & {
  data: Map<string, string>;
} {
  const data = new Map(Object.entries(initial));
  return {
    data,
    getItem: (key) => data.get(key) ?? null,
    setItem: (key, value) => void data.set(key, value),
  };
}

const throwingStorage: StorageLike = {
  getItem: () => {
    throw new Error('blocked');
  },
  setItem: () => {
    throw new Error('blocked');
  },
};

describe('parseTheme', () => {
  it.each(['auto', 'light', 'dark'] as const)('keeps %s', (theme) => {
    expect(parseTheme(theme)).toBe(theme);
  });

  it.each([null, undefined, '', 'Dark', 'blue', 1, {}])(
    'falls back to auto for %j',
    (value) => {
      expect(parseTheme(value)).toBe('auto');
    },
  );
});

describe('parseMotion', () => {
  it.each(['on', 'off'] as const)('keeps %s', (motion) => {
    expect(parseMotion(motion)).toBe(motion);
  });

  it.each([null, undefined, '', 'OFF', 'none', 0])(
    'falls back to on for %j',
    (value) => {
      expect(parseMotion(value)).toBe('on');
    },
  );
});

describe('readPreferences', () => {
  it('returns the defaults for an empty storage', () => {
    expect(readPreferences(memoryStorage())).toEqual(DEFAULT_PREFERENCES);
  });

  it('reads saved values and ignores invalid ones', () => {
    expect(
      readPreferences(
        memoryStorage({ [THEME_KEY]: 'dark', [MOTION_KEY]: 'off' }),
      ),
    ).toEqual({ theme: 'dark', motion: 'off' });
    expect(
      readPreferences(
        memoryStorage({ [THEME_KEY]: 'neon', [MOTION_KEY]: 'x' }),
      ),
    ).toEqual(DEFAULT_PREFERENCES);
  });

  it('returns the defaults for a missing or throwing storage', () => {
    expect(readPreferences(undefined)).toEqual(DEFAULT_PREFERENCES);
    expect(readPreferences(null)).toEqual(DEFAULT_PREFERENCES);
    expect(readPreferences(throwingStorage)).toEqual(DEFAULT_PREFERENCES);
  });
});

describe('writeTheme and writeMotion', () => {
  it('persist under the documented keys', () => {
    const storage = memoryStorage();
    writeTheme(storage, 'light');
    writeMotion(storage, 'off');
    expect(storage.data.get(THEME_KEY)).toBe('light');
    expect(storage.data.get(MOTION_KEY)).toBe('off');
    expect(readPreferences(storage)).toEqual({ theme: 'light', motion: 'off' });
  });

  it('tolerate a missing or throwing storage', () => {
    expect(() => {
      writeTheme(undefined, 'dark');
      writeMotion(null, 'off');
      writeTheme(throwingStorage, 'dark');
      writeMotion(throwingStorage, 'off');
    }).not.toThrow();
  });
});

describe('nextTheme', () => {
  it('cycles auto, light, dark and back', () => {
    expect(nextTheme('auto')).toBe('light');
    expect(nextTheme('light')).toBe('dark');
    expect(nextTheme('dark')).toBe('auto');
  });
});
