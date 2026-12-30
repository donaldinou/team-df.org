import { defineConfig } from 'vitest/config';

const excluded = [
  '**/node_modules/**',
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
  'e2e/**',
];

export default defineConfig({
  test: {
    environment: 'node',
    benchmark: { include: ['**/*.bench.ts'], exclude: excluded },
    projects: [
      {
        extends: true,
        test: {
          name: 'unit',
          include: ['**/*.test.ts'],
          exclude: [...excluded, '**/*.property.test.ts'],
        },
      },
      {
        extends: true,
        test: {
          name: 'property',
          include: ['**/*.property.test.ts'],
          exclude: excluded,
        },
      },
    ],
    coverage: {
      provider: 'v8',
      include: [
        'src/lib/**/*.ts',
        'src/i18n/**/*.ts',
        'src/content/schemas.ts',
        'config/**/*.ts',
        'scripts/**/*.ts',
      ],
      exclude: [
        '**/*.test.ts',
        '**/*.property.test.ts',
        '**/*.bench.ts',
        '**/*.d.ts',
      ],
      reporter: [['text', { skipFull: false }], 'html', 'lcov'],
      reportsDirectory: 'coverage',
      thresholds: {
        statements: 90,
        branches: 85,
        functions: 90,
        lines: 90,
      },
    },
  },
});
