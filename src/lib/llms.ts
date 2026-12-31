import { DEFAULT_LOCALE, LOCALES, type Locale } from '../../config/site.ts';
import { getDictionary } from '../i18n/index.ts';
import type { SiteContent } from './content.ts';
import { PAGES } from './pages.ts';
import { pageUrl } from './routes.ts';

/** Header shared by both files: H1 and the blockquote summary (default locale first). */
function header(): string[] {
  const dictionary = getDictionary(DEFAULT_LOCALE);
  return [
    `# ${dictionary.site.name}`,
    '',
    `> ${dictionary.site.description}`,
    '',
  ];
}

function sectionTitle(locale: Locale): string {
  return getDictionary(locale).language[locale];
}

/** llms.txt following llmstxt.org: H1, summary, one H2 link list per language. */
export function buildLlmsTxt(): string {
  const lines = header();
  for (const locale of LOCALES) {
    const dictionary = getDictionary(locale);
    lines.push(`## ${sectionTitle(locale)}`, '');
    for (const page of PAGES) {
      lines.push(
        `- [${page.title(dictionary)}](${pageUrl(page.id, locale)}): ${page.description(dictionary)}`,
      );
    }
    lines.push('');
  }
  return lines.join('\n');
}

/** llms-full.txt: the same structure with the text of every page inline. */
export function buildLlmsFullTxt(content: SiteContent): string {
  const lines = header();
  for (const locale of LOCALES) {
    const dictionary = getDictionary(locale);
    lines.push(`## ${sectionTitle(locale)}`, '');
    for (const page of PAGES) {
      lines.push(
        `### ${page.title(dictionary)}`,
        '',
        pageUrl(page.id, locale),
        '',
        page.description(dictionary),
        '',
        page.body({ locale, dictionary, content }),
        '',
      );
    }
  }
  return lines.join('\n');
}
