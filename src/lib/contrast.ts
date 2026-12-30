import { formatHex, parse, wcagContrast, type Color } from 'culori';
import postcss from 'postcss';

export type ColorMode = 'light' | 'dark';

/** Raw value of every `--color-*` token, by name. */
export type TokenMap = ReadonlyMap<string, string>;

export interface ContrastPair {
  fg: string;
  bg: string;
  /** Minimum WCAG 2.x contrast ratio. */
  min: number;
  /** Modes the pair applies to; both modes when omitted. */
  modes?: readonly ColorMode[];
}

export interface ContrastResult extends ContrastPair {
  mode: ColorMode;
  ratio: number;
  pass: boolean;
}

const COLOR_PROP = /^--color-/;
const VAR_FUNCTION = /^var\(\s*(--[\w-]+)\s*\)$/;
const LIGHT_DARK = /^light-dark\((.*)\)$/s;

/**
 * Reads every `--color-*` declaration of a stylesheet. Declarations are only
 * accepted in `:root` and `@theme`; anywhere else, or a repeated name, throws so
 * a token can never be skipped silently.
 */
export function parseTokens(css: string): TokenMap {
  const tokens = new Map<string, string>();
  postcss.parse(css).walkDecls(COLOR_PROP, (decl) => {
    const parent = decl.parent;
    const inRoot = parent?.type === 'rule' && parent.selector === ':root';
    const inTheme = parent?.type === 'atrule' && parent.name === 'theme';
    if (!inRoot && !inTheme) {
      throw new Error(`${decl.prop} is declared outside :root and @theme`);
    }
    if (tokens.has(decl.prop)) {
      throw new Error(`${decl.prop} is declared twice`);
    }
    tokens.set(decl.prop, decl.value.trim());
  });
  return tokens;
}

/** Splits `a, b` on top-level commas (not the ones inside parentheses). */
function splitArguments(text: string): string[] {
  const parts: string[] = [];
  let depth = 0;
  let current = '';
  for (const char of text) {
    if (char === '(') depth += 1;
    if (char === ')') depth -= 1;
    if (char === ',' && depth === 0) {
      parts.push(current.trim());
      current = '';
    } else {
      current += char;
    }
  }
  parts.push(current.trim());
  return parts;
}

/**
 * Resolves a token value to a colour for one mode. Supported forms: a colour
 * literal culori understands, `var(--x)` (no fallback) and
 * `light-dark(a, b)` (two arguments, each supported). Anything else throws.
 */
export function resolveColor(
  value: string,
  mode: ColorMode,
  tokens: TokenMap,
  seen: readonly string[] = [],
): Color {
  const text = value.trim();

  const lightDark = LIGHT_DARK.exec(text);
  if (lightDark) {
    const args = splitArguments(lightDark[1] ?? '');
    const [light, dark] = args;
    if (args.length !== 2 || !light || !dark) {
      throw new Error(`light-dark() needs two arguments: ${text}`);
    }
    return resolveColor(mode === 'light' ? light : dark, mode, tokens, seen);
  }

  const reference = VAR_FUNCTION.exec(text);
  if (reference) {
    const name = reference[1] ?? '';
    if (seen.includes(name)) {
      throw new Error(
        `Circular token reference: ${[...seen, name].join(' > ')}`,
      );
    }
    const target = tokens.get(name);
    if (target === undefined) throw new Error(`Unknown token ${name}`);
    return resolveColor(target, mode, tokens, [...seen, name]);
  }

  const color = parse(text);
  if (color === undefined) throw new Error(`Cannot resolve colour "${text}"`);
  if (color.alpha !== undefined && color.alpha < 1) {
    throw new Error(`Translucent colour is not supported: "${text}"`);
  }
  return color;
}

/** WCAG 2.x contrast ratio of two tokens in one mode. */
export function contrastRatio(
  tokens: TokenMap,
  fg: string,
  bg: string,
  mode: ColorMode,
): number {
  const lookup = (name: string): Color => {
    if (!tokens.has(name)) throw new Error(`Unknown token ${name}`);
    return resolveColor(`var(${name})`, mode, tokens);
  };
  return wcagContrast(lookup(fg), lookup(bg));
}

/**
 * Checks every pair and reports each result, passing or not. A pair is checked
 * in both modes unless it lists its own `modes`; an empty list throws, so a
 * pair can never be skipped silently.
 */
export function checkContrast(
  tokens: TokenMap,
  pairs: readonly ContrastPair[],
): ContrastResult[] {
  const modes: readonly ColorMode[] = ['light', 'dark'];
  return modes.flatMap((mode) =>
    pairs
      .filter((pair) => {
        if (pair.modes?.length === 0) {
          throw new Error(`${pair.fg} on ${pair.bg} lists no mode`);
        }
        return pair.modes === undefined || pair.modes.includes(mode);
      })
      .map((pair) => {
        const ratio = contrastRatio(tokens, pair.fg, pair.bg, mode);
        return { ...pair, mode, ratio, pass: ratio >= pair.min };
      }),
  );
}

/** `#rrggbb` of a token in one mode, e.g. for `<meta name="theme-color">`. */
export function tokenHex(
  tokens: TokenMap,
  name: string,
  mode: ColorMode,
): string {
  if (!tokens.has(name)) throw new Error(`Unknown token ${name}`);
  return formatHex(resolveColor(`var(${name})`, mode, tokens));
}
