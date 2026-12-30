import { invalidTrailerValues, SECTIONS } from './config/changelog.ts';

// A `Changelog: <section>` trailer overrides the commit type in the generated changelog
// (see cliff.toml and CONTRIBUTING.md). A typo would silently drop the commit from the
// right section, so it is rejected here.
const changelogTrailerValid = (parsed) => {
  const invalid = invalidTrailerValues(parsed.raw ?? '');
  return [
    invalid.length === 0,
    `Changelog trailer must be one of: ${[...SECTIONS, 'skip'].join(', ')} (got "${invalid.join('", "')}")`,
  ];
};

export default {
  extends: ['@commitlint/config-conventional'],
  plugins: [{ rules: { 'changelog-trailer-valid': changelogTrailerValid } }],
  rules: {
    'header-max-length': [2, 'always', 72],
    'changelog-trailer-valid': [2, 'always'],
  },
};
