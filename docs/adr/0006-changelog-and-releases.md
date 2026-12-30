# ADR 0006: Changelog and releases

- Status: Accepted
- Date: 2026-12-29

## Context

`CHANGELOG.md` must follow Keep a Changelog 1.1.0 and SemVer, be generated, and never list the 1.x lineage. A release must be a deliberate human act, because it deploys to production.

## Decision

- git-cliff 2.14.2 generates `CHANGELOG.md` from `cliff.toml` (`yarn changelog`). Mapping: `feat` is Added, `fix` is Fixed, `perf`, `refactor` and `revert` are Changed, `docs`, `test`, `ci`, `build`, `chore` and `style` are not listed, and a breaking commit of a hidden type goes to Changed.
- A `Changelog: <Added|Changed|Deprecated|Removed|Fixed|Security|skip>` trailer overrides the mapping. This is the only way to reach Deprecated, Removed and Security. commitlint validates the value (`config/changelog.ts` is the shared vocabulary).
- `tag_pattern` accepts only `v2.x.y` and later and `filter_unconventional` drops old commits, so the 1.x history never appears. The header of the file points to `1.x` and `v1.7.7`.
- `yarn changelog:check` (`scripts/check-changelog.ts`) validates both the committed file and the output git-cliff would produce, with the `keep-a-changelog` parser: ordered SemVer versions, ISO dates, only the six sections.
- `yarn release:prepare x.y.z` bumps `package.json`, regenerates the changelog, and prints the commit message (`chore(release): vX.Y.Z`). It never commits, tags or pushes. The first release may equal the `package.json` version (2.0.0).
- A person publishes the GitHub Release with the tag `vX.Y.Z`. `release.yml` checks the tag against `package.json` and the changelog, then writes the git-cliff notes into the release. `deploy.yml` listens to the same event, runs the same tag check first (`scripts/check-release-tag.ts`, which also accepts `vX.Y.Z-rc.1` when the release is flagged as a prerelease) ([ADR 0011](0011-ci-cd-and-supply-chain.md)).

## Consequences

- A release created by `GITHUB_TOKEN` does not trigger workflows, which is what we want: only a person can start a deployment.
- Without a tag the file lists everything under `[Unreleased]`, with one extra blank line at the end that disappears after the first release.
- Prerelease tags are not changelog releases (`tag_pattern`) and make `release.yml` fail on purpose. They still deploy to staging.

## Alternatives considered

- release-please or semantic-release: they create tags, releases and version commits automatically, which removes the human gate.
- Hand-written changelog: drifts, and cannot be checked.
- A second changelog section per commit scope: not part of Keep a Changelog.
