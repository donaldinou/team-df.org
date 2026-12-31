# ADR 0012: SEO and GEO

- Status: Accepted
- Date: 2026-12-29

## Context

The site should be found by search engines and answered correctly by AI assistants, without feeding training sets. Crawler tokens change often, and guessing them produces a policy that does nothing.

## Decision

- `config/crawlers.ts` is the source of `robots.txt`. It lists 22 tokens, each with vendor, purpose, official source URL and the day it was checked (2026-12-29). **Blocked** (training, 8): `GPTBot`, `ClaudeBot`, `Google-Extended`, `CCBot`, `Applebot-Extended`, `Meta-ExternalAgent`, `Bytespider`, `Amazonbot`. **Allowed** (search, 9 and user-triggered fetchers, 5): `OAI-SearchBot`, `Claude-SearchBot`, `PerplexityBot`, `Googlebot`, `Bingbot`, `Applebot`, `Meta-WebIndexer`, `Amzn-SearchBot`, `DuckAssistBot`, `ChatGPT-User`, `Claude-User`, `Perplexity-User`, `Meta-ExternalFetcher`, `Amzn-User`. A Playwright test parses the live file with `robots-parser` and checks every token.
- `Content-Signal: search=yes, ai-input=yes, ai-train=no` in the `User-agent: *` group (syntax from Cloudflare's managed robots.txt documentation). Google Search Console may report it as not understood, with no effect on crawling.
- `llms.txt` and `llms-full.txt` (llmstxt.org) are built from the dictionaries and the page registry (`src/lib/pages.ts`).
- JSON-LD builders in `src/lib/jsonld.ts`, typed by `schema-dts` 2.1.0: `Organization` (with the alternate names Duck Family and Disney Family, PROVISIONAL until the owner decides what is sent to search engines), `WebSite`, `WebPage`, `BreadcrumbList`, with stable `@id` values.
- `@astrojs/sitemap` 3.7.8 writes `sitemap-index.xml` with `xhtml:link` alternates (`fr-FR`, `en-US`) and leaves out the 404. Pages carry `<link rel="alternate" hreflang>` with `fr`, `en` and `x-default`. Both forms are valid.
- `/.well-known/security.txt` (RFC 9116) is an endpoint that expires 364 days after the build.

## Consequences

- `Bytespider` is reported to ignore `robots.txt`, so its rule only states intent. Bing's page that lists its crawlers is script-rendered and could not be read, so `bingbot` was cross-checked in Cloudflare's reference.
- Anthropic's page documents three robots only, so the legacy `anthropic-ai` and `Claude-Web` tokens are not listed.
- The list must be re-verified now and then. Each entry keeps its source and date for that.
- A release is needed at least once a year to renew `security.txt`.

## Alternatives considered

- Blocking every AI crawler: also hides the site from assistants that answer questions with it.
- Allowing everything: the owner prefers no training use of the content.

## Update 2026-12-31

The real content is in. `llms.txt` lists the four pages in both languages with their page descriptions, and `llms-full.txt` is built by `src/lib/pageText.ts` from the dictionaries and the content collections, so it carries the real members, quotes, statistics and timeline. Its contact section is the URL of the legal notice: a machine reads `[at]` and `[dot]` as easily as `@`, so the spam fallback is for the page only. Titles and descriptions come from the page registry ([ADR 0018](0018-page-registry-and-slugs.md)). The Team page adds a `CollectionPage` with an `ItemList` of pseudonyms and no `Person` markup, so the structured data exposes no more than the pseudonyms (`collectionPageJsonLd`, `DRAFT(C-08)`). Every page now has a language-specific Open Graph image ([ADR 0017](0017-mascot-and-brand-assets.md)), and `scripts/check-dist.ts` fails when one is missing. `ALTERNATE_NAMES` in `config/site.ts` is still `PROVISIONAL` and unchanged: it is the only item that keeps that marker.
