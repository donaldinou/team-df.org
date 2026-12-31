// Renders the committed brand assets: from the logo SVGs of src/assets/brand/,
// public/favicon.svg, public/favicon.ico (16, 32 and 48 px) and
// public/apple-touch-icon.png (180 px); from the logo, the founders'
// illustrations and design/brand/fonts, the Open Graph images
// public/og/default-fr.png and default-en.png (1200 by 630 px). The output is
// deterministic: running the script twice leaves `git status` unchanged.
// Run: yarn assets:build   (node scripts/build-brand-assets.ts)
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { Resvg } from '@resvg/resvg-js';
import { LOCALES } from '../config/site.ts';
import {
  OG_FONT_FAMILY,
  OG_WIDTH,
  buildOgSvg,
  ogImagePath,
} from '../src/lib/ogImage.ts';
import { buildIco } from './ico.ts';

// DRAFT(C-06): no web manifest (the site is not an installable app), a
// full-bleed touch icon (iOS rounds it itself) and an ICO of 16, 32 and 48 px.
/** Edges of the images inside favicon.ico. */
export const ICO_SIZES = [16, 32, 48] as const;
/** Edge of the apple-touch-icon (iOS asks for 180 px). */
export const TOUCH_ICON_SIZE = 180;

/** The three founders of the team, left to right on the Open Graph images. */
export const OG_DUCKS = ['donald-duck', 'gontran-bonheur', 'flagada-jones'];
/** Font of the slogan (the renderer cannot read the woff2 files of the site). */
export const OG_FONT_FILE = 'design/brand/fonts/LilitaOne-Regular.ttf';

/** A file to write, with its path below the project root. */
export interface BrandAsset {
  path: string;
  bytes: Uint8Array;
}

/**
 * Renders an SVG as a PNG whose width is `size` pixels. System fonts are never
 * used, so the output does not depend on the machine; text needs `fontFiles`.
 */
export function renderPng(
  svg: string,
  size: number,
  fontFiles: readonly string[] = [],
): Uint8Array {
  const resvg = new Resvg(svg, {
    fitTo: { mode: 'width', value: size },
    font: {
      loadSystemFonts: false,
      fontFiles: [...fontFiles],
      defaultFontFamily: OG_FONT_FAMILY,
    },
  });
  return resvg.render().asPng();
}

/**
 * iOS rounds the corners of the touch icon itself: a transparent corner would
 * turn black. The badge is drawn as a full-bleed square for that icon.
 */
export function squareBadge(svg: string): string {
  const square = svg.replace(/(<rect\b[^>]*?)\srx="[^"]*"/, '$1 rx="0"');
  if (square === svg)
    throw new Error('The logo has no rounded badge to square');
  return square;
}

/** Every brand file, rendered from the SVG sources below `root`. */
export function buildBrandAssets(root: string): BrandAsset[] {
  const source = (name: string): string =>
    readFileSync(join(root, 'src/assets/brand', name), 'utf8');
  const favicon = source('logo-favicon.svg');
  const ogSources = {
    logo: source('logo-color.svg'),
    ducks: OG_DUCKS.map((id) =>
      readFileSync(
        join(root, 'src/assets/mascot/members', `${id}.svg`),
        'utf8',
      ),
    ),
  };
  const ico = buildIco(
    ICO_SIZES.map((size) => ({ size, png: renderPng(favicon, size) })),
  );
  return [
    { path: 'public/favicon.svg', bytes: Buffer.from(favicon) },
    { path: 'public/favicon.ico', bytes: ico },
    {
      path: 'public/apple-touch-icon.png',
      bytes: renderPng(squareBadge(source('logo-color.svg')), TOUCH_ICON_SIZE),
    },
    ...LOCALES.map((locale) => ({
      path: `public${ogImagePath(locale)}`,
      bytes: renderPng(buildOgSvg(locale, ogSources), OG_WIDTH, [
        join(root, OG_FONT_FILE),
      ]),
    })),
  ];
}

/** CLI body: writes the assets below `root` and returns the exit code. */
export function main(root: string): number {
  for (const { path, bytes } of buildBrandAssets(root)) {
    const target = join(root, path);
    mkdirSync(dirname(target), { recursive: true });
    writeFileSync(target, bytes);
    console.log(`assets:build: wrote ${path} (${String(bytes.length)} bytes)`);
  }
  return 0;
}

if (import.meta.main) process.exitCode = main('.');
