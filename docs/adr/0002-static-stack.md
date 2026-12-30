# ADR 0002: Static stack

- Status: Accepted
- Date: 2026-12-29

## Context

Team [\*DF\*] is dormant and stays a group of friends. The 1.x site was Nuked-Klan 1.7.7, a PHP and MySQL portal that needs a database, a PHP host and constant patching. The new site shows a home page, a team page and a history timeline in French and English, and needs no accounts, forum or admin area.

## Decision

Replace the 1.x tree with a fully static site (reset commit `ab6572e`, `feat!:`). The 1.x code stays on the `1.x` branch and the `v1.7.7` tag.

- Astro 7.5.3, `output: 'static'`, `build.format: 'directory'`, `trailingSlash: 'always'`. French is the default locale at `/`, English is under `/en/` (`prefixDefaultLocale: false`).
- TypeScript 6.0.3 with `astro/tsconfigs/strictest` and `erasableSyntaxOnly`, so Node runs `scripts/*.ts` by type stripping.
- Tailwind CSS 4.3.5 through `@tailwindcss/vite`, configured in CSS (`@theme static` in `src/styles/tokens.css`), no `tailwind.config.js`.
- Zero client JavaScript beyond two small files: `public/theme-init.js` and one external preferences module (about 3 KB together). No framework runtime.

## Consequences

- No database, no server code, no session or form handling to attack. The build output is plain files.
- Content is edited in the repository (JSON collections) and published by a release.
- Anything dynamic later (a contact form, a live feed) needs a new decision. The CSP (`default-src 'none'`, `connect-src 'self'`) blocks it until then.

## Alternatives considered

- Keep Nuked-Klan and modernise it (the PHP 8 port): keeps the database, the patching burden and the attack surface for a site that does not need them.
- A server-rendered framework or a CMS: needs a runtime to host and secure.
- Another static generator (Eleventy, Hugo): fine technically. Astro was chosen for typed content collections, component syntax and its i18n routing.
