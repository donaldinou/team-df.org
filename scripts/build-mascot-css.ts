// Writes src/styles/mascot.generated.css: the <style> rules of the 17 member
// illustrations of src/assets/mascot/members/, merged into one stylesheet
// (a <style> element is not allowed by the CSP of the site).
// Run: yarn mascot:css   (node scripts/build-mascot-css.ts)
import { readdirSync, readFileSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { extractMascotCss } from '../src/lib/mascot.ts';

const MEMBERS_DIR = 'src/assets/mascot/members';
export const OUTPUT = 'src/styles/mascot.generated.css';

/** The stylesheet for the illustrations below `root`, in file name order. */
export function buildMascotCss(root: string): string {
  const dir = join(root, MEMBERS_DIR);
  const files = readdirSync(dir)
    .filter((name) => name.endsWith('.svg'))
    .sort();
  return extractMascotCss(
    files.map((name) => readFileSync(join(dir, name), 'utf8')),
  );
}

/** CLI body: writes the stylesheet below `root` and returns the exit code. */
export function main(root: string): number {
  const css = buildMascotCss(root);
  writeFileSync(join(root, OUTPUT), css);
  console.log(`mascot:css: wrote ${OUTPUT} (${String(css.length)} bytes)`);
  return 0;
}

if (import.meta.main) process.exitCode = main('.');
