import { expect, test, type Locator, type Page } from '@playwright/test';
import { IMPACT_LIFETIME_MS, MAX_IMPACTS } from '../src/lib/effects.ts';
import { pagePath } from '../src/lib/routes.ts';
import { watchBrowserProblems } from './helpers/collector.ts';

/** A laptop or a desktop: fine pointer that can hover. */
const MOUSE = {
  isMobile: false,
  hasTouch: false,
  viewport: { width: 1280, height: 800 },
} as const;
/** A phone: coarse pointer, no hover. */
const PHONE = {
  isMobile: true,
  hasTouch: true,
  viewport: { width: 412, height: 915 },
} as const;

/** Beside the content column of the 1280 px layout: no link under the pointer. */
const MARGIN_X = 40;

const overlay = (page: Page): Locator => page.locator('[data-fx-overlay]');
const crosshair = (page: Page): Locator => page.locator('[data-fx-crosshair]');
const impacts = (page: Page): Locator => page.locator('.fx-impact');
const motionToggle = (page: Page): Locator =>
  page.locator('[data-motion-toggle]');

const pageHeight = (page: Page): Promise<number> =>
  page.evaluate(() => document.documentElement.scrollHeight);

/** Whether the page scrolls sideways (an effect must never make it do so). */
const overflowsSideways = (page: Page): Promise<boolean> =>
  page.evaluate(
    () =>
      document.documentElement.scrollWidth >
      document.documentElement.clientWidth,
  );

/** Centre of an element on the screen. */
async function centre(locator: Locator): Promise<[number, number]> {
  return locator.evaluate((element) => {
    const box = element.getBoundingClientRect();
    return [
      Math.round(box.left + box.width / 2),
      Math.round(box.top + box.height / 2),
    ];
  });
}

/** Waits for one painted frame, so that a script reacting to the last event has run. */
const nextFrame = (page: Page): Promise<void> =>
  page.evaluate(
    () =>
      new Promise<void>((resolve) => {
        requestAnimationFrame(() => {
          resolve();
        });
      }),
  );

/** Vertical scale (0 to 1) of the line segment drawn after an event of the timeline. */
const segmentScale = (item: Locator): Promise<number> =>
  item.evaluate((element) => {
    const value = getComputedStyle(element, '::after').scale;
    const parts = value.split(' ');
    return value === 'none' ? 1 : Number(parts[1] ?? parts[0]);
  });

/** Number of CSS animations (pseudo-elements included) running below an element. */
const animationsIn = (locator: Locator): Promise<number> =>
  locator.evaluate(
    (element) => element.getAnimations({ subtree: true }).length,
  );

/** Number of CSS animations or transitions on the element itself. */
const animationsOf = (locator: Locator): Promise<number> =>
  locator.evaluate((element) => element.getAnimations().length);

const transformOf = (locator: Locator): Promise<string> =>
  locator.evaluate((element) => getComputedStyle(element).transform);

/** Presses `count` times at distinct heights of the left margin. */
async function clickMargin(page: Page, count: number): Promise<void> {
  for (let index = 0; index < count; index += 1) {
    await page.mouse.click(MARGIN_X, 200 + index * 40);
  }
}

test.describe('crosshair', () => {
  test.describe('fine pointer, motion allowed', () => {
    test.use({ ...MOUSE, reducedMotion: 'no-preference' });

    test('is a hidden overlay that takes nothing from the page', async ({
      page,
    }) => {
      await page.goto('/');
      await expect(overlay(page)).toHaveAttribute('aria-hidden', 'true');
      const style = await overlay(page).evaluate((element) => {
        const computed = getComputedStyle(element);
        return {
          position: computed.position,
          pointerEvents: computed.pointerEvents,
          bodyCursor: getComputedStyle(document.body).cursor,
        };
      });
      expect(style).toEqual({
        position: 'fixed',
        pointerEvents: 'none',
        bodyCursor: 'auto',
      });
      await expect(overlay(page)).not.toHaveAttribute('data-crosshair', /.+/);
    });

    test('follows the mouse and leaves with it', async ({ page }) => {
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      await page.mouse.move(300, 250);
      await expect(overlay(page)).toHaveAttribute('data-crosshair', 'on');
      await expect
        .poll(async () => centre(crosshair(page)))
        .toEqual([300, 250]);
      await page.mouse.move(700, 420);
      await expect
        .poll(async () => centre(crosshair(page)))
        .toEqual([700, 420]);
      await page.evaluate(() => {
        document.documentElement.dispatchEvent(
          new PointerEvent('pointerleave'),
        );
      });
      await expect(overlay(page)).not.toHaveAttribute('data-crosshair', /.+/);
    });

    test('shifts nothing: no change of height, no sideways scroll', async ({
      page,
    }) => {
      await page.goto('/');
      const before = await pageHeight(page);
      await page.mouse.move(5, 5);
      await page.mouse.move(1275, 795);
      await nextFrame(page);
      expect(await pageHeight(page)).toBe(before);
      expect(await overflowsSideways(page)).toBe(false);
    });

    test('is dropped when the animations are stopped with the toggle', async ({
      page,
    }) => {
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      await page.mouse.move(300, 250);
      await expect(overlay(page)).toHaveAttribute('data-crosshair', 'on');
      await motionToggle(page).focus();
      await page.keyboard.press('Enter');
      await expect(overlay(page)).not.toHaveAttribute('data-crosshair', /.+/);
      await expect(overlay(page)).toBeHidden();
      await page.mouse.move(500, 300);
      await nextFrame(page);
      await expect(overlay(page)).not.toHaveAttribute('data-crosshair', /.+/);
    });
  });

  test.describe('reduced motion', () => {
    test.use({ ...MOUSE, reducedMotion: 'reduce' });

    test('never shows', async ({ page }) => {
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      await page.mouse.move(300, 250);
      await nextFrame(page);
      await expect(overlay(page)).not.toHaveAttribute('data-crosshair', /.+/);
      await expect(overlay(page)).toBeHidden();
    });
  });

  test.describe('animations stopped by the stored choice', () => {
    test.use({ ...MOUSE, reducedMotion: 'no-preference' });

    test('never shows', async ({ page }) => {
      await page.addInitScript(() => {
        localStorage.setItem('df-motion', 'off');
      });
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      await page.mouse.move(300, 250);
      await nextFrame(page);
      await expect(overlay(page)).not.toHaveAttribute('data-crosshair', /.+/);
      await expect(overlay(page)).toBeHidden();
    });
  });

  test.describe('coarse pointer', () => {
    test.use({ ...PHONE, reducedMotion: 'no-preference' });

    test('never shows on a phone', async ({ page }) => {
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      await page.mouse.move(100, 250);
      await nextFrame(page);
      await expect(overlay(page)).not.toHaveAttribute('data-crosshair', /.+/);
    });
  });
});

test.describe('bullet impacts', () => {
  test.describe('fine pointer, motion allowed', () => {
    test.use({ ...MOUSE, reducedMotion: 'no-preference' });

    test('a press leaves an aria-hidden impact under the pointer', async ({
      page,
    }) => {
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      await page.mouse.click(MARGIN_X, 300);
      await expect(impacts(page)).toHaveCount(1);
      expect(await centre(impacts(page))).toEqual([MARGIN_X, 300]);
      await expect(page.locator('[data-fx-overlay] .fx-impact')).toHaveCount(1);
      await expect(overlay(page)).toHaveAttribute('aria-hidden', 'true');
      expect(
        await impacts(page).evaluate((element) => ({
          pointerEvents: getComputedStyle(element).pointerEvents,
          text: element.textContent,
          focusable: element.hasAttribute('tabindex'),
        })),
      ).toEqual({ pointerEvents: 'none', text: '', focusable: false });
    });

    test('never shows more than 8 and keeps the newest', async ({ page }) => {
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      for (let index = 0; index < MAX_IMPACTS + 5; index += 1) {
        await page.mouse.click(MARGIN_X, 100 + index * 40);
        expect(await impacts(page).count()).toBeLessThanOrEqual(MAX_IMPACTS);
      }
      await expect(impacts(page)).toHaveCount(MAX_IMPACTS);
      const [, lastY] = await centre(impacts(page).last());
      expect(lastY).toBe(100 + (MAX_IMPACTS + 4) * 40);
      const [, firstY] = await centre(impacts(page).first());
      expect(firstY).toBe(100 + 5 * 40);
    });

    test('each one goes away after 4 seconds', async ({ page }) => {
      await page.clock.install();
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      await page.clock.pauseAt(new Date(Date.now() + 1000));
      await page.mouse.click(MARGIN_X, 300);
      await expect(impacts(page)).toHaveCount(1);
      await page.clock.runFor(IMPACT_LIFETIME_MS - 100);
      await expect(impacts(page)).toHaveCount(1);
      await page.clock.runFor(200);
      await expect(impacts(page)).toHaveCount(0);
    });

    test('only the main button leaves one', async ({ page }) => {
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      await page.mouse.click(MARGIN_X, 300, { button: 'right' });
      await page.mouse.click(MARGIN_X, 340, { button: 'middle' });
      await nextFrame(page);
      await expect(impacts(page)).toHaveCount(0);
      await page.mouse.click(MARGIN_X, 380);
      await expect(impacts(page)).toHaveCount(1);
    });

    test('shift nothing: the pages keep their height and never scroll sideways', async ({
      page,
    }) => {
      for (const path of [pagePath('home', 'fr'), pagePath('history', 'fr')]) {
        await page.goto(path);
        await expect(motionToggle(page)).toBeVisible();
        const before = await pageHeight(page);
        await clickMargin(page, MAX_IMPACTS + 2);
        await page.mouse.click(1275, 795);
        await expect(impacts(page)).toHaveCount(MAX_IMPACTS);
        expect(await pageHeight(page)).toBe(before);
        expect(await overflowsSideways(page)).toBe(false);
      }
    });

    test('the toggle clears them and stops new ones', async ({ page }) => {
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      await clickMargin(page, 3);
      await expect(impacts(page)).toHaveCount(3);
      await motionToggle(page).focus();
      await page.keyboard.press('Enter');
      await expect(page.locator('html')).toHaveAttribute('data-motion', 'off');
      await expect(impacts(page)).toHaveCount(0);
      await page.mouse.click(MARGIN_X, 300);
      await nextFrame(page);
      await expect(impacts(page)).toHaveCount(0);
    });

    test('raise no console error and no CSP violation', async ({ page }) => {
      const problems = await watchBrowserProblems(page);
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      await page.mouse.move(300, 250);
      await clickMargin(page, MAX_IMPACTS + 1);
      await expect(impacts(page)).toHaveCount(MAX_IMPACTS);
      await problems.collectCsp();
      expect(problems.list).toEqual([]);
    });
  });

  test.describe('reduced motion', () => {
    test.use({ ...MOUSE, reducedMotion: 'reduce' });

    test('leave none', async ({ page }) => {
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      await clickMargin(page, 3);
      await nextFrame(page);
      await expect(impacts(page)).toHaveCount(0);
    });
  });

  test.describe('animations stopped by the stored choice', () => {
    test.use({ ...MOUSE, reducedMotion: 'no-preference' });

    test('leave none', async ({ page }) => {
      await page.addInitScript(() => {
        localStorage.setItem('df-motion', 'off');
      });
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      await clickMargin(page, 3);
      await nextFrame(page);
      await expect(impacts(page)).toHaveCount(0);
    });
  });

  test.describe('finger', () => {
    test.use({ ...PHONE, reducedMotion: 'no-preference' });

    test('a tap leaves none', async ({ page }) => {
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      await page.touchscreen.tap(8, 300);
      await nextFrame(page);
      await expect(impacts(page)).toHaveCount(0);
    });
  });
});

test.describe('CSS effects, motion allowed', () => {
  test.use({ ...MOUSE, reducedMotion: 'no-preference' });

  test('the hero ducks breathe and blink', async ({ page }) => {
    await page.goto('/');
    await expect(page.locator('.hero-ducks svg')).toHaveCount(3);
    for (const hook of ['.df-rig-body', '.df-eye-left', '.df-eye-right']) {
      const hooks = page.locator(`.hero-ducks ${hook}`);
      await expect(hooks).toHaveCount(3);
      expect(
        await hooks.evaluateAll((elements) =>
          elements.map((element) => element.getAnimations().length),
        ),
      ).toEqual([1, 1, 1]);
    }
  });

  test('the quote bar is wiped in as it enters the viewport', async ({
    page,
  }) => {
    await page.goto('/');
    expect(await animationsOf(page.locator('.quotes-track'))).toBe(1);
  });

  test('the timeline draws its line and its dots as the events scroll in', async ({
    page,
  }) => {
    await page.goto(pagePath('history', 'fr'));
    const items = page.locator('.timeline-item');
    await expect(items).toHaveCount(9);
    expect(
      await items.evaluateAll((elements) =>
        elements.map(
          (element) => element.getAnimations({ subtree: true }).length,
        ),
      ),
    ).toEqual(Array.from({ length: 9 }, () => 2));
    await items.first().scrollIntoViewIfNeeded();
    await expect.poll(() => segmentScale(items.first())).toBe(1);
    expect(await segmentScale(items.last())).toBeLessThan(0.5);
    await page.evaluate(() => {
      window.scrollTo({
        top: document.documentElement.scrollHeight,
        behavior: 'instant',
      });
    });
    await expect.poll(() => segmentScale(items.last())).toBe(1);
  });

  test('a member card tilts on hover', async ({ page }) => {
    await page.goto(pagePath('team', 'fr'));
    const card = page.locator('.member-card').first();
    expect(await transformOf(card)).toBe('none');
    await card.hover();
    await expect.poll(() => transformOf(card)).toMatch(/^matrix3d\(/);
    await page.mouse.move(0, 0);
    await expect.poll(() => transformOf(card)).toBe('none');
  });

  test('the effects raise no console error and no CSP violation', async ({
    page,
  }) => {
    const problems = await watchBrowserProblems(page);
    for (const id of ['home', 'team', 'history'] as const) {
      await page.goto(pagePath(id, 'fr'));
      await expect(motionToggle(page)).toBeVisible();
      await page.mouse.wheel(0, 3000);
      await nextFrame(page);
    }
    await problems.collectCsp();
    expect(problems.list).toEqual([]);
  });
});

for (const { name, reducedMotion, stored } of [
  { name: 'reduced motion', reducedMotion: 'reduce', stored: 'on' },
  {
    name: 'animations stopped by the stored choice',
    reducedMotion: 'no-preference',
    stored: 'off',
  },
] as const) {
  test.describe(`CSS effects, ${name}`, () => {
    test.use({ ...MOUSE, reducedMotion });

    test.beforeEach(async ({ page }) => {
      await page.addInitScript((value) => {
        localStorage.setItem('df-motion', value);
      }, stored);
    });

    test('nothing moves: no idle, no wipe, no scroll drawing, no tilt', async ({
      page,
    }) => {
      await page.goto('/');
      await expect(motionToggle(page)).toBeVisible();
      expect(await animationsIn(page.locator('.hero-ducks'))).toBe(0);
      expect(await animationsOf(page.locator('.quotes-track'))).toBe(0);
      await page.goto(pagePath('history', 'fr'));
      await expect(motionToggle(page)).toBeVisible();
      expect(await animationsIn(page.locator('.timeline'))).toBe(0);
      expect(await segmentScale(page.locator('.timeline-item').last())).toBe(1);
      await page.goto(pagePath('team', 'fr'));
      await expect(motionToggle(page)).toBeVisible();
      const card = page.locator('.member-card').first();
      await card.hover();
      await nextFrame(page);
      expect(await transformOf(card)).toBe('none');
    });
  });
}
