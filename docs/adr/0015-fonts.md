# ADR 0015: Fonts

- Status: Accepted
- Date: 2026-12-31

## Context

The foundation shipped Inter Variable as a provisional font. The content phase needs a face that goes with a thick-outline cartoon mascot and a Counter-Strike mood, stays legible (WCAG 2.2 AA), loads fast (font budget 59,000 bytes in `lighthouserc.json`) and respects the CSP: no third-party font host, no inline style ([ADR 0009](0009-security-headers-csp.md)).

## Decision

- **Display**: Lilita One (`@fontsource/lilita-one` 6.0.0, one weight, SIL OFL-1.1) for headings, statistic figures and buttons. **Body**: Atkinson Hyperlegible (`@fontsource/atkinson-hyperlegible` 6.0.0, weights 400 and 700, SIL OFL-1.1), drawn for legibility. Version 6.0.1 of the second package was younger than 24 hours when it was installed, so the Yarn age gate selected 6.0.0.
- Both are self-hosted woff2 files imported by `src/styles/fonts.css`. Only the `latin` and `latin-ext` subsets are shipped, with the `unicode-range` copied from the fontsource CSS. `font-display: swap`. Only the two `latin` 400 files are preloaded in `src/layouts/BaseLayout.astro`.
- A metric-adjusted fallback `@font-face` per family (Arial based, `size-adjust`, `ascent-override`, `descent-override` computed with `@capsizecss/metrics`) limits layout shift while the font loads.
- `--font-sans` and `--font-display` in `src/styles/tokens.css` name the stacks. `src/styles/base.css` applies the display face to `h1` to `h3` with `font-weight: 400` and `font-synthesis-weight: none`, because Lilita One has no bold.
- `config/licenses.json` carries one documented exception per package (the OFL is not in the allow list), replacing the Inter exception. `@fontsource-variable/inter` is removed.
- Shipped size: 62,736 bytes of woff2 (Lilita One 10,388 + 1,328, Atkinson 400 16,580 + 8,696, Atkinson 700 16,968 + 8,776), 26,968 bytes preloaded. A Lighthouse run measured 47,137 bytes transferred on the heaviest page.
- The choice is flagged `DRAFT(C-01)` in `src/styles/fonts.css`. The owner may replace it: it touches `fonts.css`, `tokens.css`, the two preloads and `config/licenses.json`.

## Consequences

- Headings render in a heavy rounded face that matches the mascot. Bold text uses Atkinson 700, which is not preloaded and can swap late.
- Two OFL packages replace one. Their license texts ship with the packages. The font that draws the Open Graph card has its own license file in `design/brand/fonts/` ([ADR 0017](0017-mascot-and-brand-assets.md)).
- Lilita One has one weight and a limited character set: emphasis in headings must come from size or colour.

## Alternatives considered

- Fredoka and Nunito: rounder and softer, less punch.
- Bungee and Inter: signage look and keeps Inter, but Bungee is wide and tiring on long headings.
- Black Ops One for small labels only (stencil, Counter-Strike): a mood piece, kept as an option, not a base font.
- A system font stack: no download, but no identity and uneven rendering across devices.
