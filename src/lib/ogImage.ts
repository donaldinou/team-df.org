import { TEAM_NAME, type Locale } from '../../config/site.ts';
import { prepareMascotSvg } from './mascot.ts';

export const OG_WIDTH = 1200;
export const OG_HEIGHT = 630;
/** Family name inside design/brand/fonts/LilitaOne-Regular.ttf. */
export const OG_FONT_FAMILY = 'Lilita One';

/**
 * Colours of the card: the light values of the dune palette (--color-surface,
 * --color-surface-alt, --color-fg, --color-accent in tokens.css). The image is
 * shared as is on pages whose theme is not ours, so it has its own fixed look.
 * ogImage.test.ts compares them with tokens.css.
 */
export const OG_COLORS = {
  background: '#f4ead2',
  band: '#ebdcb8',
  text: '#2a2014',
  accent: '#f7c51e',
} as const;

/**
 * DRAFT(C-05): the slogan cut into lines for the card (the owner's text, see
 * `site.slogan` in the dictionaries; ogImage.test.ts checks that the lines
 * give the slogan back).
 */
export const OG_SLOGAN_LINES: Readonly<Record<Locale, readonly string[]>> = {
  fr: [
    'Les [*DF*] mettent les pieds',
    "où ils veulent... Et c'est",
    'souvent dans la gueule!',
    '(Tin din din !!!)',
  ],
  en: [
    "The [*DF*] don't step on toes,",
    'they step on necks.',
    '(Tin din din !!!)',
  ],
};

/** Path of the Open Graph image of a language, below the site root. */
export function ogImagePath(locale: Locale): string {
  return `/og/default-${locale}.png`;
}

/** Layout, in pixels of the 1200 by 630 card. */
const LOGO = { x: 64, y: 56, size: 96 };
const TEXT_X = 64;
const WORDMARK = { x: 176, y: 130, size: 62 };
const SLOGAN = { y: 258, size: 46, lineHeight: 62 };
const BAND_Y = 556;
const DUCK = { width: 250, height: 312, y: 268, firstX: 624, step: 150 };

function escapeText(text: string): string {
  return text
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;');
}

/** Gives a nested <svg> its position and size on the card. */
function place(
  svg: string,
  x: number,
  y: number,
  width: number,
  height = width,
) {
  return svg.replace(
    /^<svg\b/,
    `<svg x="${String(x)}" y="${String(y)}" width="${String(width)}" height="${String(height)}"`,
  );
}

/** Indexes from the outside in, so the middle duck is drawn last (in front). */
export function drawOrder(count: number): number[] {
  const middle = (count - 1) / 2;
  return Array.from({ length: count }, (_, index) => index).sort(
    (a, b) => Math.abs(b - middle) - Math.abs(a - middle) || a - b,
  );
}

function textLine(x: number, y: number, size: number, text: string): string {
  return (
    `<text x="${String(x)}" y="${String(y)}" font-family="${OG_FONT_FAMILY}" ` +
    `font-size="${String(size)}" fill="${OG_COLORS.text}">${escapeText(text)}</text>`
  );
}

export interface OgSources {
  /** Source of src/assets/brand/logo-color.svg. */
  logo: string;
  /** Sources of the member illustrations, from left to right. */
  ducks: readonly string[];
}

/**
 * The Open Graph card of one language as an SVG document: logo and name on
 * top, the slogan under them, the ducks standing on a sand band on the right.
 * The text is not converted to paths: the renderer needs the font file (see
 * design/brand/fonts).
 */
export function buildOgSvg(locale: Locale, sources: OgSources): string {
  const slogan = OG_SLOGAN_LINES[locale].map((line, index) =>
    textLine(TEXT_X, SLOGAN.y + index * SLOGAN.lineHeight, SLOGAN.size, line),
  );
  const ducks = drawOrder(sources.ducks.length).map((index) => {
    const source = sources.ducks[index] ?? '';
    const x = DUCK.firstX + index * DUCK.step;
    // resvg has no page stylesheet: it reads the rules of the <style> element.
    const duck = prepareMascotSvg(source, { keepStyle: true });
    return place(duck, x, DUCK.y, DUCK.width, DUCK.height);
  });
  return [
    `<svg xmlns="http://www.w3.org/2000/svg" width="${String(OG_WIDTH)}" height="${String(OG_HEIGHT)}" viewBox="0 0 ${String(OG_WIDTH)} ${String(OG_HEIGHT)}">`,
    `<rect width="${String(OG_WIDTH)}" height="${String(OG_HEIGHT)}" fill="${OG_COLORS.background}"/>`,
    `<rect y="${String(BAND_Y)}" width="${String(OG_WIDTH)}" height="${String(OG_HEIGHT - BAND_Y)}" fill="${OG_COLORS.band}"/>`,
    place(sources.logo, LOGO.x, LOGO.y, LOGO.size),
    textLine(WORDMARK.x, WORDMARK.y, WORDMARK.size, TEAM_NAME),
    `<rect x="${String(TEXT_X)}" y="178" width="120" height="10" rx="5" fill="${OG_COLORS.accent}"/>`,
    ...slogan,
    ...ducks,
    '</svg>',
  ].join('');
}
