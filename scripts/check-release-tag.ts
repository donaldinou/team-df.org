// Checks that a release tag may be released or deployed: a SemVer vX.Y.Z tag (plus an
// optional pre-release part such as -rc.1 when allowed) that equals v + the version in
// package.json. Shared by release.yml and deploy.yml, and free of dependencies so a
// workflow can run it before `yarn install`.
// Run: node scripts/check-release-tag.ts <tag> [--allow-prerelease]
import { readFileSync } from 'node:fs';

const PACKAGE_JSON = new URL('../package.json', import.meta.url);
const NUMBER = String.raw`(?:0|[1-9]\d*)`;
const CORE = String.raw`(${NUMBER}\.${NUMBER}\.${NUMBER})`;
// SemVer 2.0.0 pre-release: dot-separated identifiers of [0-9A-Za-z-], numeric ones
// without a leading zero.
const IDENTIFIER = String.raw`(?:0|[1-9]\d*|\d*[A-Za-z-][0-9A-Za-z-]*)`;
const FINAL_TAG = new RegExp(`^v${CORE}$`);
const PRERELEASE_TAG = new RegExp(
  `^v${CORE}-${IDENTIFIER}(?:\\.${IDENTIFIER})*$`,
);

/** Why `tag` is refused, one line each; empty when it is accepted. */
export function releaseTagProblems(
  tag: string,
  packageVersion: string,
  allowPrerelease = false,
): string[] {
  const final = FINAL_TAG.exec(tag);
  const prerelease = PRERELEASE_TAG.exec(tag);
  const core = final?.[1] ?? (allowPrerelease ? prerelease?.[1] : undefined);
  if (core === undefined) {
    return [
      prerelease === null
        ? `the tag ${tag} is not a SemVer vX.Y.Z tag`
        : `the tag ${tag} is a pre-release, only a vX.Y.Z tag is accepted here`,
    ];
  }
  if (core !== packageVersion) {
    return [
      `the tag ${tag} does not match package.json version ${packageVersion} (run yarn release:prepare)`,
    ];
  }
  return [];
}

function readPackageVersion(packageJson: URL): string {
  const parsed = JSON.parse(readFileSync(packageJson, 'utf8')) as {
    version?: unknown;
  };
  if (typeof parsed.version !== 'string') {
    throw new Error('package.json has no "version" field');
  }
  return parsed.version;
}

/** CLI body: prints the result and returns the process exit code. */
export function main(
  args: readonly string[],
  packageJson: URL = PACKAGE_JSON,
): number {
  const tag = args.find((arg) => !arg.startsWith('--'));
  if (tag === undefined) {
    console.error(
      'usage: node scripts/check-release-tag.ts <tag> [--allow-prerelease]',
    );
    return 2;
  }
  const problems = releaseTagProblems(
    tag,
    readPackageVersion(packageJson),
    args.includes('--allow-prerelease'),
  );
  for (const problem of problems) console.error(`::error::${problem}`);
  if (problems.length > 0) return 1;
  console.log(`check-release-tag: ${tag} is acceptable`);
  return 0;
}

if (import.meta.main) process.exitCode = main(process.argv.slice(2));
