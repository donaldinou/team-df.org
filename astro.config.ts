import sitemap from '@astrojs/sitemap';
import tailwindcss from '@tailwindcss/vite';
import { defineConfig } from 'astro/config';

import {
  DEFAULT_LOCALE,
  LOCALES,
  LOCALE_TAGS,
  SITE_URL,
} from './config/site.ts';
import { pageIdFromPath, pageUrl } from './src/lib/routes.ts';

export default defineConfig({
  site: SITE_URL,
  output: 'static',
  trailingSlash: 'always',
  build: {
    format: 'directory',
    inlineStylesheets: 'never',
  },
  devToolbar: { enabled: false },
  integrations: [
    sitemap({
      // The 404 page must not be listed.
      filter: (page) => !page.endsWith('/404/'),
      // The integration pairs the languages of a page by identical paths, which
      // does not hold when the slugs differ (/histoire/ and /en/history/): the
      // alternates come from the page registry instead.
      serialize: (item) => {
        const id = pageIdFromPath(new URL(item.url).pathname);
        if (id === undefined) return item;
        return {
          ...item,
          links: LOCALES.map((locale) => ({
            lang: LOCALE_TAGS[locale],
            url: pageUrl(id, locale),
          })),
        };
      },
    }),
  ],
  i18n: {
    locales: [...LOCALES],
    defaultLocale: DEFAULT_LOCALE,
    routing: { prefixDefaultLocale: false },
  },
  vite: {
    plugins: [tailwindcss()],
    build: { assetsInlineLimit: 0 },
    // The prerender bundle is written to dist/ and resolves its bare imports from
    // the root node_modules. Astro needs cookie 2.x, but another dependency tree
    // (@lhci/cli -> express) can hoist cookie 0.x there, which has no named exports.
    // Bundling it removes the dependency on how packages are hoisted.
    resolve: { noExternal: ['cookie'] },
  },
});
