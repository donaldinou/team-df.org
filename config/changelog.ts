// Single source for the changelog vocabulary: the six Keep a Changelog 1.1.0 sections,
// the `Changelog:` commit trailer values, and the helpers that read them. Used by the
// commitlint rule, scripts/check-changelog.ts and scripts/release-prepare.ts.
// cliff.toml maps the same names to groups; scripts/changelog.test.ts proves it.

/** The only section names a changelog entry may appear under, in output order. */
export const SECTIONS = [
  'Added',
  'Changed',
  'Deprecated',
  'Removed',
  'Fixed',
  'Security',
] as const;

export type Section = (typeof SECTIONS)[number];

/** Values accepted after `Changelog:` (case-insensitive): a section, or `skip` to hide the commit. */
export const TRAILER_VALUES: readonly string[] = [
  ...SECTIONS.map((section) => section.toLowerCase()),
  'skip',
];

const TRAILER = /^changelog:[ \t]*(.*?)[ \t]*$/i;

/** Every `Changelog:` trailer value of a commit message, as written. */
export function trailerValues(message: string): string[] {
  const values: string[] = [];
  for (const line of message.split(/\r?\n/)) {
    const value = TRAILER.exec(line)?.[1];
    if (value !== undefined) values.push(value);
  }
  return values;
}

/** The trailer values that are neither a section nor `skip`. */
export function invalidTrailerValues(message: string): string[] {
  return trailerValues(message).filter(
    (value) => !TRAILER_VALUES.includes(value.toLowerCase()),
  );
}
