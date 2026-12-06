from pathlib import Path

from PIL import Image, ImageDraw, ImageFont


ROOT = Path(__file__).resolve().parents[1]
ICON_PATH = ROOT / "mobile" / "assets" / "images" / "icon.png"
OUTPUT_PATH = ROOT / "website" / "assets" / "atelierdesk-social.png"
WIDTH, HEIGHT = 1200, 630

PAPER = "#FAF8F5"
INK = "#1C1A22"
IRIS = "#0E7A66"
IRIS_DARK = "#0A5647"
IRIS_LIGHT = "#E4F1EC"
TERRACOTTA = "#C0714A"
SLATE = "#6B6672"
LINE = "#E9E5DF"


def load_font(size: int, bold: bool = False) -> ImageFont.FreeTypeFont | ImageFont.ImageFont:
    candidates = (
        [
            Path("C:/Windows/Fonts/segoeuib.ttf"),
            Path("/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf"),
        ]
        if bold
        else [
            Path("C:/Windows/Fonts/segoeui.ttf"),
            Path("/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf"),
        ]
    )
    for candidate in candidates:
        if candidate.exists():
            return ImageFont.truetype(str(candidate), size=size)
    return ImageFont.load_default()


def main() -> None:
    image = Image.new("RGB", (WIDTH, HEIGHT), PAPER)
    draw = ImageDraw.Draw(image)

    draw.rectangle((0, 0, 16, HEIGHT), fill=IRIS)
    draw.rounded_rectangle((738, 40, 1160, 590), radius=28, fill=IRIS_LIGHT)

    icon = Image.open(ICON_PATH).convert("RGB")
    icon.thumbnail((70, 70), Image.Resampling.LANCZOS)
    image.paste(icon, (72, 62))

    draw.text((158, 70), "AtelierDesk", font=load_font(34, bold=True), fill=INK)
    draw.text(
        (74, 190),
        "BUILT FOR FASHION STUDIOS IN NIGERIA",
        font=load_font(17, bold=True),
        fill=IRIS,
    )
    draw.rounded_rectangle((74, 229, 126, 235), radius=3, fill=TERRACOTTA)

    draw.text((72, 270), "Run your fashion", font=load_font(52, bold=True), fill=INK)
    draw.text((72, 336), "business smarter.", font=load_font(52, bold=True), fill=INK)
    draw.text(
        (76, 424),
        "Measurements, orders, payments and deliveries",
        font=load_font(22),
        fill=SLATE,
    )
    draw.text((76, 458), "organized in one calm workspace.", font=load_font(22), fill=SLATE)

    draw.rounded_rectangle((76, 526, 691, 576), radius=12, fill=INK)
    draw.text(
        (96, 540),
        "CLIENTS     MEASUREMENTS     ORDERS     PAYMENTS",
        font=load_font(15, bold=True),
        fill=PAPER,
    )

    draw.rounded_rectangle((784, 82, 1114, 548), radius=20, fill="white", outline=LINE, width=2)
    draw.text((812, 110), "YOUR STUDIO, IN SYNC", font=load_font(15, bold=True), fill=IRIS)
    draw.text((812, 144), "Everything in one place", font=load_font(24, bold=True), fill=INK)
    draw.line((812, 190, 1086, 190), fill=LINE, width=2)

    rows = [
        ("01", "Client measurements", "Profiles and history"),
        ("02", "Production orders", "Stages and due dates"),
        ("03", "Payments and receipts", "Deposits and balances"),
    ]
    for index, (number, title, detail) in enumerate(rows):
        top = 218 + index * 94
        draw.rounded_rectangle((812, top, 860, top + 48), radius=12, fill=IRIS_LIGHT)
        draw.text((823, top + 15), number, font=load_font(15, bold=True), fill=IRIS_DARK)
        draw.text((876, top + 2), title, font=load_font(17, bold=True), fill=INK)
        draw.text((876, top + 29), detail, font=load_font(14), fill=SLATE)
        if index < len(rows) - 1:
            draw.line((876, top + 68, 1086, top + 68), fill=LINE, width=1)

    draw.text((812, 508), "atelierdesk.hwebtechnologies.com", font=load_font(13), fill=IRIS_DARK)

    OUTPUT_PATH.parent.mkdir(parents=True, exist_ok=True)
    image.save(OUTPUT_PATH, format="PNG", optimize=True)
    print(f"Generated {OUTPUT_PATH} ({WIDTH}x{HEIGHT})")


if __name__ == "__main__":
    main()