import { describe, expect, it } from 'vitest';
import { LOCALES, SITE_URL } from '../../config/site.ts';
import { getDictionary } from '../i18n/index.ts';
import { sampleContent } from './content.sample.ts';
import { buildLlmsFullTxt, buildLlmsTxt } from './llms.ts';
import { PAGES } from './pages.ts';

describe('buildLlmsTxt', () => {
  const txt = buildLlmsTxt();

  it('starts with the H1 and a blockquote summary', () => {
    const [h1, blank, summary] = txt.split('\n');
    expect(h1).toBe('# Team [*DF*]');
    expect(blank).toBe('');
    expect(summary).toMatch(/^> .+/);
  });

  it('has one H2 per language, each named in its own language', () => {
    expect(txt).toContain('\n## Français\n');
    expect(txt).toContain('\n## English\n');
  });

  it('links to the absolute URL of each page in each language', () => {
    expect(txt).toContain(`](${SITE_URL}/): `);
    expect(txt).toContain(`](${SITE_URL}/en/): `);
  });

  it('only uses absolute https links in list items', () => {
    const links = [...txt.matchAll(/^- \[[^\]]+\]\(([^)]+)\)/gm)].map(
      (match) => match[1],
    );
    expect(links).toHaveLength(8);
    expect(links).toHaveLength(PAGES.length * LOCALES.length);
    for (const link of links) expect(link).toMatch(/^https:\/\//);
  });
});

describe('buildLlmsFullTxt', () => {
  const txt = buildLlmsFullTxt(sampleContent);

  it('keeps the llms.txt header and language sections', () => {
    expect(txt.startsWith('# Team [*DF*]\n\n> ')).toBe(true);
    expect(txt).toContain('\n## Français\n');
    expect(txt).toContain('\n## English\n');
  });

  it('inlines the text of each page with its URL', () => {
    expect(txt).toContain('### Accueil');
    expect(txt).toContain(getDictionary('fr').home.about[0]);
    expect(txt).toContain('### Home');
    expect(txt).toContain(getDictionary('en').home.about[0]);
    expect(txt).toContain(`${SITE_URL}/en/`);
  });

  it('links each page at its own address, with its slug in each language', () => {
    expect(txt).toContain(`${SITE_URL}/histoire/`);
    expect(txt).toContain(`${SITE_URL}/en/history/`);
    expect(txt).toContain(`${SITE_URL}/mentions-legales/`);
    expect(txt).toContain(`${SITE_URL}/en/legal-notice/`);
  });

  it('inlines the content of the site', () => {
    expect(txt).toContain('Sample_A: Rang sample-a');
    expect(txt).toContain('"première phrase", Sample_A');
    expect(txt).toContain('early event');
  });

  it('never contains the contact address, joined or with an at sign', () => {
    expect(txt).not.toMatch(/\S@\S/u);
  });
});
