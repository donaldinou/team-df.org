import { defineConfig } from 'html-validate';

// Structure and accessibility checks on the build output (yarn validate:html:structure).
// No rule is disabled. The W3C Nu validator runs separately (yarn validate:html:nu,
// see the vnu service in compose.tools.yaml).
export default defineConfig({
  extends: ['html-validate:recommended', 'html-validate:a11y'],
});
