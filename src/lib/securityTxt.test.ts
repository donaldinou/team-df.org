import { describe, expect, it } from 'vitest';
import { buildSecurityTxt } from './securityTxt.ts';

const now = new Date('2026-12-29T10:20:30.456Z');
const txt = buildSecurityTxt({ now });
const field = (name: string) =>
  txt
    .split('\n')
    .find((line) => line.startsWith(`${name}: `))
    ?.slice(name.length + 2);

describe('buildSecurityTxt', () => {
  it('contains Contact, Expires, Preferred-Languages, Canonical and Policy', () => {
    expect(field('Contact')).toBe(
      'https://github.com/donaldinou/team-df.org/security/advisories/new',
    );
    expect(field('Expires')).toBeDefined();
    expect(field('Preferred-Languages')).toBe('fr, en');
    expect(field('Canonical')).toBe(
      'https://www.team-df.org/.well-known/security.txt',
    );
    expect(field('Policy')).toBe(
      'https://github.com/donaldinou/team-df.org/security/policy',
    );
  });

  it('writes Expires as ISO 8601 UTC, after now and within a year', () => {
    const expires = field('Expires') ?? '';
    expect(expires).toMatch(/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z$/);
    const delta = new Date(expires).getTime() - now.getTime();
    expect(delta).toBeGreaterThan(0);
    expect(delta).toBeLessThan(365 * 24 * 60 * 60 * 1000);
  });

  it('exposes no e-mail address', () => {
    expect(txt).not.toMatch(/mailto:|@/);
  });

  it('ends with a newline', () => {
    expect(txt.endsWith('\n')).toBe(true);
  });
});
