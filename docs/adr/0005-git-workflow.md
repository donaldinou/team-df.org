# ADR 0005: Git workflow

- Status: Accepted
- Date: 2026-12-29

## Context

The changelog, the release notes and the version are generated from commit messages, so message quality is a build input. The repository is public and keeps the 1.x history (commits such as `feat : v1.7.7` that are not conventional). Developers use Git worktrees, which share one `.git/hooks` directory.

## Decision

- Every 2.x commit is a Conventional Commit in English: `type(scope)!: subject`, header at most 72 characters. commitlint 21.3.0 extends `@commitlint/config-conventional` and adds the rule `changelog-trailer-valid` (see [ADR 0006](0006-changelog-and-releases.md)).
- Lefthook 2.3.3 installs three hooks from `lefthook.yml`: `pre-commit` (Prettier with re-staging, ESLint, Stylelint, gitleaks), `commit-msg` (commitlint) and `pre-push` (`yarn typecheck`, `yarn test:quick`). The `postinstall` script installs them when `.git` exists, `CI` is unset and `LEFTHOOK` is not `0`. It is `postinstall` and not `prepare` because Yarn Berry does not run the root `prepare` on install. The generated hook exits 0 when Lefthook is missing, so a checkout without `node_modules` still commits.
- CI re-checks everything: the `commits` job lints the commits of a pull request, the pull request title (the squash commit) and the commits of a push. `--no-verify` therefore only delays the failure.
- Pull requests target `2.x` and are squash-merged.
- The 1.x history is kept: branch `1.x`, tag `v1.7.7`. Release tags start at `v2.0.0`. `yarn lint:commits` and `yarn lint:secrets` start after `f5e146e`, the last 1.x commit, because that history is immutable.

## Consequences

- Hooks installed from a worktree live in the shared `.git/hooks` and carry that worktree's path. Run `yarn lefthook uninstall` to restore the directory, `yarn install` reinstalls them.
- Contributors who forget the format learn it from the hook, not from a failed CI run. Dependabot titles use the `chore(deps)`, `chore(deps-dev)` and `ci(deps)` prefixes to pass.
- Dependabot bodies may exceed commitlint's body line limit. This could not be verified offline.

## Alternatives considered

- Husky: Lefthook is a single binary with parallel jobs and no shell scripts to maintain.
- Trusting reviewers instead of tools: does not survive long gaps between contributions.
- Rewriting the 1.x history to be conventional: destroys a public record for no benefit.
