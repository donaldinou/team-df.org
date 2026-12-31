import { describe, expect, it } from 'vitest';
import { en } from './en.ts';
import { fr } from './fr.ts';

// The owner wrote both slogans (content brief, "Slogan"): pinned character for
// character so that no edit, translation tool or formatter can change them.
describe('slogan', () => {
  it('is the French slogan of the brief', () => {
    expect(fr.site.slogan).toBe(
      "Les [*DF*] mettent les pieds où ils veulent... Et c'est souvent dans la gueule! (Tin din din !!!)",
    );
  });

  it('is the English slogan of the brief', () => {
    expect(en.site.slogan).toBe(
      "The [*DF*] don't step on toes, they step on necks. (Tin din din !!!)",
    );
  });

  it.each([
    ['fr', fr],
    ['en', en],
  ])(
    'is part of the Open Graph alternative text (%s)',
    (_locale, dictionary) => {
      expect(dictionary.site.ogImageAlt).toContain(dictionary.site.slogan);
    },
  );
});
