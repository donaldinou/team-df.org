# Duck mascot conventions

Contract between the base duck and everything that is layered on it (accessories, member variants, animations).
Anything not listed here is free. Anything listed here must not change without updating `tools/compose.mjs`.

## Art style

Classic American cartoon duck (Disney-inspired, not Donald) in flat vector:

- Chibi proportions: the head is as tall as the body, big round eyes, short legs, big flat feet.
- Uniform warm-black outline (round joins and caps), widths 13 / 9 / 6 / 4 units for heavy / main / secondary / detail.
- Two-tone cel shading: one flat shade crescent (bottom right) and one white shine. No gradients, no filters, no blur.
- Light comes from the top left.

What makes it original: duck-yellow body (the brand colour of the logo), cream belly and muzzle, a three-feather tuft on the head, feather tufts on the cheeks, a wide pancake-shaped bill with a smile line, an up-turned tail that peeks out on the right, and no clothes in the base. No sailor suit, no bow tie, no cap.

## Files

```
src/palette.json            colour roles and their fallback hex values (shared by every layer)
src/base/anchors.json       anchor points and boxes (authoritative numbers, mirrored below)
src/base/body.svg           ground shadow, tail, legs, feet, torso, belly         -> #df-body
src/base/wings.svg          left and right wing                                   -> #df-wing-left, #df-wing-right
src/base/head.svg           tuft, cheek fluff, head shape, muzzle                 -> #df-head
src/expressions/<name>.svg  one file per expression (eyes, beak, optional cheeks)
src/accessories/<name>.svg  one file per accessory (one or more layer groups)
tools/members.json          what to compose: expression + accessories per member
tools/compose.mjs           plain Node, no dependency, assembles one SVG per member
tools/svgo.config.mjs       SVGO 3 settings (see "Optimising")
tools/build-base.sh         compose, optimise, check, render 64 and 512 px for the base set
tools/build-members.sh      same for every entry whose "out" starts with members/ (svg/members, renders/members)
```

Every source file is a valid standalone `<svg xmlns="..." viewBox="0 0 512 640">`. The composer takes the content of the root and ignores the root attributes. Comments are stripped. Source files contain no `<style>`, no `<defs>`, no `id` other than the `df-*` hooks, no text and no external reference.

## Shared viewBox and units

- One viewBox for every layer and every member: `0 0 512 640` (portrait, 4:5). 1 unit = 1 px at 512 px wide.
- The duck stands on the ground point `(256, 604)`. The ground shadow is centred there. Centre axis: `x = 256`.
- Draw every accessory in these absolute coordinates, as if the duck were in its default variant. Do not use `<use>`, `<symbol>`, `clipPath`, `mask`, gradients or filters: they need ids, and ids repeat when several ducks are inlined in one page.
- Mirror rule: a right-side point is the left one with `x' = 512 - x`. Mirror a shape with `transform="matrix(-1 0 0 1 512 0)"` on an inner `<g>`.

## Layer order (back to front)

| z | Group id | What | Defined in |
|---|---|---|---|
| 1 | `df-layer-back` | slot `back`: capes, back packs, anything behind the duck | accessory |
| 2 | `df-body` | base: shadow, tail, legs, feet, torso, belly | `base/body.svg` |
| 3 | `df-layer-outfit` | slot `outfit`: shirts, coats, trousers, spats, scarf, napkin | accessory |
| 4 | `df-wing-left`, `df-wing-right` | base wings, then slot `wing-left` / `wing-right` inside the same group: sleeves, held props | `base/wings.svg` + accessory |
| 5 | `df-layer-head-back` | slot `head-back`: things behind the head (ears, back of a hood, hair behind) | accessory |
| 6 | `df-head` | base: tuft, cheek fluff, head shape, muzzle | `base/head.svg` |
| 7 | `df-expression` | eyes, brows, beak, mouth, cheeks | `expressions/<name>.svg` |
| 8 | `df-layer-head-front` | slot `head-front`: hats, hair on top, glasses, mask, pacifier, pince-nez | accessory |
| 9 | `df-layer-front` | slot `front`: things in front of everything else, attached to the body (a crow on the shoulder, a bag) | accessory |

Slot names: `back`, `outfit`, `wing-left`, `wing-right`, `head-back`, `head-front`, `front`. Within a slot, accessories keep the order of `members.json` (first = lowest). A hairstyle goes before the hat in `head-front`.

Wrapper groups: `df-rig-body` holds z 1 to 4, `df-rig-head` holds z 5 to 8. `df-layer-front` stands alone. A group of a layer is only written when it is not empty, so `df-layer-*` ids exist only when an accessory uses the slot.

The head is drawn above the outfit and the wings. Anything that must cover the chin or the neck (a high collar) has to be in `head-front`.

## Ids and classes (stable hooks)

Every `id="df-x"` is also written as `class="df-x"`. Use the class in CSS (ids repeat when several ducks are inlined in one page; `"ids": false` in `members.json`, or `--no-ids`, drops the ids and keeps the classes).

- Root: `<svg id="df-duck" class="df-duck df-variant-<variant> df-member-<id>" role="img" aria-label="...">`.
- Rigs: `df-rig-body`, `df-rig-head`. Variant fitting is a separate `<g class="df-fit" transform="...">` around them: never animate `df-fit`.
- Body: `df-body`, `df-shadow`, `df-tail`, `df-legs`, `df-feet` (`df-foot-left`, `df-foot-right`), `df-torso`, `df-belly`.
- Wings: `df-wing-left`, `df-wing-right`.
- Head: `df-head`, `df-tuft`, `df-cheek-fluff`, `df-chin-shadow`, `df-head-shape`, `df-head-shine`, `df-muzzle`.
- Expression wrapper: `df-expression` plus `df-expr-<name>` (the base expression of the member).
- Eyes part: `df-eyes`, `df-eye-left`, `df-eye-right`, `df-pupil-left`, `df-pupil-right` (absent when the eye is a chevron or an arc), `df-brows`.
- Beak part: `df-beak`, `df-beak-upper`, `df-beak-lower`, and for open beaks `df-mouth`, `df-tongue`.
- Cheeks part (optional): `df-cheeks`.
- Slots: `df-layer-back`, `df-layer-outfit`, `df-layer-head-back`, `df-layer-head-front`, `df-layer-front`. Each accessory group gets `class="df-acc df-acc-<name>"`. Give the parts of an accessory classes of the form `df-<name>-<part>` (for example `df-beret-pompom`) so that it can be animated.

## Anchors

Authoritative values: `src/base/anchors.json`. A labelled picture: `renders/base/anchors-map.png`. All values are in the shared viewBox.

| Anchor | x, y | Use |
|---|---|---|
| `tuft-tip` | 282, 36 | top of the head tuft; the highest point of the base |
| `head-top` | 256, 104 | crown of the head outline |
| `hat-base` | 256, 116 | where the lower edge of a hat crosses the face centre, just above the brows |
| `head-center` | 256, 230 | centre of the head |
| `head-side-left` / `-right` | 104, 226 / 408, 226 | widest points of the head: ears, side hair, hood edges |
| `brow-left` / `-right` | 206, 128 / 306, 128 | brow centres |
| `eye-left` / `-right` | 206, 190 / 306, 190 | eye centres (fixed in every expression) |
| `cheek-left` / `-right` | 150, 262 / 362, 262 | blush, cheek props |
| `beak` | 256, 266 | centre of the closed upper bill |
| `beak-lip` | 256, 296 | lip line, centre: where a pacifier, lollipop or drumstick meets the beak; hinge of the lower bill |
| `chin` | 256, 350 | bottom of the head outline |
| `neck` | 256, 340 | collar, scarf, bow; pivot of the head |
| `shoulder-left` / `-right` | 190, 376 / 322, 376 | wing pivots; shoulder perch |
| `torso` | 256, 440 | centre of the torso |
| `belly` | 256, 462 | centre of the belly patch (badges, coins, napkin) |
| `hand-left` / `-right` | 144, 502 / 368, 502 | tip of each wing: where a held prop is gripped |
| `hip` | 256, 530 | belt line, bottom of a coat |
| `foot-left` / `-right` | 160, 592 / 352, 592 | spats, shoes, boots |
| `tail` | 424, 500 | tail tip |
| `ground` | 256, 604 | ground contact point; scale pivot of the variants |

Boxes (`x, y, width, height`):

| Box | Value | Use |
|---|---|---|
| `head` | 104, 104, 304, 252 | head outline |
| `hat-zone` | 120, 20, 272, 112 | room above the head for hats and hair |
| `face` | 160, 136, 192, 108 | eyes and brows |
| `beak-zone` | 156, 214, 200, 176 | closed and open beak |
| `neck-zone` | 196, 326, 120, 52 | neck and collar |
| `torso` | 122, 326, 268, 232 | torso outline |
| `wing-left` / `wing-right` | 104, 362, 120, 156 / 288, 362, 120, 156 | rotated wings |
| `feet` | 108, 566, 296, 44 | feet |

Silhouette limits of the base (outline centre lines): the body is about x 124 to 388 at its widest (y 448); the head is x 104 to 408; the cheek fluff reaches x 70 and x 442; the tuft tip is y 36. Nothing in the base is above y 36, so tall hats can use that space up to the top of the viewBox (y 0). Anything beyond the viewBox needs a wider viewBox for every layer.

## Expressions

One file per expression in `src/expressions/`. Each file has up to three parts, marked with `data-part`:

- `eyes`: `#df-eyes` (eyes, pupils, brows, lids)
- `beak`: `#df-beak` (upper bill, lower bill, and for open beaks mouth and tongue)
- `cheeks` (optional): `#df-cheeks` (blush)

Rules for every expression, so that animations and accessories keep working:

- Eye centres stay at `eye-left` and `eye-right`, eye width at most 82 and height at most 100 units.
- The closed beak hangs on the lip line `beak-lip`. An open beak keeps the upper bill corners at x 156 and x 356 and drops the lower bill under it. The open lower bill may reach y 392, below the chin.
- Floating brows stay between y 100 and y 130 so that a hat (`hat-base` y 116) leaves them visible. Lids and brows that merge with the eye (grumpy, smug) may sit lower.
- Draw with the role classes of the palette, never with a literal colour.

Expressions in the set (suggested uses are proposals, not decisions):

| Name | Look | Suggested use |
|---|---|---|
| `neutral` | calm open eyes, closed smile | default, Fans, most members |
| `grumpy` | heavy slanted lids, frowning closed beak | Donald_Duck (Canard Râleur), Flagada_Jones (Canard Grognon) |
| `shout` | squeezed chevron eyes, wide-open beak with tongue | Gus_Glouton (Canard Brailleur) |
| `happy` | smiling arc eyes, open smile, blush | Gontran_Bonheur, Riri_Duck |
| `smug` | half-closed lids, one raised brow, smirk | Balthazar_Picsou (Canard Radin), DarkWing_Duck |
| `surprised` | big eyes with small pupils, raised brows, small open beak | Geo_Trouvetou (Canard Perdu), Miss_Tick |

Mixing parts: `"expression": { "base": "grumpy", "beak": "shout" }` takes the eyes of `grumpy` and the beak of `shout`. A part that is not named comes from `base`.

## Accessories

One file `src/accessories/<name>.svg`. Its root contains one or more groups, each tagged with the slot it belongs to. A coat can therefore draw its body in `outfit` and its sleeves in `wing-left` and `wing-right`.

```svg
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 640">
  <g data-layer="head-front">
    <path class="f-accent ol" d="M140 112C130 70 190 46 262 50C336 54 380 80 372 112Z"/>
  </g>
  <g data-layer="wing-right">
    <path class="ol" fill="none" d="M372 420V604"/>
  </g>
</svg>
```

- Place shapes with the anchors above. Wing slots follow the wing when it is animated, so held props go there.
- Outlines: class `ol` (9), `ol-m` (6), `ol-s` (4), `ol-l` (13), `ol-out` (outside edge only, 9 visible). All use the outline colour, round joins and caps. Paths that must not be filled need `fill="none"`.
- Colours: class `f-<role>` fills and `s-<role>` strokes with a palette role. An accessory needs its own colours: add one role per themable colour in `src/palette.json` (for example `beret`, `scarf`, `gold`). A literal `fill="#..."` is allowed for tiny details that never change, but it will not follow a theme.
- Shading: one flat shade shape and at most one highlight, light from the top left. A simple crescent without clipping: draw the shape in the shade colour, then the same path scaled by 0.9 to 0.94 around a point near its top left corner in the light colour (see `#df-head-shape` and `#df-torso`).
- Keep an accessory under 1.5 KB before optimisation when possible.

## Variants (small and young)

`variants` in `tools/members.json`:

```json
"young": { "scale": 0.8, "head": 1.12 }
```

- `scale` shrinks the whole duck about `ground`.
- `head` scales the head group about `neck` on top of that, so the head is relatively larger (younger look).
- Slots `back`, `outfit`, `wing-*` and `front` follow the body. Slots `head-back` and `head-front` follow the head. Draw accessories once, in default coordinates: they follow their group automatically.
- Used by Miss_Tick (smaller and younger than the others). `svg/base/duck-young.svg` is the reference.

## Colours and themes

`src/palette.json` holds roles. A role `body` is the CSS custom property `--df-body`.

| Role | Default | Used for |
|---|---|---|
| `outline` | `#1c1710` | every outline (same ink as the logo) |
| `shadow` | `#1c1710` | ground shadow, chin shadow (drawn at low opacity) |
| `body` | `#f7c51e` | feathers (the logo yellow) |
| `body-shade` | `#e0951a` | shade crescent of the body and head |
| `belly` | `#fff0b3` | belly and muzzle |
| `beak` | `#ff8a24` | upper bill, legs, feet |
| `beak-shade` | `#e2681a` | lower bill, nostrils, foot lines |
| `accent` | `#ff6f61` | tongue, blush |
| `eye`, `pupil`, `hi` | `#ffffff`, `#1c1710`, `#ffffff` | eye white, pupil, glints and shine |
| `mouth` | `#7a1d17` | inside of an open beak |

How the SVG is built (the reason for the pattern): some renderers (resvg, librsvg, Inkscape) paint `var()` black, so every colour is written twice in one `<style>` block, once plain and once with the variable inside `@supports`.

```css
.df-duck .f-body{fill:#f7c51e}
@supports (--a:0){.df-duck .f-body{fill:var(--df-body,#f7c51e)}}
```

- Inline SVG: set the properties on `.df-duck` or on any ancestor, for instance `.dark .df-duck { --df-outline: #f3e6bf; --df-body-shade: #c9840f; }`. `renders/base/theme-check.png` shows a dark theme and a green variant.
- `<img src>`: custom properties of the page cannot reach into the image, so it shows the fallbacks.
- A member with another body colour (Kiwi, Kyoukou): `"colors": { "body": "#8fd16a", "body-shade": "#5aa13a" }` in `members.json` changes the fallback values. Override `body-shade` together with `body`.

## Animation hooks (for later CSS)

No animation lives in the SVGs. Pivots, as `transform-origin` in viewBox units:

| Target | Pivot | Idea |
|---|---|---|
| `.df-wing-left` | `190px 376px` | wave, flap (sleeves and held props rotate with it) |
| `.df-wing-right` | `322px 376px` | wave, raise a prop |
| `.df-rig-head` | `256px 340px` | nod, tilt |
| `.df-rig-body` | `256px 604px` | squash and stretch, breathing (`scaleY`) |
| `.df-eye-left` | `206px 190px` | blink with `scaleY` |
| `.df-eye-right` | `306px 190px` | blink with `scaleY` |
| `.df-pupil-left` / `-right` | its own centre | look around with `translate` |
| `.df-beak-lower` | `256px 296px` | talk with a small rotation |
| `.df-tail` | `360px 540px` | wag |

Everything must stop with the "stop animations" toggle and under `prefers-reduced-motion`.

## Composing and optimising

```sh
node tools/compose.mjs [--spec tools/members.json] [--src src] [--out svg] [--prefix base/] [--anchors] [--no-ids]
tools/build-base.sh        # compose -> SVGO -> check -> render PNG 64 and 512 px, for entries under base/
```

- `members.json` entry: `id`, `out` (path under `svg/`), `label` (aria-label), `variant`, `expression` (name, `{base, eyes, beak, cheeks}` or null), `accessories` (list of names), `colors` (fallback overrides by role), `ids`.
- `--anchors` draws the anchor markers into the output (debug renders only, never into `svg/`).
- compose.mjs fails with a message on a missing file, an unknown slot, or a class that uses an unknown colour role.
- SVGO 3 needs `tools/svgo.config.mjs`: `inlineStyles` must stay off (it would move the colours into `style=""` and defeat the variables), `cleanupIds` off (ids are hooks), `removeViewBox` off, `keepRoleAttr` on.
- `tools/build-base.sh` also checks that every id and class survived SVGO and that no `href`, `url()`, `<script>`, `<text>`, animation, `data:` URI, font or `@import` is present.
- Do not edit files in `svg/` by hand: change the layers and run the build again.

## Rules

- No text, no embedded font, no external reference, no JavaScript, no SMIL or CSS animation inside the SVGs.
- No Valve asset, no Disney artwork. Characters are evoked with accessories only.
- A new accessory or expression goes in its own file. Never edit the base to make one accessory fit; propose an anchor change here instead.

## Member variants (method, first written for "Les vieilles branches")
```sh
tools/build-members.sh     # compose -> SVGO -> check -> render 64 and 512 px, every entry of members.json under members/
```
Extra fields of a member entry in `tools/members.json` (all read by `compose.mjs`, which fails on an inconsistent entry):
- `pseudo`, `rank`, `category`: verbatim from `content-brief.md`. `title` must contain the pseudo and the rank (checked); `desc` is required with `title`.
- `title`, `desc`, `lang`: written as `<title>`, `<desc>` and `xml:lang` (SVGO drops `lang`, keeps `xml:lang`). The root gets `role="img"`, `aria-labelledby` and `aria-describedby` pointing at `df-<id>-title` and `df-<id>-desc` (unique per member). `desc` is written in French (site language), the rank puns are untranslatable. `tools/svgo.config.mjs` keeps title and desc (`removeTitle`, `removeDesc` off).
- `items[]`: one line per costume part: `item`, `accessories` (layer files it uses), `status` (`DECIDED` or `PROPOSAL`) and `reason`. Every accessory of the member must be covered by an item and the reverse (checked). An expression choice is an item with no accessory.
- File name: the pseudo in lowercase with dashes (`Donald_Duck` is `members/donald-duck.svg`), `id` is the same slug.
- `colors` overrides are written under `.df-duck.df-member-<id>` so that two members with different colours for the same role can sit on one page (found with a theme check: the white scarf of Flagada_Jones turned blue when Joseph_Duck was inlined next to it).

Rules learnt while dressing the first seven:
- The tuft tip is y 36. A hat or hair that hides the head must reach y 34 or higher at x 250 to 300, or the tuft pokes through. Both outlines count (`ol-out` adds 9 outside).
- Hats follow the head: lower edge as a quadratic from (112,166 to 176) over (256,56 to 66) to (400,166 to 176), so the middle crosses `hat-base` y 116 and the sides hug the head. Hair goes before the hat in `head-front`.
- A scarf or collar goes in `outfit` (the chin overlaps its top) and stays between y 340 and 410. Hanging scarf ends stay at x 196 to 290 so that neither wing hides them (the wing inner edge is x 185 at y 440).
- Held props: draw the prop in `wing-left` or `wing-right`, then add the shared `grip-left` or `grip-right` AFTER it (a yellow mitt on the hand anchor). Right-hand shafts stand at x 376, left-hand shafts at x 138.
- White or cream parts (scarf, hair, spats) need the dark outline: on a dark theme the outline turns light and they lose contrast, check `--df-outline` against them in the theme step.

Shared accessory files (reuse them with `colors` overrides instead of redrawing):
| File | Slot | Used by | Colour roles |
|---|---|---|---|
| `scarf` | outfit | Flagada_Jones (white override), Joseph_Duck (blue, default) | `scarf`, `scarf-shade` |
| `tophat` | head-front | Balthazar_Picsou, next: Archibald_Gripsou | `tophat`, `tophat-shade`, `tophat-band` |
| `coat` (body and both sleeves) | outfit, wing-left, wing-right | Balthazar_Picsou, next: suits of Cresus_Flairsou and Archibald_Gripsou | `coat`, `coat-shade`, `shirt`, `gold` |
| `spats` | outfit | Balthazar_Picsou, next: Archibald_Gripsou | `spats`, `spats-shade` |
| `grip-left`, `grip-right` | wing-left, wing-right | every held prop | `body` |
| `gold-coin`, `cane`, `wand`, `pince-nez` | wing / head-front | one member each, reusable | see palette |
Part classes follow `df-<accessory>-<part>`, for example `df-beret-stalk`, `df-scarf-flutter`, `df-tophat-band`, `df-coin`, `df-crow-wing`.

## Member variants, second half (Les Fugitifs and Les Fans)
New shared pieces and the tricks used (all inside `tools/members.json`, nothing special in `compose.mjs`):
| Piece | Slot | Notes |
|---|---|---|
| `coat` with `colors` | outfit, wing-left, wing-right | Business suit of Cresus_Flairsou (slate blue), elegant suit of Archibald_Gripsou (dark green), white lab coat of Geo_Trouvetou (override `coat`, `coat-shade`, `shirt`, `shirt-shade`, and `gold` for silver buttons). |
| `tophat` with `colors` | head-front | Archibald_Gripsou: grey hat, burgundy band (`tophat`, `tophat-shade`, `tophat-band`). |
| `tie` / `bow-tie` | outfit / head-front | A bow tie must be in `head-front`: in `outfit` the arms hide its wings. |
| `expressions/stitch.svg`, `expressions/kiwi.svg` | eyes only / beak only | Mix them with another file: `{"base":"stitch","beak":"happy"}`, `{"base":"neutral","beak":"kiwi"}`. A file without a part is fine as long as the member never asks for that part from it. |
| Body colour of a whole member | `colors` | Kyoukou (blue: `body`, `body-shade`, `belly`), Kiwi (brown: same three roles). Orange bill and feet stay, so the duck stays a duck. |
| `domino-mask` | head-front | Evenodd path with two eye holes, open under the eyes so it never covers the bill. Draw before the hat. |
| `cape` | back + outfit | One file, two layers: the cape behind the body and the shoulder band with the clasp in front. |
| Held props | wing-left / wing-right + `grip-*` | `coin-bag`, `map`, `hand-mirror`, `fries`, `party-horn` on the left; `lollipop`, `sugar-cube`, `drumstick`, `belgian-flag` on the right. Each prop is followed by its grip in the member's list. |
Rules learnt: a mask or glasses must not cover the bill (the bill is in the expression, below `head-front`); a hat on a tilted head needs the crown to reach y 26 or higher; a cap seen from the front hides the eyes, so turn it a quarter and let the peak point sideways; a T-shirt on a duck without trousers needs a hem above the hips or it reads as a dress.
