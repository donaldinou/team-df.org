// Validates the changelog format: the output git-cliff would produce now AND the committed
// CHANGELOG.md, both parsed with the keep-a-changelog library.
// Rules: Unreleased (when present) comes first, versions are unique SemVer >= 2.0.0 in
// descending order, dates are ISO (YYYY-MM-DD), only the six Keep a Changelog sections.
// Run: node scripts/check-changelog.ts [--tag vX.Y.Z]
// With --tag, both changelogs must also contain that release.
import { execFileSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import { join } from 'node:path';
import { parser } from 'keep-a-changelog';
import type { SemVer } from 'semver';
import { SECTIONS } from '../config/changelog.ts';

const UNRELEASED_HEADING = /^## \[Unreleased\]$/;
const RELEASE_HEADING = /^## \[[^\]]+\] - \d{4}-\d{2}-\d{2}$/;
const SECTION_NAMES: readonly string[] = SECTIONS;

/** Problems of one changelog text. Empty when it is valid. */
export function validateChangelog(
  markdown: string,
  options: { tag?: string | undefined } = {},
): string[] {
  const problems: string[] = [];
  for (const line of markdown.split('\n')) {
    if (
      line.startsWith('## ') &&
      !UNRELEASED_HEADING.test(line) &&
      !RELEASE_HEADING.test(line)
    ) {
      problems.push(
        `release heading must be "## [Unreleased]" or "## [x.y.z] - YYYY-MM-DD": ${line}`,
      );
    }
    if (line.startsWith('### ')) {
      const name = line.slice(4).trim();
      if (!SECTION_NAMES.includes(name)) {
        problems.push(`section "${name}" is not one of ${SECTIONS.join(', ')}`);
      }
    }
  }
  let changelog;
  try {
    changelog = parser(markdown, { autoSortReleases: false });
  } catch (error) {
    problems.push(error instanceof Error ? error.message : String(error));
    return problems;
  }
  const seen = new Set<string>();
  let previous: SemVer | undefined;
  for (const [index, release] of changelog.releases.entries()) {
    const parsed = release.parsedVersion;
    if (parsed === undefined) {
      // The library reads a heading without a valid SemVer as "Unreleased".
      if (release.date !== undefined) {
        problems.push('a dated release has no valid SemVer version');
      } else if (index !== 0) {
        problems.push('Unreleased must be the first section');
      }
      continue;
    }
    if (Number.isNaN(release.date?.getTime())) {
      problems.push(`release ${parsed.version} has no valid ISO date`);
    }
    if (parsed.major < 2) {
      problems.push(
        `release ${parsed.version} is below 2.0.0 (the 1.x history is not listed)`,
      );
    }
    if (seen.has(parsed.version)) {
      problems.push(`release ${parsed.version} appears twice`);
    }
    seen.add(parsed.version);
    if (previous !== undefined && parsed.compare(previous) >= 0) {
      problems.push(
        `release ${parsed.version} must come before ${previous.version} (newest first)`,
      );
    }
    previous = parsed;
  }
  if (options.tag !== undefined) {
    const wanted = options.tag.replace(/^v/, '');
    if (!seen.has(wanted)) {
      problems.push(`release ${options.tag} is missing`);
    }
  }
  return problems;
}

export interface CliffOptions {
  /** Repository to read, also the working directory (it holds cliff.toml). */
  root: string;
  /** git-cliff binary. Defaults to the one installed in `root`. */
  cliff?: string | undefined;
}

/** Runs the local git-cliff binary and returns what it prints, in memory. */
export function runCliff(
  args: readonly string[],
  { root, cliff }: CliffOptions,
): string {
  return execFileSync(
    cliff ?? join(root, 'node_modules', '.bin', 'git-cliff'),
    args,
    {
      cwd: root,
      encoding: 'utf8',
      maxBuffer: 16 * 1024 * 1024,
      stdio: ['ignore', 'pipe', 'pipe'],
    },
  );
}

/** Reads `--tag vX.Y.Z` from the arguments. */
export function parseArgs(args: readonly string[]): {
  tag: string | undefined;
  error: string | undefined;
} {
  const index = args.indexOf('--tag');
  if (index === -1) return { tag: undefined, error: undefined };
  const tag = args[index + 1];
  if (tag === undefined || !/^v\d+\.\d+\.\d+$/.test(tag)) {
    return { tag: undefined, error: '--tag needs a value like v2.0.0' };
  }
  return { tag, error: undefined };
}

/** CLI body: prints the result and returns the process exit code. */
export function main(
  args: readonly string[],
  options: CliffOptions = { root: '.' },
): number {
  const { root } = options;
  const { tag, error } = parseArgs(args);
  if (error !== undefined) {
    console.error(`check-changelog: ${error}`);
    return 2;
  }
  const problems: string[] = [];
  const committedPath = join(root, 'CHANGELOG.md');
  if (existsSync(committedPath)) {
    for (const problem of validateChangelog(
      readFileSync(committedPath, 'utf8'),
      { tag },
    )) {
      problems.push(`CHANGELOG.md: ${problem}`);
    }
  } else {
    problems.push('CHANGELOG.md does not exist (run yarn changelog)');
  }
  for (const problem of validateChangelog(runCliff([], options), { tag })) {
    problems.push(`git-cliff output: ${problem}`);
  }
  if (problems.length > 0) {
    console.error(problems.map((problem) => `- ${problem}`).join('\n'));
    console.error(`check-changelog: ${String(problems.length)} problem(s)`);
    return 1;
  }
  console.log(
    `check-changelog: CHANGELOG.md and the git-cliff output are valid Keep a Changelog 1.1.0${tag === undefined ? '' : ` with ${tag}`}`,
  );
  return 0;
}

if (import.meta.main) process.exitCode = main(process.argv.slice(2));
