# ADR 0014: Content data layer

- Status: Accepted
- Date: 2026-12-29

## Context

The real content (members, quotes, match statistics, timeline) comes from the owner later. The structure, the validation and the tests must exist now so the content phase only adds data.

## Decision

- Four Astro content collections in `src/content.config.ts`, each a `glob` loader over `src/content/<name>/**/*.json`: `members`, `quotes`, `stats`, `timeline`. The file only wires loaders. The schemas are in `src/content/schemas.ts`, which does not import `astro:content`, so Vitest and Node can load it.
- Schemas use Zod through `astro/zod` (the documented path for Astro 6 and later). User-visible text is `localized(...)`, an object with required `fr` and `en`. Slugs match `^[a-z0-9]+(-[a-z0-9]+)*$`. Dates are ISO.
- Invariants checked by the schemas: statistics satisfy `wins + losses + draws = matches` (`isConsistentStats`, also property-tested), timeline dates are a valid `YYYY` or `YYYY-MM-DD`, texts are non-empty after trimming.
- Fixtures (`src/content/*/fixture-*.json`) carry `fixture: true`. Pages must not render them as real content: `yarn test:dist` (`scripts/check-dist.ts`) fails when a text of a fixture entry appears in any file of `dist/`. Dates are formatted with `Intl.DateTimeFormat` in UTC, so a build on any machine gives the same text.
- `illustration` is a plain path for now. The content phase may switch to Astro's `image()` helper for optimisation and typing.
- Slugs are produced by `slugify` (strict, lower case) wrapped in `src/lib/urls.ts`, with property tests for idempotence and charset.

## Consequences

- A malformed or half-translated entry fails `astro check` and the build, not production.
- No real team content, slogan, member or timeline text exists in the repository yet.
- Adding a field means editing the schema, the fixtures and the tests together.

## Alternatives considered

- Markdown with front matter: better for long prose, which this site does not have. It can be added as another collection.
- A headless CMS: needs a service and a token for a site that changes a few times a year.

## Update 2026-12-31

The fixtures are replaced by the real content: 17 members (`src/content/members/<id>.json`), 4 quotes, the final statistics (649 matches, as of 2009-08-11) and 9 timeline events. No entry carries `fixture: true` any more; the guard in `yarn test:dist` stays and finds nothing. The schemas changed: `illustration` is gone, the member schema has `alt` (localized accessible description of the illustration, equal in French to the `desc` of `design/mascot/tools/members.json`) and a required `order` (1 to 17, the order of the owner's list), and member ids are the slug of the pseudonym. Ranks are the same string in both languages because the puns are not translated. Timeline participants use the names written in the brief and `resolveParticipants` maps them to member ids through each member's `aliases`: an unknown name fails the build. Quote and timeline files carry a numeric prefix and are sorted by entry id. Text that we drafted, such as the English translations, is listed under `DRAFT(<id>)` markers and in the owner review, because JSON cannot hold comments.
