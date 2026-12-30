# ADR 0001: Record architecture decisions

- Status: Accepted
- Date: 2026-12-29

## Context

The 2.x foundation was built in one pass from a long list of choices (runtime pins, security headers, release flow). The reasons for those choices live in chat messages and commit bodies, and the project is maintained by volunteers who will come back after long pauses. Dependabot comments and workflow comments already refer to ADR numbers.

## Decision

Keep short architecture decision records in `docs/adr/`, one file per decision, named `NNNN-short-title.md`, using the template in [README.md](README.md): Status, Date, Context, Decision, Consequences, Alternatives considered. Records are in English, cite the versions and commands that exist in the repository, and stay between 10 and 30 lines. A decision that changes gets a new record that supersedes the old one.

## Consequences

- A maintainer can learn why something is pinned or refused without reading history.
- Comments in code point to a number (`.github/dependabot.yml` points to [ADR 0003](0003-runtime-and-package-manager.md)), so numbers must never be reused or renumbered.
- Writing a record costs a few minutes per significant change. Small choices do not need one.

## Alternatives considered

- Wiki or issues: separate from the code, not reviewed with it, and lost when the repository moves.
- Long comments in configuration files only: they explain a line, not a decision that spans several files.
