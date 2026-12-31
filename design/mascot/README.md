# Mascot sources

Sources of the Team [*DF*] duck mascot: the 17 member illustrations, the logo and the palette they were drawn with. Nothing in this folder is published. The site only uses the generated SVGs in `src/assets/mascot/members/`. Like `design/legacy-logos/`, the folder is ignored by eslint, prettier, stylelint, knip, TypeScript and vitest.

## Contents

| Path                      | What                                                                                                                                          |
| ------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------- |
| `src/CONVENTIONS.md`      | The contract between the base duck and the layers on top of it (viewBox, anchors, slots, colour roles). It is the original design document.   |
| `src/base/`               | Body, wings, head and the anchor points of the base duck.                                                                                     |
| `src/expressions/`        | One file per facial expression.                                                                                                               |
| `src/accessories/`        | One file per accessory (hats, scarves, held props).                                                                                           |
| `src/palette.json`        | Colour roles and their default hex values (the fallbacks written in the SVGs).                                                                |
| `src/logo/`               | Sources and the Python script `build.py` of the logo (redrawn from the 1.x logo, `design/legacy-logos/`).                                      |
| `tools/members.json`      | What to compose for each member: expression, accessories, colours, title and description (French), and the reason for each costume part.      |
| `tools/compose.mjs`       | Plain Node script that assembles one SVG per member from the layers. No dependency.                                                           |
| `tools/svgo.config.mjs`   | SVGO 3 settings (ids, classes, `viewBox` and `role` must survive).                                                                            |
| `tools/build-members.sh`  | Compose, optimise with SVGO 3, check the result.                                                                                              |
| `palettes/dune.json`      | Source of truth of the site palette `dune`, in light and dark mode. `src/styles/tokens.palette.test.ts` compares `src/styles/tokens.css` to it. |

The design previews (rendered PNGs, the preview page, the working notes and the WCAG contrast report of the palettes that were compared, `dust`, `pond` and `dune`) are not part of the repository. `src/styles/tokens.contrast.test.ts` holds the contrast pairs that `dune` has to meet.
`CONVENTIONS.md` still mentions some of those files (`tools/build-base.sh`, `renders/`, `tools/render.sh`). Ignore those references.

## How the site uses the illustrations

1. `src/assets/mascot/members/<id>.svg` are the generated files, copied as they are.
2. `scripts/build-mascot-css.ts` (`yarn mascot:css`) merges the `<style>` rules of the 17 files into `src/styles/mascot.generated.css`. The site sends no `<style>` element (CSP `style-src 'self'`).
3. `src/lib/mascot.ts` prepares one SVG for a page: it drops the `<style>` element, drops every `df-*` id except the two that `aria-labelledby` and `aria-describedby` use, and swaps in the localized title and description.
4. `src/styles/mascot.css` maps each colour role `--df-<role>` to a `--color-mascot-*` token of `src/styles/tokens.css`, so the ducks follow the light and dark themes. An illustration is inlined at most once per page, because its title and description ids are unique per member.
5. `src/components/Mascot.astro` inlines the prepared SVG.

## Regenerate the illustrations

Edit a layer in `src/` or an entry of `tools/members.json`, then, from the repository root:

```sh
sh design/mascot/tools/build-members.sh /tmp/mascot-members
cp /tmp/mascot-members/*.svg src/assets/mascot/members/
yarn mascot:css
yarn test:quick
```

`build-members.sh` needs Node and Yarn. SVGO 3 runs through `yarn dlx`, which needs the network. Run it in the foreground. Nothing is installed in the repository. The script exits with an error when an id or class is lost, when a forbidden construct appears (external reference, script, text, animation, font) or when a title or description changed.

With the files of this folder, the script rebuilds the 17 committed SVGs byte for byte.

To change a colour of the site palette, edit `palettes/dune.json`, then `src/styles/tokens.css` (and `src/styles/mascot.css` for a new duck role). The palette test and the contrast test fail until all three agree.

## Rules for the illustrations

- No text, no embedded font, no external reference, no script, no animation inside the SVGs.
- No Disney artwork and no Valve asset: characters are evoked with accessories only.
- Do not edit the generated SVGs by hand: change the layers and run the build again.
