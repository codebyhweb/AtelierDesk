<?php
$st = $settings ?? [];
$storeSlug = $st['slug'] ?? 'store';
$theme = \app\services\StorefrontThemes::get('little_stitches');
$studioName = !empty($st['store_name']) ? $st['store_name'] : ($studio['name'] ?? $theme['store']);
$c = $customer ?? [];
$meas = $measurements ?? [];
?>

<section style="padding:clamp(24px,4vw,56px) clamp(16px,4vw,48px);">
  <div style="font-size:12px; color:var(--mu); margin-bottom:12px;">
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>">Home</a> / <a href="/store/<?= htmlspecialchars($storeSlug) ?>/account">Account</a> / Settings
  </div>

  <?php if (!empty($success)): ?>
    <div style="padding:14px 18px; background:#F3FAF7; border:1px solid #84E1BC; color:#0E5A4B; border-radius:var(--r); font-size:14px; margin-bottom:20px;">
      <?= htmlspecialchars($success) ?>
    </div>
  <?php endif; ?>
  <?php if (!empty($error)): ?>
    <div style="padding:14px 18px; background:#FDF2F2; border:1px solid #F8B4B4; color:#9B1C1C; border-radius:var(--r); font-size:14px; margin-bottom:20px;">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <div class="sf-shop-layout">
    <aside style="display:flex; flex-direction:column; gap:8px;">
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/account" style="padding:10px 14px; border-radius:var(--r); color:var(--mu);">Overview</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/orders" style="padding:10px 14px; border-radius:var(--r); color:var(--mu);">My orders</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/settings" style="padding:10px 14px; border-radius:var(--r); font-weight:600; background:var(--sf); border:1px solid var(--ln);">Account settings</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/logout" style="padding:10px 14px; color:var(--mu); font-size:13px;">Sign out</a>
    </aside>

    <form method="POST" action="/store/<?= htmlspecialchars($storeSlug) ?>/settings" style="display:flex; flex-direction:column; gap:20px;">
      <h1 style="margin:0; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(30px,4vw,48px);">Account settings</h1>

      <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:22px; display:flex; flex-direction:column; gap:14px; background:var(--sf);">
        <div style="font-size:16px; font-weight:600;">Personal details</div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:12px;">
          <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
            Full name
            <input required name="name" value="<?= htmlspecialchars($c['name'] ?? '') ?>" style="padding:12px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
          </label>
          <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
            Phone / WhatsApp
            <input name="phone" value="<?= htmlspecialchars($c['phone'] ?? '') ?>" style="padding:12px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
          </label>
          <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
            Email
            <input type="email" name="email" value="<?= htmlspecialchars($c['email'] ?? '') ?>" style="padding:12px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
          </label>
          <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
            Birthday
            <input name="birthday" placeholder="14 March" value="<?= htmlspecialchars($c['birthday'] ?? '') ?>" style="padding:12px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
          </label>
        </div>
      </div>

      <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:22px; display:flex; flex-direction:column; gap:14px; background:var(--sf);">
        <div style="font-size:16px; font-weight:600;">Measurements on file (inches)</div>
        <div style="font-size:13px; color:var(--mu);">These measurements will automatically attach to any bespoke garments you order from <?= htmlspecialchars($studioName) ?>.</div>
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(110px,1fr)); gap:12px;">
          <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
            Bust
            <input name="bust" value="<?= htmlspecialchars($meas['bust'] ?? '') ?>" placeholder="36" style="padding:11px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
          </label>
          <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
            Waist
            <input name="waist" value="<?= htmlspecialchars($meas['waist'] ?? '') ?>" placeholder="29" style="padding:11px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
          </label>
          <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
            Hips
            <input name="hips" value="<?= htmlspecialchars($meas['hips'] ?? '') ?>" placeholder="40" style="padding:11px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
          </label>
          <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
            Shoulder
            <input name="shoulder" value="<?= htmlspecialchars($meas['shoulder'] ?? '') ?>" placeholder="15" style="padding:11px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
          </label>
          <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
            Length
            <input name="length" value="<?= htmlspecialchars($meas['length'] ?? '') ?>" placeholder="58" style="padding:11px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
          </label>
          <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
            Sleeve
            <input name="sleeve" value="<?= htmlspecialchars($meas['sleeve'] ?? '') ?>" placeholder="23" style="padding:11px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
          </label>
        </div>
      </div>

      <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:22px; display:flex; flex-direction:column; gap:14px; background:var(--sf);">
        <div style="font-size:16px; font-weight:600;">Delivery address</div>
        <input name="address" value="<?= htmlspecialchars($c['address'] ?? '') ?>" placeholder="14 Admiralty Way, Lekki Phase 1" style="padding:12px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:12px;">
          <input name="city" value="<?= htmlspecialchars($c['city'] ?? '') ?>" placeholder="City (e.g. Lagos)" style="padding:12px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
          <input name="country" value="<?= htmlspecialchars($c['country'] ?? 'Nigeria') ?>" placeholder="Country" style="padding:12px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
        </div>
      </div>

      <div style="display:flex; justify-content:flex-end; align-items:center;">
        <button type="submit" class="btn-theme" style="padding:14px 28px;">Save changes</button>
      </div>
    </form>
  </div>
</section>
