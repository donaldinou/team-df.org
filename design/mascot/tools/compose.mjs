#!/usr/bin/env node
// compose.mjs: assemble the Team DF duck (base + expression + accessory layers) into one SVG per member.
// Plain Node, no dependency. Reads tools/members.json, src/palette.json, src/base/*, src/expressions/*,
// src/accessories/*. Output is NOT optimised: run SVGO afterwards (tools/build-base.sh does both).
//
//   node tools/compose.mjs [--spec tools/members.json] [--src src] [--out svg]
//                          [--prefix base/]   only entries whose "out" starts with this prefix
//                          [--anchors]        draw the anchor overlay (debug renders only)
//                          [--no-ids]         drop id="df-*" attributes, keep the matching classes
//
// Member entries (tools/members.json) may add pseudo, rank, title, desc, lang (written as xml:lang) and items[] (DECIDED / PROPOSAL per costume part).
// Conventions (layers, anchors, slots, colour roles): src/CONVENTIONS.md.
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(here, '..');

const SLOTS = ['back', 'outfit', 'wing-left', 'wing-right', 'head-back', 'head-front', 'front'];
const PARTS = ['eyes', 'beak', 'cheeks']; // 'cheeks' is optional in an expression file
const OUTLINES = {
  ol: 'stroke-width:9',
  'ol-m': 'stroke-width:6',
  'ol-s': 'stroke-width:4',
  'ol-l': 'stroke-width:13',
  'ol-out': 'stroke-width:18;paint-order:stroke', // outline drawn outside the fill only
};

// ---------------------------------------------------------------- args
function parseArgs(argv) {
  const o = { spec: path.join(here, 'members.json'), src: path.join(root, 'src'), out: path.join(root, 'svg'), prefix: '', anchors: false, noIds: false };
  for (let i = 0; i < argv.length; i++) {
    const a = argv[i];
    if (a === '--spec') o.spec = path.resolve(argv[++i]);
    else if (a === '--src') o.src = path.resolve(argv[++i]);
    else if (a === '--out') o.out = path.resolve(argv[++i]);
    else if (a === '--prefix') o.prefix = argv[++i];
    else if (a === '--anchors') o.anchors = true;
    else if (a === '--no-ids') o.noIds = true;
    else throw new Error(`unknown option ${a}`);
  }
  return o;
}

// ---------------------------------------------------------------- tiny XML helpers (our own fragments only)
const stripComments = (s) => s.replace(/<!--[\s\S]*?-->/g, '');

function rootInner(xml, file) {
  const s = stripComments(xml);
  const open = s.match(/<svg\b[^>]*>/);
  const close = s.lastIndexOf('</svg>');
  if (!open || close < 0) throw new Error(`${file}: no <svg> root`);
  return s.slice(open.index + open[0].length, close).trim();
}

function parseAttrs(str) {
  const attrs = {};
  for (const m of str.matchAll(/([\w:-]+)="([^"]*)"/g)) attrs[m[1]] = m[2];
  return attrs;
}

const attrString = (attrs) => Object.entries(attrs).map(([k, v]) => ` ${k}="${v}"`).join('');

// Top-level elements of a fragment: [{ tag, attrs, inner }]
function topLevel(xml, file) {
  const out = [];
  const re = /<(\/?)([A-Za-z][\w:-]*)((?:[^>"']|"[^"]*"|'[^']*')*?)(\/?)>/g;
  let depth = 0;
  let cur = null;
  for (const m of xml.matchAll(re)) {
    const [raw, closing, tag, attrStr, selfClose] = m;
    if (closing) {
      depth--;
      if (depth < 0) throw new Error(`${file}: unbalanced </${tag}>`);
      if (depth === 0) {
        cur.inner = xml.slice(cur.innerStart, m.index);
        out.push({ tag: cur.tag, attrs: cur.attrs, inner: cur.inner });
        cur = null;
      }
    } else if (selfClose) {
      if (depth === 0) out.push({ tag, attrs: parseAttrs(attrStr), inner: '', self: true });
    } else {
      if (depth === 0) cur = { tag, attrs: parseAttrs(attrStr), innerStart: m.index + raw.length };
      depth++;
    }
  }
  if (depth !== 0) throw new Error(`${file}: unbalanced tags`);
  return out;
}

const build = (tag, attrs, inner) => (inner || tag !== 'g' ? `<${tag}${attrString(attrs)}>${inner}</${tag}>` : `<${tag}${attrString(attrs)}/>`);
const rebuild = (el) => (el.self ? `<${el.tag}${attrString(el.attrs)}/>` : build(el.tag, el.attrs, el.inner));
const round = (n) => Math.round(n * 1000) / 1000;
const esc = (t) => String(t).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
const STATUSES = ['DECIDED', 'PROPOSAL'];
// Member entries may carry "pseudo", "rank", "title", "desc", "lang" and "items" (what is DECIDED or a PROPOSAL, and why).
// Sanity checks so that the spec and the drawing cannot drift apart.
function checkMember(m) {
  if (m.title && !(m.pseudo && m.rank && m.title.includes(m.pseudo) && m.title.includes(m.rank))) {
    throw new Error(`${m.id}: "title" must contain the pseudo and the rank verbatim`);
  }
  if (m.title && !m.desc) throw new Error(`${m.id}: "title" without "desc"`);
  if (!m.items) return;
  const used = new Set();
  for (const it of m.items) {
    if (!STATUSES.includes(it.status)) throw new Error(`${m.id}: item "${it.item}" has status "${it.status}" (allowed: ${STATUSES.join(', ')})`);
    if (!it.reason) throw new Error(`${m.id}: item "${it.item}" has no reason`);
    for (const a of it.accessories || []) used.add(a);
  }
  for (const a of m.accessories || []) if (!used.has(a)) throw new Error(`${m.id}: accessory "${a}" is not covered by any item`);
  for (const a of used) if (!(m.accessories || []).includes(a)) throw new Error(`${m.id}: item lists accessory "${a}" that the member does not use`);
}

function readFragment(file) {
  if (!fs.existsSync(file)) throw new Error(`missing layer file ${file}`);
  return topLevel(rootInner(fs.readFileSync(file, 'utf8'), file), file);
}

// ---------------------------------------------------------------- composition
function composeMember(m, ctx) {
  const { src, spec, palette, anchors } = ctx;
  checkMember(m);
  const variant = (spec.variants || {})[m.variant || 'default'];
  if (!variant) throw new Error(`${m.id}: unknown variant "${m.variant}"`);

  // base layers
  const bodyEls = readFragment(path.join(src, 'base', 'body.svg'));
  const wingEls = readFragment(path.join(src, 'base', 'wings.svg'));
  const headEls = readFragment(path.join(src, 'base', 'head.svg'));
  const wing = (side) => {
    const el = wingEls.find((e) => e.attrs.id === `df-wing-${side}`);
    if (!el) throw new Error(`src/base/wings.svg: no #df-wing-${side}`);
    return el;
  };

  // accessories: gather the content of every slot, in spec order
  const slots = Object.fromEntries(SLOTS.map((s) => [s, []]));
  for (const name of m.accessories || []) {
    const els = readFragment(path.join(src, 'accessories', `${name}.svg`));
    for (const el of els) {
      const slot = el.attrs['data-layer'];
      if (!SLOTS.includes(slot)) throw new Error(`accessory ${name}: unknown or missing data-layer "${slot}" (allowed: ${SLOTS.join(', ')})`);
      const { 'data-layer': _drop, ...rest } = el.attrs;
      rest.class = `df-acc df-acc-${name}${rest.class ? ' ' + rest.class : ''}`;
      slots[slot].push(build(el.tag, rest, el.inner));
    }
  }
  const slot = (name) => slots[name].join('');
  const layer = (name) => (slots[name].length ? `<g id="df-layer-${name}">${slot(name)}</g>` : '');

  // expression: one file, or { base, eyes, beak, cheeks } to mix parts of several files
  let exprXml = '';
  let exprName = '';
  if (m.expression) {
    const o = typeof m.expression === 'string' ? { base: m.expression } : m.expression;
    exprName = o.base || o.eyes || o.beak;
    const loaded = {};
    const load = (n) => (loaded[n] ||= readFragment(path.join(src, 'expressions', `${n}.svg`)));
    for (const part of PARTS) {
      const from = o[part] || o.base;
      if (!from) continue;
      const el = load(from).find((e) => e.attrs['data-part'] === part);
      if (!el) {
        if (part === 'cheeks') continue;
        throw new Error(`expression ${from}: no data-part="${part}"`);
      }
      const { 'data-part': _drop, ...rest } = el.attrs;
      exprXml += build(el.tag, rest, el.inner);
    }
  }

  // variant transforms (small / young): whole duck scaled about the ground point, head scaled about the neck
  const [gx, gy] = anchors.ground;
  const [nx, ny] = anchors.points.neck || [256, 336];
  const s = variant.scale ?? 1;
  const h = variant.head ?? 1;
  const tx = gx * (1 - s);
  const ty = gy * (1 - s);
  const bodyT = s === 1 ? '' : ` transform="translate(${round(tx)} ${round(ty)}) scale(${round(s)})"`;
  const headT = s === 1 && h === 1 ? '' : ` transform="translate(${round(s * nx * (1 - h) + tx)} ${round(s * ny * (1 - h) + ty)}) scale(${round(s * h)})"`;

  const wingXml = (side) => {
    const el = wing(side);
    return build('g', el.attrs, el.inner + slot(`wing-${side}`));
  };

  // The variant transform sits on a separate <g class="df-fit"> so that CSS can animate the rig groups
  // (a CSS transform would replace a transform attribute on the same element).
  const fit = (t, inner) => (t ? `<g class="df-fit"${t}>${inner}</g>` : inner);
  let svg = '';
  svg += fit(
    bodyT,
    `<g id="df-rig-body">${layer('back')}${bodyEls.map(rebuild).join('')}${layer('outfit')}${wingXml('left')}${wingXml('right')}</g>`,
  );
  svg += fit(
    headT,
    `<g id="df-rig-head">${layer('head-back')}${headEls.map(rebuild).join('')}` +
      (exprXml ? `<g id="df-expression" class="df-expr-${exprName}">${exprXml}</g>` : '') +
      `${layer('head-front')}</g>`,
  );
  svg += slots.front.length ? fit(bodyT, `<g id="df-layer-front">${slot('front')}</g>`) : '';
  if (ctx.anchorsOverlay) svg += anchorOverlay(anchors);

  const dropIds = ctx.noIds || m.ids === false;
  svg = addIdClasses(svg, dropIds);

  const style = buildStyle(svg, palette, m.colors || {}, m.id);
  const cls = ['df-duck', `df-variant-${m.variant || 'default'}`, m.id ? `df-member-${m.id}` : ''].filter(Boolean).join(' ');
  // A member with a title gets <title> + <desc> wired with aria-labelledby / aria-describedby (ids are unique per member);
  // otherwise the plain aria-label is used (base ducks).
  let a11y = ` role="img" aria-label="${esc(m.label || 'Team DF duck')}"`;
  let docs = '';
  if (m.title) {
    const tid = `df-${m.id}-title`;
    const did = `df-${m.id}-desc`;
    a11y = ` role="img" aria-labelledby="${tid}" aria-describedby="${did}"`;
    docs = `<title id="${tid}">${esc(m.title)}</title><desc id="${did}">${esc(m.desc)}</desc>`;
  }
  const lang = m.lang ? ` xml:lang="${esc(m.lang)}"` : ''; // SVGO keeps xml:lang and drops lang
  return `<svg xmlns="http://www.w3.org/2000/svg"${dropIds ? '' : ' id="df-duck"'} class="${cls}"${lang} viewBox="${anchors.viewBox}"${a11y}>${docs}${style}${svg}</svg>\n`;
}

// every id="df-x" also gets class "df-x" (stable CSS hook that survives several inline copies on one page)
function addIdClasses(svg, dropIds) {
  return svg.replace(/<([a-zA-Z][\w:-]*)((?:\s+[\w:-]+="[^"]*")*)\s*(\/?)>/g, (all, tag, attrStr, sc) => {
    const attrs = parseAttrs(attrStr);
    const id = attrs.id;
    if (!id || !id.startsWith('df-')) return all;
    const classes = new Set((attrs.class || '').split(/\s+/).filter(Boolean));
    classes.add(id);
    const next = {};
    if (!dropIds) next.id = id;
    next.class = [...classes].join(' ');
    for (const [k, v] of Object.entries(attrs)) if (k !== 'id' && k !== 'class') next[k] = v;
    return `<${tag}${attrString(next)}${sc ? '/' : ''}>`;
  });
}

// One <style>: plain rules first (read by every renderer), then the same rules with var() inside @supports.
// (resvg and similar tools paint var() fills black, so the plain rule must exist.)
function buildStyle(svg, palette, overrides, id) {
  const tokens = new Set();
  for (const m of svg.matchAll(/class="([^"]*)"/g)) for (const t of m[1].split(/\s+/)) tokens.add(t);
  const plain = [];
  const themed = [];
  // A <style> inside an inline SVG applies to the whole page. A role that this member overrides is therefore written
  // under .df-duck.df-member-<id> (higher specificity), so that ducks with other colours can share one page.
  const sel = (role, t) => (overrides[role] ? `.df-duck.df-member-${id} .${t}` : `.df-duck .${t}`);
  for (const t of [...tokens].sort()) {
    if (OUTLINES[t]) {
      const base = 'stroke-linecap:round;stroke-linejoin:round;' + OUTLINES[t];
      const hex = overrides.outline || palette.outline;
      plain.push(`${sel('outline', t)}{stroke:${hex};${base}}`);
      themed.push(`${sel('outline', t)}{stroke:var(--df-outline,${hex})}`);
      continue;
    }
    const mm = t.match(/^([fs])-([a-z0-9-]+)$/);
    if (!mm) continue;
    const role = mm[2];
    const hex = overrides[role] || palette[role];
    if (!hex) throw new Error(`${id}: class "${t}" uses unknown colour role "${role}" (add it to src/palette.json)`);
    const prop = mm[1] === 'f' ? 'fill' : 'stroke';
    plain.push(`${sel(role, t)}{${prop}:${hex}}`);
    themed.push(`${sel(role, t)}{${prop}:var(--df-${role},${hex})}`);
  }
  if (!plain.length) return '';
  return `<style>${plain.join('')}@supports (--a:0){${themed.join('')}}</style>`;
}
// Debug overlay: one coloured marker per anchor point and a dashed box per region (no text, no fonts).
function anchorOverlay(anchors) {
  let out = '<g id="df-anchors" fill="none" stroke-width="2">';
  Object.entries(anchors.boxes || {}).forEach(([, [x, y, w, h]], i) => {
    out += `<rect x="${x}" y="${y}" width="${w}" height="${h}" stroke="hsl(${(i * 47) % 360} 90% 40%)" stroke-dasharray="6 5" opacity=".7"/>`;
  });
  Object.entries(anchors.points || {}).forEach(([, [x, y]], i) => {
    const c = `hsl(${(i * 137) % 360} 95% 45%)`;
    out += `<g stroke="${c}"><circle cx="${x}" cy="${y}" r="7" fill="#fff" fill-opacity=".6"/><path d="M${x - 14} ${y}h28M${x} ${y - 14}v28"/></g>`;
  });
  return out + '</g>';
}

// ---------------------------------------------------------------- main
function main() {
  const opt = parseArgs(process.argv.slice(2));
  const spec = JSON.parse(fs.readFileSync(opt.spec, 'utf8'));
  const palette = JSON.parse(fs.readFileSync(path.join(opt.src, 'palette.json'), 'utf8'));
  delete palette.$comment;
  const anchors = JSON.parse(fs.readFileSync(path.join(opt.src, 'base', 'anchors.json'), 'utf8'));
  const ctx = { src: opt.src, spec, palette, anchors, anchorsOverlay: opt.anchors, noIds: opt.noIds };
  let count = 0;
  for (const m of spec.members) {
    if (!m.out.startsWith(opt.prefix)) continue;
    const file = path.join(opt.out, m.out);
    fs.mkdirSync(path.dirname(file), { recursive: true });
    const svg = composeMember(m, ctx);
    fs.writeFileSync(file, svg);
    console.log(`${m.out}  ${Buffer.byteLength(svg)} B`);
    count++;
  }
  if (!count) throw new Error(`no member matches prefix "${opt.prefix}"`);
}

try {
  main();
} catch (e) {
  console.error(`compose: ${e.message}`);
  process.exit(1);
}
