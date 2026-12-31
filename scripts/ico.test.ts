import { describe, expect, it } from 'vitest';
import { buildIco, parseIco, pngDimensions } from './ico.ts';

/** A PNG signature and IHDR chunk: enough for the dimension checks. */
function fakePng(width: number, height: number, extra = 0): Uint8Array {
  const bytes = new Uint8Array(33 + extra);
  bytes.set([0x89, 0x50, 0x4e, 0x47, 0x0d, 0x0a, 0x1a, 0x0a]);
  const data = new DataView(bytes.buffer);
  data.setUint32(8, 13);
  bytes.set([0x49, 0x48, 0x44, 0x52], 12); // "IHDR"
  data.setUint32(16, width);
  data.setUint32(20, height);
  return bytes;
}

function withoutIhdr(): Uint8Array {
  const bytes = fakePng(1, 1);
  bytes[12] = 0x58; // "XHDR"
  return bytes;
}

describe('pngDimensions', () => {
  it('reads width and height from the IHDR chunk', () => {
    expect(pngDimensions(fakePng(48, 32))).toEqual({ width: 48, height: 32 });
  });
  it.each([
    ['an empty file', new Uint8Array(0)],
    ['a short file', fakePng(1, 1).subarray(0, 20)],
    ['a wrong signature', new Uint8Array(40)],
    ['a file without IHDR', withoutIhdr()],
  ])('throws on %s', (_label, bytes) => {
    expect(() => pngDimensions(bytes)).toThrow('Not a PNG file');
  });
});

describe('buildIco', () => {
  const entries = [16, 32, 48].map((size, index) => ({
    size,
    png: fakePng(size, size, index + 1),
  }));

  it('writes the header, the directory and the images in order', () => {
    const ico = buildIco(entries);
    const data = new DataView(ico.buffer, ico.byteOffset, ico.byteLength);
    expect([data.getUint16(0, true), data.getUint16(2, true)]).toEqual([0, 1]);
    expect(data.getUint16(4, true)).toBe(3);
    const firstImage = 6 + 16 * 3;
    expect(data.getUint32(6 + 12, true)).toBe(firstImage);
    expect(data.getUint32(22 + 12, true)).toBe(firstImage + 34);
    expect(ico.length).toBe(firstImage + 34 + 35 + 36);
    expect(Array.from(ico.subarray(6, 8))).toEqual([16, 16]);
    expect(data.getUint16(6 + 4, true)).toBe(1);
    expect(data.getUint16(6 + 6, true)).toBe(32);
  });

  it('round-trips through parseIco', () => {
    const parsed = parseIco(buildIco(entries));
    expect(parsed.map(({ size }) => size)).toEqual([16, 32, 48]);
    expect(parsed.map(({ png }) => Array.from(png))).toEqual(
      entries.map(({ png }) => Array.from(png)),
    );
  });

  it('stores a 256 pixel image as 0', () => {
    const ico = buildIco([{ size: 256, png: fakePng(256, 256) }]);
    expect(Array.from(ico.subarray(6, 8))).toEqual([0, 0]);
    expect(parseIco(ico)[0]?.size).toBe(256);
  });

  it('is deterministic', () => {
    expect(buildIco(entries)).toEqual(buildIco(entries));
  });

  it('throws on an empty list', () => {
    expect(() => buildIco([])).toThrow('at least one image');
  });

  it.each([0, 257, 1.5, Number.NaN])('throws on the size %s', (size) => {
    expect(() => buildIco([{ size, png: fakePng(16, 16) }])).toThrow(
      'Icon size must be',
    );
  });

  it('throws when the PNG does not match its size', () => {
    expect(() => buildIco([{ size: 32, png: fakePng(16, 16) }])).toThrow(
      'holds a 16x16 PNG',
    );
  });

  it('throws when an entry is not a PNG', () => {
    expect(() => buildIco([{ size: 16, png: new Uint8Array(40) }])).toThrow(
      'Not a PNG file',
    );
  });
});

describe('parseIco', () => {
  it.each([
    ['an empty file', new Uint8Array(0)],
    ['a cursor file', Uint8Array.from([0, 0, 2, 0, 0, 0])],
  ])('throws on %s', (_label, bytes) => {
    expect(() => parseIco(bytes)).toThrow('Not an ICO file');
  });

  it('throws on a truncated image', () => {
    const ico = buildIco([{ size: 16, png: fakePng(16, 16) }]);
    expect(() => parseIco(ico.subarray(0, ico.length - 1))).toThrow(
      'truncated',
    );
  });
});
