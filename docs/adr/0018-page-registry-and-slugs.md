# ADR 0018: Per-language slugs and the page registry

- Status: Accepted
- Date: 2026-12-31

## Context

The site has four pages in two languages. The owner has not chosen whether French and English paths read the same (`/team/` and `/en/team/`) or differ (`/histoire/` and `/en/history/`). Several places need the path of a page: the header, the footer, the language switch, the `hreflang` alternates, the canonical URL, the sitemap, `llms.txt` and the end-to-end tests. Duplicated path strings drift.

## Decision

- `config/site.ts` holds `PAGE_IDS` (`home`, `team`, `history`, `legal`) and `PAGE_SLUGS`, the segment of each page in each language: `''` for home, `team` and `team`, `histoire` and `history`, `mentions-legales` and `legal-notice`. It is flagged `DRAFT(C-02)`.
- `src/lib/routes.ts` is the only code that builds paths: `pagePath(id, locale)`, `pageUrl`, `pageAlternates(id)`, `pageIdFromPath(path)`. `src/lib/urls.ts` is not touched, so its property tests stay valid.
- `src/lib/pages.ts` is the registry (`PAGES`, in navigation order): for each id a title, a description, a Markdown body for `llms-full.txt` and an optional navigation label, each a function of the language dictionary. `Seo`, `LanguageSwitch`, `SiteHeader` and `BaseLayout` take a page id, not a path. Only the 404 passes a path.
- Pages come from `src/pages/[page].astro` and `src/pages/en/[page].astro`. Both call `getStaticPaths` over the registry and render through `src/components/pages/PageSwitch.astro`, which has one `if` line per page. The page bodies are `src/components/pages/*Page.astro`.
- `astro.config.ts` no longer uses the sitemap `i18n` option, which pairs alternates by identical paths. A `serialize` function writes the `xhtml:link` alternates (`fr-FR`, `en-US`) from `routes.ts`.
- Tests: `routes.test.ts` and `routes.property.test.ts`, `pages.test.ts` (every title and description is non-empty and distinct within a language), `e2e/i18n.spec.ts` (canonical, `hreflang` and language switch of every sitemap page against `routes.ts`).

## Consequences

- Changing a slug, or making both languages share one, is a one-line edit of `PAGE_SLUGS`. The targets of [the redirect runbook](../runbooks/old-urls-redirects.md) must follow.
- Adding a page means one id, one slug pair, one registry entry, one component and one line in `PageSwitch.astro`.
- Titles and descriptions are drafts (`DRAFT(T-11)`). The home title "Team [\*DF\*] - Duck Family" is decided and is the same in both languages.

## Alternatives considered

- One file per page and per language under `src/pages/`: a slug change means a rename and every page exists twice.
- Identical slugs in both languages: simpler, but `/histoire/` is more natural for French readers. It stays one edit away.
- A path helper in `urls.ts`: that module is covered by property tests built on its current contract.
