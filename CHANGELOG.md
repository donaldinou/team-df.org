# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

The history of the 1.x site (the Nuked-Klan 1.7.7 PHP portal) is not listed here. It stays available in the `1.x` branch and the `v1.7.7` tag.

## [Unreleased]

### Added

- **i18n:** Add typed FR and EN dictionaries with parity helpers
- **lib:** Add URL, slug, hreflang and date helpers
- **content:** Add Zod schemas and fixtures for content collections
- **seo:** Add robots, llms, security.txt and JSON-LD builders
- **security:** Add the security headers single source and renderer
- **style:** Add provisional design tokens with a WCAG contrast test
- **prefs:** Add self-hosted font and no-flash theme and motion prefs
- **layout:** Add the base layout, SEO head and shell components
- **pages:** Add placeholder home, bilingual 404 and SEO endpoints
- **security:** Generate _headers and nginx snippets in the build
- **deploy:** Add wrangler config for Workers Static Assets
- **release:** Add git-cliff changelog, trailer rule and release helper
- **supply-chain:** Add license policy check and audit scripts

### Removed

- **BREAKING:** Replace the Nuked-Klan 1.x PHP site with a static 2.x site

### Fixed

- **style:** Use animation longhands so the scroll reveal runs
- **build:** Bundle cookie so the prerender step ignores hoisting
- **docker:** Apply Alpine security fixes in the runtime image
- **hooks:** Expose hooks:install so knip sees lefthook in every run
- **scripts:** Ignore compose orphans in the gitleaks and vnu runs
- **lint:** Generate Astro types before the typed ESLint run


