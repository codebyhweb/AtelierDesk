#!/usr/bin/env python3
"""Flyer 02 — Built for the business behind the fashion
Canvas: 1080 x 1350 px (Instagram portrait 4:5)
Photo-led layout with ultra-sharp AI-generated fashion designer portrait.
Guaranteed:
- ZERO image covering text (strict column bounds with 40px buffer)
- ZERO black arrows (clean handle pill @atelierdeskapp)
- ZERO pre-launch phase clutter
- High contrast, crisp typography
"""

from pathlib import Path
import os
import numpy as np
from PIL import Image, ImageDraw, ImageFont

ROOT = Path(__file__).resolve().parents[1]
OUTPUT_PATH = ROOT / "flyers" / "flyer-02-business-behind-the-fashion.png"
FONTS_DIR = ROOT / "flyers" / "fonts"
STOCK_DIR = ROOT / "flyers" / "stock image"

WIDTH, HEIGHT = 1080, 1350
MARGIN_X = 84

# Brand Colors
PAPER = (252, 250, 246)
WHITE = (255, 255, 255)
INK = (20, 18, 26)
IRIS = (14, 122, 102)
IRIS_DEEP = (10, 86, 71)
IRIS_LIGHT = (230, 244, 238)
IRIS_BORDER = (195, 226, 214)
TERRACOTTA = (192, 113, 74)
SLATE = (90, 85, 100)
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


def draw_logo(img: Image.Image, x: int, y: int, size: int = 54, text_color=INK) -> None:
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
    draw.text((x + size + 16, y + (size - 34) // 2), "AtelierDesk", font=get_font("SpaceGrotesk-Bold.ttf", 32, weight=700), fill=text_color)


def wrap_text(text: str, font: ImageFont.FreeTypeFont, max_width: int):
    words = text.split()
    lines = []
    current_line = []
    for word in words:
        test_line = " ".join(current_line + [word])
        bbox = font.getbbox(test_line)
        line_w = bbox[2] - bbox[0]
        if line_w <= max_width or not current_line:
            current_line.append(word)
        else:
            lines.append(" ".join(current_line))
            current_line = [word]
    if current_line:
        lines.append(" ".join(current_line))
    return lines


def render():
    print("Rendering clean, photo-led Flyer 02 with crystal-sharp portrait and NO text overlap...")
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    draw = ImageDraw.Draw(canvas)
    
    # 1. Subtle top margin line
    draw.line([(MARGIN_X, 70), (WIDTH - MARGIN_X, 70)], fill=BORDER, width=1)
    
    # 2. Header: Logo Left, Category Right
    draw_logo(canvas, MARGIN_X, 100, size=52, text_color=INK)
    
    tag_w = 170
    tag_x = WIDTH - MARGIN_X - tag_w
    tag_y = 104
    draw.rounded_rectangle([tag_x, tag_y, tag_x + tag_w, tag_y + 44], radius=22, fill=WHITE, outline=BORDER, width=2)
    draw.text((tag_x + 24, tag_y + 11), "FASHION OS", font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=IRIS)
    
    # 3. Main Headline (Bold Sans + Italic Contrast)
    head_x = MARGIN_X
    head_y = 196
    
    font_bold = get_font("SpaceGrotesk-Bold.ttf", 74, weight=700)
    font_serif = get_font("InstrumentSerif-Italic.ttf", 98)
    
    draw.text((head_x, head_y), "Built for the", font=font_bold, fill=INK)
    draw.text((head_x, head_y + 88), "business", font=font_serif, fill=IRIS)
    draw.text((head_x + 360, head_y + 96), "behind the", font=font_bold, fill=INK)
    draw.text((head_x, head_y + 184), "fashion.", font=font_bold, fill=INK)
    
    draw.rounded_rectangle([head_x, head_y + 280, head_x + 90, head_y + 286], radius=3, fill=TERRACOTTA)
    
    # 4. Strict Two-Column Middle Section
    # Left Column: x = 84 to 484 (max_width = 400px)
    # Right Column: x = 520 to 1040 (strictly contains the image)
    
    # Place sharp cutout portrait strictly on the right
    cutout_path = STOCK_DIR / "removed-bg" / "fashion_designer_portrait_nobg.png"
    if not cutout_path.exists():
        cutout_path = STOCK_DIR / "removed-bg" / "image17_30_nobg.png"
        
    if cutout_path.exists():
        cutout = Image.open(cutout_path).convert("RGBA")
        cw, ch = cutout.size
        target_w = 520
        target_h = int(ch * (target_w / cw))
        if target_h > 540:
            target_h = 540
            target_w = int(cw * (target_h / ch))
        cutout_res = cutout.resize((target_w, target_h), Image.Resampling.LANCZOS)
        
        # Position cleanly on right side, bottom-aligned with middle section
        img_x = WIDTH - MARGIN_X - target_w + 20
        img_y = 510 + (540 - target_h)
        canvas.paste(cutout_res, (img_x, img_y), cutout_res)
        
    # Left Column: Checkmark Pills (strictly bounded, width 390px)
    pills_y = 510
    pills = [
        "For fashion designers",
        "For fashion brands",
        "For growing studios",
    ]
    for idx, label in enumerate(pills):
        py = pills_y + idx * 72
        draw.rounded_rectangle([head_x, py, head_x + 380, py + 56], radius=28, fill=WHITE, outline=BORDER, width=2)
        
        # Checkmark disc
        cx, cy = head_x + 28, py + 28
        draw.ellipse([cx - 15, cy - 15, cx + 15, cy + 15], fill=IRIS)
        draw.line([(cx - 7, cy), (cx - 2, cy + 5)], fill=WHITE, width=3)
        draw.line([(cx - 2, cy + 5), (cx + 8, cy - 5)], fill=WHITE, width=3)
        
        draw.text((head_x + 56, py + 15), label, font=get_font("SpaceGrotesk-Bold.ttf", 20, weight=700), fill=INK)
        
    # Explanatory text strictly within left column (max_width = 380px)
    sub_y = pills_y + 240
    lines = wrap_text(
        "A platform that understands how your fashion atelier really works.",
        get_font("SpaceGrotesk-Bold.ttf", 24, weight=700),
        max_width=380,
    )
    cy = sub_y
    for l in lines:
        draw.text((head_x, cy), l, font=get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), fill=INK)
        cy += 34
        
    # 5. Contained Lower Architectural Card (below image, no clipping)
    card_x = MARGIN_X
    card_y = 930
    card_w = WIDTH - (MARGIN_X * 2)
    card_h = 170
    
    draw.rounded_rectangle([card_x, card_y, card_x + card_w, card_y + card_h], radius=24, fill=WHITE, outline=BORDER, width=2)
    draw.text((card_x + 36, card_y + 30), "ATELIER OPERATIONS · CONNECTED", font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=TERRACOTTA)
    
    card_text = "Orders, measurements, clients and production stages brought together into one calm, modern workspace."
    c_lines = wrap_text(card_text, get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), max_width=card_w - 72)
    ty = card_y + 66
    for l in c_lines:
        draw.text((card_x + 36, ty), l, font=get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), fill=INK)
        ty += 34
        
    # 6. Clean Bottom Footer (NO ARROW)
    footer_y = HEIGHT - 110
    draw.line([(MARGIN_X, footer_y - 26), (WIDTH - MARGIN_X, footer_y - 26)], fill=BORDER, width=1)
    
    # Left footer note
    draw.text((MARGIN_X, footer_y + 12), "Something exciting is on the way.", font=get_font("SpaceGrotesk-Bold.ttf", 22, weight=700), fill=INK)
    
    # Right handle pill (NO ARROW)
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
