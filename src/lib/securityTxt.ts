import {
  SECURITY_CONTACT_URL,
  SECURITY_POLICY_URL,
  SITE_URL,
} from '../../config/site.ts';

const DAY_MS = 24 * 60 * 60 * 1000;

/** RFC 9116 requires Expires, and advises less than a year ahead. */
const VALIDITY_DAYS = 364;

/** ISO 8601 UTC without milliseconds, as RFC 9116 examples show. */
function isoUtc(date: Date): string {
  return date.toISOString().replace(/\.\d{3}Z$/, 'Z');
}

/** security.txt (RFC 9116). The contact is a private reporting URL, never an e-mail. */
export function buildSecurityTxt({ now }: { now: Date }): string {
  const expires = new Date(now.getTime() + VALIDITY_DAYS * DAY_MS);
  return [
    `Contact: ${SECURITY_CONTACT_URL}`,
    `Expires: ${isoUtc(expires)}`,
    'Preferred-Languages: fr, en',
    `Canonical: ${SITE_URL}/.well-known/security.txt`,
    `Policy: ${SECURITY_POLICY_URL}`,
    '',
  ].join('\n');
}
