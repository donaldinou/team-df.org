// Informational micro-benchmarks run by `yarn bench` (vitest bench). They have
// no pass/fail threshold. CI uploads a JSON report (FEAT-005 wires it: Vitest 5
// has no --outputJson flag, the json reporter carries the benchmark data:
// `vitest bench --run --project "unit (bench)" --reporter=json
// --outputFile=bench-results.json`).
import { describe, test } from 'vitest';
import { formatDate } from './dates.ts';

describe('dates', () => {
  test('formatDate (day, fr)', async ({ bench }) => {
    await bench('formatDate (day, fr)', () => {
      formatDate('2007-09-22', 'fr', 'day');
    }).run();
  });

  test('formatDate (year, en)', async ({ bench }) => {
    await bench('formatDate (year, en)', () => {
      formatDate('2002', 'en', 'year');
    }).run();
  });
});
