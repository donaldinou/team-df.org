// Pure writer and reader for PNG-in-ICO files (Windows Vista and later, every
// browser). No dependency: the PNG entries are stored as they are.
export interface IcoEntry {
  /** Width and height in pixels (square), 1 to 256. */
  size: number;
  /** A complete PNG file of exactly `size` by `size` pixels. */
  png: Uint8Array;
}

const PNG_SIGNATURE = [0x89, 0x50, 0x4e, 0x47, 0x0d, 0x0a, 0x1a, 0x0a];
const HEADER_BYTES = 6;
const ENTRY_BYTES = 16;
/** Largest edge an ICO directory entry can describe (stored as 0). */
const MAX_SIZE = 256;

function view(bytes: Uint8Array): DataView {
  return new DataView(bytes.buffer, bytes.byteOffset, bytes.byteLength);
}

/** Width and height read from the IHDR chunk; throws when `png` is not a PNG. */
export function pngDimensions(png: Uint8Array): {
  width: number;
  height: number;
} {
  const signed = PNG_SIGNATURE.every((byte, index) => png[index] === byte);
  const chunk = String.fromCharCode(...png.subarray(12, 16));
  if (png.length < 24 || !signed || chunk !== 'IHDR') {
    throw new Error('Not a PNG file');
  }
  const data = view(png);
  return { width: data.getUint32(16), height: data.getUint32(20) };
}

/** Builds an ICO file holding one PNG per entry, in the given order. */
export function buildIco(entries: readonly IcoEntry[]): Uint8Array {
  if (entries.length === 0) {
    throw new Error('An ICO file needs at least one image');
  }
  const pngBytes = entries.reduce((sum, { png }) => sum + png.length, 0);
  const firstImage = HEADER_BYTES + ENTRY_BYTES * entries.length;
  const out = new Uint8Array(firstImage + pngBytes);
  const data = view(out);
  data.setUint16(0, 0, true); // reserved
  data.setUint16(2, 1, true); // type: icon
  data.setUint16(4, entries.length, true);
  let offset = firstImage;
  entries.forEach(({ size, png }, index) => {
    if (!Number.isInteger(size) || size < 1 || size > MAX_SIZE) {
      throw new Error(
        `Icon size must be 1 to ${String(MAX_SIZE)}, got ${String(size)}`,
      );
    }
    const { width, height } = pngDimensions(png);
    if (width !== size || height !== size) {
      throw new Error(
        `Entry ${String(size)} holds a ${String(width)}x${String(height)} PNG`,
      );
    }
    const at = HEADER_BYTES + ENTRY_BYTES * index;
    const edge = size === MAX_SIZE ? 0 : size;
    out[at] = edge;
    out[at + 1] = edge;
    // at + 2 (palette colours) and at + 3 (reserved) stay 0.
    data.setUint16(at + 4, 1, true); // colour planes
    data.setUint16(at + 6, 32, true); // bits per pixel
    data.setUint32(at + 8, png.length, true);
    data.setUint32(at + 12, offset, true);
    out.set(png, offset);
    offset += png.length;
  });
  return out;
}

/** Reads the images of an ICO file written by `buildIco`. */
export function parseIco(ico: Uint8Array): IcoEntry[] {
  const data = view(ico);
  if (
    ico.length < HEADER_BYTES ||
    data.getUint16(0, true) !== 0 ||
    data.getUint16(2, true) !== 1
  ) {
    throw new Error('Not an ICO file');
  }
  const count = data.getUint16(4, true);
  return Array.from({ length: count }, (_, index) => {
    const at = HEADER_BYTES + ENTRY_BYTES * index;
    const edge = ico[at];
    const length = data.getUint32(at + 8, true);
    const offset = data.getUint32(at + 12, true);
    if (edge === undefined || offset + length > ico.length) {
      throw new Error(`ICO entry ${String(index)} is truncated`);
    }
    return {
      size: edge === 0 ? MAX_SIZE : edge,
      png: ico.subarray(offset, offset + length),
    };
  });
}
