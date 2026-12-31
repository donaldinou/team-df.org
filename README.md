# Team [\*DF\*]: website 2.x

Static, bilingual (French default at `/`, English under `/en/`) website of Team [\*DF\*], a gaming clan that is now dormant and stays a group of friends. Built with Astro 7 in static mode, served by Cloudflare Workers Static Assets in production and by an unprivileged nginx container for the local and CI preview.

This is the successor of the Nuked-Klan 1.7.7 PHP site. The 1.x history stays available on the `1.x` branch and the `v1.7.7` tag. The 2.x line starts from a clean tree (see [ADR 0002](docs/adr/0002-static-stack.md)).

**Status: content phase.** The foundation (tooling, quality gates, security headers, CI/CD, documentation) is complete and the site now has its real content and its design: four pages in two languages (home, team, history, legal notice), the palette `dune`, the Team DF logo and 17 duck illustrations, the owner's quotes, statistics and timeline. Nothing is deployed from this repository yet (see the owner checklist).

Two markers separate what is decided from what is not:

- **`PROVISIONAL`** stays on one item only: the alternate names of the team in the structured data (`ALTERNATE_NAMES` in `config/site.ts`, includes "Disney Family"). The owner has not decided what search engines receive.
- **`DRAFT(<id>)`** marks everything we drafted and the owner has not validated yet: texts in both languages, the fonts, the URL slugs, the animation parameters, the legal notice, the redirect plan. Each marker is a code comment with an id (`T-` text, `C-` choice, `A-` asset). Run `git grep -n "DRAFT("` to list them. JSON files cannot hold comments, so their drafts (English quotes and timeline texts, the illustration descriptions) are listed by path in the review document the owner receives with this work. Remove a marker when the owner validates the item.

The source code is released under the [MIT license](LICENSE). The site content, the logo, the mascot illustrations and the Team DF brand are not covered by it: all rights reserved.

## Requirements

- Node.js as given in [`.nvmrc`](.nvmrc) (26, the current LTS). `package.json` accepts `>=24.15.0`, so a local Node 24 works. Docker and CI use Node 26.
- Yarn 4 through Corepack. Node 25 and later no longer ship Corepack: install it once with `npm install --global corepack@0.37.0`, then run `corepack enable` (the version used by the Dockerfile and the workflows).
- Docker with Compose v2, for the preview, the browser tests and the tool containers (`compose.tools.yaml`). The tools `gitleaks`, `hadolint`, `actionlint`, `zizmor`, `lychee` and the Nu HTML validator are not installed on the host: they run as pinned images.

## Quick start

```sh
corepack enable
yarn install        # also installs the Git hooks (see CONTRIBUTING.md)
yarn dev            # Astro dev server on http://localhost:4321
yarn build          # astro build, then the header generation (scripts/postbuild.ts)
yarn verify         # lint, typecheck, tests with coverage, build, dist checks, HTML validation
```

Yarn refuses package versions published less than 24 hours ago (the Yarn 4.19 default `npmMinimalAgeGate`). This is a security feature: pick an older version when an install fails with "quarantined".

## Yarn scripts

| Script                                     | What it does                                                                                                                                                                       |
| ------------------------------------------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `yarn dev`                                 | Astro dev server with HMR.                                                                                                                                                         |
| `yarn build`                               | `astro build` then `node scripts/postbuild.ts` (writes `dist/_headers` and `.generated/nginx/*.conf`).                                                                             |
| `yarn preview`                             | Astro's own preview of `dist/` (no security headers). Use the Docker preview for a production-like server.                                                                         |
| `yarn typecheck`                           | `astro check` then `tsc --noEmit`.                                                                                                                                                 |
| `yarn test`                                | Vitest unit and property projects with coverage and thresholds.                                                                                                                    |
| `yarn test:unit`, `yarn test:property`     | One Vitest project only.                                                                                                                                                           |
| `yarn test:quick`                          | Vitest without coverage (used by the pre-push hook).                                                                                                                               |
| `yarn bench`                               | Vitest micro-benchmarks (`*.bench.ts`).                                                                                                                                            |
| `yarn lint`                                | `lint:js`, `lint:format`, `lint:css`, `lint:knip`, `lint:consistency`.                                                                                                             |
| `yarn lint:js`                             | `astro sync` (generates `.astro/types.d.ts`, which the typed rules need), then ESLint with zero warnings allowed.                                                                  |
| `yarn lint:format`, `yarn format`          | Prettier check, Prettier write.                                                                                                                                                    |
| `yarn lint:css`                            | Stylelint on `.css` and `.astro`.                                                                                                                                                  |
| `yarn lint:knip`                           | Unused files, exports and dependencies (knip).                                                                                                                                     |
| `yarn lint:consistency`                    | `scripts/check-consistency.ts`: `.nvmrc` against the Dockerfile, Playwright package against its image, digests, action SHAs, Corepack version.                                     |
| `yarn hooks:install`                       | Installs the Git hooks of `lefthook.yml` (`yarn install` runs it for you, see CONTRIBUTING.md).                                                                                    |
| `yarn lint:secrets`                        | gitleaks over the 2.x commits (`f5e146e..HEAD`), in its container.                                                                                                                 |
| `yarn lint:commits`                        | commitlint over every 2.x commit.                                                                                                                                                  |
| `yarn lint:docker`                         | hadolint on the Dockerfile, in its container.                                                                                                                                      |
| `yarn lint:actions`                        | actionlint then zizmor on `.github/`, in their containers (zizmor runs its online audits when `GH_TOKEN` is set).                                                                  |
| `yarn test:dist`                           | `scripts/check-dist.ts`: no inline script or style, SEO head of every page, required files, no fixture text.                                                                       |
| `yarn validate:html`                       | `validate:html:structure` (html-validate) then `validate:html:nu` (Nu validator in its container).                                                                                 |
| `yarn verify`                              | `lint`, `typecheck`, `test`, `build`, `test:dist`, `validate:html`.                                                                                                                |
| `yarn test:e2e`                            | Playwright (smoke, i18n, a11y, preferences, slider, stats, contact, effects, visual) in the Playwright image against the preview service.                                          |
| `yarn test:e2e:update`                     | Regenerates the visual baselines (home, team, history and legal in both languages, and the 404; light and dark; mobile and desktop), inside Docker only.                           |
| `yarn lhci`                                | Lighthouse CI on the 8 pages of the sitemap, 3 runs each, against the budgets of `lighthouserc.json`, in the Playwright image.                                                     |
| `yarn lhci:run`                            | The command `yarn lhci` runs inside the container. Do not call it on the host.                                                                                                     |
| `yarn links`, `yarn links:external`        | lychee on `dist/`: internal links offline, then links to other websites.                                                                                                           |
| `yarn docker:build`, `yarn docker:preview` | `docker compose build`, `docker compose up -d --wait preview`.                                                                                                                     |
| `yarn cf:dryrun`, `yarn cf:dev`            | `wrangler deploy --dry-run` for both environments (no credentials needed), `wrangler dev` for staging on port 8787.                                                                |
| `yarn changelog`, `yarn changelog:check`   | Regenerate `CHANGELOG.md` with git-cliff, validate the Keep a Changelog format.                                                                                                    |
| `yarn release:prepare <x.y.z>`             | Bump `package.json`, regenerate `CHANGELOG.md`, print the commit message and the release command. It never commits, tags or pushes.                                                |
| `yarn licenses:check`                      | License policy of `config/licenses.json` over the installed tree.                                                                                                                  |
| `yarn assets:build`                        | `scripts/build-brand-assets.ts`: renders `public/favicon.ico`, `public/apple-touch-icon.png` and `public/og/default-{fr,en}.png` from `src/assets/brand/` (outputs are committed). |
| `yarn mascot:css`                          | `scripts/build-mascot-css.ts`: extracts the rules of the 17 mascot SVGs into `src/styles/mascot.generated.css` (committed, a test fails when it is stale).                         |
| `yarn audit:prod`, `yarn audit:all`        | `yarn npm audit`. Every dependency is a devDependency, so `audit:prod` passes trivially and `audit:all` is the real gate.                                                          |

## Docker

The compose project name is fixed to `team-df`, and ports are published on `127.0.0.1` only.

| Service   | Command                               | Purpose                                                                                                       |
| --------- | ------------------------------------- | ------------------------------------------------------------------------------------------------------------- |
| `dev`     | `docker compose up dev`               | Astro dev server with HMR, http://127.0.0.1:4321 (`DEV_PORT`).                                                |
| `preview` | `docker compose up -d --wait preview` | The built site behind unprivileged nginx with the production headers, http://127.0.0.1:8080 (`PREVIEW_PORT`). |
| `test`    | `yarn test:e2e`                       | Playwright image, shares the network namespace of `preview` and reaches it at `http://localhost:8080`.        |

Notes:

- `HOST_UID` and `HOST_GID` default to 1000. The `yarn test:e2e`, `yarn test:e2e:update` and `yarn lhci` scripts export your real ids and create the output folders first, so snapshots and reports belong to you and not to root.
- The `dev` service keeps `node_modules` in a named volume that is filled once from the image. After `yarn.lock` changes run `docker compose build dev && docker compose down -v`.
- On a host whose user id is not 1000, run the dev service with `docker compose run --rm --user 1000:1000 dev`.
- Update the visual baselines only inside Docker (`yarn test:e2e:update`), then review and commit the changed PNG files. Baselines made on another system do not match.
- Tool containers are in `compose.tools.yaml`: `gitleaks`, `vnu`, `hadolint`, `lychee`, `lychee-external`, `actionlint`, `zizmor`. Each image is pinned as `tag@sha256:digest` and Dependabot updates them. Run one with `docker compose -f compose.tools.yaml run --rm <service>`, or use the yarn scripts above.

## Architecture

```text
config/        site.ts, security-headers.ts, crawlers.ts, changelog.ts, licenses.json
src/lib/       pure TypeScript (URLs, routes, page registry, dates, i18n keys, robots, llms.txt, security.txt, JSON-LD, headers, preferences, contrast, mascot, members, stats, timeline, carousel, effects, contact, Open Graph card)
src/i18n/      typed dictionaries fr.ts and en.ts (EN must satisfy the FR type)
src/content/   content collections: schemas.ts and the JSON files (members, quotes, stats, timeline)
src/pages/     Astro pages and text endpoints ([page].astro per language, 404, robots.txt, llms.txt, security.txt)
src/layouts/, src/components/ (shell, mascot, cards, slider, statistics, timeline; pages/ holds one component per page), src/scripts/ (preferences and effects), src/styles/ (tokens, base, fonts, motion, effects, mascot)
src/assets/    brand logos, the 17 mascot SVGs, the bullet-hole effect
public/        favicon.svg, favicon.ico, apple-touch-icon.png, og/ (one image per language), theme-init.js
scripts/       postbuild, brand assets and mascot CSS builders, checks (dist, consistency, changelog, licenses), release, hook and CI shell wrappers
docker/nginx/  nginx.conf of the preview
e2e/           Playwright specs, helpers and visual baselines
docs/          adr/ (decision records) and runbooks/
design/mascot/ vendored sources of the 17 illustrations (layers, compose tool, palette), never published
design/brand/  font file used to draw the Open Graph cards, never published
design/legacy-logos/   archived 1.x logos, never published
```

- **Pure code and thin consumers.** Logic lives in `src/lib/*.ts`, `config/*.ts` and `scripts/*.ts` with no Astro import, so Vitest and Node can load it. `.astro` files and endpoints only call it. Node runs `scripts/*.ts` directly (type stripping), which is why `tsconfig.json` sets `erasableSyntaxOnly`.
- **One source per concern.** `config/site.ts` (URL, locales, names), `config/security-headers.ts` (headers), `config/crawlers.ts` (robots.txt), `src/i18n/*.ts` (texts), `src/content/schemas.ts` (Zod schemas, imported through `astro/zod`).
- **Build pipeline.** `astro build` writes `dist/`. `scripts/postbuild.ts` then renders `config/security-headers.ts` to `dist/_headers` (Cloudflare) and `.generated/nginx/*.conf` (preview). `yarn test:dist` and `yarn validate:html` check the result.
- **Zero inline script and style.** `build.inlineStylesheets` is `never`, `assetsInlineLimit` is `0`, and no `style=` or `on*=` attribute is emitted. This lets the Content Security Policy use `'self'` only, with no `'unsafe-inline'` and no nonce. `yarn test:dist` fails on any violation. JSON-LD blocks (`application/ld+json`) are data and allowed. See [ADR 0009](docs/adr/0009-security-headers-csp.md).
- **Preferences without flash.** `public/theme-init.js` is a small blocking classic script in `<head>`. It reads `localStorage` (`df-theme`, `df-motion`) and sets `data-theme`, `data-motion` and `data-js` on `<html>` before the first paint. The toggles and the other script-only controls (`data-reveal`) keep their space and appear when the external module script runs, so nothing shifts. CSS uses `color-scheme` and `light-dark()` tokens, so the `auto` theme needs no JavaScript. "Stop animations" and `prefers-reduced-motion` both stop the animations. See [ADR 0013](docs/adr/0013-i18n-preferences-accessibility.md).
- **Content collections.** `members` (17), `quotes` (4), `stats` and `timeline` (9 events) are JSON collections validated by Zod schemas (bilingual fields, ISO dates, `wins + losses + draws = matches`). Sample data, if it is ever added again, must carry `fixture: true`: `yarn test:dist` fails when the text of a fixture reaches `dist/`. See [ADR 0014](docs/adr/0014-content-data-layer.md).
- **Pages and slugs.** Each page has an id, and `PAGE_SLUGS` in `config/site.ts` gives its path per language. See [ADR 0018](docs/adr/0018-page-registry-and-slugs.md).
- **Mascot and brand assets.** The 17 ducks are inline SVG that follow the light and dark themes through generated CSS, the icons and the Open Graph cards are rendered by script. See [ADR 0017](docs/adr/0017-mascot-and-brand-assets.md) and [ADR 0015](docs/adr/0015-fonts.md) for the fonts.
- **Motion without a library.** CSS scroll-driven animations plus a few small scripts, all stopped by the "stop animations" toggle and by `prefers-reduced-motion`. See [ADR 0016](docs/adr/0016-animation-approach.md).
- **Spam-safe contact.** The contact address is split in `config/site.ts` and never appears in the built files: a copy button joins it in the browser, and a text fallback reads `name [at] domain [dot] org`. `yarn test:dist` fails when the joined address appears in `dist/`. `llms-full.txt` gives no address at all, not even the fallback: its contact section is the URL of the legal notice.
- **Test pyramid.** Vitest unit tests and fast-check property tests (pure logic only) with coverage thresholds, `vitest bench` micro-benchmarks, build output checks (`check-dist`, html-validate, Nu validator), Playwright smoke, i18n, a11y (axe, WCAG 2.2 AA), preferences, effects and visual tests in the official image (the 36 visual baselines in `e2e/__screenshots__/` are committed and are regenerated with `yarn test:e2e:update`), Lighthouse CI budgets measured on the real pages (re-measure after a design change, see `lighthouserc.json`) and lychee links. See [ADR 0007](docs/adr/0007-test-strategy.md).

## Security headers and CSP

`config/security-headers.ts` is the only place where headers are defined: Content Security Policy, HSTS (`max-age=86400`, no `includeSubDomains`, no `preload`), `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`, `Cross-Origin-Resource-Policy`, `X-Frame-Options`, the immutable cache of `/_astro/*` and `X-Robots-Tag: noindex` on the `workers.dev` and `staging.team-df.org` hosts. The build renders them for Cloudflare and for nginx, so the preview and production send the same values. Playwright asserts them against the source. Details in [ADR 0009](docs/adr/0009-security-headers-csp.md).

## SEO and GEO

- `robots.txt` is generated from `config/crawlers.ts`: AI-training crawlers are blocked, search, assistant and user-triggered fetchers are allowed, plus a `Content-Signal: search=yes, ai-input=yes, ai-train=no` line. Every token carries the official source and the day it was checked.
- `llms.txt` and `llms-full.txt` follow llmstxt.org, built from the dictionaries, the content collections and the page registry.
- Pages carry JSON-LD (`Organization`, `WebSite`, `WebPage` or `CollectionPage`, `BreadcrumbList`), a canonical URL and `hreflang` alternates (`fr`, `en`, `x-default`). `sitemap-index.xml` lists the pages with their alternates and leaves out the 404.
- `/.well-known/security.txt` (RFC 9116) expires 364 days after the build. Release at least once a year so it never expires.

See [ADR 0012](docs/adr/0012-seo-geo.md).

## Release and deployment

1. Work happens on branches and reaches `2.x` through pull requests. The pull request title is a Conventional Commit (the squash commit uses it). See [CONTRIBUTING.md](CONTRIBUTING.md).
2. A maintainer runs `yarn release:prepare x.y.z` (for example `2.1.0`) on a branch. It bumps `package.json` and regenerates `CHANGELOG.md`. The maintainer commits it as `chore(release): vX.Y.Z` and merges the pull request.
3. A person publishes a GitHub Release with the tag `vX.Y.Z` (the web UI or `gh release create`). A release created by `GITHUB_TOKEN` does not trigger workflows, so it must be a person.
4. `release.yml` checks that the tag equals `v` plus the `package.json` version (`scripts/check-release-tag.ts`), checks the changelog, and writes the release notes generated by git-cliff into the release.
5. `deploy.yml` first runs the same tag check (a release flagged as a prerelease may also use a tag such as `v2.1.0-rc.1`), then builds `dist/` once from the tagged commit, deploys the same artifact to `staging` (`yarn wrangler deploy --env staging`), checks it over HTTP, then waits for the manual approval of the `production` environment and deploys to `production`. A prerelease stops at staging (and `release.yml` rejects its tag, which only affects the release notes). Staging stays out of search indexes through the host-scoped `noindex` rule of `dist/_headers`, so no build flag differs between environments.
6. `ci.yml` runs on every pull request and every push to `2.x` and never deploys. `links.yml` checks external links every Monday.

Nothing is deployed from this repository until the owner completes the checklist below.

## Owner checklist (nothing here is configured yet)

These are GitHub and Cloudflare settings. The repository does not change them.

- [ ] Make `2.x` the default branch (the schedule of `links.yml` only runs on the default branch). Until then the branch decision stays open.
- [ ] Create the GitHub environments `staging` and `production`. Add required reviewers to `production`.
- [ ] Add the secrets `CLOUDFLARE_API_TOKEN` and `CLOUDFLARE_ACCOUNT_ID` to each environment (details in [docs/runbooks/cloudflare-deploy-setup.md](docs/runbooks/cloudflare-deploy-setup.md)). The deploy jobs fail with a clear message when one is missing.
- [ ] Enable private vulnerability reporting (Settings, Code security). `security.txt` and [SECURITY.md](SECURITY.md) point to it.
- [ ] Add branch protection on `2.x` that requires the `ci-ok` status check. It is the only status to require.
- [ ] Leave the CodeQL default setup off: `ci.yml` already runs CodeQL, and the two would conflict.
- [ ] Enable the dependency graph and code scanning if they are off (the dependency review and CodeQL jobs need them).
- [ ] Review the `DRAFT(<id>)` items (texts, fonts, slugs, effects, legal notice) and decide `ALTERNATE_NAMES`, the only `PROVISIONAL` item.
- [ ] Decide the old-URL redirects with [docs/runbooks/old-urls-redirects.md](docs/runbooks/old-urls-redirects.md) (a proposal, nothing is applied).
- [ ] Prepare the DNS cutover with [docs/runbooks/dns-cutover.md](docs/runbooks/dns-cutover.md). Mail must keep working.

## Documentation map

- [CONTRIBUTING.md](CONTRIBUTING.md): workflow, commit rules, hooks, adding a dependency.
- [SECURITY.md](SECURITY.md): how to report a vulnerability.
- [docs/adr/](docs/adr/README.md): architecture decision records.
- [docs/runbooks/dns-cutover.md](docs/runbooks/dns-cutover.md): moving `team-df.org` to Cloudflare without breaking mail.
- [docs/runbooks/old-urls-redirects.md](docs/runbooks/old-urls-redirects.md): proposal for redirecting the old Nuked-Klan URLs after the cutover.
- [docs/runbooks/cloudflare-deploy-setup.md](docs/runbooks/cloudflare-deploy-setup.md): Cloudflare token and GitHub environments.
- [CHANGELOG.md](CHANGELOG.md): generated from the commit history.
