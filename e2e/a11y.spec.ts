import AxeBuilder from '@axe-core/playwright';
import { expect, test } from '@playwright/test';
import { TEAM_NAME_ACCESSIBLE } from '../config/site.ts';
import { readCheckedPaths } from './helpers/pages.ts';

const WCAG_22_AA = ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'];
const paths = await readCheckedPaths();

interface Mode {
  name: string;
  colorScheme: 'light' | 'dark';
  /** Stored df-theme choice; "auto" lets the system scheme decide. */
  theme: 'auto' | 'light' | 'dark';
}
// The explicit choices run against the opposite system scheme, so a choice that
// is ignored would show up as a contrast failure or a wrong theme.
const MODES: Mode[] = [
  { name: 'system light', colorScheme: 'light', theme: 'auto' },
  { name: 'system dark', colorScheme: 'dark', theme: 'auto' },
  {
    name: 'stored light on a dark system',
    colorScheme: 'dark',
    theme: 'light',
  },
  {
    name: 'stored dark on a light system',
    colorScheme: 'light',
    theme: 'dark',
  },
];

for (const mode of MODES) {
  test.describe(`axe, ${mode.name}`, () => {
    test.use({ colorScheme: mode.colorScheme });

    for (const path of paths) {
      test(`${path} has no WCAG 2.2 AA violation`, async ({ page }) => {
        await page.addInitScript((theme) => {
          localStorage.setItem('df-theme', theme);
        }, mode.theme);
        await page.goto(path);
        // The toggles are revealed by the client script: audit the final page.
        await expect(page.locator('[data-theme-toggle]')).toBeVisible();
        const results = await new AxeBuilder({ page })
          .withTags(WCAG_22_AA)
          .analyze();
        expect(results.violations).toEqual([]);
      });
    }
  });
}

// The tag is shown as [*DF*] and read "Team DF" (content brief, Identity).
test.describe('accessible name of the brand', () => {
  for (const path of paths) {
    test(`${path} names the brand "${TEAM_NAME_ACCESSIBLE}" in the header and the footer`, async ({
      page,
    }) => {
      await page.goto(path);
      await expect(
        page.getByRole('banner').getByRole('link', {
          name: TEAM_NAME_ACCESSIBLE,
          exact: true,
        }),
      ).toHaveCount(1);
      await expect(page.getByRole('contentinfo')).toMatchAriaSnapshot(
        String.raw`- paragraph: /© \d{4} Team DF/`,
      );
    });
  }
});
