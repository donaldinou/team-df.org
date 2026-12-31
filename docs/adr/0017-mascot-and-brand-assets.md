# ADR 0017: Mascot and brand-asset pipeline

- Status: Accepted
- Date: 2026-12-31

## Context

The owner validated a logo (a `d` and an `F` joined by their bar, on a yellow badge), a duck mascot dressed per member (17 illustrations) and the colour palette `dune` (sand with a duck yellow accent). The mascot must follow the light and dark themes, the CSP forbids a `<style>` element and inline styles ([ADR 0009](0009-security-headers-csp.md)), and the Open Graph cards and the icons must come from the same drawings. No Disney artwork is used: the ducks are original drawings.

## Decision

- **Vendored sources.** `design/mascot/` holds the layers, `tools/compose.mjs`, `tools/members.json`, the SVGO configuration, the palette and a README, so the 17 SVGs can be rebuilt with `design/mascot/tools/build-members.sh` (a run reproduced all 17 approved files byte for byte). `design/brand/fonts/` holds the TrueType file that draws the Open Graph card, with its OFL license text and a provenance note. Both folders, like `design/legacy-logos/`, are skipped by eslint, prettier, stylelint, knip, tsconfig, vitest and the Docker context. They are never served.
- **Final SVGs.** The 17 approved files are copied verbatim to `src/assets/mascot/members/<id>.svg`. The member id (`donald-duck`, `popol-be`...) is the file name, the anchor id on the Team page and the content key.
- **Inline SVG, extracted CSS.** `src/lib/mascot.ts` prepares one SVG at build time (`prepareMascotSvg`): it removes the `<style>` element and every id except the ones named by `aria-labelledby` and `aria-describedby`, replaces `xml:lang`, `<title>` and `<desc>` with the localized text and keeps `role="img"`. `src/components/Mascot.astro` inlines the result, so the drawing takes its colours from CSS variables. `scripts/build-mascot-css.ts` (`yarn mascot:css`) extracts the rules of the 17 `<style>` blocks into one deduplicated, committed file, `src/styles/mascot.generated.css`, and a unit test fails when it is stale. `src/styles/mascot.css` maps every `--df-<role>` to a `--color-mascot-*` token of `tokens.css`, including the dark theme outline decided by the owner.
- **One duck per member per page**, because the `<title>` and `<desc>` ids are unique per member. The home page shows the three founders (Donald_Duck, Gontran_Bonheur, Flagada_Jones, `DRAFT(C-05)`), the Team page shows all 17.
- **Logo and icons.** `src/assets/brand/logo-{color,mono,favicon}.svg` are the sources. `scripts/build-brand-assets.ts` (`yarn assets:build`) renders `public/favicon.ico` (16, 32 and 48 px PNG entries, `scripts/ico.ts`) and `public/apple-touch-icon.png` (180 px, full bleed because iOS masks it), copies `public/favicon.svg` and draws `public/og/default-fr.png` and `default-en.png` (1200 by 630, the slogan differs by language) with `@resvg/resvg-js` 2.6.2. The output is deterministic and a test re-renders and compares with the committed files. No web manifest: the site is not an installable app (`DRAFT(C-06)`).
- **Open Graph.** `src/lib/ogImage.ts` builds the card SVG. `Seo.astro` picks the image by locale and `scripts/check-dist.ts` fails when an `og:image` or `twitter:image` file is missing from `dist/`. There are no per-page images: ten more PNGs of about 100 KB for little gain.
- **Licenses.** `@resvg/resvg-js` is MPL-2.0 and runs at build time only: `config/licenses.json` documents the exception.

## Consequences

- Changing a drawing means changing `design/mascot/`, rebuilding the SVGs, copying them and running `yarn mascot:css`. Two tests catch a forgotten step.
- The inline SVGs add markup to every page that shows a duck. The Team page, with 17, is the heaviest page (101,626 bytes transferred in the Lighthouse run).
- The generated CSS is committed, so a build needs no extra step. `yarn assets:build` runs only when a brand source changes.
- The PNG bytes depend on resvg 2.6.2 with system fonts disabled. Another renderer version changes them and fails the freshness test.
- `design/brand/fonts/OFL.txt` and the TrueType file carry the font designer's name and contact address, as published. That is third-party text, not the owner's. The OFL requires the notice to stay unchanged when the font is bundled, the file is never served and is not in `dist/`, so it is kept (`DRAFT(A-01)`). It is the one name and e-mail address in the repository that is not the public contact of the site. If the owner wants none, the alternative is to drop the TTF and draw the Open Graph text from the woff2 files with another renderer, which changes `scripts/build-brand-assets.ts` and the committed PNGs. The owner has not decided yet.

## Alternatives considered

- `<img>` for each duck: it cannot read the page's CSS variables, so no dark theme variant without a second set of files.
- Inline `<style>` inside every SVG: forbidden by the CSP.
- Rebuilding the SVGs during `yarn build`: slower, and every contributor would need the design tools. The approved files are the source of truth.
- A web manifest with 192 and 512 px icons: only useful if the site becomes installable.
