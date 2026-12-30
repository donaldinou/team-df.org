import { expect, test } from '@playwright/test';

// Baselines live in e2e/__screenshots__ and exist for the Linux Playwright image only:
// generate them with `yarn test:e2e:update`, never on the host.
const PAGES = [
  { name: 'home-fr', path: '/' },
  { name: 'home-en', path: '/en/' },
  { name: 'not-found', path: '/404.html' },
] as const;

for (const colorScheme of ['light', 'dark'] as const) {
  test.describe(colorScheme, () => {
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
          mask: [page.locator('footer p')],
        });
      });
    }
  });
}
