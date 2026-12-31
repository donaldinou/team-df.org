import { expect, test } from '@playwright/test';
import { LOCALES, PAGE_IDS } from '../config/site.ts';
import { pagePath } from '../src/lib/routes.ts';
// Baselines live in e2e/__screenshots__ and exist for the Linux Playwright image only:
// generate them with `yarn test:e2e:update`, never on the host.
// DRAFT(C-09): mobile and desktop only, no tablet. Nine pages (4 pages x 2 languages + the bilingual 404), 2 themes, 2 viewports
// (visual-mobile and visual-desktop in playwright.config.ts): 36 baselines.
const PAGES = [
  ...PAGE_IDS.flatMap((id) =>
    LOCALES.map((locale) => ({
      name: `${id}-${locale}`,
      path: pagePath(id, locale),
    })),
  ),
  { name: 'not-found', path: '/404.html' },
];
for (const colorScheme of ['light', 'dark'] as const) {
  test.describe(colorScheme, () => {
    // Reduced motion shows the final state: real figures, no overlay, nothing clipped.
    test.use({ colorScheme, reducedMotion: 'reduce' });
    for (const { name, path } of PAGES) {
      test(name, async ({ page }) => {
        await page.goto(path);
        // Final layout: the toggles appear once the client script has run.
        await expect(page.locator('[data-theme-toggle]')).toBeVisible();
        await page.evaluate(() => document.fonts.ready);
        await expect(page).toHaveScreenshot(`${name}-${colorScheme}.png`, {
          fullPage: true,
          // The footer shows the build year, which would break the baseline every January.
          mask: [page.locator('[data-footer-year]')],
        });
      });
    }
  });
}
