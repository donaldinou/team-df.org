/** @type {import("stylelint").Config} */
export default {
  extends: ['stylelint-config-standard', 'stylelint-config-tailwindcss'],
  ignoreFiles: [
    '.worktrees/**',
    '.agents/**',
    'dist/**',
    '.astro/**',
    '.generated/**',
    'coverage/**',
    'test-results/**',
    'playwright-report/**',
    '.lighthouseci/**',
    'design/legacy-logos/**',
    'design/mascot/**',
    'e2e/__screenshots__/**',
    'node_modules/**',
  ],
  overrides: [{ files: ['**/*.astro'], customSyntax: 'postcss-html' }],
  rules: {
    // Tailwind v4 at-rules (@apply, @theme, @custom-variant, @source, @plugin, @utility, @variant).
    'at-rule-prelude-no-invalid': [
      true,
      {
        ignoreAtRules: [
          'apply',
          'custom-variant',
          'source',
          'plugin',
          'utility',
          'variant',
        ],
      },
    ],
    'at-rule-empty-line-before': [
      'always',
      {
        except: ['blockless-after-same-name-blockless', 'first-nested'],
        ignore: ['after-comment'],
        ignoreAtRules: ['custom-variant', 'source', 'plugin'],
      },
    ],
  },
};
