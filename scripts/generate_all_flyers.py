#!/usr/bin/env python3
"""AtelierDesk Official Social Media Campaign — 20 Complete Flyers (PNG + SVG for CorelDraw)
Canvas: 1080 x 1350 pixels (Instagram portrait 4:5)

Core Creative & Technical Requirements:
- Dual Output: High-Resolution PNG + Fully Editable Vector SVG (for CorelDraw editing).
- Clean Vector Text: Pure <text> elements in SVG with font-family, weight, and size for CorelDraw F8 text editing.
- Embedded High-Res Images: Standalone base64 PNGs embedded in SVG for 100% portability in CorelDraw.
- Latest Billboxx / Ayuda Aesthetic:
  * Bold Space Grotesk Sans paired with elegant Instrument Serif Italic accents on key words.
  * Warm Terracotta accent line on every flyer.
  * Generous whitespace and architectural cards with 36px-40px inner padding (zero text clipping).
  * Strict two-column separation so photos NEVER overlap or cover text.
  * Ultra-sharp 8k studio-generated portraits & atelier photography.
  * Alternating clean Paper Light Mode (#FCFAF6) and Deep Ink Dark Mode (#14121A).
  * Clean Category Pill at top (no pre-launch clutter).
  * Clean footer: Logo badge + wordmark left, clean @atelierdeskapp pill right (ZERO black arrows).
"""

import base64
import html
import math
import os
from pathlib import Path
from typing import List, Tuple, Optional
import numpy as np
from PIL import Image, ImageDraw, ImageFont

ROOT = Path(__file__).resolve().parents[1]
OUTPUT_DIR = ROOT / "flyers"
FONTS_DIR = OUTPUT_DIR / "fonts"
STOCK_DIR = OUTPUT_DIR / "stock image"
ENHANCED_DIR = STOCK_DIR / "enhanced"
NOBG_DIR = STOCK_DIR / "removed-bg"

WIDTH, HEIGHT = 1080, 1350
MARGIN_X = 84
CONTENT_W = WIDTH - (MARGIN_X * 2)  # 912px

# Brand Palette (AtelierDesk Official Guidelines)
PAPER = (252, 250, 246)         # #FCFAF6 - Clean warm atelier paper
WHITE = (255, 255, 255)
INK = (20, 18, 26)              # #14121A - Deep studio ink black
INK_CARD = (32, 29, 40)         # Surface card in dark mode
IRIS = (14, 122, 102)           # #0E7A66 - Primary Brand Emerald / Iris
IRIS_DEEP = (10, 86, 71)        # #0A5647
IRIS_LIGHT = (230, 244, 238)    # #E6F4EE - Soft mint card background
IRIS_BORDER = (195, 226, 214)   # Soft mint border
MINT = (79, 195, 161)           # #4FC3A1 - High-contrast mint highlight
TERRACOTTA = (192, 113, 74)     # #C0714A - Warm luxury accent
SLATE_LIGHT = (90, 85, 100)     # Readable secondary on Paper
SLATE_DARK = (175, 170, 185)    # Readable secondary on Ink
BORDER_LIGHT = (228, 224, 216)
BORDER_DARK = (52, 48, 62)

# Hex Colors for SVG
HEX_PAPER = "#FCFAF6"
HEX_WHITE = "#FFFFFF"
HEX_INK = "#14121A"
HEX_INK_CARD = "#201D28"
HEX_IRIS = "#0E7A66"
HEX_IRIS_DEEP = "#0A5647"
HEX_IRIS_LIGHT = "#E6F4EE"
HEX_IRIS_BORDER = "#C3E2D6"
HEX_MINT = "#4FC3A1"
HEX_TERRACOTTA = "#C0714A"
HEX_SLATE_LIGHT = "#5A5564"
HEX_SLATE_DARK = "#AFAAB9"
HEX_BORDER_LIGHT = "#E4E0D8"
HEX_BORDER_DARK = "#34303E"


# ==============================================================================
# FONT & TEXT UTILITIES
# ==============================================================================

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


def wrap_text(text: str, font: ImageFont.FreeTypeFont, max_width: int) -> List[str]:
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


def draw_wrapped_text(
    draw: ImageDraw.Draw,
    text: str,
    font: ImageFont.FreeTypeFont,
    color: tuple,
    x: int,
    y: int,
    max_width: int,
    line_spacing: int = 8,
) -> int:
    lines = wrap_text(text, font, max_width)
    curr_y = y
    for line in lines:
        bbox = font.getbbox(line)
        h = bbox[3] - bbox[1]
        draw.text((x, curr_y), line, font=font, fill=color)
        curr_y += h + line_spacing
    return curr_y


# ==============================================================================
# SVG BUILDER CLASS (CorelDraw Optimized)
# ==============================================================================

class SVGBuilder:
    def __init__(self, width: int = WIDTH, height: int = HEIGHT, bg_color: str = HEX_PAPER):
        self.width = width
        self.height = height
        self.bg_color = bg_color
        self.elements = []
        self.defs = []
        self._init_defs()
        self.add_rect(0, 0, width, height, fill=bg_color)

    def _init_defs(self):
        # AtelierDesk gradient def
        grad = f"""
        <linearGradient id="atelierdeskGrad" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="{HEX_IRIS}"/>
            <stop offset="100%" stop-color="{HEX_IRIS_DEEP}"/>
        </linearGradient>
        """
        self.defs.append(grad)

    def add_rect(self, x: float, y: float, w: float, h: float, rx: float = 0, ry: float = 0,
                 fill: str = "none", stroke: str = "none", stroke_width: float = 0):
        attrs = [
            f'x="{x:.1f}"', f'y="{y:.1f}"', f'width="{w:.1f}"', f'height="{h:.1f}"',
            f'fill="{fill}"'
        ]
        if rx > 0:
            attrs.extend([f'rx="{rx:.1f}"', f'ry="{ry or rx:.1f}"'])
        if stroke != "none" and stroke_width > 0:
            attrs.extend([f'stroke="{stroke}"', f'stroke-width="{stroke_width:.1f}"'])
        self.elements.append(f'<rect {" ".join(attrs)}/>')

    def add_line(self, x1: float, y1: float, x2: float, y2: float, stroke: str, stroke_width: float = 1):
        self.elements.append(
            f'<line x1="{x1:.1f}" y1="{y1:.1f}" x2="{x2:.1f}" y2="{y2:.1f}" stroke="{stroke}" stroke-width="{stroke_width:.1f}"/>'
        )

    def add_circle(self, cx: float, cy: float, r: float, fill: str = "none", stroke: str = "none", stroke_width: float = 0):
        attrs = [f'cx="{cx:.1f}"', f'cy="{cy:.1f}"', f'r="{r:.1f}"', f'fill="{fill}"']
        if stroke != "none" and stroke_width > 0:
            attrs.extend([f'stroke="{stroke}"', f'stroke-width="{stroke_width:.1f}"'])
        self.elements.append(f'<circle {" ".join(attrs)}/>')

    def add_text(self, text: str, x: float, y: float, font_family: str = "'Space Grotesk', sans-serif",
                 font_size: float = 24, font_weight: str = "700", font_style: str = "normal", fill: str = HEX_INK):
        escaped = html.escape(text)
        # In SVG text, y is baseline. We adjust y roughly based on font size.
        baseline_y = y + font_size * 0.82
        attrs = [
            f'x="{x:.1f}"', f'y="{baseline_y:.1f}"',
            f'font-family="{font_family}"',
            f'font-size="{font_size:.1f}px"',
            f'font-weight="{font_weight}"',
            f'fill="{fill}"',
            'xml:space="preserve"'
        ]
        if font_style != "normal":
            attrs.append(f'font-style="{font_style}"')
        self.elements.append(f'<text {" ".join(attrs)}>{escaped}</text>')

    def add_wrapped_text(self, text: str, x: float, y: float, max_width: float, font_family: str = "'Space Grotesk', sans-serif",
                         font_size: float = 24, font_weight: str = "700", font_style: str = "normal",
                         fill: str = HEX_INK, line_spacing: float = 8):
        f = get_font("SpaceGrotesk-Bold.ttf" if font_weight == "700" else "SpaceGrotesk-Regular.ttf", int(font_size))
        lines = wrap_text(text, f, int(max_width))
        curr_y = y
        for l in lines:
            self.add_text(l, x, curr_y, font_family=font_family, font_size=font_size,
                          font_weight=font_weight, font_style=font_style, fill=fill)
            curr_y += font_size + line_spacing
        return curr_y

    def add_logo(self, x: float, y: float, size: float = 54, text_color: str = HEX_INK):
        # Logo badge
        rx = size * 0.28
        self.add_rect(x, y, size, size, rx=rx, ry=rx, fill="url(#atelierdeskGrad)")
        # Diagonal running stitch inside badge
        s = (0.62 * size) / 32.8
        cx, cy = x + size / 2.0, y + size / 2.0
        p1 = ((11 - 24) * s + cx, (37 - 24) * s + cy)
        p2 = ((37 - 24) * s + cx, (11 - 24) * s + cy)
        # Running stitch dots
        dx = p2[0] - p1[0]
        dy = p2[1] - p1[1]
        dist = math.hypot(dx, dy)
        ux, uy = dx / dist, dy / dist
        step = 8.0 * s
        pos = step / 2.0
        while pos <= dist:
            dot_x = p1[0] + ux * pos
            dot_y = p1[1] + uy * pos
            self.add_circle(dot_x, dot_y, 1.8 * s, fill=HEX_WHITE)
            pos += step
        self.add_circle(p1[0], p1[1], 2.8 * s, fill=HEX_WHITE)
        self.add_circle(p2[0], p2[1], 3.6 * s, fill=HEX_WHITE)
        # Wordmark
        self.add_text("AtelierDesk", x + size + 16, y + (size - 34) // 2, font_size=32, font_weight="700", fill=text_color)

    def add_check_disc(self, cx: float, cy: float, r: float = 14, bg: str = HEX_IRIS, check_color: str = HEX_WHITE):
        self.add_circle(cx, cy, r, fill=bg)
        # Checkmark polyline
        p1 = (cx - r * 0.45, cy)
        p2 = (cx - r * 0.1, cy + r * 0.4)
        p3 = (cx + r * 0.5, cy - r * 0.35)
        points = f"{p1[0]:.1f},{p1[1]:.1f} {p2[0]:.1f},{p2[1]:.1f} {p3[0]:.1f},{p3[1]:.1f}"
        self.elements.append(f'<polyline points="{points}" fill="none" stroke="{check_color}" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>')

    def add_image_base64(self, img_path: Path, x: float, y: float, w: float, h: float, rx: float = 0):
        if not img_path.exists():
            return
        with open(img_path, "rb") as f:
            b64_data = base64.b64encode(f.read()).decode("utf-8")
        ext = img_path.suffix.lower().replace(".", "")
        mime = "image/png" if ext == "png" else "image/jpeg"
        href = f"data:{mime};base64,{b64_data}"
        
        if rx > 0:
            clip_id = f"clip_{int(x)}_{int(y)}_{int(w)}"
            clip = f"""
            <clipPath id="{clip_id}">
                <rect x="{x:.1f}" y="{y:.1f}" width="{w:.1f}" height="{h:.1f}" rx="{rx:.1f}" ry="{rx:.1f}"/>
            </clipPath>
            """
            self.defs.append(clip)
            self.elements.append(f'<image href="{href}" x="{x:.1f}" y="{y:.1f}" width="{w:.1f}" height="{h:.1f}" preserveAspectRatio="xMidYMid slice" clip-path="url(#{clip_id})"/>')
        else:
            self.elements.append(f'<image href="{href}" x="{x:.1f}" y="{y:.1f}" width="{w:.1f}" height="{h:.1f}" preserveAspectRatio="xMidYMid slice"/>')

    def to_svg(self) -> str:
        defs_block = "\n".join(self.defs)
        elements_block = "\n".join(self.elements)
        return f"""<?xml version="1.0" encoding="UTF-8" standalone="no"?>
<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="{self.width}" height="{self.height}" viewBox="0 0 {self.width} {self.height}">
<defs>
{defs_block}
</defs>
{elements_block}
</svg>"""

    def save(self, filepath: Path):
        content = self.to_svg()
        filepath.write_text(content, encoding="utf-8")
        print(f"[SVG] Saved {filepath.name}")


# ==============================================================================
# PIL PNG RENDERING UTILITIES
# ==============================================================================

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


def draw_header(img: Image.Image, svg: SVGBuilder, is_dark: bool = False, pill_text: str = "FASHION OS"):
    draw = ImageDraw.Draw(img)
    border_col = BORDER_DARK if is_dark else BORDER_LIGHT
    hex_border = HEX_BORDER_DARK if is_dark else HEX_BORDER_LIGHT
    draw.line([(MARGIN_X, 70), (WIDTH - MARGIN_X, 70)], fill=border_col, width=1)
    svg.add_line(MARGIN_X, 70, WIDTH - MARGIN_X, 70, stroke=hex_border, stroke_width=1)
    
    py = 100
    p_h = 44
    font_pill = get_font("SpaceGrotesk-Bold.ttf", 17, weight=700)
    bbox = font_pill.getbbox(pill_text)
    pw = (bbox[2] - bbox[0]) + 54
    
    bg_pill = INK_CARD if is_dark else WHITE
    hex_bg_pill = HEX_INK_CARD if is_dark else HEX_WHITE
    dot_color = MINT if is_dark else IRIS
    hex_dot = HEX_MINT if is_dark else HEX_IRIS
    
    draw.rounded_rectangle([MARGIN_X, py, MARGIN_X + pw, py + p_h], radius=p_h // 2, fill=bg_pill, outline=border_col, width=1)
    draw.ellipse([MARGIN_X + 16, py + 16, MARGIN_X + 28, py + 28], fill=dot_color)
    draw.text((MARGIN_X + 38, py + 12), pill_text, font=font_pill, fill=dot_color)
    
    svg.add_rect(MARGIN_X, py, pw, p_h, rx=p_h // 2, ry=p_h // 2, fill=hex_bg_pill, stroke=hex_border, stroke_width=1)
    svg.add_circle(MARGIN_X + 22, py + 22, 6, fill=hex_dot)
    svg.add_text(pill_text, MARGIN_X + 38, py + 12, font_size=17, font_weight="700", fill=hex_dot)


def draw_footer(img: Image.Image, svg: SVGBuilder, is_dark: bool = False, left_text: str = "", right_pill: str = "@atelierdeskapp"):
    draw = ImageDraw.Draw(img)
    border_col = BORDER_DARK if is_dark else BORDER_LIGHT
    hex_border = HEX_BORDER_DARK if is_dark else HEX_BORDER_LIGHT
    text_col = WHITE if is_dark else INK
    hex_text = HEX_WHITE if is_dark else HEX_INK
    
    fy = HEIGHT - 110
    draw.line([(MARGIN_X, fy - 26), (WIDTH - MARGIN_X, fy - 26)], fill=border_col, width=1)
    svg.add_line(MARGIN_X, fy - 26, WIDTH - MARGIN_X, fy - 26, stroke=hex_border, stroke_width=1)
    
    if left_text:
        draw.text((MARGIN_X, fy + 12), left_text, font=get_font("SpaceGrotesk-Bold.ttf", 22, weight=700), fill=text_col)
        svg.add_text(left_text, MARGIN_X, fy + 12, font_size=22, font_weight="700", fill=hex_text)
    else:
        draw_logo(img, MARGIN_X, fy, size=52, text_color=text_col)
        svg.add_logo(MARGIN_X, fy, size=52, text_color=hex_text)
        
    font_h = get_font("SpaceGrotesk-Bold.ttf", 22, weight=700)
    clean_pill = right_pill.replace("→", "").replace("->", "").strip()
    bbox = font_h.getbbox(clean_pill)
    hw = (bbox[2] - bbox[0]) + 40
    hh = 48
    hx = WIDTH - MARGIN_X - hw
    hy = fy + 2
    
    bg = INK_CARD if is_dark else IRIS_LIGHT
    hex_bg = HEX_INK_CARD if is_dark else HEX_IRIS_LIGHT
    fg = MINT if is_dark else IRIS
    hex_fg = HEX_MINT if is_dark else HEX_IRIS
    outline_col = BORDER_DARK if is_dark else IRIS_BORDER
    hex_outline = HEX_BORDER_DARK if is_dark else HEX_IRIS_BORDER
    
    draw.rounded_rectangle([hx, hy, hx + hw, hy + hh], radius=24, fill=bg, outline=outline_col, width=1)
    draw.text((hx + 20, hy + 12), clean_pill, font=font_h, fill=fg)
    
    svg.add_rect(hx, hy, hw, hh, rx=24, ry=24, fill=hex_bg, stroke=hex_outline, stroke_width=1)
    svg.add_text(clean_pill, hx + 20, hy + 12, font_size=22, font_weight="700", fill=hex_fg)


def draw_check_disc(draw: ImageDraw.Draw, cx: int, cy: int, r: int = 15, bg=IRIS, check_color=WHITE):
    draw.ellipse([cx - r, cy - r, cx + r, cy + r], fill=bg)
    p1 = (cx - r * 0.45, cy)
    p2 = (cx - r * 0.1, cy + r * 0.4)
    p3 = (cx + r * 0.5, cy - r * 0.35)
    draw.line([p1, p2], fill=check_color, width=3)
    draw.line([p2, p3], fill=check_color, width=3)


def fit_and_paste_image(canvas: Image.Image, svg: SVGBuilder, img_name: str, box: Tuple[int, int, int, int], radius: int = 24):
    x, y, w, h = box
    candidates = [
        STOCK_DIR / img_name,
        ENHANCED_DIR / f"{Path(img_name).stem}_enhanced.png",
        NOBG_DIR / f"{Path(img_name).stem}_nobg.png",
        STOCK_DIR / f"{Path(img_name).stem}.jpg",
    ]
    path = next((p for p in candidates if p.exists()), None)
    if not path:
        return
    
    im = Image.open(path).convert("RGBA")
    iw, ih = im.size
    aspect_target = w / h
    aspect_source = iw / ih
    if aspect_source > aspect_target:
        new_w = int(ih * aspect_target)
        left = (iw - new_w) // 2
        im_cropped = im.crop((left, 0, left + new_w, ih))
    else:
        new_h = int(iw / aspect_target)
        top = (ih - new_h) // 2
        im_cropped = im.crop((0, top, iw, top + new_h))
        
    im_fitted = im_cropped.resize((w, h), Image.Resampling.LANCZOS)
    mask = Image.new("L", (w, h), 0)
    md = ImageDraw.Draw(mask)
    md.rounded_rectangle([0, 0, w, h], radius=radius, fill=255)
    canvas.paste(im_fitted, (x, y), mask)
    
    # Save cropped image temporarily for clean SVG embedding
    tmp_crop = OUTPUT_DIR / f".tmp_{Path(img_name).stem}_{w}x{h}.png"
    im_fitted.save(tmp_crop)
    svg.add_image_base64(tmp_crop, x, y, w, h, rx=radius)
    try:
        tmp_crop.unlink()
    except Exception:
        pass


def save_dual(canvas: Image.Image, svg: SVGBuilder, filename_base: str):
    # Save PNG
    png_path = OUTPUT_DIR / f"{filename_base}.png"
    tmp_png = OUTPUT_DIR / f".tmp_{filename_base}.png"
    canvas.convert("RGB").save(tmp_png, format="PNG", quality=100)
    if png_path.exists():
        try:
            png_path.unlink()
        except Exception:
            pass
    os.replace(tmp_png, png_path)
    print(f"[PNG] Saved {png_path.name}")
    
    # Save SVG
    svg_path = OUTPUT_DIR / f"{filename_base}.svg"
    svg.save(svg_path)


# ==============================================================================
# ALL 20 UPDATED FLYERS (BILLBOXX / AYUDA HIGH-END SYSTEM)
# ==============================================================================

def make_flyer_01():
    # Flyer 01: Something is coming (Light Mode — Teaser)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="FASHION OS")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 220
    draw.text((MARGIN_X, top_y), "Something", font=get_font("SpaceGrotesk-Bold.ttf", 98, weight=700), fill=INK)
    draw.text((MARGIN_X, top_y + 104), "new is", font=get_font("SpaceGrotesk-Bold.ttf", 98, weight=700), fill=INK)
    draw.text((MARGIN_X, top_y + 208), "coming.", font=get_font("InstrumentSerif-Italic.ttf", 124), fill=IRIS)
    draw.rounded_rectangle([MARGIN_X, top_y + 360, MARGIN_X + 90, top_y + 366], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Something", MARGIN_X, top_y, font_size=98, font_weight="700", fill=HEX_INK)
    svg.add_text("new is", MARGIN_X, top_y + 104, font_size=98, font_weight="700", fill=HEX_INK)
    svg.add_text("coming.", MARGIN_X, top_y + 208, font_family="'Instrument Serif', serif", font_size=124, font_style="italic", fill=HEX_IRIS)
    svg.add_rect(MARGIN_X, top_y + 360, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    sup_y = top_y + 400
    draw_wrapped_text(
        draw, "The way you manage your fashion business is about to change.",
        get_font("SpaceGrotesk-Bold.ttf", 36, weight=700), INK, MARGIN_X, sup_y, max_width=CONTENT_W, line_spacing=12
    )
    svg.add_wrapped_text(
        "The way you manage your fashion business is about to change.",
        MARGIN_X, sup_y, CONTENT_W, font_size=36, font_weight="700", fill=HEX_INK, line_spacing=12
    )
    
    card_y = sup_y + 160
    card_h = 240
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    
    draw.rounded_rectangle([MARGIN_X + 36, card_y + 36, MARGIN_X + 116, card_y + 72], radius=18, fill=IRIS_LIGHT)
    draw.text((MARGIN_X + 50, card_y + 44), "NEW", font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=IRIS)
    draw.text((MARGIN_X + 130, card_y + 44), "BUILT FOR FASHION STUDIOS", font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=TERRACOTTA)
    
    svg.add_rect(MARGIN_X + 36, card_y + 36, 80, 36, rx=18, ry=18, fill=HEX_IRIS_LIGHT)
    svg.add_text("NEW", MARGIN_X + 50, card_y + 44, font_size=15, font_weight="700", fill=HEX_IRIS)
    svg.add_text("BUILT FOR FASHION STUDIOS", MARGIN_X + 130, card_y + 44, font_size=15, font_weight="700", fill=HEX_TERRACOTTA)
    
    draw.text((MARGIN_X + 36, card_y + 96), "Orders  ·  Measurements  ·  Production  ·  Payments", font=get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), fill=INK)
    svg.add_text("Orders  ·  Measurements  ·  Production  ·  Payments", MARGIN_X + 36, card_y + 96, font_size=26, font_weight="700", fill=HEX_INK)
    
    desc = "Organized in one calm, intelligent workspace. Eliminate paperwork, miscommunication, and missed deadlines forever."
    draw_wrapped_text(draw, desc, get_font("SpaceGrotesk-Regular.ttf", 22, weight=500), SLATE_LIGHT, MARGIN_X + 36, card_y + 144, max_width=CONTENT_W - 72, line_spacing=8)
    svg.add_wrapped_text(desc, MARGIN_X + 36, card_y + 144, CONTENT_W - 72, font_size=22, font_weight="500", fill=HEX_SLATE_LIGHT, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=False)
    save_dual(canvas, svg, "flyer-01-something-new-is-coming")


def make_flyer_02():
    # Flyer 02: Built for the business behind the fashion (Light Mode, Photo-led)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="FASHION OS")
    draw = ImageDraw.Draw(canvas)
    
    head_x = MARGIN_X
    head_y = 196
    draw.text((head_x, head_y), "Built for the", font=get_font("SpaceGrotesk-Bold.ttf", 78, weight=700), fill=INK)
    draw.text((head_x, head_y + 92), "business", font=get_font("InstrumentSerif-Italic.ttf", 106), fill=IRIS)
    draw.text((head_x + 370, head_y + 98), "behind the", font=get_font("SpaceGrotesk-Bold.ttf", 78, weight=700), fill=INK)
    draw.text((head_x, head_y + 192), "fashion.", font=get_font("SpaceGrotesk-Bold.ttf", 78, weight=700), fill=INK)
    draw.rounded_rectangle([head_x, head_y + 294, head_x + 90, head_y + 300], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Built for the", head_x, head_y, font_size=78, font_weight="700", fill=HEX_INK)
    svg.add_text("business", head_x, head_y + 92, font_family="'Instrument Serif', serif", font_size=106, font_style="italic", fill=HEX_IRIS)
    svg.add_text("behind the", head_x + 370, head_y + 98, font_size=78, font_weight="700", fill=HEX_INK)
    svg.add_text("fashion.", head_x, head_y + 192, font_size=78, font_weight="700", fill=HEX_INK)
    svg.add_rect(head_x, head_y + 294, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    # Place sharp cutout portrait (torso/waist crop) strictly on right (NO overlap with text)
    cutout_path = NOBG_DIR / "fashion_designer_portrait_nobg.png"
    if cutout_path.exists():
        cutout = Image.open(cutout_path).convert("RGBA")
        cw, ch = cutout.size
        cutout_torso = cutout.crop((int(cw * 0.12), 0, int(cw * 0.88), int(ch * 0.62)))
        tw, th = cutout_torso.size
        target_h = 560
        target_w = int(tw * (target_h / th))
        cutout_res = cutout_torso.resize((target_w, target_h), Image.Resampling.LANCZOS)
        img_x = WIDTH - MARGIN_X - target_w + 10
        img_y = 940 - target_h
        canvas.paste(cutout_res, (img_x, img_y), cutout_res)
        
        # Save temp cropped cutout for SVG
        tmp_cutout = OUTPUT_DIR / ".tmp_cutout_f02.png"
        cutout_res.save(tmp_cutout)
        svg.add_image_base64(tmp_cutout, img_x, img_y, target_w, target_h)
        try:
            tmp_cutout.unlink()
        except Exception:
            pass
            
    # Left Column: Checkmark Pills (strictly bounded, width 400px)
    pills_y = 520
    pills = ["For fashion designers", "For fashion brands", "For growing studios"]
    for idx, label in enumerate(pills):
        py = pills_y + idx * 72
        draw.rounded_rectangle([head_x, py, head_x + 390, py + 56], radius=28, fill=WHITE, outline=BORDER_LIGHT, width=2)
        draw_check_disc(draw, head_x + 28, py + 28, r=14, bg=IRIS, check_color=WHITE)
        draw.text((head_x + 56, py + 15), label, font=get_font("SpaceGrotesk-Bold.ttf", 20, weight=700), fill=INK)
        
        svg.add_rect(head_x, py, 390, 56, rx=28, ry=28, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
        svg.add_check_disc(head_x + 28, py + 28, r=14, bg=HEX_IRIS, check_color=HEX_WHITE)
        svg.add_text(label, head_x + 56, py + 15, font_size=20, font_weight="700", fill=HEX_INK)
        
    sub_y = pills_y + 246
    draw_wrapped_text(draw, "A platform that understands how your fashion atelier really works.",
                      get_font("SpaceGrotesk-Bold.ttf", 25, weight=700), INK, head_x, sub_y, max_width=400, line_spacing=8)
    svg.add_wrapped_text("A platform that understands how your fashion atelier really works.",
                         head_x, sub_y, 400, font_size=25, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    card_x = MARGIN_X
    card_y = 940
    card_w = CONTENT_W
    card_h = 160
    draw.rounded_rectangle([card_x, card_y, card_x + card_w, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    draw.text((card_x + 36, card_y + 28), "ATELIER OPERATIONS · CONNECTED", font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=TERRACOTTA)
    draw_wrapped_text(draw, "Orders, measurements, clients and production stages brought together into one calm, modern workspace.",
                      get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), INK, card_x + 36, card_y + 64, max_width=card_w - 72, line_spacing=8)
    
    svg.add_rect(card_x, card_y, card_w, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    svg.add_text("ATELIER OPERATIONS · CONNECTED", card_x + 36, card_y + 28, font_size=15, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_wrapped_text("Orders, measurements, clients and production stages brought together into one calm, modern workspace.",
                         card_x + 36, card_y + 64, card_w - 72, font_size=24, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=False, left_text="Something exciting is on the way.")
    save_dual(canvas, svg, "flyer-02-business-behind-the-fashion")


def make_flyer_03():
    # Flyer 03: A new chapter for fashion businesses (Dark Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="BRAND CAMPAIGN")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 210
    draw.text((MARGIN_X, top_y), "A new", font=get_font("SpaceGrotesk-Bold.ttf", 84, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 260, top_y - 6), "chapter", font=get_font("InstrumentSerif-Italic.ttf", 108), fill=MINT)
    draw.text((MARGIN_X, top_y + 94), "for fashion", font=get_font("SpaceGrotesk-Bold.ttf", 84, weight=700), fill=PAPER)
    draw.text((MARGIN_X, top_y + 188), "businesses.", font=get_font("SpaceGrotesk-Bold.ttf", 84, weight=700), fill=PAPER)
    draw.rounded_rectangle([MARGIN_X, top_y + 294, MARGIN_X + 90, top_y + 300], radius=3, fill=TERRACOTTA)
    
    svg.add_text("A new", MARGIN_X, top_y, font_size=84, font_weight="700", fill=HEX_PAPER)
    svg.add_text("chapter", MARGIN_X + 260, top_y - 6, font_family="'Instrument Serif', serif", font_size=108, font_style="italic", fill=HEX_MINT)
    svg.add_text("for fashion", MARGIN_X, top_y + 94, font_size=84, font_weight="700", fill=HEX_PAPER)
    svg.add_text("businesses.", MARGIN_X, top_y + 188, font_size=84, font_weight="700", fill=HEX_PAPER)
    svg.add_rect(MARGIN_X, top_y + 294, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    pillars = [
        ("01", "LESS CHAOS.", "Stop scrambling across WhatsApp chats, receipts, and misplaced measuring books."),
        ("02", "MORE STRUCTURE.", "Centralize your orders, track production stages, and align your team effortlessly."),
        ("03", "A BETTER WAY.", "Run your fashion business with the precision and calm of a luxury atelier.")
    ]
    start_y = top_y + 330
    for idx, (num, heading, desc) in enumerate(pillars):
        cy = start_y + idx * 160
        draw.rounded_rectangle([MARGIN_X, cy, MARGIN_X + CONTENT_W, cy + 136], radius=20, fill=INK_CARD, outline=BORDER_DARK, width=1)
        draw.rounded_rectangle([MARGIN_X + 28, cy + 28, MARGIN_X + 88, cy + 88], radius=14, fill=IRIS)
        draw.text((MARGIN_X + 42, cy + 42), num, font=get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), fill=WHITE)
        draw.text((MARGIN_X + 112, cy + 28), heading, font=get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), fill=PAPER)
        draw_wrapped_text(draw, desc, get_font("SpaceGrotesk-Regular.ttf", 20, weight=500), SLATE_DARK, MARGIN_X + 112, cy + 66, max_width=CONTENT_W - 144, line_spacing=6)
        
        svg.add_rect(MARGIN_X, cy, CONTENT_W, 136, rx=20, ry=20, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
        svg.add_rect(MARGIN_X + 28, cy + 28, 60, 60, rx=14, ry=14, fill=HEX_IRIS)
        svg.add_text(num, MARGIN_X + 42, cy + 42, font_size=24, font_weight="700", fill=HEX_WHITE)
        svg.add_text(heading, MARGIN_X + 112, cy + 28, font_size=26, font_weight="700", fill=HEX_PAPER)
        svg.add_wrapped_text(desc, MARGIN_X + 112, cy + 66, CONTENT_W - 144, font_size=20, font_weight="500", fill=HEX_SLATE_DARK, line_spacing=6)
        
    draw_footer(canvas, svg, is_dark=True)
    save_dual(canvas, svg, "flyer-03-a-new-chapter")


def make_flyer_04():
    # Flyer 04: The countdown begins (Light Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="COUNTDOWN")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 210
    draw.text((MARGIN_X, top_y), "The", font=get_font("SpaceGrotesk-Bold.ttf", 80, weight=700), fill=INK)
    draw.text((MARGIN_X + 160, top_y - 6), "countdown", font=get_font("InstrumentSerif-Italic.ttf", 104), fill=IRIS)
    draw.text((MARGIN_X, top_y + 94), "begins.", font=get_font("SpaceGrotesk-Bold.ttf", 80, weight=700), fill=INK)
    draw.rounded_rectangle([MARGIN_X, top_y + 196, MARGIN_X + 90, top_y + 202], radius=3, fill=TERRACOTTA)
    
    svg.add_text("The", MARGIN_X, top_y, font_size=80, font_weight="700", fill=HEX_INK)
    svg.add_text("countdown", MARGIN_X + 160, top_y - 6, font_family="'Instrument Serif', serif", font_size=104, font_style="italic", fill=HEX_IRIS)
    svg.add_text("begins.", MARGIN_X, top_y + 94, font_size=80, font_weight="700", fill=HEX_INK)
    svg.add_rect(MARGIN_X, top_y + 196, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    card_y = top_y + 230
    card_h = 540
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    
    cx, cy = WIDTH // 2, card_y + 230
    for r in [180, 130, 85]:
        draw.ellipse([cx - r, cy - r, cx + r, cy + r], outline=BORDER_LIGHT, width=2)
        svg.add_circle(cx, cy, r, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    draw.ellipse([cx - 60, cy - 60, cx + 60, cy + 60], fill=IRIS_LIGHT, outline=IRIS, width=2)
    draw.text((cx - 42, cy - 16), "SOON", font=get_font("SpaceGrotesk-Bold.ttf", 30, weight=700), fill=IRIS)
    svg.add_circle(cx, cy, 60, fill=HEX_IRIS_LIGHT, stroke=HEX_IRIS, stroke_width=2)
    svg.add_text("SOON", cx - 42, cy - 16, font_size=30, font_weight="700", fill=HEX_IRIS)
    
    draw.text((MARGIN_X + 44, card_y + 44), "STATUS: FINAL PRE-RELEASE POLISH", font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=TERRACOTTA)
    svg.add_text("STATUS: FINAL PRE-RELEASE POLISH", MARGIN_X + 44, card_y + 44, font_size=16, font_weight="700", fill=HEX_TERRACOTTA)
    
    msg = "A smarter way to manage your fashion business is almost here. Stay connected."
    draw_wrapped_text(draw, msg, get_font("SpaceGrotesk-Bold.ttf", 28, weight=700), INK, MARGIN_X + 44, card_y + 440, max_width=CONTENT_W - 88, line_spacing=8)
    svg.add_wrapped_text(msg, MARGIN_X + 44, card_y + 440, CONTENT_W - 88, font_size=28, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    bot_y = card_y + card_h + 30
    draw.rounded_rectangle([MARGIN_X, bot_y, MARGIN_X + CONTENT_W, bot_y + 90], radius=18, fill=WHITE, outline=BORDER_LIGHT, width=1)
    draw.text((MARGIN_X + 36, bot_y + 32), "Stay connected. Something good is coming.", font=get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), fill=IRIS)
    svg.add_rect(MARGIN_X, bot_y, CONTENT_W, 90, rx=18, ry=18, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=1)
    svg.add_text("Stay connected. Something good is coming.", MARGIN_X + 36, bot_y + 32, font_size=24, font_weight="700", fill=HEX_IRIS)
    
    draw_footer(canvas, svg, is_dark=False)
    save_dual(canvas, svg, "flyer-04-the-countdown-begins")


def make_flyer_05():
    # Flyer 05: Behind every beautiful design (Dark Mode, Luxury Atelier Photo)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="STUDIO REALITY")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Behind every", font=get_font("SpaceGrotesk-Bold.ttf", 62, weight=700), fill=PAPER)
    draw.text((MARGIN_X, top_y + 70), "beautiful", font=get_font("InstrumentSerif-Italic.ttf", 84), fill=MINT)
    draw.text((MARGIN_X + 310, top_y + 76), "design", font=get_font("SpaceGrotesk-Bold.ttf", 62, weight=700), fill=PAPER)
    draw.text((MARGIN_X, top_y + 150), "is a business to manage.", font=get_font("SpaceGrotesk-Bold.ttf", 52, weight=700), fill=PAPER)
    draw.rounded_rectangle([MARGIN_X, top_y + 224, MARGIN_X + 90, top_y + 230], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Behind every", MARGIN_X, top_y, font_size=62, font_weight="700", fill=HEX_PAPER)
    svg.add_text("beautiful", MARGIN_X, top_y + 70, font_family="'Instrument Serif', serif", font_size=84, font_style="italic", fill=HEX_MINT)
    svg.add_text("design", MARGIN_X + 310, top_y + 76, font_size=62, font_weight="700", fill=HEX_PAPER)
    svg.add_text("is a business to manage.", MARGIN_X, top_y + 150, font_size=52, font_weight="700", fill=HEX_PAPER)
    svg.add_rect(MARGIN_X, top_y + 224, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    card_y = top_y + 250
    card_h = 490
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    fit_and_paste_image(canvas, svg, "designer_draping_mannequin.jpg", (MARGIN_X + 10, card_y + 10, CONTENT_W - 20, card_h - 20), radius=18)
    
    bot_y = card_y + card_h + 30
    draw.rounded_rectangle([MARGIN_X, bot_y, MARGIN_X + CONTENT_W, bot_y + 160], radius=20, fill=INK_CARD, outline=BORDER_DARK, width=1)
    draw.text((MARGIN_X + 36, bot_y + 30), "Customers  ·  Orders  ·  Measurements  ·  Production  ·  Payments", font=get_font("SpaceGrotesk-Bold.ttf", 22, weight=700), fill=TERRACOTTA)
    draw_wrapped_text(draw, "Running a fashion business involves so much more than creating beautiful outfits. There should be a smarter way.",
                      get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), PAPER, MARGIN_X + 36, bot_y + 70, max_width=CONTENT_W - 72, line_spacing=8)
    
    svg.add_rect(MARGIN_X, bot_y, CONTENT_W, 160, rx=20, ry=20, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    svg.add_text("Customers  ·  Orders  ·  Measurements  ·  Production  ·  Payments", MARGIN_X + 36, bot_y + 30, font_size=22, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_wrapped_text("Running a fashion business involves so much more than creating beautiful outfits. There should be a smarter way.",
                         MARGIN_X + 36, bot_y + 70, CONTENT_W - 72, font_size=24, font_weight="700", fill=HEX_PAPER, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=True, left_text="There should be a smarter way.")
    save_dual(canvas, svg, "flyer-05-business-behind-the-designs")


def make_flyer_06():
    # Flyer 06: Too much to keep track of? (Light Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="PROBLEM AWARENESS")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 200
    draw.text((MARGIN_X, top_y), "Too much to", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.text((MARGIN_X, top_y + 86), "keep track", font=get_font("InstrumentSerif-Italic.ttf", 98), fill=IRIS)
    draw.text((MARGIN_X + 410, top_y + 94), "of?", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.rounded_rectangle([MARGIN_X, top_y + 196, MARGIN_X + 90, top_y + 202], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Too much to", MARGIN_X, top_y, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_text("keep track", MARGIN_X, top_y + 86, font_family="'Instrument Serif', serif", font_size=98, font_style="italic", fill=HEX_IRIS)
    svg.add_text("of?", MARGIN_X + 410, top_y + 94, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_rect(MARGIN_X, top_y + 196, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    cards = [
        ("ORDERS IN ONE PLACE", "Dozens of open receipts scattered across notebooks.", TERRACOTTA, HEX_TERRACOTTA),
        ("CUSTOMER DETAILS SOMEWHERE ELSE", "Lost phone numbers, delivery addresses, and preferences.", IRIS, HEX_IRIS),
        ("MEASUREMENTS IN NOTEBOOKS", "Dog-eared measurement jotters you can never find quickly.", TERRACOTTA, HEX_TERRACOTTA),
        ("PAYMENTS IN YOUR MESSAGES", "Hunting through WhatsApp and bank alerts to confirm deposits.", IRIS, HEX_IRIS),
    ]
    start_y = top_y + 220
    for idx, (title, desc, accent, hex_acc) in enumerate(cards):
        cy = start_y + idx * 126
        draw.rounded_rectangle([MARGIN_X, cy, MARGIN_X + CONTENT_W, cy + 108], radius=18, fill=WHITE, outline=BORDER_LIGHT, width=2)
        draw.ellipse([MARGIN_X + 28, cy + 34, MARGIN_X + 46, cy + 52], fill=accent)
        draw.text((MARGIN_X + 64, cy + 22), title, font=get_font("SpaceGrotesk-Bold.ttf", 22, weight=700), fill=INK)
        draw.text((MARGIN_X + 64, cy + 58), desc, font=get_font("SpaceGrotesk-Regular.ttf", 19, weight=500), fill=SLATE_LIGHT)
        
        svg.add_rect(MARGIN_X, cy, CONTENT_W, 108, rx=18, ry=18, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
        svg.add_circle(MARGIN_X + 37, cy + 43, 9, fill=hex_acc)
        svg.add_text(title, MARGIN_X + 64, cy + 22, font_size=22, font_weight="700", fill=HEX_INK)
        svg.add_text(desc, MARGIN_X + 64, cy + 58, font_size=19, font_weight="500", fill=HEX_SLATE_LIGHT)
        
    bot_y = start_y + 4 * 126 + 18
    draw.rounded_rectangle([MARGIN_X, bot_y, MARGIN_X + CONTENT_W, bot_y + 84], radius=18, fill=IRIS_LIGHT, outline=IRIS_BORDER, width=1)
    draw.text((MARGIN_X + 36, bot_y + 26), "Sound familiar? It's time for a better way.", font=get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), fill=IRIS)
    svg.add_rect(MARGIN_X, bot_y, CONTENT_W, 84, rx=18, ry=18, fill=HEX_IRIS_LIGHT, stroke=HEX_IRIS_BORDER, stroke_width=1)
    svg.add_text("Sound familiar? It's time for a better way.", MARGIN_X + 36, bot_y + 26, font_size=26, font_weight="700", fill=HEX_IRIS)
    
    draw_footer(canvas, svg, is_dark=False, left_text="It's time for a better way.")
    save_dual(canvas, svg, "flyer-06-too-much-to-keep-track-of")


def make_flyer_07():
    # Flyer 07: Your talent deserves better systems (Dark Mode, Cutout Photo)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="EMPOWERING ATELIERS")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Your", font=get_font("SpaceGrotesk-Bold.ttf", 68, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 170, top_y - 6), "talent", font=get_font("InstrumentSerif-Italic.ttf", 92), fill=MINT)
    draw.text((MARGIN_X + 380, top_y), "deserves", font=get_font("SpaceGrotesk-Bold.ttf", 68, weight=700), fill=PAPER)
    draw.text((MARGIN_X, top_y + 86), "better systems.", font=get_font("SpaceGrotesk-Bold.ttf", 68, weight=700), fill=PAPER)
    draw.rounded_rectangle([MARGIN_X, top_y + 180, MARGIN_X + 90, top_y + 186], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Your", MARGIN_X, top_y, font_size=68, font_weight="700", fill=HEX_PAPER)
    svg.add_text("talent", MARGIN_X + 170, top_y - 6, font_family="'Instrument Serif', serif", font_size=92, font_style="italic", fill=HEX_MINT)
    svg.add_text("deserves", MARGIN_X + 380, top_y, font_size=68, font_weight="700", fill=HEX_PAPER)
    svg.add_text("better systems.", MARGIN_X, top_y + 86, font_size=68, font_weight="700", fill=HEX_PAPER)
    svg.add_rect(MARGIN_X, top_y + 180, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    # Place sharp cutout portrait on right (stylish African male tailor with yellow tape measure)
    cutout_path = NOBG_DIR / "tailor_portrait_shrug_nobg.png"
    if cutout_path.exists():
        cutout = Image.open(cutout_path).convert("RGBA")
        cw, ch = cutout.size
        cutout_torso = cutout.crop((int(cw * 0.12), 0, int(cw * 0.88), int(ch * 0.62)))
        tw, th = cutout_torso.size
        target_h = 540
        target_w = int(tw * (target_h / th))
        cutout_res = cutout_torso.resize((target_w, target_h), Image.Resampling.LANCZOS)
        img_x = WIDTH - MARGIN_X - target_w + 10
        img_y = 940 - target_h
        canvas.paste(cutout_res, (img_x, img_y), cutout_res)
        
        tmp_cutout = OUTPUT_DIR / ".tmp_cutout_f07.png"
        cutout_res.save(tmp_cutout)
        svg.add_image_base64(tmp_cutout, img_x, img_y, target_w, target_h)
        try:
            tmp_cutout.unlink()
        except Exception:
            pass
            
    pills = ["Put creativity into designs", "Put structure into business", "Scale with confidence"]
    py = 420
    for p_text in pills:
        draw.rounded_rectangle([MARGIN_X, py, MARGIN_X + 410, py + 64], radius=32, fill=INK_CARD, outline=BORDER_DARK, width=1)
        draw_check_disc(draw, MARGIN_X + 34, py + 32, r=15, bg=MINT, check_color=INK)
        draw.text((MARGIN_X + 68, py + 18), p_text, font=get_font("SpaceGrotesk-Bold.ttf", 22, weight=700), fill=PAPER)
        
        svg.add_rect(MARGIN_X, py, 410, 64, rx=32, ry=32, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
        svg.add_check_disc(MARGIN_X + 34, py + 32, r=15, bg=HEX_MINT, check_color=HEX_INK)
        svg.add_text(p_text, MARGIN_X + 68, py + 18, font_size=22, font_weight="700", fill=HEX_PAPER)
        py += 84
        
    card_y = 940
    card_h = 160
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    draw.text((MARGIN_X + 36, card_y + 28), "ELEVATE YOUR FASHION BUSINESS", font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=TERRACOTTA)
    draw_wrapped_text(draw, "You put passion and creativity into your designs. Put calm, intelligent structure into your business too.",
                      get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), PAPER, MARGIN_X + 36, card_y + 64, max_width=CONTENT_W - 72, line_spacing=8)
    
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    svg.add_text("ELEVATE YOUR FASHION BUSINESS", MARGIN_X + 36, card_y + 28, font_size=16, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_wrapped_text("You put passion and creativity into your designs. Put calm, intelligent structure into your business too.",
                         MARGIN_X + 36, card_y + 64, CONTENT_W - 72, font_size=24, font_weight="700", fill=HEX_PAPER, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=True, left_text="Something better is coming.")
    save_dual(canvas, svg, "flyer-07-your-talent-deserves-better-systems")


def make_flyer_08():
    # Flyer 08: Growing pains (Light Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="BUSINESS GROWTH")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 200
    draw.text((MARGIN_X, top_y), "Growing without", font=get_font("SpaceGrotesk-Bold.ttf", 52, weight=700), fill=INK)
    draw.text((MARGIN_X + 430, top_y - 6), "the chaos.", font=get_font("InstrumentSerif-Italic.ttf", 74), fill=IRIS)
    draw.text((MARGIN_X, top_y + 78), "Scaling shouldn't mean more stress.", font=get_font("SpaceGrotesk-Bold.ttf", 46, weight=700), fill=TERRACOTTA)
    draw.rounded_rectangle([MARGIN_X, top_y + 154, MARGIN_X + 90, top_y + 160], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Growing without", MARGIN_X, top_y, font_size=52, font_weight="700", fill=HEX_INK)
    svg.add_text("the chaos.", MARGIN_X + 430, top_y - 6, font_family="'Instrument Serif', serif", font_size=74, font_style="italic", fill=HEX_IRIS)
    svg.add_text("Scaling shouldn't mean more stress.", MARGIN_X, top_y + 78, font_size=46, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_rect(MARGIN_X, top_y + 154, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    chart_y = top_y + 200
    cw = (CONTENT_W - 40) // 3
    steps = [
        ("STAGE 01", "MORE\nCUSTOMERS", 300, WHITE, HEX_WHITE),
        ("STAGE 02", "MORE\nORDERS", 400, IRIS_LIGHT, HEX_IRIS_LIGHT),
        ("STAGE 03", "MORE\nRESULTS", 500, WHITE, HEX_WHITE),
    ]
    for i, (st, label, h, bg, hex_bg) in enumerate(steps):
        cx = MARGIN_X + i * (cw + 20)
        cy = chart_y + (520 - h)
        draw.rounded_rectangle([cx, cy, cx + cw, chart_y + 520], radius=20, fill=bg, outline=BORDER_LIGHT, width=2)
        draw.text((cx + 24, cy + 28), st, font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=IRIS)
        lines = label.split("\n")
        draw.text((cx + 24, cy + 64), lines[0], font=get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), fill=INK)
        draw.text((cx + 24, cy + 98), lines[1], font=get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), fill=INK)
        
        svg.add_rect(cx, cy, cw, chart_y + 520 - cy, rx=20, ry=20, fill=hex_bg, stroke=HEX_BORDER_LIGHT, stroke_width=2)
        svg.add_text(st, cx + 24, cy + 28, font_size=16, font_weight="700", fill=HEX_IRIS)
        svg.add_text(lines[0], cx + 24, cy + 64, font_size=26, font_weight="700", fill=HEX_INK)
        svg.add_text(lines[1], cx + 24, cy + 98, font_size=26, font_weight="700", fill=HEX_INK)
        
    sup_y = chart_y + 550
    draw.text((MARGIN_X, sup_y), "Your business needs systems that grow with it.", font=get_font("SpaceGrotesk-Bold.ttf", 30, weight=700), fill=INK)
    draw.text((MARGIN_X, sup_y + 44), "Scale with structure and clarity with AtelierDesk.", font=get_font("SpaceGrotesk-Regular.ttf", 24, weight=500), fill=SLATE_LIGHT)
    
    svg.add_text("Your business needs systems that grow with it.", MARGIN_X, sup_y, font_size=30, font_weight="700", fill=HEX_INK)
    svg.add_text("Scale with structure and clarity with AtelierDesk.", MARGIN_X, sup_y + 44, font_size=24, font_weight="500", fill=HEX_SLATE_LIGHT)
    
    draw_footer(canvas, svg, is_dark=False)
    save_dual(canvas, svg, "flyer-08-growing-pains")


def make_flyer_09():
    # Flyer 09: Meet AtelierDesk (Dark Mode, Major Reveal)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="OFFICIAL REVEAL")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Meet", font=get_font("SpaceGrotesk-Bold.ttf", 84, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 220, top_y - 6), "AtelierDesk.", font=get_font("InstrumentSerif-Italic.ttf", 108), fill=MINT)
    draw_wrapped_text(draw, "The platform designed to help fashion businesses manage their operations in one organized place.",
                      get_font("SpaceGrotesk-Bold.ttf", 32, weight=700), PAPER, MARGIN_X, top_y + 104, max_width=CONTENT_W, line_spacing=10)
    
    svg.add_text("Meet", MARGIN_X, top_y, font_size=84, font_weight="700", fill=HEX_PAPER)
    svg.add_text("AtelierDesk.", MARGIN_X + 220, top_y - 6, font_family="'Instrument Serif', serif", font_size=108, font_style="italic", fill=HEX_MINT)
    svg.add_wrapped_text("The platform designed to help fashion businesses manage their operations in one organized place.",
                         MARGIN_X, top_y + 104, CONTENT_W, font_size=32, font_weight="700", fill=HEX_PAPER, line_spacing=10)
    
    card_y = top_y + 250
    card_h = 490
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    fit_and_paste_image(canvas, svg, "designer_draping_mannequin.jpg", (MARGIN_X + 10, card_y + 10, CONTENT_W - 20, card_h - 20), radius=18)
    
    bot_y = card_y + card_h + 30
    draw.rounded_rectangle([MARGIN_X, bot_y, MARGIN_X + CONTENT_W, bot_y + 160], radius=20, fill=INK_CARD, outline=BORDER_DARK, width=1)
    draw.text((MARGIN_X + 36, bot_y + 30), "MADE FOR THE PEOPLE BEHIND THE FASHION", font=get_font("SpaceGrotesk-Bold.ttf", 18, weight=700), fill=TERRACOTTA)
    draw_wrapped_text(draw, "Follow our journey as we launch the operating system modern ateliers deserve.",
                      get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), PAPER, MARGIN_X + 36, bot_y + 70, max_width=CONTENT_W - 72, line_spacing=8)
    
    svg.add_rect(MARGIN_X, bot_y, CONTENT_W, 160, rx=20, ry=20, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    svg.add_text("MADE FOR THE PEOPLE BEHIND THE FASHION", MARGIN_X + 36, bot_y + 30, font_size=18, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_wrapped_text("Follow our journey as we launch the operating system modern ateliers deserve.",
                         MARGIN_X + 36, bot_y + 70, CONTENT_W - 72, font_size=26, font_weight="700", fill=HEX_PAPER, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=True, left_text="Follow our journey as we launch.")
    save_dual(canvas, svg, "flyer-09-meet-atelierdesk")


def make_flyer_10():
    # Flyer 10: What is AtelierDesk? (Light Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="PLATFORM OVERVIEW")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "So, what is", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.text((MARGIN_X + 440, top_y - 6), "AtelierDesk?", font=get_font("InstrumentSerif-Italic.ttf", 98), fill=IRIS)
    draw.rounded_rectangle([MARGIN_X, top_y + 100, MARGIN_X + 90, top_y + 106], radius=3, fill=TERRACOTTA)
    
    svg.add_text("So, what is", MARGIN_X, top_y, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_text("AtelierDesk?", MARGIN_X + 440, top_y - 6, font_family="'Instrument Serif', serif", font_size=98, font_style="italic", fill=HEX_IRIS)
    svg.add_rect(MARGIN_X, top_y + 100, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    def_y = top_y + 130
    draw.rounded_rectangle([MARGIN_X, def_y, MARGIN_X + CONTENT_W, def_y + 140], radius=20, fill=WHITE, outline=BORDER_LIGHT, width=2)
    draw_wrapped_text(draw, "AtelierDesk is a fashion business management platform built to help you organize the important parts of running your fashion business.",
                      get_font("SpaceGrotesk-Bold.ttf", 28, weight=700), INK, MARGIN_X + 36, def_y + 30, max_width=CONTENT_W - 72, line_spacing=8)
    
    svg.add_rect(MARGIN_X, def_y, CONTENT_W, 140, rx=20, ry=20, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    svg.add_wrapped_text("AtelierDesk is a fashion business management platform built to help you organize the important parts of running your fashion business.",
                         MARGIN_X + 36, def_y + 30, CONTENT_W - 72, font_size=28, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    features = [
        ("01", "MANAGE CUSTOMERS", "Complete measurement profiles, body notes, and client order histories in one tap."),
        ("02", "TRACK PRODUCTION ORDERS", "Real-time production stages, assigned tailors, due dates, and fitting milestones."),
        ("03", "SIMPLIFY PAYMENTS", "Deposits, receipts, outstanding balances, and deliveries without the headache.")
    ]
    start_y = def_y + 160
    for idx, (num, h, sub) in enumerate(features):
        fy = start_y + idx * 136
        draw.rounded_rectangle([MARGIN_X, fy, MARGIN_X + CONTENT_W, fy + 116], radius=18, fill=WHITE, outline=BORDER_LIGHT, width=2)
        draw.rounded_rectangle([MARGIN_X + 24, fy + 24, MARGIN_X + 76, fy + 76], radius=12, fill=IRIS)
        draw.text((MARGIN_X + 36, fy + 36), num, font=get_font("SpaceGrotesk-Bold.ttf", 20, weight=700), fill=WHITE)
        draw.text((MARGIN_X + 96, fy + 24), h, font=get_font("SpaceGrotesk-Bold.ttf", 22, weight=700), fill=INK)
        draw.text((MARGIN_X + 96, fy + 60), sub, font=get_font("SpaceGrotesk-Regular.ttf", 18, weight=500), fill=SLATE_LIGHT)
        
        svg.add_rect(MARGIN_X, fy, CONTENT_W, 116, rx=18, ry=18, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
        svg.add_rect(MARGIN_X + 24, fy + 24, 52, 52, rx=12, ry=12, fill=HEX_IRIS)
        svg.add_text(num, MARGIN_X + 36, fy + 36, font_size=20, font_weight="700", fill=HEX_WHITE)
        svg.add_text(h, MARGIN_X + 96, fy + 24, font_size=22, font_weight="700", fill=HEX_INK)
        svg.add_text(sub, MARGIN_X + 96, fy + 60, font_size=18, font_weight="500", fill=HEX_SLATE_LIGHT)
        
    draw_footer(canvas, svg, is_dark=False, left_text="One platform. A more organized business.")
    save_dual(canvas, svg, "flyer-10-what-is-atelierdesk")


def make_flyer_11():
    # Flyer 11: Your fashion business, more organized (Dark Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="WORKFLOW TRANSFORMATION")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Your fashion business.", font=get_font("SpaceGrotesk-Bold.ttf", 54, weight=700), fill=PAPER)
    draw.text((MARGIN_X, top_y + 68), "More", font=get_font("SpaceGrotesk-Bold.ttf", 54, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 140, top_y + 58), "organized.", font=get_font("InstrumentSerif-Italic.ttf", 74), fill=MINT)
    
    svg.add_text("Your fashion business.", MARGIN_X, top_y, font_size=54, font_weight="700", fill=HEX_PAPER)
    svg.add_text("More", MARGIN_X, top_y + 68, font_size=54, font_weight="700", fill=HEX_PAPER)
    svg.add_text("organized.", MARGIN_X + 140, top_y + 58, font_family="'Instrument Serif', serif", font_size=74, font_style="italic", fill=HEX_MINT)
    
    box_y = top_y + 150
    box_h = 560
    col_w = (CONTENT_W - 24) // 2
    
    lx = MARGIN_X
    draw.rounded_rectangle([lx, box_y, lx + col_w, box_y + box_h], radius=20, fill=INK_CARD, outline=BORDER_DARK, width=1)
    draw.text((lx + 24, box_y + 28), "WITHOUT STITCHFLOW", font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=TERRACOTTA)
    draw.text((lx + 24, box_y + 58), "Scattered & Manual", font=get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), fill=PAPER)
    svg.add_rect(lx, box_y, col_w, box_h, rx=20, ry=20, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    svg.add_text("WITHOUT STITCHFLOW", lx + 24, box_y + 28, font_size=16, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_text("Scattered & Manual", lx + 24, box_y + 58, font_size=24, font_weight="700", fill=HEX_PAPER)
    
    old_items = ["Lost paper measurements", "Missed delivery dates", "Scattered WhatsApp chats", "Unconfirmed deposit receipts", "Production chaos"]
    for idx, item in enumerate(old_items):
        iy = box_y + 124 + idx * 80
        draw.line([(lx + 24, iy + 14), (lx + 40, iy + 14)], fill=TERRACOTTA, width=3)
        draw.text((lx + 50, iy), item, font=get_font("SpaceGrotesk-Regular.ttf", 18, weight=500), fill=SLATE_DARK)
        svg.add_line(lx + 24, iy + 14, lx + 40, iy + 14, stroke=HEX_TERRACOTTA, stroke_width=3)
        svg.add_text(item, lx + 50, iy, font_size=18, font_weight="500", fill=HEX_SLATE_DARK)
        
    rx = MARGIN_X + col_w + 24
    draw.rounded_rectangle([rx, box_y, rx + col_w, box_y + box_h], radius=20, fill=IRIS_DEEP, outline=IRIS, width=1)
    draw.text((rx + 24, box_y + 28), "WITH STITCHFLOW", font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=MINT)
    draw.text((rx + 24, box_y + 58), "Connected & Calm", font=get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), fill=WHITE)
    svg.add_rect(rx, box_y, col_w, box_h, rx=20, ry=20, fill=HEX_IRIS_DEEP, stroke=HEX_IRIS, stroke_width=1)
    svg.add_text("WITH STITCHFLOW", rx + 24, box_y + 28, font_size=16, font_weight="700", fill=HEX_MINT)
    svg.add_text("Connected & Calm", rx + 24, box_y + 58, font_size=24, font_weight="700", fill=HEX_WHITE)
    
    new_items = ["1-Click client profiles", "Real-time stage tracking", "Centralized order hub", "Accurate payment balances", "Scalable studio confidence"]
    for idx, item in enumerate(new_items):
        iy = box_y + 124 + idx * 80
        draw_check_disc(draw, rx + 32, iy + 12, r=12, bg=MINT, check_color=INK)
        draw.text((rx + 52, iy), item, font=get_font("SpaceGrotesk-Bold.ttf", 18, weight=700), fill=WHITE)
        svg.add_check_disc(rx + 32, iy + 12, r=12, bg=HEX_MINT, check_color=HEX_INK)
        svg.add_text(item, rx + 52, iy, font_size=18, font_weight="700", fill=HEX_WHITE)
        
    bot_y = box_y + box_h + 30
    draw_wrapped_text(draw, "Bring important business activities together instead of managing everything separately.",
                      get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), PAPER, MARGIN_X, bot_y, max_width=CONTENT_W, line_spacing=8)
    svg.add_wrapped_text("Bring important business activities together instead of managing everything separately.",
                         MARGIN_X, bot_y, CONTENT_W, font_size=26, font_weight="700", fill=HEX_PAPER, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=True, left_text="Discover AtelierDesk.")
    save_dual(canvas, svg, "flyer-11-your-fashion-business-organized")


def make_flyer_12():
    # Flyer 12: Not just another business tool (Light Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="INDUSTRY-SPECIFIC")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Not just another", font=get_font("SpaceGrotesk-Bold.ttf", 64, weight=700), fill=INK)
    draw.text((MARGIN_X, top_y + 74), "business", font=get_font("InstrumentSerif-Italic.ttf", 94), fill=IRIS)
    draw.text((MARGIN_X + 360, top_y + 80), "tool.", font=get_font("SpaceGrotesk-Bold.ttf", 64, weight=700), fill=INK)
    draw.rounded_rectangle([MARGIN_X, top_y + 176, MARGIN_X + 90, top_y + 182], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Not just another", MARGIN_X, top_y, font_size=64, font_weight="700", fill=HEX_INK)
    svg.add_text("business", MARGIN_X, top_y + 74, font_family="'Instrument Serif', serif", font_size=94, font_style="italic", fill=HEX_IRIS)
    svg.add_text("tool.", MARGIN_X + 360, top_y + 80, font_size=64, font_weight="700", fill=HEX_INK)
    svg.add_rect(MARGIN_X, top_y + 176, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    card_y = top_y + 196
    card_h = 510
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    fit_and_paste_image(canvas, svg, "hands_calculator_ledger_tape.jpg", (MARGIN_X + 10, card_y + 10, CONTENT_W - 20, card_h - 20), radius=18)
    
    bot_y = card_y + card_h + 30
    draw.rounded_rectangle([MARGIN_X, bot_y, MARGIN_X + CONTENT_W, bot_y + 160], radius=20, fill=WHITE, outline=BORDER_LIGHT, width=2)
    draw.text((MARGIN_X + 36, bot_y + 30), "BUILT EXCLUSIVELY FOR FASHION", font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=TERRACOTTA)
    draw_wrapped_text(draw, "A management platform created with the everyday needs of fashion businesses in mind. Because the fashion industry deserves tools that understand how it works.",
                      get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), INK, MARGIN_X + 36, bot_y + 64, max_width=CONTENT_W - 72, line_spacing=8)
    
    svg.add_rect(MARGIN_X, bot_y, CONTENT_W, 160, rx=20, ry=20, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    svg.add_text("BUILT EXCLUSIVELY FOR FASHION", MARGIN_X + 36, bot_y + 30, font_size=16, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_wrapped_text("A management platform created with the everyday needs of fashion businesses in mind. Because the fashion industry deserves tools that understand how it works.",
                         MARGIN_X + 36, bot_y + 64, CONTENT_W - 72, font_size=24, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=False)
    save_dual(canvas, svg, "flyer-12-designed-for-fashion")


def make_flyer_13():
    # Flyer 13: Everything connected (Dark Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="SYSTEM ARCHITECTURE")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Everything connected.", font=get_font("SpaceGrotesk-Bold.ttf", 54, weight=700), fill=PAPER)
    draw.text((MARGIN_X, top_y + 68), "Your business", font=get_font("SpaceGrotesk-Bold.ttf", 46, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 320, top_y + 58), "more organized.", font=get_font("InstrumentSerif-Italic.ttf", 66), fill=MINT)
    
    svg.add_text("Everything connected.", MARGIN_X, top_y, font_size=54, font_weight="700", fill=HEX_PAPER)
    svg.add_text("Your business", MARGIN_X, top_y + 68, font_size=46, font_weight="700", fill=HEX_PAPER)
    svg.add_text("more organized.", MARGIN_X + 320, top_y + 58, font_family="'Instrument Serif', serif", font_size=66, font_style="italic", fill=HEX_MINT)
    
    card_y = top_y + 150
    card_h = 560
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    
    cx, cy = WIDTH // 2, card_y + 280
    draw.ellipse([cx - 90, cy - 90, cx + 90, cy + 90], fill=IRIS_DEEP, outline=MINT, width=2)
    draw.text((cx - 68, cy - 14), "STITCHFLOW", font=get_font("SpaceGrotesk-Bold.ttf", 22, weight=700), fill=WHITE)
    svg.add_circle(cx, cy, 90, fill=HEX_IRIS_DEEP, stroke=HEX_MINT, stroke_width=2)
    svg.add_text("STITCHFLOW", cx - 68, cy - 14, font_size=22, font_weight="700", fill=HEX_WHITE)
    
    nodes = [("CUSTOMERS", cx - 260, cy - 140), ("ORDERS", cx + 260, cy - 140),
             ("MEASUREMENTS", cx - 260, cy + 140), ("PRODUCTION", cx + 260, cy + 140)]
    for label, nx, ny in nodes:
        draw.line([(cx, cy), (nx, ny)], fill=IRIS, width=2)
        nw, nh = 210, 60
        draw.rounded_rectangle([nx - nw//2, ny - nh//2, nx + nw//2, ny + nh//2], radius=16, fill=INK, outline=MINT, width=1)
        draw.text((nx - 62, ny - 10), label, font=get_font("SpaceGrotesk-Bold.ttf", 18, weight=700), fill=PAPER)
        
        svg.add_line(cx, cy, nx, ny, stroke=HEX_IRIS, stroke_width=2)
        svg.add_rect(nx - nw//2, ny - nh//2, nw, nh, rx=16, ry=16, fill=HEX_INK, stroke=HEX_MINT, stroke_width=1)
        svg.add_text(label, nx - 62, ny - 10, font_size=18, font_weight="700", fill=HEX_PAPER)
        
    bot_y = card_y + card_h + 30
    draw_wrapped_text(draw, "Manage the essential parts of your fashion business with a platform built around your actual daily workflow.",
                      get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), PAPER, MARGIN_X, bot_y, max_width=CONTENT_W, line_spacing=8)
    svg.add_wrapped_text("Manage the essential parts of your fashion business with a platform built around your actual daily workflow.",
                         MARGIN_X, bot_y, CONTENT_W, font_size=26, font_weight="700", fill=HEX_PAPER, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=True)
    save_dual(canvas, svg, "flyer-13-everything-connected")


def make_flyer_14():
    # Flyer 14: Know your customers (Light Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="CLIENT MANAGEMENT")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Know your", font=get_font("SpaceGrotesk-Bold.ttf", 64, weight=700), fill=INK)
    draw.text((MARGIN_X + 340, top_y - 6), "customers.", font=get_font("InstrumentSerif-Italic.ttf", 86), fill=IRIS)
    draw.text((MARGIN_X, top_y + 78), "Stay organized.", font=get_font("SpaceGrotesk-Bold.ttf", 64, weight=700), fill=INK)
    draw.rounded_rectangle([MARGIN_X, top_y + 172, MARGIN_X + 90, top_y + 178], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Know your", MARGIN_X, top_y, font_size=64, font_weight="700", fill=HEX_INK)
    svg.add_text("customers.", MARGIN_X + 340, top_y - 6, font_family="'Instrument Serif', serif", font_size=86, font_style="italic", fill=HEX_IRIS)
    svg.add_text("Stay organized.", MARGIN_X, top_y + 78, font_size=64, font_weight="700", fill=HEX_INK)
    svg.add_rect(MARGIN_X, top_y + 172, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    card_y = top_y + 196
    card_h = 570
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    
    draw.rounded_rectangle([MARGIN_X + 24, card_y + 24, MARGIN_X + CONTENT_W - 24, card_y + 80], radius=14, fill=IRIS_LIGHT)
    draw.text((MARGIN_X + 44, card_y + 40), "CLIENT DIRECTORY  ·  142 ACTIVE PROFILES", font=get_font("SpaceGrotesk-Bold.ttf", 18, weight=700), fill=IRIS)
    svg.add_rect(MARGIN_X + 24, card_y + 24, CONTENT_W - 48, 56, rx=14, ry=14, fill=HEX_IRIS_LIGHT)
    svg.add_text("CLIENT DIRECTORY  ·  142 ACTIVE PROFILES", MARGIN_X + 44, card_y + 40, font_size=18, font_weight="700", fill=HEX_IRIS)
    
    clients = [
        ("Amina Adeleke", "Bridal & Bespoke", "12 Measurements Saved · 4 Orders Done", "ACTIVE"),
        ("Chinedu Okafor", "Senator Suits", "Full Body Profile · 2 Orders in Production", "IN PROGRESS"),
        ("Folake Williams", "Aso-Ebi Glam", "8 Measurements Saved · Deposit Confirmed", "READY")
    ]
    for idx, (name, tag, sub, status) in enumerate(clients):
        cy = card_y + 104 + idx * 144
        draw.rounded_rectangle([MARGIN_X + 24, cy, MARGIN_X + CONTENT_W - 24, cy + 126], radius=16, fill=WHITE, outline=BORDER_LIGHT, width=2)
        draw.ellipse([MARGIN_X + 44, cy + 32, MARGIN_X + 104, cy + 92], fill=IRIS)
        draw.text((MARGIN_X + 64, cy + 46), name[0], font=get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), fill=WHITE)
        draw.text((MARGIN_X + 124, cy + 28), name, font=get_font("SpaceGrotesk-Bold.ttf", 22, weight=700), fill=INK)
        draw.text((MARGIN_X + 124, cy + 58), tag, font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=TERRACOTTA)
        draw.text((MARGIN_X + 124, cy + 86), sub, font=get_font("SpaceGrotesk-Regular.ttf", 16, weight=500), fill=SLATE_LIGHT)
        
        draw.rounded_rectangle([MARGIN_X + CONTENT_W - 170, cy + 44, MARGIN_X + CONTENT_W - 48, cy + 82], radius=19, fill=IRIS_LIGHT)
        draw.text((MARGIN_X + CONTENT_W - 146, cy + 52), status, font=get_font("SpaceGrotesk-Bold.ttf", 14, weight=700), fill=IRIS)
        
        svg.add_rect(MARGIN_X + 24, cy, CONTENT_W - 48, 126, rx=16, ry=16, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
        svg.add_circle(MARGIN_X + 74, cy + 62, 30, fill=HEX_IRIS)
        svg.add_text(name[0], MARGIN_X + 64, cy + 46, font_size=26, font_weight="700", fill=HEX_WHITE)
        svg.add_text(name, MARGIN_X + 124, cy + 28, font_size=22, font_weight="700", fill=HEX_INK)
        svg.add_text(tag, MARGIN_X + 124, cy + 58, font_size=16, font_weight="700", fill=HEX_TERRACOTTA)
        svg.add_text(sub, MARGIN_X + 124, cy + 86, font_size=16, font_weight="500", fill=HEX_SLATE_LIGHT)
        svg.add_rect(MARGIN_X + CONTENT_W - 170, cy + 44, 122, 38, rx=19, ry=19, fill=HEX_IRIS_LIGHT)
        svg.add_text(status, MARGIN_X + CONTENT_W - 146, cy + 52, font_size=14, font_weight="700", fill=HEX_IRIS)
        
    bot_y = card_y + card_h + 30
    draw_wrapped_text(draw, "Keep customer information organized and make it easier to manage your fashion business relationships.",
                      get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), INK, MARGIN_X, bot_y, max_width=CONTENT_W, line_spacing=8)
    svg.add_wrapped_text("Keep customer information organized and make it easier to manage your fashion business relationships.",
                         MARGIN_X, bot_y, CONTENT_W, font_size=26, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=False)
    save_dual(canvas, svg, "flyer-14-your-customers-organized")


def make_flyer_15():
    # Flyer 15: Orders under control (Dark Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="ORDER PIPELINE")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Orders under", font=get_font("SpaceGrotesk-Bold.ttf", 64, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 440, top_y - 6), "control.", font=get_font("InstrumentSerif-Italic.ttf", 86), fill=MINT)
    draw.text((MARGIN_X, top_y + 78), "Track every garment with clarity.", font=get_font("SpaceGrotesk-Bold.ttf", 46, weight=700), fill=PAPER)
    draw.rounded_rectangle([MARGIN_X, top_y + 154, MARGIN_X + 90, top_y + 160], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Orders under", MARGIN_X, top_y, font_size=64, font_weight="700", fill=HEX_PAPER)
    svg.add_text("control.", MARGIN_X + 440, top_y - 6, font_family="'Instrument Serif', serif", font_size=86, font_style="italic", fill=HEX_MINT)
    svg.add_text("Track every garment with clarity.", MARGIN_X, top_y + 78, font_size=46, font_weight="700", fill=HEX_PAPER)
    svg.add_rect(MARGIN_X, top_y + 154, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    card_y = top_y + 180
    card_h = 570
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    
    orders = [
        ("ORD #1084", "2-Piece Cashmere Agbada", "Pattern Drafted → In Sewing", "Due: Friday", MINT, HEX_MINT),
        ("ORD #1085", "Embroidered Silk Dinner Gown", "Fabric Sourced → Cutting", "Due: In 4 Days", TERRACOTTA, HEX_TERRACOTTA),
        ("ORD #1086", "Bespoke 3-Piece Tuxedo", "Fitting Done → Final Pressing", "Due: Tomorrow", MINT, HEX_MINT)
    ]
    for idx, (oid, garment, stage, due, color, hex_c) in enumerate(orders):
        cy = card_y + 36 + idx * 170
        draw.rounded_rectangle([MARGIN_X + 24, cy, MARGIN_X + CONTENT_W - 24, cy + 144], radius=18, fill=INK, outline=BORDER_DARK, width=1)
        draw.text((MARGIN_X + 44, cy + 24), oid, font=get_font("SpaceGrotesk-Bold.ttf", 18, weight=700), fill=color)
        draw.text((MARGIN_X + 44, cy + 56), garment, font=get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), fill=PAPER)
        draw.text((MARGIN_X + 44, cy + 96), stage, font=get_font("SpaceGrotesk-Regular.ttf", 19, weight=500), fill=SLATE_DARK)
        draw.rounded_rectangle([MARGIN_X + CONTENT_W - 220, cy + 48, MARGIN_X + CONTENT_W - 48, cy + 92], radius=16, fill=INK_CARD)
        draw.text((MARGIN_X + CONTENT_W - 198, cy + 58), due, font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=PAPER)
        
        svg.add_rect(MARGIN_X + 24, cy, CONTENT_W - 48, 144, rx=18, ry=18, fill=HEX_INK, stroke=HEX_BORDER_DARK, stroke_width=1)
        svg.add_text(oid, MARGIN_X + 44, cy + 24, font_size=18, font_weight="700", fill=hex_c)
        svg.add_text(garment, MARGIN_X + 44, cy + 56, font_size=26, font_weight="700", fill=HEX_PAPER)
        svg.add_text(stage, MARGIN_X + 44, cy + 96, font_size=19, font_weight="500", fill=HEX_SLATE_DARK)
        svg.add_rect(MARGIN_X + CONTENT_W - 220, cy + 48, 172, 44, rx=16, ry=16, fill=HEX_INK_CARD)
        svg.add_text(due, MARGIN_X + CONTENT_W - 198, cy + 58, font_size=16, font_weight="700", fill=HEX_PAPER)
        
    bot_y = card_y + card_h + 30
    draw_wrapped_text(draw, "Stay organized with a clearer way to manage customer orders and keep track of your team's work.",
                      get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), PAPER, MARGIN_X, bot_y, max_width=CONTENT_W, line_spacing=8)
    svg.add_wrapped_text("Stay organized with a clearer way to manage customer orders and keep track of your team's work.",
                         MARGIN_X, bot_y, CONTENT_W, font_size=26, font_weight="700", fill=HEX_PAPER, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=True)
    save_dual(canvas, svg, "flyer-15-orders-under-control")


def make_flyer_16():
    # Flyer 16: You're building a business (Light Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="ENTREPRENEUR MINDSET")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "You're building a", font=get_font("SpaceGrotesk-Bold.ttf", 54, weight=700), fill=INK)
    draw.text((MARGIN_X + 470, top_y - 6), "business.", font=get_font("InstrumentSerif-Italic.ttf", 78), fill=IRIS)
    draw.text((MARGIN_X, top_y + 76), "Not just making clothes.", font=get_font("SpaceGrotesk-Bold.ttf", 54, weight=700), fill=INK)
    draw.rounded_rectangle([MARGIN_X, top_y + 168, MARGIN_X + 90, top_y + 174], radius=3, fill=TERRACOTTA)
    
    svg.add_text("You're building a", MARGIN_X, top_y, font_size=54, font_weight="700", fill=HEX_INK)
    svg.add_text("business.", MARGIN_X + 470, top_y - 6, font_family="'Instrument Serif', serif", font_size=78, font_style="italic", fill=HEX_IRIS)
    svg.add_text("Not just making clothes.", MARGIN_X, top_y + 76, font_size=54, font_weight="700", fill=HEX_INK)
    svg.add_rect(MARGIN_X, top_y + 168, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    card_y = top_y + 196
    card_h = 510
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    fit_and_paste_image(canvas, svg, "hands_calculator_ledger_tape.jpg", (MARGIN_X + 10, card_y + 10, CONTENT_W - 20, card_h - 20), radius=18)
    
    bot_y = card_y + card_h + 30
    draw.rounded_rectangle([MARGIN_X, bot_y, MARGIN_X + CONTENT_W, bot_y + 170], radius=20, fill=WHITE, outline=BORDER_LIGHT, width=2)
    draw.text((MARGIN_X + 36, bot_y + 30), "STRUCTURE YOUR SUCCESS", font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=TERRACOTTA)
    draw_wrapped_text(draw, "Your creativity matters. But so do the systems, customers, orders and operations behind your brand. Give your business the structure it deserves.",
                      get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), INK, MARGIN_X + 36, bot_y + 64, max_width=CONTENT_W - 72, line_spacing=8)
    
    svg.add_rect(MARGIN_X, bot_y, CONTENT_W, 170, rx=20, ry=20, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    svg.add_text("STRUCTURE YOUR SUCCESS", MARGIN_X + 36, bot_y + 30, font_size=16, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_wrapped_text("Your creativity matters. But so do the systems, customers, orders and operations behind your brand. Give your business the structure it deserves.",
                         MARGIN_X + 36, bot_y + 64, CONTENT_W - 72, font_size=24, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=False)
    save_dual(canvas, svg, "flyer-16-beyond-the-sewing-machine")


def make_flyer_17():
    # Flyer 17: Built for different sizes (Dark Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="STAGE-READY PLATFORM")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Whatever your fashion business looks like,", font=get_font("SpaceGrotesk-Bold.ttf", 46, weight=700), fill=PAPER)
    draw.text((MARGIN_X, top_y + 58), "there's", font=get_font("SpaceGrotesk-Bold.ttf", 46, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 160, top_y + 48), "room to grow.", font=get_font("InstrumentSerif-Italic.ttf", 66), fill=MINT)
    
    svg.add_text("Whatever your fashion business looks like,", MARGIN_X, top_y, font_size=46, font_weight="700", fill=HEX_PAPER)
    svg.add_text("there's", MARGIN_X, top_y + 58, font_size=46, font_weight="700", fill=HEX_PAPER)
    svg.add_text("room to grow.", MARGIN_X + 160, top_y + 48, font_family="'Instrument Serif', serif", font_size=66, font_style="italic", fill=HEX_MINT)
    
    card_y = top_y + 140
    card_h = 580
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    
    col_w = (CONTENT_W - 48) // 3
    tiers = [
        ("SOLO DESIGNER", "Running your business alone?", "tailor_portrait_shrug.jpg"),
        ("GROWING ATELIER", "Managing a team of tailors?", "luxury_fashion_atelier.jpg"),
        ("FASHION BRAND", "Building an expandable label?", "designer_draping_mannequin.jpg")
    ]
    for idx, (tier, q, img_name) in enumerate(tiers):
        col_x = MARGIN_X + 16 + idx * (col_w + 8)
        draw.rounded_rectangle([col_x, card_y + 16, col_x + col_w, card_y + card_h - 16], radius=16, fill=INK, outline=BORDER_DARK, width=1)
        fit_and_paste_image(canvas, svg, img_name, (col_x + 8, card_y + 24, col_w - 16, 320), radius=12)
        draw.text((col_x + 16, card_y + 364), tier, font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=MINT)
        draw.text((col_x + 16, card_y + 400), q, font=get_font("SpaceGrotesk-Bold.ttf", 20, weight=700), fill=PAPER)
        
        svg.add_rect(col_x, card_y + 16, col_w, card_h - 32, rx=16, ry=16, fill=HEX_INK, stroke=HEX_BORDER_DARK, stroke_width=1)
        svg.add_text(tier, col_x + 16, card_y + 364, font_size=16, font_weight="700", fill=HEX_MINT)
        svg.add_text(q, col_x + 16, card_y + 400, font_size=20, font_weight="700", fill=HEX_PAPER)
        
    bot_y = card_y + card_h + 30
    draw_wrapped_text(draw, "AtelierDesk is designed for fashion businesses at different stages.",
                      get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), PAPER, MARGIN_X, bot_y, max_width=CONTENT_W, line_spacing=8)
    svg.add_wrapped_text("AtelierDesk is designed for fashion businesses at different stages.",
                         MARGIN_X, bot_y, CONTENT_W, font_size=26, font_weight="700", fill=HEX_PAPER, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=True)
    save_dual(canvas, svg, "flyer-17-built-for-different-sizes")


def make_flyer_18():
    # Flyer 18: Almost time (Light Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="GET READY")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 210
    draw.text((MARGIN_X, top_y), "We're almost", font=get_font("SpaceGrotesk-Bold.ttf", 80, weight=700), fill=INK)
    draw.text((MARGIN_X + 540, top_y - 8), "ready.", font=get_font("InstrumentSerif-Italic.ttf", 106), fill=IRIS)
    draw.rounded_rectangle([MARGIN_X, top_y + 110, MARGIN_X + 90, top_y + 116], radius=3, fill=TERRACOTTA)
    
    svg.add_text("We're almost", MARGIN_X, top_y, font_size=80, font_weight="700", fill=HEX_INK)
    svg.add_text("ready.", MARGIN_X + 540, top_y - 8, font_family="'Instrument Serif', serif", font_size=106, font_style="italic", fill=HEX_IRIS)
    svg.add_rect(MARGIN_X, top_y + 110, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    box_y = top_y + 160
    box_h = 580
    draw.rounded_rectangle([MARGIN_X, box_y, MARGIN_X + CONTENT_W, box_y + box_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, box_y, CONTENT_W, box_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    
    draw.text((MARGIN_X + 44, box_y + 44), "THE WAIT IS NEARLY OVER", font=get_font("SpaceGrotesk-Bold.ttf", 18, weight=700), fill=TERRACOTTA)
    draw.text((MARGIN_X + 44, box_y + 86), "A new way to manage your fashion", font=get_font("SpaceGrotesk-Bold.ttf", 36, weight=700), fill=INK)
    draw.text((MARGIN_X + 44, box_y + 134), "business is almost here.", font=get_font("SpaceGrotesk-Bold.ttf", 36, weight=700), fill=IRIS)
    svg.add_text("THE WAIT IS NEARLY OVER", MARGIN_X + 44, box_y + 44, font_size=18, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_text("A new way to manage your fashion", MARGIN_X + 44, box_y + 86, font_size=36, font_weight="700", fill=HEX_INK)
    svg.add_text("business is almost here.", MARGIN_X + 44, box_y + 134, font_size=36, font_weight="700", fill=HEX_IRIS)
    
    draw.rounded_rectangle([MARGIN_X + 44, box_y + 220, MARGIN_X + CONTENT_W - 44, box_y + 500], radius=20, fill=IRIS_LIGHT, outline=IRIS_BORDER, width=1)
    draw.text((MARGIN_X + 74, box_y + 260), "Get your studio ready for a smoother workflow.", font=get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), fill=INK)
    draw.text((MARGIN_X + 74, box_y + 306), "No more missing orders. No more lost measurements.", font=get_font("SpaceGrotesk-Bold.ttf", 22, weight=700), fill=SLATE_LIGHT)
    draw.text((MARGIN_X + 74, box_y + 356), "Turn on post notifications so you don't miss the reveal.", font=get_font("SpaceGrotesk-Bold.ttf", 22, weight=700), fill=IRIS)
    
    svg.add_rect(MARGIN_X + 44, box_y + 220, CONTENT_W - 88, 280, rx=20, ry=20, fill=HEX_IRIS_LIGHT, stroke=HEX_IRIS_BORDER, stroke_width=1)
    svg.add_text("Get your studio ready for a smoother workflow.", MARGIN_X + 74, box_y + 260, font_size=26, font_weight="700", fill=HEX_INK)
    svg.add_text("No more missing orders. No more lost measurements.", MARGIN_X + 74, box_y + 306, font_size=22, font_weight="700", fill=HEX_SLATE_LIGHT)
    svg.add_text("Turn on post notifications so you don't miss the reveal.", MARGIN_X + 74, box_y + 356, font_size=22, font_weight="700", fill=HEX_IRIS)
    
    draw_footer(canvas, svg, is_dark=False, left_text="Stay connected.")
    save_dual(canvas, svg, "flyer-18-almost-ready")


def make_flyer_19():
    # Flyer 19: Tomorrow / launch eve (Dark Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="LAUNCH EVE")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 220
    draw.text((MARGIN_X, top_y), "Tomorrow,", font=get_font("SpaceGrotesk-Bold.ttf", 86, weight=700), fill=PAPER)
    draw.text((MARGIN_X, top_y + 104), "we make", font=get_font("SpaceGrotesk-Bold.ttf", 86, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 380, top_y + 96), "our move.", font=get_font("InstrumentSerif-Italic.ttf", 108), fill=MINT)
    draw.rounded_rectangle([MARGIN_X, top_y + 224, MARGIN_X + 100, top_y + 230], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Tomorrow,", MARGIN_X, top_y, font_size=86, font_weight="700", fill=HEX_PAPER)
    svg.add_text("we make", MARGIN_X, top_y + 104, font_size=86, font_weight="700", fill=HEX_PAPER)
    svg.add_text("our move.", MARGIN_X + 380, top_y + 96, font_family="'Instrument Serif', serif", font_size=108, font_style="italic", fill=HEX_MINT)
    svg.add_rect(MARGIN_X, top_y + 224, 100, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    box_y = top_y + 280
    box_h = 440
    draw.rounded_rectangle([MARGIN_X, box_y, MARGIN_X + CONTENT_W, box_y + box_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, box_y, CONTENT_W, box_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    
    draw.text((MARGIN_X + 44, box_y + 44), "STITCHFLOW IS ALMOST HERE.", font=get_font("SpaceGrotesk-Bold.ttf", 32, weight=700), fill=MINT)
    draw_wrapped_text(draw, "A smarter way to organize and manage your fashion business is just around the corner.",
                      get_font("SpaceGrotesk-Bold.ttf", 28, weight=700), PAPER, MARGIN_X + 44, box_y + 104, max_width=CONTENT_W - 88, line_spacing=10)
    svg.add_text("STITCHFLOW IS ALMOST HERE.", MARGIN_X + 44, box_y + 44, font_size=32, font_weight="700", fill=HEX_MINT)
    svg.add_wrapped_text("A smarter way to organize and manage your fashion business is just around the corner.",
                         MARGIN_X + 44, box_y + 104, CONTENT_W - 88, font_size=28, font_weight="700", fill=HEX_PAPER, line_spacing=10)
    
    draw.rounded_rectangle([MARGIN_X + 44, box_y + 240, MARGIN_X + 240, box_y + 300], radius=16, fill=IRIS)
    draw.text((MARGIN_X + 72, box_y + 258), "GET READY", font=get_font("SpaceGrotesk-Bold.ttf", 20, weight=700), fill=WHITE)
    svg.add_rect(MARGIN_X + 44, box_y + 240, 196, 60, rx=16, ry=16, fill=HEX_IRIS)
    svg.add_text("GET READY", MARGIN_X + 72, box_y + 258, font_size=20, font_weight="700", fill=HEX_WHITE)
    
    draw_footer(canvas, svg, is_dark=True, left_text="24 hours to go.")
    save_dual(canvas, svg, "flyer-19-tomorrow-we-make-our-move")


def make_flyer_20():
    # Flyer 20: AtelierDesk is officially live! (Grand Launch Day)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), IRIS_DEEP)
    yy, xx = np.mgrid[0:HEIGHT, 0:WIDTH]
    cx, cy = WIDTH // 2, HEIGHT * 0.45
    dist = np.sqrt(((xx - cx) / (WIDTH * 0.7)) ** 2 + ((yy - cy) / (HEIGHT * 0.6)) ** 2)
    glow = np.clip(1.0 - dist, 0.0, 1.0) ** 2.0
    r = IRIS_DEEP[0] + glow * (IRIS[0] - IRIS_DEEP[0]) * 1.5
    g = IRIS_DEEP[1] + glow * (IRIS[1] - IRIS_DEEP[1]) * 1.5
    b = IRIS_DEEP[2] + glow * (IRIS[2] - IRIS_DEEP[2]) * 1.5
    rgb = np.stack([r, g, b], axis=-1).clip(0, 255).astype(np.uint8)
    canvas = Image.fromarray(rgb, "RGB").convert("RGBA")
    
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_IRIS_DEEP)
    draw_header(canvas, svg, is_dark=True, pill_text="OFFICIALLY LIVE")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 210
    draw.text((MARGIN_X, top_y), "AtelierDesk is", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=WHITE)
    draw.text((MARGIN_X, top_y + 88), "officially", font=get_font("InstrumentSerif-Italic.ttf", 102), fill=MINT)
    draw.text((MARGIN_X + 380, top_y + 94), "live!", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=WHITE)
    draw.rounded_rectangle([MARGIN_X, top_y + 200, MARGIN_X + 110, top_y + 206], radius=3, fill=TERRACOTTA)
    
    svg.add_text("AtelierDesk is", MARGIN_X, top_y, font_size=74, font_weight="700", fill=HEX_WHITE)
    svg.add_text("officially", MARGIN_X, top_y + 88, font_family="'Instrument Serif', serif", font_size=102, font_style="italic", fill=HEX_MINT)
    svg.add_text("live!", MARGIN_X + 380, top_y + 94, font_size=74, font_weight="700", fill=HEX_WHITE)
    svg.add_rect(MARGIN_X, top_y + 200, 110, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    card_y = top_y + 230
    card_h = 600
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    
    draw.text((MARGIN_X + 44, card_y + 40), "A BETTER WAY TO MANAGE YOUR FASHION BUSINESS", font=get_font("SpaceGrotesk-Bold.ttf", 18, weight=700), fill=TERRACOTTA)
    draw.text((MARGIN_X + 44, card_y + 78), "STARTS HERE.", font=get_font("SpaceGrotesk-Bold.ttf", 44, weight=700), fill=INK)
    svg.add_text("A BETTER WAY TO MANAGE YOUR FASHION BUSINESS", MARGIN_X + 44, card_y + 40, font_size=18, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_text("STARTS HERE.", MARGIN_X + 44, card_y + 78, font_size=44, font_weight="700", fill=HEX_INK)
    
    draw_wrapped_text(draw, "Meet the platform built to help fashion businesses stay organized, delight their customers and manage operations effortlessly.",
                      get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), INK, MARGIN_X + 44, card_y + 148, max_width=CONTENT_W - 88, line_spacing=8)
    svg.add_wrapped_text("Meet the platform built to help fashion businesses stay organized, delight their customers and manage operations effortlessly.",
                         MARGIN_X + 44, card_y + 148, CONTENT_W - 88, font_size=24, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    pillars = [
        "Complete Client Profiles & Measurements",
        "Visual Production & Order Tracking",
        "Clear Invoicing, Deposits & Receipts"
    ]
    for idx, p_text in enumerate(pillars):
        py = card_y + 250 + idx * 56
        draw_check_disc(draw, MARGIN_X + 58, py + 12, r=14, bg=IRIS, check_color=WHITE)
        draw.text((MARGIN_X + 88, py), p_text, font=get_font("SpaceGrotesk-Bold.ttf", 22, weight=700), fill=INK)
        svg.add_check_disc(MARGIN_X + 58, py + 12, r=14, bg=HEX_IRIS, check_color=HEX_WHITE)
        svg.add_text(p_text, MARGIN_X + 88, py, font_size=22, font_weight="700", fill=HEX_INK)
        
    btn_w = CONTENT_W - 88
    btn_h = 76
    btn_x = MARGIN_X + 44
    btn_y = card_y + card_h - 110
    draw.rounded_rectangle([btn_x, btn_y, btn_x + btn_w, btn_y + btn_h], radius=20, fill=IRIS)
    draw.text((btn_x + 36, btn_y + 24), "GET STARTED TODAY  ·  @atelierdeskapp", font=get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), fill=WHITE)
    svg.add_rect(btn_x, btn_y, btn_w, btn_h, rx=20, ry=20, fill=HEX_IRIS)
    svg.add_text("GET STARTED TODAY  ·  @atelierdeskapp", btn_x + 36, btn_y + 24, font_size=24, font_weight="700", fill=HEX_WHITE)
    
    draw_footer(canvas, svg, is_dark=True, left_text="The fashion management platform.")
    save_dual(canvas, svg, "flyer-20-atelierdesk-officially-live")


def make_flyer_21():
    # Flyer 21: Your business deserves organization (Light Mode — Typography-led)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="STRUCTURE & CLARITY")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 220
    draw.text((MARGIN_X, top_y), "Your business", font=get_font("SpaceGrotesk-Bold.ttf", 78, weight=700), fill=INK)
    draw.text((MARGIN_X, top_y + 88), "deserves", font=get_font("InstrumentSerif-Italic.ttf", 108), fill=IRIS)
    draw.text((MARGIN_X + 410, top_y + 96), "organization.", font=get_font("SpaceGrotesk-Bold.ttf", 78, weight=700), fill=INK)
    draw.rounded_rectangle([MARGIN_X, top_y + 204, MARGIN_X + 90, top_y + 210], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Your business", MARGIN_X, top_y, font_size=78, font_weight="700", fill=HEX_INK)
    svg.add_text("deserves", MARGIN_X, top_y + 88, font_family="'Instrument Serif', serif", font_size=108, font_style="italic", fill=HEX_IRIS)
    svg.add_text("organization.", MARGIN_X + 410, top_y + 96, font_size=78, font_weight="700", fill=HEX_INK)
    svg.add_rect(MARGIN_X, top_y + 204, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    sup_y = top_y + 246
    draw_wrapped_text(draw, "Stop managing your fashion business through scattered information. Bring more structure to the way you work.",
                      get_font("SpaceGrotesk-Bold.ttf", 34, weight=700), INK, MARGIN_X, sup_y, max_width=CONTENT_W, line_spacing=10)
    svg.add_wrapped_text("Stop managing your fashion business through scattered information. Bring more structure to the way you work.",
                         MARGIN_X, sup_y, CONTENT_W, font_size=34, font_weight="700", fill=HEX_INK, line_spacing=10)
    
    card_y = sup_y + 190
    card_h = 360
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    
    pillars = [
        "Eliminate scattered notes & lost paper records",
        "Keep client measurements accurate & accessible",
        "Track production milestones from fabric to fitting",
        "Confirm deposits and payments with confidence"
    ]
    for idx, p_text in enumerate(pillars):
        py = card_y + 38 + idx * 76
        draw_check_disc(draw, MARGIN_X + 54, py + 16, r=15, bg=IRIS, check_color=WHITE)
        draw.text((MARGIN_X + 88, py + 4), p_text, font=get_font("SpaceGrotesk-Bold.ttf", 22, weight=700), fill=INK)
        svg.add_check_disc(MARGIN_X + 54, py + 16, r=15, bg=HEX_IRIS, check_color=HEX_WHITE)
        svg.add_text(p_text, MARGIN_X + 88, py + 4, font_size=22, font_weight="700", fill=HEX_INK)
        
    draw_footer(canvas, svg, is_dark=False)
    save_dual(canvas, svg, "flyer-21-your-business-deserves-organization")


def make_flyer_22():
    # Flyer 22: Fashion is more than sewing (Dark Mode, Editorial Atelier Photo)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="FASHION OS")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Fashion is", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 380, top_y - 6), "more", font=get_font("InstrumentSerif-Italic.ttf", 102), fill=MINT)
    draw.text((MARGIN_X, top_y + 88), "than sewing.", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=PAPER)
    draw.rounded_rectangle([MARGIN_X, top_y + 190, MARGIN_X + 90, top_y + 196], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Fashion is", MARGIN_X, top_y, font_size=74, font_weight="700", fill=HEX_PAPER)
    svg.add_text("more", MARGIN_X + 380, top_y - 6, font_family="'Instrument Serif', serif", font_size=102, font_style="italic", fill=HEX_MINT)
    svg.add_text("than sewing.", MARGIN_X, top_y + 88, font_size=74, font_weight="700", fill=HEX_PAPER)
    svg.add_rect(MARGIN_X, top_y + 190, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    card_y = top_y + 220
    card_h = 510
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    fit_and_paste_image(canvas, svg, "designer_draping_mannequin.jpg", (MARGIN_X + 10, card_y + 10, CONTENT_W - 20, card_h - 20), radius=18)
    
    bot_y = card_y + card_h + 30
    draw.rounded_rectangle([MARGIN_X, bot_y, MARGIN_X + CONTENT_W, bot_y + 150], radius=20, fill=INK_CARD, outline=BORDER_DARK, width=1)
    draw.text((MARGIN_X + 36, bot_y + 28), "THE FULL BUSINESS ECOSYSTEM", font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=TERRACOTTA)
    draw_wrapped_text(draw, "It's customers, orders, measurements, production, payments and everything that keeps your business running.",
                      get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), PAPER, MARGIN_X + 36, bot_y + 64, max_width=CONTENT_W - 72, line_spacing=8)
    
    svg.add_rect(MARGIN_X, bot_y, CONTENT_W, 150, rx=20, ry=20, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    svg.add_text("THE FULL BUSINESS ECOSYSTEM", MARGIN_X + 36, bot_y + 28, font_size=16, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_wrapped_text("It's customers, orders, measurements, production, payments and everything that keeps your business running.",
                         MARGIN_X + 36, bot_y + 64, CONTENT_W - 72, font_size=24, font_weight="700", fill=HEX_PAPER, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=True)
    save_dual(canvas, svg, "flyer-22-fashion-is-more-than-sewing")


def make_flyer_23():
    # Flyer 23: Meet your new business companion (Light Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="BUSINESS COMPANION")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 200
    draw.text((MARGIN_X, top_y), "Meet your new", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.text((MARGIN_X, top_y + 86), "business", font=get_font("InstrumentSerif-Italic.ttf", 102), fill=IRIS)
    draw.text((MARGIN_X + 380, top_y + 92), "companion.", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.rounded_rectangle([MARGIN_X, top_y + 196, MARGIN_X + 90, top_y + 202], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Meet your new", MARGIN_X, top_y, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_text("business", MARGIN_X, top_y + 86, font_family="'Instrument Serif', serif", font_size=102, font_style="italic", fill=HEX_IRIS)
    svg.add_text("companion.", MARGIN_X + 380, top_y + 92, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_rect(MARGIN_X, top_y + 196, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    sub_y = top_y + 226
    draw_wrapped_text(draw, "A platform designed to help fashion businesses stay organized and manage their daily operations.",
                      get_font("SpaceGrotesk-Bold.ttf", 32, weight=700), INK, MARGIN_X, sub_y, max_width=CONTENT_W, line_spacing=10)
    svg.add_wrapped_text("A platform designed to help fashion businesses stay organized and manage their daily operations.",
                         MARGIN_X, sub_y, CONTENT_W, font_size=32, font_weight="700", fill=HEX_INK, line_spacing=10)
    
    # Showcase Hero Card
    card_y = sub_y + 160
    card_h = 390
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    
    # Internal UI card presentation
    draw.rounded_rectangle([MARGIN_X + 32, card_y + 32, MARGIN_X + CONTENT_W - 32, card_y + 100], radius=16, fill=IRIS_LIGHT)
    draw.text((MARGIN_X + 56, card_y + 52), "STITCHFLOW STUDIO PLATFORM · ACTIVE WORKSPACE", font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=IRIS)
    svg.add_rect(MARGIN_X + 32, card_y + 32, CONTENT_W - 64, 68, rx=16, ry=16, fill=HEX_IRIS_LIGHT)
    svg.add_text("STITCHFLOW STUDIO PLATFORM · ACTIVE WORKSPACE", MARGIN_X + 56, card_y + 52, font_size=16, font_weight="700", fill=HEX_IRIS)
    
    items = [
        ("CLIENT PROFILES", "Full measurements & body notes saved forever"),
        ("PRODUCTION HUB", "Live tailoring stages, cutter assignments, fitting dates"),
        ("FINANCIAL CALM", "Deposit tracking, invoices, balance alerts in seconds")
    ]
    for idx, (title, sub) in enumerate(items):
        iy = card_y + 120 + idx * 80
        draw.ellipse([MARGIN_X + 48, iy + 14, MARGIN_X + 64, iy + 30], fill=IRIS)
        draw.text((MARGIN_X + 80, iy + 6), title, font=get_font("SpaceGrotesk-Bold.ttf", 20, weight=700), fill=INK)
        draw.text((MARGIN_X + 80, iy + 32), sub, font=get_font("SpaceGrotesk-Regular.ttf", 16, weight=500), fill=SLATE_LIGHT)
        svg.add_circle(MARGIN_X + 56, iy + 22, 8, fill=HEX_IRIS)
        svg.add_text(title, MARGIN_X + 80, iy + 6, font_size=20, font_weight="700", fill=HEX_INK)
        svg.add_text(sub, MARGIN_X + 80, iy + 32, font_size=16, font_weight="500", fill=HEX_SLATE_LIGHT)
        
    draw_footer(canvas, svg, is_dark=False, left_text="Discover AtelierDesk.")
    save_dual(canvas, svg, "flyer-23-meet-your-business-companion")


def make_flyer_24():
    # Flyer 24: Still managing everything manually? (Dark Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="WORKFLOW EVOLUTION")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 200
    draw.text((MARGIN_X, top_y), "Still managing", font=get_font("SpaceGrotesk-Bold.ttf", 68, weight=700), fill=PAPER)
    draw.text((MARGIN_X, top_y + 80), "everything", font=get_font("SpaceGrotesk-Bold.ttf", 68, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 380, top_y + 70), "manually?", font=get_font("InstrumentSerif-Italic.ttf", 94), fill=MINT)
    draw.rounded_rectangle([MARGIN_X, top_y + 176, MARGIN_X + 90, top_y + 182], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Still managing", MARGIN_X, top_y, font_size=68, font_weight="700", fill=HEX_PAPER)
    svg.add_text("everything", MARGIN_X, top_y + 80, font_size=68, font_weight="700", fill=HEX_PAPER)
    svg.add_text("manually?", MARGIN_X + 380, top_y + 70, font_family="'Instrument Serif', serif", font_size=94, font_style="italic", fill=HEX_MINT)
    svg.add_rect(MARGIN_X, top_y + 176, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    sub_y = top_y + 208
    draw.text((MARGIN_X, sub_y), "There's a smarter way to organize your fashion business.", font=get_font("SpaceGrotesk-Bold.ttf", 28, weight=700), fill=PAPER)
    svg.add_text("There's a smarter way to organize your fashion business.", MARGIN_X, sub_y, font_size=28, font_weight="700", fill=HEX_PAPER)
    
    # Conceptual Paper-to-Digital Split Card
    card_y = sub_y + 70
    card_h = 560
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    
    # Left: Paper Scraps
    half_w = (CONTENT_W - 32) // 2
    lx = MARGIN_X + 16
    draw.rounded_rectangle([lx, card_y + 16, lx + half_w, card_y + card_h - 16], radius=18, fill=(34, 31, 42))
    draw.text((lx + 24, card_y + 44), "THE MANUAL WAY", font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=TERRACOTTA)
    svg.add_rect(lx, card_y + 16, half_w, card_h - 32, rx=18, ry=18, fill="#221F2A")
    svg.add_text("THE MANUAL WAY", lx + 24, card_y + 44, font_size=15, font_weight="700", fill=HEX_TERRACOTTA)
    
    manual_points = ["Lost measurement jotters", "Scattered WhatsApp text threads", "Paper receipts easily torn", "Unclear production stages", "Constant daily scrambles"]
    for idx, pt in enumerate(manual_points):
        my = card_y + 100 + idx * 80
        draw.line([(lx + 20, my + 14), (lx + 34, my + 14)], fill=TERRACOTTA, width=3)
        draw.text((lx + 44, my), pt, font=get_font("SpaceGrotesk-Regular.ttf", 17, weight=500), fill=SLATE_DARK)
        svg.add_line(lx + 20, my + 14, lx + 34, my + 14, stroke=HEX_TERRACOTTA, stroke_width=3)
        svg.add_text(pt, lx + 44, my, font_size=17, font_weight="500", fill=HEX_SLATE_DARK)
        
    # Right: AtelierDesk Digital
    rx = MARGIN_X + 16 + half_w + 16
    draw.rounded_rectangle([rx, card_y + 16, rx + half_w, card_y + card_h - 16], radius=18, fill=IRIS_DEEP)
    draw.text((rx + 24, card_y + 44), "THE STITCHFLOW WAY", font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=MINT)
    svg.add_rect(rx, card_y + 16, half_w, card_h - 32, rx=18, ry=18, fill=HEX_IRIS_DEEP)
    svg.add_text("THE STITCHFLOW WAY", rx + 24, card_y + 44, font_size=15, font_weight="700", fill=HEX_MINT)
    
    digital_points = ["1-Tap digital client records", "Centralized order milestones", "Instant digital balance logs", "Live team stage alignment", "Calm and scalable growth"]
    for idx, pt in enumerate(digital_points):
        dy = card_y + 100 + idx * 80
        draw_check_disc(draw, rx + 28, dy + 12, r=12, bg=MINT, check_color=INK)
        draw.text((rx + 48, dy), pt, font=get_font("SpaceGrotesk-Bold.ttf", 17, weight=700), fill=WHITE)
        svg.add_check_disc(rx + 28, dy + 12, r=12, bg=HEX_MINT, check_color=HEX_INK)
        svg.add_text(pt, rx + 48, dy, font_size=17, font_weight="700", fill=HEX_WHITE)
        
    draw_footer(canvas, svg, is_dark=True, left_text="It's time to discover AtelierDesk.")
    save_dual(canvas, svg, "flyer-24-still-managing-everything-manually")


def make_flyer_25():
    # Flyer 25: Every customer matters (Light Mode, Photo & Client Focus)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="CLIENT MANAGEMENT")
    draw = ImageDraw.Draw(canvas)
    
    head_x = MARGIN_X
    head_y = 196
    draw.text((head_x, head_y), "Every customer", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.text((head_x, head_y + 86), "matters.", font=get_font("InstrumentSerif-Italic.ttf", 102), fill=IRIS)
    draw.rounded_rectangle([head_x, head_y + 196, head_x + 90, head_y + 202], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Every customer", head_x, head_y, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_text("matters.", head_x, head_y + 86, font_family="'Instrument Serif', serif", font_size=102, font_style="italic", fill=HEX_IRIS)
    svg.add_rect(head_x, head_y + 196, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    # Sharp Cutout on right side (African male tailor with measuring tape)
    cutout_path = NOBG_DIR / "tailor_portrait_shrug_nobg.png"
    if cutout_path.exists():
        cutout = Image.open(cutout_path).convert("RGBA")
        cw, ch = cutout.size
        cutout_torso = cutout.crop((int(cw * 0.12), 0, int(cw * 0.88), int(ch * 0.62)))
        tw, th = cutout_torso.size
        target_h = 560
        target_w = int(tw * (target_h / th))
        cutout_res = cutout_torso.resize((target_w, target_h), Image.Resampling.LANCZOS)
        img_x = WIDTH - MARGIN_X - target_w + 10
        img_y = 940 - target_h
        canvas.paste(cutout_res, (img_x, img_y), cutout_res)
        
        tmp_cutout = OUTPUT_DIR / ".tmp_cutout_f25.png"
        cutout_res.save(tmp_cutout)
        svg.add_image_base64(tmp_cutout, img_x, img_y, target_w, target_h)
        try:
            tmp_cutout.unlink()
        except Exception:
            pass
            
    # Left column: Client value points (width 400px)
    pills_y = 440
    pills = ["Complete measurement histories", "Client fabric & fit preferences", "Instant phone & address directory"]
    for idx, p_text in enumerate(pills):
        py = pills_y + idx * 76
        draw.rounded_rectangle([head_x, py, head_x + 400, py + 60], radius=30, fill=WHITE, outline=BORDER_LIGHT, width=2)
        draw_check_disc(draw, head_x + 30, py + 30, r=14, bg=IRIS, check_color=WHITE)
        draw.text((head_x + 58, py + 18), p_text, font=get_font("SpaceGrotesk-Bold.ttf", 18, weight=700), fill=INK)
        
        svg.add_rect(head_x, py, 400, 60, rx=30, ry=30, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
        svg.add_check_disc(head_x + 30, py + 30, r=14, bg=HEX_IRIS, check_color=HEX_WHITE)
        svg.add_text(p_text, head_x + 58, py + 18, font_size=18, font_weight="700", fill=HEX_INK)
        
    sub_y = pills_y + 260
    draw_wrapped_text(draw, "Keep your customer information organized and make managing relationships easier.",
                      get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), INK, head_x, sub_y, max_width=400, line_spacing=8)
    svg.add_wrapped_text("Keep customer information organized and make managing relationships easier.",
                         head_x, sub_y, 400, font_size=24, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    # Lower Card
    card_x = MARGIN_X
    card_y = 940
    card_w = CONTENT_W
    card_h = 160
    draw.rounded_rectangle([card_x, card_y, card_x + card_w, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    draw.text((card_x + 36, card_y + 28), "RELATIONSHIPS THAT LAST", font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=TERRACOTTA)
    draw_wrapped_text(draw, "When customers return, their measurements and style histories are ready in seconds. No awkward remeasuring.",
                      get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), INK, card_x + 36, card_y + 64, max_width=card_w - 72, line_spacing=8)
    
    svg.add_rect(card_x, card_y, card_w, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    svg.add_text("RELATIONSHIPS THAT LAST", card_x + 36, card_y + 28, font_size=15, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_wrapped_text("When customers return, their measurements and style histories are ready in seconds. No awkward remeasuring.",
                         card_x + 36, card_y + 64, card_w - 72, font_size=24, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=False, left_text="Manage smarter with AtelierDesk.")
    save_dual(canvas, svg, "flyer-25-every-customer-matters")


def make_flyer_26():
    # Flyer 26: Every order tells a story (Dark Mode, Order Lifecycle)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="ORDER LIFECYCLE")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 200
    draw.text((MARGIN_X, top_y), "Every order", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 410, top_y - 6), "tells", font=get_font("InstrumentSerif-Italic.ttf", 102), fill=MINT)
    draw.text((MARGIN_X, top_y + 88), "a story.", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=PAPER)
    draw.rounded_rectangle([MARGIN_X, top_y + 196, MARGIN_X + 90, top_y + 202], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Every order", MARGIN_X, top_y, font_size=74, font_weight="700", fill=HEX_PAPER)
    svg.add_text("tells", MARGIN_X + 410, top_y - 6, font_family="'Instrument Serif', serif", font_size=102, font_style="italic", fill=HEX_MINT)
    svg.add_text("a story.", MARGIN_X, top_y + 88, font_size=74, font_weight="700", fill=HEX_PAPER)
    svg.add_rect(MARGIN_X, top_y + 196, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    sub_y = top_y + 226
    draw_wrapped_text(draw, "From the first customer request to completed work, keep your fashion business more organized.",
                      get_font("SpaceGrotesk-Bold.ttf", 30, weight=700), PAPER, MARGIN_X, sub_y, max_width=CONTENT_W, line_spacing=8)
    svg.add_wrapped_text("From the first customer request to completed work, keep your fashion business more organized.",
                         MARGIN_X, sub_y, CONTENT_W, font_size=30, font_weight="700", fill=HEX_PAPER, line_spacing=8)
    
    # Order Flow Timeline Card
    card_y = sub_y + 110
    card_h = 520
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    
    stages = [
        ("STAGE 01", "REQUEST & CONSULTATION", "Client style vision, fabric selection, initial notes", MINT, HEX_MINT),
        ("STAGE 02", "MEASUREMENTS & DEPOSIT", "Full body profile recorded, deposit receipt logged", MINT, HEX_MINT),
        ("STAGE 03", "CUTTING & SEWING", "Assigned tailor, pattern drafted, garment assembled", TERRACOTTA, HEX_TERRACOTTA),
        ("STAGE 04", "FITTING & FINAL DELIVERY", "Client fitting confirmed, final payment cleared", MINT, HEX_MINT)
    ]
    for idx, (st, title, desc, color, hex_c) in enumerate(stages):
        sy = card_y + 36 + idx * 116
        draw.rounded_rectangle([MARGIN_X + 24, sy, MARGIN_X + CONTENT_W - 24, sy + 96], radius=16, fill=INK, outline=BORDER_DARK, width=1)
        draw.ellipse([MARGIN_X + 46, sy + 24, MARGIN_X + 60, sy + 38], fill=color)
        draw.text((MARGIN_X + 76, sy + 18), f"{st}  ·  {title}", font=get_font("SpaceGrotesk-Bold.ttf", 17, weight=700), fill=color)
        draw.text((MARGIN_X + 76, sy + 50), desc, font=get_font("SpaceGrotesk-Regular.ttf", 17, weight=500), fill=SLATE_DARK)
        
        svg.add_rect(MARGIN_X + 24, sy, CONTENT_W - 48, 96, rx=16, ry=16, fill=HEX_INK, stroke=HEX_BORDER_DARK, stroke_width=1)
        svg.add_circle(MARGIN_X + 53, sy + 31, 7, fill=hex_c)
        svg.add_text(f"{st}  ·  {title}", MARGIN_X + 76, sy + 18, font_size=17, font_weight="700", fill=hex_c)
        svg.add_text(desc, MARGIN_X + 76, sy + 50, font_size=17, font_weight="500", fill=HEX_SLATE_DARK)
        
    draw_footer(canvas, svg, is_dark=True, left_text="Meet AtelierDesk.")
    save_dual(canvas, svg, "flyer-26-every-order-tells-a-story")


def make_flyer_27():
    # Flyer 27: Big dreams deserve better systems (Light Mode, Editorial Photo)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="ENTREPRENEUR VISION")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Big dreams", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.text((MARGIN_X, top_y + 86), "deserve", font=get_font("InstrumentSerif-Italic.ttf", 102), fill=IRIS)
    draw.text((MARGIN_X + 330, top_y + 92), "better systems.", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.rounded_rectangle([MARGIN_X, top_y + 196, MARGIN_X + 90, top_y + 202], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Big dreams", MARGIN_X, top_y, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_text("deserve", MARGIN_X, top_y + 86, font_family="'Instrument Serif', serif", font_size=102, font_style="italic", fill=HEX_IRIS)
    svg.add_text("better systems.", MARGIN_X + 330, top_y + 92, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_rect(MARGIN_X, top_y + 196, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    card_y = top_y + 220
    card_h = 510
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    # Flyer 35 image: Confident fashion designer
    fit_and_paste_image(canvas, svg, "fashion_designer_portrait.jpg", (MARGIN_X + 10, card_y + 10, CONTENT_W - 20, card_h - 20), radius=18)
    
    bot_y = card_y + card_h + 30
    draw.rounded_rectangle([MARGIN_X, bot_y, MARGIN_X + CONTENT_W, bot_y + 150], radius=20, fill=WHITE, outline=BORDER_LIGHT, width=2)
    draw.text((MARGIN_X + 36, bot_y + 28), "BUILD FOR LONGEVITY", font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=TERRACOTTA)
    draw_wrapped_text(draw, "Whether you're just starting or growing your fashion business, build with organization in mind from day one.",
                      get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), INK, MARGIN_X + 36, bot_y + 64, max_width=CONTENT_W - 72, line_spacing=8)
    
    svg.add_rect(MARGIN_X, bot_y, CONTENT_W, 150, rx=20, ry=20, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    svg.add_text("BUILD FOR LONGEVITY", MARGIN_X + 36, bot_y + 28, font_size=15, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_wrapped_text("Whether you're just starting or growing your fashion business, build with organization in mind from day one.",
                         MARGIN_X + 36, bot_y + 64, CONTENT_W - 72, font_size=24, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=False)
    save_dual(canvas, svg, "flyer-27-big-dreams-deserve-better-systems")


def make_flyer_28():
    # Flyer 28: Organized designer. Better business. (Dark Mode, Minimalist)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="MINIMALIST CLARITY")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 220
    draw.text((MARGIN_X, top_y), "Organized", font=get_font("SpaceGrotesk-Bold.ttf", 80, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 410, top_y - 6), "designer.", font=get_font("InstrumentSerif-Italic.ttf", 102), fill=MINT)
    draw.text((MARGIN_X, top_y + 94), "Better business.", font=get_font("SpaceGrotesk-Bold.ttf", 80, weight=700), fill=PAPER)
    draw.rounded_rectangle([MARGIN_X, top_y + 204, MARGIN_X + 90, top_y + 210], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Organized", MARGIN_X, top_y, font_size=80, font_weight="700", fill=HEX_PAPER)
    svg.add_text("designer.", MARGIN_X + 410, top_y - 6, font_family="'Instrument Serif', serif", font_size=102, font_style="italic", fill=HEX_MINT)
    svg.add_text("Better business.", MARGIN_X, top_y + 94, font_size=80, font_weight="700", fill=HEX_PAPER)
    svg.add_rect(MARGIN_X, top_y + 204, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    sup_y = top_y + 240
    draw_wrapped_text(draw, "Spend less time searching for information and more time focusing on what matters.",
                      get_font("SpaceGrotesk-Bold.ttf", 34, weight=700), PAPER, MARGIN_X, sup_y, max_width=CONTENT_W, line_spacing=10)
    svg.add_wrapped_text("Spend less time searching for information and more time focusing on what matters.",
                         MARGIN_X, sup_y, CONTENT_W, font_size=34, font_weight="700", fill=HEX_PAPER, line_spacing=10)
    
    # 2 Architectural Comparison Tiles
    card_y = sup_y + 150
    card_h = 360
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    
    draw.rounded_rectangle([MARGIN_X + 36, card_y + 36, MARGIN_X + CONTENT_W - 36, card_y + 160], radius=18, fill=INK)
    draw.text((MARGIN_X + 64, card_y + 60), "WHERE YOUR TIME GOES TODAY", font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=TERRACOTTA)
    draw.text((MARGIN_X + 64, card_y + 94), "Hunting through chat histories, checking bank apps, rewriting measurements.", font=get_font("SpaceGrotesk-Regular.ttf", 20, weight=500), fill=SLATE_DARK)
    svg.add_rect(MARGIN_X + 36, card_y + 36, CONTENT_W - 72, 124, rx=18, ry=18, fill=HEX_INK)
    svg.add_text("WHERE YOUR TIME GOES TODAY", MARGIN_X + 64, card_y + 60, font_size=16, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_text("Hunting through chat histories, checking bank apps, rewriting measurements.", MARGIN_X + 64, card_y + 94, font_size=20, font_weight="500", fill=HEX_SLATE_DARK)
    
    draw.rounded_rectangle([MARGIN_X + 36, card_y + 180, MARGIN_X + CONTENT_W - 36, card_y + 304], radius=18, fill=IRIS_DEEP)
    draw.text((MARGIN_X + 64, card_y + 204), "WITH STITCHFLOW ATELIER PLATFORM", font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=MINT)
    draw.text((MARGIN_X + 64, card_y + 238), "1-click access to everything. Full mental space to create extraordinary garments.", font=get_font("SpaceGrotesk-Bold.ttf", 20, weight=700), fill=WHITE)
    svg.add_rect(MARGIN_X + 36, card_y + 180, CONTENT_W - 72, 124, rx=18, ry=18, fill=HEX_IRIS_DEEP)
    svg.add_text("WITH STITCHFLOW ATELIER PLATFORM", MARGIN_X + 64, card_y + 204, font_size=16, font_weight="700", fill=HEX_MINT)
    svg.add_text("1-click access to everything. Full mental space to create extraordinary garments.", MARGIN_X + 64, card_y + 238, font_size=20, font_weight="700", fill=HEX_WHITE)
    
    draw_footer(canvas, svg, is_dark=True)
    save_dual(canvas, svg, "flyer-28-organized-designer-better-business")


def make_flyer_29():
    # Flyer 29: One business. So many responsibilities. (Light Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="RESPONSIBILITIES")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 200
    draw.text((MARGIN_X, top_y), "One business.", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.text((MARGIN_X, top_y + 86), "So many", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.text((MARGIN_X + 330, top_y + 78), "responsibilities.", font=get_font("InstrumentSerif-Italic.ttf", 98), fill=IRIS)
    draw.rounded_rectangle([MARGIN_X, top_y + 196, MARGIN_X + 90, top_y + 202], radius=3, fill=TERRACOTTA)
    
    svg.add_text("One business.", MARGIN_X, top_y, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_text("So many", MARGIN_X, top_y + 86, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_text("responsibilities.", MARGIN_X + 330, top_y + 78, font_family="'Instrument Serif', serif", font_size=98, font_style="italic", fill=HEX_IRIS)
    svg.add_rect(MARGIN_X, top_y + 196, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    sub_y = top_y + 226
    draw.text((MARGIN_X, sub_y), "Customers · Orders · Production · Staff · Payments", font=get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), fill=TERRACOTTA)
    draw.text((MARGIN_X, sub_y + 38), "Your business needs structure to thrive.", font=get_font("SpaceGrotesk-Bold.ttf", 32, weight=700), fill=INK)
    svg.add_text("Customers · Orders · Production · Staff · Payments", MARGIN_X, sub_y, font_size=26, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_text("Your business needs structure to thrive.", MARGIN_X, sub_y + 38, font_size=32, font_weight="700", fill=HEX_INK)
    
    # 5 Connected Responsibility Cards
    resp_cards = [
        ("CUSTOMERS", "Measurement books, delivery notes, WhatsApp chats", IRIS),
        ("ORDERS", "Deadlines, garment specs, wedding dates, fabric choices", TERRACOTTA),
        ("PRODUCTION", "Cutter allocation, tailor assignments, press & finishing", IRIS),
        ("STAFF", "Tailor workloads, stage handoffs, task accountability", TERRACOTTA),
        ("PAYMENTS", "Initial deposits, balance receipts, delivery confirmation", IRIS)
    ]
    start_y = sub_y + 100
    for idx, (label, desc, acc) in enumerate(resp_cards):
        cy = start_y + idx * 88
        draw.rounded_rectangle([MARGIN_X, cy, MARGIN_X + CONTENT_W, cy + 76], radius=16, fill=WHITE, outline=BORDER_LIGHT, width=2)
        draw.ellipse([MARGIN_X + 24, cy + 26, MARGIN_X + 44, cy + 46], fill=acc)
        draw.text((MARGIN_X + 58, cy + 16), label, font=get_font("SpaceGrotesk-Bold.ttf", 18, weight=700), fill=INK)
        draw.text((MARGIN_X + 58, cy + 42), desc, font=get_font("SpaceGrotesk-Regular.ttf", 16, weight=500), fill=SLATE_LIGHT)
        
        svg.add_rect(MARGIN_X, cy, CONTENT_W, 76, rx=16, ry=16, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
        svg.add_circle(MARGIN_X + 34, cy + 36, 10, fill=HEX_IRIS if acc == IRIS else HEX_TERRACOTTA)
        svg.add_text(label, MARGIN_X + 58, cy + 16, font_size=18, font_weight="700", fill=HEX_INK)
        svg.add_text(desc, MARGIN_X + 58, cy + 42, font_size=16, font_weight="500", fill=HEX_SLATE_LIGHT)
        
    draw_footer(canvas, svg, is_dark=False, left_text="Get to know AtelierDesk.")
    save_dual(canvas, svg, "flyer-29-one-business-so-many-responsibilities")


def make_flyer_30():
    # Flyer 30: Reimagine how you manage your fashion business (Dark Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="WORKSPACE REIMAGINED")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Reimagine", font=get_font("InstrumentSerif-Italic.ttf", 98), fill=MINT)
    draw.text((MARGIN_X + 380, top_y + 12), "how you manage", font=get_font("SpaceGrotesk-Bold.ttf", 64, weight=700), fill=PAPER)
    draw.text((MARGIN_X, top_y + 104), "your fashion business.", font=get_font("SpaceGrotesk-Bold.ttf", 64, weight=700), fill=PAPER)
    draw.rounded_rectangle([MARGIN_X, top_y + 204, MARGIN_X + 90, top_y + 210], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Reimagine", MARGIN_X, top_y, font_family="'Instrument Serif', serif", font_size=98, font_style="italic", fill=HEX_MINT)
    svg.add_text("how you manage", MARGIN_X + 380, top_y + 12, font_size=64, font_weight="700", fill=HEX_PAPER)
    svg.add_text("your fashion business.", MARGIN_X, top_y + 104, font_size=64, font_weight="700", fill=HEX_PAPER)
    svg.add_rect(MARGIN_X, top_y + 204, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    card_y = top_y + 230
    card_h = 510
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    # Flyer 35 image: Confident fashion designer
    fit_and_paste_image(canvas, svg, "fashion_designer_portrait.jpg", (MARGIN_X + 10, card_y + 10, CONTENT_W - 20, card_h - 20), radius=18)
    
    bot_y = card_y + card_h + 30
    draw.rounded_rectangle([MARGIN_X, bot_y, MARGIN_X + CONTENT_W, bot_y + 150], radius=20, fill=INK_CARD, outline=BORDER_DARK, width=1)
    draw.text((MARGIN_X + 36, bot_y + 28), "MODERN ATELIER INTELLIGENCE", font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=TERRACOTTA)
    draw_wrapped_text(draw, "Meet a more organized approach to running your fashion business. Built from the ground up for tailoring studios.",
                      get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), PAPER, MARGIN_X + 36, bot_y + 64, max_width=CONTENT_W - 72, line_spacing=8)
    
    svg.add_rect(MARGIN_X, bot_y, CONTENT_W, 150, rx=20, ry=20, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    svg.add_text("MODERN ATELIER INTELLIGENCE", MARGIN_X + 36, bot_y + 28, font_size=16, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_wrapped_text("Meet a more organized approach to running your fashion business. Built from the ground up for tailoring studios.",
                         MARGIN_X + 36, bot_y + 64, CONTENT_W - 72, font_size=24, font_weight="700", fill=HEX_PAPER, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=True, left_text="Explore AtelierDesk.")
    save_dual(canvas, svg, "flyer-30-reimagine-how-you-manage")


def make_flyer_31():
    # Flyer 31: Fashion business tip #01 (Light Mode — Educational)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="FASHION BUSINESS TIP #01")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 220
    draw.text((MARGIN_X, top_y), "Don't rely on", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.text((MARGIN_X, top_y + 86), "memory", font=get_font("InstrumentSerif-Italic.ttf", 108), fill=IRIS)
    draw.text((MARGIN_X + 380, top_y + 92), "to run your", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.text((MARGIN_X, top_y + 178), "fashion business.", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.rounded_rectangle([MARGIN_X, top_y + 284, MARGIN_X + 90, top_y + 290], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Don't rely on", MARGIN_X, top_y, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_text("memory", MARGIN_X, top_y + 86, font_family="'Instrument Serif', serif", font_size=108, font_style="italic", fill=HEX_IRIS)
    svg.add_text("to run your", MARGIN_X + 380, top_y + 92, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_text("fashion business.", MARGIN_X, top_y + 178, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_rect(MARGIN_X, top_y + 284, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    sup_y = top_y + 316
    draw_wrapped_text(draw, "Keep important customer details, orders and business information properly organized.",
                      get_font("SpaceGrotesk-Bold.ttf", 34, weight=700), INK, MARGIN_X, sup_y, max_width=CONTENT_W, line_spacing=10)
    svg.add_wrapped_text("Keep important customer details, orders and business information properly organized.",
                         MARGIN_X, sup_y, CONTENT_W, font_size=34, font_weight="700", fill=HEX_INK, line_spacing=10)
    
    card_y = sup_y + 160
    card_h = 320
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    
    draw.rounded_rectangle([MARGIN_X + 36, card_y + 36, MARGIN_X + 170, card_y + 72], radius=18, fill=IRIS_LIGHT)
    draw.text((MARGIN_X + 54, card_y + 44), "THE LESSON", font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=IRIS)
    svg.add_rect(MARGIN_X + 36, card_y + 36, 134, 36, rx=18, ry=18, fill=HEX_IRIS_LIGHT)
    svg.add_text("THE LESSON", MARGIN_X + 54, card_y + 44, font_size=15, font_weight="700", fill=HEX_IRIS)
    
    lesson = "When your brain has to remember 15 client measurements, 4 pickup dates, and 3 fabric balances, mistakes are inevitable. A digital platform removes mental clutter so you can focus on pure craft."
    draw_wrapped_text(draw, lesson, get_font("SpaceGrotesk-Regular.ttf", 23, weight=500), SLATE_LIGHT, MARGIN_X + 36, card_y + 96, max_width=CONTENT_W - 72, line_spacing=8)
    svg.add_wrapped_text(lesson, MARGIN_X + 36, card_y + 96, CONTENT_W - 72, font_size=23, font_weight="500", fill=HEX_SLATE_LIGHT, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=False)
    save_dual(canvas, svg, "flyer-31-tip-01-dont-rely-on-memory")


def make_flyer_32():
    # Flyer 32: Fashion business tip #02 (Dark Mode — Educational)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="FASHION BUSINESS TIP #02")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 210
    draw.text((MARGIN_X, top_y), "Know where every", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=PAPER)
    draw.text((MARGIN_X, top_y + 86), "order", font=get_font("InstrumentSerif-Italic.ttf", 102), fill=MINT)
    draw.text((MARGIN_X + 230, top_y + 92), "stands.", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=PAPER)
    draw.rounded_rectangle([MARGIN_X, top_y + 196, MARGIN_X + 90, top_y + 202], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Know where every", MARGIN_X, top_y, font_size=74, font_weight="700", fill=HEX_PAPER)
    svg.add_text("order", MARGIN_X, top_y + 86, font_family="'Instrument Serif', serif", font_size=102, font_style="italic", fill=HEX_MINT)
    svg.add_text("stands.", MARGIN_X + 230, top_y + 92, font_size=74, font_weight="700", fill=HEX_PAPER)
    svg.add_rect(MARGIN_X, top_y + 196, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    sup_y = top_y + 226
    draw_wrapped_text(draw, "Having a clear view of your orders helps you stay organized and manage your workload.",
                      get_font("SpaceGrotesk-Bold.ttf", 32, weight=700), PAPER, MARGIN_X, sup_y, max_width=CONTENT_W, line_spacing=10)
    svg.add_wrapped_text("Having a clear view of your orders helps you stay organized and manage your workload.",
                         MARGIN_X, sup_y, CONTENT_W, font_size=32, font_weight="700", fill=HEX_PAPER, line_spacing=10)
    
    card_y = sup_y + 160
    card_h = 420
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    
    tip_cards = [
        ("FABRIC SOURCED", "Knowing materials are in the studio prevents last-minute scrambles.", MINT, HEX_MINT),
        ("PATTERN & SEWING", "Clear assignment to tailors means zero idle machines.", TERRACOTTA, HEX_TERRACOTTA),
        ("FITTING & PRESSING", "Milestones scheduled in advance guarantee on-time pickup.", MINT, HEX_MINT)
    ]
    for idx, (stage, desc, col, hex_c) in enumerate(tip_cards):
        cy = card_y + 36 + idx * 118
        draw.rounded_rectangle([MARGIN_X + 24, cy, MARGIN_X + CONTENT_W - 24, cy + 98], radius=16, fill=INK, outline=BORDER_DARK, width=1)
        draw_check_disc(draw, MARGIN_X + 54, cy + 30, r=14, bg=col, check_color=INK)
        draw.text((MARGIN_X + 86, cy + 18), stage, font=get_font("SpaceGrotesk-Bold.ttf", 20, weight=700), fill=col)
        draw.text((MARGIN_X + 86, cy + 50), desc, font=get_font("SpaceGrotesk-Regular.ttf", 17, weight=500), fill=SLATE_DARK)
        
        svg.add_rect(MARGIN_X + 24, cy, CONTENT_W - 48, 98, rx=16, ry=16, fill=HEX_INK, stroke=HEX_BORDER_DARK, stroke_width=1)
        svg.add_check_disc(MARGIN_X + 54, cy + 30, r=14, bg=hex_c, check_color=HEX_INK)
        svg.add_text(stage, MARGIN_X + 86, cy + 18, font_size=20, font_weight="700", fill=hex_c)
        svg.add_text(desc, MARGIN_X + 86, cy + 50, font_size=17, font_weight="500", fill=HEX_SLATE_DARK)
        
    draw_footer(canvas, svg, is_dark=True)
    save_dual(canvas, svg, "flyer-32-tip-02-know-where-every-order-stands")


def make_flyer_33():
    # Flyer 33: Fashion business tip #03 (Light Mode — Customer Data is an Asset)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="FASHION BUSINESS TIP #03")
    draw = ImageDraw.Draw(canvas)
    
    head_x = MARGIN_X
    head_y = 196
    draw.text((head_x, head_y), "Your customer", font=get_font("SpaceGrotesk-Bold.ttf", 72, weight=700), fill=INK)
    draw.text((head_x, head_y + 82), "data is an", font=get_font("SpaceGrotesk-Bold.ttf", 72, weight=700), fill=INK)
    draw.text((head_x + 360, head_y + 74), "asset.", font=get_font("InstrumentSerif-Italic.ttf", 102), fill=IRIS)
    draw.rounded_rectangle([head_x, head_y + 188, head_x + 90, head_y + 194], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Your customer", head_x, head_y, font_size=72, font_weight="700", fill=HEX_INK)
    svg.add_text("data is an", head_x, head_y + 82, font_size=72, font_weight="700", fill=HEX_INK)
    svg.add_text("asset.", head_x + 360, head_y + 74, font_family="'Instrument Serif', serif", font_size=102, font_style="italic", fill=HEX_IRIS)
    svg.add_rect(head_x, head_y + 188, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    # Sharp Cutout on right (African male tailor with measuring tape)
    cutout_path = NOBG_DIR / "tailor_portrait_shrug_nobg.png"
    if cutout_path.exists():
        cutout = Image.open(cutout_path).convert("RGBA")
        cw, ch = cutout.size
        cutout_torso = cutout.crop((int(cw * 0.12), 0, int(cw * 0.88), int(ch * 0.62)))
        tw, th = cutout_torso.size
        target_h = 560
        target_w = int(tw * (target_h / th))
        cutout_res = cutout_torso.resize((target_w, target_h), Image.Resampling.LANCZOS)
        img_x = WIDTH - MARGIN_X - target_w + 10
        img_y = 940 - target_h
        canvas.paste(cutout_res, (img_x, img_y), cutout_res)
        
        tmp_cutout = OUTPUT_DIR / ".tmp_cutout_f33.png"
        cutout_res.save(tmp_cutout)
        svg.add_image_base64(tmp_cutout, img_x, img_y, target_w, target_h)
        try:
            tmp_cutout.unlink()
        except Exception:
            pass
            
    pills_y = 440
    pills = ["Accurate measurement profiles", "Past order history & fabrics", "Repeat booking confidence"]
    for idx, p_text in enumerate(pills):
        py = pills_y + idx * 76
        draw.rounded_rectangle([head_x, py, head_x + 390, py + 60], radius=30, fill=WHITE, outline=BORDER_LIGHT, width=2)
        draw_check_disc(draw, head_x + 30, py + 30, r=14, bg=IRIS, check_color=WHITE)
        draw.text((head_x + 58, py + 18), p_text, font=get_font("SpaceGrotesk-Bold.ttf", 18, weight=700), fill=INK)
        
        svg.add_rect(head_x, py, 390, 60, rx=30, ry=30, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
        svg.add_check_disc(head_x + 30, py + 30, r=14, bg=HEX_IRIS, check_color=HEX_WHITE)
        svg.add_text(p_text, head_x + 58, py + 18, font_size=18, font_weight="700", fill=HEX_INK)
        
    sub_y = pills_y + 260
    draw_wrapped_text(draw, "Keep customer records organized. Build better relationships. Run your business with clarity.",
                      get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), INK, head_x, sub_y, max_width=400, line_spacing=8)
    svg.add_wrapped_text("Keep customer records organized. Build better relationships. Run your business with clarity.",
                         head_x, sub_y, 400, font_size=24, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    card_x = MARGIN_X
    card_y = 940
    card_w = CONTENT_W
    card_h = 160
    draw.rounded_rectangle([card_x, card_y, card_x + card_w, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    draw.text((card_x + 36, card_y + 28), "REPEAT REVENUE COMES FROM MEMORY", font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=TERRACOTTA)
    draw_wrapped_text(draw, "When a client orders an anniversary suit 8 months later, greeting them with their exact measurements wins loyalty forever.",
                      get_font("SpaceGrotesk-Bold.ttf", 23, weight=700), INK, card_x + 36, card_y + 64, max_width=card_w - 72, line_spacing=8)
    
    svg.add_rect(card_x, card_y, card_w, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    svg.add_text("REPEAT REVENUE COMES FROM MEMORY", card_x + 36, card_y + 28, font_size=15, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_wrapped_text("When a client orders an anniversary suit 8 months later, greeting them with their exact measurements wins loyalty forever.",
                         card_x + 36, card_y + 64, card_w - 72, font_size=23, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=False)
    save_dual(canvas, svg, "flyer-33-tip-03-customer-info-is-an-asset")


def make_flyer_34():
    # Flyer 34: Fashion business tip #04 (Dark Mode — Creativity over Admin)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="FASHION BUSINESS TIP #04")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 210
    draw.text((MARGIN_X, top_y), "Don't let admin", font=get_font("SpaceGrotesk-Bold.ttf", 72, weight=700), fill=PAPER)
    draw.text((MARGIN_X, top_y + 86), "take over your", font=get_font("SpaceGrotesk-Bold.ttf", 72, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 540, top_y + 76), "creativity.", font=get_font("InstrumentSerif-Italic.ttf", 102), fill=MINT)
    draw.rounded_rectangle([MARGIN_X, top_y + 196, MARGIN_X + 90, top_y + 202], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Don't let admin", MARGIN_X, top_y, font_size=72, font_weight="700", fill=HEX_PAPER)
    svg.add_text("take over your", MARGIN_X, top_y + 86, font_size=72, font_weight="700", fill=HEX_PAPER)
    svg.add_text("creativity.", MARGIN_X + 540, top_y + 76, font_family="'Instrument Serif', serif", font_size=102, font_style="italic", fill=HEX_MINT)
    svg.add_rect(MARGIN_X, top_y + 196, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    sup_y = top_y + 226
    draw_wrapped_text(draw, "Build simple systems that make your daily work easier to manage.",
                      get_font("SpaceGrotesk-Bold.ttf", 34, weight=700), PAPER, MARGIN_X, sup_y, max_width=CONTENT_W, line_spacing=10)
    svg.add_wrapped_text("Build simple systems that make your daily work easier to manage.",
                         MARGIN_X, sup_y, CONTENT_W, font_size=34, font_weight="700", fill=HEX_PAPER, line_spacing=10)
    
    card_y = sup_y + 160
    card_h = 360
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    
    points = [
        "Automate measurement storage rather than searching jotters",
        "Track orders on a visual pipeline rather than answering constant 'Where is my cloth?' calls",
        "Record payment receipts digitally so you never dispute deposits with clients",
        "Keep staff accountable with clear garment stages"
    ]
    for idx, pt in enumerate(points):
        py = card_y + 36 + idx * 76
        draw_check_disc(draw, MARGIN_X + 54, py + 16, r=14, bg=MINT, check_color=INK)
        draw.text((MARGIN_X + 88, py + 4), pt, font=get_font("SpaceGrotesk-Bold.ttf", 20, weight=700), fill=PAPER)
        svg.add_check_disc(MARGIN_X + 54, py + 16, r=14, bg=HEX_MINT, check_color=HEX_INK)
        svg.add_text(pt, MARGIN_X + 88, py + 4, font_size=20, font_weight="700", fill=HEX_PAPER)
        
    draw_footer(canvas, svg, is_dark=True)
    save_dual(canvas, svg, "flyer-34-tip-04-creativity-over-admin")


def make_flyer_35():
    # Flyer 35: Ready for the next level? (Light Mode, Studio Photo)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="SCALE YOUR STUDIO")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Ready for the", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.text((MARGIN_X, top_y + 86), "next", font=get_font("InstrumentSerif-Italic.ttf", 102), fill=IRIS)
    draw.text((MARGIN_X + 210, top_y + 92), "level?", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.rounded_rectangle([MARGIN_X, top_y + 196, MARGIN_X + 90, top_y + 202], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Ready for the", MARGIN_X, top_y, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_text("next", MARGIN_X, top_y + 86, font_family="'Instrument Serif', serif", font_size=102, font_style="italic", fill=HEX_IRIS)
    svg.add_text("level?", MARGIN_X + 210, top_y + 92, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_rect(MARGIN_X, top_y + 196, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    card_y = top_y + 220
    card_h = 510
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    # Flyer 35 image: Confident fashion designer
    fit_and_paste_image(canvas, svg, "fashion_designer_portrait.jpg", (MARGIN_X + 10, card_y + 10, CONTENT_W - 20, card_h - 20), radius=18)
    
    bot_y = card_y + card_h + 30
    draw.rounded_rectangle([MARGIN_X, bot_y, MARGIN_X + CONTENT_W, bot_y + 150], radius=20, fill=WHITE, outline=BORDER_LIGHT, width=2)
    draw.text((MARGIN_X + 36, bot_y + 28), "PREPARE TO SCALE WITH CONFIDENCE", font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=TERRACOTTA)
    draw_wrapped_text(draw, "Give your fashion business the structure it needs to grow. Manage 50 or 500 orders without breaking a sweat.",
                      get_font("SpaceGrotesk-Bold.ttf", 24, weight=700), INK, MARGIN_X + 36, bot_y + 64, max_width=CONTENT_W - 72, line_spacing=8)
    
    svg.add_rect(MARGIN_X, bot_y, CONTENT_W, 150, rx=20, ry=20, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    svg.add_text("PREPARE TO SCALE WITH CONFIDENCE", MARGIN_X + 36, bot_y + 28, font_size=15, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_wrapped_text("Give your fashion business the structure it needs to grow. Manage 50 or 500 orders without breaking a sweat.",
                         MARGIN_X + 36, bot_y + 64, CONTENT_W - 72, font_size=24, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=False, left_text="Take a look at AtelierDesk.")
    save_dual(canvas, svg, "flyer-35-ready-for-the-next-level")


def make_flyer_36():
    # Flyer 36: This is what better business management looks like (Dark Mode, Platform Showcase)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="PLATFORM SHOWCASE")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "This is what better business", font=get_font("SpaceGrotesk-Bold.ttf", 54, weight=700), fill=PAPER)
    draw.text((MARGIN_X, top_y + 68), "management can", font=get_font("SpaceGrotesk-Bold.ttf", 54, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 440, top_y + 58), "look like.", font=get_font("InstrumentSerif-Italic.ttf", 74), fill=MINT)
    draw.rounded_rectangle([MARGIN_X, top_y + 160, MARGIN_X + 90, top_y + 166], radius=3, fill=TERRACOTTA)
    
    svg.add_text("This is what better business", MARGIN_X, top_y, font_size=54, font_weight="700", fill=HEX_PAPER)
    svg.add_text("management can", MARGIN_X, top_y + 68, font_size=54, font_weight="700", fill=HEX_PAPER)
    svg.add_text("look like.", MARGIN_X + 440, top_y + 58, font_family="'Instrument Serif', serif", font_size=74, font_style="italic", fill=HEX_MINT)
    svg.add_rect(MARGIN_X, top_y + 160, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    # Desktop Mockup Container
    card_y = top_y + 180
    card_h = 560
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    
    # Header inside Mockup
    draw.rounded_rectangle([MARGIN_X + 24, card_y + 24, MARGIN_X + CONTENT_W - 24, card_y + 80], radius=14, fill=INK)
    draw.text((MARGIN_X + 48, card_y + 42), "STITCHFLOW DASHBOARD  ·  ATELIER OVERVIEW", font=get_font("SpaceGrotesk-Bold.ttf", 16, weight=700), fill=MINT)
    svg.add_rect(MARGIN_X + 24, card_y + 24, CONTENT_W - 48, 56, rx=14, ry=14, fill=HEX_INK)
    svg.add_text("STITCHFLOW DASHBOARD  ·  ATELIER OVERVIEW", MARGIN_X + 48, card_y + 42, font_size=16, font_weight="700", fill=HEX_MINT)
    
    # 3 Stat Cards inside Dashboard
    stats = [
        ("ACTIVE ORDERS", "38 In Production", MINT, HEX_MINT),
        ("SAVED PROFILES", "142 Measurement Profiles", PAPER, HEX_PAPER),
        ("FITTINGS THIS WEEK", "9 Scheduled Appointments", TERRACOTTA, HEX_TERRACOTTA)
    ]
    for idx, (head, val, col, hex_c) in enumerate(stats):
        sy = card_y + 104 + idx * 136
        draw.rounded_rectangle([MARGIN_X + 24, sy, MARGIN_X + CONTENT_W - 24, sy + 116], radius=16, fill=INK, outline=BORDER_DARK, width=1)
        draw.text((MARGIN_X + 48, sy + 24), head, font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=col)
        draw.text((MARGIN_X + 48, sy + 58), val, font=get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), fill=PAPER)
        
        svg.add_rect(MARGIN_X + 24, sy, CONTENT_W - 48, 116, rx=16, ry=16, fill=HEX_INK, stroke=HEX_BORDER_DARK, stroke_width=1)
        svg.add_text(head, MARGIN_X + 48, sy + 24, font_size=15, font_weight="700", fill=hex_c)
        svg.add_text(val, MARGIN_X + 48, sy + 58, font_size=26, font_weight="700", fill=HEX_PAPER)
        
    bot_y = card_y + card_h + 30
    draw_wrapped_text(draw, "Discover a platform designed around the everyday needs of fashion businesses.",
                      get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), PAPER, MARGIN_X, bot_y, max_width=CONTENT_W, line_spacing=8)
    svg.add_wrapped_text("Discover a platform designed around the everyday needs of fashion businesses.",
                         MARGIN_X, bot_y, CONTENT_W, font_size=26, font_weight="700", fill=HEX_PAPER, line_spacing=8)
    
    draw_footer(canvas, svg, is_dark=True, left_text="Explore AtelierDesk today.")
    save_dual(canvas, svg, "flyer-36-what-better-management-looks-like")


def make_flyer_37():
    # Flyer 37: Solo designer or growing team? (Light Mode, Split Layout)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="BUILT FOR EVERY STAGE")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Solo designer or", font=get_font("SpaceGrotesk-Bold.ttf", 64, weight=700), fill=INK)
    draw.text((MARGIN_X, top_y + 76), "growing", font=get_font("InstrumentSerif-Italic.ttf", 94), fill=IRIS)
    draw.text((MARGIN_X + 310, top_y + 82), "team?", font=get_font("SpaceGrotesk-Bold.ttf", 64, weight=700), fill=INK)
    draw.rounded_rectangle([MARGIN_X, top_y + 176, MARGIN_X + 90, top_y + 182], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Solo designer or", MARGIN_X, top_y, font_size=64, font_weight="700", fill=HEX_INK)
    svg.add_text("growing", MARGIN_X, top_y + 76, font_family="'Instrument Serif', serif", font_size=94, font_style="italic", fill=HEX_IRIS)
    svg.add_text("team?", MARGIN_X + 310, top_y + 82, font_size=64, font_weight="700", fill=HEX_INK)
    svg.add_rect(MARGIN_X, top_y + 176, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    # 2 Complementary Split Cards
    card_y = top_y + 204
    card_h = 540
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    
    half_w = (CONTENT_W - 36) // 2
    # Left: Solo
    lx = MARGIN_X + 18
    draw.rounded_rectangle([lx, card_y + 18, lx + half_w, card_y + card_h - 18], radius=18, fill=PAPER)
    fit_and_paste_image(canvas, svg, "tailor_portrait_shrug.jpg", (lx + 8, card_y + 26, half_w - 16, 300), radius=12)
    draw.text((lx + 20, card_y + 350), "FOR SOLO DESIGNERS", font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=TERRACOTTA)
    draw.text((lx + 20, card_y + 380), "Keep every client measurement and order in your pocket without an assistant.", font=get_font("SpaceGrotesk-Regular.ttf", 17, weight=500), fill=SLATE_LIGHT)
    
    svg.add_rect(lx, card_y + 18, half_w, card_h - 36, rx=18, ry=18, fill=HEX_PAPER)
    svg.add_text("FOR SOLO DESIGNERS", lx + 20, card_y + 350, font_size=15, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_text("Keep every client measurement and order in your pocket without an assistant.", lx + 20, card_y + 380, font_size=17, font_weight="500", fill=HEX_SLATE_LIGHT)
    
    # Right: Growing Team
    rx = MARGIN_X + 18 + half_w + 18
    draw.rounded_rectangle([rx, card_y + 18, rx + half_w, card_y + card_h - 18], radius=18, fill=IRIS_LIGHT)
    fit_and_paste_image(canvas, svg, "luxury_fashion_atelier.jpg", (rx + 8, card_y + 26, half_w - 16, 300), radius=12)
    draw.text((rx + 20, card_y + 350), "FOR GROWING ATELIERS", font=get_font("SpaceGrotesk-Bold.ttf", 15, weight=700), fill=IRIS)
    draw.text((rx + 20, card_y + 380), "Delegate patterns to cutters, assign tailors, and track completion dates.", font=get_font("SpaceGrotesk-Bold.ttf", 17, weight=700), fill=INK)
    
    svg.add_rect(rx, card_y + 18, half_w, card_h - 36, rx=18, ry=18, fill=HEX_IRIS_LIGHT)
    svg.add_text("FOR GROWING ATELIERS", rx + 20, card_y + 350, font_size=15, font_weight="700", fill=HEX_IRIS)
    svg.add_text("Delegate patterns to cutters, assign tailors, and track completion dates.", rx + 20, card_y + 380, font_size=17, font_weight="700", fill=HEX_INK)
    
    bot_y = card_y + card_h + 30
    draw.text((MARGIN_X, bot_y), "Your fashion business deserves a more organized way to work.", font=get_font("SpaceGrotesk-Bold.ttf", 26, weight=700), fill=INK)
    svg.add_text("Your fashion business deserves a more organized way to work.", MARGIN_X, bot_y, font_size=26, font_weight="700", fill=HEX_INK)
    
    draw_footer(canvas, svg, is_dark=False, left_text="Discover AtelierDesk.")
    save_dual(canvas, svg, "flyer-37-solo-designer-or-growing-team")


def make_flyer_38():
    # Flyer 38: The future of fashion business management (Dark Mode, Futuristic)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), INK)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_INK)
    draw_header(canvas, svg, is_dark=True, pill_text="THE FUTURE OF FASHION")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 210
    draw.text((MARGIN_X, top_y), "The future of fashion", font=get_font("SpaceGrotesk-Bold.ttf", 64, weight=700), fill=PAPER)
    draw.text((MARGIN_X, top_y + 78), "management is", font=get_font("SpaceGrotesk-Bold.ttf", 64, weight=700), fill=PAPER)
    draw.text((MARGIN_X + 490, top_y + 68), "more", font=get_font("InstrumentSerif-Italic.ttf", 88), fill=MINT)
    draw.text((MARGIN_X, top_y + 158), "organized.", font=get_font("SpaceGrotesk-Bold.ttf", 64, weight=700), fill=MINT)
    draw.rounded_rectangle([MARGIN_X, top_y + 250, MARGIN_X + 90, top_y + 256], radius=3, fill=TERRACOTTA)
    
    svg.add_text("The future of fashion", MARGIN_X, top_y, font_size=64, font_weight="700", fill=HEX_PAPER)
    svg.add_text("management is", MARGIN_X, top_y + 78, font_size=64, font_weight="700", fill=HEX_PAPER)
    svg.add_text("more", MARGIN_X + 490, top_y + 68, font_family="'Instrument Serif', serif", font_size=88, font_style="italic", fill=HEX_MINT)
    svg.add_text("organized.", MARGIN_X, top_y + 158, font_size=64, font_weight="700", fill=HEX_MINT)
    svg.add_rect(MARGIN_X, top_y + 250, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    sup_y = top_y + 280
    draw_wrapped_text(draw, "Discover a smarter way to manage the business behind your creativity.",
                      get_font("SpaceGrotesk-Bold.ttf", 34, weight=700), PAPER, MARGIN_X, sup_y, max_width=CONTENT_W, line_spacing=10)
    svg.add_wrapped_text("Discover a smarter way to manage the business behind your creativity.",
                         MARGIN_X, sup_y, CONTENT_W, font_size=34, font_weight="700", fill=HEX_PAPER, line_spacing=10)
    
    # Modern Geometric Tech Canvas
    card_y = sup_y + 160
    card_h = 360
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=INK_CARD, outline=BORDER_DARK, width=1)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_INK_CARD, stroke=HEX_BORDER_DARK, stroke_width=1)
    
    tech_pillars = [
        ("INSTANT CLIENT LOOKUP", "Access body measurements, fitting feedback and fabric notes on any device."),
        ("REAL-TIME ORDER STAGES", "Every tailor knows what to work on. Every garment tracked to completion."),
        ("EFFORTLESS CASHFLOW", "Invoicing, partial deposits and final receipts clear with zero confusion.")
    ]
    for idx, (title, desc) in enumerate(tech_pillars):
        ty = card_y + 36 + idx * 104
        draw.rounded_rectangle([MARGIN_X + 24, ty, MARGIN_X + CONTENT_W - 24, ty + 88], radius=16, fill=INK, outline=BORDER_DARK, width=1)
        draw.text((MARGIN_X + 48, ty + 18), title, font=get_font("SpaceGrotesk-Bold.ttf", 18, weight=700), fill=MINT)
        draw.text((MARGIN_X + 48, ty + 48), desc, font=get_font("SpaceGrotesk-Regular.ttf", 17, weight=500), fill=SLATE_DARK)
        
        svg.add_rect(MARGIN_X + 24, ty, CONTENT_W - 48, 88, rx=16, ry=16, fill=HEX_INK, stroke=HEX_BORDER_DARK, stroke_width=1)
        svg.add_text(title, MARGIN_X + 48, ty + 18, font_size=18, font_weight="700", fill=HEX_MINT)
        svg.add_text(desc, MARGIN_X + 48, ty + 48, font_size=17, font_weight="500", fill=HEX_SLATE_DARK)
        
    draw_footer(canvas, svg, is_dark=True, left_text="Meet AtelierDesk.")
    save_dual(canvas, svg, "flyer-38-future-of-fashion-management")


def make_flyer_39():
    # Flyer 39: Have you discovered AtelierDesk yet? (Light Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), PAPER)
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_PAPER)
    draw_header(canvas, svg, is_dark=False, pill_text="DISCOVER STITCHFLOW")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 190
    draw.text((MARGIN_X, top_y), "Have you", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.text((MARGIN_X + 340, top_y - 6), "discovered", font=get_font("InstrumentSerif-Italic.ttf", 98), fill=IRIS)
    draw.text((MARGIN_X, top_y + 88), "AtelierDesk yet?", font=get_font("SpaceGrotesk-Bold.ttf", 74, weight=700), fill=INK)
    draw.rounded_rectangle([MARGIN_X, top_y + 196, MARGIN_X + 90, top_y + 202], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Have you", MARGIN_X, top_y, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_text("discovered", MARGIN_X + 340, top_y - 6, font_family="'Instrument Serif', serif", font_size=98, font_style="italic", fill=HEX_IRIS)
    svg.add_text("AtelierDesk yet?", MARGIN_X, top_y + 88, font_size=74, font_weight="700", fill=HEX_INK)
    svg.add_rect(MARGIN_X, top_y + 196, 90, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    sub_y = top_y + 226
    draw_wrapped_text(draw, "A fashion business management platform designed to help you organize your business operations.",
                      get_font("SpaceGrotesk-Bold.ttf", 32, weight=700), INK, MARGIN_X, sub_y, max_width=CONTENT_W, line_spacing=10)
    svg.add_wrapped_text("A fashion business management platform designed to help you organize your business operations.",
                         MARGIN_X, sub_y, CONTENT_W, font_size=32, font_weight="700", fill=HEX_INK, line_spacing=10)
    
    card_y = sub_y + 160
    card_h = 500
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    fit_and_paste_image(canvas, svg, "hands_calculator_ledger_tape.jpg", (MARGIN_X + 10, card_y + 10, CONTENT_W - 20, card_h - 20), radius=18)
    
    # CTA pill inside
    draw.rounded_rectangle([MARGIN_X + 44, card_y + card_h - 100, MARGIN_X + CONTENT_W - 44, card_y + card_h - 30], radius=20, fill=IRIS)
    draw.text((MARGIN_X + 80, card_y + card_h - 76), "EXPLORE THE PLATFORM  ·  @atelierdeskapp", font=get_font("SpaceGrotesk-Bold.ttf", 22, weight=700), fill=WHITE)
    svg.add_rect(MARGIN_X + 44, card_y + card_h - 100, CONTENT_W - 88, 70, rx=20, ry=20, fill=HEX_IRIS)
    svg.add_text("EXPLORE THE PLATFORM  ·  @atelierdeskapp", MARGIN_X + 80, card_y + card_h - 76, font_size=22, font_weight="700", fill=HEX_WHITE)
    
    draw_footer(canvas, svg, is_dark=False, left_text="Explore the platform.")
    save_dual(canvas, svg, "flyer-39-have-you-discovered-atelierdesk")


def make_flyer_40():
    # Flyer 40: Your fashion business. Your next chapter. (Grand Finale, Brand Iris Mode)
    canvas = Image.new("RGBA", (WIDTH, HEIGHT), IRIS_DEEP)
    yy, xx = np.mgrid[0:HEIGHT, 0:WIDTH]
    cx, cy = WIDTH // 2, HEIGHT * 0.45
    dist = np.sqrt(((xx - cx) / (WIDTH * 0.7)) ** 2 + ((yy - cy) / (HEIGHT * 0.6)) ** 2)
    glow = np.clip(1.0 - dist, 0.0, 1.0) ** 2.0
    r = IRIS_DEEP[0] + glow * (IRIS[0] - IRIS_DEEP[0]) * 1.5
    g = IRIS_DEEP[1] + glow * (IRIS[1] - IRIS_DEEP[1]) * 1.5
    b = IRIS_DEEP[2] + glow * (IRIS[2] - IRIS_DEEP[2]) * 1.5
    rgb = np.stack([r, g, b], axis=-1).clip(0, 255).astype(np.uint8)
    canvas = Image.fromarray(rgb, "RGB").convert("RGBA")
    
    svg = SVGBuilder(WIDTH, HEIGHT, HEX_IRIS_DEEP)
    draw_header(canvas, svg, is_dark=True, pill_text="GET STARTED TODAY")
    draw = ImageDraw.Draw(canvas)
    
    top_y = 200
    draw.text((MARGIN_X, top_y), "Your fashion business.", font=get_font("SpaceGrotesk-Bold.ttf", 64, weight=700), fill=WHITE)
    draw.text((MARGIN_X, top_y + 76), "Your", font=get_font("SpaceGrotesk-Bold.ttf", 64, weight=700), fill=WHITE)
    draw.text((MARGIN_X + 160, top_y + 68), "next chapter.", font=get_font("InstrumentSerif-Italic.ttf", 88), fill=MINT)
    draw.rounded_rectangle([MARGIN_X, top_y + 172, MARGIN_X + 110, top_y + 178], radius=3, fill=TERRACOTTA)
    
    svg.add_text("Your fashion business.", MARGIN_X, top_y, font_size=64, font_weight="700", fill=HEX_WHITE)
    svg.add_text("Your", MARGIN_X, top_y + 76, font_size=64, font_weight="700", fill=HEX_WHITE)
    svg.add_text("next chapter.", MARGIN_X + 160, top_y + 68, font_family="'Instrument Serif', serif", font_size=88, font_style="italic", fill=HEX_MINT)
    svg.add_rect(MARGIN_X, top_y + 172, 110, 6, rx=3, ry=3, fill=HEX_TERRACOTTA)
    
    # Main Grand Announcement Card
    card_y = top_y + 204
    card_h = 630
    draw.rounded_rectangle([MARGIN_X, card_y, MARGIN_X + CONTENT_W, card_y + card_h], radius=24, fill=WHITE, outline=BORDER_LIGHT, width=2)
    svg.add_rect(MARGIN_X, card_y, CONTENT_W, card_h, rx=24, ry=24, fill=HEX_WHITE, stroke=HEX_BORDER_LIGHT, stroke_width=2)
    
    draw.text((MARGIN_X + 44, card_y + 40), "THE PLATFORM FOR FASHION STUDIOS", font=get_font("SpaceGrotesk-Bold.ttf", 17, weight=700), fill=TERRACOTTA)
    draw.text((MARGIN_X + 44, card_y + 78), "BRING MORE ORGANIZATION TO YOUR WORK.", font=get_font("SpaceGrotesk-Bold.ttf", 36, weight=700), fill=INK)
    svg.add_text("THE PLATFORM FOR FASHION STUDIOS", MARGIN_X + 44, card_y + 40, font_size=17, font_weight="700", fill=HEX_TERRACOTTA)
    svg.add_text("BRING MORE ORGANIZATION TO YOUR WORK.", MARGIN_X + 44, card_y + 78, font_size=36, font_weight="700", fill=HEX_INK)
    
    draw_wrapped_text(draw, "Stop letting scattered messages, paper notes, and unconfirmed payments slow down your fashion journey. AtelierDesk gives your talent the structure it deserves.",
                      get_font("SpaceGrotesk-Bold.ttf", 23, weight=700), INK, MARGIN_X + 44, card_y + 144, max_width=CONTENT_W - 88, line_spacing=8)
    svg.add_wrapped_text("Stop letting scattered messages, paper notes, and unconfirmed payments slow down your fashion journey. AtelierDesk gives your talent the structure it deserves.",
                         MARGIN_X + 44, card_y + 144, CONTENT_W - 88, font_size=23, font_weight="700", fill=HEX_INK, line_spacing=8)
    
    pillars = [
        "Store customer measurements & body profiles digitally",
        "Track garment progress from pattern drafting to fitting",
        "Clear deposit receipts, balance tracking & delivery alerts"
    ]
    for idx, p_text in enumerate(pillars):
        py = card_y + 260 + idx * 56
        draw_check_disc(draw, MARGIN_X + 58, py + 12, r=14, bg=IRIS, check_color=WHITE)
        draw.text((MARGIN_X + 88, py), p_text, font=get_font("SpaceGrotesk-Bold.ttf", 22, weight=700), fill=INK)
        svg.add_check_disc(MARGIN_X + 58, py + 12, r=14, bg=HEX_IRIS, check_color=HEX_WHITE)
        svg.add_text(p_text, MARGIN_X + 88, py, font_size=22, font_weight="700", fill=HEX_INK)
        
    # Big Call-To-Action Button
    btn_w = CONTENT_W - 88
    btn_h = 76
    btn_x = MARGIN_X + 44
    btn_y = card_y + card_h - 110
    draw.rounded_rectangle([btn_x, btn_y, btn_x + btn_w, btn_y + btn_h], radius=20, fill=IRIS)
    draw.text((btn_x + 64, btn_y + 24), "GET STARTED TODAY  ·  @atelierdeskapp", font=get_font("SpaceGrotesk-Bold.ttf", 25, weight=700), fill=WHITE)
    svg.add_rect(btn_x, btn_y, btn_w, btn_h, rx=20, ry=20, fill=HEX_IRIS)
    svg.add_text("GET STARTED TODAY  ·  @atelierdeskapp", btn_x + 64, btn_y + 24, font_size=25, font_weight="700", fill=HEX_WHITE)
    
    draw_footer(canvas, svg, is_dark=True, left_text="Link in bio · @atelierdeskapp")
    save_dual(canvas, svg, "flyer-40-your-business-your-next-chapter")


def main():
    print("=== Generating All 40 AtelierDesk Campaign Flyers (PNG + SVG for CorelDraw) ===")
    make_flyer_01()
    make_flyer_02()
    make_flyer_03()
    make_flyer_04()
    make_flyer_05()
    make_flyer_06()
    make_flyer_07()
    make_flyer_08()
    make_flyer_09()
    make_flyer_10()
    make_flyer_11()
    make_flyer_12()
    make_flyer_13()
    make_flyer_14()
    make_flyer_15()
    make_flyer_16()
    make_flyer_17()
    make_flyer_18()
    make_flyer_19()
    make_flyer_20()
    make_flyer_21()
    make_flyer_22()
    make_flyer_23()
    make_flyer_24()
    make_flyer_25()
    make_flyer_26()
    make_flyer_27()
    make_flyer_28()
    make_flyer_29()
    make_flyer_30()
    make_flyer_31()
    make_flyer_32()
    make_flyer_33()
    make_flyer_34()
    make_flyer_35()
    make_flyer_36()
    make_flyer_37()
    make_flyer_38()
    make_flyer_39()
    make_flyer_40()
    print("=== All 40 Flyers Generated Successfully in both PNG and SVG! ===")


if __name__ == "__main__":
    main()
