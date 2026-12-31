import { expect, test, type Locator, type Page } from '@playwright/test';
import { CONTACT_PARTS } from '../config/site.ts';
import { en } from '../src/i18n/en.ts';
import { fr } from '../src/i18n/fr.ts';
import { joinAddress, obfuscateAddress } from '../src/lib/contact.ts';
import { pagePath } from '../src/lib/routes.ts';
import { watchBrowserProblems } from './helpers/collector.ts';

const ADDRESS = joinAddress();
/** How long the confirmation stays in the live region. */
const CLEAR_AFTER_MS = 5000;

const copyButton = (page: Page): Locator => page.locator('[data-copy-address]');
const status = (page: Page): Locator => page.locator('[data-copy-status]');
const clipboardText = (page: Page): Promise<string> =>
  page.evaluate(() => navigator.clipboard.readText());

const LOCALES = [
  { locale: 'fr', texts: fr.legal },
  { locale: 'en', texts: en.legal },
] as const;

test.describe('copy button', () => {
  test.use({ permissions: ['clipboard-read', 'clipboard-write'] });

  for (const { locale, texts } of LOCALES) {
    test.describe(locale, () => {
      const path = pagePath('legal', locale);

      test('copies the full address and announces it in the live region', async ({
        page,
      }) => {
        await page.goto(path);
        await expect(copyButton(page)).toBeVisible();
        await expect(copyButton(page)).toHaveText(texts.copy);
        await expect(status(page)).toHaveAttribute('role', 'status');
        await expect(status(page)).toBeEmpty();
        await copyButton(page).click();
        await expect(status(page)).toHaveText(texts.copied);
        expect(await clipboardText(page)).toBe(ADDRESS);
        expect(ADDRESS).toBe(`${CONTACT_PARTS.local}@${CONTACT_PARTS.domain}`);
      });

      test('works with the keyboard alone', async ({ page }) => {
        await page.goto(path);
        await expect(copyButton(page)).toBeVisible();
        await copyButton(page).focus();
        await page.keyboard.press('Enter');
        await expect(status(page)).toHaveText(texts.copied);
        expect(await clipboardText(page)).toBe(ADDRESS);
        await page.evaluate(() => navigator.clipboard.writeText('other'));
        await page.keyboard.press('Space');
        await expect.poll(() => clipboardText(page)).toBe(ADDRESS);
      });

      test('clears the message after 5 seconds', async ({ page }) => {
        await page.clock.install();
        await page.goto(path);
        await expect(copyButton(page)).toBeVisible();
        await page.clock.pauseAt(new Date(Date.now() + 1000));
        await copyButton(page).click();
        await expect(status(page)).toHaveText(texts.copied);
        await page.clock.runFor(CLEAR_AFTER_MS - 100);
        await expect(status(page)).toHaveText(texts.copied);
        await page.clock.runFor(200);
        await expect(status(page)).toBeEmpty();
      });

      test('says so, and keeps the written address, when the copy fails', async ({
        page,
      }) => {
        await page.addInitScript(() => {
          navigator.clipboard.writeText = () =>
            Promise.reject(new Error('denied'));
        });
        await page.goto(path);
        await copyButton(page).click();
        await expect(status(page)).toHaveText(texts.copyFailed);
        await expect(page.getByText(obfuscateAddress(locale))).toBeVisible();
      });

      test('keeps the page height while the message comes and goes', async ({
        page,
      }) => {
        await page.goto(path);
        await expect(copyButton(page)).toBeVisible();
        const before = await page.evaluate(
          () => document.documentElement.scrollHeight,
        );
        await copyButton(page).click();
        await expect(status(page)).toHaveText(texts.copied);
        expect(
          await page.evaluate(() => document.documentElement.scrollHeight),
        ).toBe(before);
      });

      test('never writes the joined address into the page', async ({
        page,
        request,
      }) => {
        const source = await (await request.get(path)).text();
        expect(source).not.toContain(ADDRESS);
        expect(source).not.toContain('mailto:');
        await page.goto(path);
        await expect(copyButton(page)).toBeVisible();
        expect(await page.content()).not.toContain(ADDRESS);
        await copyButton(page).click();
        await expect(status(page)).toHaveText(texts.copied);
        expect(await page.content()).not.toContain(ADDRESS);
      });

      test('raises no console error and no CSP violation', async ({ page }) => {
        const problems = await watchBrowserProblems(page);
        await page.goto(path);
        await copyButton(page).click();
        await expect(status(page)).toHaveText(texts.copied);
        await problems.collectCsp();
        expect(problems.list).toEqual([]);
      });
    });
  }
});

test.describe('without JavaScript', () => {
  test.use({ javaScriptEnabled: false });

  for (const { locale } of LOCALES) {
    test(`${locale}: the obfuscated address is shown and the button is not`, async ({
      page,
    }) => {
      await page.goto(pagePath('legal', locale));
      await expect(page.getByText(obfuscateAddress(locale))).toBeVisible();
      await expect(copyButton(page)).toBeHidden();
      await expect(status(page)).toBeEmpty();
      expect(await page.content()).not.toContain(ADDRESS);
    });
  }
});
