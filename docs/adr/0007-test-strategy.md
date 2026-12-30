# ADR 0007: Test strategy

- Status: Accepted
- Date: 2026-12-29

## Context

The site is small but must stay correct for years with little attention: URLs, headers, language parity and accessibility are the realistic regressions. Rendering must be reproducible across machines.

## Decision

- **Vitest 5.1.2** with two projects, `unit` (`*.test.ts`) and `property` (`*.property.test.ts`), and `@vitest/coverage-v8`. Thresholds fail `yarn test` under 90% statements, 85% branches, 90% functions and 90% lines, over `src/lib`, `src/i18n`, `src/content/schemas.ts`, `config` and `scripts`.
- **fast-check 5.0.1** with `@fast-check/vitest` 0.6.2, only on pure logic. The properties cover five kinds: idempotence (`localizePath`, `slugify`), round trip (`stripLocale` undoes `localizePath`, switching language twice), invariants (wins + losses + draws = matches, year kept by date formatting, slug charset), reciprocity (hreflang alternates) and mutation detection (removing or renaming any i18n key makes `diffKeys` non-empty).
- **Playwright 1.66.1** with `@axe-core/playwright`, run in the official image `mcr.microsoft.com/playwright:v1.66.1-noble` through the compose `test` service against the nginx preview: smoke (status, headers equal to the source, robots, llms.txt, security.txt, 404), a11y (WCAG 2.2 AA, light and dark), preferences (theme, motion, no CSP violation) and 18 visual baselines at three viewports. The image tag must equal the package version (`scripts/check-consistency.ts`).
- **Lighthouse CI** 0.18.0 with provisional budgets (`lighthouserc.json`), `vitest bench` for the hot pure helpers, lychee for internal links (offline) and external links (weekly).

## Consequences

- Visual baselines are Linux and Docker only (`yarn test:e2e:update`).
- Property tests are not used on rendering code: there, example tests and browser tests are clearer.
- Coverage thresholds are set below the measured values (96% statements at the time of writing) so a small PR does not trip them, but a missing test file does.
- The Playwright image is about 4.7 GB once the project is added and is cached in CI.

## Alternatives considered

- Jest: Vitest shares the Vite pipeline and TypeScript handling with Astro.
- Visual tests on the host browser: results differ per operating system and font stack.
- Property tests everywhere: slow and hard to read for what is mostly markup.
