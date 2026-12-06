<?php
$st = $settings ?? [];
$storeSlug = $st['slug'] ?? 'store';
$theme = \app\services\StorefrontThemes::get('little_stitches');
$studioName = !empty($st['store_name']) ? $st['store_name'] : ($studio['name'] ?? $theme['store']);
$whatsappNum = !empty($st['whatsapp_number']) ? preg_replace('/[^0-9]/', '', $st['whatsapp_number']) : preg_replace('/[^0-9]/', '', $studio['phone'] ?? '');

$prods = $products ?? [];
$cats = $categories ?? [];
$activeCategory = $currentCategory ?? null;
?>

<section style="padding:clamp(24px,4vw,56px) clamp(16px,4vw,48px);">
  <div style="font-size:12px; color:var(--mu); margin-bottom:12px;">
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>">Home</a> / Shop
  </div>
  
  <div style="display:flex; justify-content:space-between; align-items:flex-end; gap:16px; flex-wrap:wrap; margin-bottom:24px;">
    <h1 style="margin:0; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(32px,4.5vw,56px);">
      <?= !empty($activeCategory) ? htmlspecialchars(ucwords(str_replace('-', ' ', $activeCategory))) : 'All Collections' ?>
    </h1>
    <div style="display:flex; gap:10px; align-items:center; font-size:13px; color:var(--mu);">
      <span><?= count($prods) ?> items</span>
      <select onchange="location.href='?category=<?= htmlspecialchars($activeCategory ?? '') ?>&sort=' + this.value" style="padding:8px 12px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); outline:none; font-size:13px;">
        <option value="new" <?= ($currentSort ?? '') === 'new' ? 'selected' : '' ?>>Newest</option>
        <option value="low" <?= ($currentSort ?? '') === 'low' ? 'selected' : '' ?>>Price: low to high</option>
        <option value="high" <?= ($currentSort ?? '') === 'high' ? 'selected' : '' ?>>Price: high to low</option>
      </select>
    </div>
  </div>

  <!-- Mobile Horizontal Categories Pill Scroller -->
  <?php if (!empty($cats)): ?>
    <div class="cat-pill-scroll sf-mobile-only">
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" style="padding:7px 14px; border-radius:999px; font-size:13px; font-weight:600; white-space:nowrap; border:1px solid <?= empty($activeCategory) ? 'var(--ac)' : 'var(--ln)' ?>; background:<?= empty($activeCategory) ? 'var(--ac)' : 'var(--sf)' ?>; color:<?= empty($activeCategory) ? 'var(--aci)' : 'var(--ink)' ?>;">All</a>
      <?php foreach ($cats as $c): ?>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop?category=<?= htmlspecialchars($c['slug']) ?>" style="padding:7px 14px; border-radius:999px; font-size:13px; font-weight:600; white-space:nowrap; border:1px solid <?= ($activeCategory === $c['slug']) ? 'var(--ac)' : 'var(--ln)' ?>; background:<?= ($activeCategory === $c['slug']) ? 'var(--ac)' : 'var(--sf)' ?>; color:<?= ($activeCategory === $c['slug']) ? 'var(--aci)' : 'var(--ink)' ?>;">
          <?= htmlspecialchars($c['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="sf-shop-layout">
    <!-- Desktop Sidebar Filters -->
    <aside class="sf-desktop-only" style="flex-direction:column; gap:28px; font-size:14px;">
      <div style="display:flex; flex-direction:column; gap:10px;">
        <div style="font-size:12px; letter-spacing:.12em; text-transform:uppercase; color:var(--mu);">Collection</div>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" style="padding:6px 0; color:<?= empty($activeCategory) ? 'var(--ac)' : 'var(--ink)' ?>; font-weight:<?= empty($activeCategory) ? '700' : '400' ?>;">All Collections</a>
        <?php foreach ($cats as $c): ?>
          <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop?category=<?= htmlspecialchars($c['slug']) ?>" style="padding:6px 0; color:<?= ($activeCategory === $c['slug']) ? 'var(--ac)' : 'var(--ink)' ?>; font-weight:<?= ($activeCategory === $c['slug']) ? '700' : '400' ?>;">
            <?= htmlspecialchars($c['name']) ?> (<?= intval($c['product_count'] ?? 0) ?>)
          </a>
        <?php endforeach; ?>
      </div>

      <div style="display:flex; flex-direction:column; gap:10px;">
        <div style="font-size:12px; letter-spacing:.12em; text-transform:uppercase; color:var(--mu);">Fit</div>
        <label style="display:flex; gap:8px; align-items:center; cursor:pointer;"><input type="checkbox" checked style="accent-color:var(--ac);"> Ready to wear</label>
        <label style="display:flex; gap:8px; align-items:center; cursor:pointer;"><input type="checkbox" checked style="accent-color:var(--ac);"> Made to measure</label>
      </div>

      <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:16px; font-size:13px; line-height:1.5; color:var(--mu);">
        Can't find your style? 
        <?php if (!empty($whatsappNum)): ?>
          <a href="https://wa.me/<?= $whatsappNum ?>?text=<?= urlencode('Hello, I have an inspiration design I would like you to make:') ?>" target="_blank" style="color:var(--ink); font-weight:600; text-decoration:underline; cursor:pointer;">Send us your inspiration</a>
        <?php else: ?>
          <a href="/store/<?= htmlspecialchars($storeSlug) ?>/contact" style="color:var(--ink); font-weight:600; text-decoration:underline; cursor:pointer;">Send us your inspiration</a>
        <?php endif; ?>
        and we'll quote it.
      </div>
    </aside>

    <!-- Products Grid (2 columns on mobile, 3-4 on desktop) -->
    <div class="sf-products-grid" style="align-content:start;">
      <?php if (empty($prods)): ?>
        <div style="grid-column:1/-1; padding:48px 16px; text-align:center; color:var(--mu); border:1px dashed var(--ln); border-radius:var(--rc);">
          No items found matching this selection.
        </div>
      <?php else: ?>
        <?php foreach ($prods as $p): 
          $mainImg = $p['main_image'] ?? null;
        ?>
          <div style="display:flex; flex-direction:column; gap:8px;">
            <a href="/store/<?= htmlspecialchars($storeSlug) ?>/product/<?= htmlspecialchars($p['slug']) ?>" style="cursor:pointer; aspect-ratio:3/4; background:repeating-linear-gradient(135deg,var(--ph) 0 14px,var(--ph2) 14px 15px); border-radius:var(--rc); display:flex; align-items:flex-end; padding:10px; position:relative; overflow:hidden;">
              <?php if (!empty($mainImg)): ?>
                <img src="<?= htmlspecialchars($mainImg) ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
              <?php else: ?>
                <span style="font-family:monospace; font-size:11px; color:var(--mu); position:relative; z-index:2;">product photo</span>
              <?php endif; ?>
            </a>
            <a href="/store/<?= htmlspecialchars($storeSlug) ?>/product/<?= htmlspecialchars($p['slug']) ?>" style="cursor:pointer;">
              <div style="font-size:14px; font-weight:600; line-height:1.3;"><?= htmlspecialchars($p['name']) ?></div>
              <div style="font-size:12px; color:var(--mu); margin-top:2px;"><?= htmlspecialchars($p['category_name'] ?? 'Collection') ?></div>
            </a>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:auto;">
              <span style="font-size:14px; font-weight:600;">₦<?= number_format((float)$p['price'], 0) ?></span>
              <button type="button" onclick="addToCart({ id: <?= intval($p['id']) ?>, name: '<?= addslashes($p['name']) ?>', price: <?= floatval($p['price']) ?>, image: '<?= addslashes($mainImg ?? '') ?>' }, 'M')" style="font-size:12px; font-weight:600; border:1px solid var(--ln); border-radius:var(--r); padding:6px 10px; cursor:pointer; background:var(--sf); color:var(--ink);">+ Add</button>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>