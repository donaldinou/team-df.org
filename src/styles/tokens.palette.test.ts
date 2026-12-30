import { readFileSync } from 'node:fs';
import { describe, expect, it } from 'vitest';
import { parseTokens, tokenHex, type ColorMode } from '../lib/contrast.ts';

/** Shape of design/mascot/palettes/dune.json, the part this test reads. */
interface PaletteToken {
  light: string | null;
  dark: string | null;
}
interface PaletteGroup {
  tokens: Record<string, PaletteToken>;
}
interface Palette {
  groups: { ui: PaletteGroup; logo: PaletteGroup };
}

const palette = JSON.parse(
  readFileSync(
    new URL('../../design/mascot/palettes/dune.json', import.meta.url),
    'utf8',
  ),
) as Palette;
const tokens = parseTokens(
  readFileSync(new URL('./tokens.css', import.meta.url), 'utf8'),
);

/**
 * Interface roles whose semantic token name differs from the dune role (the
 * names the foundation templates already use). Other roles keep their name.
 */
const UI_RENAMES: Readonly<Record<string, string>> = {
  bg: 'surface',
  'bg-alt': 'surface-alt',
  surface: 'surface-raised',
  'surface-raised': 'surface-overlay',
  'border-strong': 'control-border',
  text: 'fg',
  'text-muted': 'fg-muted',
  'on-accent': 'accent-fg',
  'focus-ring': 'focus',
  'focus-ring-inverse': 'focus-inverse',
};

/** Every colour token that the palette defines, by its name in tokens.css. */
function expectedTokens(): Map<string, PaletteToken> {
  const expected = new Map<string, PaletteToken>();
  const add = (name: string, value: PaletteToken): void => {
    if (expected.has(name)) throw new Error(`${name} is defined twice`);
    expected.set(name, value);
  };
  for (const [role, value] of Object.entries(palette.groups.ui.tokens)) {
    add(`--color-${UI_RENAMES[role] ?? role}`, value);
  }
  for (const [part, value] of Object.entries(palette.groups.logo.tokens)) {
    add(`--color-logo-${part}`, value);
  }
  return expected;
}

describe('tokens.css against design/mascot/palettes/dune.json', () => {
  const expected = expectedTokens();
  const cases = [...expected].flatMap(([name, value]) =>
    (['light', 'dark'] as const).map(
      (mode) => [name, mode, value[mode]] as const,
    ),
  );

  it.each(cases)('%s in %s mode is %s', (name, mode: ColorMode, hex) => {
    expect(tokenHex(tokens, name, mode)).toBe(hex);
  });

  it('declares no colour token that the palette does not define', () => {
    expect([...tokens.keys()].sort()).toEqual([...expected.keys()].sort());
  });
});
