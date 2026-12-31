import { test } from '@fast-check/vitest';
import * as fc from 'fast-check';
import { expect } from 'vitest';
import { LOCALES } from '../../config/site.ts';
import { joinAddress, obfuscateAddress } from './contact.ts';

const label = fc.stringMatching(/^[a-z0-9]([a-z0-9_-]{0,10}[a-z0-9])?$/);
const parts = fc.record({
  local: label,
  domain: fc
    .array(label, { minLength: 1, maxLength: 4 })
    .map((labels) => labels.join('.')),
});
const locale = fc.constantFrom(...LOCALES);

test.prop([parts, locale])(
  'the fallback text never holds the joined address or an at sign',
  (address, language) => {
    const text = obfuscateAddress(language, address);
    expect(text).not.toContain(joinAddress(address));
    expect(text).not.toContain('@');
  },
);

test.prop([parts, locale])(
  'the fallback text keeps the local part and every label of the domain',
  (address, language) => {
    const text = obfuscateAddress(language, address);
    expect(text.startsWith(address.local)).toBe(true);
    for (const part of address.domain.split('.')) {
      expect(text).toContain(part);
    }
  },
);
