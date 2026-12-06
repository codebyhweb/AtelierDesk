<?php
$st = $settings ?? [];
$storeSlug = $st['slug'] ?? 'store';
$theme = \app\services\StorefrontThemes::get('little_stitches');
$studioName = !empty($st['store_name']) ? $st['store_name'] : ($studio['name'] ?? $theme['store']);
$whatsappNum = !empty($st['whatsapp_number']) ? preg_replace('/[^0-9]/', '', $st['whatsapp_number']) : preg_replace('/[^0-9]/', '', $studio['phone'] ?? '');
$ord = $order ?? [];
$ordNo = $ord['order_number'] ?? ($orderNo ?? 'SF-2041');
$items = $orderItems ?? [];
$orderDate = !empty($ord['created_at']) ? date('d M Y', strtotime($ord['created_at'])) : date('d M Y');
$deliveryEst = !empty($ord['created_at']) ? date('d M Y', strtotime($ord['created_at'] . ' + 14 days')) : date('d M Y', strtotime('+14 days'));

$status = strtolower($ord['order_status'] ?? 'pending');
$stages = [
    'placed' => ['title' => 'Order placed', 'done' => true],
    'cutting' => ['title' => 'Cutting', 'done' => in_array($status, ['cutting', 'sewing', 'quality_check', 'ready', 'shipped', 'delivered'])],
    'sewing' => ['title' => 'Sewing', 'done' => in_array($status, ['sewing', 'quality_check', 'ready', 'shipped', 'delivered'])],
    'qc' => ['title' => 'Quality check', 'done' => in_array($status, ['quality_check', 'ready', 'shipped', 'delivered'])],
    'delivered' => ['title' => 'Delivered', 'done' => in_array($status, ['delivered'])]
];
?>

<section style="padding:clamp(24px,4vw,56px) clamp(16px,4vw,48px);">
  <div style="font-size:12px; color:var(--mu); margin-bottom:12px;">
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>">Home</a> / <a href="/store/<?= htmlspecialchars($storeSlug) ?>/orders">My orders</a> / <?= htmlspecialchars($ordNo) ?>
  </div>

  <div style="display:flex; justify-content:space-between; align-items:flex-end; gap:16px; flex-wrap:wrap; margin-bottom:24px;">
    <div>
      <h1 style="margin:0; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(30px,4vw,48px);">Order <?= htmlspecialchars($ordNo) ?></h1>
      <div style="font-size:14px; color:var(--mu); margin-top:4px;">Placed <?= htmlspecialchars($orderDate) ?> · Estimated Delivery: <?= htmlspecialchars($deliveryEst) ?></div>
    </div>
    <div style="display:flex; gap:10px;">
      <?php if (!empty($whatsappNum)): ?>
        <a href="https://wa.me/<?= $whatsappNum ?>?text=<?= urlencode('Hello, I am inquiring about my order #' . $ordNo) ?>" target="_blank" class="btn-outline" style="padding:10px 16px; font-size:13px;">Message tailor</a>
      <?php endif; ?>
      <button onclick="window.print()" class="btn-theme" style="padding:10px 16px; font-size:13px;">Download receipt</button>
    </div>
  </div>

  <!-- Live 5-Step Progress Tracker -->
  <div style="background:var(--sf); border:1px solid var(--ln); border-radius:var(--rc); padding:24px; margin-bottom:24px;">
    <div style="font-size:15px; font-weight:600; margin-bottom:18px; text-transform:capitalize;">
      Production Status · <?= htmlspecialchars(str_replace('_', ' ', $status)) ?>
    </div>
    <div style="display:grid; grid-template-columns:repeat(5,1fr); gap:8px;">
      <?php foreach ($stages as $k => $stg): ?>
        <div>
          <div style="height:6px; border-radius:999px; background:<?= $stg['done'] ? 'var(--ac)' : 'var(--ln)' ?>; margin-bottom:8px;"></div>
          <div style="font-size:12px; font-weight:600;"><?= htmlspecialchars($stg['title']) ?></div>
          <div style="font-size:11px; color:var(--mu);"><?= $stg['done'] ? 'Completed' : 'Pending' ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:20px;">
    <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:20px; display:flex; flex-direction:column; gap:14px;">
      <div style="font-size:15px; font-weight:600;">Order Items</div>
      <?php if (!empty($items)): ?>
        <?php foreach ($items as $it): ?>
          <div style="display:flex; gap:12px; align-items:center;">
            <div style="width:52px; aspect-ratio:3/4; background:var(--ph); border-radius:var(--rc); flex-shrink:0; overflow:hidden;">
              <?php if (!empty($it['image_url'])): ?>
                <img src="<?= htmlspecialchars($it['image_url']) ?>" alt="<?= htmlspecialchars($it['product_name']) ?>" style="width:100%; height:100%; object-fit:cover;">
              <?php endif; ?>
            </div>
            <div style="flex:1; font-size:13px;">
              <div style="font-weight:600;"><?= htmlspecialchars($it['product_name']) ?></div>
              <div style="color:var(--mu);">Size: <?= htmlspecialchars($it['selected_size'] ?? 'Standard') ?> · Qty: <?= (int)($it['quantity'] ?? 1) ?></div>
            </div>
            <span style="font-size:14px; font-weight:600;">₦<?= number_format($it['total'] ?? $it['price'], 2) ?></span>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div style="font-size:13px; color:var(--mu);">Standard bespoke tailoring service.</div>
      <?php endif; ?>

      <div style="display:flex; justify-content:space-between; font-size:14px; padding-top:12px; border-top:1px solid var(--ln);">
        <span style="color:var(--mu);">Subtotal</span>
        <span>₦<?= number_format($ord['subtotal'] ?? $ord['total_amount'] ?? 0, 2) ?></span>
      </div>
      <div style="display:flex; justify-content:space-between; font-size:14px;">
        <span style="color:var(--mu);">Delivery</span>
        <span>₦<?= number_format($ord['shipping_fee'] ?? 0, 2) ?></span>
      </div>
      <div style="display:flex; justify-content:space-between; font-size:17px; font-weight:600; padding-top:10px; border-top:1px solid var(--ln);">
        <span>Total</span>
        <span>₦<?= number_format($ord['total_amount'] ?? 0, 2) ?></span>
      </div>
    </div>

    <div style="display:flex; flex-direction:column; gap:16px;">
      <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:20px;">
        <div style="font-size:15px; font-weight:600; margin-bottom:8px;">Delivery Address</div>
        <div style="font-size:14px; line-height:1.6;">
          <?= htmlspecialchars($ord['customer_name'] ?? '') ?><br>
          <?= nl2br(htmlspecialchars($ord['shipping_address'] ?? '')) ?><br>
          <?= htmlspecialchars($ord['city'] ?? '') ?> <?= htmlspecialchars($ord['country'] ?? 'Nigeria') ?><br>
          <?= htmlspecialchars($ord['customer_phone'] ?? '') ?>
        </div>
      </div>
      <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:20px;">
        <div style="font-size:15px; font-weight:600; margin-bottom:8px;">Payment Details</div>
        <div style="font-size:14px; line-height:1.6;">
          Method: <span style="font-weight:600; text-transform:capitalize;"><?= htmlspecialchars(str_replace('_', ' ', $ord['payment_method'] ?? 'Bank Transfer')) ?></span><br>
          Status: <span style="font-weight:600; text-transform:capitalize;"><?= htmlspecialchars($ord['payment_status'] ?? 'Pending') ?></span>
          <?php if (!empty($ord['paystack_reference'])): ?>
            <br><span style="color:var(--mu); font-size:12px;">Ref: <?= htmlspecialchars($ord['paystack_reference']) ?></span>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
