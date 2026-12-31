# Fonts for the brand images

DRAFT(A-01): the font file, its license notice and its provenance (below) await the owner's validation.

`LilitaOne-Regular.ttf` is the font that `scripts/build-brand-assets.ts` uses to draw the slogan of the Open Graph images (`public/og/default-fr.png` and `default-en.png`). The renderer (resvg) cannot read the woff2 files that the site serves, so it needs the TrueType file.

The file is not served by the site and is not part of `dist/`. The website itself uses the woff2 files of the `@fontsource/lilita-one` package.

| Item    | Value                                                                                                |
| ------- | ---------------------------------------------------------------------------------------------------- |
| Font    | Lilita One, regular                                                                                  |
| Source  | https://github.com/google/fonts/tree/0b03411188731f960e8fa7064e940407ade0e6d4/ofl/lilitaone          |
| Commit  | `0b03411188731f960e8fa7064e940407ade0e6d4` (2026-11-04, last commit of `ofl/lilitaone` when fetched) |
| Fetched | 2026-12-31                                                                                           |
| License | SIL Open Font License 1.1, in `OFL.txt` (copied unchanged from the same commit)                      |
| SHA-256 | `LilitaOne-Regular.ttf` `f5b641c45c69d772ee4eda687bc9fda411d5cad6b0b45371491da4580cbc8d59`           |
| SHA-256 | `OFL.txt` `255d5debbb80eb2ea762644311f266a279e8778f00156655a516e2b7781a63e1`                         |

The font is bundled unmodified, with its license text, and is not sold on its own, as the license requires. `OFL.txt` keeps the copyright notice of the font designer exactly as published, including the contact address that the designer put there.

To update the font, download the two files from a newer commit of the same folder, then update this table and run `yarn assets:build`.
