// Prepares a release in the working tree: writes the version into package.json and
// regenerates CHANGELOG.md for the tag. It never commits, tags or pushes: it prints the
// commit message and the command to publish the GitHub Release, for a human to run.
// Run: yarn release:prepare <x.y.z>
import { execFileSync } from 'node:child_process';
import { readFileSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import semver from 'semver';
import { runCliff, validateChangelog } from './check-changelog.ts';
import type { CliffOptions } from './check-changelog.ts';

/** The release version typed by the maintainer: plain x.y.z, no `v`, no pre-release. */
export function parseReleaseVersion(input: string | undefined): string {
  if (input === undefined || !/^\d+\.\d+\.\d+$/.test(input)) {
    throw new Error(
      `the version must look like 2.1.0 (SemVer x.y.z, no "v" prefix), got ${input === undefined ? 'nothing' : `"${input}"`}`,
    );
  }
  if (semver.valid(input) === null) {
    throw new Error(`"${input}" is not a valid SemVer version`);
  }
  return input;
}

/**
 * Fails unless `next` can be released: not below the version in package.json (equal is
 * fine because package.json already says 2.0.0 before the first release) and strictly
 * above every release tag that exists (the 1.x tags are not releases of this product).
 */
export function assertReleasable(
  next: string,
  current: string,
  tags: readonly string[],
): void {
  if (semver.lt(next, current)) {
    throw new Error(
      `the new version ${next} is lower than the current ${current}`,
    );
  }
  const released = tags
    .map((tag) => semver.valid(tag))
    .filter((version): version is string => version !== null)
    .filter((version) => semver.major(version) >= 2)
    .sort(semver.compare)
    .at(-1);
  if (released !== undefined && !semver.gt(next, released)) {
    throw new Error(
      `the new version ${next} must be greater than the latest release v${released}`,
    );
  }
}

/** The package.json text with its version replaced, everything else byte for byte. */
export function setPackageVersion(
  packageJson: string,
  version: string,
): string {
  const pattern = /^(\s*"version":\s*")[^"]*(")/m;
  if (!pattern.test(packageJson)) {
    throw new Error('package.json has no "version" field');
  }
  return packageJson.replace(pattern, `$1${version}$2`);
}

/** Version field of a package.json text. */
export function readPackageVersion(packageJson: string): string {
  const version = (JSON.parse(packageJson) as { version?: unknown }).version;
  if (typeof version !== 'string') {
    throw new Error('package.json has no "version" field');
  }
  return version;
}

/** Commit message the maintainer should use for the release preparation. */
export function releaseCommitMessage(version: string): string {
  return `chore(release): v${version}`;
}

/** Command that publishes the GitHub Release (a human runs it: the workflows listen for it). */
export function releaseCommand(version: string): string {
  return `gh release create v${version} --target 2.x --title v${version} --notes "Release notes are written by the release workflow."`;
}

/** Writes package.json and CHANGELOG.md in `options.root` and returns the follow-up text. */
export function prepareRelease(version: string, options: CliffOptions): string {
  const packagePath = join(options.root, 'package.json');
  const before = readFileSync(packagePath, 'utf8');
  const tag = `v${version}`;
  const tags = execFileSync('git', ['tag', '--list', 'v*'], {
    cwd: options.root,
    encoding: 'utf8',
  })
    .split('\n')
    .filter((line) => line !== '');
  if (tags.includes(tag)) throw new Error(`the tag ${tag} already exists`);
  assertReleasable(version, readPackageVersion(before), tags);
  // Generate first: nothing is written if git-cliff fails or its output is invalid.
  const changelog = runCliff(['--tag', tag], options);
  const problems = validateChangelog(changelog, { tag });
  if (problems.length > 0) {
    throw new Error(
      `the generated changelog is invalid:\n- ${problems.join('\n- ')}`,
    );
  }
  writeFileSync(packagePath, setPackageVersion(before, version));
  writeFileSync(join(options.root, 'CHANGELOG.md'), changelog);
  return [
    `Prepared ${tag}: package.json and CHANGELOG.md are updated, nothing is committed.`,
    '',
    'Next steps (open a pull request, then publish the release by hand):',
    `  git add package.json CHANGELOG.md && git commit -m "${releaseCommitMessage(version)}"`,
    `  ${releaseCommand(version)}`,
  ].join('\n');
}

/** CLI body: prints the result and returns the process exit code. */
export function main(
  args: readonly string[],
  options: CliffOptions = { root: '.' },
): number {
  try {
    const version = parseReleaseVersion(args[0]);
    console.log(prepareRelease(version, options));
    return 0;
  } catch (error) {
    console.error(
      `release-prepare: ${error instanceof Error ? error.message : String(error)}`,
    );
    return 1;
  }
}

if (import.meta.main) process.exitCode = main(process.argv.slice(2));
