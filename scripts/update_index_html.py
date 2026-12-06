import os

FLYER_DATA = [
    # Phase 1
    ("01", "flyer-01-something-new-is-coming", "Phase 1 — Building Curiosity", "SOMETHING NEW IS COMING.", "The way you manage your fashion business is about to change.", "Light Mode", "mode-light"),
    ("02", "flyer-02-business-behind-the-fashion", "Phase 1 — Building Curiosity", "BUILT FOR THE BUSINESS BEHIND THE FASHION.", "For fashion designers. For fashion brands. For growing studios.", "Light Mode", "mode-light"),
    ("03", "flyer-03-a-new-chapter", "Phase 1 — Building Curiosity", "A NEW CHAPTER FOR FASHION ENTREPRENEURS.", "Your craft is creative. Your business should be organized.", "Dark Mode", "mode-dark"),
    ("04", "flyer-04-the-countdown-begins", "Phase 1 — Building Curiosity", "THE COUNTDOWN BEGINS.", "Something purpose-built for fashion businesses is coming.", "Dark Mode", "mode-dark"),

    # Phase 2
    ("05", "flyer-05-business-behind-the-designs", "Phase 2 — The Problem Space", "BEHIND EVERY BEAUTIFUL DESIGN IS A BUSINESS TO RUN.", "Orders. Measurements. Deadlines. Production. Deliveries.", "Light Mode", "mode-light"),
    ("06", "flyer-06-too-much-to-keep-track-of", "Phase 2 — The Problem Space", "TOO MUCH TO KEEP TRACK OF?", "Stop losing measurements, scrambling for order details and chasing paperwork.", "Dark Mode", "mode-dark"),
    ("07", "flyer-07-your-talent-deserves-better-systems", "Phase 2 — The Problem Space", "YOUR TALENT DESERVES BETTER SYSTEMS.", "Fashion businesses do not fail from a lack of creativity.", "Light Mode", "mode-light"),
    ("08", "flyer-08-growing-pains", "Phase 2 — The Problem Space", "GROWING YOUR FASHION BRAND SHOULDN'T FEEL THIS CHAOTIC.", "More customers shouldn't mean more confusion.", "Dark Mode", "mode-dark"),

    # Phase 3
    ("09", "flyer-09-meet-atelierdesk", "Phase 3 — Introducing AtelierDesk", "MEET STITCHFLOW.", "The business management platform built for modern fashion brands.", "Brand Emerald", "mode-dark"),
    ("10", "flyer-10-what-is-atelierdesk", "Phase 3 — Introducing AtelierDesk", "WHAT IS STITCHFLOW?", "One place to manage your fashion operations from order to delivery.", "Light Mode", "mode-light"),
    ("11", "flyer-11-your-fashion-business-organized", "Phase 3 — Introducing AtelierDesk", "YOUR ENTIRE FASHION BUSINESS. FINALLY ORGANIZED.", "From initial measurement to final delivery.", "Dark Mode", "mode-dark"),
    ("12", "flyer-12-designed-for-fashion", "Phase 3 — Introducing AtelierDesk", "NOT GENERIC SOFTWARE. PURPOSE-BUILT FOR FASHION.", "Tailored for designers, ateliers and fashion entrepreneurs.", "Light Mode", "mode-light"),
    ("13", "flyer-13-everything-connected", "Phase 3 — Introducing AtelierDesk", "EVERYTHING CONNECTED. NOTHING FORGOTTEN.", "Clients, orders, measurements and production in one seamless workspace.", "Dark Mode", "mode-dark"),

    # Phase 4
    ("14", "flyer-14-your-customers-organized", "Phase 4 — Product Proof & Audience", "EVERY CUSTOMER. EVERY MEASUREMENT. SAVED.", "Say goodbye to scattered notebooks and lost WhatsApp messages.", "Light Mode", "mode-light"),
    ("15", "flyer-15-orders-under-control", "Phase 4 — Product Proof & Audience", "TRACK EVERY ORDER FROM FABRIC TO FINISH.", "Never wonder what stage a garment is at again.", "Dark Mode", "mode-dark"),
    ("16", "flyer-16-beyond-the-sewing-machine", "Phase 4 — Product Proof & Audience", "BEYOND THE SEWING MACHINE.", "Great fashion businesses run on clear numbers and clean records.", "Light Mode", "mode-light"),
    ("17", "flyer-17-built-for-different-sizes", "Phase 4 — Product Proof & Audience", "BUILT FOR BESPOKE, READY-TO-WEAR & BRIDAL STUDIOS.", "Whether you make one-off pieces or seasonal collections.", "Dark Mode", "mode-dark"),

    # Phase 5
    ("18", "flyer-18-almost-ready", "Phase 5 — The Countdown & Launch", "WE'RE ALMOST READY.", "The tools your fashion business has been waiting for.", "Light Mode", "mode-light"),
    ("19", "flyer-19-tomorrow-we-make-our-move", "Phase 5 — The Countdown & Launch", "TOMORROW, WE MAKE OUR MOVE.", "Tomorrow, managing your fashion business gets simpler.", "Dark Mode", "mode-dark"),
    ("20", "flyer-20-atelierdesk-officially-live", "Phase 5 — The Countdown & Launch", "STITCHFLOW IS OFFICIALLY LIVE!", "The wait is over. Experience structured fashion management.", "Brand Emerald", "mode-dark"),

    # Phase 6
    ("21", "flyer-21-your-business-deserves-organization", "Phase 6 — Expansion & Core Pillars", "YOUR BUSINESS DESERVES ORGANIZATION.", "Stop managing through scattered information. Bring more structure.", "Light Mode", "mode-light"),
    ("22", "flyer-22-fashion-is-more-than-sewing", "Phase 6 — Expansion & Core Pillars", "FASHION IS MORE THAN SEWING.", "Customers, orders, measurements, production and payments.", "Light Mode", "mode-light"),
    ("23", "flyer-23-meet-your-business-companion", "Phase 6 — Expansion & Core Pillars", "MEET YOUR NEW BUSINESS COMPANION.", "A platform designed to help fashion businesses stay organized.", "Dark Mode", "mode-dark"),
    ("24", "flyer-24-still-managing-everything-manually", "Phase 6 — Expansion & Core Pillars", "STILL MANAGING EVERYTHING MANUALLY?", "There is a smarter way to organize your fashion business.", "Light Mode", "mode-light"),
    ("25", "flyer-25-every-customer-matters", "Phase 6 — Expansion & Core Pillars", "EVERY CUSTOMER MATTERS.", "Keep customer information organized and build lasting relationships.", "Light Mode", "mode-light"),
    ("26", "flyer-26-every-order-tells-a-story", "Phase 6 — Expansion & Core Pillars", "EVERY ORDER TELLS A STORY.", "From the first customer request to completed work.", "Dark Mode", "mode-dark"),
    ("27", "flyer-27-big-dreams-deserve-better-systems", "Phase 6 — Expansion & Core Pillars", "BIG DREAMS DESERVE BETTER SYSTEMS.", "Whether starting out or scaling, build with organization in mind.", "Light Mode", "mode-light"),
    ("28", "flyer-28-organized-designer-better-business", "Phase 6 — Expansion & Core Pillars", "ORGANIZED DESIGNER. BETTER BUSINESS.", "Spend less time searching for information, more time on craft.", "Dark Mode", "mode-dark"),
    ("29", "flyer-29-one-business-so-many-responsibilities", "Phase 6 — Expansion & Core Pillars", "ONE BUSINESS. SO MANY RESPONSIBILITIES.", "Customers. Orders. Production. Staff. Payments. Structure awaits.", "Light Mode", "mode-light"),
    ("30", "flyer-30-reimagine-how-you-manage", "Phase 6 — Expansion & Core Pillars", "REIMAGINE HOW YOU MANAGE YOUR FASHION BUSINESS.", "Meet a modern, calm approach to running your fashion business.", "Dark Mode", "mode-dark"),

    # Phase 7
    ("31", "flyer-31-tip-01-dont-rely-on-memory", "Phase 7 — Educational & Growth", "FASHION BUSINESS TIP #01: DON'T RELY ON MEMORY.", "Keep important customer details, orders and specs organized.", "Light Mode", "mode-light"),
    ("32", "flyer-32-tip-02-know-where-every-order-stands", "Phase 7 — Educational & Growth", "FASHION BUSINESS TIP #02: KNOW WHERE EVERY ORDER STANDS.", "Clear production visibility prevents missed deadlines.", "Dark Mode", "mode-dark"),
    ("33", "flyer-33-tip-03-customer-info-is-an-asset", "Phase 7 — Educational & Growth", "FASHION BUSINESS TIP #03: CUSTOMER INFO IS AN ASSET.", "Measurements, preferences and history help you serve clients better.", "Light Mode", "mode-light"),
    ("34", "flyer-34-tip-04-creativity-over-admin", "Phase 7 — Educational & Growth", "FASHION BUSINESS TIP #04: MORE CREATIVITY, LESS ADMIN.", "Good systems give you room to do your best creative work.", "Dark Mode", "mode-dark"),
    ("35", "flyer-35-ready-for-the-next-level", "Phase 7 — Educational & Growth", "READY TO TAKE YOUR FASHION BUSINESS TO THE NEXT LEVEL?", "Build your business with confidence, clarity and structure.", "Light Mode", "mode-light"),
    ("36", "flyer-36-what-better-management-looks-like", "Phase 7 — Educational & Growth", "WHAT BETTER MANAGEMENT LOOKS LIKE.", "Less stress. Clearer orders. Happier customers. Better flow.", "Dark Mode", "mode-dark"),
    ("37", "flyer-37-solo-designer-or-growing-team", "Phase 7 — Educational & Growth", "SOLO DESIGNER OR GROWING TEAM?", "AtelierDesk adapts to the size and scale of your fashion business.", "Light Mode", "mode-light"),
    ("38", "flyer-38-future-of-fashion-management", "Phase 7 — Educational & Growth", "THE FUTURE OF FASHION BUSINESS MANAGEMENT.", "Designed for the modern fashion entrepreneur.", "Dark Mode", "mode-dark"),
    ("39", "flyer-39-have-you-discovered-atelierdesk", "Phase 7 — Educational & Growth", "HAVE YOU DISCOVERED STITCHFLOW?", "Join fashion entrepreneurs bringing structure to their craft.", "Light Mode", "mode-light"),
    ("40", "flyer-40-your-business-your-next-chapter", "Phase 7 — Educational & Growth", "YOUR BUSINESS. YOUR PASSION. YOUR NEXT CHAPTER.", "Run your fashion business with clarity, structure and confidence.", "Brand Emerald", "mode-dark"),
]

phases = {}
for item in FLYER_DATA:
    p = item[2]
    if p not in phases:
        phases[p] = []
    phases[p].append(item)

html = '''<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AtelierDesk — 40 Official Social Media Campaign Flyers (PNG & CorelDraw SVG)</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Manrope:wght@400;600&family=Instrument+Serif:ital@1&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      background: #121016;
      color: #FAF8F5;
      font-family: 'Space Grotesk', system-ui, sans-serif;
      padding: 40px 24px 120px;
    }
    header {
      max-width: 1440px;
      margin: 0 auto 40px;
      padding-bottom: 28px;
      border-bottom: 1px solid rgba(250, 248, 245, 0.12);
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 20px;
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 18px;
    }
    .badge {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      background: linear-gradient(140deg, #0E7A66, #0A5647);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 8px 20px rgba(14, 122, 102, 0.3);
    }
    h1 {
      font-size: 30px;
      font-weight: 700;
      letter-spacing: -0.01em;
    }
    .subtitle {
      font-size: 14px;
      color: #A29EAA;
      margin-top: 4px;
      font-family: 'Manrope', sans-serif;
    }
    .stats-row {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }
    .tag {
      font-size: 13px;
      font-weight: 600;
      padding: 8px 18px;
      border-radius: 24px;
      background: rgba(14, 122, 102, 0.25);
      color: #4FC3A1;
      border: 1px solid rgba(79, 195, 161, 0.35);
    }
    .tag-alt {
      background: rgba(192, 113, 74, 0.2);
      color: #E28C63;
      border: 1px solid rgba(192, 113, 74, 0.35);
    }
    .phase-title {
      max-width: 1440px;
      margin: 64px auto 28px;
      font-size: 15px;
      font-weight: 700;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: #C0714A;
      display: flex;
      align-items: center;
      gap: 18px;
    }
    .phase-title::after {
      content: "";
      flex: 1;
      height: 1px;
      background: rgba(250, 248, 245, 0.12);
    }
    .grid {
      max-width: 1440px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 32px;
    }
    .card {
      background: #1A1722;
      border: 1px solid rgba(250, 248, 245, 0.1);
      border-radius: 22px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .card:hover {
      transform: translateY(-5px);
      border-color: #0E7A66;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
    }
    .img-wrap {
      position: relative;
      width: 100%;
      aspect-ratio: 4 / 5;
      background: #25222E;
      overflow: hidden;
    }
    .img-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.3s ease;
    }
    .card:hover .img-wrap img {
      transform: scale(1.02);
    }
    .info {
      padding: 22px;
      display: flex;
      flex-direction: column;
      flex: 1;
      gap: 12px;
    }
    .meta-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .num {
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: #0E7A66;
    }
    .mode-pill {
      font-size: 11px;
      padding: 4px 10px;
      border-radius: 12px;
      font-weight: 600;
    }
    .mode-light {
      background: #FAF8F5;
      color: #14121A;
    }
    .mode-dark {
      background: #282433;
      color: #FAF8F5;
    }
    .title {
      font-size: 15px;
      font-weight: 700;
      color: #FAF8F5;
      line-height: 1.35;
    }
    .copy {
      font-size: 13px;
      color: #A29EAA;
      line-height: 1.45;
      font-family: 'Manrope', sans-serif;
      flex: 1;
    }
    .btn-wrap {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-top: 10px;
      padding-top: 14px;
      border-top: 1px solid rgba(250, 248, 245, 0.08);
    }
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 10px 14px;
      border-radius: 12px;
      text-decoration: none;
      font-size: 12px;
      font-weight: 600;
      transition: background 0.15s ease, color 0.15s ease;
      text-align: center;
    }
    .btn-png {
      background: #FAF8F5;
      color: #14121A;
    }
    .btn-png:hover {
      background: #EAE5DE;
    }
    .btn-svg {
      background: rgba(14, 122, 102, 0.25);
      color: #4FC3A1;
      border: 1px solid rgba(79, 195, 161, 0.35);
    }
    .btn-svg:hover {
      background: #0E7A66;
      color: #FFFFFF;
    }
  </style>
</head>
<body>

  <header>
    <div class="brand">
      <div class="badge">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
          <path d="M4 12C4 7.58172 7.58172 4 12 4C16.4183 4 20 7.58172 20 12C20 16.4183 16.4183 20 12 20C7.58172 20 4 16.4183 4 12Z" stroke="#FAF8F5" stroke-width="2"/>
          <circle cx="12" cy="12" r="3" fill="#FAF8F5"/>
        </svg>
      </div>
      <div>
        <h1>AtelierDesk Official Campaign</h1>
        <div class="subtitle">Complete 40-Flyer Social Media Suite &bull; Instagram 4:5 (1080 &times; 1350 px) &bull; PNG + CorelDraw Vector SVG</div>
      </div>
    </div>
    <div class="stats-row">
      <span class="tag">40 Flyers Delivered</span>
      <span class="tag tag-alt">CorelDraw SVG Ready</span>
      <span class="tag">@atelierdeskapp</span>
    </div>
  </header>
'''

for phase_name, items in phases.items():
    html += f'\n  <div class="phase-title">{phase_name}</div>\n  <div class="grid">\n'
    for num, slug, _, headline, copy, mode_name, mode_class in items:
        html += f'''    <!-- Flyer {num} -->
    <div class="card">
      <div class="img-wrap"><img src="{slug}.png?v=4" alt="Flyer {num}" loading="lazy"></div>
      <div class="info">
        <div class="meta-row">
          <span class="num">Flyer {num}</span>
          <span class="mode-pill {mode_class}">{mode_name}</span>
        </div>
        <div class="title">{headline}</div>
        <p class="copy">{copy}</p>
        <div class="btn-wrap">
          <a href="{slug}.png" target="_blank" download class="btn btn-png">PNG 1080p</a>
          <a href="{slug}.svg" target="_blank" download class="btn btn-svg">CorelDraw SVG</a>
        </div>
      </div>
    </div>
'''
    html += '  </div>\n'

html += '''
</body>
</html>
'''

with open("flyers/index.html", "w", encoding="utf-8") as f:
    f.write(html)

print("Updated flyers/index.html with all 40 flyers successfully!")

