#!/usr/bin/env python3
"""Flyer 01 — Clean Minimalist Editorial Teaser (Exact Billboxx Agency Style)
Canvas: 1080 x 1350 px (Instagram portrait 4:5)
Zero weird green arches. Generous whitespace. Crisp bold typography.
Zero arrows. Zero pre-launch phase text.
"""

from pathlib import Path
import os
import numpy as np
from PIL import Image, ImageDraw, ImageFont

ROOT = Path(__file__).resolve().parents[1]
OUTPUT_PATH = ROOT / "flyers" / "flyer-01-something-new-is-coming.png"
FONTS_DIR = ROOT / "flyers" / "fonts"

WIDTH, HEIGHT = 1080, 1350
MARGIN_X = 84

# Brand Colors (Clean Atelier Paper & Iris)
PAPER = (252, 250, 246)         # #FCFAF6 - Clean warm paper
WHITE = (255, 255, 255)
INK = (20, 18, 26)              # #14121A - Deep black ink
IRIS = (14, 122, 102)           # #0E7A66 - Primary Emerald / Iris
IRIS_DEEP = (10, 86, 71)        # #0A5647
IRIS_LIGHT = (230, 244, 238)    # #E6F4EE - Soft mint card background
IRIS_BORDER = (195, 226, 214)   # Subtle mint border
TERRACOTTA = (192, 113, 74)     # #C0714A - Warm accent
SLATE = (85, 80, 95)            # Readable secondary slate
BORDER = (230, 226, 218)


def get_font(name: str, size: int, weight: int = 700) -> ImageFont.FreeTypeFont:
    path = FONTS_DIR / name
    if path.exists():
        f = ImageFont.truetype(str(path), size=size)
        try:
            axes = f.get_variation_axes()
            if axes:
                f.set_variation_by_axes([weight])
        except Exception:
            pass
        return f
    for fallback in ["C:/Windows/Fonts/segoeuib.ttf", "C:/Windows/Fonts/arialbd.ttf"]:
        if Path(fallback).exists():
            return ImageFont.truetype(fallback, size=size)
    return ImageFont.load_default()


def draw_logo(img: Image.Image, x: int, y: int, size: int = 58, text_color=INK) -> None:
    badge = Image.new("RGBA", (size, size), (0, 0, 0, 0))
    yy, xx = np.mgrid[0:size, 0:size]
    t = (xx / (size - 1) + yy / (size - 1)) / 2.0
    t = np.clip(t, 0.0, 1.0)[..., None]
    c1 = np.asarray(IRIS, dtype=float)[None, None, :]
    c2 = np.asarray(IRIS_DEEP, dtype=float)[None, None, :]
    rgb = (c1 * (1 - t) + c2 * t).astype("uint8")
    grad = Image.fromarray(rgb, "RGB").convert("RGBA")
    
    mask = Image.new("L", (size, size), 0)
    md = ImageDraw.Draw(mask)
    md.rounded_rectangle([0, 0, size - 1, size - 1], radius=int(0.28 * size), fill=255)
    badge = Image.composite(grad, badge, mask)
    
    import math
    s = (0.62 * size) / 32.8
    cx, cy = size / 2.0, size / 2.0
    bd = ImageDraw.Draw(badge)
    def P(bx, by): return ((bx - 24) * s + cx, (by - 24) * s + cy)
    p1x, p1y = P(11, 37)
    p2x, p2y = P(37, 11)
    lw = 3.6 * s
    radius = lw / 2.0
    length = math.hypot(p2x - p1x, p2y - p1y)
    ux, uy = (p2x - p1x) / length, (p2y - p1y) / length
    dash, gap = 2.0 * s, 6.0 * s
    pos = dash / 2.0
    while pos + radius <= length:
        bxx, byy = p1x + ux * pos, p1y + uy * pos
        bd.ellipse([bxx - radius, byy - radius, bxx + radius, byy + radius], fill=(255, 255, 255))
        pos += dash + gap
    r1, r2 = 3.6 * s, 2.8 * s
    x1, y1 = P(37, 11)
    x2, y2 = P(11, 37)
    bd.ellipse([x1 - r1, y1 - r1, x1 + r1, y1 + r1], fill=(255, 255, 255))
    bd.ellipse([x2 - r2, y2 - r2, x2 + r2, y2 + r2], fill=(255, 255, 255))
    
    img.paste(badge, (x, y), badge)
    draw = ImageDraw.Draw(img)
    draw.text((x + size + 16, y + (size - 36) // 2), "AtelierDesk", font=get_font("SpaceGrotesk-Bold.ttf", 34, weight=700), fill=text_color)


def render():
    print("Rendering clean, minimalist Flyer 01 (Billboxx Style)...")
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    draw = ImageDraw.Draw(canvas)
    
    # 1. Subtle top margin framing
    draw.line([(MARGIN_X, 70), (WIDTH - MARGIN_X, 70)], fill=BORDER, width=1)
    
    # 2. Top Category Badge (No pre-launch phase text)
    pill_x, pill_y = MARGIN_X, 110
    draw.rounded_rectangle([pill_x, pill_y, pill_x + 220, pill_y + 48], radius=24, fill=WHITE, outline=BORDER, width=2)
    draw.ellipse([pill_x + 16, pill_y + 16, pill_x + 32, pill_y + 32], fill=IRIS)
    draw.text((pill_x + 42, pill_y + 12), "FASHION OS", font=get_font("SpaceGrotesk-Bold.ttf", 18, weight=700), fill=IRIS)
    
    # 3. Dominant Editorial Headline (Billboxx format: Bold Sans + Italic Contrast)
    head_x = MARGIN_X
    head_y = 230
    
    font_bold_huge = get_font("SpaceGrotesk-Bold.ttf", 104, weight=700)
    font_serif_huge = get_font("InstrumentSerif-Italic.ttf", 132)
    
    # "Something"
    draw.text((head_x, head_y), "Something", font=font_bold_huge, fill=INK)
    
    # "new is"
    draw.text((head_x, head_y + 120), "new is", font=font_bold_huge, fill=INK)
    
    # "coming." in Iris italic
    draw.text((head_x, head_y + 242), "coming.", font=font_serif_huge, fill=IRIS)
    
    # Accent terracotta bar
    draw.rounded_rectangle([head_x, head_y + 410, head_x + 100, head_y + 416], radius=3, fill=TERRACOTTA)
    
    # 4. Large, Highly-Readable Supporting Copy
    sub_y = head_y + 450
    font_sub_bold = get_font("SpaceGrotesk-Bold.ttf", 40, weight=700)
    
    draw.text((head_x, sub_y), "The way you manage your fashion", font=font_sub_bold, fill=INK)
    draw.text((head_x, sub_y + 54), "business is about to change.", font=font_sub_bold, fill=INK)
    
    # 5. Contained Lower Third Card (Generous 40px internal padding, ZERO text clipping)
    card_x = MARGIN_X
    card_y = sub_y + 160
    card_w = WIDTH - (MARGIN_X * 2)
    card_h = 240
    
    draw.rounded_rectangle([card_x, card_y, card_x + card_w, card_y + card_h], radius=24, fill=WHITE, outline=BORDER, width=2)
    
    # Top card tag
    tag_x, tag_y = card_x + 36, card_y + 36
    draw.rounded_rectangle([tag_x, tag_y, tag_x + 90, tag_y + 36], radius=18, fill=IRIS_LIGHT)
    draw.text((tag_x + 18, tag_y + 8), "BUILT", font=get_font("SpaceGrotesk-Bold.ttf", 14, weight=700), fill=IRIS)
    draw.text((tag_x + 108, tag_y + 8), "FOR FASHION ATELIERS & STUDIOS", font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=TERRACOTTA)
    
    # Bold Features Row inside card
    feat_y = tag_y + 54
    draw.text((card_x + 36, feat_y), "Orders  ·  Measurements  ·  Production  ·  Payments", font=get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), fill=INK)
    
    # Clean description safely wrapped inside card
    desc_y = feat_y + 48
    draw.text((card_x + 36, desc_y), "Organized in one calm, intelligent workspace.", font=get_font("SpaceGrotesk-Regular.ttf", 22, weight=500), fill=SLATE)
    draw.text((card_x + 36, desc_y + 34), "Designed for the everyday rhythm of fashion creation.", font=get_font("SpaceGrotesk-Regular.ttf", 22, weight=500), fill=SLATE)
    
    # 6. Clean Bottom Footer (Logo bottom-left, Handle bottom-right, NO ARROW)
    footer_y = HEIGHT - 110
    draw.line([(MARGIN_X, footer_y - 26), (WIDTH - MARGIN_X, footer_y - 26)], fill=BORDER, width=1)
    
    draw_logo(canvas, MARGIN_X, footer_y, size=52, text_color=INK)
    
    # Right pill without arrow
    font_h = get_font("SpaceGrotesk-Bold.ttf", 22, weight=700)
    h_text = "@atelierdeskapp"
    bbox = font_h.getbbox(h_text)
    hw = (bbox[2] - bbox[0]) + 44
    hh = 50
    hx = WIDTH - MARGIN_X - hw
    hy = footer_y + 1
    
    draw.rounded_rectangle([hx, hy, hx + hw, hy + hh], radius=25, fill=IRIS_LIGHT, outline=IRIS_BORDER, width=1)
    draw.text((hx + 22, hy + 12), h_text, font=font_h, fill=IRIS)
    
    # Atomic save
    tmp_path = OUTPUT_PATH.with_suffix(".tmp.png")
    canvas.convert("RGB").save(tmp_path, format="PNG", quality=100)
    if OUTPUT_PATH.exists():
        try:
            OUTPUT_PATH.unlink()
        except Exception:
            pass
    os.replace(tmp_path, OUTPUT_PATH)
    print(f"[OK] Saved {OUTPUT_PATH}")


if __name__ == "__main__":
    render()
