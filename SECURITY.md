# Security policy

## Supported versions

| Version | Supported                                                                               |
| ------- | --------------------------------------------------------------------------------------- |
| 2.x     | Yes. This is the current line: a static website and its build pipeline.                 |
| 1.x     | No. The Nuked-Klan PHP site is retired and no longer deployed. Its history is archived. |

## Reporting a vulnerability

Use GitHub private vulnerability reporting:

<https://github.com/donaldinou/team-df.org/security/advisories/new>

This is the only contact channel. Please do not open a public issue or pull request for a vulnerability, and do not post details in public before it is fixed.

Include, when you can:

- what is affected (a page, a header, a workflow, a dependency) and the version or commit;
- the steps to reproduce, or a proof of concept;
- the impact you see (for example script execution, information exposure, a way to deploy unreviewed content);
- any fix or mitigation you suggest.

Do not include real secrets or personal data in the report.

## What to expect

This is a volunteer-run project for a dormant group of friends. There is no team on call and no service-level agreement.

- The report is read when a maintainer next has time, usually within a few days and sometimes longer.
- Valid reports are fixed as soon as practical. A fix is released through the normal release flow (see the [README](README.md)).
- The reporter is kept informed in the private advisory and is credited in the advisory when they wish.

## Scope

In scope: the static website served at `https://www.team-df.org` and the other hosts of the same build, the security headers and robots/`security.txt` files, the build and deployment pipeline (GitHub Actions workflows, Docker images, Wrangler configuration), and the project dependencies.

Out of scope:

- vulnerabilities of the OVH or Cloudflare platforms, DNS or e-mail services: report them to the provider;
- third-party services linked from the site;
- findings that need a compromised device, social engineering or physical access;
- missing headers that the project chose on purpose (see [ADR 0009](docs/adr/0009-security-headers-csp.md)), such as HSTS `preload` or `includeSubDomains` while the ramp-up is running;
- automated scanner output with no demonstrated impact.

## Disclosure

Coordinated disclosure: the advisory is published once a fix is released. If no fix is possible, the maintainer and the reporter agree on a disclosure date in the private advisory.

## security.txt

The same contact is published at [`/.well-known/security.txt`](https://www.team-df.org/.well-known/security.txt) (RFC 9116). The file is regenerated at every build and expires 364 days after it, so a release is made at least once a year.
