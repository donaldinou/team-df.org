#!/bin/sh
# Rebuilds the 17 member SVGs: compose the layers of design/mascot/src, optimise with SVGO 3, check the result.
# usage: sh design/mascot/tools/build-members.sh <output-dir>
#   needs node and yarn (SVGO 3 runs through `yarn dlx`, which needs the network); run it in the foreground.
#   Nothing is installed in the repository. Copy the result to src/assets/mascot/members/ afterwards (see README.md).
set -e
[ -n "$1" ] || { echo "usage: $0 <output-dir>" >&2; exit 2; }
cd "$(dirname "$0")/.."
root=$(pwd)
mkdir -p "$1"
out=$(cd "$1" && pwd)
raw=$(mktemp -d)
node tools/compose.mjs --out "$raw" --prefix members/
d=$(mktemp -d); echo '{}' > "$d/package.json"; touch "$d/yarn.lock"
(cd "$d" && yarn dlx svgo@3 --config "$root/tools/svgo.config.mjs" -f "$raw/members" -o "$out" 2>&1 | grep -v YN0)
find "$d" -delete
# Checks: every df-* id and class of the composed SVG survives SVGO; no external reference, script, text or animation;
# role="img", the shared viewBox, <title> and <desc> carry the pseudo, the rank and the description verbatim (UTF-8).
status=0
node --input-type=module - "$raw/members" "$out" "$root/tools/members.json" <<'JS' || status=$?
import fs from 'node:fs';
const [rawDir, outDir, specFile] = process.argv.slice(2);
const spec = JSON.parse(fs.readFileSync(specFile, 'utf8'));
const esc = (t) => String(t).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
const tokens = (s, re) => new Set([...s.matchAll(re)].flatMap((m) => m[1].split(/\s+/)).filter((t) => t.startsWith('df-')));
let bad = 0;
for (const f of fs.readdirSync(rawDir).filter((n) => n.endsWith('.svg'))) {
  const a = fs.readFileSync(`${rawDir}/${f}`, 'utf8');
  const b = fs.readFileSync(`${outDir}/${f}`, 'utf8').replaceAll('&apos;', "'"); // SVGO writes &apos; for '
  const m = spec.members.find((e) => e.out === `members/${f}`);
  for (const [kind, re] of [['id', /\sid="([^"]*)"/g], ['class', /\sclass="([^"]*)"/g]]) {
    for (const t of tokens(a, re)) if (!tokens(b, re).has(t)) { console.error(`${f}: lost ${kind} ${t}`); bad++; }
  }
  for (const re of [/href\s*=/, /url\(/, /<script/, /<text/, /<animate/, /<set\b/, /@import/, /data:/, /<image/, /font/i, /<foreignObject/, /<metadata/]) {
    if (re.test(b)) { console.error(`${f}: forbidden construct ${re}`); bad++; }
  }
  if (!/<style>.*@supports \(--a:0\)/.test(b)) { console.error(`${f}: theme style block missing`); bad++; }
  if (m && m.lang && !new RegExp(`xml:lang="${m.lang}"`).test(b)) { console.error(`${f}: xml:lang lost`); bad++; }
  if (!/role="img"/.test(b)) { console.error(`${f}: role="img" missing`); bad++; }
  if (!/viewBox="0 0 512 640"/.test(b)) { console.error(`${f}: viewBox missing or different`); bad++; }
  if (m && m.title) {
    if (!b.includes(`>${esc(m.title)}</title>`)) { console.error(`${f}: <title> lost or changed`); bad++; }
    if (!b.includes(`>${esc(m.desc)}</desc>`)) { console.error(`${f}: <desc> lost or changed`); bad++; }
    if (!/aria-labelledby=/.test(b) || !/aria-describedby=/.test(b)) { console.error(`${f}: aria-labelledby/describedby missing`); bad++; }
  }
  console.log(`${f}  ${Buffer.byteLength(b)} B  ok`);
}
process.exit(bad ? 1 : 0);
JS
find "$raw" -delete
exit $status
