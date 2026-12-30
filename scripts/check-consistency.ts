// Versions that live in two files and that Dependabot bumps separately must not drift:
// .nvmrc vs the Node image of the Dockerfile, and @playwright/test vs the Playwright
// image (its browsers must match the library). Also: every FROM is pinned by digest.
// Run: node scripts/check-consistency.ts
import { readFileSync } from 'node:fs';
import { join } from 'node:path';
export interface Source {
  /** Content of .nvmrc. */
  nvmrc: string;
  /** Content of the Dockerfile. */
  dockerfile: string;
  /** Content of package.json. */
  packageJson: string;
}
interface From {
  /** `name:tag@sha256:digest` as written. */
  reference: string;
  name: string;
  tag: string | undefined;
  digest: string | undefined;
}
const DIGEST = /^sha256:[a-f0-9]{64}$/;
/**
 * Every FROM of a Dockerfile that pulls an image, in order. `FROM base AS deps`
 * starts from an earlier stage, not from a registry image, and is skipped.
 */
export function parseFroms(dockerfile: string): From[] {
  const froms: From[] = [];
  const stages = new Set<string>();
  for (const line of dockerfile.split('\n')) {
    const match = /^FROM\s+(?:--\S+\s+)*(\S+)(?:\s+AS\s+(\S+))?/i.exec(line);
    const reference = match?.[1];
    if (reference === undefined) continue;
    const stage = match?.[2];
    const isStage = stages.has(reference);
    if (stage !== undefined) stages.add(stage);
    if (isStage) continue;
    const [nameAndTag = '', digest] = reference.split('@');
    // The tag follows the last colon after the last slash (a registry port is before it).
    const lastSlash = nameAndTag.lastIndexOf('/');
    const colon = nameAndTag.indexOf(':', lastSlash + 1);
    froms.push({
      reference,
      name: colon === -1 ? nameAndTag : nameAndTag.slice(0, colon),
      tag: colon === -1 ? undefined : nameAndTag.slice(colon + 1),
      digest,
    });
  }
  return froms;
}
function major(version: string): string | undefined {
  return /^v?(\d+)(?:\.|$|-)/.exec(version.trim())?.[1];
}
function playwrightVersion(packageJson: string): string | undefined {
  const parsed = JSON.parse(packageJson) as {
    devDependencies?: Record<string, string>;
  };
  return parsed.devDependencies?.['@playwright/test'];
}
/** Every drift between the files, one sentence each. Empty when consistent. */
export function checkConsistency(source: Source): string[] {
  const problems: string[] = [];
  const froms = parseFroms(source.dockerfile);
  if (froms.length === 0)
    problems.push('The Dockerfile has no FROM instruction');
  for (const from of froms) {
    if (from.digest === undefined || !DIGEST.test(from.digest)) {
      problems.push(`FROM ${from.reference} is not pinned by a sha256 digest`);
    }
  }
  const nvmrcMajor = major(source.nvmrc);
  const nodeFroms = froms.filter(({ name }) => /(^|\/)node$/.test(name));
  if (nodeFroms.length === 0) problems.push('No node image in the Dockerfile');
  for (const from of nodeFroms) {
    const tagMajor = major(from.tag ?? '');
    if (tagMajor !== nvmrcMajor) {
      problems.push(
        `.nvmrc says Node ${nvmrcMajor ?? '?'} but the Dockerfile uses ${from.reference.split('@')[0] ?? ''}`,
      );
    }
  }
  const library = playwrightVersion(source.packageJson);
  const images = froms.filter(({ name }) => name.endsWith('/playwright'));
  if (images.length === 0) {
    problems.push('No Playwright image in the Dockerfile');
  }
  for (const from of images) {
    const imageVersion = /^v(\d+\.\d+\.\d+)(?:-|$)/.exec(from.tag ?? '')?.[1];
    if (imageVersion === undefined || imageVersion !== library) {
      problems.push(
        `@playwright/test is ${library ?? 'missing'} but the Dockerfile uses ${from.reference.split('@')[0] ?? ''}`,
      );
    }
  }
  return problems;
}
/** CLI body: reads the files below `root`, prints the result, returns the exit code. */
export function main(root: string): number {
  const read = (file: string) => readFileSync(join(root, file), 'utf8');
  const problems = checkConsistency({
    nvmrc: read('.nvmrc'),
    dockerfile: read('Dockerfile'),
    packageJson: read('package.json'),
  });
  if (problems.length > 0) {
    console.error(problems.map((problem) => `- ${problem}`).join('\n'));
    console.error(`check-consistency: ${String(problems.length)} problem(s)`);
    return 1;
  }
  console.log('check-consistency: .nvmrc, Playwright image and digests agree');
  return 0;
}
if (import.meta.main) process.exitCode = main('.');
