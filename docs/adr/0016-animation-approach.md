# ADR 0016: Animation approach

- Status: Accepted
- Date: 2026-12-31

## Context

The owner asked for a dynamic home page with animated quotes, animated statistics and effects, and for a "stop animations" control. The script budget of the heaviest page is 11,600 bytes (`lighthouserc.json`), no third-party script is allowed ([ADR 0009](0009-security-headers-csp.md)) and every motion must stop on request ([ADR 0013](0013-i18n-preferences-accessibility.md)).

## Decision

No animation library. CSS first, a few small TypeScript modules where the platform has no answer.

- **CSS** (`src/styles/motion.css`, `effects.css`, `timeline.css`, `quotes.css`, `stats.css`): scroll-driven animations with `animation-timeline` (timeline line and dots, wipe of the quote bar, reveal of the statistics gauge), transitions (member card tilt, gauge wipe), `scroll-snap` (slider track) and keyframes (hero ducks breathe and blink). Scroll-driven rules sit inside `@supports (animation-timeline: view())` and use animation longhands, because the CSS minifier merges `animation` and `animation-timeline` into a form Chromium drops.
- **TypeScript** in `src/scripts/`, one module per behaviour: `carousel.ts` (slider with scroll-snap, dots, pause), `stats.ts` (count-up of four figures), `copyAddress.ts` (copy button), `crosshair.ts` and `impacts.ts` (pointer effects), `motion.ts` (shared gate). Pure helpers live in `src/lib` with unit and property tests: `carousel.ts`, `countUp.ts`, `effects.ts`, `motion.ts`.
- **Three gates for every effect**: `prefers-reduced-motion: no-preference` in CSS, the `html[data-motion='off']` kill switch, and for scripts a shared `motionAllowed()` that re-reads both when an event fires and listens for changes. Turning animations off in the middle of a run ends it on the real values.
- **Parameters** (all `DRAFT(C-04)` in code): the slider advances every 6,000 ms, only while motion is allowed, not paused, not hovered by a mouse and without focus inside. The count-up lasts 1,600 ms with an ease-out cubic curve and starts when 25 % of the block is visible. The crosshair appears only for a fine, hovering pointer and never replaces the native cursor. Impacts appear on `pointerdown` of a mouse or pen, at most 8 at once, each removed after 4,000 ms. Card tilt is 6 degrees, CSS only.
- Nothing shifts the layout: overlays are `position: fixed`, transforms do not move neighbours, and the slider is a row from the first paint (CSS keyed on `html[data-js]`, set by `public/theme-init.js`). Controls that need script carry `data-reveal`: hidden without script, space reserved with `visibility: hidden` until `data-ready`. The layout shift budget returns to 0.05.
- Shipped weight on the home page: four script files, 6,570 bytes raw (about 3.2 KB gzip). Lighthouse measured 9,259 bytes of script transfer, response headers and `theme-init.js` included.

## Consequences

- Motion costs no dependency and no extra request. A browser without scroll-driven animations shows the finished state, not a broken one.
- The slider's `aria-live` cannot announce a scroll, because the DOM does not change. All slides stay in the accessibility tree and the dots carry `aria-current`.
- Pointer effects and the 6 s autoplay are taste decisions. They are listed in the owner review and can be removed one file at a time.
- Tests: `e2e/slider.spec.ts`, `stats.spec.ts`, `contact.spec.ts` and `effects.spec.ts` drive the behaviour in Chromium, the slider timing with Playwright's fake clock. The visual tests force reduced motion.

## Alternatives considered

- GSAP (about 25 KB min+gzip for the core) or Motion One (about 4 KB): they would reproduce what the platform already does, at a cost against the script budget.
- A tilt that follows the pointer: needs a script and pointer events on every card. CSS tilt on hover is enough.
- A crosshair that replaces the cursor: rejected, keyboard and assistive-technology users and mouse users keep the arrow.
- A slider that never advances by itself: simpler and less lively. Autoplay can be stopped with the pause button and the global toggle.
