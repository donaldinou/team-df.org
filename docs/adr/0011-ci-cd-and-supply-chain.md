# ADR 0011: CI/CD and supply chain

- Status: Accepted
- Date: 2026-12-29

## Context

The repository is public and deploys to production from GitHub Actions with a Cloudflare token. Compromised actions and unpinned images are the realistic attacks.

## Decision

- **Pinning**: every action is pinned by its 40-character commit SHA with the tag in a comment, and every image by digest. `scripts/check-consistency.ts` fails the lint when a `uses:` is not a SHA.
- **Permissions**: top-level `permissions: {}`, then the minimum per job (`contents: read`; `security-events: write` only for CodeQL; `contents: write` only for the job that edits release notes, without checkout). `persist-credentials: false` on every checkout. Event text reaches scripts through `env:`, never through `${{ }}` in `run:`.
- **Concurrency**: `ci` cancels superseded pull request runs; `deploy` and `release` never cancel a running deployment.
- **Secrets** exist only in the `staging` and `production` environments. A preflight step fails with a clear message when `CLOUDFLARE_API_TOKEN` or `CLOUDFLARE_ACCOUNT_ID` is missing. Deployment uses `yarn wrangler deploy` (a pinned devDependency), not a third-party action.
- **Release tag**: `release.yml` and `deploy.yml` run `scripts/check-release-tag.ts` before installing anything. The tag must be `vX.Y.Z` and equal to the `package.json` version. `deploy.yml` accepts a `-rc.1` style suffix only when GitHub flags the release as a prerelease, which never reaches production. The environments should also accept deployments from `v*` tags only ([setup runbook](../runbooks/cloudflare-deploy-setup.md)).
- **Build once**: `deploy.yml` builds, uploads `dist/` with `include-hidden-files: true` (without it `dist/.well-known/security.txt` is dropped), then the staging and production jobs download it and assert the hidden files exist. `scripts/post-deploy-check.sh` checks the deployed URL.
- `ci-ok` aggregates all jobs and is the only required status. CI jobs: lint, unit, build, e2e, lighthouse, docker (hadolint, Trivy image and config scans), CodeQL (javascript-typescript and actions), gitleaks, actionlint and zizmor, commits, changelog, dependency review.
- **Dependabot, not Renovate**: no app to install, no token, native support for GitHub Actions SHA pins, Yarn Berry, Docker and docker-compose digests. Weekly, 7-day cooldown, grouped minor and patch, `chore(deps)` and `ci(deps)` prefixes that satisfy commitlint, `2.x` as target. The gaps (`.nvmrc`, Playwright image against the package) are covered by `lint:consistency`.
- zizmor's only accepted finding is `adhoc-packages` for the pinned Corepack bootstrap, recorded with its reason in `.github/zizmor.yml`.

## Consequences

- CodeQL upload and dependency review cannot run on pull requests from forks with read-only tokens.
- `edited` pull request events rerun the whole workflow, since the title becomes the squash commit.
- The owner must configure environments, secrets and branch protection ([README](../../README.md)).

## Alternatives considered

- Renovate: more configurable (for example `.nvmrc`, custom managers) but needs an app or a self-hosted runner and a token.
- Deploying on every push to `2.x`: removes the human release gate.
