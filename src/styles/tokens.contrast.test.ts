import { readFileSync } from 'node:fs';
import { describe, expect, it } from 'vitest';
import {
  checkContrast,
  contrastRatio,
  parseTokens,
  resolveColor,
  tokenHex,
  type ContrastPair,
} from '../lib/contrast.ts';

const tokensCss = readFileSync(
  new URL('./tokens.css', import.meta.url),
  'utf8',
);

const TEXT = 4.5;
const NON_TEXT = 3;

/** Pairs that must hold in BOTH light and dark mode (WCAG 2.2 AA). */
const PAIRS: readonly ContrastPair[] = [
  { fg: '--color-fg', bg: '--color-surface', min: TEXT },
  { fg: '--color-fg', bg: '--color-surface-raised', min: TEXT },
  { fg: '--color-fg-muted', bg: '--color-surface', min: TEXT },
  { fg: '--color-fg-muted', bg: '--color-surface-raised', min: TEXT },
  { fg: '--color-link', bg: '--color-surface', min: TEXT },
  { fg: '--color-link', bg: '--color-surface-raised', min: TEXT },
  { fg: '--color-accent-fg', bg: '--color-accent', min: TEXT },
  { fg: '--color-focus', bg: '--color-surface', min: NON_TEXT },
  { fg: '--color-control-border', bg: '--color-surface', min: NON_TEXT },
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
