# ADR 0009: Security headers and CSP

- Status: Accepted
- Date: 2026-12-29

## Context

Production headers come from Cloudflare (`dist/_headers`), the preview from nginx. Two copies would drift. Astro 7 can emit a CSP `<meta>` tag, but a meta tag cannot carry `frame-ancestors`, and hashes would change on every build.

## Decision

- **One source**: `config/security-headers.ts` (typed rules). `src/lib/headers.ts` renders it to `dist/_headers` and to `.generated/nginx/*.conf`; `scripts/postbuild.ts` writes both after `astro build`. Playwright compares the live headers with the source.
- **Zero-inline strategy instead of a meta CSP**: the build emits no inline script or style (`inlineStylesheets: 'never'`, `assetsInlineLimit: 0`, no `style=`, no `on*=`; JSON-LD is data). `yarn test:dist` enforces it. The CSP is then strict and static: `default-src 'none'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'; manifest-src 'self'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'; object-src 'none'`. No `'unsafe-inline'`, no nonce.
- `upgrade-insecure-requests` is omitted: the site is HTTPS-only, every URL is relative, and the test container reaches the preview over plain `http`.
- **HSTS** is `max-age=86400`, without `includeSubDomains` and without `preload`. `includeSubDomains` would reach hosts such as `mail`, `imp` or `squirrel` that belong to the OVH mail service, and `preload` is hard to undo. Raise `max-age` in steps (1 day, 1 week, 1 month, 6 months) after the cutover, see the [DNS runbook](../runbooks/dns-cutover.md). Cloudflare's own HSTS setting stays off so the header has one origin.
- `Cross-Origin-Opener-Policy: same-origin` and `Cross-Origin-Resource-Policy: same-origin` (the site embeds and shares nothing cross-origin), `X-Frame-Options: DENY` (old browsers, same effect as `frame-ancestors 'none'`), `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin` and a `Permissions-Policy` that denies 17 features.
- `/_astro/*` gets `Cache-Control: public, max-age=31536000, immutable`. Cloudflare joins the values of one header set by several matching rules with a comma, so no header is set in two overlapping rules.

## Consequences

- A new feature that needs inline code, a remote font or an embed must change the source and its tests first.
- On Cloudflare, path rules also apply to 404 responses: a missing `/_astro/x.css` answers 404 with the immutable cache header (observed with `wrangler dev`). File names are hashed, so the risk is low. nginx does not do this.
- The CSP cannot be tested for `frame-ancestors` through a meta tag, which is the reason it is a header.

## Alternatives considered

- Astro's meta-tag CSP: no `frame-ancestors`, hash churn.
- Nonces: need a server per request, impossible on static files.
- HSTS preload now: irreversible for a long time before the cutover has proved stable.
