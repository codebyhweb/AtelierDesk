<?php
$st = $settings ?? [];
$storeSlug = $st['slug'] ?? 'store';
$theme = \app\services\StorefrontThemes::get('little_stitches');
$studioName = !empty($st['store_name']) ? $st['store_name'] : ($studio['name'] ?? $theme['store']);
$ordList = $orders ?? [];
?>

<section style="padding:clamp(24px,4vw,56px) clamp(16px,4vw,48px);">
  <div style="font-size:12px; color:var(--mu); margin-bottom:12px;">
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>">Home</a> / <a href="/store/<?= htmlspecialchars($storeSlug) ?>/account">Account</a> / Orders
  </div>

  <div class="sf-shop-layout">
    <aside style="display:flex; flex-direction:column; gap:8px;">
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/account" style="padding:10px 14px; border-radius:var(--r); color:var(--mu);">Overview</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/orders" style="padding:10px 14px; border-radius:var(--r); font-weight:600; background:var(--sf); border:1px solid var(--ln);">My orders</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/settings" style="padding:10px 14px; border-radius:var(--r); color:var(--mu);">Account settings</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/logout" style="padding:10px 14px; color:var(--mu); font-size:13px;">Sign out</a>
    </aside>

    <div style="display:flex; flex-direction:column; gap:20px;">
      <h1 style="margin:0; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(30px,4vw,48px);">My orders</h1>

      <?php if (!empty($ordList)): ?>
        <div style="border:1px solid var(--ln); border-radius:var(--rc); overflow:hidden; display:flex; flex-direction:column;">
          <?php foreach ($ordList as $o): ?>
            <a href="/store/<?= htmlspecialchars($storeSlug) ?>/orders/<?= urlencode($o['order_number']) ?>" style="display:grid; grid-template-columns:56px minmax(0,1fr) auto; gap:16px; align-items:center; padding:16px 18px; border-bottom:1px solid var(--ln); background:var(--sf); text-decoration:none; color:inherit;">
              <div style="aspect-ratio:3/4; background:var(--ph); border-radius:var(--rc);"></div>
              <div>
                <div style="font-size:15px; font-weight:600;">#<?= htmlspecialchars($o['order_number']) ?></div>
                <div style="font-size:13px; color:var(--mu); margin-top:2px;">
                  Placed <?= date('d M Y', strtotime($o['created_at'])) ?>
                </div>
              </div>
              <div style="display:flex; flex-direction:column; align-items:flex-end; gap:6px;">
                <span style="background:#E6EEF9; color:#1C4A8A; font-size:11px; font-weight:700; padding:4px 10px; border-radius:999px; text-transform:capitalize;">
                  <?= htmlspecialchars(str_replace('_', ' ', $o['order_status'] ?? 'Pending')) ?>
                </span>
                <span style="font-size:14px; font-weight:600;">₦<?= number_format($o['total_amount'], 2) ?></span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:36px 20px; text-align:center; color:var(--mu); background:var(--sf);">
          <p style="font-size:15px; margin-bottom:16px;">You haven't placed any orders with <?= htmlspecialchars($studioName) ?> yet.</p>
          <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" class="btn-theme" style="display:inline-block; padding:10px 20px;">Explore the Collection</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
