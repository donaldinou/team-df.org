import { CONTACT_PARTS, type Locale } from '../../config/site.ts';
import { getDictionary } from '../i18n/index.ts';

export interface ContactParts {
  local: string;
  domain: string;
}

/**
 * The contact address. It is joined here for the tests and for the build
 * check only: no page, data file or script of the site may contain it. The
 * copy button joins `data-local` and `data-domain` in the browser.
 */
export function joinAddress(parts: ContactParts = CONTACT_PARTS): string {
  return `${parts.local}@${parts.domain}`;
}

/**
 * The address written so that a harvester does not read it but a person does:
 * `name [at] example [dot] org`, with the words of the language. This is the
 * fallback of visitors without JavaScript.
 */
export function obfuscateAddress(
  locale: Locale,
  parts: ContactParts = CONTACT_PARTS,
): string {
  const { at, dot } = getDictionary(locale).legal;
  return `${parts.local} [${at}] ${parts.domain.split('.').join(` [${dot}] `)}`;
}
