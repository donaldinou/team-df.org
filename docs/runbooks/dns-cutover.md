# Runbook: DNS cutover of team-df.org to Cloudflare

> **Warning. Read this before touching anything.**
>
> - This runbook is a checklist for a person. It runs nothing by itself, and nothing in the repository applies it.
> - Scope: **only the DNS zone `team-df.org`**. The OVH shared hosting plan that serves the old site also hosts many unrelated sites and must never be touched.
> - Hard constraint: **mail on `team-df.org` must keep working.** Every mail record is copied unchanged and stays DNS-only (grey cloud, never proxied).
> - DNSSEC is enabled today. Changing nameservers without following the DNSSEC order below makes validating resolvers reject the whole domain, mail included.
> - The OVH zone stays intact during the whole operation. Do not edit it and do not lower its TTLs. It is the rollback.

Facts below were read from OVH on 2026-12-29 (read-only). The registrar and the DNS host are both OVH, with nameservers `dns10.ovh.net` and `ns10.ovh.net`. The OVH e-mail service has 10 accounts and 11 redirections. Do not copy mailbox addresses into this repository: read the list in the OVH control panel when you need it.

## 1. The OVH zone as exported

```text
$TTL 86400
@ IN SOA dns10.ovh.net. tech.ovh.net. (2098544366 86400 3600 3600000 86400)
  IN NS dns10.ovh.net.
  IN NS ns10.ovh.net.
  IN MX 100 mxb.ovh.net.
  IN MX 1 mx3.ovh.net.
  IN MX 5 mx4.ovh.net.
  IN A 213.186.33.5
  600 IN TXT "v=spf1 include:mx.ovh.com ~all"
  60 IN TXT "4|www.team-df.org"
audio IN CNAME audio.ovh.net.
challenges IN A 213.186.33.4
ftp IN CNAME team-df.org.
ftp2 IN CNAME anonymous.ftp.ovh.net.
imp IN CNAME imp.ovh.net.
mail IN CNAME ns0.ovh.net.
ovhmo380906-selector1._domainkey IN CNAME ovhmo380906-selector1._domainkey.3291809.ns.dkim.mail.ovh.net.
ovhmo380906-selector2._domainkey IN CNAME ovhmo380906-selector2._domainkey.3291808.ns.dkim.mail.ovh.net.
pop3 IN CNAME ns0.ovh.net.
radio IN A 213.186.33.4
smtp IN CNAME ns0.ovh.net.
squirrel IN CNAME squirrel.ovh.net.
tournois IN A 213.186.33.4
www IN A 213.186.33.4
www.challenges IN A 213.186.33.4
www.radio IN A 213.186.33.4
www.tournois IN A 213.186.33.4
```

## 2. Disposition of every record

Each of the 26 records of the export appears once. `Keep` means: copy unchanged (same name, type, value and TTL) and set **DNS only**. TTLs are the zone default (86400) unless stated.

| #   | Name                               | Type  | Value                                                            | Disposition                                                                                     |
| --- | ---------------------------------- | ----- | ---------------------------------------------------------------- | ----------------------------------------------------------------------------------------------- |
| 1   | `team-df.org`                      | SOA   | `dns10.ovh.net. tech.ovh.net. ...`                               | Not copied. Cloudflare creates its own.                                                         |
| 2   | `team-df.org`                      | NS    | `dns10.ovh.net.`                                                 | Not copied. Replaced by the two Cloudflare nameservers.                                         |
| 3   | `team-df.org`                      | NS    | `ns10.ovh.net.`                                                  | Not copied. Replaced by the two Cloudflare nameservers.                                         |
| 4   | `team-df.org`                      | MX    | `100 mxb.ovh.net.`                                               | **Keep, DNS only.**                                                                             |
| 5   | `team-df.org`                      | MX    | `1 mx3.ovh.net.`                                                 | **Keep, DNS only.**                                                                             |
| 6   | `team-df.org`                      | MX    | `5 mx4.ovh.net.`                                                 | **Keep, DNS only.**                                                                             |
| 7   | `team-df.org`                      | A     | `213.186.33.5`                                                   | Not copied (old hosting). Replaced by the proxied placeholder record, see below.                |
| 8   | `team-df.org`                      | TXT   | `"v=spf1 include:mx.ovh.com ~all"` (TTL 600)                     | **Keep, DNS only.**                                                                             |
| 9   | `team-df.org`                      | TXT   | `"4\|www.team-df.org"` (TTL 60)                                  | Not copied. OVH-specific marker of the old hosting.                                             |
| 10  | `audio`                            | CNAME | `audio.ovh.net.`                                                 | Dropped by the owner's decision. Do not recreate.                                               |
| 11  | `challenges`                       | A     | `213.186.33.4`                                                   | Dropped by the owner's decision. Do not recreate.                                               |
| 12  | `ftp`                              | CNAME | `team-df.org.`                                                   | Dropped by the owner's decision (it also pointed at the apex). Do not recreate.                 |
| 13  | `ftp2`                             | CNAME | `anonymous.ftp.ovh.net.`                                         | **Keep, DNS only.**                                                                             |
| 14  | `imp`                              | CNAME | `imp.ovh.net.`                                                   | **Keep, DNS only.**                                                                             |
| 15  | `mail`                             | CNAME | `ns0.ovh.net.`                                                   | **Keep, DNS only.**                                                                             |
| 16  | `ovhmo380906-selector1._domainkey` | CNAME | `ovhmo380906-selector1._domainkey.3291809.ns.dkim.mail.ovh.net.` | **Keep, DNS only.** DKIM.                                                                       |
| 17  | `ovhmo380906-selector2._domainkey` | CNAME | `ovhmo380906-selector2._domainkey.3291808.ns.dkim.mail.ovh.net.` | **Keep, DNS only.** DKIM.                                                                       |
| 18  | `pop3`                             | CNAME | `ns0.ovh.net.`                                                   | **Keep, DNS only.**                                                                             |
| 19  | `radio`                            | A     | `213.186.33.4`                                                   | Dropped by the owner's decision. Do not recreate.                                               |
| 20  | `smtp`                             | CNAME | `ns0.ovh.net.`                                                   | **Keep, DNS only.**                                                                             |
| 21  | `squirrel`                         | CNAME | `squirrel.ovh.net.`                                              | **Keep, DNS only.**                                                                             |
| 22  | `tournois`                         | A     | `213.186.33.4`                                                   | Dropped by the owner's decision. Do not recreate.                                               |
| 23  | `www`                              | A     | `213.186.33.4`                                                   | Replaced: remove the imported record, then attach `www.team-df.org` as a Workers custom domain. |
| 24  | `www.challenges`                   | A     | `213.186.33.4`                                                   | Dropped by the owner's decision. Do not recreate.                                               |
| 25  | `www.radio`                        | A     | `213.186.33.4`                                                   | Dropped by the owner's decision. Do not recreate.                                               |
| 26  | `www.tournois`                     | A     | `213.186.33.4`                                                   | Dropped by the owner's decision. Do not recreate.                                               |

Records to **create** that were not in the export:

- `www`: created by Cloudflare when the Workers custom domain is attached (row 23).
- Apex `team-df.org`: a **proxied** `A` record with the placeholder address `192.0.2.0` (documentation range, never reached because the record is proxied; Cloudflare's own documentation for redirects from the apex uses `192.0.2.0`, or `100::` for `AAAA`). A proxied record is required so that Cloudflare can apply the redirect rule. Add the Single Redirect rule described in section 5.

The 12 **Keep** records (rows 4 to 6, 8, 13 to 18, 20 and 21) are 3 MX, 1 SPF, 2 DKIM CNAMEs and 6 hostname CNAMEs (`mail`, `pop3`, `smtp`, `imp`, `squirrel`, `ftp2`). With the apex placeholder and `www`, they are everything the final zone holds.

## 3. Prerequisites

- [ ] A Cloudflare account, the free plan is enough, and an API token for deployments ([cloudflare-deploy-setup.md](cloudflare-deploy-setup.md)). The deploy token needs the zone permission **Workers Routes: Write** for the custom domain.
- [ ] The Worker is deployed to `workers.dev` (staging and production) and verified: `https://team-df.<subdomain>.workers.dev/` answers 200 with the security headers and `X-Robots-Tag: noindex`.
- [ ] Access to the OVH control panel as the domain registrant, with permission to change nameservers and DNSSEC.
- [ ] A release prepared but **not published**: a pull request that enables the custom-domain route in `wrangler.jsonc` (uncomment the `routes` entry of `env.production`, `www.team-df.org`, `custom_domain: true`, as marked `ENABLE AT DNS CUTOVER`) and `yarn release:prepare x.y.z` output. Merge it, but publish the GitHub Release only when the runbook says so.
- [ ] A low-traffic window of a couple of hours, when you can send and receive test mail and when nobody is expecting an important message.
- [ ] The list of the 10 mail accounts and 11 redirections from the OVH control panel, in a private note (not in Git), and a second mailbox outside the domain for tests.
- [ ] `dig` (package `dnsutils` or `bind-utils`) and `delv`.
- [ ] The OVH zone is left untouched. Do not lower its TTLs: the existing ones (86400 s, SPF 600 s) are what keep resolvers consistent during the switch.

## 4. Prepare Cloudflare (changes nothing that is live)

1. Add `team-df.org` to Cloudflare (Add a domain, Free plan). Cloudflare shows two assigned nameservers: write them down, they are `<name>.ns.cloudflare.com`. The zone stays **Pending** and nothing changes for visitors or mail.
2. Import the zone ([Cloudflare: import and export records](https://developers.cloudflare.com/dns/manage-dns-records/how-to/import-and-export/)): DNS, Records, Import and Export, choose the OVH export from section 1 saved as a text file. Cloudflare needs fully qualified names with a trailing dot in record contents, which the export has. **Untick "Proxy imported DNS records"**. Cloudflare does not manage SOA and NS as ordinary records: ignore them if they are listed.
3. Clean up so that exactly the **Keep** rows remain: delete the records of rows 7, 9 to 12, 19, 22 to 26 if they were imported (`team-df.org A`, `4|www` TXT, `audio`, `challenges`, `ftp`, `radio`, `tournois`, `www`, and the three `www.*` names). Add the proxied apex placeholder (section 2). Do not add `www` yet.
4. Check the proxy status of **every** record: all mail records (MX, TXT, the two DKIM CNAMEs, `mail`, `pop3`, `smtp`, `imp`, `squirrel`, `ftp2`) must show **DNS only**. Only the apex placeholder is proxied.
5. Compare record by record (section 4.1). Do not go on while a mail record differs.
6. Redirect rule (Rules, Redirect Rules, Create rule; [Cloudflare: redirect from root to WWW](https://developers.cloudflare.com/rules/url-forwarding/examples/redirect-root-to-www/)). Wildcard pattern, request URL `http*://team-df.org/*`, target URL `https://www.team-df.org/${2}`, status **301**, **Preserve query string** enabled. It redirects HTTP and HTTPS in one step and keeps the path and the query. The rule is inactive for visitors until the zone is Active.
7. Settings to apply once the zone exists (they only take effect after activation): SSL/TLS, Edge Certificates, **Always Use HTTPS** on and **Minimum TLS Version 1.2**; **leave HSTS at the edge off**, because the `Strict-Transport-Security` header comes from `config/security-headers.ts` (see [ADR 0009](../adr/0009-security-headers-csp.md)). No other option is needed. Proxy status per record is as in step 4.

### 4.1 Record-by-record comparison against both nameserver sets

Cloudflare answers for its assigned nameservers even while the zone is Pending (if it does not, wait a few minutes after the import). Put the two Cloudflare nameservers into `CF_NS`. Save the names to check, one `name type` pair per line, in `checks.txt` (a scratch file outside the repository). An optional third field keeps only the answer lines that contain it. It is used once, on the apex `TXT`: OVH publishes two TXT records there, the SPF record and the OVH-only marker `4|www.team-df.org` (row 9) that is deliberately not copied, so the line is compared on the SPF record alone:

```text
team-df.org MX
team-df.org TXT v=spf1
ovhmo380906-selector1._domainkey.team-df.org CNAME
ovhmo380906-selector2._domainkey.team-df.org CNAME
mail.team-df.org CNAME
pop3.team-df.org CNAME
smtp.team-df.org CNAME
imp.team-df.org CNAME
squirrel.team-df.org CNAME
ftp2.team-df.org CNAME
team-df.org A
www.team-df.org A
audio.team-df.org CNAME
challenges.team-df.org A
ftp.team-df.org CNAME
radio.team-df.org A
tournois.team-df.org A
www.challenges.team-df.org A
www.radio.team-df.org A
www.tournois.team-df.org A
```

```sh
CF_NS="first.ns.cloudflare.com second.ns.cloudflare.com"   # the two names shown by Cloudflare
while read -r name type filter; do
  [ -n "$name" ] || continue
  ref=$(dig +norec +short "$name" "$type" @dns10.ovh.net | grep -F -- "$filter" | sort)
  for ns in ns10.ovh.net $CF_NS; do
    got=$(dig +norec +short "$name" "$type" @"$ns" | grep -F -- "$filter" | sort)
    if [ "$got" = "$ref" ]; then echo "same  $name $type @$ns"; else echo "DIFF  $name $type @$ns"; fi
  done
done < checks.txt
```

Expected result:

- Rows 1 to 10 of `checks.txt` (all the mail records, the apex `TXT` compared on its SPF record): `same` everywhere. **Any `DIFF` there blocks the switch**: fix the Cloudflare record. The marker `4|www.team-df.org` does not count: it is filtered out of that line, and a plain `dig +short TXT team-df.org @dns10.ovh.net` still shows both records at OVH.
- `team-df.org A` and `www.team-df.org A`: `DIFF` is expected (OVH answers the old address, Cloudflare answers its proxy addresses or nothing yet).
- The dropped names (`audio` to `www.tournois`): the OVH servers still answer, the Cloudflare servers must answer nothing. A `DIFF` is expected, and an answer from Cloudflare is a mistake to delete.

The loop compares values, not TTLs. To compare TTLs too, repeat with `dig +norec +noall +answer` and read the second column: 86400 for every kept record except the SPF record, which is 600.

## 5. Cutover window

Order matters. Do not skip a wait.

### 5.1 DNSSEC: disable at OVH and wait for the DS to expire

The registry (`.org`) holds a DS record for the OVH keys. Cloudflare will sign with different keys. If the nameservers change while the old DS is still cached, validating resolvers get `SERVFAIL` for the whole domain: web and **mail**.

1. In the OVH control panel for `team-df.org`, **disable DNSSEC**. OVH removes the DS record at the registry.
2. Confirm that the registry no longer publishes it, and read its TTL while it is still there:

   ```sh
   TLD_NS=$(dig +short NS org. | head -n 1)
   dig +norec DS team-df.org @"$TLD_NS"     # ANSWER section empty = removed; before removal the TTL column is the wait time
   ```

3. Wait for the **DS TTL** to expire, counted from the moment the registry stopped serving it, plus a safety margin (plan at least the full TTL, often 24 hours for `.org`). Confirm from several public resolvers that no DS is visible anymore:

   ```sh
   for r in 1.1.1.1 8.8.8.8 9.9.9.9; do echo "== $r"; dig +short DS team-df.org @"$r"; done
   ```

   Every resolver must return nothing. Check again with `dig +trace` if one still answers.

### 5.2 Switch the nameservers

1. In the OVH control panel, change the nameservers of `team-df.org` to the two Cloudflare nameservers. Remove `dns10.ovh.net` and `ns10.ovh.net` from the delegation.
2. Check the delegation at the registry: `dig +norec NS team-df.org @"$TLD_NS"`.
3. Wait until Cloudflare shows the zone as **Active** (it sends an e-mail and the dashboard changes). Resolvers that cached the old `NS` set (up to 24 hours) keep reading the OVH zone, which holds the same mail records, so mail keeps flowing on both sides during the transition. This is why section 4.1 is mandatory.
4. Apply the settings of section 4, step 7 if they were not accepted earlier.

### 5.3 Attach `www` and deploy

1. In Cloudflare DNS, make sure no `www` record exists (row 23 was removed in step 4.3). Remove it first: the custom domain creates its own record and is attached to a hostname that has none.
2. Publish the prepared GitHub Release. `deploy.yml` builds, deploys to staging, then waits for the approval of `production`. Approve it: `wrangler deploy --env production` attaches `www.team-df.org` and Cloudflare creates the record and the certificate.
3. Between step 1 and the end of the deployment `www` does not resolve for visitors on Cloudflare's servers. This short gap (minutes) is accepted and does not touch mail.
4. If you prefer, attach the domain by hand in the dashboard (Workers & Pages, the `team-df` Worker, Settings, Domains & Routes) and publish the release later.

### 5.4 Test mail right away

Do this as soon as the zone is Active, and again after section 5.5.

- [ ] DNS first: `dig +short MX team-df.org`, `dig +short TXT team-df.org`, and the two DKIM names return the values of rows 4 to 6, 8, 16 and 17, from `@1.1.1.1` and `@8.8.8.8`.
- [ ] **Receive**: from an outside mailbox, send a message to each of the 10 accounts and confirm it arrives. Tick the accounts one by one in your private note.
- [ ] **Send**: from at least one of the 10 accounts (preferably each one that matters), send a message to the outside mailbox. In the received message, open the full headers: the `Authentication-Results` line must show `spf=pass` and `dkim=pass` for `team-df.org`.
- [ ] **Redirections**: send a message to each of the 11 aliases and confirm it reaches its destination.
- [ ] **Hostnames** used by mail clients and webmail resolve: `for h in mail pop3 smtp imp squirrel ftp2; do dig +short CNAME "$h.team-df.org"; done`. Then connect to the service, for example `openssl s_client -connect pop3.team-df.org:995 -brief </dev/null` and `openssl s_client -starttls smtp -connect smtp.team-df.org:587 -brief </dev/null`. A certificate name that does not match `team-df.org` can be normal because the names are aliases of OVH hosts. What matters is that the connection is the same as before the switch.
- [ ] Open the OVH webmail through the `imp` or `squirrel` name if you used it before.

If a mail test fails, go to the rollback section before doing anything else.

### 5.5 Enable DNSSEC at Cloudflare and publish the DS at OVH

Only after the zone is Active and mail works.

1. Cloudflare, DNS, Settings, **Enable DNSSEC**. The dialog shows the DS values (key tag, algorithm 13 "ECDSA Curve P-256 with SHA-256", digest type 2, digest).
2. In the OVH control panel for the domain, add that **DS record** (domain with external nameservers: DS records). See [OVH's DNSSEC guide](https://help.ovhcloud.com/csm/en-dns-secure-domain-dnssec?id=kb_article_view&sysparm_article=KB0051637) and [Cloudflare's DNSSEC page](https://developers.cloudflare.com/dns/dnssec/).
3. Wait for the registry to publish it: `dig +norec DS team-df.org @"$TLD_NS"`.
4. Verify:

   ```sh
   dig +dnssec SOA team-df.org @1.1.1.1      # flags must include "ad"
   delv @1.1.1.1 team-df.org SOA             # must end with "; fully validated"
   delv @1.1.1.1 team-df.org MX              # mail records validate too
   ```

   Then run an online analyzer such as <https://dnsviz.net/> or <https://dnssec-analyzer.verisignlabs.com/> and expect no error. Repeat the mail tests of section 5.4.

Skipping or reordering section 5.1 and 5.5 is the one mistake that breaks the whole domain for validating resolvers, including mail delivery.

## 6. Rollback

The OVH zone is still intact, so going back means pointing the nameservers back. The DNSSEC order applies in reverse: the Cloudflare DS must disappear **before** the nameservers change.

1. If DNSSEC is enabled at Cloudflare: at OVH **remove the DS record** you added in 5.5. Keep zone signing enabled at Cloudflare for now.
2. Wait for the DS TTL to expire (check with `dig +norec DS team-df.org @"$TLD_NS"` and the public resolvers loop of 5.1). During this wait the domain may not validate: this is the slow part, so avoid rolling back after 5.5 unless you must.
3. In the OVH control panel, set the nameservers back to `dns10.ovh.net` and `ns10.ovh.net`.
4. Wait for the delegation to change and for the zone to answer from OVH (`dig +norec NS team-df.org @"$TLD_NS"`). The old records, the old site and the mail records are exactly as before.
5. Optionally re-enable DNSSEC at OVH, which publishes a new DS.
6. Run the mail tests of 5.4. Then disable DNSSEC and remove the zone at Cloudflare, or keep it Pending for another attempt.

If mail stops because of a validation failure (`SERVFAIL` on `dig MX team-df.org @1.1.1.1` while `dig +cd MX team-df.org @1.1.1.1` works), the quickest fix is to remove the DS at OVH. Sending servers retry for days, so mail is delayed rather than lost, but do not wait.

## 7. Post-cutover checks

- [ ] `https://www.team-df.org/` answers 200, and `https://www.team-df.org/en/` too. The certificate is valid.
- [ ] `curl -sI http://www.team-df.org/` redirects to `https://www.team-df.org/` (Always Use HTTPS).
- [ ] `curl -sI "https://team-df.org/en/?x=1"` answers 301 with `Location: https://www.team-df.org/en/?x=1` (path and query kept). The same over `http://`.
- [ ] `curl -sI https://www.team-df.org/` shows every header of `config/security-headers.ts`: `Content-Security-Policy`, `Strict-Transport-Security: max-age=86400`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`, `Cross-Origin-Resource-Policy`, `X-Frame-Options`, and **no** `X-Robots-Tag: noindex` on production.
- [ ] `/robots.txt`, `/llms.txt`, `/sitemap-index.xml` and `/.well-known/security.txt` answer 200. `security.txt` has an `Expires` date in the future.
- [ ] HSTS ramp-up. The site starts at `max-age=86400` (1 day), with no `includeSubDomains` and no `preload`. Raise it through a normal release (change `HSTS` in `config/security-headers.ts`) after each step stays stable: 1 week (`604800`), 1 month (`2592000`), 6 months (`15552000`). Never add `includeSubDomains` while mail hostnames (`mail`, `imp`, `squirrel`...) are served by OVH, and do not preload.
- [ ] Search Console: add the **Domain property** `team-df.org` (verification uses a `TXT` record: add it in Cloudflare DNS as DNS only, next to the SPF record, without editing the SPF value), then submit `https://www.team-df.org/sitemap-index.xml`. Optional: Bing Webmaster Tools (it can import the site from Search Console).
- [ ] Run `yarn links:external` on a fresh build, and the mail tests once more the next day.

## 8. Later, NOT part of the cutover

Do these separately, after the site and mail have been stable for a while.

- **OVH-recommended mail records.** OVH now recommends `mx1.mail.ovh.net`, `mx2.mail.ovh.net` and `mx3.mail.ovh.net` as MX, plus `autodiscover`, `autoconfig` and SRV records for mail clients. None exists today. Take the exact values from the OVH control panel (the recommended DNS records of the e-mail service), change them one at a time, and run the mail tests after each.
- **DMARC.** There is no `_dmarc` record. Add one in monitoring mode (`p=none`) with a reporting address chosen by the owner, read the reports, then tighten. SPF and DKIM already exist.
- **Staging custom domain.** `staging.team-df.org` as a custom domain of the staging Worker, restricted with Cloudflare Access. The host rule for `X-Robots-Tag: noindex` on that host already exists in `dist/_headers`.
