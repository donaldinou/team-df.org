# Structure

```
config/          site.ts, security-headers.ts, crawlers.ts, changelog.ts, licenses.json (single sources)
src/lib/         pure TypeScript: urls, dates, i18nKeys, robots, llms, jsonld, securityTxt, headers, preferences, contrast, pages
src/i18n/        fr.ts and en.ts typed dictionaries (en must satisfy the fr type), index.ts
src/content/     collections members, quotes, stats, timeline: schemas.ts + JSON (fixtures only for now)
src/pages/       index.astro, en/index.astro, 404.astro, robots.txt.ts, llms*.txt.ts, .well-known/security.txt.ts
src/layouts/, src/components/, src/scripts/, src/styles/   BaseLayout, shell components, preferences module, tokens/base/motion CSS
public/          favicon.svg, og-default.png, theme-init.js (blocking classic script)
scripts/         postbuild.ts, check-{dist,consistency,changelog,licenses,release-tag}.ts, release-prepare.ts, gitleaks.sh, lint-actions.sh, post-deploy-check.sh
docker/nginx/    nginx.conf of the preview
e2e/             Playwright specs, helpers, __screenshots__ (visual baselines)
docs/adr/        architecture decision records (0001-0014 + README)
docs/runbooks/   dns-cutover.md, cloudflare-deploy-setup.md
design/legacy-logos/   archived 1.x logos, never published
.github/         workflows (ci, release, deploy, links), dependabot.yml, zizmor.yml
.kiro/steering/  these three files
```

Root files: `Dockerfile`, `compose.yaml` (dev, preview, test), `compose.tools.yaml` (pinned tool images), `wrangler.jsonc`, `astro.config.ts`, `cliff.toml`, `commitlint.config.mjs`, `lefthook.yml`, `knip.json`, `vitest.config.ts`, `playwright.config.ts`, `lighthouserc.json`, `.nvmrc`, `package.json`, `yarn.lock`, `CHANGELOG.md` (generated), `README.md`, `CONTRIBUTING.md`, `SECURITY.md`.

## Single sources
- URL, locales, names: `config/site.ts`. Headers and CSP: `config/security-headers.ts` (rendered to `dist/_headers` and nginx snippets by `scripts/postbuild.ts`). robots.txt: `config/crawlers.ts`. Texts: `src/i18n/`. Content schemas: `src/content/schemas.ts`. Changelog sections: `config/changelog.ts`.

## Generated, git-ignored
`dist/`, `.astro/`, `.generated/`, `coverage/`, `test-results/`, `playwright-report/`, `.lighthouseci/`, `bench-results.json`. `CHANGELOG.md` and `e2e/__screenshots__/` are generated but committed.

## Tests
Colocated: `*.test.ts` (unit), `*.property.test.ts` (fast-check), `*.bench.ts` (benchmarks). Browser tests only in `e2e/`.
