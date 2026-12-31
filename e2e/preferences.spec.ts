import { expect, test, type Locator, type Page } from '@playwright/test';
import { watchBrowserProblems } from './helpers/collector.ts';
import { readCheckedPaths } from './helpers/pages.ts';

const paths = await readCheckedPaths();
const themeButton = (page: Page, value: 'auto' | 'light' | 'dark'): Locator =>
  page.locator(`[data-theme-value="${value}"]`);
const motionButton = (page: Page): Locator =>
  page.locator('[data-motion-toggle]');
const html = (page: Page): Locator => page.locator('html');

/** Keys of the elements reached by `count` presses of Tab. */
async function tabSequence(page: Page, count: number): Promise<string[]> {
  const keys: string[] = [];
  for (let i = 0; i < count; i += 1) {
    await page.keyboard.press('Tab');
    keys.push(
      await page.evaluate(() => {
        const element = document.activeElement as HTMLElement | null;
        return element?.dataset.themeValue
          ? `theme:${element.dataset.themeValue}`
          : element && 'motionToggle' in element.dataset
            ? 'motion'
            : (element?.className ?? '') || (element?.tagName ?? 'none');
      }),
    );
  }
  return keys;
}

/** Height in CSS pixels of the site header. */
const headerHeight = (page: Page): Promise<number> =>
  page
    .locator('body > header')
    .evaluate((element) => element.getBoundingClientRect().height);
const scrollBehavior = (page: Page): Promise<string> =>
  html(page).evaluate((element) => getComputedStyle(element).scrollBehavior);
/** Number of CSS animations running on the demo element of the home page. */
const runningAnimations = (page: Page): Promise<number> =>
  page
    .locator('.scroll-reveal')
    .evaluate((element) => element.getAnimations().length);

test.describe('theme', () => {
  test('theme-init.js is the first head script, classic and blocking, before the stylesheets', async ({
    request,
  }) => {
    const markup = await (await request.get('/')).text();
    const head = markup.slice(
      markup.indexOf('<head'),
      markup.indexOf('</head>'),
    );
    const scripts = [...head.matchAll(/<script\b[^>]*>/g)].map((m) => m[0]);
    expect(scripts[0]).toMatch(/src="\/theme-init\.js"/);
    expect(scripts[0]).not.toMatch(/\b(async|defer|type=)/);
    expect(head.indexOf('/theme-init.js')).toBeLessThan(
      head.indexOf('rel="stylesheet"'),
    );
  });

  test('a stored theme is applied by theme-init.js alone, before any other script', async ({
    page,
  }) => {
    await page.addInitScript(() => {
      localStorage.setItem('df-theme', 'dark');
    });
    // Without the module script (toggles), only the blocking head script can set the theme.
    await page.route('**/_astro/*.js', (route) => route.abort());
    await page.goto('/', { waitUntil: 'domcontentloaded' });
    await expect(html(page)).toHaveAttribute('data-theme', 'dark');
    const scheme = await page.evaluate(
      () => getComputedStyle(document.documentElement).colorScheme,
    );
    expect(scheme).toBe('dark');
  });

  test('works with the keyboard alone and persists after a reload', async ({
    page,
  }) => {
    await page.goto('/');
    await expect(page.locator('[data-theme-toggle]')).toBeVisible();

    const sequence = await tabSequence(page, 12);
    expect(sequence[0], 'the skip link is the first stop').toBe('skip-link');
    expect(
      sequence.filter((key) => key.startsWith('theme:') || key === 'motion'),
    ).toEqual(['theme:auto', 'theme:light', 'theme:dark', 'motion']);

    await themeButton(page, 'dark').focus();
    await page.keyboard.press('Space');
    await expect(themeButton(page, 'dark')).toHaveAttribute(
      'aria-pressed',
      'true',
    );
    await expect(themeButton(page, 'auto')).toHaveAttribute(
      'aria-pressed',
      'false',
    );
    await expect(html(page)).toHaveAttribute('data-theme', 'dark');

    await page.keyboard.press('Shift+Tab');
    await expect(themeButton(page, 'light')).toBeFocused();
    await page.keyboard.press('Enter');
    await expect(themeButton(page, 'light')).toHaveAttribute(
      'aria-pressed',
      'true',
    );
    await expect(html(page)).toHaveAttribute('data-theme', 'light');

    await page.reload();
    await expect(html(page)).toHaveAttribute('data-theme', 'light');
    await expect(themeButton(page, 'light')).toHaveAttribute(
      'aria-pressed',
      'true',
    );

    await themeButton(page, 'auto').focus();
    await page.keyboard.press('Enter');
    await expect(html(page)).not.toHaveAttribute('data-theme', /.+/);
    await expect(themeButton(page, 'auto')).toHaveAttribute(
      'aria-pressed',
      'true',
    );
  });
});

test.describe('layout shift', () => {
  test('the header keeps its height when the script reveals the toggles', async ({
    page,
  }) => {
    // Without the module script only theme-init.js runs: data-js is set, the
    // toggles take their room but stay invisible.
    await page.route('**/_astro/*.js', (route) => route.abort());
    await page.goto('/');
    await expect(html(page)).toHaveAttribute('data-js', '');
    await expect(page.locator('[data-theme-toggle]')).toBeHidden();
    await expect(motionButton(page)).toBeHidden();
    const reserved = await headerHeight(page);
    await page.unroute('**/_astro/*.js');
    await page.reload();
    await expect(page.locator('[data-theme-toggle]')).toBeVisible();
    await expect(motionButton(page)).toBeVisible();
    expect(await headerHeight(page)).toBe(reserved);
  });
});

test.describe('stop animations', () => {
  test.use({ reducedMotion: 'no-preference' });

  test('the toggle stops the demo animation, with the keyboard, and persists', async ({
    page,
  }) => {
    await page.goto('/');
    await expect(motionButton(page)).toBeVisible();
    expect(
      await runningAnimations(page),
      'the demo animates before the toggle (otherwise this test proves nothing)',
    ).toBeGreaterThan(0);
    expect(await scrollBehavior(page)).toBe('smooth');

    await motionButton(page).focus();
    await page.keyboard.press('Enter');
    await expect(motionButton(page)).toHaveAttribute('aria-pressed', 'true');
    await expect(html(page)).toHaveAttribute('data-motion', 'off');
    expect(await runningAnimations(page)).toBe(0);
    expect(await scrollBehavior(page)).toBe('auto');

    await page.reload();
    await expect(html(page)).toHaveAttribute('data-motion', 'off');
    await expect(motionButton(page)).toHaveAttribute('aria-pressed', 'true');
    expect(await runningAnimations(page)).toBe(0);

    await motionButton(page).focus();
    await page.keyboard.press('Space');
    await expect(html(page)).not.toHaveAttribute('data-motion', /.+/);
    expect(await runningAnimations(page)).toBeGreaterThan(0);
  });
});

test.describe('prefers-reduced-motion: reduce', () => {
  test.use({ reducedMotion: 'reduce' });

  test('stops the demo animation without the toggle', async ({ page }) => {
    await page.goto('/');
    await expect(motionButton(page)).toBeVisible();
    await expect(motionButton(page)).toHaveAttribute('aria-pressed', 'false');
    expect(await runningAnimations(page)).toBe(0);
    expect(await scrollBehavior(page), 'no smooth scrolling').toBe('auto');
  });
});

test.describe('content security policy', () => {
  for (const path of paths) {
    test(`${path} raises no securitypolicyviolation while the toggles are used`, async ({
      page,
    }) => {
      const problems = await watchBrowserProblems(page);
      await page.goto(path);
      await themeButton(page, 'dark').click();
      await themeButton(page, 'auto').click();
      await motionButton(page).click();
      await problems.collectCsp();
      expect(problems.list).toEqual([]);
    });
  }
});
