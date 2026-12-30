# ADR 0004: Quality gates and tools in containers

- Status: Accepted
- Date: 2026-12-29

## Context

A dormant project is edited rarely, often by someone who has forgotten the conventions. The checks must be automatic, strict and identical locally and in CI. Several good tools are Go, Rust or Java programs that are not on the developer machine.

## Decision

`yarn lint` runs five gates, `yarn verify` adds the rest:

- ESLint 10.17.0 with typed rules, `--max-warnings=0`, plus `eslint-plugin-astro`, `eslint-plugin-jsx-a11y-x` and `eslint-plugin-playwright`.
- Prettier 3.10.3 (`prettier-plugin-astro`, `prettier-plugin-tailwindcss`), Stylelint 18.3.0, knip 6.59.0 (unused files, exports, dependencies), and `scripts/check-consistency.ts`.
- `yarn test:dist` (`scripts/check-dist.ts`, parsed with parse5): no inline script or style, SEO head, required files, no text of a `fixture: true` entry anywhere in `dist/`.
- html-validate 11.30.0 (recommended and a11y presets, no rule disabled) and the Nu validator (`--skip-non-html --Werror`; CSS is not checked because it predates `@property` and `animation-timeline`).
- `yarn licenses:check` (license-checker-rseidelsohn 5.0.1 with `config/licenses.json`, an allowlist and per-package exceptions with a written reason) and `yarn audit:all`.
- gitleaks v8.30.1 on staged changes (hook) and on `f5e146e..HEAD` (CI).

hadolint v2.17.0, lychee 0.25.0, actionlint 1.7.12, zizmor 1.34.0, gitleaks and the Nu validator run from `compose.tools.yaml`, each image pinned as `tag@sha256:digest` (the Nu validator publishes only a rolling `latest`, so its digest is the pin). The repository is mounted read-only, with `cap_drop: ALL`, `no-new-privileges` and, where possible, no network. git-cliff, commitlint, Lefthook, Wrangler and knip are npm devDependencies. Trivy and CodeQL run only in CI.

## Consequences

- Docker is required for gitleaks (hook), `validate:html` and the tool scripts. `LEFTHOOK_EXCLUDE=gitleaks` skips the hook when Docker is down, and CI still scans.
- Dependabot updates the image digests (docker-compose ecosystem), so the tools stay current without local installs.
- Every ignore list must exclude `.worktrees/`, `.agents/`, `dist/`, `.astro/`, `.generated/` and the other generated folders.

## Alternatives considered

- Installing the tools on the host: differs between machines and cannot be pinned by digest.
- Biome instead of ESLint and Prettier: not evaluated in depth. The Astro, accessibility and Playwright ESLint plugins were wanted, and they have no direct equivalent there.
