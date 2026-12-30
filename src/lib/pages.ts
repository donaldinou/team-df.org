import type { Dictionary } from '../i18n/index.ts';

export interface PageEntry {
  id: string;
  /** Locale-free path, as accepted by `localizePath`. */
  path: string;
  title: (dictionary: Dictionary) => string;
  description: (dictionary: Dictionary) => string;
  /** Text of the page for llms-full.txt. */
  body: (dictionary: Dictionary) => string;
}

/** Minimal page registry. Pages are added here as they are built. */
export const PAGES: readonly PageEntry[] = [
  {
    id: 'home',
    path: '/',
    title: (dictionary) => dictionary.home.title,
    description: (dictionary) => dictionary.site.description,
    body: (dictionary) => dictionary.home.underConstruction,
  },
];
