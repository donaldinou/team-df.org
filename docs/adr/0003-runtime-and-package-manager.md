# ADR 0003: Runtime and package manager pins

- Status: Accepted
- Date: 2026-12-29

## Context

Every tool must run the same on a developer machine, in Docker and in GitHub Actions. The developer machine runs Node 24.21.0. Peer ranges of the tooling were read at install time, not assumed.

## Decision

- **Node**: `.nvmrc` is `26` (the current LTS, 26.15.1). Docker and CI use it. `engines.node` is `>=24.15.0`, so the local Node 24 keeps working. A full verification also ran once inside the Node 26 dev image.
- **Yarn 4.19.0 (Berry)** pinned by `packageManager`, `nodeLinker: node-modules`, `defaultSemverRangePrefix: ''` so every dependency is an exact version. Yarn 4.19 refuses versions published less than 24 hours ago (`npmMinimalAgeGate`); the gate is kept.
- **Corepack** provides Yarn. Node 25 and later no longer ship it, so the Dockerfile and every workflow run `npm install --global corepack@0.37.0 && corepack enable` (bootstrap only, never for project dependencies; `scripts/check-consistency.ts` keeps the versions equal).
- **TypeScript is held at 6.0.3**, not 7. `typescript-eslint` 8.77.0 declares `typescript >=4.8.4 <6.1.0` and `@astrojs/check` 0.9.12 declares `^5 || ^6`, so 7 would break type-aware linting and `astro check`. Dependabot ignores TypeScript majors.
- **ESLint 10.17.0**, flat config. `eslint-plugin-astro` 3.x requires ESLint 10, and the classic `eslint-plugin-jsx-a11y` 6.10.2 supports ESLint 9 at most, so `eslint-plugin-jsx-a11y-x` 0.2.1 (the plugin the astro plugin's README names for ESLint 10) provides the accessibility rules.

## Consequences

- A change of Node major is manual: `.nvmrc`, the `node` tags in the Dockerfile, then `yarn lint:consistency` confirms they agree. Dependabot ignores the Node image major.
- Revisit TypeScript when `typescript-eslint` and `@astrojs/check` accept 7. Revisit the accessibility plugin when `eslint-plugin-jsx-a11y` supports ESLint 10.
- A brand-new release cannot be installed for a day. Pick the previous version, as was done for Astro 7.5.3 and `typescript-eslint` 8.77.0.

## Alternatives considered

- npm or pnpm: Yarn was requested and gives a single lockfile with exact pins and the age gate.
- Node 24 everywhere: simpler locally, but 26 is the LTS the project will live on.
- Ignoring the peer ranges and using TypeScript 7: rejected, lint and `astro check` would run on unsupported combinations.
