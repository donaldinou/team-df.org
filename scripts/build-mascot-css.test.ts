import { cpSync, mkdirSync, mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { afterEach, describe, expect, it, vi } from 'vitest';
import { buildMascotCss, main, OUTPUT } from './build-mascot-css.ts';

const REPO = fileURLToPath(new URL('..', import.meta.url));
const roots: string[] = [];

afterEach(() => {
  for (const root of roots.splice(0)) rmSync(root, { recursive: true });
  vi.restoreAllMocks();
});

describe('src/styles/mascot.generated.css', () => {
  it('is up to date: yarn mascot:css changes nothing', () => {
    expect(buildMascotCss(REPO)).toBe(readFileSync(join(REPO, OUTPUT), 'utf8'));
  });
});

describe('main', () => {
  it('writes the stylesheet below the given root', () => {
    const root = mkdtempSync(join(tmpdir(), 'mascot-'));
    roots.push(root);
    mkdirSync(join(root, 'src/styles'), { recursive: true });
    cpSync(join(REPO, 'src/assets/mascot'), join(root, 'src/assets/mascot'), {
      recursive: true,
    });
    const log = vi.spyOn(console, 'log').mockImplementation(() => undefined);
    expect(main(root)).toBe(0);
    expect(log).toHaveBeenCalledOnce();
    expect(readFileSync(join(root, OUTPUT), 'utf8')).toBe(
      readFileSync(join(REPO, OUTPUT), 'utf8'),
    );
  });
});
