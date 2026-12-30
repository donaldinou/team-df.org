import { defineConfig } from 'html-validate';

// Structure and accessibility checks on the build output (yarn validate:html:structure).
// No rule is disabled. The W3C Nu validator runs separately (yarn validate:html:nu,
// see the vnu service in compose.tools.yaml).
// root: true stops html-validate from merging a .htmlvalidate.mjs found in a parent
// directory (a git worktree under .worktrees/ would otherwise load the main checkout's).
export default defineConfig({
  root: true,
  extends: ['html-validate:recommended', 'html-validate:a11y'],
});
