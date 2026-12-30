// Informational micro-benchmarks run by `yarn bench` (vitest bench). They have
// no pass/fail threshold. CI uploads a JSON report (FEAT-005 wires it: Vitest 5
// has no --outputJson flag, the json reporter carries the benchmark data:
// `vitest bench --run --project "unit (bench)" --reporter=json
// --outputFile=bench-results.json`).
import { describe, test } from 'vitest';
import { hreflangAlternates, localizePath, slugify } from './urls.ts';

describe('urls', () => {
  test('localizePath', async ({ bench }) => {
    await bench('localizePath', () => {
      localizePath('/history/2002/', 'en');
    }).run();
  });

  test('hreflangAlternates', async ({ bench }) => {
    await bench('hreflangAlternates', () => {
      hreflangAlternates('/en/history/2002/');
    }).run();
  });

  test('slugify', async ({ bench }) => {
    await bench('slugify', () => {
      slugify('Les [*DF*] mettent les pieds où ils veulent');
    }).run();
  });
});
