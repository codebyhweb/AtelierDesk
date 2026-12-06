<?php
$st = $settings ?? [];
$storeSlug = $st['slug'] ?? 'store';
$theme = \app\services\StorefrontThemes::get('little_stitches');
$studioName = !empty($st['store_name']) ? $st['store_name'] : ($studio['name'] ?? $theme['store']);
$headline = !empty($st['headline']) ? $st['headline'] : $theme['tagline'];
$intro = !empty($st['bio']) ? $st['bio'] : $theme['intro'];
$sinceYear = !empty($studio['created_at']) ? date('Y', strtotime($studio['created_at'])) : $theme['since'];
$city = !empty($st['city']) ? $st['city'] : (!empty($studio['city']) ? $studio['city'] : $theme['city']);
$phone = !empty($st['contact_phone']) ? $st['contact_phone'] : ($studio['phone'] ?? '+234 800 000 0000');
$whatsappNum = !empty($st['whatsapp_number']) ? preg_replace('/[^0-9]/', '', $st['whatsapp_number']) : preg_replace('/[^0-9]/', '', $phone);
$heroPhoto = !empty($st['banner_url']) ? $st['banner_url'] : '';

$prods = $products ?? [];
$cats = $categories ?? [];
$featuredProds = array_slice($prods, 0, 8);
?>

<section class="sf-hero-split-grid">
  <div style="display:flex; flex-direction:column; gap:20px;">
    <span style="font-size:12px; letter-spacing:.16em; text-transform:uppercase; color:var(--mu); font-weight:600;"><?= htmlspecialchars($theme['kind']) ?> · <?= htmlspecialchars($city) ?></span>
    <h1 style="margin:0; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(38px,6vw,84px); line-height:.98; text-wrap:balance;"><?= htmlspecialchars($headline) ?></h1>
    <p style="margin:0; font-size:16px; line-height:1.6; color:var(--mu); max-width:480px;"><?= htmlspecialchars($intro) ?></p>
    <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center; padding-top:4px;">
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" class="btn-theme" style="padding:14px 26px; font-size:14px;">Shop the collection</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/contact" class="btn-outline" style="padding:13px 22px; font-size:14px;">Book a fitting</a>
    </div>
  </div>
  <div style="aspect-ratio:4/5; max-height:560px; background:repeating-linear-gradient(135deg,var(--ph) 0 16px,var(--ph2) 16px 17px); border-radius:var(--rc); display:flex; align-items:flex-end; padding:16px; position:relative; overflow:hidden;">
    <?php if (!empty($heroPhoto)): ?>
      <img src="<?= htmlspecialchars($heroPhoto) ?>" alt="<?= htmlspecialchars($studioName) ?>" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
      <div style="position:absolute; inset:0; background:linear-gradient(180deg, transparent 65%, rgba(0,0,0,0.5));"></div>
    <?php endif; ?>
    <div style="position:relative; z-index:2; background:var(--sf); color:var(--ink); padding:8px 14px; border-radius:var(--r); font-size:12px; font-weight:600;">
      <?= htmlspecialchars($theme['name']) ?> · Since <?= htmlspecialchars($sinceYear) ?>
    </div>
  </div>
</section>

<!-- ================= SHOP BY COLLECTION ================= -->
<?php if (!empty($cats)): ?>
<section style="padding:clamp(32px,5vw,72px) clamp(16px,4vw,48px) 0;">
  <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:20px; gap:16px; flex-wrap:wrap;">
    <h2 style="margin:0; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(26px,3vw,40px);">Shop by collection</h2>
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" style="font-size:14px; font-weight:600; text-decoration:underline;">View all collections</a>
  </div>
  <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%, 150px), 1fr)); gap:12px;">
    <?php foreach ($cats as $c): ?>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop?category=<?= htmlspecialchars($c['slug']) ?>" style="cursor:pointer; display:flex; flex-direction:column; gap:10px;">
        <div style="aspect-ratio:4/3; background:repeating-linear-gradient(135deg,var(--ph2) 0 14px,var(--ph) 14px 15px); border-radius:var(--rc); display:flex; align-items:flex-end; padding:12px; position:relative; overflow:hidden;">
          <?php if (!empty($c['image_url'])): ?>
            <img src="<?= htmlspecialchars($c['image_url']) ?>" alt="<?= htmlspecialchars($c['name']) ?>" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
          <?php else: ?>
            <span style="position:relative; z-index:2; font-family:monospace; font-size:11px; color:var(--mu); background:var(--sf); padding:4px 8px; border-radius:var(--r);"><?= htmlspecialchars($c['name']) ?></span>
          <?php endif; ?>
        </div>
        <div style="display:flex; justify-content:space-between; font-size:14px; font-weight:600; flex-wrap:wrap; gap:4px;">
          <span><?= htmlspecialchars($c['name']) ?></span>
          <span style="color:var(--mu); font-weight:400; font-size:12px;"><?= intval($c['product_count'] ?? 0) ?> pieces →</span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- ================= NEW ARRIVALS / FEATURED ================= -->
<section style="padding:clamp(36px,5vw,72px) clamp(16px,4vw,48px);">
  <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:20px; gap:16px; flex-wrap:wrap;">
    <h2 style="margin:0; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(26px,3vw,40px);">New arrivals</h2>
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" style="font-size:14px; font-weight:600; cursor:pointer; text-decoration:underline;">View all</a>
  </div>
  <?php if (empty($featuredProds)): ?>
    <div style="border:1px dashed var(--ln); border-radius:var(--rc); padding:48px 24px; text-align:center; color:var(--mu);">
      No designs cataloged yet. Check back shortly for new collections!
    </div>
  <?php else: ?>
    <div class="sf-products-grid">
      <?php foreach ($featuredProds as $p): 
        $mainImg = $p['main_image'] ?? null;
        $badge = !empty($p['is_featured']) ? 'Featured' : 'Made to measure';
      ?>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/product/<?= htmlspecialchars($p['slug']) ?>" style="cursor:pointer; display:flex; flex-direction:column; gap:8px;">
          <div style="aspect-ratio:3/4; background:repeating-linear-gradient(135deg,var(--ph) 0 14px,var(--ph2) 14px 15px); border-radius:var(--rc); position:relative; display:flex; align-items:flex-end; padding:10px; overflow:hidden;">
            <?php if (!empty($mainImg)): ?>
              <img src="<?= htmlspecialchars($mainImg) ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
            <?php else: ?>
              <span style="position:relative; z-index:2; font-family:monospace; font-size:11px; color:var(--mu);">design preview</span>
            <?php endif; ?>
            <span style="position:absolute; top:8px; left:8px; z-index:3; background:var(--sf); color:var(--ink); font-size:10px; font-weight:600; padding:3px 7px; border-radius:var(--r);"><?= htmlspecialchars($badge) ?></span>
          </div>
          <div style="font-size:14px; font-weight:600; line-height:1.3;"><?= htmlspecialchars($p['name']) ?></div>
          <div style="font-size:14px; color:var(--mu);">₦<?= number_format((float)$p['price'], 0) ?></div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- ================= MADE TO MEASURE BANNER ================= -->
<section style="margin:0 clamp(16px,4vw,48px); background:var(--ac); color:var(--aci); border-radius:var(--rc); padding:clamp(24px,4vw,56px); display:flex; flex-direction:column; gap:28px;">
  <div style="display:flex; flex-direction:column; gap:10px; max-width:640px;">
    <h2 style="margin:0; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(28px,3.4vw,46px); line-height:1.05;">Made to your measurements</h2>
    <p style="margin:0; font-size:15px; line-height:1.6; opacity:.88;">Every piece can be sewn to fit you. Save your measurements once and reuse them on every order.</p>
  </div>
  <div class="sf-m2m-grid">
    <div style="display:flex; flex-direction:column; gap:6px;"><span style="font-family:var(--fd); font-size:32px; line-height:1;">01</span><span style="font-size:14px; font-weight:600;">Pick a style</span><span style="font-size:13px; opacity:.8;">From the shop or your own inspo</span></div>
    <div style="display:flex; flex-direction:column; gap:6px;"><span style="font-family:var(--fd); font-size:32px; line-height:1;">02</span><span style="font-size:14px; font-weight:600;">Add measurements</span><span style="font-size:13px; opacity:.8;">Online or at a fitting</span></div>
    <div style="display:flex; flex-direction:column; gap:6px;"><span style="font-family:var(--fd); font-size:32px; line-height:1;">03</span><span style="font-size:14px; font-weight:600;">We sew &amp; deliver</span><span style="font-size:13px; opacity:.8;">Track every stage live</span></div>
  </div>
</section>

<!-- ================= QUOTE SECTION ================= -->
<section style="padding:clamp(40px,6vw,88px) clamp(16px,4vw,48px); text-align:center; display:flex; flex-direction:column; align-items:center; gap:16px;">
  <p style="margin:0; font-family:var(--fd); font-weight:var(--dw); font-size:clamp(22px,3vw,38px); line-height:1.3; max-width:820px; text-wrap:balance;">“<?= htmlspecialchars($theme['quote']) ?>”</p>
  <span style="font-size:13px; color:var(--mu);"><?= htmlspecialchars($theme['quote_by']) ?></span>
</section>

<!-- ================= FIRST ACCESS DROPS ================= -->
<section style="margin:0 clamp(16px,4vw,48px) clamp(36px,5vw,64px); border:1px solid var(--ln); border-radius:var(--rc); padding:clamp(20px,3vw,36px); display:flex; justify-content:space-between; align-items:center; gap:20px; flex-wrap:wrap;">
  <div style="min-width:240px; flex:1;">
    <div style="font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); font-size:clamp(20px,2.5vw,26px);">Get first access to new drops</div>
    <div style="font-size:13px; color:var(--mu); margin-top:4px;">Join by email or WhatsApp. No spam.</div>
  </div>
  <form onsubmit="event.preventDefault(); alert('Thank you for subscribing!');" style="display:flex; gap:8px; flex:1; max-width:440px; min-width:min(100%, 280px);">
    <input type="text" placeholder="Email or WhatsApp" required style="flex:1; min-width:0; padding:12px 14px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); outline:none; font-size:14px;">
    <button type="submit" style="background:var(--ac); color:var(--aci); border-radius:var(--r); padding:12px 20px; font-size:14px; font-weight:600; cursor:pointer; border:none; white-space:nowrap;">Join</button>
  </form>
</section>