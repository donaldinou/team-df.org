# ADR 0013: i18n, preferences and accessibility

- Status: Accepted
- Date: 2026-12-29

## Context

The site is French first and English second, static (no content negotiation), and must respect user choices for colour scheme and motion without a flash on load and without inline code (see [ADR 0009](0009-security-headers-csp.md)).

## Decision

- **Routing**: French at `/`, English at `/en/` (`prefixDefaultLocale: false`). No automatic redirect on `Accept-Language`. Each page links its alternate with a language switch and `hreflang`. One bilingual 404 (French block, English block with `lang="en"`) because a static host cannot know the language of a missing path.
- **Texts**: typed dictionaries `src/i18n/fr.ts` and `en.ts`; English must satisfy the French type, and `src/i18n/parity.test.ts` plus `diffKeys` fail on any missing or extra key.
- **Tokens**: `src/styles/tokens.css` defines primitive scales and semantic tokens (`--color-surface`, `--color-fg`, `--color-accent`...) in `@theme static`, switched by `light-dark()`. The values are PROVISIONAL. `src/lib/contrast.ts` (culori 4.0.2) reads the file and `tokens.contrast.test.ts` asserts 4.5:1 for text and 3:1 for focus and control borders in both schemes, on both surfaces.
- **Theme** (`auto`, `light`, `dark`) and **motion** (`on`, `off`, the "stop animations" control) are stored in `localStorage` as `df-theme` and `df-motion`. `public/theme-init.js` is a blocking classic script in `<head>` that sets `data-theme` and `data-motion` before the first paint. `auto` needs no JavaScript. The toggles are `hidden` until the external preferences module runs. `prefers-reduced-motion: reduce` also stops animations. `src/lib/preferences.parity.test.ts` keeps the keys of the two files equal.
- **Accessibility**: skip link first in `<body>`, a keyboard-operable toggle group, `aria-pressed`, WCAG 2.2 AA checked by axe in four theme and scheme combinations, `eslint-plugin-jsx-a11y-x` and html-validate's a11y preset.

## Consequences

- The header grows by a few pixels when the toggles are revealed, which causes up to 0.066 of layout shift. The CLS budget is 0.1 until the layout reserves the space (a content-phase decision).
- Scroll-driven animations use `animation-timeline` longhands only: a minifier that merges them into the `animation` shorthand makes Chromium drop the declaration.
- The footer year comes from the build date, so visual snapshots mask the footer.

## Alternatives considered

- Language detection with a redirect: not possible on static hosting without a Worker, and bad for crawlers.
- A theme script as a module: deferred, so a flash is visible.
- Inline script with a hash in the CSP: the hash changes with every edit and weakens the zero-inline rule.
