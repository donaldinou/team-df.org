/**
 * Crawler policy of robots.txt: AI-training crawlers are blocked, search,
 * assistant and user-triggered fetchers are allowed.
 *
 * Every token below was checked against the vendor's official documentation
 * on 2026-12-29 (the `source` of each entry). Notes on the checks:
 * - OpenAI: https://developers.openai.com/api/docs/bots (the old
 *   platform.openai.com/docs/bots URL redirects there).
 * - Anthropic: https://support.claude.com/en/articles/8896518 lists three
 *   robots: ClaudeBot (training), Claude-User, Claude-SearchBot. The legacy
 *   anthropic-ai and Claude-Web tokens are not documented there, so they are
 *   not listed.
 * - Google: https://developers.google.com/crawling/docs/crawlers-fetchers/google-common-crawlers
 *   (Googlebot and the Google-Extended control token).
 * - Apple: https://support.apple.com/en-us/119829 (Applebot, Applebot-Extended).
 * - Meta: https://developers.facebook.com/docs/sharing/webmasters/web-crawlers
 *   (Meta-ExternalAgent, Meta-WebIndexer, Meta-ExternalFetcher). Meta-ExternalAds
 *   and facebookexternalhit serve ads and link previews and are out of scope.
 * - Perplexity: https://docs.perplexity.ai/guides/bots
 * - Common Crawl: https://commoncrawl.org/ccbot
 * - Amazon: https://developer.amazon.com/amazonbot
 * - DuckDuckGo: https://duckduckgo.com/duckduckgo-help-pages/results/duckassistbot
 * - Microsoft Bing: https://www.bing.com/webmasters/help/which-crawlers-does-bing-use-8c184ec0
 *   (a script-rendered page the fetch tool could not read; the `bingbot` token
 *   was cross-checked in Cloudflare's bot reference below).
 * - ByteDance: publishes no crawler documentation, so Bytespider is verified
 *   through Cloudflare's bot reference only:
 *   https://developers.cloudflare.com/ai-crawl-control/reference/bots/
 *   It is reported to ignore robots.txt, so the rule is a statement of intent.
 *
 * Content signal syntax (`Content-Signal: search=yes, ai-input=yes,
 * ai-train=no`) was checked in Cloudflare's documentation:
 * https://developers.cloudflare.com/bots/additional-configurations/managed-robots-txt/
 * (contentsignals.org could not be fetched).
 */
export type CrawlerPurpose = 'training' | 'search' | 'user-fetch';

export interface Crawler {
  /** robots.txt User-agent token. */
  readonly token: string;
  readonly vendor: string;
  readonly purpose: CrawlerPurpose;
  /** Official page that documents the token. */
  readonly source: string;
  /** ISO day the token was checked against `source`. */
  readonly verifiedAt: string;
}

export interface ContentSignal {
  readonly search: boolean;
  readonly 'ai-input': boolean;
  readonly 'ai-train': boolean;
}

/** Content Signals preference of the site (contentsignals.org). */
export const CONTENT_SIGNAL: ContentSignal = {
  search: true,
  'ai-input': true,
  'ai-train': false,
};

const VERIFIED_AT = '2026-12-29';
const OPENAI = 'https://developers.openai.com/api/docs/bots';
const ANTHROPIC =
  'https://support.claude.com/en/articles/8896518-does-anthropic-crawl-data-from-the-web-and-how-can-site-owners-block-the-crawler';
const GOOGLE =
  'https://developers.google.com/crawling/docs/crawlers-fetchers/google-common-crawlers';
const APPLE = 'https://support.apple.com/en-us/119829';
const META =
  'https://developers.facebook.com/docs/sharing/webmasters/web-crawlers';
const PERPLEXITY = 'https://docs.perplexity.ai/guides/bots';
const COMMON_CRAWL = 'https://commoncrawl.org/ccbot';
const AMAZON = 'https://developer.amazon.com/amazonbot';
const DUCKDUCKGO =
  'https://duckduckgo.com/duckduckgo-help-pages/results/duckassistbot';
const BING =
  'https://www.bing.com/webmasters/help/which-crawlers-does-bing-use-8c184ec0';
const CLOUDFLARE_BOTS =
  'https://developers.cloudflare.com/ai-crawl-control/reference/bots/';

function crawler(
  token: string,
  vendor: string,
  purpose: CrawlerPurpose,
  source: string,
): Crawler {
  return { token, vendor, purpose, source, verifiedAt: VERIFIED_AT };
}

export const CRAWLERS: readonly Crawler[] = [
  // Training: blocked.
  crawler('GPTBot', 'OpenAI', 'training', OPENAI),
  crawler('ClaudeBot', 'Anthropic', 'training', ANTHROPIC),
  crawler('Google-Extended', 'Google', 'training', GOOGLE),
  crawler('CCBot', 'Common Crawl', 'training', COMMON_CRAWL),
  crawler('Applebot-Extended', 'Apple', 'training', APPLE),
  crawler('Meta-ExternalAgent', 'Meta', 'training', META),
  crawler('Bytespider', 'ByteDance', 'training', CLOUDFLARE_BOTS),
  crawler('Amazonbot', 'Amazon', 'training', AMAZON),
  // Search and assistant crawlers: allowed.
  crawler('OAI-SearchBot', 'OpenAI', 'search', OPENAI),
  crawler('Claude-SearchBot', 'Anthropic', 'search', ANTHROPIC),
  crawler('PerplexityBot', 'Perplexity', 'search', PERPLEXITY),
  crawler('Googlebot', 'Google', 'search', GOOGLE),
  crawler('Bingbot', 'Microsoft', 'search', BING),
  crawler('Applebot', 'Apple', 'search', APPLE),
  crawler('Meta-WebIndexer', 'Meta', 'search', META),
  crawler('Amzn-SearchBot', 'Amazon', 'search', AMAZON),
  crawler('DuckAssistBot', 'DuckDuckGo', 'search', DUCKDUCKGO),
  // Fetchers triggered by a user request: allowed.
  crawler('ChatGPT-User', 'OpenAI', 'user-fetch', OPENAI),
  crawler('Claude-User', 'Anthropic', 'user-fetch', ANTHROPIC),
  crawler('Perplexity-User', 'Perplexity', 'user-fetch', PERPLEXITY),
  crawler('Meta-ExternalFetcher', 'Meta', 'user-fetch', META),
  crawler('Amzn-User', 'Amazon', 'user-fetch', AMAZON),
];
