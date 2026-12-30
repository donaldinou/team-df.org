# Product

Team [*DF*] 2.x: static, bilingual website of a gaming clan. The tag is written `[*DF*]` with the asterisks. DF first meant "Disney Family", later "Duck Family". The clan played Counter-Strike 1.6, is now dormant (since 2009) and stays a group of friends.

- **Stack**: Astro 7 static output, TypeScript strict, Tailwind v4 (CSS-first). No database, no server code, no accounts.
- **Languages**: French is the default at `/`, English is under `/en/`. Every text exists in both.
- **Hosting**: Cloudflare Workers Static Assets (staging and production from one build). The preview and tests use an unprivileged nginx container. The domain `team-df.org` is still at OVH: moving DNS is a manual runbook (`docs/runbooks/dns-cutover.md`) and mail must keep working.
- **Branches**: `2.x` is current (pull requests target it). `1.x` and the tag `v1.7.7` hold the archived 1.x site. Do not port its code.
- **Phase**: foundation. Tooling, quality gates, security headers, CI/CD and docs exist. Real content (slogan, members, quotes, statistics, timeline) and the final design are not written. Content comes from the owner: never invent it.
- **PROVISIONAL**: palette values, Inter Variable font, `favicon.svg`, `og-default.png`, structured-data alternate names (`ALTERNATE_NAMES`), descriptions, navigation labels, Lighthouse budgets, visual baselines. Sample data is flagged `fixture: true`.
- **Owner**: anonymous. No personal name or e-mail in any file. The only contact channel is GitHub private vulnerability reporting.
