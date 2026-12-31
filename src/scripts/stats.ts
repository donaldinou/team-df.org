// Client module: counts the figures of the stats block up from 0 when it
// enters the viewport, in step with the CSS wipe of the gauge (data-stats-state,
// see src/styles/motion.css). Only when motion is allowed: otherwise the real
// text of the page is never touched. The animated figures are aria-hidden; the
// full sentence of the block is what assistive technology reads.
import { COUNT_UP_DURATION_MS, valueAt } from '../lib/countUp.ts';
import { motionAllowed, onMotionChange } from './motion.ts';

interface Counter {
  element: HTMLElement;
  target: number;
}

function findCounters(root: HTMLElement): Counter[] {
  return [...root.querySelectorAll<HTMLElement>('[data-count]')].flatMap(
    (element) => {
      const target = Number(element.dataset.count);
      return Number.isInteger(target) && target >= 0
        ? [{ element, target }]
        : [];
    },
  );
}

function mount(root: HTMLElement): void {
  const counters = findCounters(root);
  if (counters.length === 0 || !motionAllowed()) return;
  let frame: number | undefined;
  const observer = new IntersectionObserver(
    (entries) => {
      if (entries.some((entry) => entry.isIntersecting)) {
        observer.disconnect();
        run();
      }
    },
    { threshold: 0.25 },
  );

  function write(elapsed: number): void {
    for (const { element, target } of counters) {
      element.textContent = String(
        valueAt(elapsed, COUNT_UP_DURATION_MS, target),
      );
    }
  }

  /** Real values back, gauge unclipped: also the answer to "stop animations". */
  function finish(): void {
    observer.disconnect();
    if (frame !== undefined) cancelAnimationFrame(frame);
    frame = undefined;
    write(COUNT_UP_DURATION_MS);
    delete root.dataset.statsState;
  }

  function run(): void {
    root.dataset.statsState = 'run';
    let start: number | undefined;
    const step = (now: number): void => {
      start ??= now;
      const elapsed = now - start;
      if (elapsed >= COUNT_UP_DURATION_MS) {
        finish();
        return;
      }
      write(elapsed);
      frame = requestAnimationFrame(step);
    };
    frame = requestAnimationFrame(step);
  }

  root.dataset.statsState = 'armed';
  write(0);
  observer.observe(root);
  onMotionChange((allowed) => {
    if (!allowed) finish();
  });
}

for (const root of document.querySelectorAll<HTMLElement>('[data-stats]')) {
  mount(root);
}
