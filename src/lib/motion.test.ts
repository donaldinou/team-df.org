import { describe, expect, it } from 'vitest';
import { motionAllowed } from './motion.ts';

describe('motionAllowed', () => {
  it('allows motion when nothing asks to reduce it', () => {
    expect(motionAllowed({ reducedMotion: false, motionOff: false })).toBe(
      true,
    );
  });

  it('refuses motion when the system asks for reduced motion', () => {
    expect(motionAllowed({ reducedMotion: true, motionOff: false })).toBe(
      false,
    );
  });

  it('refuses motion when the visitor stopped the animations', () => {
    expect(motionAllowed({ reducedMotion: false, motionOff: true })).toBe(
      false,
    );
  });

  it('refuses motion when both ask for it', () => {
    expect(motionAllowed({ reducedMotion: true, motionOff: true })).toBe(false);
  });
});
