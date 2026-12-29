export interface KeyDiff {
  /** Keys present in `a` and absent from `b`. */
  missing: string[];
  /** Keys present in `b` and absent from `a`. */
  extra: string[];
}

/** Flattens a nested dictionary to [dot-separated path, string] pairs, keys sorted at each level. */
export function flattenEntries(
  dict: object,
  prefix = '',
): [path: string, value: string][] {
  const record = dict as Record<string, unknown>;
  const entries: [string, string][] = [];
  for (const key of Object.keys(record).sort()) {
    const value = record[key];
    const path = prefix === '' ? key : `${prefix}.${key}`;
    if (typeof value === 'object' && value !== null) {
      entries.push(...flattenEntries(value, path));
    } else {
      entries.push([path, String(value)]);
    }
  }
  return entries;
}

/** Dot-separated paths of the string leaves of a nested dictionary. */
export function flattenKeys(dict: object): string[] {
  return flattenEntries(dict).map(([path]) => path);
}

/** Compares two key lists: what `b` lacks (missing) and what `b` adds (extra). */
export function diffKeys(a: readonly string[], b: readonly string[]): KeyDiff {
  const inA = new Set(a);
  const inB = new Set(b);
  return {
    missing: a.filter((key) => !inB.has(key)).sort(),
    extra: b.filter((key) => !inA.has(key)).sort(),
  };
}

/** Sorted, de-duplicated `{placeholder}` names of a string. */
export function placeholders(text: string): string[] {
  const found = text.match(/\{\w+\}/g) ?? [];
  return [...new Set(found.map((token) => token.slice(1, -1)))].sort();
}
