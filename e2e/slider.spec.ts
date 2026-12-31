import { expect, test, type Locator, type Page } from '@playwright/test';
import { en } from '../src/i18n/en.ts';
import { interpolate } from '../src/i18n/index.ts';
import { AUTOPLAY_INTERVAL_MS } from '../src/lib/carousel.ts';
import { watchBrowserProblems } from './helpers/collector.ts';

const labels = en.home.quotes;

const section = (page: Page): Locator => page.locator('[data-quotes]');
const track = (page: Page): Locator => page.locator('[data-quotes-track]');
const controls = (page: Page): Locator =>
  page.locator('[data-quotes-controls]');
const pauseButton = (page: Page): Locator =>
  page.locator('[data-quotes-pause]');
const dot = (page: Page, number: number): Locator =>
  page.locator('[data-quotes-dot]').nth(number - 1);
/** The dot of the quote on show; its text is the number of the quote. */
const currentDot = (page: Page): Locator =>
  page.locator('[data-quotes-dot][aria-current="true"]');
const motionToggle = (page: Page): Locator =>
  page.locator('[data-motion-toggle]');

/** Name of the slider control that has the focus (previous, dot, next, pause). */
const focusedControl = (page: Page): Promise<string> =>
  page.evaluate(() => {
    const dataset = (document.activeElement as HTMLElement).dataset;
    return Object.keys(dataset)
      .filter((key) => key.startsWith('quotes'))
      .map((key) => key.slice('quotes'.length).toLowerCase())
      .join();
  });

/** Distance in pixels between the left edge of a slide and the one of the track. */
const slideOffset = (page: Page, number: number): Promise<number> =>
  page.evaluate((index) => {
    const root = document.querySelector('[data-quotes-track]');
    const slide = root?.children.item(index);
    return Math.abs(
      (slide?.getBoundingClientRect().left ?? Number.NaN) -
        (root?.getBoundingClientRect().left ?? 0),
    );
  }, number - 1);

const blurFocused = (page: Page): Promise<void> =>
  page.evaluate(() => {
    (document.activeElement as HTMLElement).blur();
  });

/**
 * Freezes the clock once the page is up, so only runFor moves the slider
 * timer. Moving the focus into the slider and out again restarts the interval
 * at the frozen time: the phase of the timer no longer depends on how long
 * the page took to load.
 */
async function openWithFrozenClock(page: Page): Promise<void> {
  await page.clock.install();
  await page.goto('/');
  await expect(controls(page)).toBeVisible();
  await page.clock.pauseAt(new Date(Date.now() + 1000));
  await page.locator('[data-quotes-next]').focus();
  await blurFocused(page);
}

test.describe('slider, motion allowed', () => {
  test.use({ reducedMotion: 'no-preference' });

  test('turns the quotes into one slide at a time with its controls', async ({
    page,
  }) => {
    await page.goto('/');
    await expect(section(page)).toHaveAttribute(
      'aria-roledescription',
      'carousel',
    );
    await expect(page.locator('.quote-card')).toHaveCount(4);
    await expect(controls(page)).toBeVisible();
    await expect(currentDot(page)).toHaveText('1');
    expect(await slideOffset(page, 1)).toBeLessThan(2);
    await expect.poll(() => slideOffset(page, 2)).toBeGreaterThan(100);
  });

  test('works with the keyboard alone', async ({ page }) => {
    await page.goto('/');
    await expect(controls(page)).toBeVisible();
    await page.locator('[data-quotes-previous]').focus();
    const order: string[] = [await focusedControl(page)];
    for (let step = 0; step < 6; step += 1) {
      await page.keyboard.press('Tab');
      order.push(await focusedControl(page));
    }
    expect(order).toEqual([
      'previous',
      'dot',
      'dot',
      'dot',
      'dot',
      'next',
      'pause',
    ]);
    await page.locator('[data-quotes-next]').focus();
    await page.keyboard.press('Enter');
    await expect(currentDot(page)).toHaveText('2');
    await expect.poll(() => slideOffset(page, 2)).toBeLessThan(2);
    await page.keyboard.press('Space');
    await expect(currentDot(page)).toHaveText('3');
    await page.locator('[data-quotes-previous]').focus();
    await page.keyboard.press('Enter');
    await expect(currentDot(page)).toHaveText('2');
    await dot(page, 4).focus();
    await page.keyboard.press('Enter');
    await expect(currentDot(page)).toHaveText('4');
    await expect.poll(() => slideOffset(page, 4)).toBeLessThan(2);
    await page.locator('[data-quotes-next]').focus();
    await page.keyboard.press('Enter');
    await expect(currentDot(page)).toHaveText('1');
    await expect.poll(() => slideOffset(page, 1)).toBeLessThan(2);
    await page.locator('[data-quotes-previous]').focus();
    await page.keyboard.press('Space');
    await expect(currentDot(page)).toHaveText('4');
  });

  test('the track itself takes the arrow keys', async ({ page }) => {
    await page.goto('/');
    await expect(controls(page)).toBeVisible();
    await track(page).focus();
    await page.keyboard.press('ArrowRight');
    await expect(currentDot(page)).toHaveText('2');
    await expect.poll(() => slideOffset(page, 2)).toBeLessThan(2);
    await page.keyboard.press('ArrowLeft');
    await expect(currentDot(page)).toHaveText('1');
  });

  test('names the slides and the controls from the dictionary', async ({
    page,
  }) => {
    await page.goto('/en/');
    await expect(controls(page)).toBeVisible();
    await expect(page.locator('.quote-card').first()).toHaveAttribute(
      'aria-label',
      interpolate(labels.slide, { n: 1, total: 4 }),
    );
    await expect(page.locator('[data-quotes-next]')).toHaveAttribute(
      'aria-label',
      labels.next,
    );
    await expect(dot(page, 3)).toHaveAttribute(
      'aria-label',
      interpolate(labels.goTo, { n: 3 }),
    );
    await expect(pauseButton(page)).toHaveAttribute('aria-label', labels.pause);
    await pauseButton(page).focus();
    await page.keyboard.press('Enter');
    await expect(pauseButton(page)).toHaveAttribute('aria-label', labels.play);
    await page.keyboard.press('Enter');
    await expect(pauseButton(page)).toHaveAttribute('aria-label', labels.pause);
  });

  test('advances by itself every 6 seconds', async ({ page }) => {
    expect(AUTOPLAY_INTERVAL_MS).toBe(6000);
    await openWithFrozenClock(page);
    await expect(track(page)).toHaveAttribute('aria-live', 'off');
    await expect(currentDot(page)).toHaveText('1');
    await page.clock.runFor(AUTOPLAY_INTERVAL_MS);
    await expect(currentDot(page)).toHaveText('2');
    await expect.poll(() => slideOffset(page, 2)).toBeLessThan(2);
    await page.clock.runFor(AUTOPLAY_INTERVAL_MS);
    await expect(currentDot(page)).toHaveText('3');
  });

  test('the pause button stops it and the play button resumes it', async ({
    page,
  }) => {
    await openWithFrozenClock(page);
    await pauseButton(page).focus();
    await page.keyboard.press('Enter');
    await expect(pauseButton(page)).toHaveAttribute('data-paused', '');
    await expect(track(page)).toHaveAttribute('aria-live', 'polite');
    // Take the focus off the button: only the pause state is under test.
    await blurFocused(page);
    await page.clock.runFor(3 * AUTOPLAY_INTERVAL_MS);
    await expect(currentDot(page)).toHaveText('1');
    await pauseButton(page).focus();
    await page.keyboard.press('Enter');
    await expect(pauseButton(page)).not.toHaveAttribute('data-paused', /.*/);
    await blurFocused(page);
    await expect(track(page)).toHaveAttribute('aria-live', 'off');
    await page.clock.runFor(AUTOPLAY_INTERVAL_MS);
    await expect(currentDot(page)).toHaveText('2');
  });

  test('a visitor action restarts the interval', async ({ page }) => {
    await openWithFrozenClock(page);
    await page.clock.runFor(AUTOPLAY_INTERVAL_MS - 1000);
    await page.locator('[data-quotes-next]').focus();
    await page.keyboard.press('Enter');
    await expect(currentDot(page)).toHaveText('2');
    await blurFocused(page);
    // Less than a full interval after the click: still on the quote picked.
    await page.clock.runFor(AUTOPLAY_INTERVAL_MS - 1000);
    await expect(currentDot(page)).toHaveText('2');
    await page.clock.runFor(1500);
    await expect(currentDot(page)).toHaveText('3');
  });

  test('holds still while the pointer is over it', async ({ page }) => {
    await openWithFrozenClock(page);
    await section(page).hover();
    await expect(track(page)).toHaveAttribute('aria-live', 'polite');
    await page.clock.runFor(2 * AUTOPLAY_INTERVAL_MS);
    await expect(currentDot(page)).toHaveText('1');
    await page.mouse.move(0, 0);
    await expect(track(page)).toHaveAttribute('aria-live', 'off');
    await page.clock.runFor(AUTOPLAY_INTERVAL_MS);
    await expect(currentDot(page)).toHaveText('2');
  });

  test('holds still while the focus is inside it', async ({ page }) => {
    await openWithFrozenClock(page);
    await page.locator('[data-quotes-next]').focus();
    await expect(track(page)).toHaveAttribute('aria-live', 'polite');
    await page.clock.runFor(2 * AUTOPLAY_INTERVAL_MS);
    await expect(currentDot(page)).toHaveText('1');
    await blurFocused(page);
    await expect(track(page)).toHaveAttribute('aria-live', 'off');
    await page.clock.runFor(AUTOPLAY_INTERVAL_MS);
    await expect(currentDot(page)).toHaveText('2');
  });

  test('stops by itself when the animations are stopped with the toggle', async ({
    page,
  }) => {
    await openWithFrozenClock(page);
    await page.clock.runFor(AUTOPLAY_INTERVAL_MS);
    await expect(currentDot(page)).toHaveText('2');
    await motionToggle(page).focus();
    await page.keyboard.press('Enter');
    await blurFocused(page);
    await expect(page.locator('html')).toHaveAttribute('data-motion', 'off');
    await expect(pauseButton(page)).toBeHidden();
    await expect(track(page)).toHaveAttribute('aria-live', 'polite');
    await page.clock.runFor(5 * AUTOPLAY_INTERVAL_MS);
    await expect(currentDot(page)).toHaveText('2');
    await motionToggle(page).focus();
    await page.keyboard.press('Enter');
    await blurFocused(page);
    await expect(pauseButton(page)).toBeVisible();
    await page.clock.runFor(AUTOPLAY_INTERVAL_MS);
    await expect(currentDot(page)).toHaveText('3');
  });

  test('raises no console error and no CSP violation', async ({ page }) => {
    const problems = await watchBrowserProblems(page);
    await page.goto('/');
    await expect(controls(page)).toBeVisible();
    await page.locator('[data-quotes-next]').focus();
    await page.keyboard.press('Enter');
    await pauseButton(page).focus();
    await page.keyboard.press('Enter');
    await problems.collectCsp();
    expect(problems.list).toEqual([]);
  });
});

test.describe('slider, animations stopped by the stored choice', () => {
  test.beforeEach(async ({ page }) => {
    await page.addInitScript(() => {
      localStorage.setItem('df-motion', 'off');
    });
  });

  test('never advances by itself and has no pause button', async ({ page }) => {
    await openWithFrozenClock(page);
    await expect(page.locator('html')).toHaveAttribute('data-motion', 'off');
    await expect(pauseButton(page)).toBeHidden();
    await expect(track(page)).toHaveAttribute('aria-live', 'polite');
    await page.clock.runFor(5 * AUTOPLAY_INTERVAL_MS);
    await expect(currentDot(page)).toHaveText('1');
  });

  test('still moves with the buttons, without smooth scrolling', async ({
    page,
  }) => {
    await page.goto('/');
    await expect(controls(page)).toBeVisible();
    await page.locator('[data-quotes-next]').focus();
    await page.keyboard.press('Enter');
    await expect(currentDot(page)).toHaveText('2');
    await expect.poll(() => slideOffset(page, 2)).toBeLessThan(2);
  });
});

test.describe('slider, reduced motion', () => {
  test.use({ reducedMotion: 'reduce' });

  test('never advances by itself and has no pause button', async ({ page }) => {
    await openWithFrozenClock(page);
    await expect(pauseButton(page)).toBeHidden();
    await expect(track(page)).toHaveAttribute('aria-live', 'polite');
    await page.clock.runFor(5 * AUTOPLAY_INTERVAL_MS);
    await expect(currentDot(page)).toHaveText('1');
    await page.locator('[data-quotes-next]').focus();
    await page.keyboard.press('Enter');
    await expect(currentDot(page)).toHaveText('2');
  });
});

test.describe('slider, without JavaScript', () => {
  test.use({ javaScriptEnabled: false });

  test('shows the four quotes one under the other and no control', async ({
    page,
  }) => {
    await page.goto('/');
    await expect(page.locator('.quote-card:visible')).toHaveCount(4);
    await expect(controls(page)).toBeHidden();
    await expect(page.locator('[data-quotes-dot]:visible')).toHaveCount(0);
    for (const text of ['on war?', 'Je veux OUAR']) {
      await expect(track(page)).toContainText(text);
    }
  });
});
