import { describe, expect, it } from 'vitest';
import { diffKeys, flattenEntries, placeholders } from '../lib/i18nKeys.ts';
import { en } from './en.ts';
import { fr } from './fr.ts';
import { getDictionary, interpolate } from './index.ts';

const frEntries = flattenEntries(fr);
const enEntries = flattenEntries(en);
const enByKey = new Map(enEntries);

describe('FR/EN dictionary parity', () => {
  it('has identical key sets', () => {
    const diff = diffKeys(
      frEntries.map(([key]) => key),
      enEntries.map(([key]) => key),
    );
    expect(diff).toEqual({ missing: [], extra: [] });
  });

  it.each(frEntries)('uses the same placeholders for %s', (key, frValue) => {
    expect(placeholders(enByKey.get(key) ?? '')).toEqual(placeholders(frValue));
  });

  it('has no empty string in either language', () => {
    for (const [key, value] of [...frEntries, ...enEntries]) {
      expect(value.trim(), key).not.toBe('');
    }
  });
});

describe('getDictionary', () => {
  it('returns the dictionary of the requested locale', () => {
    expect(getDictionary('fr')).toBe(fr);
    expect(getDictionary('en')).toBe(en);
  });
});

describe('interpolate', () => {
  it('fills named placeholders, numbers included', () => {
    expect(interpolate('© {year} {name}', { year: 2026, name: 'DF' })).toBe(
      '© 2026 DF',
    );
  });

  it('keeps a placeholder that has no value', () => {
    expect(interpolate('Hello {who}', {})).toBe('Hello {who}');
  });

  it('fills a repeated placeholder everywhere', () => {
    expect(interpolate('{a}-{a}', { a: 'x' })).toBe('x-x');
  });
});
