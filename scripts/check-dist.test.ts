import {
  mkdirSync,
  mkdtempSync,
  readFileSync,
  rmSync,
  writeFileSync,
} from 'node:fs';
import { tmpdir } from 'node:os';
import { dirname, join } from 'node:path';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { CONTACT_PARTS, SITE_URL } from '../config/site.ts';
import {
  REQUIRED_FILES,
  checkDist,
  findCspViolations,
  findAddressLeaks,
  findFixtureLeaks,
  findMissingFiles,
  findMissingImages,
  findSeoProblems,
  fixtureTexts,
  main,
} from './check-dist.ts';

interface PageOptions {
  lang?: string;
  title?: string;
  description?: string;
  head?: string;
  body?: string;
}

const HREFLANGS = `
  <link rel="alternate" hreflang="fr" href="${SITE_URL}/">
  <link rel="alternate" hreflang="en" href="${SITE_URL}/en/">
  <link rel="alternate" hreflang="x-default" href="${SITE_URL}/">`;

/** A page that passes every rule; each test breaks one thing. */
function page({
  lang = 'fr',
  title = 'Home',
  description = 'About',
  head = `<link rel="canonical" href="${SITE_URL}/">${HREFLANGS}`,
  body = '<h1>Hello</h1>',
}: PageOptions = {}): string {
  const langAttribute = lang === '' ? '' : ` lang="${lang}"`;
  const titleElement =
    title === '' ? '<title></title>' : `<title>${title}</title>`;
  const descriptionElement =
    description === ''
      ? ''
      : `<meta name="description" content="${description}">`;
  return `<!doctype html><html${langAttribute}><head><meta charset="utf-8">${titleElement}${descriptionElement}${head}</head><body>${body}</body></html>`;
}

describe('findCspViolations', () => {
  it('accepts external scripts, JSON-LD data blocks and linked styles', () => {
    const html = page({
      head: `<script src="/theme-init.js"></script>
        <script type="module" src="/_astro/a.js"></script>
        <script type="application/ld+json">{"@type":"WebSite"}</script>
        <link rel="stylesheet" href="/_astro/a.css">`,
    });
    expect(findCspViolations(html)).toEqual([]);
  });

  it('accepts a JSON-LD type written with other case and spaces', () => {
    expect(
      findCspViolations('<script type=" Application/LD+JSON ">{}</script>'),
    ).toEqual([]);
  });

  it.each([
    ['an inline script', '<script>alert(1)</script>', /inline <script>/],
    [
      'an inline module script',
      '<script type="module">x()</script>',
      /inline <script>/,
    ],
    [
      'an inline script of another data type',
      '<script type="application/json">{}</script>',
      /inline <script>/,
    ],
    ['a <style> element', '<style>p{color:red}</style>', /<style>/],
    [
      'a style attribute',
      '<p style="color:red">x</p>',
      /style attribute on <p>/,
    ],
    [
      'an onclick handler',
      '<button onclick="go()">x</button>',
      /onclick on <button>/,
    ],
    ['an onload handler', '<body onload="go()"></body>', /onload on <body>/],
  ])('reports %s', (_label, html, expected) => {
    const problems = findCspViolations(html);
    expect(problems).toHaveLength(1);
    expect(problems[0]).toMatch(expected);
  });

  it('does not flag attributes that only start like a handler name', () => {
    expect(findCspViolations('<a href="/" class="one">x</a>')).toEqual([]);
  });
});

describe('findSeoProblems', () => {
  it('accepts a complete page', () => {
    expect(findSeoProblems(page(), 'index.html')).toEqual([]);
  });

  it.each([
    ['a missing lang', page({ lang: '' }), /lang attribute/],
    ['an empty title', page({ title: '' }), /title/],
    ['a missing description', page({ description: '' }), /description/],
    ['no h1', page({ body: '<h2>x</h2>' }), /found 0/],
    ['two h1', page({ body: '<h1>a</h1><h1>b</h1>' }), /found 2/],
    ['no canonical', page({ head: HREFLANGS }), /canonical link, found 0/],
    [
      'a canonical outside the site',
      page({
        head: `<link rel="canonical" href="https://example.com/">${HREFLANGS}`,
      }),
      /canonical is not under/,
    ],
    [
      'a canonical that only shares the host prefix',
      page({
        head: `<link rel="canonical" href="${SITE_URL}.evil.example/">${HREFLANGS}`,
      }),
      /canonical is not under/,
    ],
    [
      'a missing x-default',
      page({
        head: `<link rel="canonical" href="${SITE_URL}/">
          <link rel="alternate" hreflang="fr" href="${SITE_URL}/">
          <link rel="alternate" hreflang="en" href="${SITE_URL}/en/">`,
      }),
      /missing hreflang x-default/,
    ],
    [
      'a missing en alternate',
      page({
        head: `<link rel="canonical" href="${SITE_URL}/">
          <link rel="alternate" hreflang="fr" href="${SITE_URL}/">
          <link rel="alternate" hreflang="x-default" href="${SITE_URL}/">`,
      }),
      /missing hreflang en/,
    ],
    [
      'an hreflang outside the site',
      page({
        head: `<link rel="canonical" href="${SITE_URL}/">${HREFLANGS}
          <link rel="alternate" hreflang="de" href="https://example.com/de/">`,
      }),
      /hreflang de is not under/,
    ],
  ])('reports %s', (_label, html, expected) => {
    const problems = findSeoProblems(html, 'en/index.html');
    expect(problems.length).toBeGreaterThan(0);
    expect(problems.join('\n')).toMatch(expected);
  });

  it('ignores alternate links that are not language alternates', () => {
    const head = `<link rel="canonical" href="${SITE_URL}/">${HREFLANGS}
      <link rel="alternate" type="application/rss+xml" href="https://example.com/feed">`;
    expect(findSeoProblems(page({ head }), 'index.html')).toEqual([]);
  });

  it('exempts the 404 page from canonical and hreflang but requires noindex', () => {
    const noindex = '<meta name="robots" content="noindex">';
    expect(findSeoProblems(page({ head: noindex }), '404.html')).toEqual([]);
    expect(findSeoProblems(page({ head: noindex }), 'dist\\404.html')).toEqual(
      [],
    );
    expect(findSeoProblems(page({ head: '' }), '404.html')).toEqual([
      expect.stringMatching(/noindex/),
    ]);
  });

  it('only exempts a file named 404.html', () => {
    expect(findSeoProblems(page({ head: '' }), 'a/404.html.bak')).not.toEqual(
      [],
    );
    expect(findSeoProblems(page({ head: '' }), 'en/index.html')).not.toEqual(
      [],
    );
  });
});

describe('build output on disk', () => {
  let root: string;
  let content: string;

  function write(file: string, text: string, base = root): void {
    const target = join(base, file);
    mkdirSync(dirname(target), { recursive: true });
    writeFileSync(target, text);
  }

  function writeEntry(file: string, data: unknown): void {
    write(file, JSON.stringify(data), content);
  }

  /** A minimal valid dist: required files, a home and a 404. */
  function writeValidDist(): void {
    for (const file of REQUIRED_FILES) write(file, 'x');
    write('index.html', page());
    write('404.html', page({ head: '<meta name="robots" content="noindex">' }));
  }

  beforeEach(() => {
    root = mkdtempSync(join(tmpdir(), 'check-dist-'));
    content = mkdtempSync(join(tmpdir(), 'check-dist-content-'));
  });

  afterEach(() => {
    rmSync(root, { recursive: true, force: true });
    rmSync(content, { recursive: true, force: true });
    vi.restoreAllMocks();
  });

  it('lists every missing required file', () => {
    expect(findMissingFiles(root)).toEqual([...REQUIRED_FILES]);
    write('robots.txt', 'x');
    write('.well-known/security.txt', 'x');
    expect(findMissingFiles(root)).toEqual([
      'llms.txt',
      'llms-full.txt',
      'sitemap-index.xml',
      '404.html',
    ]);
  });

  it('accepts a valid dist', () => {
    writeValidDist();
    expect(checkDist(root)).toEqual([]);
  });

  describe('findMissingImages', () => {
    const images = (og: string, twitter = og): string =>
      `<meta property="og:image" content="${og}">` +
      `<meta name="twitter:image" content="${twitter}">`;

    it('accepts images that are files of the dist', () => {
      write('og/default-fr.png', 'png');
      expect(
        findMissingImages(
          root,
          page({ head: images(`${SITE_URL}/og/default-fr.png`) }),
        ),
      ).toEqual([]);
    });

    it('accepts a page without any image tag', () => {
      expect(findMissingImages(root, page())).toEqual([]);
    });

    it('reports each image tag whose file is missing', () => {
      write('og/default-fr.png', 'png');
      expect(
        findMissingImages(
          root,
          page({
            head: images(
              `${SITE_URL}/og/default-fr.png`,
              `${SITE_URL}/og/missing.png`,
            ),
          }),
        ),
      ).toEqual([
        `twitter:image points at a file missing from dist: ${SITE_URL}/og/missing.png`,
      ]);
    });

    it('reports an image that is a directory, not a file', () => {
      write('og/default-fr.png/index.html', 'x');
      expect(
        findMissingImages(
          root,
          page({ head: images(`${SITE_URL}/og/default-fr.png`) }),
        ),
      ).toHaveLength(2);
    });

    it('reports an image outside the site and a tag without content', () => {
      const head =
        '<meta property="og:image" content="https://example.com/a.png">' +
        '<meta name="twitter:image">';
      expect(findMissingImages(root, page({ head }))).toEqual([
        'og:image is not under ' + SITE_URL + ': https://example.com/a.png',
        'twitter:image is not under ' + SITE_URL + ': ',
      ]);
    });

    it('is part of checkDist, with the page it comes from', () => {
      writeValidDist();
      write(
        'en/index.html',
        page({
          head: `<link rel="canonical" href="${SITE_URL}/en/">${HREFLANGS}${images(`${SITE_URL}/og/gone.png`)}`,
        }),
      );
      expect(checkDist(root)).toEqual([
        `en/index.html: og:image points at a file missing from dist: ${SITE_URL}/og/gone.png`,
        `en/index.html: twitter:image points at a file missing from dist: ${SITE_URL}/og/gone.png`,
      ]);
    });
  });

  it('reports problems with the file they come from', () => {
    writeValidDist();
    write(
      'en/index.html',
      page({ head: '', body: '<h1>a</h1><p style="x:y">b</p>' }),
    );
    expect(checkDist(root)).toEqual([
      expect.stringContaining('en/index.html: style attribute on <p>'),
      expect.stringContaining('en/index.html: expected exactly one canonical'),
      expect.stringContaining('en/index.html: missing hreflang fr'),
      expect.stringContaining('en/index.html: missing hreflang en'),
      expect.stringContaining('en/index.html: missing hreflang x-default'),
    ]);
  });

  it('lists the texts of fixture entries only, without dates or short strings', () => {
    writeEntry('members/a.json', {
      fixture: true,
      pseudo: 'fixture-member',
      aliases: ['fixture-alias', 'abc'],
      rank: { fr: 'Fixture rang', en: 'Fixture rank' },
      since: '2000-01-01',
      year: '2000',
      matches: 10,
      active: true,
      nothing: null,
    });
    writeEntry('quotes/b.json', { fixture: true, author: 'fixture-member' });
    writeEntry('members/real.json', { fixture: false, pseudo: 'real-member' });
    writeEntry('members/unflagged.json', { pseudo: 'unflagged-member' });
    writeEntry('members/list.json', ['fixture-in-a-list']);
    writeEntry('members/null.json', null);
    writeEntry('members/text.json', 'fixture-text');
    write('members/notes.txt', 'ignored-text', content);
    expect(fixtureTexts(content)).toEqual([
      'Fixture rang',
      'Fixture rank',
      'fixture-alias',
      'fixture-member',
    ]);
  });

  it('lists no fixture text when the content directory is missing', () => {
    expect(fixtureTexts(join(content, 'nope'))).toEqual([]);
  });

  it('reports every file that contains a fixture text, whatever its type', () => {
    writeEntry('quotes/q.json', {
      fixture: true,
      text: { fr: 'Fixture citation', en: 'Fixture quote' },
    });
    write('index.html', page({ body: '<h1>Fixture quote</h1>' }));
    write('llms.txt', 'Fixture citation and Fixture quote');
    write('en/index.html', page());
    expect(findFixtureLeaks(root, content)).toEqual([
      'index.html: contains the fixture text "Fixture quote"',
      'llms.txt: contains the fixture text "Fixture citation"',
      'llms.txt: contains the fixture text "Fixture quote"',
    ]);
  });

  it('finds no leak when there is no fixture or the dist is clean', () => {
    write('index.html', page({ body: '<h1>Fixture quote</h1>' }));
    expect(findFixtureLeaks(root, content)).toEqual([]);
    writeEntry('quotes/q.json', {
      fixture: true,
      text: { fr: 'Fixture citation', en: 'Fixture quote' },
    });
    write('index.html', page());
    expect(findFixtureLeaks(root, content)).toEqual([]);
  });

  it('fails the dist check when a fixture text reaches a page', () => {
    writeValidDist();
    writeEntry('members/m.json', { fixture: true, pseudo: 'fixture-member' });
    expect(checkDist(root, content)).toEqual([]);
    write('en/index.html', page({ body: '<h1>fixture-member</h1>' }));
    expect(checkDist(root, content)).toEqual([
      'en/index.html: contains the fixture text "fixture-member"',
    ]);
  });

  describe('findAddressLeaks', () => {
    const parts = { local: 'some_one', domain: 'example.org' };

    it('finds the joined address in any file, whatever the type', () => {
      write(
        'index.html',
        page({ body: '<p>write to some_one@example.org</p>' }),
      );
      write('llms.txt', 'Contact: some_one@example.org');
      write(
        'en/index.html',
        page({ body: '<p>some_one [at] example [dot] org</p>' }),
      );
      write('_astro/app.js', 'const a="some_one@example.org"');
      expect(findAddressLeaks(root, parts)).toEqual([
        '_astro/app.js: contains the contact address',
        'index.html: contains the contact address',
        'llms.txt: contains the contact address',
      ]);
    });

    it.each([
      ['upper case', 'SOME_ONE@EXAMPLE.ORG'],
      ['a mailto link', 'mailto:some_one@example.org'],
      ['a percent-encoded at sign', 'some_one%40example.org'],
      ['a decimal entity', 'some_one&#64;example.org'],
      ['a hexadecimal entity', 'some_one&#x40;example.org'],
      ['a named entity', 'some_one&commat;example.org'],
      ['a JSON escape', '{"email":"some_one\\u0040example.org"}'],
    ])('finds the address written with %s', (_label, text) => {
      write('index.html', text);
      expect(findAddressLeaks(root, parts)).toEqual([
        'index.html: contains the contact address',
      ]);
    });

    it('accepts the two halves apart, as the copy button carries them', () => {
      write(
        'legal/index.html',
        page({
          body: '<button data-local="some_one" data-domain="example.org">x</button><p>some_one [at] example [dot] org</p>',
        }),
      );
      expect(findAddressLeaks(root, parts)).toEqual([]);
    });

    it('checks the address of the site by default', () => {
      const address = `${CONTACT_PARTS.local}@${CONTACT_PARTS.domain}`;
      write('index.html', page({ body: `<p>${address}</p>` }));
      expect(findAddressLeaks(root)).toEqual([
        'index.html: contains the contact address',
      ]);
      expect(checkDist(root, content)).toContain(
        'index.html: contains the contact address',
      );
    });
  });

  it('reports a missing dist directory and an empty one', () => {
    expect(checkDist(join(root, 'nope'))).toEqual([
      expect.stringContaining('does not exist'),
    ]);
    expect(checkDist(root)).toContain('no HTML file found');
  });

  it('main returns 0 for a valid dist and 1 otherwise, printing the problems', () => {
    const log = vi.spyOn(console, 'log').mockImplementation(() => undefined);
    const error = vi
      .spyOn(console, 'error')
      .mockImplementation(() => undefined);
    writeValidDist();
    expect(main([root])).toBe(0);
    expect(log).toHaveBeenCalledWith(expect.stringContaining('is clean'));

    write(
      'index.html',
      readFileSync(join(root, 'index.html'), 'utf8').replace(
        '<h1>',
        '<h1 onclick="x()">',
      ),
    );
    expect(main([root])).toBe(1);
    expect(error).toHaveBeenCalledWith(expect.stringContaining('onclick'));
  });

  it('main defaults to ./dist', () => {
    vi.spyOn(console, 'error').mockImplementation(() => undefined);
    vi.spyOn(console, 'log').mockImplementation(() => undefined);
    expect(main([])).toBe(checkDist('dist').length > 0 ? 1 : 0);
  });
});
