import type { Locale } from '../../config/site.ts';
import { en } from './en.ts';
import { fr, type Dictionary } from './fr.ts';

export type { Dictionary } from './fr.ts';

const dictionaries: Record<Locale, Dictionary> = { fr, en };

export function getDictionary(locale: Locale): Dictionary {
  return dictionaries[locale];
}

/** Replaces `{name}` placeholders. A placeholder without a value is kept as is. */
export function interpolate(
  template: string,
  vars: Readonly<Record<string, string | number>>,
): string {
  return template.replace(/\{(\w+)\}/g, (match, key: string) => {
    const value = vars[key];
    return value === undefined ? match : String(value);
  });
}
