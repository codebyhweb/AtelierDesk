"""
AtelierDesk Complete 40-Flyer Campaign Generator
Accurately implementing the Billboxx Design System:
- Bold grotesque sans (Space Grotesk Bold) + flowing editorial italic serif accents (Instrument Serif Italic)
- Distinct, varied photography across all photo flyers (No repeating the same photo!)
- Subtle procedural halftone dot screen texture on photo flyers (Zine/editorial print effect)
- Vibrant sticker outline / contour around cutout subjects
- Speech bubbles with pointer tails and curved connector arrows
- Highlight cards with top-left overlapping asterisk (*) badge
- Dual export: 1080x1350 High-Res PNG + CorelDraw-compatible Vector SVG with native <text> tags
"""

import os
import io
import base64
import math
from PIL import Image, ImageDraw, ImageFont, ImageFilter

W, H = 1080, 1350

# Colors
DEEP_FOREST = "#0A241D"
DEEP_INK = "#0D1815"
PAPER_WHITE = "#FFFFFF"
PAPER_CREAM = "#FAF8F5"
VIBRANT_MINT = "#10B981"      # Electric Mint (Billboxx lime equivalent)
VIBRANT_EMERALD = "#0E7A66"   # Deep Brand Emerald
TERRACOTTA = "#C0714A"
MUTED_SLATE = "#5C6B66"
WHITE = "#FFFFFF"

# Fonts
FONTS_DIR = "flyers/fonts"
FONT_SANS_BOLD = os.path.join(FONTS_DIR, "SpaceGrotesk-Bold.ttf")
FONT_SANS_REG = os.path.join(FONTS_DIR, "SpaceGrotesk-Regular.ttf")
FONT_SERIF_ITALIC = os.path.join(FONTS_DIR, "InstrumentSerif-Italic.ttf")
FONT_BODY = os.path.join(FONTS_DIR, "Manrope-Regular.ttf")


def get_font(path, size):
    try:
        return ImageFont.truetype(path, int(size))
    except Exception:
        return ImageFont.load_default()


# Halftone texture generator
def apply_halftone(img, spacing=14, max_r=5.0, opacity=0.28):
    rgba = img.convert("RGBA")
    w, h = rgba.size
    gray = img.convert("L")
    dot_layer = Image.new("RGBA", (w, h), (0, 0, 0, 0))
    draw = ImageDraw.Draw(dot_layer)
    for y in range(0, h, spacing):
        for x in range(0, w, spacing):
            lum = gray.getpixel((x, y))
            factor = (255 - lum) / 255.0
            r = max(1.0, factor * max_r)
            alpha = int(255 * opacity * (0.3 + 0.7 * factor))
            draw.ellipse([x - r, y - r, x + r, y + r], fill=(0, 0, 0, alpha))
    return Image.alpha_composite(rgba, dot_layer)


# Sticker contour cutout generator
def make_sticker_cutout(cutout_img, color=(16, 185, 129), border_w=16):
    img = cutout_img.convert("RGBA")
    alpha = img.split()[-1]
    dilated = alpha.filter(ImageFilter.MaxFilter(border_w * 2 + 1))
    sticker = Image.new("RGBA", img.size, (*color[:3], 255))
    sticker.putalpha(dilated)
    return Image.alpha_composite(sticker, img)


class BillboxxCanvas:
    """Handles dual PIL drawing and SVG construction simultaneously"""
    def __init__(self, bg_color=PAPER_WHITE):
        self.bg_color = bg_color
        self.img = Image.new("RGBA", (W, H), bg_color)
        self.draw = ImageDraw.Draw(self.img)
        self.svg_elements = []

    def set_background_image(self, img_path, halftone=True, dim=0.0):
        if os.path.exists(img_path):
            with Image.open(img_path) as bg:
                bg = bg.convert("RGBA")
                # Scale to fill 1080x1350
                scale = max(W / bg.width, H / bg.height)
                nw, nh = int(bg.width * scale), int(bg.height * scale)
                bg_resized = bg.resize((nw, nh), Image.LANCZOS)
                # Center crop
                left = (nw - W) // 2
                top = (nh - H) // 2
                bg_cropped = bg_resized.crop((left, top, left + W, top + H))
                
                if dim > 0:
                    overlay = Image.new("RGBA", (W, H), (0, 0, 0, int(255 * dim)))
                    bg_cropped = Image.alpha_composite(bg_cropped, overlay)
                    
                if halftone:
                    bg_cropped = apply_halftone(bg_cropped)
                    
                self.img = bg_cropped
                self.draw = ImageDraw.Draw(self.img)
                
                # SVG embed
                buf = io.BytesIO()
                bg_cropped.convert("RGB").save(buf, format="JPEG", quality=85)
                b64 = base64.b64encode(buf.getvalue()).decode("ascii")
                self.svg_elements.append(
                    f'<image href="data:image/jpeg;base64,{b64}" x="0" y="0" width="{W}" height="{H}" preserveAspectRatio="xMidYMid slice" />'
                )

    def add_image_cutout(self, img_path, x, y, target_w=None, sticker=True, sticker_color=(16, 185, 129)):
        if os.path.exists(img_path):
            with Image.open(img_path) as cimg:
                cimg = cimg.convert("RGBA")
                if target_w:
                    th = int(cimg.height * (target_w / cimg.width))
                    cimg = cimg.resize((target_w, th), Image.LANCZOS)
                else:
                    target_w, th = cimg.size
                    
                if sticker:
                    cimg = make_sticker_cutout(cimg, color=sticker_color, border_w=14)
                    
                self.img.alpha_composite(cimg, (x, y))
                
                # SVG embed
                buf = io.BytesIO()
                cimg.save(buf, format="PNG")
                b64 = base64.b64encode(buf.getvalue()).decode("ascii")
                self.svg_elements.append(
                    f'<image href="data:image/png;base64,{b64}" x="{x}" y="{y}" width="{target_w}" height="{th}" />'
                )

    def draw_logo(self, x=80, y=1240, theme="light"):
        fill_a = VIBRANT_MINT if theme == "light" else "#4FC3A1"
        fill_b = DEEP_FOREST if theme == "light" else WHITE
        text_color = DEEP_FOREST if theme == "light" else WHITE
        
        sz = 14
        gap = 4
        # Quadrants
        self.draw.rounded_rectangle([x, y, x + sz, y + sz], radius=4, fill=fill_a)
        self.draw.rounded_rectangle([x + sz + gap, y, x + sz * 2 + gap, y + sz], radius=4, fill=fill_b)
        self.draw.rounded_rectangle([x, y + sz + gap, x + sz, y + sz * 2 + gap], radius=4, fill=fill_b)
        self.draw.rounded_rectangle([x + sz + gap, y + sz + gap, x + sz * 2 + gap, y + sz * 2 + gap], radius=4, fill=fill_a)
        
        font = get_font(FONT_SANS_BOLD, 30)
        self.draw.text((x + sz * 2 + gap + 16, y - 2), "AtelierDesk", font=font, fill=text_color)
        
        # SVG
        self.svg_elements.append(f'''
        <g id="atelierdesk-logo">
          <rect x="{x}" y="{y}" width="{sz}" height="{sz}" rx="4" fill="{fill_a}"/>
          <rect x="{x + sz + gap}" y="{y}" width="{sz}" height="{sz}" rx="4" fill="{fill_b}"/>
          <rect x="{x}" y="{y + sz + gap}" width="{sz}" height="{sz}" rx="4" fill="{fill_b}"/>
          <rect x="{x + sz + gap}" y="{y + sz + gap}" width="{sz}" height="{sz}" rx="4" fill="{fill_a}"/>
          <text x="{x + sz * 2 + gap + 16}" y="{y + 24}" font-family="Space Grotesk" font-weight="700" font-size="30" fill="{text_color}" xml:space="preserve">AtelierDesk</text>
        </g>
        ''')

    def draw_minimal_arrow(self, x=950, y=1255, color=DEEP_FOREST):
        font = get_font(FONT_SANS_BOLD, 32)
        self.draw.text((x, y - 10), "->", font=font, fill=color)
        self.svg_elements.append(
            f'<text x="{x}" y="{y + 12}" font-family="Space Grotesk" font-weight="700" font-size="32" fill="{color}">→</text>'
        )

    def draw_asterisk_card(self, x, y, w, h, text_lines, bg_color=VIBRANT_MINT, text_color=WHITE, asterisk_color=DEEP_FOREST):
        self.draw.rounded_rectangle([x, y, x + w, y + h], radius=24, fill=bg_color)
        ast_font = get_font(FONT_SANS_BOLD, 54)
        self.draw.text((x - 16, y - 26), "*", font=ast_font, fill=asterisk_color)
        
        body_font = get_font(FONT_SANS_BOLD, 26)
        curr_y = y + 26
        for line in text_lines:
            self.draw.text((x + 36, curr_y), line, font=body_font, fill=text_color)
            curr_y += 34
            
        svg_lines = "".join([f'<tspan x="{x + 36}" dy="34">{line}</tspan>' for i, line in enumerate(text_lines)])
        self.svg_elements.append(f'''
        <g id="asterisk-card">
          <rect x="{x}" y="{y}" width="{w}" height="{h}" rx="24" fill="{bg_color}"/>
          <text x="{x - 16}" y="{y + 24}" font-family="Space Grotesk" font-weight="700" font-size="54" fill="{asterisk_color}">*</text>
          <text x="{x + 36}" y="{y + 28}" font-family="Space Grotesk" font-weight="700" font-size="26" fill="{text_color}">
            {svg_lines}
          </text>
        </g>
        ''')

    def draw_speech_bubble(self, x, y, w, h, text, font_size=32, bg_color=WHITE, text_color=DEEP_FOREST, 
                           border_color=None, tail_dir="bottom-left", is_serif_italic=False):
        font = get_font(FONT_SERIF_ITALIC if is_serif_italic else FONT_SANS_BOLD, font_size)
        self.draw.rounded_rectangle([x, y, x + w, y + h], radius=24, fill=bg_color, outline=border_color, width=3 if border_color else 0)
        
        # Tail
        if tail_dir == "bottom-left":
            p1, p2, p3 = (x + 40, y + h - 1), (x + 80, y + h - 1), (x + 20, y + h + 30)
        elif tail_dir == "bottom-right":
            p1, p2, p3 = (x + w - 80, y + h - 1), (x + w - 40, y + h - 1), (x + w - 20, y + h + 30)
        else:
            p1, p2, p3 = (x + 40, y + h - 1), (x + 80, y + h - 1), (x + 20, y + h + 30)
            
        self.draw.polygon([p1, p2, p3], fill=bg_color)
        if border_color:
            self.draw.line([p1, p3, p2], fill=border_color, width=3)
            
        bbox = font.getbbox(text)
        tw = bbox[2] - bbox[0]
        th = bbox[3] - bbox[1]
        tx = x + (w - tw) // 2
        ty = y + (h - th) // 2
        self.draw.text((tx, ty), text, font=font, fill=text_color)
        
        poly_pts = f"{p1[0]},{p1[1]} {p2[0]},{p2[1]} {p3[0]},{p3[1]}"
        border_attr = f'stroke="{border_color}" stroke-width="3"' if border_color else ""
        font_family = "Instrument Serif" if is_serif_italic else "Space Grotesk"
        font_style = 'font-style="italic"' if is_serif_italic else 'font-weight="700"'
        self.svg_elements.append(f'''
        <g id="speech-bubble">
          <rect x="{x}" y="{y}" width="{w}" height="{h}" rx="24" fill="{bg_color}" {border_attr}/>
          <polygon points="{poly_pts}" fill="{bg_color}" {border_attr}/>
          <text x="{tx}" y="{ty + th}" font-family="{font_family}" {font_style} font-size="{font_size}" fill="{text_color}">{text}</text>
        </g>
        ''')

    def draw_curved_arrow(self, start_xy, end_xy, color=DEEP_FOREST, width=4):
        x1, y1 = start_xy
        x2, y2 = end_xy
        ctrl_x = x1 - 50
        ctrl_y = (y1 + y2) // 2
        points = []
        for t in [i / 30.0 for i in range(31)]:
            bx = (1 - t)**2 * x1 + 2 * (1 - t) * t * ctrl_x + t**2 * x2
            by = (1 - t)**2 * y1 + 2 * (1 - t) * t * ctrl_y + t**2 * y2
            points.append((bx, by))
            
        for i in range(len(points) - 1):
            self.draw.line([points[i], points[i+1]], fill=color, width=width)
            
        angle = math.atan2(points[-1][1] - points[-3][1], points[-1][0] - points[-3][0])
        arrow_len = 20
        p1 = (x2 - arrow_len * math.cos(angle - math.pi / 6), y2 - arrow_len * math.sin(angle - math.pi / 6))
        p2 = (x2 - arrow_len * math.cos(angle + math.pi / 6), y2 - arrow_len * math.sin(angle + math.pi / 6))
        self.draw.line([points[-1], p1], fill=color, width=width)
        self.draw.line([points[-1], p2], fill=color, width=width)
        
        self.svg_elements.append(f'''
        <path d="M {x1} {y1} Q {ctrl_x} {ctrl_y} {x2} {y2}" stroke="{color}" stroke-width="{width}" fill="none"/>
        <line x1="{x2}" y1="{y2}" x2="{p1[0]}" y2="{p1[1]}" stroke="{color}" stroke-width="{width}"/>
        <line x1="{x2}" y1="{y2}" x2="{p2[0]}" y2="{p2[1]}" stroke="{color}" stroke-width="{width}"/>
        ''')

    def draw_oval_callout(self, cx, cy, rx, ry, text, italic_part=None, border_color=VIBRANT_MINT, 
                          text_color=WHITE, tail_target=None):
        self.draw.ellipse([cx - rx, cy - ry, cx + rx, cy + ry], outline=border_color, width=3)
        if tail_target:
            self.draw.line([cx - rx + 40, cy + ry - 10, tail_target[0], tail_target[1]], fill=border_color, width=3)
            
        font = get_font(FONT_SANS_BOLD, 26)
        bbox = font.getbbox(text)
        tw = bbox[2] - bbox[0]
        self.draw.text((cx - tw // 2, cy - 14), text, font=font, fill=text_color)
        
        self.svg_elements.append(f'''
        <g id="oval-callout">
          <ellipse cx="{cx}" cy="{cy}" rx="{rx}" ry="{ry}" stroke="{border_color}" stroke-width="3" fill="none"/>
          <text x="{cx}" y="{cy + 8}" text-anchor="middle" font-family="Space Grotesk" font-weight="700" font-size="26" fill="{text_color}">{text}</text>
        </g>
        ''')

    def save(self, png_path, svg_path):
        os.makedirs(os.path.dirname(png_path), exist_ok=True)
        self.img.convert("RGB").save(png_path, "PNG", quality=100)
        print(f"[PNG] Saved {os.path.basename(png_path)}")
        
        svg_content = f'''<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
     viewBox="0 0 {W} {H}" width="{W}" height="{H}">
  <defs>
    <style>
      @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&amp;family=Instrument+Serif:ital@1&amp;family=Manrope:wght@500;700&amp;display=swap');
    </style>
  </defs>
  <rect width="{W}" height="{H}" fill="{self.bg_color}"/>
  {"".join(self.svg_elements)}
</svg>
'''
        with open(svg_path, "w", encoding="utf-8") as f:
            f.write(svg_content)
        print(f"[SVG] Saved {os.path.basename(svg_path)}")

