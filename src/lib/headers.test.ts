import { describe, expect, it } from 'vitest';
import {
  buildCsp,
  CSP_DIRECTIVES,
  HEADER_RULES,
  type HeaderRule,
} from '../../config/security-headers.ts';
import {
  quoteNginx,
  renderCloudflareHeaders,
  renderNginxSnippets,
} from './headers.ts';

const base = HEADER_RULES.find(({ pattern }) => pattern === '/*');
const baseHeaders = base?.headers ?? {};
const csp = baseHeaders['Content-Security-Policy'] ?? '';
const rendered = renderCloudflareHeaders(HEADER_RULES);

/** Splits `https://host/path` into host labels and path, or null for a relative pattern. */
function parse(pattern: string) {
  if (!pattern.startsWith('https://')) return { host: null, path: pattern };
  const rest = pattern.slice('https://'.length);
  const slash = rest.indexOf('/');
  return { host: rest.slice(0, slash).split('.'), path: rest.slice(slash) };
}

function hostsOverlap(a: string[] | null, b: string[] | null): boolean {
  if (a === null || b === null) return true;
  return (
    a.length === b.length &&
    a.every((label, i) => {
      const other = b[i] ?? '';
      return label.startsWith(':') || other.startsWith(':') || label === other;
    })
  );
}

function pathsOverlap(a: string, b: string): boolean {
  const prefix = (path: string) =>
    path.endsWith('*') ? path.slice(0, -1) : null;
  const [pa, pb] = [prefix(a), prefix(b)];
  if (pa !== null && pb !== null) return pa.startsWith(pb) || pb.startsWith(pa);
  if (pa !== null) return b.startsWith(pa);
  if (pb !== null) return a.startsWith(pb);
  return a === b;
}

/** True when some URL can match both patterns. */
function patternsOverlap(a: string, b: string): boolean {
  const [pa, pb] = [parse(a), parse(b)];
  return hostsOverlap(pa.host, pb.host) && pathsOverlap(pa.path, pb.path);
}

describe('buildCsp', () => {
  it('joins directives with semicolons and values with spaces', () => {
    expect(
      buildCsp({ 'default-src': ["'none'"], 'img-src': ["'self'", 'data:'] }),
    ).toBe("default-src 'none'; img-src 'self' data:");
  });

  it('writes a directive without value as its bare name', () => {
    expect(buildCsp({ sandbox: [] })).toBe('sandbox');
  });
});

describe('security headers', () => {
  it('has a base rule with every required header', () => {
    for (const name of [
      'Content-Security-Policy',
      'Strict-Transport-Security',
      'X-Content-Type-Options',
      'Referrer-Policy',
      'Permissions-Policy',
      'Cross-Origin-Opener-Policy',
      'Cross-Origin-Resource-Policy',
      'X-Frame-Options',
    ]) {
      expect(baseHeaders, name).toHaveProperty(name);
    }
    expect(baseHeaders['X-Content-Type-Options']).toBe('nosniff');
    expect(baseHeaders['X-Frame-Options']).toBe('DENY');
  });

  it('keeps HSTS short, without includeSubDomains or preload', () => {
    const hsts = baseHeaders['Strict-Transport-Security'] ?? '';
    expect(hsts).not.toMatch(/preload/i);
    expect(hsts).not.toMatch(/includeSubDomains/i);
    const maxAge = Number(/max-age=(\d+)/.exec(hsts)?.[1]);
    expect(maxAge).toBeGreaterThan(0);
    expect(maxAge).toBeLessThanOrEqual(86_400);
  });

  it('has a strict CSP', () => {
    expect(csp).not.toContain('unsafe-inline');
    expect(csp).not.toContain('unsafe-eval');
    expect(csp).not.toContain('upgrade-insecure-requests');
    expect(csp).toContain("frame-ancestors 'none'");
    expect(csp).toContain("default-src 'none'");
    expect(csp).toBe(buildCsp(CSP_DIRECTIVES));
  });

  it('caches /_astro/* for a year as immutable', () => {
    const rule = HEADER_RULES.find(({ pattern }) => pattern === '/_astro/*');
    expect(rule?.headers['Cache-Control']).toBe(
      'public, max-age=31536000, immutable',
    );
  });

  it('marks workers.dev and staging hosts noindex', () => {
    for (const pattern of [
      'https://:version.:subdomain.workers.dev/*',
      'https://staging.team-df.org/*',
    ]) {
      const rule = HEADER_RULES.find(
        (candidate) => candidate.pattern === pattern,
      );
      expect(rule?.headers['X-Robots-Tag'], pattern).toBe('noindex');
    }
  });

  it('never sets a header twice on overlapping patterns, except X-Robots-Tag', () => {
    for (const [i, a] of HEADER_RULES.entries()) {
      for (const b of HEADER_RULES.slice(i + 1)) {
        if (!patternsOverlap(a.pattern, b.pattern)) continue;
        const shared = Object.keys(a.headers).filter(
          (name) => name in b.headers && name !== 'X-Robots-Tag',
        );
        expect(shared, `${a.pattern} / ${b.pattern}`).toEqual([]);
      }
    }
  });
});

describe('patternsOverlap (test helper)', () => {
  it.each([
    ['/*', '/_astro/*', true],
    ['/*', 'https://staging.team-df.org/*', true],
    [
      'https://staging.team-df.org/*',
      'https://:version.:subdomain.workers.dev/*',
      false,
    ],
    ['https://a.example/*', 'https://:x.example/*', true],
    ['/robots.txt', '/*', true],
    ['/robots.txt', '/_astro/*', false],
    ['/a', '/b', false],
    ['/a', '/a', true],
    ['/a/*', '/*', true],
  ])('%s vs %s -> %s', (a, b, expected) => {
    expect(patternsOverlap(a, b)).toBe(expected);
  });
});

describe('renderCloudflareHeaders', () => {
  it('renders a pattern line, indented headers and a blank line between blocks', () => {
    const rules: HeaderRule[] = [
      { pattern: '/a/*', headers: { A: '1', B: '2' } },
      { pattern: '/b', headers: { C: '3' } },
    ];
    expect(renderCloudflareHeaders(rules)).toBe(
      '# Generated from config/security-headers.ts. Do not edit.\n\n/a/*\n  A: 1\n  B: 2\n\n/b\n  C: 3\n',
    );
  });

  it('stays within the Cloudflare limits', () => {
    const patternLines = rendered
      .split('\n')
      .filter(
        (line) => line !== '' && !line.startsWith(' ') && !line.startsWith('#'),
      );
    expect(patternLines.length).toBeLessThanOrEqual(100);
    expect(patternLines).toHaveLength(HEADER_RULES.length);
    for (const line of rendered.split('\n')) {
      expect(line.length).toBeLessThanOrEqual(2000);
    }
  });

  it('matches the expected file', () => {
    expect(rendered).toMatchInlineSnapshot(`
      "# Generated from config/security-headers.ts. Do not edit.

      /*
        Content-Security-Policy: default-src 'none'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'; manifest-src 'self'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'; object-src 'none'
        Strict-Transport-Security: max-age=86400
        X-Content-Type-Options: nosniff
        Referrer-Policy: strict-origin-when-cross-origin
        Permissions-Policy: accelerometer=(), autoplay=(), camera=(), display-capture=(), encrypted-media=(), fullscreen=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), midi=(), payment=(), picture-in-picture=(), publickey-credentials-get=(), screen-wake-lock=(), usb=(), xr-spatial-tracking=()
        Cross-Origin-Opener-Policy: same-origin
        Cross-Origin-Resource-Policy: same-origin
        X-Frame-Options: DENY

      /_astro/*
        Cache-Control: public, max-age=31536000, immutable

      https://:version.:subdomain.workers.dev/*
        X-Robots-Tag: noindex

      https://staging.team-df.org/*
        X-Robots-Tag: noindex
      "
    `);
  });
});
describe('quoteNginx', () => {
  it('wraps the value in double quotes', () => {
    expect(quoteNginx("default-src 'none'; img-src 'self' data:")).toBe(
      `"default-src 'none'; img-src 'self' data:"`,
    );
  });
  it('escapes backslashes and double quotes', () => {
    expect(quoteNginx('a "b" \\c')).toBe('"a \\"b\\" \\\\c"');
  });
  it('refuses "$", which nginx would expand', () => {
    expect(() => quoteNginx('price $5')).toThrow(/expand/);
  });
  it.each(['a\nb', 'a\rb', 'a\0b'])('refuses a control character', (value) => {
    expect(() => quoteNginx(value)).toThrow(/line break/);
  });
});
describe('renderNginxSnippets', () => {
  const snippets = renderNginxSnippets(HEADER_RULES);
  it('writes every base header of the source as an add_header ... always line', () => {
    for (const [name, value] of Object.entries(baseHeaders)) {
      expect(snippets.securityHeaders, name).toContain(
        `add_header ${name} ${quoteNginx(value)} always;\n`,
      );
    }
    const lines = snippets.securityHeaders
      .split('\n')
      .filter((line) => line.startsWith('add_header'));
    expect(lines).toHaveLength(Object.keys(baseHeaders).length);
  });
  it('keeps the CSP and Permissions-Policy values intact inside the quotes', () => {
    expect(snippets.securityHeaders).toContain(`"${csp}"`);
    expect(snippets.securityHeaders).toContain(
      '"accelerometer=(), autoplay=(), camera=()',
    );
  });
  it('puts the cache rule in its own snippet, without security headers', () => {
    expect(snippets.cacheImmutable).toContain(
      'add_header Cache-Control "public, max-age=31536000, immutable" always;',
    );
    expect(snippets.cacheImmutable).not.toContain('Content-Security-Policy');
    expect(snippets.securityHeaders).not.toContain('Cache-Control');
  });
  it('skips the host-scoped Cloudflare rules', () => {
    const all = snippets.securityHeaders + snippets.cacheImmutable;
    expect(all).not.toContain('X-Robots-Tag');
    expect(all).not.toContain('workers.dev');
    expect(all).not.toContain('staging.team-df.org');
  });
  it('escapes quotes of an added value', () => {
    const out = renderNginxSnippets([
      { pattern: '/*', headers: { 'X-Test': 'say "hi"' } },
      { pattern: '/_astro/*', headers: {} },
    ]);
    expect(out.securityHeaders).toContain(
      'add_header X-Test "say \\"hi\\"" always;',
    );
  });
  it.each(['/*', '/_astro/*'])('refuses rules without %s', (missing) => {
    const rules = HEADER_RULES.filter(({ pattern }) => pattern !== missing);
    expect(() => renderNginxSnippets(rules)).toThrow(missing);
  });
});
