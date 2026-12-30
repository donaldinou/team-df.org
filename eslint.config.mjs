import js from '@eslint/js';
import astro from 'eslint-plugin-astro';
import playwright from 'eslint-plugin-playwright';
import globals from 'globals';
import tseslint from 'typescript-eslint';

export default tseslint.config(
  {
    ignores: [
      '.worktrees/',
      '.agents/',
      'dist/',
      '.astro/',
      '.generated/',
      'coverage/',
      'test-results/',
      'playwright-report/',
      '.lighthouseci/',
      'design/legacy-logos/',
      'design/mascot/',
      'e2e/__screenshots__/',
      'node_modules/',
    ],
  },
  js.configs.recommended,
  tseslint.configs.strictTypeChecked,
  tseslint.configs.stylisticTypeChecked,
  astro.configs.recommended,
  astro.configs['jsx-a11y-recommended'],
  {
    languageOptions: {
      globals: { ...globals.node },
      parserOptions: {
        projectService: true,
        tsconfigRootDir: import.meta.dirname,
        extraFileExtensions: ['.astro'],
      },
    },
  },
  {
    // astro-eslint-parser does not support projectService yet.
    files: ['**/*.astro'],
    languageOptions: {
      parserOptions: { projectService: false, project: ['./tsconfig.json'] },
    },
    rules: {
      // Template expressions (`items.map((x) => <li />)`) have no resolvable
      // JSX element type in .astro files, so every callback return is flagged.
      '@typescript-eslint/no-unsafe-return': 'off',
    },
  },
  {
    ...playwright.configs['flat/recommended'],
    files: ['e2e/**/*.ts'],
  },
  {
    // Classic scripts served as is from public/ run in the browser.
    files: ['public/**/*.js'],
    languageOptions: { sourceType: 'script', globals: { ...globals.browser } },
  },
  {
    // Plain JavaScript files (root configs) are not part of the TypeScript project.
    files: ['**/*.{js,mjs,cjs}'],
    extends: [tseslint.configs.disableTypeChecked],
  },
);
