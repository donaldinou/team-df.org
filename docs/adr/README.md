# Architecture decision records

Each record states one decision, why it was taken and what it costs. Records are written from what was built and are not edited afterwards, except for the status line and a dated `Update` paragraph at the end. To change a decision, add a new record that supersedes the old one and update the old status to `Superseded by NNNN`.

## Index

| ADR                                            | Title                                       |
| ---------------------------------------------- | ------------------------------------------- |
| [0001](0001-record-architecture-decisions.md)  | Record architecture decisions               |
| [0002](0002-static-stack.md)                   | Static stack                                |
| [0003](0003-runtime-and-package-manager.md)    | Runtime and package manager pins            |
| [0004](0004-quality-gates.md)                  | Quality gates and tools in containers       |
| [0005](0005-git-workflow.md)                   | Git workflow                                |
| [0006](0006-changelog-and-releases.md)         | Changelog and releases                      |
| [0007](0007-test-strategy.md)                  | Test strategy                               |
| [0008](0008-docker-and-preview.md)             | Docker and preview                          |
| [0009](0009-security-headers-csp.md)           | Security headers and CSP                    |
| [0010](0010-hosting-cloudflare-workers.md)     | Hosting on Cloudflare Workers Static Assets |
| [0011](0011-ci-cd-and-supply-chain.md)         | CI/CD and supply chain                      |
| [0012](0012-seo-geo.md)                        | SEO and GEO                                 |
| [0013](0013-i18n-preferences-accessibility.md) | i18n, preferences and accessibility         |
| [0014](0014-content-data-layer.md)             | Content data layer                          |
| [0015](0015-fonts.md)                          | Fonts                                       |
| [0016](0016-animation-approach.md)             | Animation approach                          |
| [0017](0017-mascot-and-brand-assets.md)        | Mascot and brand-asset pipeline             |
| [0018](0018-page-registry-and-slugs.md)        | Per-language slugs and the page registry    |
| [0019](0019-old-url-redirects.md)              | Old-URL redirect approach                   |

## Template

Copy this into `NNNN-short-title.md` (next free number, lower-case words joined by hyphens).

```markdown
# ADR NNNN: Title

- Status: Proposed | Accepted | Superseded by NNNN
- Date: YYYY-MM-DD

## Context

What problem, what constraints, what was known at the time.

## Decision

What was decided, with versions, commands and file names.

## Consequences

What gets easier, what gets harder, what to watch.

## Alternatives considered

What else was possible and why it was not chosen.
```
