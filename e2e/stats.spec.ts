import { expect, test, type Locator, type Page } from '@playwright/test';
import { watchBrowserProblems } from './helpers/collector.ts';
import { COUNT_UP_DURATION_MS } from '../src/lib/countUp.ts';
import { gaugeSegments, statsSummary } from '../src/lib/stats.ts';

/** matches, wins, losses, draws: the last statistics of the team (11 August 2009). */
const FINAL = [649, 408, 204, 37];
const STATS = {
  matches: 649,
  wins: 408,
  losses: 204,
  draws: 37,
  asOf: '2009-08-11',
};

const block = (page: Page): Locator => page.locator('[data-stats]');
const motionToggle = (page: Page): Locator =>
  page.locator('[data-motion-toggle]');

/** The four counted figures as numbers, in the order of the block. */
async function figures(page: Page): Promise<number[]> {
  const texts = await block(page).locator('[data-count]').allTextContents();
  return texts.map((text) => Number(text.trim()));
}

const wins = async (page: Page): Promise<number> => {
  const [, value = Number.NaN] = await figures(page);
  return value;
};

const gaugeClip = (page: Page): Promise<string> =>
  block(page)
    .locator('.stats-gauge')
    .evaluate((element) => getComputedStyle(element).clipPath);

const pageHeight = (page: Page): Promise<number> =>
  page.evaluate(() => document.documentElement.scrollHeight);

/** Freezes the clock once the page is up, so only runFor moves the animation. */
async function openWithFrozenClock(page: Page, path = '/'): Promise<void> {
  await page.clock.install();
  await page.goto(path);
  await page.clock.pauseAt(new Date(Date.now() + 1000));
}

test.describe('stats, motion allowed', () => {
  test.use({ reducedMotion: 'no-preference' });

  test('counts up when the block enters the viewport and ends on the real figures', async ({
    page,
  }) => {
    await openWithFrozenClock(page);
    await expect(block(page)).toHaveAttribute('data-stats-state', 'armed');
    expect(await figures(page)).toEqual([0, 0, 0, 0]);
    expect(await gaugeClip(page)).not.toBe('none');
    await block(page).scrollIntoViewIfNeeded();
    await expect(block(page)).toHaveAttribute('data-stats-state', 'run');
    const seen: number[] = [];
    for (let step = 0; step < 8; step += 1) {
      await page.clock.runFor(COUNT_UP_DURATION_MS / 8 - 1);
      seen.push(await wins(page));
    }
    expect(
      seen.slice(0, -1).every((value) => value < STATS.wins),
      'below the target before the end',
    ).toBe(true);
    expect(seen).toEqual([...seen].sort((a, b) => a - b));
    expect(seen[0]).toBeGreaterThan(0);
    await page.clock.runFor(100);
    expect(await figures(page)).toEqual(FINAL);
    await expect(block(page)).not.toHaveAttribute('data-stats-state', /.+/);
    expect(await gaugeClip(page)).toBe('none');
  });

  test('counts up in real time too', async ({ page }) => {
    await page.goto('/');
    await block(page).scrollIntoViewIfNeeded();
    await expect.poll(() => figures(page)).toEqual(FINAL);
    await expect(block(page)).not.toHaveAttribute('data-stats-state', /.+/);
  });

  test('shifts nothing: the block and the page keep their height', async ({
    page,
  }) => {
    await openWithFrozenClock(page);
    const boxBefore = await block(page).boundingBox();
    const heightBefore = await pageHeight(page);
    await block(page).scrollIntoViewIfNeeded();
    await expect(block(page)).toHaveAttribute('data-stats-state', 'run');
    await page.clock.runFor(COUNT_UP_DURATION_MS / 2);
    expect((await block(page).boundingBox())?.height).toBe(boxBefore?.height);
    expect(await pageHeight(page)).toBe(heightBefore);
    await page.clock.runFor(COUNT_UP_DURATION_MS);
    expect(await figures(page)).toEqual(FINAL);
    expect((await block(page).boundingBox())?.height).toBe(boxBefore?.height);
    expect(await pageHeight(page)).toBe(heightBefore);
  });

  test('the toggle ends the animation on the real figures at once', async ({
    page,
  }) => {
    await openWithFrozenClock(page);
    await block(page).scrollIntoViewIfNeeded();
    await expect(block(page)).toHaveAttribute('data-stats-state', 'run');
    await page.clock.runFor(400);
    expect(await wins(page)).toBeLessThan(STATS.wins);
    await motionToggle(page).focus();
    await page.keyboard.press('Enter');
    await expect(page.locator('html')).toHaveAttribute('data-motion', 'off');
    expect(await figures(page)).toEqual(FINAL);
    await expect(block(page)).not.toHaveAttribute('data-stats-state', /.+/);
    expect(await gaugeClip(page)).toBe('none');
  });

  test('raises no console error and no CSP violation', async ({ page }) => {
    const problems = await watchBrowserProblems(page);
    await page.goto('/');
    await block(page).scrollIntoViewIfNeeded();
    await expect.poll(() => figures(page)).toEqual(FINAL);
    await problems.collectCsp();
    expect(problems.list).toEqual([]);
  });
});

test.describe('stats, reduced motion', () => {
  test.use({ reducedMotion: 'reduce' });

  test('shows the real figures and a complete gauge from the start', async ({
    page,
  }) => {
    await page.goto('/');
    expect(await figures(page)).toEqual(FINAL);
    await expect(block(page)).not.toHaveAttribute('data-stats-state', /.+/);
    expect(await gaugeClip(page)).toBe('none');
    await block(page).scrollIntoViewIfNeeded();
    expect(await figures(page)).toEqual(FINAL);
    expect(
      await block(page)
        .locator('.stats-gauge')
        .evaluate((element) => element.getAnimations().length),
    ).toBe(0);
  });
});

test.describe('stats, animations stopped by the stored choice', () => {
  test('shows the real figures and a complete gauge from the start', async ({
    page,
  }) => {
    await page.addInitScript(() => {
      localStorage.setItem('df-motion', 'off');
    });
    await page.goto('/');
    await expect(page.locator('html')).toHaveAttribute('data-motion', 'off');
    expect(await figures(page)).toEqual(FINAL);
    await expect(block(page)).not.toHaveAttribute('data-stats-state', /.+/);
    expect(await gaugeClip(page)).toBe('none');
  });
});

test.describe('stats, without JavaScript', () => {
  test.use({ javaScriptEnabled: false });

  test('shows the real figures and a complete gauge', async ({ page }) => {
    await page.goto('/');
    expect(await figures(page)).toEqual(FINAL);
    await expect(block(page)).not.toHaveAttribute('data-stats-state', /.+/);
    expect(await gaugeClip(page)).toBe('none');
  });
});

for (const [path, locale] of [
  ['/', 'fr'],
  ['/en/', 'en'],
] as const) {
  test.describe(`stats text alternative, ${locale}`, () => {
    test('the whole sentence is what assistive technology reads', async ({
      page,
    }) => {
      await page.goto(path);
      await expect(page.locator('[data-stats] > p.sr-only')).toHaveText(
        statsSummary(STATS, locale),
      );
      await expect(
        page.locator('[data-stats] > [aria-hidden="true"]'),
      ).toHaveCount(1);
      await expect(
        page.locator('[data-stats] > [aria-hidden="true"] .stats-value'),
      ).toHaveCount(5);
    });

    test('the gauge segments add up to the whole bar', async ({ page }) => {
      await page.goto(path);
      const widths = await block(page)
        .locator('.stats-gauge rect')
        .evaluateAll((rects) =>
          rects.map((rect) => Number(rect.getAttribute('width'))),
        );
      const expected = gaugeSegments(STATS);
      expect(widths).toEqual([expected.wins, expected.losses, expected.draws]);
      expect(widths.reduce((sum, width) => sum + width, 0)).toBe(100);
    });
  });
}
