// Browser tests run against the built site served by the compose `preview` service,
// inside the official Playwright image (yarn test:e2e), so rendering is deterministic.
// Visual baselines exist for Linux only: the snapshot path has no platform suffix.
import { defineConfig, devices } from '@playwright/test';
import { BASE_URL } from './e2e/helpers/baseUrl.ts';
const FUNCTIONAL_SPECS =
  /(smoke|a11y|preferences|slider|stats|contact|effects)\.spec\.ts$/;
const VISUAL_SPECS = /visual\.spec\.ts$/;
export default defineConfig({
  testDir: 'e2e',
  // Playwright empties and removes these folders, which fails on a bind-mounted
  // directory (compose.yaml), so each one is a subfolder of its mount.
  outputDir: 'test-results/run',
  snapshotPathTemplate:
    '{testDir}/__screenshots__/{testFilePath}/{arg}-{projectName}{ext}',
  fullyParallel: true,
  forbidOnly: true,
  retries: 0,
  reporter: [
    ['list'],
    ['html', { open: 'never', outputFolder: 'playwright-report/html' }],
  ],
  use: {
    baseURL: BASE_URL,
    locale: 'fr-FR',
    timezoneId: 'UTC',
    trace: 'on-first-retry',
  },
  expect: {
    toHaveScreenshot: {
      animations: 'disabled',
      caret: 'hide',
      maxDiffPixelRatio: 0.01,
    },
  },
  projects: [
    {
      name: 'functional-desktop',
      testMatch: FUNCTIONAL_SPECS,
      use: { ...devices['Desktop Chrome'] },
    },
    {
      name: 'functional-mobile',
      testMatch: FUNCTIONAL_SPECS,
      use: { ...devices['Pixel 7'] },
    },
    {
      name: 'visual-mobile',
      testMatch: VISUAL_SPECS,
      use: {
        ...devices['Desktop Chrome'],
        viewport: { width: 390, height: 844 },
        isMobile: true,
        hasTouch: true,
      },
    },
    {
      name: 'visual-tablet',
      testMatch: VISUAL_SPECS,
      use: {
        ...devices['Desktop Chrome'],
        viewport: { width: 768, height: 1024 },
      },
    },
    {
      name: 'visual-desktop',
      testMatch: VISUAL_SPECS,
      use: {
        ...devices['Desktop Chrome'],
        viewport: { width: 1280, height: 800 },
      },
    },
  ],
});
