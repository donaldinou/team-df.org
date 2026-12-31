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
- **design:** Use the dune palette for the design tokens
- **design:** Self-host Lilita One and Atkinson Hyperlegible
- **brand:** Add the logo, the favicon set and the touch icon
- **mascot:** Add the 17 member illustrations as a themed component
- **seo:** Add real Open Graph images in both languages
- **content:** Add the real members, quotes, stats and timeline
- **i18n:** Route pages through a registry with per-language slugs
- **team:** Add the Team page with the 17 members
- **history:** Add the History page with the timeline
- **legal:** Add the legal notice with a spam-safe contact
- **home:** Build the home page
- **seo:** Generate llms.txt and llms-full.txt from the real content
- **home:** Make the quotes block an accessible slider
- **home:** Animate the stats counters and the gauge
- **legal:** Add the copy address button with a live region
- **effects:** Add the crosshair, impacts, timeline draw and card tilt

### Removed

- **BREAKING:** Replace the Nuked-Klan 1.x PHP site with a static 2.x site

### Fixed

- **style:** Use animation longhands so the scroll reveal runs
- **build:** Bundle cookie so the prerender step ignores hoisting
- **docker:** Apply Alpine security fixes in the runtime image
- **hooks:** Expose hooks:install so knip sees lefthook in every run
- **scripts:** Ignore compose orphans in the gitleaks and vnu runs
- **lint:** Generate Astro types before the typed ESLint run
- **lint:** Stop the html-validate config lookup at the repo root
- **home:** Hide data-reveal controls without script and space the link
- **home:** Keep the scroll reveal off the text of the home page
- **layout:** Reserve the space of the toggles before the script runs


