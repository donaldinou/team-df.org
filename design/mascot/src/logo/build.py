#!/usr/bin/env python3
"""Generate the Team [*DF*] logo sources (readable, un-optimised SVG) from measured geometry.

Pure standard library.   python3 build.py [outdir] [--debug-frame]
  outdir          where logo-color.src.svg, logo-mono.src.svg and logo-favicon.src.svg are written
                  (default: the folder of this script)
  --debug-frame   also write debug-original-frame.svg: the same glyph in the pixel frame of
                  images/logodf.jpg (153x141), used to measure the fit against the original.

The mark is a "d" and an "F" glued by one shared, slightly oblique stem. It is built from four
overlapping parts, in this paint order (the stem is on top and hides every internal seam):
  bowl     the "C" of the d (two concentric semicircles) plus both arms, up to the stem centre line
  arm-top  visible part of the upper F arm, from the stem centre line to its slanted tip
  arm-mid  visible part of the lower F arm, same idea
  stem     the oblique stem, flat top and bottom
MASTER was measured on images/logodf.jpg (153x141, CMYK) by sub-pixel edge extraction and
least-squares fits. Every slanted edge shares one slope: dx/dy = -0.2153 (12.15 degrees).

Colours: every drawing carries plain fill attributes (understood by every renderer: resvg, librsvg,
Inkscape, ImageMagick) and a tiny scoped <style> inside @supports (--a:0) that lets CSS custom
properties override them. Renderers without custom-property support ignore that block and keep the
attributes, so they never fall back to black.
"""
import sys
from pathlib import Path

# ---- measured geometry, in pixels of the original 153x141 image ---------------------------------
MASTER = dict(
    s=0.2153,            # slant: every oblique edge is x = c - s*y
    stem_l=78.29,        # stem left edge offset c
    stem_r=98.00,        # stem right edge offset c   (stem width = 19.7 px)
    stem_y0=11.15,       # flat top of the stem
    stem_y1=135.50,      # flat bottom of the stem
    top_y0=38.25, top_y1=57.80,    # upper arm (= outer top / inner top of the bowl)
    mid_y0=79.95, mid_y1=99.15,    # lower arm (= inner bottom / outer bottom of the bowl)
    top_end=150.48,      # upper arm slanted tip, offset c
    mid_end=132.29,      # lower arm slanted tip, offset c
    ox=43.65,            # centre x of the outer semicircle (measured)
    ix=43.25,            # centre x of the inner semicircle (measured, 0.4 px left of ox)
)

# palette fallbacks (provisional: the real palette is proposed in another deliverable)
BADGE = "#f7c51e"        # duck yellow
INK = "#1c1710"          # warm near-black, used as dark text/ink on the yellow fill


def fmt(v):
    t = f"{v:.2f}".rstrip("0").rstrip(".")
    return "0" if t in ("-0", "") else t


def scaled(g, k, tx=0.0, ty=0.0):
    """Uniform scale k then translation (tx, ty) of a geometry dict (the slant is unchanged)."""
    s = g["s"]
    o = dict(g)
    for key in ("stem_y0", "stem_y1", "top_y0", "top_y1", "mid_y0", "mid_y1"):
        o[key] = k * g[key] + ty
    for key in ("stem_l", "stem_r", "top_end", "mid_end"):
        o[key] = k * g[key] + tx + s * ty      # x' = k*x + tx and y' = k*y + ty  =>  c' = k*c + tx + s*ty
    o["ox"] = k * g["ox"] + tx
    o["ix"] = k * g["ix"] + tx
    return o


def bbox(g):
    s = g["s"]
    R = (g["mid_y1"] - g["top_y0"]) / 2
    xs = [g["ox"] - R,
          g["stem_l"] - s * g["stem_y1"], g["stem_r"] - s * g["stem_y0"],
          g["top_end"] - s * g["top_y0"], g["mid_end"] - s * g["mid_y0"]]
    return min(xs), max(xs), g["stem_y0"], g["stem_y1"]


def centred(g, k, size=128.0, dx=0.0, dy=0.0):
    """Scale the master by k and centre its bounding box in a size x size viewBox."""
    x0, x1, y0, y1 = bbox(g)
    return scaled(g, k, size / 2 + dx - k * (x0 + x1) / 2, size / 2 + dy - k * (y0 + y1) / 2)


def parts(g):
    s = g["s"]
    xl = lambda y: g["stem_l"] - s * y
    xr = lambda y: g["stem_r"] - s * y
    xc = lambda y: (xl(y) + xr(y)) / 2
    ty0, ty1, my0, my1 = g["top_y0"], g["top_y1"], g["mid_y0"], g["mid_y1"]
    R, r, ox, ix = (my1 - ty0) / 2, (my0 - ty1) / 2, g["ox"], g["ix"]
    P = lambda x, y: f"{fmt(x)} {fmt(y)}"
    bowl = (f"M{P(xc(ty0), ty0)}H{fmt(ox)}A{fmt(R)} {fmt(R)} 0 0 0 {P(ox, my1)}"
            f"H{fmt(xc(my1))}L{P(xc(my0), my0)}H{fmt(ix)}"
            f"A{fmt(r)} {fmt(r)} 0 0 1 {P(ix, ty1)}H{fmt(xc(ty1))}Z")
    te = lambda y: g["top_end"] - s * y
    me = lambda y: g["mid_end"] - s * y
    arm_top = f"M{P(xc(ty0), ty0)}L{P(te(ty0), ty0)}L{P(te(ty1), ty1)}L{P(xc(ty1), ty1)}Z"
    arm_mid = f"M{P(xc(my0), my0)}L{P(me(my0), my0)}L{P(me(my1), my1)}L{P(xc(my1), my1)}Z"
    y0, y1 = g["stem_y0"], g["stem_y1"]
    stem = f"M{P(xl(y0), y0)}L{P(xr(y0), y0)}L{P(xr(y1), y1)}L{P(xl(y1), y1)}Z"
    return [("bowl", bowl), ("arm-top", arm_top), ("arm-mid", arm_mid), ("stem", stem)]


def mark(g, fill):
    rows = [f'  <g class="df-logo-mark" fill="{fill}">']
    rows += [f'    <path class="df-logo-{n}" d="{d}"/>' for n, d in parts(g)]
    rows.append("  </g>")
    return "\n".join(rows)


def svg(variant, css, body):
    return "\n".join([
        f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128" role="img" '
        f'aria-label="Team DF" class="df-logo df-logo-{variant}">',
        f'  <style>@supports (--a:0){{{css}}}</style>',
        *body, "</svg>", ""])


def badge(rx):
    return f'  <rect class="df-logo-badge" width="128" height="128" rx="{rx}" fill="{BADGE}"/>'


def favicon_geometry():
    """Master scaled so the glyph is 13 px tall at 16 px (1 px = 8 viewBox units, about 1 px margin
    all round). Arm and counter edges are snapped to whole pixel rows: upper arm rows 4..6, counter
    6..9 (3 px), lower arm 9..11. Only the stem ends (1.5 and 14.5) are left on half pixels.
    The stem is widened by 2.8 units (0.35 px) so its slanted edges survive antialiasing."""
    px = 8.0
    g = centred(MASTER, 13 * px / (MASTER["stem_y1"] - MASTER["stem_y0"]))
    g.update(stem_y0=1.5 * px, stem_y1=14.5 * px,
             top_y0=4 * px, top_y1=6 * px,
             mid_y0=9 * px, mid_y1=11 * px)
    g["stem_l"] -= 1.4
    g["stem_r"] += 1.4
    return g


def main():
    args = [a for a in sys.argv[1:] if not a.startswith("--")]
    out = Path(args[0]) if args else Path(__file__).resolve().parent
    out.mkdir(parents=True, exist_ok=True)
    wr = lambda name, text: (out / name).write_text(text, encoding="utf-8") or print("wrote", out / name)

    badge_css = f".df-logo-color .df-logo-badge{{fill:var(--df-logo-badge,{BADGE})}}"
    ink_css = f".df-logo-color .df-logo-mark{{fill:var(--df-logo-ink,{INK})}}"
    wr("logo-color.src.svg", svg("color", badge_css + ink_css,
                                 [badge(26), mark(centred(MASTER, 0.72, dx=-0.5), INK)]))

    wr("logo-mono.src.svg", svg("mono", ".df-logo-mono .df-logo-mark{fill:var(--df-logo-mono,currentColor)}",
                                [mark(centred(MASTER, 0.90), "currentColor")]))

    fav = favicon_geometry()
    fb = f".df-logo-favicon .df-logo-badge{{fill:var(--df-logo-badge,{BADGE})}}"
    fi = f".df-logo-favicon .df-logo-mark{{fill:var(--df-logo-ink,{INK})}}"
    wr("logo-favicon.src.svg", svg("favicon", fb + fi, [badge(24), mark(fav, INK)]))

    if "--debug-frame" in sys.argv:
        rows = ['<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 153 141">',
                '  <rect width="153" height="141" fill="#fff"/>', '  <g fill="#000">']
        rows += [f'    <path d="{d}"/>' for _, d in parts(MASTER)]
        rows += ["  </g>", "</svg>", ""]
        wr("debug-original-frame.svg", "\n".join(rows))


if __name__ == "__main__":
    main()
