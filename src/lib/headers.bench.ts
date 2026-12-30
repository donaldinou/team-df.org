// Informational micro-benchmarks run by `yarn bench` (vitest bench). They have
// no pass/fail threshold. CI uploads a JSON report (FEAT-005 wires it: Vitest 5
// has no --outputJson flag, the json reporter carries the benchmark data:
// `vitest bench --run --project "unit (bench)" --reporter=json
// --outputFile=bench-results.json`).
import { describe, test } from 'vitest';
import { HEADER_RULES } from '../../config/security-headers.ts';
import { renderCloudflareHeaders } from './headers.ts';

describe('headers', () => {
  test('renderCloudflareHeaders', async ({ bench }) => {
    await bench('renderCloudflareHeaders', () => {
      renderCloudflareHeaders(HEADER_RULES);
    }).run();
  });
});
