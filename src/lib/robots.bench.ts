// Informational micro-benchmarks run by `yarn bench` (vitest bench). They have
// no pass/fail threshold. CI uploads a JSON report (FEAT-005 wires it: Vitest 5
// has no --outputJson flag, the json reporter carries the benchmark data:
// `vitest bench --run --project "unit (bench)" --reporter=json
// --outputFile=bench-results.json`).
import { describe, test } from 'vitest';
import { CONTENT_SIGNAL, CRAWLERS } from '../../config/crawlers.ts';
import { SITE_URL } from '../../config/site.ts';
import { buildRobotsTxt } from './robots.ts';

describe('robots', () => {
  test('buildRobotsTxt', async ({ bench }) => {
    await bench('buildRobotsTxt', () => {
      buildRobotsTxt({
        crawlers: CRAWLERS,
        siteUrl: SITE_URL,
        contentSignal: CONTENT_SIGNAL,
      });
    }).run();
  });
});
