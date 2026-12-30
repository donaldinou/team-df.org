# Runbook: Cloudflare token and GitHub environments

Owner checklist for the deployment pipeline of [`deploy.yml`](../../.github/workflows/deploy.yml). This runbook only describes settings. Nothing in the repository applies them, and a person has to do each step in the GitHub and Cloudflare dashboards.

The deploy jobs print "Cloudflare credentials missing" and stop when `CLOUDFLARE_API_TOKEN` or `CLOUDFLARE_ACCOUNT_ID` is empty. `ci.yml` never needs them.

## 1. GitHub environments

In the repository, under Settings, Environments:

1. Create `staging`. No reviewer is needed.
2. Create `production`. Add **required reviewers** (the person who approves a release).
3. On **both** environments, set Deployment branches and tags to **Selected branches and tags** and add one **tag** rule: `v*`. Do this before the first release. `deploy.yml` already refuses a tag that is not `vX.Y.Z` (or `vX.Y.Z-rc.1` on a release flagged as a prerelease) or that differs from the `package.json` version, but only this rule stops a run from any other ref from using the Cloudflare secrets, and staging has no reviewer to catch it.

Secrets are set per environment, not at repository level, so a staging job can never read the production token.

## 2. Cloudflare account ID

The 32-character hexadecimal ID of the account that hosts the Workers. Find it as described in [Find account and zone IDs](https://developers.cloudflare.com/fundamentals/account/find-account-and-zone-ids/). It is not secret, but store it as the secret `CLOUDFLARE_ACCOUNT_ID` of both environments, as the workflow expects.

## 3. API token

Create an **Account API token** (Cloudflare dashboard, Account API tokens, Create Token), as in [Cloudflare's GitHub Actions guide](https://developers.cloudflare.com/workers/ci-cd/external-cicd/github-actions/):

1. Under Permission policies choose the **Edit Cloudflare Workers** template.
2. Restrict the account resources to the one account that hosts the site. Restrict the zone resources to `team-df.org` once that zone is on Cloudflare (see the [DNS cutover](dns-cutover.md)).
3. Name it for what it does, for example `team-df.org GitHub Actions staging`, and create one token per environment.

According to Cloudflare's [API token templates](https://developers.cloudflare.com/fundamentals/api/reference/template/) page (checked on 2026-12-30), the template grants:

| Resource | Permission         | Level |
| -------- | ------------------ | ----- |
| Account  | Workers Scripts    | Write |
| Account  | Workers KV Storage | Write |
| Account  | Workers R2 Storage | Write |
| Account  | Workers Tail       | Read  |
| Account  | Account Settings   | Read  |
| Zone     | Workers Routes     | Write |
| User     | User Details       | Read  |
| User     | User Memberships   | Read  |

The site is a Worker with static assets only and uses no KV or R2, so the narrowest working token is probably Account: Workers Scripts Write and Account Settings Read, plus Zone: Workers Routes Write for the custom domain at cutover. That reduced set was **not tested** here. Start from the template, then narrow it and run a staging deployment to confirm. If attaching the custom domain at cutover is refused for a permission reason, read the error: it names the missing permission.

Copy the token value once, paste it into the secret `CLOUDFLARE_API_TOKEN` of the matching environment, and never put it in a file, an issue or a log. Rotate it by creating a new token and deleting the old one.

## 4. Check

1. Publish a GitHub prerelease (tick "Set as a pre-release") with a tag such as `v2.0.0-rc.1`. The part before the dash must equal the version in `package.json` (run `yarn release:prepare` first for a later version), or the tag check of `deploy.yml` stops the run. `deploy.yml` builds, deploys to `staging` and stops. `release.yml` only accepts `vX.Y.Z` tags, so its run on a prerelease tag fails by design: ignore it.
2. Open the `workers.dev` URL printed by the job. `scripts/post-deploy-check.sh` already checks HTTP 200, the security headers and `/.well-known/security.txt`.
3. Confirm the response carries `X-Robots-Tag: noindex` (host rule for `workers.dev`).
4. Publish a normal release to see the `production` job wait for approval.

Staging and production are the same artifact: only the host rules of `dist/_headers` differ.
