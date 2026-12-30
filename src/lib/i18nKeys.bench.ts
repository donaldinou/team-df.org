// Informational micro-benchmarks run by `yarn bench` (vitest bench). They have
// no pass/fail threshold. CI uploads a JSON report (FEAT-005 wires it: Vitest 5
// has no --outputJson flag, the json reporter carries the benchmark data:
// `vitest bench --run --project "unit (bench)" --reporter=json
// --outputFile=bench-results.json`).
import { describe, test } from 'vitest';
import { en } from '../i18n/en.ts';
import { fr } from '../i18n/fr.ts';
import { diffKeys, flattenKeys } from './i18nKeys.ts';

describe('i18nKeys', () => {
  test('diffKeys on the real dictionaries', async ({ bench }) => {
    await bench('diffKeys on the real dictionaries', () => {
      diffKeys(flattenKeys(fr), flattenKeys(en));
    }).run();
  });
});
