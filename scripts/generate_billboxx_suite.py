"""
AtelierDesk Full 40-Flyer Campaign Generator
Billboxx Design System Implementation:
- Hero mixed typography: Space Grotesk Bold + Instrument Serif Italic accents
- Diverse authentic photography (each photo flyer gets its OWN unique image!)
- Halftone dot screen textures on photos
- Vibrant Mint sticker outlines on subject cutouts
- Speech bubbles with pointer tails and curved connector arrows
- Asterisk (*) highlight cards
- Dual export: 1080x1350 High-Res PNG + CorelDraw Editable Vector SVG
"""

import os
import io
import math
import base64
from PIL import Image, ImageDraw, ImageFont, ImageFilter

W, H = 1080, 1350

# Colors
DEEP_FOREST = "#0A241D"       # Dark text / Ink
DEEP_INK = "#0D1815"          # Dark background
PAPER_WHITE = "#FFFFFF"       # Crisp white
PAPER_CREAM = "#FAF8F5"       # Editorial off-white
VIBRANT_MINT = "#10B981"      # Primary electric accent (Billboxx lime/green equivalent)
VIBRANT_LIME = "#84CC16"      # Accent lime
TERRACOTTA = "#C0714A"        # Warm terracotta
MUTED_SLATE = "#5C6B66"
WHITE = "#FFFFFF"

# Fonts
FONTS_DIR = "flyers/fonts"
FONT_SANS_BOLD = os.path.join(FONTS_DIR, "SpaceGrotesk-Bold.ttf")
FONT_SANS_REG = os.path.join(FONTS_DIR, "SpaceGrotesk-Regular.ttf")
FONT_SERIF_ITALIC = os.path.join(FONTS_DIR, "InstrumentSerif-Italic.ttf")
FONT_BODY = os.path.join(FONTS_DIR, "Manrope-Regular.ttf")

# Images
STOCK_DIR = "flyers/stock image"
IMG_TAILOR_SHRUG_NOBG = os.path.join(STOCK_DIR, "removed-bg/tailor_portrait_shrug_nobg.png")
IMG_DESIGNER_NOBG = os.path.join(STOCK_DIR, "removed-bg/fashion_designer_portrait_nobg.png")
IMG_HANDS_LEDGER = os.path.join(STOCK_DIR, "hands_calculator_ledger_tape.jpg")
IMG_DRAPING = os.path.join(STOCK_DIR, "designer_draping_mannequin.jpg")
IMG_STRESSED = os.path.join(STOCK_DIR, "stressed_designer_orders.jpg")
IMG_SHEARS = os.path.join(STOCK_DIR, "fabric_cutting_table_shears.jpg")
IMG_ATELIER = os.path.join(STOCK_DIR, "luxury_fashion_atelier.jpg")


def get_font(path, size):
    try:
        return ImageFont.truetype(path, int(size))
    except Exception:
        return ImageFont.load_default()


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


def make_sticker_cutout(cutout_img, color=(16, 185, 129), border_w=14):
    img = cutout_img.convert("RGBA")
    alpha = img.split()[-1]
    dilated = alpha.filter(ImageFilter.MaxFilter(border_w * 2 + 1))
    sticker = Image.new("RGBA", img.size, (*color[:3], 255))
    sticker.putalpha(dilated)
    return Image.alpha_composite(sticker, img)


class Canvas:
    def __init__(self, bg_color=PAPER_WHITE):
        self.bg_color = bg_color
        self.img = Image.new("RGBA", (W, H), bg_color)
        self.draw = ImageDraw.Draw(self.img)
        self.svg_elements = []

    def set_bg_photo(self, path, halftone=True, dim=0.0):
        if os.path.exists(path):
            with Image.open(path) as bg:
                bg = bg.convert("RGBA")
                scale = max(W / bg.width, H / bg.height)
                nw, nh = int(bg.width * scale), int(bg.height * scale)
                bg_res = bg.resize((nw, nh), Image.LANCZOS)
                l = (nw - W) // 2
                t = (nh - H) // 2
                cropped = bg_res.crop((l, t, l + W, t + H))
                
                if dim > 0:
                    overlay = Image.new("RGBA", (W, H), (0, 0, 0, int(255 * dim)))
                    cropped = Image.alpha_composite(cropped, overlay)
                    
                if halftone:
                    cropped = apply_halftone(cropped)
                    
                self.img = cropped
                self.draw = ImageDraw.Draw(self.img)
                
                buf = io.BytesIO()
                cropped.convert("RGB").save(buf, format="JPEG", quality=85)
                b64 = base64.b64encode(buf.getvalue()).decode("ascii")
                self.svg_elements.append(
                    f'<image href="data:image/jpeg;base64,{b64}" x="0" y="0" width="{W}" height="{H}" preserveAspectRatio="xMidYMid slice" />'
                )

    def add_cutout(self, path, x, y, target_w=None, sticker=True, sticker_color=(16, 185, 129)):
        if os.path.exists(path):
            with Image.open(path) as cimg:
                cimg = cimg.convert("RGBA")
                if target_w:
                    th = int(cimg.height * (target_w / cimg.width))
                    cimg = cimg.resize((target_w, th), Image.LANCZOS)
                else:
                    target_w, th = cimg.size
                    
                if sticker:
                    cimg = make_sticker_cutout(cimg, color=sticker_color, border_w=14)
                    
                self.img.alpha_composite(cimg, (x, y))
                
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
        self.draw.rounded_rectangle([x, y, x + sz, y + sz], radius=4, fill=fill_a)
        self.draw.rounded_rectangle([x + sz + gap, y, x + sz * 2 + gap, y + sz], radius=4, fill=fill_b)
        self.draw.rounded_rectangle([x, y + sz + gap, x + sz, y + sz * 2 + gap], radius=4, fill=fill_b)
        self.draw.rounded_rectangle([x + sz + gap, y + sz + gap, x + sz * 2 + gap, y + sz * 2 + gap], radius=4, fill=fill_a)
        
        font = get_font(FONT_SANS_BOLD, 30)
        self.draw.text((x + sz * 2 + gap + 16, y - 2), "AtelierDesk", font=font, fill=text_color)
        
        self.svg_elements.append(f'''
        <g id="atelierdesk-logo">
          <rect x="{x}" y="{y}" width="{sz}" height="{sz}" rx="4" fill="{fill_a}"/>
          <rect x="{x + sz + gap}" y="{y}" width="{sz}" height="{sz}" rx="4" fill="{fill_b}"/>
          <rect x="{x}" y="{y + sz + gap}" width="{sz}" height="{sz}" rx="4" fill="{fill_b}"/>
          <rect x="{x + sz + gap}" y="{y + sz + gap}" width="{sz}" height="{sz}" rx="4" fill="{fill_a}"/>
          <text x="{x + sz * 2 + gap + 16}" y="{y + 24}" font-family="Space Grotesk" font-weight="700" font-size="30" fill="{text_color}">AtelierDesk</text>
        </g>
        ''')

    def draw_minimal_arrow(self, x=960, y=1255, color=DEEP_FOREST):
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
            
        svg_lines = "".join([f'<tspan x="{x + 36}" dy="34">{line}</tspan>' for line in text_lines])
        self.svg_elements.append(f'''
        <g id="asterisk-card">
          <rect x="{x}" y="{y}" width="{w}" height="{h}" rx="24" fill="{bg_color}"/>
          <text x="{x - 16}" y="{y + 24}" font-family="Space Grotesk" font-weight="700" font-size="54" fill="{asterisk_color}">*</text>
          <text x="{x + 36}" y="{y + 28}" font-family="Space Grotesk" font-weight="700" font-size="26" fill="{text_color}">{svg_lines}</text>
        </g>
        ''')

    def draw_speech_bubble(self, x, y, w, h, text, font_size=32, bg_color=WHITE, text_color=DEEP_FOREST, 
                           border_color=None, tail_dir="bottom-left"):
        font = get_font(FONT_SANS_BOLD, font_size)
        self.draw.rounded_rectangle([x, y, x + w, y + h], radius=24, fill=bg_color, outline=border_color, width=3 if border_color else 0)
        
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
        self.svg_elements.append(f'''
        <g id="speech-bubble">
          <rect x="{x}" y="{y}" width="{w}" height="{h}" rx="24" fill="{bg_color}" {border_attr}/>
          <polygon points="{poly_pts}" fill="{bg_color}" {border_attr}/>
          <text x="{tx}" y="{ty + th}" font-family="Space Grotesk" font-weight="700" font-size="{font_size}" fill="{text_color}">{text}</text>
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

    def draw_oval_callout(self, cx, cy, rx, ry, text, italic_text=None, border_color=VIBRANT_MINT, 
                          text_color=WHITE, tail_target=None):
        self.draw.ellipse([cx - rx, cy - ry, cx + rx, cy + ry], outline=border_color, width=3)
        if tail_target:
            self.draw.line([cx - rx + 30, cy + ry - 8, tail_target[0], tail_target[1]], fill=border_color, width=3)
            
        font = get_font(FONT_SANS_BOLD, 26)
        if italic_text:
            font_it = get_font(FONT_SERIF_ITALIC, 32)
            w1 = self.draw.textlength(text, font=font)
            w2 = self.draw.textlength(italic_text, font=font_it)
            total_w = w1 + w2
            start_x = cx - total_w // 2
            self.draw.text((start_x, cy - 14), text, font=font, fill=text_color)
            self.draw.text((start_x + w1, cy - 18), italic_text, font=font_it, fill=VIBRANT_MINT)
            self.svg_elements.append(f'''
            <g id="oval-callout">
              <ellipse cx="{cx}" cy="{cy}" rx="{rx}" ry="{ry}" stroke="{border_color}" stroke-width="3" fill="none"/>
              <text x="{cx}" y="{cy + 8}" text-anchor="middle">
                <tspan font-family="Space Grotesk" font-weight="700" font-size="26" fill="{text_color}">{text}</tspan>
                <tspan font-family="Instrument Serif" font-style="italic" font-size="32" fill="{VIBRANT_MINT}">{italic_text}</tspan>
              </text>
            </g>
            ''')
        else:
            bbox = font.getbbox(text)
            tw = bbox[2] - bbox[0]
            self.draw.text((cx - tw // 2, cy - 14), text, font=font, fill=text_color)
            self.svg_elements.append(f'''
            <g id="oval-callout">
              <ellipse cx="{cx}" cy="{cy}" rx="{rx}" ry="{ry}" stroke="{border_color}" stroke-width="3" fill="none"/>
              <text x="{cx}" y="{cy + 8}" text-anchor="middle" font-family="Space Grotesk" font-weight="700" font-size="26" fill="{text_color}">{text}</text>
            </g>
            ''')

    def draw_text_line(self, x, y, text, font_path, size, color=DEEP_FOREST, is_italic=False):
        font = get_font(font_path, size)
        self.draw.text((x, y), text, font=font, fill=color)
        
        font_family = "Instrument Serif" if is_italic else "Space Grotesk"
        font_style = 'font-style="italic"' if is_italic else 'font-weight="700"'
        self.svg_elements.append(
            f'<text x="{x}" y="{y + int(size * 0.88)}" font-family="{font_family}" {font_style} font-size="{size}" fill="{color}" xml:space="preserve">{text}</text>'
        )

    def draw_mixed_line(self, x, y, parts):
        """
        parts = [("Text 1", FONT_SANS_BOLD, size, color, is_italic), ...]
        """
        curr_x = x
        svg_tspans = []
        for text, font_p, sz, col, is_it in parts:
            font = get_font(font_p, sz)
            self.draw.text((curr_x, y), text, font=font, fill=col)
            w = self.draw.textlength(text, font=font)
            
            font_family = "Instrument Serif" if is_it else "Space Grotesk"
            font_style = 'font-style="italic"' if is_it else 'font-weight="700"'
            svg_tspans.append(
                f'<tspan font-family="{font_family}" {font_style} font-size="{sz}" fill="{col}">{text}</tspan>'
            )
            curr_x += w
            
        self.svg_elements.append(
            f'<text x="{x}" y="{y + int(parts[0][2] * 0.88)}" xml:space="preserve">{"".join(svg_tspans)}</text>'
        )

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


# ==============================================================================
# FLYER 01 - SOMETHING NEW IS COMING (Archetype A: The Fix / Asterisk Card)
# ==============================================================================
def make_flyer_01():
    c = Canvas(PAPER_WHITE)
    c.draw_text_line(80, 100, "The announcement...", FONT_SANS_REG, 36, DEEP_FOREST)
    
    # Headline in ultra-bold tight sans + huge italic serif accent
    c.draw_text_line(80, 200, "SOMETHING NEW", FONT_SANS_BOLD, 78, DEEP_FOREST)
    c.draw_mixed_line(80, 285, [
        ("IS ", FONT_SANS_BOLD, 78, DEEP_FOREST, False),
        ("coming.", FONT_SERIF_ITALIC, 96, VIBRANT_MINT, True)
    ])
    
    # Subtitle
    c.draw_text_line(80, 420, "The way you manage your fashion business", FONT_SANS_BOLD, 38, DEEP_FOREST)
    c.draw_text_line(80, 470, "is about to change.", FONT_SANS_BOLD, 38, DEEP_FOREST)
    
    # Highlight Asterisk Card
    c.draw_asterisk_card(
        80, 780, 920, 260,
        [
            "Designed specifically for the daily rhythm of bespoke ateliers,",
            "ready-to-wear labels, and modern fashion entrepreneurs.",
            "Eliminate scattered notebooks. Never miss another delivery."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-01-something-new-is-coming.png", "flyers/flyer-01-something-new-is-coming.svg")


# ==============================================================================
# FLYER 02 - BUILT FOR THE BUSINESS BEHIND THE FASHION (Archetype G: Sticker Cutout)
# ==============================================================================
def make_flyer_02():
    c = Canvas(PAPER_WHITE)
    
    # Top Headline
    c.draw_text_line(80, 100, "BUILT FOR THE BUSINESS", FONT_SANS_BOLD, 68, DEEP_FOREST)
    c.draw_mixed_line(80, 180, [
        ("behind the ", FONT_SERIF_ITALIC, 84, VIBRANT_MINT, True),
        ("FASHION.", FONT_SANS_BOLD, 68, DEEP_FOREST, False)
    ])
    
    # Designer cutout with vibrant mint sticker outline
    c.add_cutout(IMG_DESIGNER_NOBG, 340, 380, target_w=740, sticker=True, sticker_color=(16, 185, 129))
    
    # Speech bubble pointing to the designer
    c.draw_speech_bubble(
        80, 360, 440, 130,
        "For fashion designers.",
        font_size=28,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        border_color=DEEP_FOREST,
        tail_dir="bottom-right"
    )
    
    c.draw_speech_bubble(
        80, 520, 420, 110,
        "For fashion brands.",
        font_size=28,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        border_color=DEEP_FOREST,
        tail_dir="bottom-right"
    )

    c.draw_speech_bubble(
        80, 660, 420, 110,
        "For growing studios.",
        font_size=28,
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        border_color=None,
        tail_dir="bottom-right"
    )

    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-02-business-behind-the-fashion.png", "flyers/flyer-02-business-behind-the-fashion.svg")


# ==============================================================================
# FLYER 03 - A NEW CHAPTER (Archetype B: Atelier Photo with Halftone + Curved Arrow)
# ==============================================================================
def make_flyer_03():
    c = Canvas(DEEP_INK)
    c.set_bg_photo(IMG_ATELIER, halftone=True, dim=0.45)
    
    c.draw_logo(80, 80, "dark")
    
    # Speech bubble
    c.draw_speech_bubble(
        80, 240, 620, 120,
        "Your craft is creative,",
        font_size=34,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        tail_dir="bottom-left"
    )
    
    # Curved arrow down
    c.draw_curved_arrow((140, 390), (320, 580), color=VIBRANT_MINT, width=4)
    
    # Punchline text
    c.draw_text_line(260, 600, "your business should be", FONT_SANS_BOLD, 46, WHITE)
    c.draw_text_line(260, 660, "organized.", FONT_SERIF_ITALIC, 88, VIBRANT_MINT, is_italic=True)
    
    # Bottom note
    c.draw_asterisk_card(
        80, 940, 920, 200,
        [
            "A NEW CHAPTER FOR FASHION ENTREPRENEURS.",
            "Take back control of your atelier with calm structure."
        ],
        bg_color="#0E7A66",
        text_color=WHITE,
        asterisk_color=WHITE
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-03-a-new-chapter.png", "flyers/flyer-03-a-new-chapter.svg")


# ==============================================================================
# FLYER 04 - THE COUNTDOWN BEGINS (Archetype A: Dark Mode Tech Teaser)
# ==============================================================================
def make_flyer_04():
    c = Canvas(DEEP_INK)
    c.draw_logo(80, 100, "dark")
    
    c.draw_text_line(80, 260, "THE COUNTDOWN", FONT_SANS_BOLD, 78, WHITE)
    c.draw_text_line(80, 345, "begins.", FONT_SERIF_ITALIC, 110, VIBRANT_MINT, is_italic=True)
    
    c.draw_text_line(80, 500, "Something purpose-built for fashion businesses", FONT_SANS_BOLD, 36, WHITE)
    c.draw_text_line(80, 550, "is about to be unveiled.", FONT_SANS_BOLD, 36, WHITE)
    
    c.draw_asterisk_card(
        80, 780, 920, 240,
        [
            "Orders. Measurements. Production. Payments.",
            "Unified in one calm, intelligent workspace designed for",
            "the modern rhythm of fashion ateliers."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-04-the-countdown-begins.png", "flyers/flyer-04-the-countdown-begins.svg")


# ==============================================================================
# FLYER 05 - BUSINESS BEHIND THE DESIGNS (Archetype C: Draping Photo + Oval Callout)
# ==============================================================================
def make_flyer_05():
    c = Canvas(DEEP_INK)
    c.set_bg_photo(IMG_DRAPING, halftone=True, dim=0.35)
    
    c.draw_logo(80, 80, "dark")
    
    # Headline on top
    c.draw_text_line(80, 220, "Behind every beautiful design", FONT_SERIF_ITALIC, 76, VIBRANT_MINT, is_italic=True)
    c.draw_text_line(80, 305, "IS A BUSINESS TO RUN.", FONT_SANS_BOLD, 64, WHITE)
    
    # Oval Callout pointing to the dress form / drape
    c.draw_oval_callout(
        540, 980, 420, 110,
        "Orders • Measurements • Production • Deliveries",
        italic_text=None,
        border_color=VIBRANT_MINT,
        text_color=WHITE,
        tail_target=(540, 850)
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-05-business-behind-the-designs.png", "flyers/flyer-05-business-behind-the-designs.svg")


# ==============================================================================
# FLYER 06 - TOO MUCH TO KEEP TRACK OF? (Archetype F: Stressed Founder + Halftone)
# ==============================================================================
def make_flyer_06():
    c = Canvas(DEEP_INK)
    c.set_bg_photo(IMG_STRESSED, halftone=True, dim=0.4)
    
    c.draw_logo(80, 80, "dark")
    
    # Big text in bottom half (Like Billboxx image 7)
    c.draw_text_line(80, 740, "TOO MUCH TO", FONT_SANS_BOLD, 74, WHITE)
    c.draw_text_line(80, 820, "keep track of?", FONT_SERIF_ITALIC, 106, VIBRANT_MINT, is_italic=True)
    
    c.draw_text_line(80, 980, "Stop losing measurements, scrambling for order details", FONT_SANS_BOLD, 30, WHITE)
    c.draw_text_line(80, 1025, "and chasing paperwork across WhatsApp and notebooks.", FONT_SANS_BOLD, 30, WHITE)
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-06-too-much-to-keep-track-of.png", "flyers/flyer-06-too-much-to-keep-track-of.svg")


# ==============================================================================
# FLYER 07 - YOUR TALENT DESERVES BETTER SYSTEMS (Archetype A: Asterisk Card)
# ==============================================================================
def make_flyer_07():
    c = Canvas(PAPER_WHITE)
    c.draw_text_line(80, 100, "The truth...", FONT_SANS_REG, 36, DEEP_FOREST)
    
    c.draw_text_line(80, 200, "YOUR TALENT DESERVES", FONT_SANS_BOLD, 68, DEEP_FOREST)
    c.draw_text_line(80, 280, "better systems.", FONT_SERIF_ITALIC, 96, VIBRANT_MINT, is_italic=True)
    
    c.draw_text_line(80, 440, "Fashion businesses do not fail from a lack of creativity.", FONT_SANS_BOLD, 32, DEEP_FOREST)
    c.draw_text_line(80, 490, "They struggle when daily operations get overwhelming.", FONT_SANS_BOLD, 32, DEEP_FOREST)
    
    c.draw_asterisk_card(
        80, 760, 920, 240,
        [
            "When your back office is calm and organized,",
            "your creativity has room to expand and thrive.",
            "Meet the system built for the way you actually work."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-07-your-talent-deserves-better-systems.png", "flyers/flyer-07-your-talent-deserves-better-systems.svg")


# ==============================================================================
# FLYER 08 - GROWING PAINS (Archetype B: Shears Action + Curved Arrow)
# ==============================================================================
def make_flyer_08():
    c = Canvas(PAPER_CREAM)
    c.set_bg_photo(IMG_SHEARS, halftone=True, dim=0.3)
    
    c.draw_logo(80, 80, "light")
    
    c.draw_speech_bubble(
        80, 240, 680, 120,
        "More customers shouldn't mean",
        font_size=34,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        tail_dir="bottom-left"
    )
    
    c.draw_curved_arrow((140, 390), (320, 580), color=DEEP_FOREST, width=4)
    
    c.draw_text_line(260, 600, "MORE CONFUSION.", FONT_SANS_BOLD, 54, DEEP_FOREST)
    c.draw_text_line(260, 660, "and lost details.", FONT_SERIF_ITALIC, 88, VIBRANT_MINT, is_italic=True)
    
    c.draw_asterisk_card(
        80, 940, 920, 200,
        [
            "GROWING YOUR FASHION BRAND SHOULDN'T FEEL CHAOTIC.",
            "Scale your production without dropping orders."
        ],
        bg_color=DEEP_FOREST,
        text_color=WHITE,
        asterisk_color=VIBRANT_MINT
    )
    
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-08-growing-pains.png", "flyers/flyer-08-growing-pains.svg")


# ==============================================================================
# FLYER 09 - MEET STITCHFLOW (Archetype D: Brand Hero Breakthrough)
# ==============================================================================
def make_flyer_09():
    c = Canvas(DEEP_INK)
    c.draw_logo(80, 100, "dark")
    
    c.draw_text_line(80, 280, "MEET", FONT_SANS_BOLD, 78, WHITE)
    c.draw_text_line(80, 365, "AtelierDesk.", FONT_SERIF_ITALIC, 114, VIBRANT_MINT, is_italic=True)
    
    c.draw_text_line(80, 540, "The business management platform built", FONT_SANS_BOLD, 36, WHITE)
    c.draw_text_line(80, 590, "for modern fashion brands.", FONT_SANS_BOLD, 36, WHITE)
    
    c.draw_asterisk_card(
        80, 780, 920, 260,
        [
            "Orders. Measurements. Production. Payments.",
            "Everything your atelier needs to stay organized,",
            "deliver on time, and delight your clients."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-09-meet-atelierdesk.png", "flyers/flyer-09-meet-atelierdesk.svg")


# ==============================================================================
# FLYER 10 - WHAT IS STITCHFLOW? (Archetype A: 3 Connected Feature Cards)
# ==============================================================================
def make_flyer_10():
    c = Canvas(PAPER_WHITE)
    c.draw_text_line(80, 100, "WHAT IS", FONT_SANS_BOLD, 74, DEEP_FOREST)
    c.draw_text_line(80, 180, "AtelierDesk?", FONT_SERIF_ITALIC, 96, VIBRANT_MINT, is_italic=True)
    
    c.draw_text_line(80, 320, "One calm place to manage your fashion operations", FONT_SANS_BOLD, 34, DEEP_FOREST)
    c.draw_text_line(80, 365, "from the first measurement to final delivery.", FONT_SANS_BOLD, 34, DEEP_FOREST)
    
    # 3 Pill Cards
    y_card = 490
    for title, desc in [
        ("01. CUSTOMER & MEASUREMENTS", "No more lost notebooks. Complete client history & size profiles."),
        ("02. ORDER & PRODUCTION PIPELINE", "Track cutting, sewing, and fitting stages in real time."),
        ("03. PAYMENTS & DEPOSITS", "Transparent invoice balances and delivery receipts.")
    ]:
        c.draw.rounded_rectangle([80, y_card, 1000, y_card + 140], radius=20, fill=PAPER_CREAM, outline=DEEP_FOREST, width=2)
        font_t = get_font(FONT_SANS_BOLD, 26)
        font_d = get_font(FONT_BODY, 22)
        c.draw.text((120, y_card + 28), title, font=font_t, fill=DEEP_FOREST)
        c.draw.text((120, y_card + 76), desc, font=font_d, fill=MUTED_SLATE)
        y_card += 170

    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-10-what-is-atelierdesk.png", "flyers/flyer-10-what-is-atelierdesk.svg")


# ==============================================================================
# FLYER 11 - YOUR FASHION BUSINESS ORGANIZED (Archetype C: Atelier + Oval Callout)
# ==============================================================================
def make_flyer_11():
    c = Canvas(DEEP_INK)
    c.set_bg_photo(IMG_ATELIER, halftone=True, dim=0.45)
    
    c.draw_logo(80, 80, "dark")
    
    c.draw_text_line(80, 240, "YOUR ENTIRE FASHION BUSINESS.", FONT_SANS_BOLD, 58, WHITE)
    c.draw_text_line(80, 315, "Finally organized.", FONT_SERIF_ITALIC, 96, VIBRANT_MINT, is_italic=True)
    
    c.draw_oval_callout(
        540, 960, 420, 110,
        "From initial measurement to final delivery.",
        italic_text=None,
        border_color=VIBRANT_MINT,
        text_color=WHITE,
        tail_target=(540, 840)
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-11-your-fashion-business-organized.png", "flyers/flyer-11-your-fashion-business-organized.svg")


# ==============================================================================
# FLYER 12 - DESIGNED FOR FASHION (Archetype G: Tailor Shrug Cutout + Speech Bubble)
# ==============================================================================
def make_flyer_12():
    c = Canvas(PAPER_WHITE)
    
    c.draw_text_line(80, 100, "NOT GENERIC SOFTWARE.", FONT_SANS_BOLD, 68, DEEP_FOREST)
    c.draw_mixed_line(80, 180, [
        ("Purpose-built ", FONT_SERIF_ITALIC, 84, VIBRANT_MINT, True),
        ("FOR FASHION.", FONT_SANS_BOLD, 68, DEEP_FOREST, False)
    ])
    
    # Cutout of tailor with tape measure and open arms with green sticker outline (Billboxx Image 8 style!)
    c.add_cutout(IMG_TAILOR_SHRUG_NOBG, 320, 420, target_w=760, sticker=True, sticker_color=(16, 185, 129))
    
    # Speech bubble pointing to him
    c.draw_speech_bubble(
        80, 360, 460, 130,
        "Tailored for designers,",
        font_size=28,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        border_color=DEEP_FOREST,
        tail_dir="bottom-right"
    )
    
    c.draw_speech_bubble(
        80, 520, 440, 110,
        "ateliers and studios.",
        font_size=28,
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        border_color=None,
        tail_dir="bottom-right"
    )

    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-12-designed-for-fashion.png", "flyers/flyer-12-designed-for-fashion.svg")


# ==============================================================================
# FLYER 13 - EVERYTHING CONNECTED (Archetype B: 2 Connected Thought Bubbles)
# ==============================================================================
def make_flyer_13():
    c = Canvas(PAPER_CREAM)
    c.draw_logo(80, 100, "light")
    
    c.draw_speech_bubble(
        80, 260, 680, 130,
        "Everything connected.",
        font_size=40,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        tail_dir="bottom-left"
    )
    
    c.draw_curved_arrow((140, 420), (320, 620), color=DEEP_FOREST, width=4)
    
    c.draw_text_line(260, 640, "NOTHING FORGOTTEN.", FONT_SANS_BOLD, 54, DEEP_FOREST)
    c.draw_text_line(260, 705, "under pressure.", FONT_SERIF_ITALIC, 88, VIBRANT_MINT, is_italic=True)
    
    c.draw_asterisk_card(
        80, 920, 920, 220,
        [
            "Clients, orders, measurements and production in one",
            "seamless workspace built for the reality of fashion studios."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-13-everything-connected.png", "flyers/flyer-13-everything-connected.svg")


# ==============================================================================
# FLYER 14 - YOUR CUSTOMERS ORGANIZED (Archetype E: Close-up Ledger with Halftone)
# ==============================================================================
def make_flyer_14():
    c = Canvas(DEEP_INK)
    c.set_bg_photo(IMG_HANDS_LEDGER, halftone=True, dim=0.4)
    
    c.draw_logo(80, 80, "dark")
    
    c.draw_text_line(80, 220, "Every customer.", FONT_SERIF_ITALIC, 84, VIBRANT_MINT, is_italic=True)
    c.draw_text_line(80, 305, "EVERY MEASUREMENT. SAVED.", FONT_SANS_BOLD, 56, WHITE)
    
    c.draw_asterisk_card(
        80, 900, 920, 220,
        [
            "Say goodbye to scattered notebooks and lost WhatsApp messages.",
            "Instant access to every client's history, measurements and notes."
        ],
        bg_color="#0E7A66",
        text_color=WHITE,
        asterisk_color=WHITE
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-14-your-customers-organized.png", "flyers/flyer-14-your-customers-organized.svg")


# ==============================================================================
# FLYER 15 - ORDERS UNDER CONTROL (Archetype B: Fabric Shears + Speech Bubble)
# ==============================================================================
def make_flyer_15():
    c = Canvas(PAPER_CREAM)
    c.set_bg_photo(IMG_SHEARS, halftone=True, dim=0.35)
    
    c.draw_logo(80, 80, "light")
    
    c.draw_speech_bubble(
        80, 240, 680, 120,
        "Track every order,",
        font_size=36,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        tail_dir="bottom-left"
    )
    
    c.draw_curved_arrow((140, 390), (320, 560), color=DEEP_FOREST, width=4)
    
    c.draw_text_line(260, 580, "FROM FABRIC", FONT_SANS_BOLD, 56, DEEP_FOREST)
    c.draw_text_line(260, 645, "to finish.", FONT_SERIF_ITALIC, 94, VIBRANT_MINT, is_italic=True)
    
    c.draw_oval_callout(
        540, 1020, 420, 100,
        "Never wonder what stage a garment is at again.",
        italic_text=None,
        border_color=DEEP_FOREST,
        text_color=DEEP_FOREST,
        tail_target=None
    )
    
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-15-orders-under-control.png", "flyers/flyer-15-orders-under-control.svg")


# ==============================================================================
# FLYER 16 - BEYOND THE SEWING MACHINE (Archetype E: Hands with Calculator & Ledger)
# ==============================================================================
def make_flyer_16():
    c = Canvas(DEEP_INK)
    c.set_bg_photo(IMG_HANDS_LEDGER, halftone=True, dim=0.45)
    
    c.draw_logo(80, 80, "dark")
    
    c.draw_text_line(80, 220, "Beyond the sewing machine.", FONT_SERIF_ITALIC, 82, VIBRANT_MINT, is_italic=True)
    c.draw_text_line(80, 305, "CLEAR NUMBERS. CLEAN RECORDS.", FONT_SANS_BOLD, 52, WHITE)
    
    c.draw_asterisk_card(
        80, 880, 920, 240,
        [
            "Great fashion businesses run on clear numbers and clean records.",
            "AtelierDesk keeps deposits, balances and expenses clear so you",
            "never have to guess your profit margins."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-16-beyond-the-sewing-machine.png", "flyers/flyer-16-beyond-the-sewing-machine.svg")


# ==============================================================================
# FLYER 17 - BUILT FOR DIFFERENT SIZES (Archetype A: 3 Studio Types Cards)
# ==============================================================================
def make_flyer_17():
    c = Canvas(PAPER_WHITE)
    c.draw_text_line(80, 100, "BUILT FOR", FONT_SANS_BOLD, 74, DEEP_FOREST)
    c.draw_text_line(80, 180, "different studio models.", FONT_SERIF_ITALIC, 92, VIBRANT_MINT, is_italic=True)
    
    y_c = 340
    for title, desc, tag in [
        ("BESPOKE TAILORING", "Detailed measurements, fittings, and customized pattern tracking.", "Custom Pieces"),
        ("READY-TO-WEAR LABELS", "Batch production, size runs, stock tracking, and store orders.", "Collections"),
        ("BRIDAL & COUTURE", "Milestone fittings, deposit schedules, and fabric swatch archives.", "High Value")
    ]:
        c.draw.rounded_rectangle([80, y_c, 1000, y_c + 170], radius=24, fill=PAPER_CREAM, outline=DEEP_FOREST, width=2)
        font_t = get_font(FONT_SANS_BOLD, 28)
        font_d = get_font(FONT_BODY, 22)
        c.draw.text((120, y_c + 32), title, font=font_t, fill=DEEP_FOREST)
        c.draw.text((120, y_c + 80), desc, font=font_d, fill=MUTED_SLATE)
        y_c += 200

    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-17-built-for-different-sizes.png", "flyers/flyer-17-built-for-different-sizes.svg")


# ==============================================================================
# FLYER 18 - ALMOST READY (Archetype G: Cutout Designer + Speech Bubble)
# ==============================================================================
def make_flyer_18():
    c = Canvas(PAPER_WHITE)
    
    c.draw_text_line(80, 100, "WE'RE", FONT_SANS_BOLD, 78, DEEP_FOREST)
    c.draw_text_line(80, 180, "almost ready.", FONT_SERIF_ITALIC, 110, VIBRANT_MINT, is_italic=True)
    
    c.add_cutout(IMG_DESIGNER_NOBG, 340, 380, target_w=740, sticker=True, sticker_color=(16, 185, 129))
    
    c.draw_speech_bubble(
        80, 360, 440, 140,
        "The tools your fashion business\nhas been waiting for.",
        font_size=24,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        border_color=DEEP_FOREST,
        tail_dir="bottom-right"
    )

    c.draw_asterisk_card(
        80, 880, 440, 180,
        [
            "Turn on post notifications.",
            "Launch is around the corner."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )

    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-18-almost-ready.png", "flyers/flyer-18-almost-ready.svg")


# ==============================================================================
# FLYER 19 - TOMORROW WE MAKE OUR MOVE (Archetype F: High-Drama Countdown Eve)
# ==============================================================================
def make_flyer_19():
    c = Canvas(DEEP_INK)
    c.draw_logo(80, 100, "dark")
    
    c.draw_text_line(80, 300, "TOMORROW,", FONT_SANS_BOLD, 84, WHITE)
    c.draw_text_line(80, 390, "we make our move.", FONT_SERIF_ITALIC, 112, VIBRANT_MINT, is_italic=True)
    
    c.draw_text_line(80, 560, "Tomorrow, managing your fashion business gets simpler.", FONT_SANS_BOLD, 36, WHITE)
    
    c.draw_asterisk_card(
        80, 800, 920, 240,
        [
            "The countdown is almost over.",
            "Experience structured, professional fashion management.",
            "Welcome to AtelierDesk."
        ],
        bg_color="#0E7A66",
        text_color=WHITE,
        asterisk_color=WHITE
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-19-tomorrow-we-make-our-move.png", "flyers/flyer-19-tomorrow-we-make-our-move.svg")


# ==============================================================================
# FLYER 20 - STITCHFLOW IS OFFICIALLY LIVE (Archetype A: Grand Launch Hero)
# ==============================================================================
def make_flyer_20():
    c = Canvas(DEEP_INK)
    c.draw_logo(80, 100, "dark")
    
    c.draw_text_line(80, 280, "STITCHFLOW IS", FONT_SANS_BOLD, 74, WHITE)
    c.draw_text_line(80, 365, "officially live!", FONT_SERIF_ITALIC, 114, VIBRANT_MINT, is_italic=True)
    
    c.draw_text_line(80, 540, "The wait is over. Experience structured fashion management.", FONT_SANS_BOLD, 34, WHITE)
    
    c.draw_asterisk_card(
        80, 780, 920, 260,
        [
            "Bring structure to your orders, clients, and measurements.",
            "Available now for bespoke tailors, ateliers, and labels.",
            "Get started today at @atelierdeskapp."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-20-atelierdesk-officially-live.png", "flyers/flyer-20-atelierdesk-officially-live.svg")


# ==============================================================================
# FLYER 21 - YOUR BUSINESS DESERVES ORGANIZATION (Archetype A: Typography + Asterisk)
# ==============================================================================
def make_flyer_21():
    c = Canvas(PAPER_WHITE)
    c.draw_text_line(80, 100, "The standard...", FONT_SANS_REG, 36, DEEP_FOREST)
    
    c.draw_text_line(80, 200, "YOUR BUSINESS DESERVES", FONT_SANS_BOLD, 68, DEEP_FOREST)
    c.draw_text_line(80, 280, "organization.", FONT_SERIF_ITALIC, 102, VIBRANT_MINT, is_italic=True)
    
    c.draw_text_line(80, 440, "Stop managing your fashion business through scattered information.", FONT_SANS_BOLD, 30, DEEP_FOREST)
    c.draw_text_line(80, 485, "Bring more structure to the way you work every day.", FONT_SANS_BOLD, 30, DEEP_FOREST)
    
    c.draw_asterisk_card(
        80, 760, 920, 240,
        [
            "When measurements, production milestones, and deposits are",
            "centralized in one calm system, you save hours each week.",
            "Focus on designing. Let AtelierDesk handle the operations."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-21-your-business-deserves-organization.png", "flyers/flyer-21-your-business-deserves-organization.svg")


# ==============================================================================
# FLYER 22 - FASHION IS MORE THAN SEWING (Archetype C: Draping Silk Photo + Oval Callout)
# ==============================================================================
def make_flyer_22():
    c = Canvas(DEEP_INK)
    c.set_bg_photo(IMG_DRAPING, halftone=True, dim=0.4)
    
    c.draw_logo(80, 80, "dark")
    
    c.draw_text_line(80, 220, "Fashion is more", FONT_SERIF_ITALIC, 86, VIBRANT_MINT, is_italic=True)
    c.draw_text_line(80, 305, "THAN JUST SEWING.", FONT_SANS_BOLD, 64, WHITE)
    
    c.draw_oval_callout(
        540, 960, 430, 120,
        "Customers • Orders • Measurements • Production • Payments",
        italic_text=None,
        border_color=VIBRANT_MINT,
        text_color=WHITE,
        tail_target=(540, 830)
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-22-fashion-is-more-than-sewing.png", "flyers/flyer-22-fashion-is-more-than-sewing.svg")


# ==============================================================================
# FLYER 23 - MEET YOUR NEW BUSINESS COMPANION (Archetype B: Speech Bubble & Curved Arrow)
# ==============================================================================
def make_flyer_23():
    c = Canvas(PAPER_CREAM)
    c.draw_logo(80, 100, "light")
    
    c.draw_speech_bubble(
        80, 260, 680, 130,
        "Meet your new",
        font_size=40,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        tail_dir="bottom-left"
    )
    
    c.draw_curved_arrow((140, 420), (320, 620), color=DEEP_FOREST, width=4)
    
    c.draw_text_line(260, 640, "BUSINESS COMPANION.", FONT_SANS_BOLD, 54, DEEP_FOREST)
    c.draw_text_line(260, 705, "every single day.", FONT_SERIF_ITALIC, 88, VIBRANT_MINT, is_italic=True)
    
    c.draw_asterisk_card(
        80, 920, 920, 220,
        [
            "A platform designed to help fashion businesses stay organized,",
            "streamline customer relationships, and scale effortlessly."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-23-meet-your-business-companion.png", "flyers/flyer-23-meet-your-business-companion.svg")


# ==============================================================================
# FLYER 24 - STILL MANAGING EVERYTHING MANUALLY? (Archetype A: The Question + Asterisk)
# ==============================================================================
def make_flyer_24():
    c = Canvas(PAPER_WHITE)
    c.draw_text_line(80, 100, "The question...", FONT_SANS_REG, 36, DEEP_FOREST)
    
    c.draw_text_line(80, 200, "STILL MANAGING", FONT_SANS_BOLD, 74, DEEP_FOREST)
    c.draw_text_line(80, 280, "everything manually?", FONT_SERIF_ITALIC, 96, VIBRANT_MINT, is_italic=True)
    
    c.draw_text_line(80, 440, "Paper receipts tear. Notebooks get lost. Chats get buried.", FONT_SANS_BOLD, 32, DEEP_FOREST)
    c.draw_text_line(80, 485, "There is a smarter way to organize your fashion business.", FONT_SANS_BOLD, 32, DEEP_FOREST)
    
    c.draw_asterisk_card(
        80, 760, 920, 240,
        [
            "It's time to discover AtelierDesk.",
            "Keep customer measurements, order deadlines, and financial balances",
            "at your fingertips from any device."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-24-still-managing-everything-manually.png", "flyers/flyer-24-still-managing-everything-manually.svg")


# ==============================================================================
# FLYER 25 - EVERY CUSTOMER MATTERS (Archetype G: Tailor Shrug Cutout + Speech Bubble)
# ==============================================================================
def make_flyer_25():
    c = Canvas(PAPER_WHITE)
    
    c.draw_text_line(80, 100, "EVERY CUSTOMER", FONT_SANS_BOLD, 72, DEEP_FOREST)
    c.draw_text_line(80, 180, "matters.", FONT_SERIF_ITALIC, 106, VIBRANT_MINT, is_italic=True)
    
    c.add_cutout(IMG_TAILOR_SHRUG_NOBG, 320, 420, target_w=760, sticker=True, sticker_color=(16, 185, 129))
    
    c.draw_speech_bubble(
        80, 360, 460, 130,
        "Keep customer information organized",
        font_size=26,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        border_color=DEEP_FOREST,
        tail_dir="bottom-right"
    )
    
    c.draw_speech_bubble(
        80, 520, 440, 110,
        "and build lasting loyalty.",
        font_size=28,
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        border_color=None,
        tail_dir="bottom-right"
    )

    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-25-every-customer-matters.png", "flyers/flyer-25-every-customer-matters.svg")


# ==============================================================================
# FLYER 26 - EVERY ORDER TELLS A STORY (Archetype B: Shears Action + Curved Arrow)
# ==============================================================================
def make_flyer_26():
    c = Canvas(PAPER_CREAM)
    c.set_bg_photo(IMG_SHEARS, halftone=True, dim=0.35)
    
    c.draw_logo(80, 80, "light")
    
    c.draw_speech_bubble(
        80, 240, 680, 120,
        "Every order tells a story,",
        font_size=36,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        tail_dir="bottom-left"
    )
    
    c.draw_curved_arrow((140, 390), (320, 560), color=DEEP_FOREST, width=4)
    
    c.draw_text_line(260, 580, "FROM FIRST REQUEST", FONT_SANS_BOLD, 52, DEEP_FOREST)
    c.draw_text_line(260, 645, "to completed work.", FONT_SERIF_ITALIC, 90, VIBRANT_MINT, is_italic=True)
    
    c.draw_asterisk_card(
        80, 940, 920, 200,
        [
            "Keep your fashion business more organized.",
            "Meet AtelierDesk and eliminate production blindspots."
        ],
        bg_color=DEEP_FOREST,
        text_color=WHITE,
        asterisk_color=VIBRANT_MINT
    )
    
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-26-every-order-tells-a-story.png", "flyers/flyer-26-every-order-tells-a-story.svg")


# ==============================================================================
# FLYER 27 - BIG DREAMS DESERVE BETTER SYSTEMS (Archetype C: Atelier + Oval Callout)
# ==============================================================================
def make_flyer_27():
    c = Canvas(DEEP_INK)
    c.set_bg_photo(IMG_ATELIER, halftone=True, dim=0.45)
    
    c.draw_logo(80, 80, "dark")
    
    c.draw_text_line(80, 240, "BIG DREAMS DESERVE", FONT_SANS_BOLD, 64, WHITE)
    c.draw_text_line(80, 315, "better systems.", FONT_SERIF_ITALIC, 96, VIBRANT_MINT, is_italic=True)
    
    c.draw_oval_callout(
        540, 960, 430, 110,
        "Whether starting out or scaling, build with organization in mind.",
        italic_text=None,
        border_color=VIBRANT_MINT,
        text_color=WHITE,
        tail_target=(540, 840)
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-27-big-dreams-deserve-better-systems.png", "flyers/flyer-27-big-dreams-deserve-better-systems.svg")


# ==============================================================================
# FLYER 28 - ORGANIZED DESIGNER. BETTER BUSINESS. (Archetype A: Minimal Typography)
# ==============================================================================
def make_flyer_28():
    c = Canvas(PAPER_WHITE)
    c.draw_text_line(80, 100, "ORGANIZED DESIGNER.", FONT_SANS_BOLD, 68, DEEP_FOREST)
    c.draw_text_line(80, 180, "Better business.", FONT_SERIF_ITALIC, 98, VIBRANT_MINT, is_italic=True)
    
    c.draw_text_line(80, 340, "Spend less time searching for information", FONT_SANS_BOLD, 36, DEEP_FOREST)
    c.draw_text_line(80, 390, "and more time focusing on what matters.", FONT_SANS_BOLD, 36, DEEP_FOREST)
    
    c.draw_asterisk_card(
        80, 760, 920, 240,
        [
            "Clear customer profiles.",
            "Accurate measurement archives.",
            "Transparent production status from fabric to delivery."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-28-organized-designer-better-business.png", "flyers/flyer-28-organized-designer-better-business.svg")


# ==============================================================================
# FLYER 29 - ONE BUSINESS, MANY RESPONSIBILITIES (Archetype B: Connected Bubbles)
# ==============================================================================
def make_flyer_29():
    c = Canvas(PAPER_CREAM)
    c.draw_logo(80, 100, "light")
    
    c.draw_speech_bubble(
        80, 260, 680, 130,
        "One business.",
        font_size=40,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        tail_dir="bottom-left"
    )
    
    c.draw_curved_arrow((140, 420), (320, 620), color=DEEP_FOREST, width=4)
    
    c.draw_text_line(260, 640, "SO MANY", FONT_SANS_BOLD, 54, DEEP_FOREST)
    c.draw_text_line(260, 705, "responsibilities.", FONT_SERIF_ITALIC, 88, VIBRANT_MINT, is_italic=True)
    
    c.draw_asterisk_card(
        80, 920, 920, 220,
        [
            "Customers. Orders. Production. Staff. Payments.",
            "Your business needs structure. Get to know AtelierDesk."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-29-one-business-so-many-responsibilities.png", "flyers/flyer-29-one-business-so-many-responsibilities.svg")


# ==============================================================================
# FLYER 30 - REIMAGINE HOW YOU MANAGE (Archetype C: Luxury Atelier + Italic Serif)
# ==============================================================================
def make_flyer_30():
    c = Canvas(DEEP_INK)
    c.set_bg_photo(IMG_ATELIER, halftone=True, dim=0.45)
    
    c.draw_logo(80, 80, "dark")
    
    c.draw_text_line(80, 220, "Reimagine how you manage", FONT_SERIF_ITALIC, 82, VIBRANT_MINT, is_italic=True)
    c.draw_text_line(80, 305, "YOUR FASHION BUSINESS.", FONT_SANS_BOLD, 58, WHITE)
    
    c.draw_asterisk_card(
        80, 900, 920, 220,
        [
            "Meet a more organized approach to running your fashion business.",
            "Explore AtelierDesk today."
        ],
        bg_color="#0E7A66",
        text_color=WHITE,
        asterisk_color=WHITE
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-30-reimagine-how-you-manage.png", "flyers/flyer-30-reimagine-how-you-manage.svg")


# ==============================================================================
# FLYER 31 - FASHION BUSINESS TIP #01 (Archetype A: Tip Badge & Asterisk Card)
# ==============================================================================
def make_flyer_31():
    c = Canvas(PAPER_WHITE)
    c.draw_text_line(80, 100, "FASHION BUSINESS TIP #01", FONT_SANS_REG, 34, VIBRANT_MINT)
    
    c.draw_text_line(80, 200, "DON'T RELY ON MEMORY", FONT_SANS_BOLD, 68, DEEP_FOREST)
    c.draw_text_line(80, 280, "to run your business.", FONT_SERIF_ITALIC, 96, VIBRANT_MINT, is_italic=True)
    
    c.draw_text_line(80, 440, "Human memory fails under the stress of deadlines.", FONT_SANS_BOLD, 32, DEEP_FOREST)
    c.draw_text_line(80, 485, "Keep customer details, orders, and specs properly organized.", FONT_SANS_BOLD, 32, DEEP_FOREST)
    
    c.draw_asterisk_card(
        80, 760, 920, 240,
        [
            "When measurements are digitized and orders are tracked,",
            "you eliminate costly remakes and build trust with clients.",
            "AtelierDesk makes record-keeping effortless."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-31-tip-01-dont-rely-on-memory.png", "flyers/flyer-31-tip-01-dont-rely-on-memory.svg")


# ==============================================================================
# FLYER 32 - FASHION BUSINESS TIP #02 (Archetype F: Stressed Founder Checking Orders)
# ==============================================================================
def make_flyer_32():
    c = Canvas(DEEP_INK)
    c.set_bg_photo(IMG_STRESSED, halftone=True, dim=0.4)
    
    c.draw_logo(80, 80, "dark")
    c.draw_text_line(80, 180, "FASHION BUSINESS TIP #02", FONT_SANS_REG, 32, VIBRANT_MINT)
    
    c.draw_text_line(80, 740, "KNOW WHERE EVERY ORDER", FONT_SANS_BOLD, 58, WHITE)
    c.draw_text_line(80, 810, "stands.", FONT_SERIF_ITALIC, 108, VIBRANT_MINT, is_italic=True)
    
    c.draw_text_line(80, 980, "Avoid last-minute surprises by having clear visibility", FONT_SANS_BOLD, 30, WHITE)
    c.draw_text_line(80, 1025, "of every order's stage in production.", FONT_SANS_BOLD, 30, WHITE)
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-32-tip-02-know-where-every-order-stands.png", "flyers/flyer-32-tip-02-know-where-every-order-stands.svg")


# ==============================================================================
# FLYER 33 - FASHION BUSINESS TIP #03 (Archetype E: Close-up Hands & Ledger)
# ==============================================================================
def make_flyer_33():
    c = Canvas(DEEP_INK)
    c.set_bg_photo(IMG_HANDS_LEDGER, halftone=True, dim=0.45)
    
    c.draw_logo(80, 80, "dark")
    c.draw_text_line(80, 180, "FASHION BUSINESS TIP #03", FONT_SANS_REG, 32, VIBRANT_MINT)
    
    c.draw_text_line(80, 260, "YOUR CUSTOMER INFORMATION", FONT_SANS_BOLD, 54, WHITE)
    c.draw_text_line(80, 330, "is an asset.", FONT_SERIF_ITALIC, 96, VIBRANT_MINT, is_italic=True)
    
    c.draw_asterisk_card(
        80, 880, 920, 240,
        [
            "Measurements, style preferences, and past order histories",
            "allow you to offer bespoke, personalized service that turns",
            "first-time customers into lifelong VIP clients."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-33-tip-03-customer-info-is-an-asset.png", "flyers/flyer-33-tip-03-customer-info-is-an-asset.svg")


# ==============================================================================
# FLYER 34 - FASHION BUSINESS TIP #04 (Archetype C: Draping Silk Photo)
# ==============================================================================
def make_flyer_34():
    c = Canvas(DEEP_INK)
    c.set_bg_photo(IMG_DRAPING, halftone=True, dim=0.4)
    
    c.draw_logo(80, 80, "dark")
    c.draw_text_line(80, 180, "FASHION BUSINESS TIP #04", FONT_SANS_REG, 32, VIBRANT_MINT)
    
    c.draw_text_line(80, 260, "More time for creativity,", FONT_SERIF_ITALIC, 82, VIBRANT_MINT, is_italic=True)
    c.draw_text_line(80, 340, "LESS FOR ADMIN.", FONT_SANS_BOLD, 64, WHITE)
    
    c.draw_oval_callout(
        540, 960, 430, 110,
        "Good systems don't restrict creativity. They protect it.",
        italic_text=None,
        border_color=VIBRANT_MINT,
        text_color=WHITE,
        tail_target=(540, 840)
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-34-tip-04-creativity-over-admin.png", "flyers/flyer-34-tip-04-creativity-over-admin.svg")


# ==============================================================================
# FLYER 35 - READY FOR THE NEXT LEVEL? (Archetype G: Designer Cutout + Speech Bubble)
# ==============================================================================
def make_flyer_35():
    c = Canvas(PAPER_WHITE)
    
    c.draw_text_line(80, 100, "READY TO TAKE YOUR FASHION", FONT_SANS_BOLD, 62, DEEP_FOREST)
    c.draw_text_line(80, 180, "business to the next level?", FONT_SERIF_ITALIC, 88, VIBRANT_MINT, is_italic=True)
    
    c.add_cutout(IMG_DESIGNER_NOBG, 340, 380, target_w=740, sticker=True, sticker_color=(16, 185, 129))
    
    c.draw_speech_bubble(
        80, 360, 440, 140,
        "Bring more clarity, control\nand professionalism to daily ops.",
        font_size=24,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        border_color=DEEP_FOREST,
        tail_dir="bottom-right"
    )

    c.draw_speech_bubble(
        80, 540, 440, 110,
        "Manage smarter with AtelierDesk.",
        font_size=24,
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        border_color=None,
        tail_dir="bottom-right"
    )

    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-35-ready-for-the-next-level.png", "flyers/flyer-35-ready-for-the-next-level.svg")


# ==============================================================================
# FLYER 36 - WHAT BETTER MANAGEMENT LOOKS LIKE (Archetype A: Checklist Matrix)
# ==============================================================================
def make_flyer_36():
    c = Canvas(PAPER_WHITE)
    c.draw_text_line(80, 100, "WHAT BETTER MANAGEMENT", FONT_SANS_BOLD, 64, DEEP_FOREST)
    c.draw_text_line(80, 180, "looks like.", FONT_SERIF_ITALIC, 104, VIBRANT_MINT, is_italic=True)
    
    y_c = 340
    for item in [
        "Fewer lost measurements and notes",
        "Less operational stress before deliveries",
        "Clearer order tracking from fabric to finish",
        "Happier customers who refer their friends"
    ]:
        c.draw.rounded_rectangle([80, y_c, 1000, y_c + 90], radius=18, fill=PAPER_CREAM, outline=DEEP_FOREST, width=2)
        font_i = get_font(FONT_SANS_BOLD, 26)
        c.draw.text((120, y_c + 28), f"[+]  {item}", font=font_i, fill=DEEP_FOREST)
        y_c += 115

    c.draw_asterisk_card(
        80, 880, 920, 220,
        [
            "Bring structure to your fashion operations.",
            "Experience the calm flow of AtelierDesk."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )

    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-36-what-better-management-looks-like.png", "flyers/flyer-36-what-better-management-looks-like.svg")


# ==============================================================================
# FLYER 37 - SOLO DESIGNER OR GROWING TEAM (Archetype G: Tailor Shrug Cutout)
# ==============================================================================
def make_flyer_37():
    c = Canvas(PAPER_WHITE)
    
    c.draw_text_line(80, 100, "SOLO DESIGNER OR", FONT_SANS_BOLD, 68, DEEP_FOREST)
    c.draw_text_line(80, 180, "growing team?", FONT_SERIF_ITALIC, 102, VIBRANT_MINT, is_italic=True)
    
    c.add_cutout(IMG_TAILOR_SHRUG_NOBG, 320, 420, target_w=760, sticker=True, sticker_color=(16, 185, 129))
    
    c.draw_speech_bubble(
        80, 360, 460, 130,
        "AtelierDesk adapts to your size",
        font_size=28,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        border_color=DEEP_FOREST,
        tail_dir="bottom-right"
    )
    
    c.draw_speech_bubble(
        80, 520, 440, 110,
        "and scale of production.",
        font_size=28,
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        border_color=None,
        tail_dir="bottom-right"
    )

    c.draw_logo(80, 1240, "light")
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-37-solo-designer-or-growing-team.png", "flyers/flyer-37-solo-designer-or-growing-team.svg")


# ==============================================================================
# FLYER 38 - FUTURE OF FASHION MANAGEMENT (Archetype D: Futuristic Typography)
# ==============================================================================
def make_flyer_38():
    c = Canvas(DEEP_INK)
    c.draw_logo(80, 100, "dark")
    
    c.draw_text_line(80, 280, "THE FUTURE OF", FONT_SANS_BOLD, 74, WHITE)
    c.draw_text_line(80, 365, "fashion management.", FONT_SERIF_ITALIC, 98, VIBRANT_MINT, is_italic=True)
    
    c.draw_text_line(80, 540, "Technology designed specifically for the way", FONT_SANS_BOLD, 36, WHITE)
    c.draw_text_line(80, 590, "fashion businesses work.", FONT_SANS_BOLD, 36, WHITE)
    
    c.draw_asterisk_card(
        80, 780, 920, 260,
        [
            "Built with love for modern ateliers, independent designers,",
            "and bespoke tailors who value precision and craft.",
            "Experience AtelierDesk today."
        ],
        bg_color="#0E7A66",
        text_color=WHITE,
        asterisk_color=WHITE
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-38-future-of-fashion-management.png", "flyers/flyer-38-future-of-fashion-management.svg")


# ==============================================================================
# FLYER 39 - HAVE YOU DISCOVERED STITCHFLOW? (Archetype B: Speech Bubble + Arrow)
# ==============================================================================
def make_flyer_39():
    c = Canvas(PAPER_CREAM)
    c.draw_logo(80, 100, "light")
    
    c.draw_speech_bubble(
        80, 260, 680, 130,
        "Have you discovered",
        font_size=40,
        bg_color=WHITE,
        text_color=DEEP_FOREST,
        tail_dir="bottom-left"
    )
    
    c.draw_curved_arrow((140, 420), (320, 620), color=DEEP_FOREST, width=4)
    
    c.draw_text_line(260, 640, "STITCHFLOW YET?", FONT_SANS_BOLD, 54, DEEP_FOREST)
    c.draw_text_line(260, 705, "join the community.", FONT_SERIF_ITALIC, 88, VIBRANT_MINT, is_italic=True)
    
    c.draw_asterisk_card(
        80, 920, 920, 220,
        [
            "Join fashion entrepreneurs who are managing their businesses",
            "with more structure and less operational stress."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_minimal_arrow(960, 1255, DEEP_FOREST)
    c.save("flyers/flyer-39-have-you-discovered-atelierdesk.png", "flyers/flyer-39-have-you-discovered-atelierdesk.svg")


# ==============================================================================
# FLYER 40 - YOUR BUSINESS, YOUR NEXT CHAPTER (Archetype A: Grand Finale Hero)
# ==============================================================================
def make_flyer_40():
    c = Canvas(DEEP_INK)
    c.draw_logo(80, 100, "dark")
    
    c.draw_text_line(80, 260, "YOUR BUSINESS. YOUR PASSION.", FONT_SANS_BOLD, 56, WHITE)
    c.draw_text_line(80, 340, "Your next chapter.", FONT_SERIF_ITALIC, 108, VIBRANT_MINT, is_italic=True)
    
    c.draw_text_line(80, 520, "Run your fashion business with clarity, structure and confidence.", FONT_SANS_BOLD, 32, WHITE)
    
    c.draw_asterisk_card(
        80, 760, 920, 280,
        [
            "From your first bespoke client to hundreds of monthly orders,",
            "AtelierDesk is the foundation that keeps your business running smoothly.",
            "Welcome to the new standard in fashion management.",
            "Follow @atelierdeskapp."
        ],
        bg_color=VIBRANT_MINT,
        text_color=WHITE,
        asterisk_color=DEEP_FOREST
    )
    
    c.draw_minimal_arrow(960, 1255, WHITE)
    c.save("flyers/flyer-40-your-business-your-next-chapter.png", "flyers/flyer-40-your-business-your-next-chapter.svg")


def generate_all():
    print("=== Generating All 40 AtelierDesk Flyers (Billboxx Style: Halftone + Stickers + Mixed Fonts) ===")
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
    print("=== All 40 Flyers Generated Successfully! ===")


if __name__ == "__main__":
    generate_all()
