import { readFileSync } from 'node:fs';
import { Resvg } from '@resvg/resvg-js';
import { describe, expect, it } from 'vitest';
import { LOCALES, TEAM_NAME } from '../../config/site.ts';
import { getDictionary } from '../i18n/index.ts';
import { tokenHex, parseTokens } from './contrast.ts';
import {
  OG_COLORS,
  OG_FONT_FAMILY,
  OG_HEIGHT,
  OG_SLOGAN_LINES,
  OG_WIDTH,
  buildOgSvg,
  drawOrder,
  ogImagePath,
} from './ogImage.ts';

const read = (path: string): string =>
  readFileSync(new URL(path, import.meta.url), 'utf8');
const logo = read('../assets/brand/logo-color.svg');
const ducks = ['donald-duck', 'gontran-bonheur', 'flagada-jones'].map((id) =>
  read(`../assets/mascot/members/${id}.svg`),
);

describe('ogImagePath', () => {
  it('has one image per language under /og/', () => {
    expect(LOCALES.map(ogImagePath)).toEqual([
      '/og/default-fr.png',
      '/og/default-en.png',
    ]);
  });
});

describe('OG_SLOGAN_LINES', () => {
  it.each(LOCALES)('give the slogan back, word for word (%s)', (locale) => {
    expect(OG_SLOGAN_LINES[locale].join(' ')).toBe(
      getDictionary(locale).site.slogan,
    );
  });

  it('keep every line short enough for the text column', () => {
    for (const locale of LOCALES) {
      for (const line of OG_SLOGAN_LINES[locale]) {
        expect(line.length, line).toBeLessThanOrEqual(30);
      }
    }
  });
});

describe('OG_COLORS', () => {
  const tokens = parseTokens(read('../styles/tokens.css'));

  it('are the light values of the dune tokens', () => {
    expect(OG_COLORS).toEqual({
      background: tokenHex(tokens, '--color-surface', 'light'),
      band: tokenHex(tokens, '--color-surface-alt', 'light'),
      text: tokenHex(tokens, '--color-fg', 'light'),
      accent: tokenHex(tokens, '--color-accent', 'light'),
    });
  });
});

describe('drawOrder', () => {
  it('draws the middle one last', () => {
    expect(drawOrder(3)).toEqual([0, 2, 1]);
    expect(drawOrder(5)).toEqual([0, 4, 1, 3, 2]);
    expect(drawOrder(1)).toEqual([0]);
    expect(drawOrder(0)).toEqual([]);
  });
});

describe('buildOgSvg', () => {
  it.each(LOCALES)(
    'is well-formed XML of the size of the card (%s)',
    (locale) => {
      const svg = buildOgSvg(locale, { logo, ducks });
      // The renderer throws on malformed XML.
      const card = new Resvg(svg);
      expect([card.width, card.height]).toEqual([OG_WIDTH, OG_HEIGHT]);
      expect(svg).toContain(
        `width="${String(OG_WIDTH)}" height="${String(OG_HEIGHT)}"`,
      );
      expect(svg).toContain(
        `viewBox="0 0 ${String(OG_WIDTH)} ${String(OG_HEIGHT)}"`,
      );
    },
  );

  it.each(LOCALES)('writes the slogan lines of the language (%s)', (locale) => {
    const svg = buildOgSvg(locale, { logo, ducks });
    const lines = [...svg.matchAll(/<text [^>]*>([^<]*)<\/text>/g)].map(
      (match) => match[1],
    );
    expect(lines).toEqual([TEAM_NAME, ...OG_SLOGAN_LINES[locale]]);
    expect(svg).toContain(`font-family="${OG_FONT_FAMILY}"`);
  });

  it('nests the logo and the three ducks, in front-to-back order', () => {
    const svg = buildOgSvg('fr', { logo, ducks });
    expect(svg.match(/<svg /g)).toHaveLength(1 + 1 + 3);
    const members = [
      ...svg.matchAll(/class="df-duck [^"]*df-member-([a-z-]+)"/g),
    ].map((match) => match[1]);
    expect(members).toEqual([
      'donald-duck',
      'flagada-jones',
      'gontran-bonheur',
    ]);
  });

  it('keeps the style rules that the renderer needs, and no duplicate id', () => {
    const svg = buildOgSvg('en', { logo, ducks });
    expect(svg.match(/<style>/g)?.length).toBeGreaterThanOrEqual(3);
    const ids = [...svg.matchAll(/\sid="([^"]*)"/g)].map((match) => match[1]);
    expect(new Set(ids).size).toBe(ids.length);
  });

  it('has no external reference and no script', () => {
    for (const locale of LOCALES) {
      const svg = buildOgSvg(locale, { logo, ducks });
      expect(svg).not.toMatch(/href=|url\(|<script|<image|data:/);
    }
  });
});
