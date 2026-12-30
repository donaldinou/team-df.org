# ADR 0010: Hosting on Cloudflare Workers Static Assets

- Status: Accepted
- Date: 2026-12-29

## Context

The domain `team-df.org` is at OVH. The owner is open to moving DNS to Cloudflare on the condition that mail keeps working. The site needs HTTPS, custom headers and a staging environment, at no recurring cost.

## Decision

Serve `dist/` with Cloudflare Workers Static Assets (Wrangler 4.177.0), not Cloudflare Pages: one product, configured as code in `wrangler.jsonc`, deployed with `wrangler deploy`.

- `assets.directory: ./dist`, `html_handling: auto-trailing-slash` (matches Astro's directory format and `trailingSlash: 'always'`), `not_found_handling: 404-page`, `compatibility_date: 2026-12-29`.
- Two environments from the same artifact: `staging` (Worker `team-df-staging`) and `production` (Worker `team-df`), both with `workers_dev: true`. The build is made once. The only difference is a host rule in `dist/_headers`: `https://:version.:subdomain.workers.dev/*` and `https://staging.team-df.org/*` add `X-Robots-Tag: noindex`.
- The custom-domain route (`www.team-df.org`, `custom_domain: true`) is present but **commented out** in `env.production`. Wrangler cannot attach a custom domain while the zone is not on Cloudflare. The release made at cutover enables it ([runbook](../runbooks/dns-cutover.md)).
- One bilingual `404.html` (French block, then English block), excluded from the sitemap and marked `noindex`.
- The apex redirect, HTTPS redirect, DNSSEC and e-mail records are dashboard and DNS steps in the runbook, not code.

## Consequences

- Until the cutover the site is reachable on `workers.dev` only, and noindex.
- Observed with `wrangler dev`: an unknown path answers 404 with the 404 page and all base headers, `/en` answers 307 (nginx: 301) to `/en/`, and `/_headers` is not served. `wrangler deploy --dry-run` (`yarn cf:dryrun`) needs no credentials and runs in CI.
- `dist/_headers` limits (100 rules, 2000 characters per line) apply and are checked by the renderer's tests.

## Alternatives considered

- Cloudflare Pages: a second product with its own config and deploy command.
- Keeping the OVH shared hosting: shared with unrelated sites, no staging, no header control. It stays untouched.
- GitHub Pages: no custom response headers.
