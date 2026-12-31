import { describe, expect, it } from 'vitest';
import {
  breadcrumbListJsonLd,
  collectionPageJsonLd,
  organizationJsonLd,
  serializeJsonLd,
  webPageJsonLd,
  webSiteJsonLd,
} from './jsonld.ts';

describe('organizationJsonLd', () => {
  it('names the team and its alternate names', () => {
    expect(organizationJsonLd()).toMatchObject({
      '@context': 'https://schema.org',
      '@type': 'Organization',
      name: 'Team [*DF*]',
      alternateName: ['Duck Family', 'Disney Family'],
      url: 'https://www.team-df.org/',
    });
  });
});

describe('webSiteJsonLd', () => {
  it('describes the site in each language', () => {
    expect(webSiteJsonLd('fr')).toMatchObject({
      '@type': 'WebSite',
      url: 'https://www.team-df.org/',
      inLanguage: 'fr-FR',
      publisher: { '@id': 'https://www.team-df.org/#organization' },
    });
    expect(webSiteJsonLd('en')).toMatchObject({
      url: 'https://www.team-df.org/en/',
      inLanguage: 'en-US',
    });
  });
});

describe('webPageJsonLd', () => {
  it('points to the canonical URL and the site of its language', () => {
    expect(
      webPageJsonLd({
        path: '/team',
        locale: 'en',
        name: 'Team',
        description: 'The members',
      }),
    ).toMatchObject({
      '@type': 'WebPage',
      name: 'Team',
      description: 'The members',
      url: 'https://www.team-df.org/en/team/',
      isPartOf: { '@id': 'https://www.team-df.org/en/#website' },
    });
  });

  it('leaves the description out when there is none', () => {
    const page = webPageJsonLd({ path: '/', locale: 'fr', name: 'Accueil' });
    expect('description' in page).toBe(false);
  });
});

describe('collectionPageJsonLd', () => {
  const items = [
    {
      name: 'Donald_Duck',
      url: 'https://www.team-df.org/en/team/#donald-duck',
    },
    { name: 'Kiwi', url: 'https://www.team-df.org/en/team/#kiwi' },
  ];

  it('describes a page that holds a numbered list of named items', () => {
    expect(
      collectionPageJsonLd({
        path: '/en/team/',
        locale: 'en',
        name: 'The team',
        description: 'All the ducks',
        items,
      }),
    ).toMatchObject({
      '@type': 'CollectionPage',
      name: 'The team',
      description: 'All the ducks',
      url: 'https://www.team-df.org/en/team/',
      inLanguage: 'en-US',
      isPartOf: { '@id': 'https://www.team-df.org/en/#website' },
      mainEntity: {
        '@type': 'ItemList',
        numberOfItems: 2,
        itemListElement: [
          {
            '@type': 'ListItem',
            position: 1,
            name: 'Donald_Duck',
            url: items[0]?.url,
          },
          {
            '@type': 'ListItem',
            position: 2,
            name: 'Kiwi',
            url: items[1]?.url,
          },
        ],
      },
    });
  });

  it('never marks a member up as a Person', () => {
    const json = serializeJsonLd(
      collectionPageJsonLd({ path: '/team/', locale: 'fr', name: 'x', items }),
    );
    expect(json).not.toContain('Person');
  });

  it('leaves the description out when there is none', () => {
    const page = collectionPageJsonLd({
      path: '/team/',
      locale: 'fr',
      name: 'x',
      items: [],
    });
    expect('description' in page).toBe(false);
    expect(page.mainEntity).toMatchObject({ numberOfItems: 0 });
  });
});

describe('breadcrumbListJsonLd', () => {
  it('numbers the items from 1', () => {
    const list = breadcrumbListJsonLd([
      { name: 'Accueil', url: 'https://www.team-df.org/' },
      { name: 'Team', url: 'https://www.team-df.org/team/' },
    ]);
    expect(list).toMatchObject({
      '@type': 'BreadcrumbList',
      itemListElement: [
        { '@type': 'ListItem', position: 1, name: 'Accueil' },
        {
          '@type': 'ListItem',
          position: 2,
          name: 'Team',
          item: 'https://www.team-df.org/team/',
        },
      ],
    });
  });
});

describe('serializeJsonLd', () => {
  it('can never close the script element', () => {
    const out = serializeJsonLd({ name: '</script><script>alert(1)</script>' });
    expect(out).not.toContain('<');
    expect(out).not.toContain('>');
    expect(out).toContain('\\u003c/script\\u003e');
  });

  it('escapes ampersands and the JavaScript line separators', () => {
    const out = serializeJsonLd({ a: 'R&D', b: '\u2028\u2029' });
    expect(out).not.toContain('&');
    expect(out).not.toContain('\u2028');
    expect(out).not.toContain('\u2029');
  });

  it('round-trips through JSON.parse', () => {
    const value = { name: 'a < b & c > d \u2028', list: [1, 'x'] };
    expect(JSON.parse(serializeJsonLd(value))).toEqual(value);
  });
});
