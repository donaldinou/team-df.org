import { describe, expect, it } from 'vitest';
import { CONTACT_PARTS, LOCALES } from '../../config/site.ts';
import { joinAddress, obfuscateAddress } from './contact.ts';

const parts = { local: 'some_one', domain: 'example.org' };

describe('joinAddress', () => {
  it('puts the two parts around an at sign', () => {
    expect(joinAddress(parts)).toBe('some_one@example.org');
  });

  it('defaults to the contact address of the site', () => {
    expect(joinAddress()).toBe(
      `${CONTACT_PARTS.local}@${CONTACT_PARTS.domain}`,
    );
  });
});

describe('obfuscateAddress', () => {
  it('writes the at sign and the dots as words, in the language', () => {
    expect(obfuscateAddress('en', parts)).toBe(
      'some_one [at] example [dot] org',
    );
    expect(obfuscateAddress('fr', parts)).toBe(
      'some_one [arobase] example [point] org',
    );
  });

  it('writes every dot of a longer domain', () => {
    expect(
      obfuscateAddress('en', { local: 'a', domain: 'mail.example.co.uk' }),
    ).toBe('a [at] mail [dot] example [dot] co [dot] uk');
  });

  it('keeps a domain without a dot as it is', () => {
    expect(obfuscateAddress('en', { local: 'a', domain: 'localhost' })).toBe(
      'a [at] localhost',
    );
  });

  it.each(LOCALES)(
    'never contains the joined address nor an at sign (%s)',
    (locale) => {
      const text = obfuscateAddress(locale);
      expect(text).not.toContain(joinAddress());
      expect(text).not.toContain('@');
      expect(text).toContain(CONTACT_PARTS.local);
    },
  );
});
