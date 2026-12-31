import { readFileSync } from 'node:fs';
import postcss from 'postcss';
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
  groups: {
    ui: PaletteGroup;
    logo: PaletteGroup;
    mascot: PaletteGroup;
    accessories: PaletteGroup;
  };
  members: Record<string, Record<string, PaletteToken>>;
}
interface MemberSpec {
  members: { id: string; colors?: Record<string, string> }[];
}

const read = (path: string): string =>
  readFileSync(new URL(path, import.meta.url), 'utf8');
const palette = JSON.parse(
  read('../../design/mascot/palettes/dune.json'),
) as Palette;
const memberSpec = JSON.parse(
  read('../../design/mascot/tools/members.json'),
) as MemberSpec;
const tokens = parseTokens(read('./tokens.css'));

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

/**
 * The palette leaves the light value of an override null when the SVG of the
 * member already carries it: members.json (the input of the SVGs) has it.
 */
function lightFallback(member: string, role: string): string {
  const color = memberSpec.members.find(({ id }) => id === member)?.colors?.[
    role
  ];
  if (color === undefined) throw new Error(`No colour ${role} for ${member}`);
  return color;
}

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
  for (const group of [palette.groups.mascot, palette.groups.accessories]) {
    for (const [role, value] of Object.entries(group.tokens)) {
      add(`--color-mascot-${role}`, value);
    }
  }
  for (const [member, roles] of Object.entries(palette.members)) {
    for (const [role, value] of Object.entries(roles)) {
      add(`--color-mascot-${member}-${role}`, {
        light: value.light ?? lightFallback(member, role),
        dark: value.dark,
      });
    }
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

describe('mascot.css against the palette', () => {
  const css = postcss.parse(read('./mascot.css'));
  /** `--df-<role>` to the token it reads, by selector. */
  const mapped = new Map<string, Map<string, string>>();
  css.walkRules((rule) => {
    const roles = new Map<string, string>();
    rule.walkDecls(/^--df-/, ({ prop, value }) => {
      const token = /^var\((--color-mascot-[\w-]+)\)$/.exec(value)?.[1];
      if (token === undefined) throw new Error(`${prop} reads ${value}`);
      roles.set(prop.replace('--df-', ''), token);
    });
    mapped.set(rule.selector, roles);
  });

  it('maps every role of the palette to its token', () => {
    const roles = [palette.groups.mascot, palette.groups.accessories].flatMap(
      (group) => Object.keys(group.tokens),
    );
    expect(Object.fromEntries(mapped.get('.df-duck') ?? [])).toEqual(
      Object.fromEntries(roles.map((role) => [role, `--color-mascot-${role}`])),
    );
  });

  it('sets the roles again for each member with its own colours', () => {
    for (const [member, overrides] of Object.entries(palette.members)) {
      expect(
        Object.fromEntries(mapped.get(`.df-duck.df-member-${member}`) ?? []),
        member,
      ).toEqual(
        Object.fromEntries(
          Object.keys(overrides).map((role) => [
            role,
            `--color-mascot-${member}-${role}`,
          ]),
        ),
      );
    }
    expect([...mapped.keys()]).toHaveLength(
      1 + Object.keys(palette.members).length,
    );
  });

  it('points only at tokens that tokens.css declares', () => {
    for (const roles of mapped.values()) {
      for (const token of roles.values()) expect(tokens.has(token)).toBe(true);
    }
  });
});
