// Client module: binds the theme and motion toggles. The controls carry
// `data-reveal`: without JavaScript they are not displayed (no dead buttons), and
// once theme-init.js has set `data-js` their room is reserved but they stay
// invisible until this module sets `data-ready` on them (no layout shift).
import {
  parseTheme,
  readPreferences,
  writeMotion,
  writeTheme,
  type Motion,
  type Theme,
} from '../lib/preferences.ts';

const root = document.documentElement;

function getStorage(): Storage | undefined {
  try {
    return window.localStorage;
  } catch {
    return undefined;
  }
}

const storage = getStorage();
const state = readPreferences(storage);

function applyTheme(theme: Theme): void {
  if (theme === 'auto') delete root.dataset.theme;
  else root.dataset.theme = theme;
}

function applyMotion(motion: Motion): void {
  if (motion === 'off') root.dataset.motion = 'off';
  else delete root.dataset.motion;
}

applyTheme(state.theme);
applyMotion(state.motion);

const themeGroups = document.querySelectorAll<HTMLElement>(
  '[data-theme-toggle]',
);
const motionButtons = document.querySelectorAll<HTMLButtonElement>(
  '[data-motion-toggle]',
);

function syncTheme(): void {
  for (const button of document.querySelectorAll<HTMLButtonElement>(
    '[data-theme-value]',
  )) {
    const pressed = parseTheme(button.dataset.themeValue) === state.theme;
    button.setAttribute('aria-pressed', String(pressed));
  }
}

function syncMotion(): void {
  for (const button of motionButtons) {
    button.setAttribute('aria-pressed', String(state.motion === 'off'));
  }
}

for (const group of themeGroups) {
  group.dataset.ready = '';
  group.addEventListener('click', (event) => {
    const button = (event.target as Element).closest<HTMLButtonElement>(
      '[data-theme-value]',
    );
    if (!button) return;
    state.theme = parseTheme(button.dataset.themeValue);
    applyTheme(state.theme);
    writeTheme(storage, state.theme);
    syncTheme();
  });
}

for (const button of motionButtons) {
  button.dataset.ready = '';
  button.addEventListener('click', () => {
    state.motion = state.motion === 'off' ? 'on' : 'off';
    applyMotion(state.motion);
    writeMotion(storage, state.motion);
    syncMotion();
  });
}

syncTheme();
syncMotion();
