import { cpSync, mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { afterEach, describe, expect, it, vi } from 'vitest';
import { LOCALES } from '../config/site.ts';
import { OG_HEIGHT, OG_WIDTH, ogImagePath } from '../src/lib/ogImage.ts';
import {
  buildBrandAssets,
  ICO_SIZES,
  main,
  renderPng,
  squareBadge,
  TOUCH_ICON_SIZE,
} from './build-brand-assets.ts';
import { parseIco, pngDimensions } from './ico.ts';

const REPO = fileURLToPath(new URL('..', import.meta.url));
const read = (path: string): Buffer => readFileSync(join(REPO, path));
const PNG_SIGNATURE = [0x89, 0x50, 0x4e, 0x47];

const roots: string[] = [];
afterEach(() => {
  for (const root of roots.splice(0)) rmSync(root, { recursive: true });
  vi.restoreAllMocks();
});

describe('committed brand assets', () => {
  it('favicon.svg is the favicon logo', () => {
    expect(
      read('public/favicon.svg').equals(
        read('src/assets/brand/logo-favicon.svg'),
      ),
    ).toBe(true);
  });

  it('favicon.ico holds a 16, 32 and 48 px PNG', () => {
    const images = parseIco(read('public/favicon.ico'));
    expect(images.map(({ size }) => size)).toEqual([...ICO_SIZES]);
    for (const { size, png } of images) {
      expect(Array.from(png.subarray(0, 4))).toEqual(PNG_SIGNATURE);
      expect(pngDimensions(png)).toEqual({ width: size, height: size });
    }
  });

  it('apple-touch-icon.png is a 180 px PNG', () => {
    const png = read('public/apple-touch-icon.png');
    expect(Array.from(png.subarray(0, 4))).toEqual(PNG_SIGNATURE);
    expect(pngDimensions(png)).toEqual({
      width: TOUCH_ICON_SIZE,
      height: TOUCH_ICON_SIZE,
    });
  });

  it.each(LOCALES)(
    'the Open Graph image (%s) is a 1200 by 630 PNG under 250 KB',
    (locale) => {
      const png = read(`public${ogImagePath(locale)}`);
      expect(Array.from(png.subarray(0, 4))).toEqual(PNG_SIGNATURE);
      expect(pngDimensions(png)).toEqual({
        width: OG_WIDTH,
        height: OG_HEIGHT,
      });
      expect(png.length).toBeLessThan(250 * 1024);
    },
  );

  it('are up to date: yarn assets:build changes nothing', () => {
    for (const { path, bytes } of buildBrandAssets(REPO)) {
      expect(Buffer.from(bytes).equals(read(path)), path).toBe(true);
    }
  });
});

describe('squareBadge', () => {
  it('forces the badge corner radius to 0', () => {
    const svg = read('src/assets/brand/logo-color.svg').toString('utf8');
    expect(svg).toContain('rx="26"');
    const square = squareBadge(svg);
    expect(square).toContain('rx="0"');
    expect(square).not.toContain('rx="26"');
  });

  it('throws when there is no rounded badge', () => {
    expect(() =>
      squareBadge('<svg><rect width="1" height="1"/></svg>'),
    ).toThrow('no rounded badge');
  });
});

describe('renderPng', () => {
  it('renders an SVG at the requested width', () => {
    const svg =
      '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 10 5"><rect width="10" height="5" fill="#f00"/></svg>';
    expect(pngDimensions(renderPng(svg, 40))).toEqual({
      width: 40,
      height: 20,
    });
  });
});

describe('main', () => {
  it('writes every asset below the given root', () => {
    const root = mkdtempSync(join(tmpdir(), 'brand-'));
    roots.push(root);
    cpSync(join(REPO, 'src/assets'), join(root, 'src/assets'), {
      recursive: true,
    });
    cpSync(join(REPO, 'design/brand'), join(root, 'design/brand'), {
      recursive: true,
    });
    const log = vi.spyOn(console, 'log').mockImplementation(() => undefined);
    expect(main(root)).toBe(0);
    expect(log).toHaveBeenCalledTimes(5);
    for (const path of [
      'favicon.svg',
      'favicon.ico',
      'apple-touch-icon.png',
      'og/default-fr.png',
      'og/default-en.png',
    ]) {
      expect(
        readFileSync(join(root, 'public', path)).equals(read(`public/${path}`)),
      ).toBe(true);
    }
  });
});
