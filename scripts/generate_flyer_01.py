#!/usr/bin/env python3
"""Generate Flyer 01: Something is coming (Phase 1 — Building Curiosity)
Instagram Portrait Post: 1080 x 1350 pixels (4:5)
Exports both PNG and SVG (CorelDraw editable).
"""

from pathlib import Path
import sys

ROOT = Path(__file__).resolve().parents[1]
sys.path.append(str(ROOT / "scripts"))
import generate_all_flyers

if __name__ == "__main__":
    generate_all_flyers.make_flyer_01()
