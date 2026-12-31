# Structure

```
config/          site.ts, security-headers.ts, crawlers.ts, changelog.ts, licenses.json (single sources)
src/lib/         pure TypeScript: urls, routes, pages, pageText, dates, i18nKeys, robots, llms, jsonld, securityTxt, headers, preferences, contrast, mascot, members, stats, timeline, carousel, countUp, effects, contact, ogImage
src/i18n/        fr.ts and en.ts typed dictionaries (en must satisfy the fr type), index.ts
src/content/     collections members, quotes, stats, timeline: schemas.ts + real JSON
src/pages/       [page].astro, en/[page].astro, 404.astro, robots.txt.ts, llms*.txt.ts, .well-known/security.txt.ts
src/layouts/, src/components/, src/scripts/, src/styles/   BaseLayout, shell and feature components (src/components/pages/ holds one component per page), preferences and effect scripts, tokens/base/motion/effects/mascot CSS
src/assets/      brand logos, mascot SVGs (members/), effects/
public/          favicon.svg, favicon.ico, apple-touch-icon.png, og/ (default-fr.png, default-en.png), theme-init.js (blocking classic script)
scripts/         postbuild.ts, build-brand-assets.ts, build-mascot-css.ts, ico.ts, check-{dist,consistency,changelog,licenses,release-tag}.ts, release-prepare.ts, gitleaks.sh, lint-actions.sh, post-deploy-check.sh
docker/nginx/    nginx.conf of the preview
e2e/             Playwright specs, helpers, __screenshots__ (visual baselines)
docs/adr/        architecture decision records (0001-0019 + README)
docs/runbooks/   dns-cutover.md, cloudflare-deploy-setup.md, old-urls-redirects.md (proposal)
design/mascot/   vendored mascot sources (layers, compose tool, palette), never published
design/brand/    font file for the Open Graph cards, never published
design/legacy-logos/   archived 1.x logos, never published
.github/         workflows (ci, release, deploy, links), dependabot.yml, zizmor.yml
.kiro/steering/  these three files
```

Root files: `Dockerfile`, `compose.yaml` (dev, preview, test), `compose.tools.yaml` (pinned tool images), `wrangler.jsonc`, `astro.config.ts`, `cliff.toml`, `commitlint.config.mjs`, `lefthook.yml`, `knip.json`, `vitest.config.ts`, `playwright.config.ts`, `lighthouserc.json`, `.nvmrc`, `package.json`, `yarn.lock`, `CHANGELOG.md` (generated), `README.md`, `CONTRIBUTING.md`, `SECURITY.md`.

## Single sources
- URL, locales, names: `config/site.ts`. Headers and CSP: `config/security-headers.ts` (rendered to `dist/_headers` and nginx snippets by `scripts/postbuild.ts`). robots.txt: `config/crawlers.ts`. Texts: `src/i18n/`. Page paths per language: `PAGE_SLUGS` in `config/site.ts`, read through `src/lib/routes.ts`. Contact address (split) and Discord URL: `config/site.ts`. Content schemas: `src/content/schemas.ts`. Changelog sections: `config/changelog.ts`.

## Generated and committed
`CHANGELOG.md`, `e2e/__screenshots__/`, `public/favicon.ico`, `public/apple-touch-icon.png`, `public/og/*.png` (`yarn assets:build`), `src/styles/mascot.generated.css` (`yarn mascot:css`). A test fails when the last two are stale.

## Generated, git-ignored
`dist/`, `.astro/`, `.generated/`, `coverage/`, `test-results/`, `playwright-report/`, `.lighthouseci/`, `bench-results.json`.
## Tests
Colocated: `*.test.ts` (unit), `*.property.test.ts` (fast-check), `*.bench.ts` (benchmarks). Browser tests only in `e2e/`.
