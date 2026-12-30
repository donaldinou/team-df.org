import robotsParser from 'robots-parser';
import { describe, expect, it } from 'vitest';
import { CONTENT_SIGNAL, CRAWLERS } from '../../config/crawlers.ts';
import { SITE_URL } from '../../config/site.ts';
import { buildRobotsTxt } from './robots.ts';

// Tokens required by the project brief.
const REQUIRED_BLOCKED = [
  'GPTBot',
  'ClaudeBot',
  'Google-Extended',
  'CCBot',
  'Applebot-Extended',
  'Meta-ExternalAgent',
  'Bytespider',
];
const REQUIRED_ALLOWED = [
  'OAI-SearchBot',
  'ChatGPT-User',
  'Claude-SearchBot',
  'Claude-User',
  'PerplexityBot',
  'Googlebot',
  'Bingbot',
];

const txt = buildRobotsTxt({
  crawlers: CRAWLERS,
  siteUrl: SITE_URL,
  contentSignal: CONTENT_SIGNAL,
});
const robots = robotsParser(`${SITE_URL}/robots.txt`, txt);
const page = `${SITE_URL}/team/`;

describe('crawler list', () => {
  const tokens = CRAWLERS.map(({ token }) => token.toLowerCase());

  it('has no duplicate token', () => {
    expect(new Set(tokens).size).toBe(tokens.length);
  });

  it('contains every token required by the brief', () => {
    for (const token of [...REQUIRED_BLOCKED, ...REQUIRED_ALLOWED]) {
      expect(tokens, token).toContain(token.toLowerCase());
    }
  });

  it('classes the required tokens as the brief says', () => {
    const purpose = (name: string) =>
      CRAWLERS.find(({ token }) => token === name)?.purpose;
    for (const token of REQUIRED_BLOCKED) {
      expect(purpose(token), token).toBe('training');
    }
    for (const token of REQUIRED_ALLOWED) {
      expect(purpose(token), token).not.toBe('training');
    }
  });

  it('cites an official https source and a check date for every token', () => {
    for (const crawler of CRAWLERS) {
      expect(crawler.source, crawler.token).toMatch(/^https:\/\//);
      expect(crawler.verifiedAt, crawler.token).toMatch(/^\d{4}-\d{2}-\d{2}$/);
    }
  });
});

describe('buildRobotsTxt', () => {
  it.each(CRAWLERS.filter(({ purpose }) => purpose === 'training'))(
    'disallows the training crawler $token everywhere',
    ({ token }) => {
      expect(robots.isAllowed(page, token)).toBe(false);
      expect(robots.isAllowed(`${SITE_URL}/`, token)).toBe(false);
    },
  );

  it.each(CRAWLERS.filter(({ purpose }) => purpose !== 'training'))(
    'allows the $purpose crawler $token',
    ({ token }) => {
      expect(robots.isAllowed(page, token)).toBe(true);
      expect(robots.isAllowed(`${SITE_URL}/`, token)).toBe(true);
    },
  );

  it('allows every other crawler', () => {
    expect(robots.isAllowed(page, 'SomeOtherBot')).toBe(true);
    expect(robots.isAllowed(page, '*')).toBe(true);
  });

  it('lists the sitemap index', () => {
    expect(robots.getSitemaps()).toEqual([`${SITE_URL}/sitemap-index.xml`]);
    expect(txt).toContain(`Sitemap: ${SITE_URL}/sitemap-index.xml`);
  });

  it('writes the content signal on the catch-all group', () => {
    expect(txt).toContain(
      'User-agent: *\nContent-Signal: search=yes, ai-input=yes, ai-train=no\nAllow: /',
    );
  });

  it('omits the content signal when none is given', () => {
    const plain = buildRobotsTxt({ crawlers: CRAWLERS, siteUrl: SITE_URL });
    expect(plain).not.toContain('Content-Signal');
    expect(plain).toContain('User-agent: *\nAllow: /');
  });

  it('writes each token once as a User-agent line', () => {
    const lines = txt
      .split('\n')
      .filter((line) => line.startsWith('User-agent: '))
      .map((line) => line.slice('User-agent: '.length));
    expect(lines).toHaveLength(CRAWLERS.length + 1);
    expect(new Set(lines).size).toBe(lines.length);
  });

  it('ends with a single newline', () => {
    expect(txt.endsWith('\n')).toBe(true);
    expect(txt.endsWith('\n\n')).toBe(false);
  });
});
