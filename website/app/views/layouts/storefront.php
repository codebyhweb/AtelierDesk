<?php
$st = $settings ?? [];
$storeSlug = $st['slug'] ?? 'store';
$templateId = $st['template'] ?? 'atelier';
$theme = \app\services\StorefrontThemes::get($templateId);

$studioName = !empty($st['store_name']) ? $st['store_name'] : ($studio['name'] ?? $theme['store']);
$studioAddress = !empty($st['address']) ? $st['address'] : ($studio['address'] ?? '');
$studioPhone = !empty($st['contact_phone']) ? $st['contact_phone'] : ($studio['phone'] ?? '');
$studioEmail = !empty($st['contact_email']) ? $st['contact_email'] : ($studio['email'] ?? '');
$whatsappNum = !empty($st['whatsapp_number']) ? preg_replace('/[^0-9]/', '', $st['whatsapp_number']) : preg_replace('/[^0-9]/', '', $studio['phone'] ?? '');

$pay = json_decode($st['payment_methods'] ?? '{}', true) ?: [];
$showWatermark = !isset($pay['show_watermark']) || !empty($pay['show_watermark']);
$showAnnouncement = !isset($pay['announcement_active']) || !empty($pay['announcement_active']);
$announcement = !empty($st['announcement_bar']) ? $st['announcement_bar'] : 'Free delivery on orders over ₦100,000 · Made-to-measure available';
$activeAc = !empty($st['primary_color']) && $st['primary_color'] !== '#0E7A66' ? $st['primary_color'] : $theme['ac'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
<title><?= htmlspecialchars($title ?? $studioName) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Space+Grotesk:wght@400;500;600;700&family=Cormorant+Garamond:wght@500;600&family=Anton&family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&family=Syne:wght@600;700&family=Archivo:wght@400;600;800&family=DM+Serif+Display&family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: <?= $theme['bg'] ?>;
    --sf: <?= $theme['sf'] ?>;
    --ink: <?= $theme['ink'] ?>;
    --mu: <?= $theme['mu'] ?>;
    --ac: <?= $activeAc ?>;
    --aci: <?= $theme['aci'] ?>;
    --ln: <?= $theme['ln'] ?>;
    --ph: <?= $theme['ph'] ?>;
    --ph2: <?= $theme['ph2'] ?>;
    --fd: <?= $theme['fd'] ?>;
    --fb: <?= $theme['fb'] ?>;
    --dw: <?= $theme['dw'] ?>;
    --r: <?= $theme['r'] ?>;
    --rc: <?= $theme['rc'] ?>;
    --tt: <?= $theme['tt'] ?>;
    --ls: <?= $theme['ls'] ?>;
  }
  body { margin:0; background:var(--bg); color:var(--ink); font-family:var(--fb); -webkit-font-smoothing:antialiased; overflow-x:hidden; }
  * { box-sizing:border-box; }
  a { color:inherit; text-decoration:none; } a:hover { opacity:.75; }
  input, select, textarea, button { font:inherit; color:inherit; }
  .btn-theme { background:var(--ac); color:var(--aci); border-radius:var(--r); padding:14px 24px; font-size:14px; font-weight:600; cursor:pointer; display:inline-block; text-align:center; border:none; text-decoration:none; }
  .btn-theme:hover { opacity:.92; }
  .btn-outline { border:1px solid var(--ink); border-radius:var(--r); padding:14px 24px; font-size:14px; font-weight:600; cursor:pointer; display:inline-block; text-align:center; background:transparent; text-decoration:none; }
  .btn-outline:hover { opacity:.75; }

  /* Responsive Display Rules */
  .sf-desktop-only { display:flex !important; }
  .sf-mobile-only { display:none !important; }
  
  @media (max-width: 768px) {
    .sf-desktop-only { display:none !important; }
    .sf-mobile-only { display:flex !important; }
  }

  /* Responsive Grid and Section Rules */
  .sf-hero-split-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 32px;
    align-items: center;
    padding: clamp(24px, 5vw, 72px) clamp(16px, 4vw, 48px);
  }
  @media (min-width: 768px) {
    .sf-hero-split-grid {
      grid-template-columns: 1.1fr 0.9fr;
      gap: clamp(28px, 4vw, 56px);
    }
  }

  .sf-m2m-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
  }
  @media (min-width: 640px) {
    .sf-m2m-grid {
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
    }
  }

  .sf-products-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px 12px;
  }
  @media (min-width: 640px) {
    .sf-products-grid {
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 24px 16px;
    }
  }

  .sf-shop-layout {
    display: flex;
    flex-direction: column;
    gap: 28px;
  }
  @media (min-width: 860px) {
    .sf-shop-layout {
      display: grid;
      grid-template-columns: 220px 1fr;
      gap: 36px;
      align-items: start;
    }
  }

  .sf-product-detail-grid {
    display: flex;
    flex-direction: column;
    gap: 28px;
  }
  @media (min-width: 768px) {
    .sf-product-detail-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: clamp(28px, 4vw, 56px);
      align-items: start;
    }
  }

  .sf-product-gallery {
    display: flex;
    flex-direction: column-reverse;
    gap: 12px;
  }
  @media (min-width: 640px) {
    .sf-product-gallery {
      display: grid;
      grid-template-columns: 72px 1fr;
      gap: 12px;
    }
  }

  .sf-product-thumbnails {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding-bottom: 6px;
    -webkit-overflow-scrolling: touch;
  }
  @media (min-width: 640px) {
    .sf-product-thumbnails {
      flex-direction: column;
      overflow-x: visible;
      padding-bottom: 0;
    }
  }

  .sf-sticky-col {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }
  @media (min-width: 768px) {
    .sf-sticky-col {
      position: sticky;
      top: 100px;
    }
  }

  .sf-checkout-grid {
    display: flex;
    flex-direction: column;
    gap: 32px;
  }
  @media (min-width: 860px) {
    .sf-checkout-grid {
      display: grid;
      grid-template-columns: 1fr 400px;
      gap: clamp(24px, 4vw, 48px);
      align-items: start;
    }
  }

  .cat-pill-scroll {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding-bottom: 8px;
    margin-bottom: 16px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
  }
  .cat-pill-scroll::-webkit-scrollbar { display: none; }
</style>
</head>
<body>

<div style="min-height:100vh; background:var(--bg); color:var(--ink); font-family:var(--fb);">

  <!-- announcement -->
  <?php if ($showAnnouncement && !empty($announcement)): ?>
    <div style="background:var(--ac); color:var(--aci); text-align:center; font-size:12px; padding:9px 16px; letter-spacing:.04em;"><?= htmlspecialchars($announcement) ?></div>
  <?php endif; ?>

  <!-- DESKTOP HEADER: left logo -->
  <?php if ($theme['nav'] !== 'center'): ?>
    <header class="sf-desktop-only" style="align-items:center; gap:28px; padding:20px clamp(16px,4vw,48px); border-bottom:1px solid var(--ln); background:var(--sf);">
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>" style="font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:26px; cursor:pointer; flex-shrink:0;"><?= htmlspecialchars($studioName) ?></a>
      <nav style="display:flex; gap:22px; font-size:14px; flex:1; flex-wrap:wrap;">
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>" style="cursor:pointer;">Home</a>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" style="cursor:pointer;">Shop</a>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/about" style="cursor:pointer;">About</a>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/contact" style="cursor:pointer;">Contact</a>
      </nav>
      <div style="display:flex; gap:18px; align-items:center; font-size:14px; flex-shrink:0;">
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" style="cursor:pointer; display:flex;" title="Search"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5" stroke-linecap="round"/></svg></a>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/contact" style="cursor:pointer; display:flex;" title="Contact"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6" stroke-linecap="round"/></svg></a>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/account" style="cursor:pointer; display:flex;" title="Account"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></a>
        <span onclick="openCartDrawer()" style="cursor:pointer; display:flex; align-items:center; gap:6px;"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M5 8h14l-1.2 12H6.2z" stroke-linejoin="round"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg><span id="cartCountBadge" style="background:var(--ac); color:var(--aci); font-size:11px; min-width:20px; height:20px; padding:0 6px; border-radius:999px; display:flex; align-items:center; justify-content:center;">0</span></span>
      </div>
    </header>
  <?php else: ?>
    <!-- DESKTOP HEADER: centered logo -->
    <header class="sf-desktop-only" style="display:grid; grid-template-columns:1fr auto 1fr; align-items:center; gap:20px; padding:22px clamp(16px,4vw,48px); border-bottom:1px solid var(--ln); background:var(--sf);">
      <nav style="display:flex; gap:20px; font-size:13px; flex-wrap:wrap;">
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>" style="cursor:pointer;">Home</a>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" style="cursor:pointer;">Shop</a>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/about" style="cursor:pointer;">About</a>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/contact" style="cursor:pointer;">Contact</a>
      </nav>
      <div style="font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:30px; cursor:pointer; text-align:center;"><a href="/store/<?= htmlspecialchars($storeSlug) ?>"><?= htmlspecialchars($studioName) ?></a></div>
      <div style="display:flex; gap:18px; justify-content:flex-end; font-size:13px; align-items:center;">
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/account" style="cursor:pointer;">Account</a>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/cart" style="cursor:pointer;">Bag (<span id="cartCountBadge2">0</span>)</a>
      </div>
    </header>
  <?php endif; ?>

  <!-- MOBILE RESPONSIVE HEADER (Visible on screens <= 768px) -->
  <header class="sf-mobile-only" style="align-items:center; justify-content:space-between; padding:14px 16px; border-bottom:1px solid var(--ln); background:var(--sf); position:sticky; top:0; z-index:50;">
    <div style="display:flex; align-items:center; gap:12px;">
      <button type="button" onclick="openMobileMenu()" aria-label="Open menu" style="background:none; border:none; padding:6px; cursor:pointer; display:flex; align-items:center; justify-content:center; color:var(--ink);">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
      </button>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>" style="font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:20px;"><?= htmlspecialchars($studioName) ?></a>
    </div>
    <div style="display:flex; align-items:center; gap:12px;">
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" style="padding:6px; display:flex; color:var(--ink);" title="Search"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5" stroke-linecap="round"/></svg></a>
      <span onclick="openCartDrawer()" style="cursor:pointer; display:flex; align-items:center; gap:4px; padding:6px; position:relative;">
        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 8h14l-1.2 12H6.2z" stroke-linejoin="round"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
        <span id="mobileCartCountBadge" style="background:var(--ac); color:var(--aci); font-size:10px; min-width:18px; height:18px; padding:0 4px; border-radius:999px; display:flex; align-items:center; justify-content:center; font-weight:700;">0</span>
      </span>
    </div>
  </header>

  <!-- MOBILE NAVIGATION DRAWER -->
  <div id="mobileMenuBackdrop" onclick="closeMobileMenu()" style="position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:95; display:none; backdrop-filter:blur(2px);"></div>
  <div id="mobileNavDrawer" style="position:fixed; top:0; left:0; bottom:0; width:82%; max-width:320px; background:var(--sf); color:var(--ink); z-index:100; border-right:1px solid var(--ln); transform:translateX(-100%); transition:transform 0.28s ease; display:flex; flex-direction:column; padding:24px 20px;">
    <div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:18px; border-bottom:1px solid var(--ln);">
      <div style="font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:22px;"><?= htmlspecialchars($studioName) ?></div>
      <button type="button" onclick="closeMobileMenu()" style="background:none; border:none; font-size:24px; cursor:pointer; color:var(--mu);">&times;</button>
    </div>
    <nav style="display:flex; flex-direction:column; gap:16px; padding:24px 0; font-size:16px; font-weight:600;">
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>" onclick="closeMobileMenu()" style="padding:4px 0;">Home</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" onclick="closeMobileMenu()" style="padding:4px 0;">Shop All</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/about" onclick="closeMobileMenu()" style="padding:4px 0;">About the Studio</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/contact" onclick="closeMobileMenu()" style="padding:4px 0;">Contact &amp; Fittings</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/cart" onclick="closeMobileMenu()" style="padding:4px 0;">Shopping Bag</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/account" onclick="closeMobileMenu()" style="padding:4px 0;">My Account</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/orders" onclick="closeMobileMenu()" style="padding:4px 0; color:var(--mu); font-size:14px; font-weight:500;">Track My Order →</a>
    </nav>
    <div style="margin-top:auto; padding-top:20px; border-top:1px solid var(--ln); display:flex; flex-direction:column; gap:12px;">
      <?php if (!empty($whatsappNum)): ?>
        <a href="https://wa.me/<?= $whatsappNum ?>" target="_blank" class="btn-theme" style="width:100%; font-size:13px; padding:12px;">Chat on WhatsApp</a>
      <?php endif; ?>
      <div style="font-size:12px; color:var(--mu); text-align:center;">
        <?= htmlspecialchars($studioAddress) ?>
      </div>
    </div>
  </div>

  <!-- main page body -->
  <main style="min-height:520px;">
    {{content}}
  </main>

  <!-- footer -->
  <footer id="about" style="border-top:1px solid var(--ln); padding:clamp(32px,4vw,56px) clamp(16px,4vw,48px) 24px; display:flex; flex-direction:column; gap:36px; background:var(--sf);">
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:24px;">
      <div style="display:flex; flex-direction:column; gap:10px;">
        <div style="font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:24px;"><?= htmlspecialchars($studioName) ?></div>
        <div style="font-size:13px; line-height:1.6; color:var(--mu);">
          <?php if (!empty($studioAddress)): ?><?= htmlspecialchars($studioAddress) ?><br><?php endif; ?>
          <?php if (!empty($studioPhone)): ?><?= htmlspecialchars($studioPhone) ?><?php endif; ?>
        </div>
      </div>
      <div style="display:flex; flex-direction:column; gap:10px; font-size:14px;">
        <div style="font-size:12px; letter-spacing:.12em; text-transform:uppercase; color:var(--mu);">Shop</div>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" style="cursor:pointer;">All products</a>
        <?php foreach ($categories ?? [] as $c): ?>
          <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop?category=<?= htmlspecialchars($c['slug']) ?>" style="cursor:pointer;"><?= htmlspecialchars($c['name']) ?></a>
        <?php endforeach; ?>
      </div>
      <div style="display:flex; flex-direction:column; gap:10px; font-size:14px;">
        <div style="font-size:12px; letter-spacing:.12em; text-transform:uppercase; color:var(--mu);">Help</div>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/contact" style="cursor:pointer;">Contact us</a>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/orders" style="cursor:pointer;">Track an order</a>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/about" style="cursor:pointer;">About</a>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/account" style="cursor:pointer;">Customer Account</a>
      </div>
      <div style="display:flex; flex-direction:column; gap:10px; font-size:14px;">
        <div style="font-size:12px; letter-spacing:.12em; text-transform:uppercase; color:var(--mu);">Follow</div>
        <?php if (!empty($st['instagram_handle'])): ?>
          <a href="https://instagram.com/<?= htmlspecialchars($st['instagram_handle']) ?>" target="_blank">Instagram</a>
        <?php endif; ?>
        <?php if (!empty($whatsappNum)): ?>
          <a href="https://wa.me/<?= $whatsappNum ?>" target="_blank">WhatsApp</a>
        <?php endif; ?>
        <?php if (!empty($studioEmail)): ?>
          <a href="mailto:<?= htmlspecialchars($studioEmail) ?>">Email Us</a>
        <?php endif; ?>
      </div>
    </div>
    <div style="display:flex; justify-content:space-between; gap:12px; flex-wrap:wrap; font-size:12px; color:var(--mu); padding-top:20px; border-top:1px solid var(--ln);">
      <span>© <?= date('Y') ?> <?= htmlspecialchars($studioName) ?></span>
      <?php if ($showWatermark): ?>
        <span>Powered by AtelierDesk</span>
      <?php endif; ?>
    </div>
  </footer>

</div>

<!-- Cart Drawer Modal -->
<div id="cartBackdrop" style="position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:90; display:none; backdrop-filter:blur(2px);" onclick="closeCartDrawer()"></div>
<div id="cartDrawer" style="position:fixed; top:0; right:0; bottom:0; width:100%; max-width:440px; background:var(--sf); color:var(--ink); z-index:100; border-left:1px solid var(--ln); transform:translateX(100%); transition:transform 0.25s ease; display:flex; flex-direction:column;">
  <div style="padding:18px 20px; border-bottom:1px solid var(--ln); display:flex; justify-content:space-between; align-items:center;">
    <div style="font-size:18px; font-weight:600;">Your Bag</div>
    <button type="button" onclick="closeCartDrawer()" style="background:none; border:none; cursor:pointer; font-size:24px; line-height:1; color:var(--mu); padding:4px;">&times;</button>
  </div>
  <div id="cartItemsContainer" style="flex:1; overflow-y:auto; padding:20px; display:flex; flex-direction:column; gap:16px;"></div>
  <div style="padding:20px; border-top:1px solid var(--ln); background:var(--bg); display:flex; flex-direction:column; gap:12px;">
    <div style="display:flex; justify-content:space-between; font-size:15px; font-weight:600;">
      <span>Subtotal</span>
      <span id="cartSubtotal">₦0</span>
    </div>
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>/checkout" class="btn-theme" style="width:100%; padding:14px;">Proceed to Checkout</a>
    <?php if (!empty($whatsappNum)): ?>
      <button type="button" onclick="checkoutViaWhatsApp()" class="btn-outline" style="width:100%; padding:14px;">Order Directly on WhatsApp</button>
    <?php endif; ?>
  </div>
</div>

<script>
const STORE_SLUG = '<?= htmlspecialchars($storeSlug) ?>';
const CART_KEY = 'sf_cart_' + STORE_SLUG;
const WHATSAPP_NUM = '<?= $whatsappNum ?>';
const STORE_NAME = '<?= addslashes($studioName) ?>';

function getCart() {
  try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; } catch(e) { return []; }
}
function saveCart(c) {
  localStorage.setItem(CART_KEY, JSON.stringify(c));
  updateCartUI();
}
function addToCart(p, size, color, qty = 1) {
  let cart = getCart();
  let existing = cart.find(i => i.id === p.id && i.size === size);
  if (existing) { existing.qty += qty; }
  else { cart.push({ id: p.id, name: p.name, price: p.price, image: p.image, size: size || 'M', qty: qty }); }
  saveCart(cart);
  openCartDrawer();
}
function updateCartUI() {
  const cart = getCart();
  const count = cart.reduce((a, b) => a + b.qty, 0);
  const badge = document.getElementById('cartCountBadge');
  const badge2 = document.getElementById('cartCountBadge2');
  const mobileBadge = document.getElementById('mobileCartCountBadge');
  if (badge) badge.innerText = count;
  if (badge2) badge2.innerText = count;
  if (mobileBadge) mobileBadge.innerText = count;

  const container = document.getElementById('cartItemsContainer');
  const subtotalEl = document.getElementById('cartSubtotal');
  if (!container) return;

  if (cart.length === 0) {
    container.innerHTML = '<div style="text-align:center; padding:48px 0; color:var(--mu); font-size:14px;">Your bag is empty.</div>';
    if (subtotalEl) subtotalEl.innerText = '₦0';
    return;
  }

  let sub = 0;
  let html = '';
  cart.forEach((item, idx) => {
    const line = item.price * item.qty;
    sub += line;
    html += `
      <div style="display:flex; gap:12px; align-items:center; border-bottom:1px solid var(--ln); padding-bottom:14px;">
        <div style="width:60px; aspect-ratio:3/4; ${item.image ? `background-image:url('${item.image}'); background-size:cover; background-position:center;` : 'background:var(--ph);'} border-radius:var(--rc); flex-shrink:0;"></div>
        <div style="flex:1; font-size:13px; min-width:0;">
          <div style="font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${item.name}</div>
          <div style="color:var(--mu); margin-top:2px;">Size ${item.size} · Qty ${item.qty}</div>
          <div style="margin-top:4px; font-weight:600;">₦${line.toLocaleString()}</div>
        </div>
        <button type="button" onclick="removeFromCart(${idx})" style="background:none; border:none; cursor:pointer; color:var(--mu); font-size:20px; padding:4px;">&times;</button>
      </div>
    `;
  });
  container.innerHTML = html;
  if (subtotalEl) subtotalEl.innerText = '₦' + sub.toLocaleString();
}
function removeFromCart(idx) {
  let cart = getCart();
  cart.splice(idx, 1);
  saveCart(cart);
}
function openCartDrawer() {
  updateCartUI();
  document.getElementById('cartBackdrop').style.display = 'block';
  document.getElementById('cartDrawer').style.transform = 'translateX(0)';
  document.body.style.overflow = 'hidden';
}
function closeCartDrawer() {
  document.getElementById('cartBackdrop').style.display = 'none';
  document.getElementById('cartDrawer').style.transform = 'translateX(100%)';
  document.body.style.overflow = '';
}
function openMobileMenu() {
  document.getElementById('mobileMenuBackdrop').style.display = 'block';
  document.getElementById('mobileNavDrawer').style.transform = 'translateX(0)';
  document.body.style.overflow = 'hidden';
}
function closeMobileMenu() {
  document.getElementById('mobileMenuBackdrop').style.display = 'none';
  document.getElementById('mobileNavDrawer').style.transform = 'translateX(-100%)';
  document.body.style.overflow = '';
}
function checkoutViaWhatsApp() {
  const cart = getCart();
  if (cart.length === 0) return alert('Your bag is empty!');
  if (!WHATSAPP_NUM) return alert('WhatsApp number not set for this studio.');
  let msg = `Hello ${STORE_NAME}, I want to place an order from your online store:\n\n`;
  let sub = 0;
  cart.forEach((i, idx) => {
    const line = i.price * i.qty;
    sub += line;
    msg += `${idx + 1}. ${i.name} (Size: ${i.size}) x${i.qty} - ₦${line.toLocaleString()}\n`;
  });
  msg += `\nSubtotal: ₦${sub.toLocaleString()}`;
  window.open(`https://wa.me/${WHATSAPP_NUM}?text=${encodeURIComponent(msg)}`, '_blank');
}
document.addEventListener('DOMContentLoaded', updateCartUI);
</script>

</body>
</html>
