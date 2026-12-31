# Product

Team [*DF*] 2.x: static, bilingual website of a gaming clan. The tag is written `[*DF*]` with the asterisks. DF first meant "Disney Family", later "Duck Family". The clan played Counter-Strike 1.6, is now dormant (since 2009) and stays a group of friends.

- **Stack**: Astro 7 static output, TypeScript strict, Tailwind v4 (CSS-first). No database, no server code, no accounts.
- **Languages**: French is the default at `/`, English is under `/en/`. Every text exists in both.
- **Hosting**: Cloudflare Workers Static Assets (staging and production from one build). The preview and tests use an unprivileged nginx container. The domain `team-df.org` is still at OVH: moving DNS is a manual runbook (`docs/runbooks/dns-cutover.md`) and mail must keep working.
- **Branches**: `2.x` is current (pull requests target it). `1.x` and the tag `v1.7.7` hold the archived 1.x site. Do not port its code.
- **Phase**: content. Tooling, quality gates, security headers, CI/CD and docs exist, and so do the real content (slogan, 17 members, quotes, statistics, timeline, legal notice) and the design (palette `dune`, logo, 17 duck illustrations, Lilita One and Atkinson Hyperlegible). Content comes from the owner: never invent it. Four pages per language: home, team, history, legal notice.
- **PROVISIONAL**: only `ALTERNATE_NAMES` (structured-data alternate names) in `config/site.ts`.
- **DRAFT(<id>)**: anything we drafted that the owner has not validated (texts, fonts, slugs, effects, legal notice, redirect plan). A code comment with an id, and a row in the review document; JSON content files are listed there by path. Remove the marker when the owner decides.
- **Owner**: anonymous. No personal name and no e-mail in any file, except the public contact address, which lives split in two parts in `config/site.ts` and never appears joined in the built site. Private vulnerability reporting on GitHub is the channel for security.
