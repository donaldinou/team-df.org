// The text of each page as Markdown, for llms-full.txt: what a reader finds on
// the page, from the dictionary and the content. The contact address is never
// part of it, joined or obfuscated: a machine reads "[at]" and "[dot]" as easily
// as "@", so the contact section only points to the legal notice.
import { DISCORD_URL, HOSTING, type Locale } from '../../config/site.ts';
import { interpolate, type Dictionary } from '../i18n/index.ts';
import type { SiteContent } from './content.ts';
import { groupMembers } from './members.ts';
import { pageUrl } from './routes.ts';
import { statsSummary } from './stats.ts';
import { timelineLabel } from './timeline.ts';

export interface PageContext {
  locale: Locale;
  dictionary: Dictionary;
  content: SiteContent;
}

/** A Markdown sub-heading and its blocks (paragraphs or lists). */
function section(title: string, ...blocks: (string | readonly string[])[]) {
  return [`#### ${title}`, ...blocks.map(toBlock)].join('\n\n');
}

function toBlock(block: string | readonly string[]): string {
  return typeof block === 'string' ? block : block.join('\n');
}

function list(items: readonly string[]): string {
  return items.map((item) => `- ${item}`).join('\n');
}

export function homeText({ locale, dictionary, content }: PageContext): string {
  const { home, site } = dictionary;
  const quotes = content.quotes.map((quote, index) => {
    const original = `"${quote.text.fr}"`;
    const translation = locale === 'en' ? ` ("${quote.text.en}")` : '';
    const label = index === 0 ? `${home.quotes.latest}: ` : '';
    return `${label}${original}${translation}, ${quote.author}`;
  });
  return [
    site.slogan,
    section(
      home.aboutTitle,
      ...home.about,
      `${home.discordText} ${DISCORD_URL}`,
    ),
    section(home.quotes.title, list(quotes)),
    section(home.stats.title, statsSummary(content.stats, locale)),
  ].join('\n\n');
}

export function teamText({ dictionary, content }: PageContext): string {
  const { team } = dictionary;
  const groups = groupMembers(content.members).map(({ category, members }) =>
    section(
      team.categories[category],
      list(members.map(({ pseudo, rank }) => `${pseudo}: ${rank.fr}`)),
    ),
  );
  return [team.intro, team.rankNote, ...groups].join('\n\n');
}

export function historyText({
  locale,
  dictionary,
  content,
}: PageContext): string {
  const { history } = dictionary;
  const events = content.timeline.map((event) => {
    const people = event.participants.map(({ pseudo }) => pseudo);
    const who =
      people.length > 0
        ? ` (${history.participants}: ${people.join(', ')})`
        : '';
    return `${timelineLabel(event.date, locale)}: ${event.text[locale]}${who}`;
  });
  return [...history.origin, section(history.timelineTitle, list(events))].join(
    '\n\n',
  );
}

export function legalText({ locale, dictionary }: PageContext): string {
  const { legal } = dictionary;
  return [
    section(legal.editorTitle, ...legal.editor),
    section(
      legal.hostTitle,
      interpolate(legal.host, {
        name: HOSTING.name,
        address: HOSTING.address,
      }),
    ),
    section(legal.contactTitle, pageUrl('legal', locale)),
    section(legal.dataTitle, ...legal.data),
    section(legal.trademarksTitle, ...legal.trademarks),
    section(legal.rightsTitle, ...legal.rights),
  ].join('\n\n');
}
