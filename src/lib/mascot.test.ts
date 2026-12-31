import { readdirSync, readFileSync } from 'node:fs';
import { describe, expect, it } from 'vitest';
import { extractMascotCss, prepareMascotSvg } from './mascot.ts';

const MEMBERS_DIR = new URL('../assets/mascot/members/', import.meta.url);
const files = readdirSync(MEMBERS_DIR)
  .filter((name) => name.endsWith('.svg'))
  .sort();
const sources = files.map((name) =>
  readFileSync(new URL(name, MEMBERS_DIR), 'utf8'),
);

/** A small illustration with the same structure as the real ones. */
const SAMPLE =
  '<svg xmlns="http://www.w3.org/2000/svg" xml:lang="fr" id="df-duck" ' +
  'aria-describedby="df-sample-desc" aria-labelledby="df-sample-title" ' +
  'class="df-duck df-member-sample" role="img" viewBox="0 0 512 640">' +
  '<title id="df-sample-title">Sample, Rank</title>' +
  '<desc id="df-sample-desc">Un canard.</desc>' +
  '<style>.df-duck .f-body{fill:#f7c51e}</style>' +
  '<g id="df-rig-body" class="df-rig-body"><path id="df-torso" class="df-torso f-body"/></g></svg>';

const ids = (svg: string): string[] =>
  [...svg.matchAll(/\sid="([^"]*)"/g)].map((match) => match[1] ?? '');

describe('prepareMascotSvg', () => {
  it('removes the <style> element', () => {
    expect(prepareMascotSvg(SAMPLE)).not.toContain('<style');
  });

  it('keeps the <style> element on request', () => {
    expect(prepareMascotSvg(SAMPLE, { keepStyle: true })).toContain('<style>');
  });

  it('keeps only the ids that the aria attributes point at', () => {
    const result = prepareMascotSvg(SAMPLE);
    expect(ids(result)).toEqual(['df-sample-title', 'df-sample-desc']);
    expect(result).toContain('aria-labelledby="df-sample-title"');
    expect(result).toContain('aria-describedby="df-sample-desc"');
  });

  it('keeps the class hooks of every removed id', () => {
    const result = prepareMascotSvg(SAMPLE);
    expect(result).toContain('class="df-rig-body"');
    expect(result).toContain('class="df-torso f-body"');
    expect(result).toContain('class="df-duck df-member-sample"');
  });

  it('turns xml:lang into lang and keeps the source text by default', () => {
    const result = prepareMascotSvg(SAMPLE);
    expect(result).not.toContain('xml:lang');
    expect(result).toContain('<svg lang="fr" ');
    expect(result).toContain('>Sample, Rank</title>');
    expect(result).toContain('>Un canard.</desc>');
  });

  it('swaps in localized text and language', () => {
    const result = prepareMascotSvg(SAMPLE, {
      title: 'Sample, Rank',
      desc: 'A duck.',
      lang: 'en',
    });
    expect(result).toContain('<svg lang="en" ');
    expect(result).toContain(
      '<title id="df-sample-title">Sample, Rank</title>',
    );
    expect(result).toContain('<desc id="df-sample-desc">A duck.</desc>');
  });

  it('escapes the localized text', () => {
    const result = prepareMascotSvg(SAMPLE, {
      title: '<b>"Tom" & Jerry</b>',
      desc: "L'été <3",
    });
    expect(result).toContain(
      '>&lt;b&gt;&quot;Tom&quot; &amp; Jerry&lt;/b&gt;</title>',
    );
    expect(result).toContain(">L'été &lt;3</desc>");
    expect(result).not.toContain('<b>');
  });

  it('adds classes to the root', () => {
    expect(prepareMascotSvg(SAMPLE, { className: 'w-24 mx-auto' })).toContain(
      'class="df-duck df-member-sample w-24 mx-auto"',
    );
  });

  it('adds a class attribute when the root has none', () => {
    const bare =
      '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1 1"></svg>';
    expect(prepareMascotSvg(bare, { className: 'duck' })).toBe(
      '<svg class="duck" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1 1"></svg>',
    );
  });

  it('adds no lang when neither the source nor the options give one', () => {
    const bare =
      '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1 1"></svg>';
    expect(prepareMascotSvg(bare)).toBe(bare);
  });

  it.each([
    ['a missing root', '<g/>', {}],
    ['a language that is not a tag', SAMPLE, { lang: 'fr"><script>' }],
    ['a class list with a quote', SAMPLE, { className: 'a" onload="x' }],
    [
      'a title with no <title> element',
      SAMPLE.replace(/<title.*?<\/title>/, ''),
      { title: 'x' },
    ],
    [
      'a desc with no <desc> element',
      SAMPLE.replace(/<desc.*?<\/desc>/, ''),
      { desc: 'x' },
    ],
  ])('throws on %s', (_label, svg, options) => {
    expect(() => prepareMascotSvg(svg, options)).toThrow();
  });
});

describe('the 17 member illustrations', () => {
  const prepared = sources.map((source) => prepareMascotSvg(source));

  it('are all there', () => {
    expect(files).toHaveLength(17);
  });

  it('have no <style> element, no xml:lang and no inline style left', () => {
    for (const svg of prepared) {
      expect(svg).not.toMatch(/<style|xml:lang|\sstyle=/);
    }
  });

  it('share no id when inlined in one page', () => {
    const all = prepared.flatMap(ids);
    expect(new Set(all).size).toBe(all.length);
    expect(all).toHaveLength(17 * 2);
  });

  it('wire role, title and desc to existing ids', () => {
    for (const svg of prepared) {
      const root = /^<svg[^>]*>/.exec(svg)?.[0] ?? '';
      expect(root).toContain('role="img"');
      const labelled = /aria-labelledby="([^"]*)"/.exec(root)?.[1] ?? '';
      const described = /aria-describedby="([^"]*)"/.exec(root)?.[1] ?? '';
      expect(ids(svg)).toEqual([labelled, described]);
      expect(svg).toMatch(new RegExp(`<title id="${labelled}">[^<]+</title>`));
      expect(svg).toMatch(new RegExp(`<desc id="${described}">[^<]+</desc>`));
    }
  });

  it('keep every class hook of the source', () => {
    sources.forEach((source, index) => {
      const hooks = (svg: string): string[] =>
        [...svg.matchAll(/\sclass="([^"]*)"/g)].map((match) => match[1] ?? '');
      expect(hooks(prepared[index] ?? '')).toEqual(hooks(source));
    });
  });
});

describe('extractMascotCss', () => {
  const svg = (css: string): string => `<svg><style>${css}</style></svg>`;

  it('writes the plain rules, then the same rules inside @supports', () => {
    const css = extractMascotCss([
      svg(
        '.df-duck .f-body{fill:#f7c51e}@supports (--a:0){.df-duck .f-body{fill:var(--df-body,#f7c51e)}}',
      ),
    ]);
    const plain = css.indexOf('.df-duck .f-body {\n  fill: #f7c51e;');
    const supports = css.indexOf('@supports (--a: 0) {');
    expect(plain).toBeGreaterThan(0);
    expect(supports).toBeGreaterThan(plain);
    expect(css).toContain(
      '  .df-duck .f-body {\n    fill: var(--df-body, #f7c51e);\n  }',
    );
    expect(css.endsWith('}\n')).toBe(true);
  });

  it('merges rules of several illustrations without duplicates', () => {
    const rule = '.df-duck .f-body{fill:#f7c51e}';
    const css = extractMascotCss([svg(rule), svg(rule), svg(rule)]);
    expect(css.match(/\.df-duck \.f-body \{/g)).toHaveLength(1);
  });

  it('splits selector lists and lets the last declaration of one file win', () => {
    const css = extractMascotCss([
      svg(
        '.df-duck .ol,.df-duck .ol-l{stroke-width:9;stroke:#000}.df-duck .ol-l{stroke-width:13}',
      ),
    ]);
    expect(css).toContain(
      '.df-duck .ol {\n  stroke-width: 9;\n  stroke: #000;\n}',
    );
    expect(css).toContain(
      '.df-duck .ol-l {\n  stroke-width: 13;\n  stroke: #000;\n}',
    );
  });

  it('puts member rules after the generic ones and sorts them', () => {
    const css = extractMascotCss([
      svg(
        '.df-duck.df-member-kiwi .f-body{fill:#111}.df-duck .f-zzz{fill:#222}.df-duck .f-aaa{fill:#333}',
      ),
    ]);
    const order = ['.f-aaa', '.f-zzz', '.df-member-kiwi .f-body'].map((part) =>
      css.indexOf(part),
    );
    expect(order).toEqual([...order].sort((a, b) => a - b));
    expect(order[0]).toBeGreaterThan(0);
  });

  it('shortens hex colours and spaces the commas of var()', () => {
    const css = extractMascotCss([
      svg('@supports (--a:0){.df-duck .f-eye{fill:var(--df-eye,#ffffff)}}'),
    ]);
    expect(css).toContain('fill: var(--df-eye, #fff);');
    expect(css).not.toContain('#ffffff');
  });

  it('keeps hex colours that cannot be shortened', () => {
    expect(extractMascotCss([svg('.df-duck .f-a{fill:#f7c51e}')])).toContain(
      '#f7c51e',
    );
  });

  it('throws when two illustrations disagree on a value', () => {
    expect(() =>
      extractMascotCss([
        svg('.df-duck .f-body{fill:#111111}'),
        svg('.df-duck .f-body{fill:#222222}'),
      ]),
    ).toThrow('Conflicting fill for .df-duck .f-body');
  });

  it.each([
    ['an @media rule', '@media print{.df-duck .f-a{fill:#111}}'],
    [
      'another @supports condition',
      '@supports (display:grid){.df-duck .f-a{fill:#111}}',
    ],
  ])('throws on %s', (_label, css) => {
    expect(() => extractMascotCss([svg(css)])).toThrow('Unexpected CSS');
  });

  it('accepts an illustration without a style element', () => {
    expect(extractMascotCss(['<svg></svg>'])).toContain('@supports (--a: 0) {');
  });

  describe('on the 17 member illustrations', () => {
    const css = extractMascotCss(sources);

    it('has a plain and a themed rule for every colour class they use', () => {
      const classes = new Set(
        sources.flatMap((source) =>
          [...source.matchAll(/\sclass="([^"]*)"/g)]
            .flatMap((match) => (match[1] ?? '').split(' '))
            .filter((name) => /^(f|s)-/.test(name)),
        ),
      );
      expect(classes.size).toBeGreaterThan(30);
      for (const name of classes) {
        expect(css, name).toMatch(
          new RegExp(`\\.${name} \\{\\n {2}(fill|stroke): #`),
        );
        expect(css, name).toMatch(
          new RegExp(`\\.${name} \\{\\n {4}(fill|stroke): var\\(--df-`),
        );
      }
    });

    it('holds no <style> markup and no dangling hex', () => {
      expect(css).not.toContain('<style');
      expect(css).not.toMatch(/#([0-9a-f])\1([0-9a-f])\2([0-9a-f])\3\b/i);
    });
  });
});
