// Client module: drives the quotes slider. Without it the quotes are stacked
// and all readable. The track is a scroll-snap row from the first paint (CSS
// keyed on html[data-js], so starting this script moves nothing); this module
// adds the controls, the automatic advance and the live-region switch.
import {
  AUTOPLAY_INTERVAL_MS,
  mostVisibleIndex,
  nextIndex,
  previousIndex,
  shouldAutoplay,
} from '../lib/carousel.ts';
import { motionAllowed, onMotionChange } from './motion.ts';

interface Parts {
  root: HTMLElement;
  track: HTMLElement;
  controls: HTMLElement;
  previous: HTMLButtonElement;
  next: HTMLButtonElement;
  pause: HTMLButtonElement;
  dots: HTMLButtonElement[];
}

function findParts(root: HTMLElement): Parts | undefined {
  const track = root.querySelector<HTMLElement>('[data-quotes-track]');
  const controls = root.querySelector<HTMLElement>('[data-quotes-controls]');
  const previous = root.querySelector<HTMLButtonElement>(
    '[data-quotes-previous]',
  );
  const next = root.querySelector<HTMLButtonElement>('[data-quotes-next]');
  const pause = root.querySelector<HTMLButtonElement>('[data-quotes-pause]');
  if (!track || !controls || !previous || !next || !pause) return undefined;
  const dots = [
    ...root.querySelectorAll<HTMLButtonElement>('[data-quotes-dot]'),
  ];
  return { root, track, controls, previous, next, pause, dots };
}

function mount({
  root,
  track,
  controls,
  previous,
  next,
  pause,
  dots,
}: Parts): void {
  const slides = [...track.children] as HTMLElement[];
  const count = slides.length;
  // The track scrolls, so it must be reachable by keyboard (arrow keys move it).
  track.tabIndex = 0;
  const ratios = slides.map(() => 0);
  let current = 0;
  /** Slide a programmatic scroll is heading to: the observer waits for it. */
  let target: number | undefined;
  let paused = false;
  let hovered = false;
  let focused = false;
  let timer: number | undefined;

  function select(index: number): void {
    current = index;
    dots.forEach((dot, position) => {
      if (position === index) dot.setAttribute('aria-current', 'true');
      else dot.removeAttribute('aria-current');
    });
  }

  /** Scrolls the track only (never the page) to a slide. */
  function show(index: number): void {
    const slide = slides[index];
    if (!slide) return;
    const left =
      slide.getBoundingClientRect().left -
      track.getBoundingClientRect().left +
      track.scrollLeft;
    // While the scroll runs, the observer must not walk the dots back through
    // the slides it crosses: it waits until the target is the one on show.
    target = mostVisibleIndex(ratios) === index ? undefined : index;
    track.scrollTo({ left, behavior: motionAllowed() ? 'smooth' : 'auto' });
    select(index);
  }

  function stopTimer(): void {
    if (timer === undefined) return;
    window.clearInterval(timer);
    timer = undefined;
  }

  /** Applies the autoplay rules to the timer, the live region and the pause button. */
  function sync(): void {
    const allowed = motionAllowed();
    const playing = shouldAutoplay({
      motionAllowed: allowed,
      paused,
      hovered,
      focused,
      count,
    });
    track.setAttribute('aria-live', playing ? 'off' : 'polite');
    // Nothing to pause when motion is not allowed.
    pause.hidden = !allowed;
    if (!playing) stopTimer();
    else {
      timer ??= window.setInterval(() => {
        show(nextIndex(current, count));
      }, AUTOPLAY_INTERVAL_MS);
    }
  }

  /** A visitor action: the next automatic slide comes a full interval later. */
  function go(index: number): void {
    show(index);
    stopTimer();
    sync();
  }

  const observer = new IntersectionObserver(
    (entries) => {
      for (const entry of entries) {
        const position = slides.indexOf(entry.target as HTMLElement);
        if (position >= 0) ratios[position] = entry.intersectionRatio;
      }
      const best = mostVisibleIndex(ratios);
      if (target !== undefined) {
        if (best !== target) return;
        target = undefined;
      }
      select(best);
    },
    { root: track, threshold: [0, 0.25, 0.5, 0.75, 1] },
  );
  for (const slide of slides) observer.observe(slide);
  // The visitor takes over the track (swipe, wheel, arrow keys): follow it.
  for (const type of ['pointerdown', 'wheel', 'keydown']) {
    track.addEventListener(
      type,
      () => {
        target = undefined;
      },
      { passive: true },
    );
  }

  previous.addEventListener('click', () => {
    go(previousIndex(current, count));
  });
  next.addEventListener('click', () => {
    go(nextIndex(current, count));
  });
  dots.forEach((dot, position) => {
    dot.addEventListener('click', () => {
      go(position);
    });
  });
  pause.addEventListener('click', () => {
    paused = !paused;
    pause.toggleAttribute('data-paused', paused);
    const label = paused ? pause.dataset.playLabel : pause.dataset.pauseLabel;
    if (label !== undefined) pause.setAttribute('aria-label', label);
    sync();
  });

  // A mouse pointer or the keyboard focus inside the slider holds it still.
  // A touch tap does not count as hovering: it would stop it for good.
  root.addEventListener('pointerenter', (event) => {
    hovered = event.pointerType === 'mouse';
    sync();
  });
  root.addEventListener('pointerleave', () => {
    hovered = false;
    sync();
  });
  root.addEventListener('focusin', () => {
    focused = true;
    sync();
  });
  root.addEventListener('focusout', (event) => {
    focused =
      event.relatedTarget instanceof Node && root.contains(event.relatedTarget);
    sync();
  });
  onMotionChange(sync);

  sync();
  controls.dataset.ready = '';
}

for (const root of document.querySelectorAll<HTMLElement>('[data-quotes]')) {
  const parts = findParts(root);
  if (parts) mount(parts);
}
