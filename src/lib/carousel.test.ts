import { describe, expect, it } from 'vitest';
import {
  AUTOPLAY_INTERVAL_MS,
  mostVisibleIndex,
  nextIndex,
  previousIndex,
  shouldAutoplay,
  type AutoplayState,
} from './carousel.ts';

const running: AutoplayState = {
  motionAllowed: true,
  paused: false,
  hovered: false,
  focused: false,
  count: 4,
};

describe('nextIndex and previousIndex', () => {
  it('step by one', () => {
    expect(nextIndex(0, 4)).toBe(1);
    expect(nextIndex(2, 4)).toBe(3);
    expect(previousIndex(3, 4)).toBe(2);
    expect(previousIndex(1, 4)).toBe(0);
  });

  it('wrap around at both ends', () => {
    expect(nextIndex(3, 4)).toBe(0);
    expect(previousIndex(0, 4)).toBe(3);
  });

  it('stay on the only slide', () => {
    expect(nextIndex(0, 1)).toBe(0);
    expect(previousIndex(0, 1)).toBe(0);
  });

  it('answer 0 when there is no slide', () => {
    expect(nextIndex(0, 0)).toBe(0);
    expect(previousIndex(0, 0)).toBe(0);
    expect(nextIndex(5, -2)).toBe(0);
  });

  it('bring an out-of-range index back into range', () => {
    expect(nextIndex(9, 4)).toBe(2);
    expect(previousIndex(-1, 4)).toBe(2);
  });
});

describe('shouldAutoplay', () => {
  it('runs when motion is allowed and nothing holds the slider', () => {
    expect(shouldAutoplay(running)).toBe(true);
  });

  it('stops when motion is not allowed', () => {
    expect(shouldAutoplay({ ...running, motionAllowed: false })).toBe(false);
  });

  it('stops when the visitor paused it', () => {
    expect(shouldAutoplay({ ...running, paused: true })).toBe(false);
  });

  it('stops while the pointer is over it', () => {
    expect(shouldAutoplay({ ...running, hovered: true })).toBe(false);
  });

  it('stops while the focus is inside it', () => {
    expect(shouldAutoplay({ ...running, focused: true })).toBe(false);
  });

  it('does not run with one slide or none', () => {
    expect(shouldAutoplay({ ...running, count: 1 })).toBe(false);
    expect(shouldAutoplay({ ...running, count: 0 })).toBe(false);
  });
});

describe('mostVisibleIndex', () => {
  it('picks the slide with the largest ratio', () => {
    expect(mostVisibleIndex([0, 0.2, 0.8, 0])).toBe(2);
    expect(mostVisibleIndex([1, 0, 0, 0])).toBe(0);
  });

  it('prefers the first slide on a tie', () => {
    expect(mostVisibleIndex([0.5, 0.5, 0])).toBe(0);
    expect(mostVisibleIndex([0, 0, 0])).toBe(0);
  });

  it('answers 0 when there is no slide', () => {
    expect(mostVisibleIndex([])).toBe(0);
  });
});

describe('AUTOPLAY_INTERVAL_MS', () => {
  it('is 6 seconds', () => {
    expect(AUTOPLAY_INTERVAL_MS).toBe(6000);
  });
});
