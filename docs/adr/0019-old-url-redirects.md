# ADR 0019: Old-URL redirect approach

- Status: Proposed
- Date: 2026-12-31

## Context

The 1.x site, a Nuked-Klan portal, built every page from `index.php?file=<Module>&page=...&op=...`. After the DNS cutover those URLs answer 404 on the new site. The owner may want old links to land somewhere useful, but nothing is known about which URLs are indexed, and the old content database no longer exists. The Free plan of Cloudflare allows 10 Single Redirect rules per zone, and the `_redirects` file of Workers Static Assets cannot match a query string.

## Decision

Proposal only. Nothing is applied and no code ships. [The runbook](../runbooks/old-urls-redirects.md) describes:

- four Single Redirect rules (static target, query string dropped) that read the `file` value with `http.request.uri.args`: team and member modules to `/team/`, archive, calendar, gallery, tournament and intro to `/histoire/`, every other module and the bare entry scripts to `/`. The 40 modules come from `git ls-tree --name-only f5e146e modules/`, never from a working copy;
- a test plan for a person, run with status `302` first and `301` after;
- the apex-to-`www` rule of [the DNS runbook](../runbooks/dns-cutover.md) stays first, so the zone uses five of ten rules.

Indexed URLs were not guessed. The mapping is a draft (`DRAFT(C-10)`), and the owner decides whether the redirects happen at all. The status changes to Accepted when the rules are applied.

## Consequences

- The repository stays free of server code ([ADR 0002](0002-static-stack.md)) and of redirect configuration. A person applies the rules in the Cloudflare dashboard and can remove them in seconds.
- Deep links to one match, news item or forum thread fall back to the page of their module group.
- The rules need the hostname to be proxied by Cloudflare. The expressions were written from the documentation and not run against a live zone: the runbook asks for the Rules simulator and the test plan before the switch to `301`.

## Alternatives considered

- A `_redirects` file: query parameters are not supported, so every old URL (they share `/index.php`) would land on one target.
- A small Worker with `assets.run_worker_first` set to the old entry paths and a lookup table: unlimited rules and unit tests, but it adds server code, a `main` entry and Worker requests to a static site. Described in the runbook, not built.
- Bulk Redirects: a list of exact source URLs, and the old URLs are not known.
- No redirects: acceptable if nobody links the old site, at the cost of 404 pages for those who do.
