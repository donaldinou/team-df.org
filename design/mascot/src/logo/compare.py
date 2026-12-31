#!/usr/bin/env python3
"""Build renders/logo/compare-original-vs-redraw.png and print the fit metrics.

  python3 compare.py ORIGINAL_JPG REDRAW_PNG_AT_153 REDRAW_PNG_AT_612 FAVICON_16_PNG COLOR_512_PNG OUT_PNG

ORIGINAL_JPG        images/logodf.jpg (153x141, CMYK)
REDRAW_PNG_AT_153   src/logo/debug-original-frame.svg rendered at 153 px wide (metrics only)
REDRAW_PNG_AT_612   the same file rendered at 612 px wide (panels)
Needs Pillow (read-only use, system install).  Panels, left to right:
  original (Lanczos x4) | redraw in the same frame | overlay (red: original only, blue: redraw only,
  grey: both) | final colour logo | favicon at 16 px, enlarged x8 (nearest neighbour).
"""
import sys
from PIL import Image, ImageChops, ImageDraw, ImageFont

orig_p, r153_p, r612_p, fav_p, col_p, out_p = sys.argv[1:7]
S = 4


def on_white(path):
    im = Image.open(path).convert("RGBA")
    bg = Image.new("RGBA", im.size, (255, 255, 255, 255))
    bg.alpha_composite(im)
    return bg.convert("RGB")


orig = Image.open(orig_p).convert("L")
r153 = on_white(r153_p).convert("L")
d = ImageChops.difference(orig, r153)
W, H = d.size
px = d.load()
print("mean abs diff %.3f / 255" % (sum(px[x, y] for x in range(W) for y in range(H)) / (W * H)))
print("pixels differing by >100: %d (dark pixels in original: %d)" % (
    sum(1 for x in range(W) for y in range(H) if px[x, y] > 100),
    sum(1 for x in range(W) for y in range(H) if orig.getpixel((x, y)) < 128)))

o4 = orig.resize((W * S, H * S), Image.LANCZOS)
r4 = on_white(r612_p).convert("L")
ov = Image.new("RGB", o4.size, (255, 255, 255))
op, rp, vp = o4.load(), r4.load(), ov.load()
for y in range(o4.height):
    for x in range(o4.width):
        a, b = op[x, y] < 128, rp[x, y] < 128
        vp[x, y] = (150, 150, 150) if a and b else (225, 40, 40) if a else (40, 90, 225) if b else (255, 255, 255)

col = on_white(col_p).resize((o4.height, o4.height), Image.LANCZOS)
fav = Image.open(fav_p).convert("RGBA")
fbg = Image.new("RGBA", fav.size, (255, 255, 255, 255))
fbg.alpha_composite(fav)
fav8 = fbg.convert("RGB").resize((128, 128), Image.NEAREST)

pad, title_h = 24, 44
panels = [("original logodf.jpg", o4.convert("RGB")), ("redraw (same frame)", r4.convert("RGB")),
          ("overlay: red=orig only, blue=redraw only", ov), ("colour logo", col),
          ("favicon 16 px x8", fav8)]
width = pad + sum(p.width + pad for _, p in panels)
height = title_h + o4.height + 2 * pad
sheet = Image.new("RGB", (width, height), (245, 240, 228))
dr = ImageDraw.Draw(sheet)
font = ImageFont.load_default(size=18)
x = pad
for title, im in panels:
    dr.text((x, 12), title, fill=(30, 25, 15), font=font)
    sheet.paste(im, (x, title_h + (o4.height - im.height) // 2 if im.height < o4.height else title_h))
    x += im.width + pad
sheet.save(out_p)
print("wrote", out_p, sheet.size)
