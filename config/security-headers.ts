/**
 * Single source of the HTTP security headers of the site.
 *
 * - `src/lib/headers.ts` renders these rules to dist/_headers (Cloudflare
 *   Workers Static Assets) and, later, to nginx snippets for the local preview.
 * - The site emits no inline script or style (see decision D4), so the CSP
 *   needs neither 'unsafe-inline' nor nonces. JSON-LD blocks are data.
 *
 * Cloudflare joins the values of one header set by several matching rules
 * with a comma. Never set the same header (Cache-Control, CSP...) in two rules
 * that can match the same URL. X-Robots-Tag is the only exception, and only
 * the host-scoped rules set it.
 */
export interface HeaderRule {
  /** `_headers` pattern: a path (`/*`) or an absolute URL with `:placeholders`. */
  pattern: string;
  headers: Readonly<Record<string, string>>;
}

export type CspDirectives = Readonly<Record<string, readonly string[]>>;

/** `name value value; name value` */
export function buildCsp(directives: CspDirectives): string {
  return Object.entries(directives)
    .map(([name, values]) => [name, ...values].join(' '))
    .join('; ');
}

export const CSP_DIRECTIVES: CspDirectives = {
  'default-src': ["'none'"],
  'script-src': ["'self'"],
  'style-src': ["'self'"],
  'img-src': ["'self'", 'data:'],
  'font-src': ["'self'"],
  'connect-src': ["'self'"],
  'manifest-src': ["'self'"],
  'base-uri': ["'none'"],
  'form-action': ["'self'"],
  'frame-ancestors': ["'none'"],
  'object-src': ["'none'"],
};

const DENIED_FEATURES = [
  'accelerometer',
  'autoplay',
  'camera',
  'display-capture',
  'encrypted-media',
  'fullscreen',
  'geolocation',
  'gyroscope',
  'magnetometer',
  'microphone',
  'midi',
  'payment',
  'picture-in-picture',
  'publickey-credentials-get',
  'screen-wake-lock',
  'usb',
  'xr-spatial-tracking',
];

/**
 * HSTS ramp-up: one day, no includeSubDomains, no preload. Raise max-age
 * step by step once the site has been stable over HTTPS (see the runbook).
 */
const HSTS = 'max-age=86400';

export const HEADER_RULES: readonly HeaderRule[] = [
  {
    pattern: '/*',
    headers: {
      'Content-Security-Policy': buildCsp(CSP_DIRECTIVES),
      'Strict-Transport-Security': HSTS,
      'X-Content-Type-Options': 'nosniff',
      'Referrer-Policy': 'strict-origin-when-cross-origin',
      'Permissions-Policy': DENIED_FEATURES.map((name) => `${name}=()`).join(
        ', ',
      ),
      'Cross-Origin-Opener-Policy': 'same-origin',
      'Cross-Origin-Resource-Policy': 'same-origin',
      'X-Frame-Options': 'DENY',
    },
  },
  {
    // Astro fingerprints everything under /_astro/, so it can be cached for good.
    pattern: '/_astro/*',
    headers: { 'Cache-Control': 'public, max-age=31536000, immutable' },
  },
  {
    // workers.dev previews and staging serve the same build as production
    // and must stay out of search indexes (Cloudflare _headers host rules).
    pattern: 'https://:version.:subdomain.workers.dev/*',
    headers: { 'X-Robots-Tag': 'noindex' },
  },
  {
    pattern: 'https://staging.team-df.org/*',
    headers: { 'X-Robots-Tag': 'noindex' },
  },
];
