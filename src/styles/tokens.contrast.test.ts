import { readFileSync } from 'node:fs';
import { describe, expect, it } from 'vitest';
import {
  checkContrast,
  contrastRatio,
  parseTokens,
  resolveColor,
  tokenHex,
  type ColorMode,
  type ContrastPair,
} from '../lib/contrast.ts';

const tokensCss = readFileSync(
  new URL('./tokens.css', import.meta.url),
  'utf8',
);

const TEXT = 4.5;
const NON_TEXT = 3;
/** Page, alternate band, cards and popovers (dune ui.bg, bg-alt, surface, surface-raised). */
const SURFACES = [
  '--color-surface',
  '--color-surface-alt',
  '--color-surface-raised',
  '--color-surface-overlay',
] as const;
/** Surfaces that carry statistics and decorations (dune: bg, bg-alt, surface). */
const WIDE_SURFACES = SURFACES.slice(0, 3);
/** One foreground on several backgrounds, optionally for one mode only. */
function on(
  fg: string,
  bgs: readonly string[],
  min: number,
  modes?: readonly ColorMode[],
): ContrastPair[] {
  return bgs.map((bg) => ({ fg, bg, min, ...(modes ? { modes } : {}) }));
}
/**
 * Required pairs of palette dune (from the contrast report of the design
 * previews, which is not vendored: see design/mascot/README.md).
 * Both modes unless the pair names one: some borders and fills only matter
 * where the other mode has a different surface.
 */
const PAIRS: readonly ContrastPair[] = [
  ...on('--color-fg', SURFACES, TEXT),
  ...on('--color-fg', ['--color-accent-soft'], TEXT),
  ...on('--color-fg-muted', [...SURFACES, '--color-accent-soft'], TEXT),
  ...on('--color-link', [...SURFACES, '--color-accent-soft'], TEXT),
  ...on('--color-link-hover', SURFACES, TEXT),
  ...on('--color-accent-ink', [...SURFACES, '--color-accent-soft'], TEXT),
  ...on('--color-accent-fg', ['--color-accent', '--color-accent-hover'], TEXT),
  ...on('--color-control-border', SURFACES, NON_TEXT),
  ...on('--color-focus', SURFACES, NON_TEXT),
  ...on('--color-focus-inverse', ['--color-inverse-bg'], NON_TEXT),
  ...on('--color-win', WIDE_SURFACES, NON_TEXT),
  ...on('--color-loss', WIDE_SURFACES, NON_TEXT),
  ...on('--color-draw', WIDE_SURFACES, NON_TEXT),
  ...on('--color-timeline-line', SURFACES.slice(0, 2), NON_TEXT),
  ...on('--color-crosshair', WIDE_SURFACES, NON_TEXT),
  ...on('--color-inverse-text', ['--color-inverse-bg'], TEXT),
  ...on('--color-inverse-muted', ['--color-inverse-bg'], TEXT),
  ...on('--color-inverse-accent', ['--color-inverse-bg'], TEXT),
  ...on('--color-logo-ink', ['--color-logo-badge'], NON_TEXT),
  ...on('--color-logo-mono', ['--color-surface', '--color-surface-raised'], 3),
  // Light only: the yellow fill is pale on sand, the dark outline gives it shape.
  ...on(
    '--color-btn-border',
    ['--color-surface', '--color-surface-raised', '--color-accent'],
    NON_TEXT,
    ['light'],
  ),
  // Light only: the selected dot or toggle has a 2px dark edge (border and inset
  // ring of --color-btn-border) that sets it apart from the thin edge of the others
  // (WCAG 1.4.11: the state must not rest on the yellow fill alone).
  ...on('--color-btn-border', ['--color-control-border'], NON_TEXT, ['light']),
  // Dark only: the yellow fill itself stands out on the dark surfaces.
  ...on(
    '--color-accent',
    ['--color-surface', '--color-surface-raised'],
    NON_TEXT,
    ['dark'],
  ),
  // The duck illustrations (palette groups mascot): features inside the duck.
  ...on('--color-mascot-pupil', ['--color-mascot-eye'], NON_TEXT),
  ...on('--color-mascot-eye', ['--color-mascot-mouth'], NON_TEXT),
  ...on(
    '--color-mascot-outline',
    [
      '--color-mascot-body',
      '--color-mascot-belly',
      '--color-mascot-beak',
      '--color-mascot-eye',
    ],
    NON_TEXT,
  ),
  // Light only: the dark outline gives the yellow duck its shape on sand.
  ...on(
    '--color-mascot-outline',
    ['--color-surface', '--color-surface-raised', '--color-surface-overlay'],
    NON_TEXT,
    ['light'],
  ),
  // Dark only: the yellow body itself stands out on the dark surfaces.
  ...on(
    '--color-mascot-body',
    ['--color-surface', '--color-surface-raised', '--color-surface-overlay'],
    NON_TEXT,
    ['dark'],
  ),
];
describe('design tokens contrast (WCAG 2.2 AA)', () => {
  const tokens = parseTokens(tokensCss);
  it('declares every token used by the pairs', () => {
    for (const { fg, bg } of PAIRS) {
      expect(tokens.has(fg)).toBe(true);
      expect(tokens.has(bg)).toBe(true);
    }
  });
  it.each(checkContrast(tokens, PAIRS))(
    '$mode: $fg on $bg is at least $min',
    (result) => {
      expect(result.ratio).toBeGreaterThanOrEqual(result.min);
    },
  );
  it('resolves light and dark to different colours', () => {
    expect(
      contrastRatio(tokens, '--color-fg', '--color-surface', 'light'),
    ).toBeGreaterThan(TEXT);
    expect(resolveColor('var(--color-surface)', 'light', tokens)).not.toEqual(
      resolveColor('var(--color-surface)', 'dark', tokens),
    );
  });
  it('yellow is never text on a light surface', () => {
    for (const surface of SURFACES) {
      expect(
        contrastRatio(tokens, '--color-accent', surface, 'light'),
      ).toBeLessThan(TEXT);
    }
    // The text tokens of the accent family are not the yellow fill in light mode.
    for (const name of ['--color-link', '--color-accent-ink']) {
      expect(tokenHex(tokens, name, 'light')).not.toBe(
        tokenHex(tokens, '--color-accent', 'light'),
      );
    }
  });
  it('links use the rust brown in light mode and the pale yellow in dark mode', () => {
    expect(tokenHex(tokens, '--color-link', 'light')).toBe('#8a3b00');
    expect(tokenHex(tokens, '--color-link', 'dark')).toBe('#f5c04a');
  });
});
describe('contrast helper', () => {
  const sample = parseTokens(`
    @theme {
      --color-a: #000000;
      --color-b: #ffffff;
      --color-near-b: #fefefe;
      --color-pick: light-dark(var(--color-a), var(--color-b));
      --color-nested: light-dark(light-dark(#111111, #222222), #333333);
      --color-oklch: oklch(0.5 0.1 90);
    }
    :root { --color-root: #123456; }
  `);

  it('negative control: reports a failing pair', () => {
    const results = checkContrast(sample, [
      { fg: '--color-near-b', bg: '--color-b', min: 4.5 },
    ]);
    expect(results).toHaveLength(2);
    expect(results.every((result) => !result.pass)).toBe(true);
    expect(results[0]?.ratio).toBeLessThan(1.1);
  });

  it('reports a passing pair and both modes', () => {
    const results = checkContrast(sample, [
      { fg: '--color-a', bg: '--color-b', min: 4.5 },
    ]);
    expect(results.map((result) => result.mode)).toEqual(['light', 'dark']);
    expect(results.every((result) => result.pass)).toBe(true);
    expect(results[0]?.ratio).toBeCloseTo(21, 5);
  });

  it('checks a pair in the listed modes only', () => {
    const light = checkContrast(sample, [
      { fg: '--color-a', bg: '--color-b', min: 4.5, modes: ['light'] },
    ]);
    expect(light.map((result) => result.mode)).toEqual(['light']);
    const mixed = checkContrast(sample, [
      { fg: '--color-a', bg: '--color-b', min: 4.5, modes: ['dark'] },
      { fg: '--color-a', bg: '--color-b', min: 4.5 },
    ]);
    expect(mixed.map((result) => result.mode)).toEqual([
      'light',
      'dark',
      'dark',
    ]);
  });
  it('throws on a pair that lists no mode', () => {
    expect(() =>
      checkContrast(sample, [
        { fg: '--color-a', bg: '--color-b', min: 4.5, modes: [] },
      ]),
    ).toThrow(/no mode/);
  });
  it('computes 21:1 for black on white and swaps with light-dark()', () => {
    expect(
      contrastRatio(sample, '--color-a', '--color-b', 'light'),
    ).toBeCloseTo(21, 5);
    expect(
      contrastRatio(sample, '--color-pick', '--color-b', 'light'),
    ).toBeCloseTo(21, 5);
    expect(
      contrastRatio(sample, '--color-pick', '--color-b', 'dark'),
    ).toBeCloseTo(1, 5);
  });

  it('resolves nested light-dark(), oklch() and :root declarations', () => {
    expect(resolveColor('var(--color-nested)', 'dark', sample)).toMatchObject({
      mode: 'rgb',
    });
    expect(resolveColor('var(--color-oklch)', 'light', sample)).toBeDefined();
    expect(resolveColor('var(--color-root)', 'light', sample)).toBeDefined();
  });

  it.each([
    ['an unknown colour', 'notacolor'],
    ['an unknown token', 'var(--color-missing)'],
    ['a var() with a fallback', 'var(--color-a, red)'],
    ['light-dark() with one argument', 'light-dark(#000000)'],
    ['light-dark() with three arguments', 'light-dark(#000, #111, #222)'],
    ['light-dark() with an empty argument', 'light-dark(#000000,)'],
    ['a translucent colour', 'rgb(0 0 0 / 50%)'],
    ['a calc() expression', 'calc(1 + 1)'],
  ])('throws on %s', (_label, value) => {
    expect(() => resolveColor(value, 'light', sample)).toThrow();
  });

  it('formats a token as hex for one mode', () => {
    expect(tokenHex(sample, '--color-pick', 'light')).toBe('#000000');
    expect(tokenHex(sample, '--color-pick', 'dark')).toBe('#ffffff');
    expect(() => tokenHex(sample, '--color-nope', 'dark')).toThrow(
      /Unknown token/,
    );
  });

  it('throws on a circular reference', () => {
    const loop = parseTokens(`
      @theme { --color-x: var(--color-y); --color-y: var(--color-x); }
    `);
    expect(() => resolveColor('var(--color-x)', 'light', loop)).toThrow(
      /Circular/,
    );
  });

  it('throws on a pair that names an unknown token', () => {
    expect(() =>
      contrastRatio(sample, '--color-nope', '--color-a', 'light'),
    ).toThrow(/Unknown token/);
  });

  it('throws on a token declared outside :root and @theme', () => {
    expect(() => parseTokens('.card { --color-x: #fff; }')).toThrow(/outside/);
    expect(() =>
      parseTokens('@media print { :root { --color-x: #fff; } }'),
    ).not.toThrow();
  });

  it('throws on a token declared twice', () => {
    expect(() =>
      parseTokens(':root { --color-x: #fff; } @theme { --color-x: #000; }'),
    ).toThrow(/twice/);
  });

  it('ignores declarations that are not colour tokens', () => {
    const tokens = parseTokens(
      '.card { --spacing-x: 1px; } :root { --font-x: serif; }',
    );
    expect(tokens.size).toBe(0);
  });
});
