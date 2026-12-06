#!/usr/bin/env python3
"""Generate AtelierDesk brand assets (mobile app icons + website favicons)
from the stitch mark used in the mobile app (components/ui/stitch-mark.tsx).

Palette / geometry are taken directly from the app's design system:
  - Brand.iris #0E7A66 -> Brand.irisDeep #0A5647  (diagonal gradient tile)
  - Mark (viewBox 0 0 48 48): dashed line (11,37)->(37,11) width 3, dash "2 6",
    circle (37,11) r 3.4, circle (11,37) r 2.6; LogoBadge marks scaled 0.62
    of the tile, centred, with corner radius 0.29 * tile.
"""

import math
import os

import numpy as np
from PIL import Image, ImageDraw

IRIS = (14, 122, 102)       # #0E7A66
IRIS_DEEP = (10, 86, 71)    # #0A5647
WHITE = (255, 255, 255)

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
MOBILE_ASSETS = os.path.join(ROOT, "mobile", "assets", "images")
SITE_ASSETS = os.path.join(ROOT, "website", "assets")

# Mark geometry in the 48-unit SVG viewBox (content is centred at 24,24).
MARK_SPAN = 32.8  # content bounding-box side in viewBox units


def diagonal_gradient(size: int, c1=IRIS, c2=IRIS_DEEP) -> Image.Image:
    """Opaque diagonal gradient (top-left -> bottom-right)."""
    yy, xx = np.mgrid[0:size, 0:size]
    t = (xx / (size - 1) + yy / (size - 1)) / 2.0
    t = np.clip(t, 0.0, 1.0)[..., None]
    c1 = np.asarray(c1, dtype=float)[None, None, :]
    c2 = np.asarray(c2, dtype=float)[None, None, :]
    rgb = (c1 * (1 - t) + c2 * t).astype("uint8")
    return Image.fromarray(rgb, "RGB")


def draw_mark(img: Image.Image, color=WHITE, box: float = 0.5) -> None:
    """Draw the stitch mark centred on `img`.

    box = side length (px) of the mark content as drawn. linecap="round" is
    approximated by drawing each dash as a small disc (dash < width).
    """
    w, h = img.size
    cx, cy = w / 2.0, h / 2.0
    s = box / MARK_SPAN
    d = ImageDraw.Draw(img)

    def P(x: float, y: float):
        return ((x - 24) * s + cx, (y - 24) * s + cy)

    # Dashed line: stroke-width 3, stroke-dasharray "2 6", round caps.
    p1x, p1y = P(11, 37)
    p2x, p2y = P(37, 11)
    lw = 3.0 * s
    radius = lw / 2.0
    length = math.hypot(p2x - p1x, p2y - p1y)
    ux, uy = (p2x - p1x) / length, (p2y - p1y) / length
    dash, gap = 2.0 * s, 6.0 * s
    pos = dash / 2.0
    while pos + radius <= length:
        bxx = p1x + ux * pos
        byy = p1y + uy * pos
        d.ellipse([bxx - radius, byy - radius, bxx + radius, byy + radius], fill=color)
        pos += dash + gap

    # Knot / needle eye (37,11) and tail knot (11,37).
    r1, r2 = 3.4 * s, 2.6 * s
    x1, y1 = P(37, 11)
    x2, y2 = P(11, 37)
    d.ellipse([x1 - r1, y1 - r1, x1 + r1, y1 + r1], fill=color)
    d.ellipse([x2 - r2, y2 - r2, x2 + r2, y2 + r2], fill=color)


def badge(size: int, mark_ratio: float = 0.62, radius_ratio: float = 0.29) -> Image.Image:
    """Rounded gradient tile with the white mark (the LogoBadge)."""
    tile = Image.new("RGBA", (size, size), (0, 0, 0, 0))
    grad = diagonal_gradient(size).convert("RGBA")
    mask = Image.new("L", (size, size), 0)
    md = ImageDraw.Draw(mask)
    md.rounded_rectangle([0, 0, size - 1, size - 1], radius=radius_ratio * size, fill=255)
    tile = Image.composite(grad, tile, mask)
    draw_mark(tile, WHITE, box=mark_ratio * size)
    return tile


def full_bleed(size: int, mark_ratio: float = 0.46) -> Image.Image:
    """Opaque diagonal-gradient canvas with the white mark (no rounded corners)."""
    img = diagonal_gradient(size).convert("RGBA")
    draw_mark(img, WHITE, box=mark_ratio * size)
    return img


def mark_only(size: int, color=WHITE, mark_ratio: float = 0.42) -> Image.Image:
    """Transparent canvas with just the mark (for Android foreground/monochrome)."""
    img = Image.new("RGBA", (size, size), (0, 0, 0, 0))
    draw_mark(img, color, box=mark_ratio * size)
    return img


def downscale(img: Image.Image, size: int) -> Image.Image:
    return img.resize((size, size), Image.LANCZOS)


def save_png(img: Image.Image, path: str, rgb: bool = False) -> None:
    img = img.convert("RGB" if rgb else "RGBA")
    img.save(path, "PNG")
    print(f"  wrote {os.path.relpath(path, ROOT)}")


def main() -> None:
    os.makedirs(MOBILE_ASSETS, exist_ok=True)
    os.makedirs(SITE_ASSETS, exist_ok=True)
    print("AtelierDesk brand asset generation")
    print("=" * 46)

    # ---- Mobile app icons (Expo) ----
    print("[mobile] app icons")
    save_png(full_bleed(1024, mark_ratio=0.46), os.path.join(MOBILE_ASSETS, "icon.png"), rgb=True)
    save_png(diagonal_gradient(1024).convert("RGBA"),
             os.path.join(MOBILE_ASSETS, "android-icon-background.png"))
    save_png(mark_only(1024, WHITE, mark_ratio=0.40),
             os.path.join(MOBILE_ASSETS, "android-icon-foreground.png"))
    save_png(mark_only(1024, WHITE, mark_ratio=0.40),
             os.path.join(MOBILE_ASSETS, "android-icon-monochrome.png"))
    save_png(downscale(badge(144), 48), os.path.join(MOBILE_ASSETS, "favicon.png"))
    save_png(badge(512), os.path.join(MOBILE_ASSETS, "splash-icon.png"))

    # ---- Website favicons (website/assets, served at /assets/...) ----
    print("[website] favicons")
    save_png(downscale(badge(96), 16), os.path.join(SITE_ASSETS, "favicon-16x16.png"))
    save_png(downscale(badge(192), 32), os.path.join(SITE_ASSETS, "favicon-32x32.png"))
    save_png(full_bleed(180, mark_ratio=0.46).convert("RGB"),
             os.path.join(SITE_ASSETS, "apple-touch-icon.png"), rgb=True)

    ico = Image.new("RGBA", (16, 16), (0, 0, 0, 0))
    ico = downscale(badge(96), 16)
    ico.save(os.path.join(SITE_ASSETS, "favicon.ico"),
             sizes=[(16, 16), (32, 32), (48, 48)])
    print("  wrote website/assets/favicon.ico")

    svg = """<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
  <defs>
    <linearGradient id="sfg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#0E7A66"/>
      <stop offset="1" stop-color="#0A5647"/>
    </linearGradient>
  </defs>
  <rect width="48" height="48" rx="13.92" fill="url(#sfg)"/>
  <g transform="translate(9.12,9.12) scale(0.62)">
    <line x1="11" y1="37" x2="37" y2="11" stroke="#FFFFFF" stroke-width="3"
          stroke-linecap="round" stroke-dasharray="2 6"/>
    <circle cx="37" cy="11" r="3.4" fill="#FFFFFF"/>
    <circle cx="11" cy="37" r="2.6" fill="#FFFFFF"/>
  </g>
</svg>
"""
    with open(os.path.join(SITE_ASSETS, "favicon.svg"), "w", encoding="utf-8") as f:
        f.write(svg)
    print("  wrote website/assets/favicon.svg")

    print("Done.")


if __name__ == "__main__":
    main()
