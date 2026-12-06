import os
from pathlib import Path

stock_dir = Path("flyers/stock image")
images = sorted([f for f in stock_dir.glob("*.jpg")], key=lambda x: x.stat().st_size, reverse=True)[:60]

html = [
    "<!DOCTYPE html>",
    "<html><head><meta charset='utf-8'><style>",
    "body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #FAF8F5; padding: 24px; color: #1C1A22; }",
    "h2 { margin-bottom: 20px; font-weight: 700; color: #0E7A66; }",
    ".grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; }",
    ".card { background: #fff; border: 1px solid #E9E5DF; border-radius: 12px; overflow: hidden; padding: 10px; display: flex; flex-direction: column; align-items: center; }",
    "img { width: 100%; height: 200px; object-fit: cover; border-radius: 8px; background: #eee; }",
    ".name { margin: 10px 0 2px; font-size: 13px; font-weight: 600; }",
    ".size { font-size: 11px; color: #6B6672; }",
    "</style></head><body>",
    "<h2>AtelierDesk Stock Image Library (Top Candidates by Resolution)</h2>",
    "<div class='grid'>"
]

for img in images:
    rel_path = f"stock image/{img.name}"
    html.append(f"<div class='card'><img src='{rel_path}' loading='lazy'><div class='name'>{img.name}</div><div class='size'>{img.stat().st_size // 1024} KB</div></div>")

html.append("</div></body></html>")

Path("flyers/stock_preview.html").write_text("\n".join(html), encoding="utf-8")
print("Saved flyers/stock_preview.html")

