#!/usr/bin/env python3
"""AtelierDesk Stock Image Enhancer & Background Remover

Processes raw stock photos for social media flyers:
1. Enhances degraded/compressed low-res images:
   - Upscales via Lanczos interpolation
   - Strips JPEG artifacts & compression blockiness
   - Enhances contrast, depth and vibrant studio color
   - Applies adaptive unsharp masking to bring back crisp garment and fabric texture
2. Removes background:
   - Isolates foreground subject with clean alpha cutout (RGBA PNG)
   - Saves to `flyers/stock image/removed-bg/`
3. Sample Card Extractor:
   - Detects and crops individual sample cards from multi-card screenshot grids
"""

import argparse
import os
import sys
from pathlib import Path
from typing import Optional, Tuple

import numpy as np
from PIL import Image, ImageDraw, ImageEnhance, ImageFilter, ImageOps

ROOT = Path(__file__).resolve().parents[1]
STOCK_DIR = ROOT / "flyers" / "stock image"
SAMPLE_DIR = ROOT / "flyers" / "sample"
REMOVED_BG_DIR = STOCK_DIR / "removed-bg"
ENHANCED_DIR = STOCK_DIR / "enhanced"


def auto_levels(img: Image.Image, clip_percent: float = 0.5) -> Image.Image:
    """Safely stretches histogram to remove muddy compression cast while preserving highlights."""
    if img.mode not in ("RGB", "RGBA"):
        img = img.convert("RGB")
    
    # Process RGB channels separately
    channels = list(img.split())
    stretched = []
    
    # Only stretch R, G, B
    for ch in channels[:3]:
        hist = ch.histogram()
        total = sum(hist)
        clip_count = int(total * (clip_percent / 100.0))
        
        # Lower bound
        accum = 0
        low = 0
        for i, count in enumerate(hist):
            accum += count
            if accum >= clip_count:
                low = i
                break
                
        # Upper bound
        accum = 0
        high = 255
        for i in range(255, -1, -1):
            accum += hist[i]
            if accum >= clip_count:
                high = i
                break
                
        if high > low:
            # Map low -> 0, high -> 255
            lut = []
            scale = 255.0 / (high - low)
            for i in range(256):
                val = int((i - low) * scale)
                lut.append(max(0, min(255, val)))
            stretched.append(ch.point(lut))
        else:
            stretched.append(ch)
            
    if len(channels) == 4:
        stretched.append(channels[3])
        return Image.merge("RGBA", stretched)
    return Image.merge("RGB", stretched)


def enhance_image(
    img: Image.Image,
    scale_factor: float = 2.0,
    target_width: Optional[int] = None,
    target_height: Optional[int] = None,
    sharpness: float = 1.35,
    contrast: float = 1.08,
    color_boost: float = 1.06,
    denoise: bool = True,
) -> Image.Image:
    """Enhance image quality, resolution, edge sharpness, and tonal depth."""
    # Ensure correct orientation from EXIF
    img = ImageOps.exif_transpose(img)
    has_alpha = img.mode == "RGBA"
    
    # 1. Subtle noise suppression on low-res JPEG artifacts before upscale
    if denoise and not has_alpha:
        # Very light box / median smoothing to kill 8x8 DCT compression noise
        smoothed = img.filter(ImageFilter.GaussianBlur(radius=0.4))
        # Blend 85% original, 15% smoothed
        img = Image.blend(img, smoothed, 0.15)
        
    # 2. Upscale with high quality Lanczos resampling
    w, h = img.size
    if target_width and target_height:
        new_w, new_h = target_width, target_height
    elif target_width:
        new_w = target_width
        new_h = int(h * (target_width / w))
    elif scale_factor > 1.0:
        new_w = int(w * scale_factor)
        new_h = int(h * scale_factor)
    else:
        new_w, new_h = w, h
        
    if (new_w, new_h) != (w, h):
        img = img.resize((new_w, new_h), Image.Resampling.LANCZOS)

    # 3. Dynamic range expansion
    if not has_alpha:
        img = auto_levels(img, clip_percent=0.6)
    
    # 4. Color & Contrast tuning
    if contrast != 1.0:
        enhancer = ImageEnhance.Contrast(img)
        img = enhancer.enhance(contrast)
        
    if color_boost != 1.0 and img.mode in ("RGB", "RGBA"):
        enhancer = ImageEnhance.Color(img)
        img = enhancer.enhance(color_boost)

    # 5. Adaptive Unsharp Masking for studio clarity
    if sharpness > 1.0:
        # Radius 1.6, percent 130%, threshold 2 preserves flat areas while making fabric and edges razor sharp
        img = img.filter(ImageFilter.UnsharpMask(radius=1.6, percent=int(sharpness * 100), threshold=2))
        
    return img


def remove_background(
    img: Image.Image,
    alpha_matting: bool = True,
) -> Image.Image:
    """Remove background from image using rembg U2Net model."""
    try:
        from rembg import remove, new_session
        session = new_session("u2net")
        result = remove(
            img,
            session=session,
            alpha_matting=alpha_matting,
            alpha_matting_foreground_threshold=240,
            alpha_matting_background_threshold=10,
            alpha_matting_erode_size=8,
        )
        return result
    except ImportError:
        print("[ERROR] 'rembg' package is not installed. Run: pip install rembg onnxruntime")
        raise
    except Exception as e:
        print(f"[ERROR] Failed to remove background: {e}")
        raise


def split_sample_grid(
    image_path: Path,
    out_dir: Optional[Path] = None,
    min_card_width: int = 150,
    min_card_height: int = 150,
) -> list[Path]:
    """Splits a multi-sample card sheet into individual sample images."""
    if out_dir is None:
        out_dir = SAMPLE_DIR / "extracted_cards"
    out_dir.mkdir(parents=True, exist_ok=True)
    
    img = Image.open(image_path).convert("RGB")
    w, h = img.size
    
    # Many WhatsApp sample sheets are arranged as 2x2, 2x3, or 3x3 grids of cards with borders
    # Let's check common grid layouts
    # If the image is roughly 1000x1280, a 2x3 grid has ~500x420 cards, 2x2 has 500x640 cards
    saved = []
    base_name = image_path.stem
    
    # Default 2-column, 3-row heuristic for card sheets
    cols = 2
    rows = 3
    cw = w // cols
    ch = h // rows
    
    card_idx = 1
    for r in range(rows):
        for c in range(cols):
            box = (c * cw, r * ch, (c + 1) * cw, (r + 1) * ch)
            card = img.crop(box)
            # Check if card is not almost uniform/blank
            stat = ImageOps.grayscale(card)
            extrema = stat.getextrema()
            if extrema and (extrema[1] - extrema[0]) > 40:
                card_filename = f"{base_name}_card_{card_idx:02d}.jpg"
                out_path = out_dir / card_filename
                card.save(out_path, quality=95)
                saved.append(out_path)
                card_idx += 1
                
    return saved


def process_file(
    file_path: Path,
    do_enhance: bool = True,
    do_remove_bg: bool = False,
    scale_factor: float = 2.0,
    target_width: Optional[int] = None,
) -> None:
    """Processes a single image file."""
    print(f"--> Processing: {file_path.name}")
    try:
        orig = Image.open(file_path)
    except Exception as e:
        print(f"    Failed to open {file_path}: {e}")
        return

    work_img = orig
    
    # Enhance
    if do_enhance:
        print("    Enhancing resolution & clarity...")
        work_img = enhance_image(
            work_img,
            scale_factor=scale_factor,
            target_width=target_width,
            sharpness=1.35,
            contrast=1.06,
            color_boost=1.05,
        )
        ENHANCED_DIR.mkdir(parents=True, exist_ok=True)
        enhanced_path = ENHANCED_DIR / f"{file_path.stem}_enhanced.png"
        work_img.save(enhanced_path, format="PNG", optimize=True)
        print(f"    [+] Saved enhanced: {enhanced_path.name} ({work_img.size[0]}x{work_img.size[1]})")

    # Remove background
    if do_remove_bg:
        print("    Extracting subject / removing background...")
        cutout = remove_background(work_img, alpha_matting=True)
        REMOVED_BG_DIR.mkdir(parents=True, exist_ok=True)
        bg_path = REMOVED_BG_DIR / f"{file_path.stem}_nobg.png"
        cutout.save(bg_path, format="PNG", optimize=True)
        print(f"    [+] Saved cutout: {bg_path.name} ({cutout.size[0]}x{cutout.size[1]})")


def main():
    parser = argparse.ArgumentParser(description="AtelierDesk Stock Image Enhancer & Background Remover")
    parser.add_argument("--input", "-i", type=str, help="Specific image filename or path in flyers/stock image")
    parser.add_argument("--all", action="store_true", help="Process all images in flyers/stock image")
    parser.add_argument("--remove-bg", action="store_true", help="Remove background from image(s)")
    parser.add_argument("--enhance", action="store_true", default=True, help="Enhance image resolution, contrast and sharpness")
    parser.add_argument("--scale", type=float, default=2.0, help="Upscale factor (default: 2.0)")
    parser.add_argument("--target-width", type=int, default=None, help="Target pixel width (e.g. 1080)")
    parser.add_argument("--split-sample", type=str, help="Split a sample sheet image into individual cards")
    
    args = parser.parse_args()

    REMOVED_BG_DIR.mkdir(parents=True, exist_ok=True)
    ENHANCED_DIR.mkdir(parents=True, exist_ok=True)

    if args.split_sample:
        target = Path(args.split_sample)
        if not target.is_absolute():
            target = SAMPLE_DIR / args.split_sample
        if not target.exists():
            print(f"File not found: {target}")
            sys.exit(1)
        cards = split_sample_grid(target)
        print(f"Extracted {len(cards)} cards to {SAMPLE_DIR / 'extracted_cards'}")
        return

    if args.input:
        target = Path(args.input)
        if not target.is_absolute():
            target = STOCK_DIR / args.input
            if not target.exists():
                # check removed-bg or enhanced
                target = Path(args.input)
        if not target.exists():
            print(f"File not found: {target}")
            sys.exit(1)
        process_file(
            target,
            do_enhance=args.enhance,
            do_remove_bg=args.remove_bg,
            scale_factor=args.scale,
            target_width=args.target_width,
        )
    elif args.all:
        stock_files = [f for f in STOCK_DIR.iterdir() if f.is_file() and f.suffix.lower() in (".jpg", ".jpeg", ".png")]
        print(f"Processing all {len(stock_files)} stock images...")
        for sf in stock_files:
            process_file(
                sf,
                do_enhance=args.enhance,
                do_remove_bg=args.remove_bg,
                scale_factor=args.scale,
                target_width=args.target_width,
            )
    else:
        print("Usage:")
        print("  python scripts/process_stock_image.py --input image10_30.jpg --remove-bg")
        print("  python scripts/process_stock_image.py --input image10_30.jpg --enhance --scale 2.5")
        print("  python scripts/process_stock_image.py --split-sample 'WhatsApp Image...jpeg'")


if __name__ == "__main__":
    main()

