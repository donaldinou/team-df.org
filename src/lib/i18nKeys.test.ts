import { describe, expect, it } from 'vitest';
import {
  diffKeys,
  flattenEntries,
  flattenKeys,
  placeholders,
} from './i18nKeys.ts';

describe('flattenKeys', () => {
  it('returns sorted dot-separated paths of nested leaves', () => {
    expect(flattenKeys({ b: 'x', a: { d: 'y', c: 'z' } })).toEqual([
      'a.c',
      'a.d',
      'b',
    ]);
  });

  it('returns an empty list for an empty dictionary', () => {
    expect(flattenKeys({})).toEqual([]);
  });
});

describe('flattenEntries', () => {
  it('pairs each path with its string value', () => {
    expect(flattenEntries({ a: { b: 'x' }, c: 'y' })).toEqual([
      ['a.b', 'x'],
      ['c', 'y'],
    ]);
  });

  it('stringifies non-object leaves, null included', () => {
    expect(flattenEntries({ n: 1, z: null })).toEqual([
      ['n', '1'],
      ['z', 'null'],
    ]);
  });
});

describe('diffKeys', () => {
  it('reports missing and extra keys, sorted', () => {
    expect(diffKeys(['a', 'b', 'c'], ['c', 'e', 'd'])).toEqual({
      missing: ['a', 'b'],
      extra: ['d', 'e'],
    });
  });

  it('is empty for equal sets in any order', () => {
    expect(diffKeys(['a', 'b'], ['b', 'a'])).toEqual({
      missing: [],
      extra: [],
    });
  });
});

describe('placeholders', () => {
  it('lists unique placeholder names, sorted', () => {
    expect(placeholders('{b} and {a} and {b}')).toEqual(['a', 'b']);
  });

  it('ignores braces that are not word placeholders', () => {
    expect(placeholders('{} { x } {a-b} none')).toEqual([]);
  });
});
