<?php
$st = $settings ?? [];
$storeSlug = $st['slug'] ?? 'store';
$theme = \app\services\StorefrontThemes::get('little_stitches');
$studioName = !empty($st['store_name']) ? $st['store_name'] : ($studio['name'] ?? $theme['store']);
$c = $customer ?? [];
$custName = !empty($c['name']) ? $c['name'] : 'Valued Client';
$custInitials = strtoupper(substr($custName, 0, 2));
$memberYear = !empty($c['created_at']) ? date('Y', strtotime($c['created_at'])) : date('Y');
$meas = $measurements ?? [];
$latest = $latestOrder ?? null;
?>

<section style="padding:clamp(24px,4vw,56px) clamp(16px,4vw,48px);">
  <div style="font-size:12px; color:var(--mu); margin-bottom:12px;">
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>">Home</a> / Account
  </div>

  <div class="sf-shop-layout">
    <!-- Account Area Sidebar -->
    <aside style="display:flex; flex-direction:column; gap:8px;">
      <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px; padding-bottom:14px; border-bottom:1px solid var(--ln);">
        <div style="width:48px; height:48px; border-radius:50%; background:var(--ac); color:var(--aci); display:flex; align-items:center; justify-content:center; font-weight:700; flex-shrink:0;">
          <?= htmlspecialchars($custInitials) ?>
        </div>
        <div style="overflow:hidden;">
          <div style="font-size:15px; font-weight:600; white-space:nowrap; text-overflow:ellipsis; overflow:hidden;"><?= htmlspecialchars($custName) ?></div>
          <div style="font-size:12px; color:var(--mu);">Member since <?= htmlspecialchars($memberYear) ?></div>
        </div>
      </div>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/account" style="padding:10px 14px; border-radius:var(--r); font-weight:600; background:var(--sf); border:1px solid var(--ln);">Overview</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/orders" style="padding:10px 14px; border-radius:var(--r); color:var(--mu);">My orders (<?= (int)($totalOrders ?? 0) ?>)</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/settings" style="padding:10px 14px; border-radius:var(--r); color:var(--mu);">Account settings</a>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/logout" style="padding:10px 14px; color:var(--mu); font-size:13px;">Sign out</a>
    </aside>

    <div style="display:flex; flex-direction:column; gap:24px;">
      <h1 style="margin:0; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(30px,4vw,48px);">Welcome back, <?= htmlspecialchars(explode(' ', $custName)[0]) ?></h1>

      <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:12px;">
        <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:18px;">
          <div style="font-size:12px; color:var(--mu);">Active orders</div>
          <div style="font-family:var(--fd); font-size:32px; margin-top:4px;"><?= (int)($activeOrders ?? 0) ?></div>
        </div>
        <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:18px;">
          <div style="font-size:12px; color:var(--mu);">Total orders</div>
          <div style="font-family:var(--fd); font-size:32px; margin-top:4px;"><?= (int)($totalOrders ?? 0) ?></div>
        </div>
        <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:18px;">
          <div style="font-size:12px; color:var(--mu);">Total spent</div>
          <div style="font-family:var(--fd); font-size:26px; margin-top:4px;">₦<?= number_format($totalSpent ?? 0, 2) ?></div>
        </div>
      </div>

      <!-- Latest Order Card -->
      <div style="background:var(--sf); border:1px solid var(--ln); border-radius:var(--rc); padding:20px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
          <span style="font-size:15px; font-weight:600;">Latest order</span>
          <a href="/store/<?= htmlspecialchars($storeSlug) ?>/orders" style="font-size:13px; text-decoration:underline;">View all</a>
        </div>
        <?php if ($latest): ?>
          <a href="/store/<?= htmlspecialchars($storeSlug) ?>/orders/<?= urlencode($latest['order_number']) ?>" style="display:flex; gap:14px; align-items:center; flex-wrap:wrap; text-decoration:none; color:inherit;">
            <div style="width:56px; aspect-ratio:3/4; background:var(--ph); border-radius:var(--rc); flex-shrink:0;"></div>
            <div style="flex:1; min-width:180px;">
              <div style="font-size:14px; font-weight:600;">#<?= htmlspecialchars($latest['order_number']) ?></div>
              <div style="font-size:13px; color:var(--mu); margin-top:2px;">
                <?= date('d M Y', strtotime($latest['created_at'])) ?> · ₦<?= number_format($latest['total_amount'], 2) ?>
              </div>
            </div>
            <span style="background:#E6EEF9; color:#1C4A8A; font-size:11px; font-weight:700; padding:4px 10px; border-radius:999px; text-transform:capitalize;">
              <?= htmlspecialchars(str_replace('_', ' ', $latest['order_status'] ?? 'Pending')) ?>
            </span>
          </a>
        <?php else: ?>
          <div style="padding:16px 0; color:var(--mu); font-size:14px;">
            No orders placed yet. Explore the collection to place your first order.
            <div style="margin-top:10px;">
              <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" class="btn-theme" style="display:inline-block; padding:8px 16px; font-size:13px;">Browse Shop</a>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:16px;">
        <!-- Measurements Card -->
        <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:20px;">
          <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
            <span style="font-size:15px; font-weight:600;">My measurements</span>
            <a href="/store/<?= htmlspecialchars($storeSlug) ?>/settings" style="font-size:13px; text-decoration:underline;">Edit</a>
          </div>
          <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:10px; font-size:13px;">
            <div><div style="color:var(--mu);">Bust</div><div style="font-weight:600;"><?= !empty($meas['bust']) ? htmlspecialchars($meas['bust']) . '"' : '—' ?></div></div>
            <div><div style="color:var(--mu);">Waist</div><div style="font-weight:600;"><?= !empty($meas['waist']) ? htmlspecialchars($meas['waist']) . '"' : '—' ?></div></div>
            <div><div style="color:var(--mu);">Hip</div><div style="font-weight:600;"><?= !empty($meas['hips']) ? htmlspecialchars($meas['hips']) . '"' : '—' ?></div></div>
            <div><div style="color:var(--mu);">Shoulder</div><div style="font-weight:600;"><?= !empty($meas['shoulder']) ? htmlspecialchars($meas['shoulder']) . '"' : '—' ?></div></div>
            <div><div style="color:var(--mu);">Length</div><div style="font-weight:600;"><?= !empty($meas['length']) ? htmlspecialchars($meas['length']) . '"' : '—' ?></div></div>
            <div><div style="color:var(--mu);">Sleeve</div><div style="font-weight:600;"><?= !empty($meas['sleeve']) ? htmlspecialchars($meas['sleeve']) . '"' : '—' ?></div></div>
          </div>
          <div style="font-size:12px; color:var(--mu); margin-top:12px;">Synchronized with studio cutting ledger</div>
        </div>

        <!-- Address Card -->
        <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:20px;">
          <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
            <span style="font-size:15px; font-weight:600;">Default address</span>
            <a href="/store/<?= htmlspecialchars($storeSlug) ?>/settings" style="font-size:13px; text-decoration:underline;">Edit</a>
          </div>
          <div style="font-size:14px; line-height:1.6;">
            <?= htmlspecialchars($custName) ?><br>
            <?= !empty($c['address']) ? nl2br(htmlspecialchars($c['address'])) . '<br>' : 'No delivery address saved.<br>' ?>
            <?= !empty($c['city']) ? htmlspecialchars($c['city']) . ', ' : '' ?><?= htmlspecialchars($c['country'] ?? 'Nigeria') ?><br>
            <?= htmlspecialchars($c['phone'] ?? '') ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
