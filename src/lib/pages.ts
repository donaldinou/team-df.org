import type { PageId } from '../../config/site.ts';
import type { Dictionary } from '../i18n/index.ts';
import {
  historyText,
  homeText,
  legalText,
  teamText,
  type PageContext,
} from './pageText.ts';

export interface PageEntry {
  id: PageId;
  title: (dictionary: Dictionary) => string;
  description: (dictionary: Dictionary) => string;
  /** Text of the page for llms-full.txt, as Markdown. */
  body: (context: PageContext) => string;
  /** Label in the main navigation; a page without one is not in the navigation. */
  navLabel?: (dictionary: Dictionary) => string;
}

/**
 * The pages of the site, in navigation order. Paths come from `routes.ts`, so
 * a page needs no path here.
 */
export const PAGES: readonly PageEntry[] = [
  {
    id: 'home',
    title: (dictionary) => dictionary.home.title,
    description: (dictionary) => dictionary.site.description,
    body: homeText,
    navLabel: (dictionary) => dictionary.nav.home,
  },
  {
    id: 'team',
    title: (dictionary) => dictionary.team.title,
    description: (dictionary) => dictionary.team.description,
    body: teamText,
    navLabel: (dictionary) => dictionary.nav.team,
  },
  {
    id: 'history',
    title: (dictionary) => dictionary.history.title,
    description: (dictionary) => dictionary.history.description,
    body: historyText,
    navLabel: (dictionary) => dictionary.nav.history,
  },
  {
    // Not in the navigation: the footer links to it.
    id: 'legal',
    title: (dictionary) => dictionary.legal.title,
    description: (dictionary) => dictionary.legal.description,
    body: legalText,
  },
];
