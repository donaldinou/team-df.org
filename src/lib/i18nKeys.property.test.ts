import { test } from '@fast-check/vitest';
import * as fc from 'fast-check';
import { expect } from 'vitest';
import { diffKeys, flattenKeys, placeholders } from './i18nKeys.ts';

interface Tree {
  [key: string]: string | Tree;
}

const keyName = fc.stringMatching(/^[a-z][a-zA-Z0-9]{0,6}$/);
const tree: fc.Arbitrary<Tree> = fc.letrec<{ tree: Tree; node: string | Tree }>(
  (tie) => ({
    tree: fc.dictionary(keyName, tie('node'), { minKeys: 1, maxKeys: 4 }),
    node: fc.oneof(
      { depthSize: 'small', withCrossShrink: true },
      fc.string({ minLength: 1 }),
      tie('tree'),
    ),
  }),
).tree;

test.prop([tree])('diffKeys of a dictionary and its clone is empty', (dict) => {
  const clone = structuredClone(dict);
  expect(diffKeys(flattenKeys(dict), flattenKeys(clone))).toEqual({
    missing: [],
    extra: [],
  });
});

test.prop([tree, fc.nat()])(
  'removing any key makes the diff non-empty',
  (dict, pick) => {
    const keys = flattenKeys(dict);
    const removed = keys[pick % keys.length] ?? '';
    const remaining = keys.filter((key) => key !== removed);
    expect(diffKeys(keys, remaining).missing).toEqual([removed]);
    expect(diffKeys(remaining, keys).extra).toEqual([removed]);
  },
);

test.prop([tree, fc.nat()])(
  'renaming any key makes the diff non-empty',
  (dict, pick) => {
    const keys = flattenKeys(dict);
    const renamed = keys[pick % keys.length] ?? '';
    const next = keys.map((key) => (key === renamed ? `${key}Renamed` : key));
    const diff = diffKeys(keys, next);
    expect(diff.missing).toContain(renamed);
    expect(diff.extra).toContain(`${renamed}Renamed`);
  },
);

test.prop([
  fc.uniqueArray(fc.stringMatching(/^[a-z]{1,5}$/), { minLength: 1 }),
])('placeholders do not depend on their order in the string', (names) => {
  const forward = names.map((name) => `{${name}}`).join(' ');
  const backward = [...names]
    .reverse()
    .map((name) => `{${name}}`)
    .join(' - ');
  expect(placeholders(forward)).toEqual(placeholders(backward));
});
