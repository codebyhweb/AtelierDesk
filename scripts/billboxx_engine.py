"""
AtelierDesk Billboxx-Inspired Design Engine
Implements:
1. Mixed Typography: Ultra-bold Grotesk Sans + Flowing Editorial Italic Serif Display accents
2. Halftone Dot Texture Overlay on Photos
3. Sticker Cutout with vibrant silhouette borders
4. Speech Bubbles with pointer tails
5. Callout Ovals with pointer loops
6. Curved vector arrows connecting thoughts
7. Asterisk highlight cards
8. SVG vector generation for CorelDraw
"""

import os
import math
from PIL import Image, ImageDraw, ImageFont, ImageFilter, ImageOps

# Brand Palette
DEEP_FOREST = "#0A241D"       # Dark text / Ink
DEEP_INK = "#0D1815"          # Dark background
PAPER_WHITE = "#FFFFFF"       # Crisp white background
PAPER_CREAM = "#FAF8F5"       # Warm editorial off-white
VIBRANT_MINT = "#10B981"      # Primary electric accent (Billboxx lime/green equivalent)
VIBRANT_LIME = "#84CC16"      # Extra punchy green
TERRACOTTA = "#C0714A"        # Secondary warm accent
MUTED_SLATE = "#5C6B66"       # Supporting text

# Fonts
FONTS_DIR = "flyers/fonts"
FONT_SANS_BOLD = os.path.join(FONTS_DIR, "SpaceGrotesk-Bold.ttf")
FONT_SANS_REG = os.path.join(FONTS_DIR, "SpaceGrotesk-Regular.ttf")
FONT_SERIF_ITALIC = os.path.join(FONTS_DIR, "InstrumentSerif-Italic.ttf")
FONT_SERIF_REG = os.path.join(FONTS_DIR, "InstrumentSerif-Regular.ttf")
FONT_BODY = os.path.join(FONTS_DIR, "Manrope-Regular.ttf")


def get_font(path, size):
    try:
        return ImageFont.truetype(path, int(size))
    except Exception:
        return ImageFont.load_default()


def apply_halftone_dot_texture(image, dot_spacing=12, max_radius=4.5, dot_color=(0, 0, 0), opacity=0.3):
    """
    Applies a subtle, authentic print halftone dot screen texture over a photo,
    recreating the high-end editorial zine aesthetic from Billboxx references.
    """
    img = image.convert("RGBA")
    w, h = img.size
    
    # Create grayscale luminance map
    gray = image.convert("L")
    
    # Dot overlay layer
    dot_layer = Image.new("RGBA", (w, h), (0, 0, 0, 0))
    draw = ImageDraw.Draw(dot_layer)
    
    for y in range(0, h, dot_spacing):
        for x in range(0, w, dot_spacing):
            lum = gray.getpixel((x, y))
            # Darker areas get slightly larger dots, bright areas smaller
            factor = (255 - lum) / 255.0
            r = max(0.8, factor * max_radius)
            alpha = int(255 * opacity * (0.4 + 0.6 * factor))
            c = (*dot_color[:3], alpha)
            draw.ellipse([x - r, y - r, x + r, y + r], fill=c)
            
    # Composite over image
    return Image.alpha_composite(img, dot_layer)


def create_sticker_cutout(cutout_img, outline_color=(16, 185, 129), outline_width=14):
    """
    Takes an RGBA cutout and creates a vibrant, offset sticker silhouette border around it,
    matching Billboxx reference image 8 (the shrugging tailor/entrepreneur).
    """
    img = cutout_img.convert("RGBA")
    w, h = img.size
    
    # Extract alpha
    alpha = img.split()[-1]
    
    # Dilate alpha mask to create the sticker border
    dilated = alpha.filter(ImageFilter.MaxFilter(outline_width * 2 + 1))
    
    # Create colored silhouette layer
    sticker_layer = Image.new("RGBA", (w, h), (*outline_color[:3], 255))
    sticker_layer.putalpha(dilated)
    
    # Composite the original cutout on top of the sticker outline
    final_img = Image.alpha_composite(sticker_layer, img)
    return final_img


def draw_speech_bubble(draw, x, y, w, h, text, font, bg_color="#FFFFFF", border_color=None, 
                       border_width=2, text_color="#0A241D", tail_direction="bottom-left", tail_length=30):
    """
    Draws a modern rounded speech bubble with a distinct pointer tail.
    """
    rx = 24
    # Main bubble
    draw.rounded_rectangle([x, y, x + w, y + h], radius=rx, fill=bg_color, outline=border_color, width=border_width if border_color else 0)
    
    # Pointer tail
    if tail_direction == "bottom-left":
        p1 = (x + 40, y + h - 1)
        p2 = (x + 75, y + h - 1)
        p3 = (x + 20, y + h + tail_length)
    elif tail_direction == "bottom-right":
        p1 = (x + w - 75, y + h - 1)
        p2 = (x + w - 40, y + h - 1)
        p3 = (x + w - 20, y + h + tail_length)
    elif tail_direction == "top-left":
        p1 = (x + 40, y + 1)
        p2 = (x + 75, y + 1)
        p3 = (x + 20, y - tail_length)
    else:
        p1 = (x + 40, y + h - 1)
        p2 = (x + 75, y + h - 1)
        p3 = (x + 20, y + h + tail_length)
        
    draw.polygon([p1, p2, p3], fill=bg_color)
    if border_color and border_width > 0:
        draw.line([p1, p3, p2], fill=border_color, width=border_width)

    # Center text inside bubble
    bbox = font.getbbox(text)
    tw = bbox[2] - bbox[0]
    th = bbox[3] - bbox[1]
    tx = x + (w - tw) // 2
    ty = y + (h - th) // 2
    draw.text((tx, ty), text, font=font, fill=text_color)


def draw_asterisk_card(draw, x, y, w, h, text_lines, body_font, bg_color="#10B981", 
                       text_color="#FFFFFF", asterisk_color="#0A241D"):
    """
    Draws the iconic Billboxx highlight card with an asterisk badge overlapping the top-left corner.
    """
    # Main rounded card
    draw.rounded_rectangle([x, y, x + w, y + h], radius=24, fill=bg_color)
    
    # Asterisk badge overlapping top-left
    ast_font = get_font(FONT_SANS_BOLD, 52)
    draw.text((x - 16, y - 26), "*", font=ast_font, fill=asterisk_color)
    
    # Body text inside card
    curr_y = y + 24
    for line in text_lines:
        draw.text((x + 36, curr_y), line, font=body_font, fill=text_color)
        curr_y += 32


def draw_curved_arrow(draw, start_xy, end_xy, color="#0A241D", width=4):
    """
    Draws a curved connector arrow with a sleek arrowhead pointing from start to end.
    """
    x1, y1 = start_xy
    x2, y2 = end_xy
    
    # Approximate smooth curve using quadratic bezier points
    ctrl_x = x1 - 40
    ctrl_y = (y1 + y2) // 2
    
    points = []
    for t in [i / 30.0 for i in range(31)]:
        bx = (1 - t)**2 * x1 + 2 * (1 - t) * t * ctrl_x + t**2 * x2
        by = (1 - t)**2 * y1 + 2 * (1 - t) * t * ctrl_y + t**2 * y2
        points.append((bx, by))
        
    for i in range(len(points) - 1):
        draw.line([points[i], points[i+1]], fill=color, width=width)
        
    # Arrow head at end
    angle = math.atan2(points[-1][1] - points[-3][1], points[-1][0] - points[-3][0])
    arrow_len = 18
    p1 = (x2 - arrow_len * math.cos(angle - math.pi / 6), y2 - arrow_len * math.sin(angle - math.pi / 6))
    p2 = (x2 - arrow_len * math.cos(angle + math.pi / 6), y2 - arrow_len * math.sin(angle + math.pi / 6))
    draw.line([points[-1], p1], fill=color, width=width)
    draw.line([points[-1], p2], fill=color, width=width)


def draw_atelierdesk_logo(draw, x, y, theme="light"):
    """
    Draws official AtelierDesk logo (the iconic 4-rounded-diamond icon + wordmark).
    """
    fill_a = "#10B981" if theme == "light" else "#4FC3A1"
    fill_b = "#0A241D" if theme == "light" else "#FFFFFF"
    text_color = "#0A241D" if theme == "light" else "#FFFFFF"
    
    # 4 rounded quadrants (diamond motif)
    sz = 14
    gap = 4
    draw.rounded_rectangle([x, y, x + sz, y + sz], radius=4, fill=fill_a)
    draw.rounded_rectangle([x + sz + gap, y, x + sz * 2 + gap, y + sz], radius=4, fill=fill_b)
    draw.rounded_rectangle([x, y + sz + gap, x + sz, y + sz * 2 + gap], radius=4, fill=fill_b)
    draw.rounded_rectangle([x + sz + gap, y + sz + gap, x + sz * 2 + gap, y + sz * 2 + gap], radius=4, fill=fill_a)
    
    # Wordmark
    font_logo = get_font(FONT_SANS_BOLD, 30)
    draw.text((x + sz * 2 + gap + 16, y + 2), "AtelierDesk", font=font_logo, fill=text_color)

