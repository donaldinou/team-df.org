# Runbook: redirects for the old Nuked-Klan URLs (PROPOSAL)

> **Status: PROPOSAL. Nothing in this document is applied.**
>
> - No rule, Worker or `_redirects` file exists for these URLs. The repository does not build or ship any redirect for them.
> - The owner decides. Every mapping below is a draft, marked `DRAFT(C-10)`, and is listed in the review document the owner receives.
> - Scope: only the zone `team-df.org`, and only after the DNS cutover of [dns-cutover.md](dns-cutover.md). Mail records are never touched.
> - **Indexed URLs were not guessed.** No search engine, archive or log was queried. The rules below follow the way the old software built its URLs, read from the source code of the archived 1.x site, and nothing else. If real indexed URLs matter, take them from Google Search Console or from old access logs and check them against the test plan in section 7.

## 1. What the old site looked like

The 1.x site (tag `v1.7.7`, commit `f5e146e`) ran the PHP portal Nuked-Klan. One entry script, `index.php`, chose a module from the query string. The relevant lines of `index.php` and `nuked.php` (read with `git show f5e146e:index.php`):

- `file=<Module>` selects the directory `modules/<Module>/`. Without `file`, the module named by the site setting `index_site` was shown (the news).
- `page=<name>` selects a script in that module (default `index`). `op=<action>` selects a function in that script. `nuked_nude=<name>` served a bare page without the theme (pop-ups, feeds).
- Module names are case-sensitive directory names, for example `index.php?file=Team`, `index.php?file=Wars&page=details&war_id=12`.
- A module that does not exist answers with the `404` module.

So the stable part of every old URL is `file=<Module>`. The rest of the query string (`page`, `op`, identifiers) points into a database that no longer exists, so no precise target exists on the new site.

### Module list

The list comes from git objects only, never from a working copy:

```sh
git ls-tree --name-only f5e146e modules/
```

It holds 41 entries: 40 module directories and `modules/index.html` (a blank page that blocks directory listing). The 40 modules are `404`, `Admin`, `Archives`, `Calendar`, `Comment`, `Cotisation`, `Defy`, `Download`, `Fiche`, `Forum`, `Gallery`, `Guestbook`, `Intro`, `Irc`, `Links`, `Members`, `News`, `Nitromatchs`, `Page`, `PlayersCfg`, `Recruit`, `Roster`, `Search`, `Sections`, `Server`, `Stats`, `Strats`, `Suggest`, `Survey`, `Team`, `Teamspeak`, `Textbox`, `Tournament`, `User`, `Userbox`, `Vote`, `Wars`, `WarsStats`, `X-tra_partner` and `Xterne_Upload`.

## 2. What the new site offers

The new site has four pages per language and no database. French paths are the default, English ones sit under `/en/` (`PAGE_SLUGS` in `config/site.ts`):

| Page         | French path          | English path        | Content                                              |
| ------------ | -------------------- | ------------------- | ---------------------------------------------------- |
| Home         | `/`                  | `/en/`              | Presentation, cult quotes, final statistics, Discord |
| Team         | `/team/`             | `/en/team/`         | The 17 members by category                           |
| History      | `/histoire/`         | `/en/history/`      | Origin of the name and the timeline                  |
| Legal notice | `/mentions-legales/` | `/en/legal-notice/` | Editor, host, contact                                |

The old site was French. The proposal redirects to the French pages only. A visitor can switch language from there. The slugs depend on decision `C-02`: if `PAGE_SLUGS` changes, change the targets below as well.

## 3. Why `_redirects` is not enough

Workers Static Assets read a `_redirects` file placed in the asset directory. Its format is `[source] [destination] [code]` and the source is a file path. The Cloudflare table of advanced redirects lists **Query Parameters as not supported** (the example `/shop id=:id /blog/:id 301` is marked unsupported). A source such as `/index.php?file=Team` is never matched, and all the old pages share one path (`/index.php` or `/`), so a path rule cannot tell them apart. A `_redirects` rule on `/index.php` could only send every old page to a single target.

Other limits of the file, for the record: 2,000 static and 100 dynamic redirects, 1,000 characters per rule; it does not apply to responses served by Worker code.

Sources (read on 2026-12-31):

- https://developers.cloudflare.com/workers/static-assets/redirects/
- https://developers.cloudflare.com/workers/platform/limits/ (section "Static Assets")

## 4. Proposal: Single Redirects in the dashboard

Single Redirects are evaluated at the Cloudflare edge before the Worker, and they can read the query string. They need a **proxied** hostname: `www.team-df.org` is proxied when it is attached as a Workers custom domain, as [dns-cutover.md](dns-cutover.md) does.

Facts from the documentation (read on 2026-12-31):

- Free plan: **10 Single Redirect rules per zone**, wildcard support, **no regular expressions** (they need Business). https://developers.cloudflare.com/rules/url-forwarding/ (section "Availability").
- The first matching rule wins, so specific rules go above general ones. https://developers.cloudflare.com/rules/url-forwarding/single-redirects/create-dashboard/
- A wildcard pattern is matched against the **full URL including the query string**, and a request URL that does not end in `*` does not match a URL that has a query string. That is why the rules below use a **custom filter expression** on the path and on `http.request.uri.args` instead of a wildcard pattern. https://developers.cloudflare.com/rules/url-forwarding/single-redirects/settings/ (section "Query strings in wildcard patterns")
- `http.request.uri.args` is a map of arrays, read with `any(http.request.uri.args["file"][*] in {...})`; `http.request.uri.args.names` lists the argument names. Values are not decoded and keep their case. https://developers.cloudflare.com/ruleset-engine/rules-language/fields/reference/http.request.uri.args/ and https://developers.cloudflare.com/ruleset-engine/rules-language/values/
- A static URL redirect with **Preserve query string** disabled drops the old query string, which is what we want: it would mean nothing on the new site. https://developers.cloudflare.com/rules/url-forwarding/single-redirects/settings/ (section "Static URL redirect")
- Browsers cache `301` and `308`, and Cloudflare adds no `Cache-Control` to redirects: test with `302` first, then switch to `301`. Same page as above.
- The Rules simulator tells whether a rule fires for a URL. https://developers.cloudflare.com/rules/simulator/

### Rule budget

| Rule                                      | Count |
| ----------------------------------------- | ----- |
| Apex to `www` (already in dns-cutover.md) | 1     |
| Old URLs (this proposal)                  | 4     |
| **Total on the zone**                     | **5** |
| Free plan limit                           | 10    |

Four rules stay well under the limit, with room for a fifth rule if a real indexed URL needs its own target. The apex rule of [dns-cutover.md](dns-cutover.md) must stay **first** in the list: it sends `team-df.org` to `www.team-df.org` and keeps the query string, then the rules below see the request on `www`.

### The four rules

Create them with **Create rule**, **Redirect Rule**, **Custom filter expression**, then **Edit expression** to paste the text. Type **Static**, status **302** while testing, then **301**. **Preserve query string** stays off. Put them in this order, after the apex rule.

Rule 1, `old-nk-team`: members and rosters go to the Team page.

```txt
http.host eq "www.team-df.org"
and http.request.uri.path in {"/" "/index.php"}
and any(http.request.uri.args["file"][*] in {"Team" "Members" "Roster" "Fiche" "PlayersCfg"})
```

Target URL: `https://www.team-df.org/team/`

Rule 2, `old-nk-history`: the places that kept the past go to the History page.

```txt
http.host eq "www.team-df.org"
and http.request.uri.path in {"/" "/index.php"}
and any(http.request.uri.args["file"][*] in {"Archives" "Calendar" "Gallery" "Tournament" "Intro"})
```

Target URL: `https://www.team-df.org/histoire/`

Rule 3, `old-nk-other-modules`: every other module goes to the home page. It must stay below rules 1 and 2. It matches any request whose query string has a `file` argument, so the modules that do not exist anymore end on a page that works.

```txt
http.host eq "www.team-df.org"
and http.request.uri.path in {"/" "/index.php"}
and any(http.request.uri.args.names[*] == "file")
```

Target URL: `https://www.team-df.org/`

The target has no query string, so the new home page (`/`, no `file` argument) does not match the rule and there is no loop.

Rule 4, `old-nk-entry-scripts`: the entry scripts of the old site that carried no `file` argument.

```txt
http.host eq "www.team-df.org"
and http.request.uri.path in {"/index.php" "/intro.php" "/index_.html"}
```

Target URL: `https://www.team-df.org/`

`/index.php` and `/intro.php` existed at the top of the 1.x tree (`git ls-tree --name-only f5e146e`), as did `index_.html`. The rule also fires when these paths carry a query string without a `file` argument. Requests with a `file` argument are taken by rules 1 to 3 first.

### Mapping of the 40 modules

The mapping is a draft. Reasons are the only content: nothing is known about what visitors were looking for.

| Module                                                                                                              | Target       | Rule | Reason                                                                |
| ------------------------------------------------------------------------------------------------------------------- | ------------ | ---- | --------------------------------------------------------------------- |
| `Team`, `Members`, `Roster`, `Fiche`, `PlayersCfg`                                                                  | `/team/`     | 1    | The pages listed the players and their profiles.                      |
| `Archives`, `Calendar`, `Gallery`, `Tournament`, `Intro`                                                            | `/histoire/` | 2    | Past news, events, pictures, LAN tournaments, introduction.           |
| `News`, `Wars`, `WarsStats`, `Nitromatchs`, `Defy`, `Stats`, `Strats`                                               | `/`          | 3    | The final match statistics and the presentation are on the home page. |
| `Forum`, `Guestbook`, `Comment`, `Suggest`, `Survey`, `Vote`, `Textbox`, `Irc`, `Teamspeak`, `Server`, `Cotisation` | `/`          | 3    | Interactive features that ended. The home page links to Discord.      |
| `Recruit`, `Download`, `Links`, `X-tra_partner`, `Xterne_Upload`, `Search`, `Sections`, `Page`                      | `/`          | 3    | No equivalent on the new site.                                        |
| `Admin`, `User`, `Userbox`, `404`                                                                                   | `/`          | 3    | Login and error pages of the old portal.                              |

That is 5 + 5 + 7 + 11 + 8 + 4 = 40 modules. Rule 3 also covers any module name not in the list.

### What is not redirected

- Files under the old `upload/`, `images/`, `themes/`, `css/`, `js/` and `rss/` paths, and the `modules/` paths themselves. The new site has no such files. Visitors reach the generic 404 page (`dist/404.html`). A rule for `rss/` would be a guess.
- Deep links to one match, one news item or one forum thread. They fall back to the page of their module group.
- Any English visitor target. The old site had no English paths.

## 5. Alternative: a small Worker (described, not built)

If the rule limit or the expression language becomes a constraint, a Worker script can do the same job:

1. Add `main` and an `ASSETS` binding to `wrangler.jsonc` and set `assets.run_worker_first` to an array of route patterns. The array form runs the Worker first only for the listed routes and serves everything else as static assets. https://developers.cloudflare.com/workers/static-assets/binding/ (section `run_worker_first`, read on 2026-12-31).
2. In the script, read `new URL(request.url).searchParams.get('file')`, look the value up in a plain object (module name to path) and answer `Response.redirect(target, 301)`. Any other request goes to `env.ASSETS.fetch(request)`.
3. Unit test the lookup in `src/lib` like the other pure logic.

Trade-offs: the logic lives in the repository and under test, and the rule count is unlimited. It also adds server code to a site that has none ([ADR 0002](../adr/0002-static-stack.md)), a `main` entry to the deploy, and Worker requests that count against the Workers quota. The dashboard rules are the smaller change, so they are the proposal. See [ADR 0019](../adr/0019-old-url-redirects.md).

## 6. Procedure (for a person, after the DNS cutover)

1. Finish [dns-cutover.md](dns-cutover.md) and confirm that `https://www.team-df.org/` serves the new site.
2. In Cloudflare, Rules, Redirect Rules, create rules 1 to 4 in this order, below the apex rule, with status **302**. Check each expression with the Rules simulator.
3. Run the tests of section 7.
4. Change the four rules to **301**, then run the tests again.
5. To undo, disable or delete the four rules. Nothing else depends on them.

## 7. Test plan

These commands only read. Each `curl` must show the status and the `location` header of the expected result.

```sh
H=https://www.team-df.org
for q in 'file=Team' 'file=Members&page=index' 'file=Roster'; do
  echo "== $q (expect 30x to /team/)"; curl -sI "$H/index.php?$q" | grep -i -E '^(HTTP|location)'
done
for q in 'file=Calendar' 'file=Gallery&op=view' 'file=Archives'; do
  echo "== $q (expect 30x to /histoire/)"; curl -sI "$H/index.php?$q" | grep -i -E '^(HTTP|location)'
done
for q in 'file=News' 'file=Wars&page=details&war_id=1' 'file=Forum' 'file=Download' 'file=Recruit' 'file=Unknown'; do
  echo "== $q (expect 30x to /)"; curl -sI "$H/?$q" | grep -i -E '^(HTTP|location)'
done
echo "== apex (expect 301 to www, query kept)"; curl -sI 'https://team-df.org/index.php?file=Team' | grep -i -E '^(HTTP|location)'
echo "== entry script (expect 30x to /)"; curl -sI "$H/index.php" | grep -i -E '^(HTTP|location)'
```

Then check by hand:

- [ ] Each `location` header is an absolute `https://www.team-df.org/...` URL with **no query string**.
- [ ] `curl -sI https://www.team-df.org/` answers `200` (the new home page is not redirected) and so do `/team/`, `/histoire/`, `/en/` and `/en/team/`.
- [ ] `curl -sI "$H/index.php?x=1"` is redirected by rule 4 only (no `file` argument, so rules 1 to 3 do not match), and `curl -sI "$H/?x=1"` is not redirected at all.
- [ ] No redirect loop: `curl -sIL --max-redirs 5 "$H/?file=News"` ends on a `200` after one hop.
- [ ] A path that was never redirected (`/upload/anything.jpg`) answers `404` with the site's 404 page and the security headers.
- [ ] In a browser, open `https://www.team-df.org/index.php?file=Team` and confirm that the Team page opens and the address bar shows `/team/`.
- [ ] Mail still works (send and receive one message): redirect rules touch only HTTP.

## 8. Open points for the owner

- Do you want the redirects at all? Without them old links end on the 404 page.
- Are the groups right (for example Gallery and Calendar to the History page)? Moving a module from one rule to another is a one-line edit of the set in the expression.
- Real indexed URLs: take them from Google Search Console or old logs if you have them, and add them to the test plan before the `301` switch.
