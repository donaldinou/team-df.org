# Contributing

This is a small, volunteer-run project for a dormant gaming clan. Contributions are welcome, and the rules below keep the history, the changelog and the deployments predictable. Setup and commands are in the [README](README.md).

## Workflow

1. Branch from `2.x`. The `1.x` branch is the archived Nuked-Klan site: do not target it.
2. Make small commits. Each commit must leave `yarn lint` and `yarn typecheck` green.
3. Run the checks (see [Running every check](#running-every-check)).
4. Open a pull request against `2.x`. **The pull request title must be a valid Conventional Commit**: the pull request is squash-merged and the title becomes the commit message on `2.x`. CI checks the title, and re-checks it when you edit it.
5. Wait for the required `ci-ok` check. Do not merge with a red job.

Never commit secrets, tokens, `.env` files, personal data (names, e-mail addresses, phone numbers) or anything under `.kiro/settings/`. The only public contact channel is GitHub private vulnerability reporting (see [SECURITY.md](SECURITY.md)). gitleaks scans every commit.

## Conventional Commits

Every commit message has the form `type(scope)!: subject`.

- `type` is one of `feat`, `fix`, `perf`, `refactor`, `revert`, `docs`, `test`, `build`, `ci`, `chore`, `style`.
- `scope` is optional and names the area: `i18n`, `seo`, `security`, `deps`, `release`, `docker`...
- The subject is in English, imperative, starts in lower case and has no final period. The whole header is at most 72 characters.
- A body, when present, follows a blank line. Lines are at most 100 characters. A footer or trailer follows another blank line.

Examples:

```text
feat(seo): add llms-full.txt endpoint
fix(i18n): use the English label on the language switch
docs: explain how to update the visual baselines
chore(deps): bump vitest to 5.1.3
```

### Breaking changes

Add `!` before the colon and a `BREAKING CHANGE:` footer that says what breaks and how to migrate:

```text
feat(urls)!: drop the trailing-slash redirect

BREAKING CHANGE: /en no longer redirects to /en/. Update inbound links.
```

A breaking commit of a hidden type (for example `chore!:`) is still listed, under Changed.

### From commit type to changelog section

`CHANGELOG.md` follows [Keep a Changelog 1.1.0](https://keepachangelog.com/en/1.1.0/). git-cliff generates it from the commit history (`yarn changelog`, configuration in `cliff.toml`). Do not edit it by hand.

| Commit type                                     | Changelog section |
| ----------------------------------------------- | ----------------- |
| `feat`                                          | Added             |
| `fix`                                           | Fixed             |
| `perf`, `refactor`, `revert`                    | Changed           |
| `docs`, `test`, `ci`, `build`, `chore`, `style` | not listed        |
| any breaking commit of a hidden type            | Changed           |

The type cannot express Deprecated, Removed or Security. A `Changelog:` trailer overrides the mapping. The value is one of `Added`, `Changed`, `Deprecated`, `Removed`, `Fixed`, `Security` (any letter case) or `skip` (hide the commit). commitlint rejects any other value. Put the trailer last, after a blank line.

Deprecated:

```text
refactor(urls): deprecate the legacy slug helper

Callers should use slugify from src/lib/urls.ts. The old name stays
for one more minor release.

Changelog: Deprecated
```

Removed:

```text
feat(pages)!: remove the placeholder navigation links

BREAKING CHANGE: the two placeholder links of the header are gone.

Changelog: Removed
```

Security:

```text
fix(deps): upgrade tar to 8.2.3 to fix known advisories

Pinned through resolutions because the vulnerable range comes from a
transitive dependency of the license checker.

Changelog: Security
```

`scripts/changelog.test.ts` builds a temporary repository and checks every mapping, so these rules are tested.

## Git hooks (Lefthook)

`yarn install` runs a `postinstall` script that installs the hooks with `yarn hooks:install`. It does nothing when there is no `.git`, when `CI` is set or when `LEFTHOOK=0`. The hooks are defined in `lefthook.yml`:

| Hook         | What it runs                                                                                                                                    |
| ------------ | ----------------------------------------------------------------------------------------------------------------------------------------------- |
| `pre-commit` | In parallel on the staged files: Prettier (writes and re-stages), ESLint, Stylelint, and gitleaks (`scripts/gitleaks.sh staged`, needs Docker). |
| `commit-msg` | commitlint on the message.                                                                                                                      |
| `pre-push`   | `yarn typecheck` and `yarn test:quick`.                                                                                                         |

To skip the hooks for one command: `LEFTHOOK=0 git commit ...`. To skip only gitleaks (for example when Docker is not running): `LEFTHOOK_EXCLUDE=gitleaks git commit ...`.

`git commit --no-verify` is pointless: CI runs the same checks again (`lint`, `commits`, `secrets`...) and `ci-ok` stays red. Fix the cause instead.

## Running every check

```sh
yarn verify          # lint, typecheck, tests with coverage, build, test:dist, validate:html
yarn lint:commits    # commit messages since the 2.x reset
yarn changelog:check # the changelog git-cliff would write is valid
yarn licenses:check  # license policy
yarn audit:all       # known vulnerabilities (high and above)
yarn lint:docker && yarn lint:actions && yarn lint:secrets   # tool containers, need Docker
yarn test:e2e        # browser tests in Docker (run `docker compose build preview test` first: the images bake the sources)
yarn lhci            # Lighthouse budgets in Docker
yarn links           # internal links of dist/
```

## Adding a dependency

This site ships static files, so every package is a `devDependency`.

1. Pin an exact version: `yarn add --dev <package>@<exact version>` (`.yarnrc.yml` sets an empty range prefix, never use `^` or `~`). Yarn refuses versions younger than 24 hours: choose an older one.
2. Check the license: `yarn licenses:check`. Allowed licenses are listed in `config/licenses.json` (MIT, ISC, BSD, Apache-2.0, 0BSD, BlueOak-1.0.0, CC0-1.0, Unlicense, Python-2.0, PSF-2.0, MIT-0). Anything else needs an entry in `exceptions` with a written reason, and a maintainer must agree. Unknown or `UNLICENSED` packages fail.
3. Run `yarn lint:knip`: knip fails on unused files, exports and dependencies, so use the package in the same commit.
4. Run `yarn audit:all`.
5. Commit as `build(deps): add <package>` or `chore(deps): ...`. Commit `yarn.lock` with it.

Dependabot proposes updates every Monday for npm, GitHub Actions and the Docker images (the Dockerfile and `compose*.yaml`), after a 7-day cooldown, and targets `2.x`. TypeScript stays on 6.0.x and the Node image major follows `.nvmrc` by hand (see [ADR 0003](docs/adr/0003-runtime-and-package-manager.md)). The `resolutions` in `package.json` are not managed by Dependabot: review them when upstream releases fix the advisories.

## Visual baselines

The screenshots in `e2e/__screenshots__/` are produced only inside the Playwright image, so they are identical on every machine. Never generate them on the host.

```sh
yarn test:e2e:update
git diff --stat e2e/__screenshots__    # review every changed image
```

## PROVISIONAL and DRAFT markers

Two markers say what the owner has not validated. `PROVISIONAL` is now used for one item only: `ALTERNATE_NAMES` in `config/site.ts`. `DRAFT(<id>)` marks everything we drafted (texts in both languages, fonts, slugs, effect parameters, the legal notice): put it in a code comment next to the value and give it a new id of its kind (`T-` text, `C-` choice, `A-` asset). JSON files cannot hold comments, so list their drafts in the pull request description. Search with `git grep -n "DRAFT("`. Do not remove a marker until the owner has decided. Never invent team content: members, quotes, statistics and timeline entries come from the owner. Sample data is flagged `fixture: true`.

## Language and accessibility

Every user-facing string exists in French and in English (`src/i18n/fr.ts` and `src/i18n/en.ts`; the type check and `parity.test.ts` fail when they differ). Documentation is in English. Keep the page free of inline script and style (`yarn test:dist` enforces it), keep text contrast above WCAG AA, and make every animation stop with the "stop animations" toggle and `prefers-reduced-motion`.
