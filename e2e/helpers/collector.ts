import type { Page } from '@playwright/test';
declare global {
  interface Window {
    __cspViolations?: string[];
  }
}
export interface BrowserProblems {
  /** Console errors, page errors, failed or >= 400 same-origin requests, CSP violations. */
  list: string[];
  /** Reads the CSP violations recorded in the page (call before leaving it). */
  collectCsp: () => Promise<void>;
}
/**
 * Listens to everything that signals a broken page. Call before `page.goto`.
 * Third-party requests do not exist on this site, so any request outside the
 * page origin that fails is reported as well.
 */
export async function watchBrowserProblems(
  page: Page,
): Promise<BrowserProblems> {
  const list: string[] = [];
  await page.addInitScript(() => {
    window.__cspViolations = [];
    document.addEventListener('securitypolicyviolation', (event) => {
      window.__cspViolations?.push(
        `${event.violatedDirective} blocked ${event.blockedURI}`,
      );
    });
  });
  page.on('console', (message) => {
    if (message.type() === 'error') {
      list.push(`console.error: ${message.text()}`);
    }
  });
  page.on('pageerror', (error) => {
    list.push(`pageerror: ${error.message}`);
  });
  page.on('requestfailed', (request) => {
    list.push(
      `request failed: ${request.url()} (${request.failure()?.errorText ?? 'unknown'})`,
    );
  });
  page.on('response', (response) => {
    if (
      response.status() >= 400 &&
      response.request().resourceType() !== 'document'
    ) {
      list.push(`HTTP ${String(response.status())}: ${response.url()}`);
    }
  });
  return {
    list,
    collectCsp: async () => {
      const violations = await page.evaluate(
        () => window.__cspViolations ?? [],
      );
      for (const violation of violations)
        list.push(`CSP violation: ${violation}`);
    },
  };
}
