/** localStorage keys. public/theme-init.js repeats them (see preferences.parity.test.ts). */
export const THEME_KEY = 'df-theme';
export const MOTION_KEY = 'df-motion';

const THEMES = ['auto', 'light', 'dark'] as const;
export type Theme = (typeof THEMES)[number];

/** `off` is the "stop animations" choice; `on` is the default. */
const MOTIONS = ['on', 'off'] as const;
export type Motion = (typeof MOTIONS)[number];

export interface Preferences {
  theme: Theme;
  motion: Motion;
}

/** The part of `Storage` this module needs, so tests can pass a plain object. */
export interface StorageLike {
  getItem(key: string): string | null;
  setItem(key: string, value: string): void;
}

export const DEFAULT_PREFERENCES: Readonly<Preferences> = {
  theme: 'auto',
  motion: 'on',
};

/** Any unknown value falls back to `auto`. */
export function parseTheme(value: unknown): Theme {
  return THEMES.find((theme) => theme === value) ?? DEFAULT_PREFERENCES.theme;
}

/** Any unknown value falls back to `on`. */
export function parseMotion(value: unknown): Motion {
  return (
    MOTIONS.find((motion) => motion === value) ?? DEFAULT_PREFERENCES.motion
  );
}

/** Reads a key; a missing or throwing storage (private mode, blocked) yields null. */
function safeGet(
  storage: StorageLike | null | undefined,
  key: string,
): string | null {
  try {
    return storage?.getItem(key) ?? null;
  } catch {
    return null;
  }
}

function safeSet(
  storage: StorageLike | null | undefined,
  key: string,
  value: string,
): void {
  try {
    storage?.setItem(key, value);
  } catch {
    // The choice still applies to the current page, it is just not persisted.
  }
}

export function readPreferences(
  storage: StorageLike | null | undefined,
): Preferences {
  return {
    theme: parseTheme(safeGet(storage, THEME_KEY)),
    motion: parseMotion(safeGet(storage, MOTION_KEY)),
  };
}

export function writeTheme(
  storage: StorageLike | null | undefined,
  theme: Theme,
): void {
  safeSet(storage, THEME_KEY, theme);
}

export function writeMotion(
  storage: StorageLike | null | undefined,
  motion: Motion,
): void {
  safeSet(storage, MOTION_KEY, motion);
}

/** The theme after `current` when cycling auto, light, dark. */
export function nextTheme(current: Theme): Theme {
  const index = THEMES.indexOf(current);
  return THEMES[(index + 1) % THEMES.length] ?? DEFAULT_PREFERENCES.theme;
}
