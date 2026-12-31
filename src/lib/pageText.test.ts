import { describe, expect, it } from 'vitest';
import { DISCORD_URL, LOCALES, PAGE_IDS } from '../../config/site.ts';
import { getDictionary } from '../i18n/index.ts';
import { joinAddress, obfuscateAddress } from './contact.ts';
import { sampleContent } from './content.sample.ts';
import { PAGES } from './pages.ts';
import {
  historyText,
  homeText,
  legalText,
  teamText,
  type PageContext,
} from './pageText.ts';
import { pageUrl } from './routes.ts';

const context = (locale: 'fr' | 'en'): PageContext => ({
  locale,
  dictionary: getDictionary(locale),
  content: sampleContent,
});

describe('homeText', () => {
  it('holds the slogan, the presentation, the Discord link, the quotes and the stats', () => {
    const text = homeText(context('fr'));
    const t = getDictionary('fr').home;
    expect(text.startsWith(getDictionary('fr').site.slogan)).toBe(true);
    expect(text).toContain(`#### ${t.aboutTitle}`);
    expect(text).toContain(`${t.discordText} ${DISCORD_URL}`);
    expect(text).toContain(`- ${t.quotes.latest}: "première phrase", Sample_A`);
    expect(text).toContain('- "deuxième phrase", Sample_B');
    expect(text).toContain(
      '10 matches\u00a0: 6 victoires, 3 défaites et 1 nuls',
    );
  });

  it('adds the translation under the original in English', () => {
    expect(homeText(context('en'))).toContain(
      '- Last cult quote: "première phrase" ("first sentence"), Sample_A',
    );
  });
});

describe('teamText', () => {
  it('lists the members by category in the order of the page, with their rank', () => {
    const text = teamText(context('en'));
    const t = getDictionary('en').team;
    const positions = [
      `#### ${t.categories['vieilles-branches']}\n\n- Sample_A: Rang sample-a`,
      `#### ${t.categories.fugitifs}\n\n- Sample_B: Rang sample-b`,
      `#### ${t.categories.fans}\n\n- Sample_C: Rang sample-c`,
    ].map((part) => text.indexOf(part));
    expect(positions.every((position) => position >= 0)).toBe(true);
    expect([...positions].sort((a, b) => a - b)).toEqual(positions);
  });
});

describe('historyText', () => {
  it('lists the events in order with their date, text and participants', () => {
    const text = historyText(context('en'));
    const t = getDictionary('en').history;
    expect(text).toContain(t.origin[0]);
    expect(text).toContain('- 2002: early event');
    expect(text).toContain(
      `- May 6, 2002: late event (${t.participants}: Sample_B, Sample_A)`,
    );
    expect(text.indexOf('early event')).toBeLessThan(
      text.indexOf('late event'),
    );
  });
});

describe('legalText', () => {
  it.each(LOCALES)(
    'gives no contact address, joined or obfuscated, only the legal notice URL (%s)',
    (locale) => {
      const text = legalText(context(locale));
      expect(text).toContain(
        `#### ${getDictionary(locale).legal.contactTitle}`,
      );
      expect(text).toContain(pageUrl('legal', locale));
      expect(text).not.toContain(joinAddress());
      expect(text).not.toContain(obfuscateAddress(locale));
      expect(text).not.toMatch(/\S@\S/u);
      expect(text).not.toMatch(/\[(at|arobase)\]/u);
    },
  );

  it('names the host with its address', () => {
    expect(legalText(context('en'))).toContain('Cloudflare, Inc.');
  });
});

describe('the text of every page', () => {
  it.each(
    PAGE_IDS.flatMap((id) => LOCALES.map((locale) => [id, locale] as const)),
  )('%s in %s is not empty and has no unfilled placeholder', (id, locale) => {
    const page = PAGES.find((entry) => entry.id === id);
    const text = page?.body(context(locale)) ?? '';
    expect(text.length).toBeGreaterThan(40);
    expect(text).not.toMatch(/\{\w+\}/);
  });
});
