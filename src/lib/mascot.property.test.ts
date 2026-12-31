import { test } from '@fast-check/vitest';
import * as fc from 'fast-check';
import { expect } from 'vitest';
import { prepareMascotSvg } from './mascot.ts';

const SAMPLE =
  '<svg xmlns="http://www.w3.org/2000/svg" xml:lang="fr" ' +
  'aria-describedby="df-a-desc" aria-labelledby="df-a-title" role="img">' +
  '<title id="df-a-title">T</title><desc id="df-a-desc">D</desc></svg>';

function unescapeText(text: string): string {
  return text
    .replaceAll('&quot;', '"')
    .replaceAll('&gt;', '>')
    .replaceAll('&lt;', '<')
    .replaceAll('&amp;', '&');
}

/** The text between two tags of the result, as a reader would see it. */
function textOf(svg: string, element: 'title' | 'desc'): string | undefined {
  const match = new RegExp(`<${element}[^>]*>([^<]*)</${element}>`).exec(svg);
  return match?.[1] === undefined ? undefined : unescapeText(match[1]);
}

test.prop([fc.string(), fc.string()])(
  'any title and desc come back as plain text, never as markup',
  (title, desc) => {
    const result = prepareMascotSvg(SAMPLE, { title, desc });
    expect(textOf(result, 'title')).toBe(title);
    expect(textOf(result, 'desc')).toBe(desc);
    expect(result.match(/</g)).toHaveLength(SAMPLE.match(/</g)?.length ?? 0);
  },
);
