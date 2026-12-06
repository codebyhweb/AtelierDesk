<?php
$st = $settings ?? [];
$ord = $order ?? [];
$items = $orderItems ?? [];
$storeSlug = $st['slug'] ?? 'store';
$whatsappNum = preg_replace('/[^0-9]/', '', $st['whatsapp_number'] ?? ($studio['phone'] ?? ''));
?>

<section style="padding:clamp(48px,6vw,96px) clamp(16px,4vw,48px); display:flex; flex-direction:column; align-items:center; text-align:center; gap:18px;">
  <div style="width:72px; height:72px; border-radius:50%; background:var(--ac); color:var(--aci); display:flex; align-items:center; justify-content:center;">
    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12.5l4.5 4.5L19 7.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </div>
  <h1 style="margin:0; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(38px,5vw,64px);">
    Thank you, <?= htmlspecialchars($ord['customer_name'] ?? 'Client') ?>!
  </h1>
  <p style="margin:0; font-size:16px; line-height:1.6; color:var(--mu); max-width:520px;">
    Order <b style="color:var(--ink);">#<?= htmlspecialchars($ord['order_number'] ?? '') ?></b> is confirmed. We've logged this in our atelier production queue and sent a confirmation receipt.
  </p>

  <div style="width:100%; max-width:560px; background:var(--sf); border:1px solid var(--ln); border-radius:var(--rc); padding:24px; display:flex; flex-direction:column; gap:12px; text-align:left; margin-top:8px;">
    <div style="display:flex; justify-content:space-between; font-size:14px;"><span style="color:var(--mu);">Order number</span><span style="font-weight:600;">#<?= htmlspecialchars($ord['order_number'] ?? '') ?></span></div>
    <div style="display:flex; justify-content:space-between; font-size:14px;"><span style="color:var(--mu);">Items</span><span><?= count($items) ?> piece(s)</span></div>
    <div style="display:flex; justify-content:space-between; font-size:14px;"><span style="color:var(--mu);">Payment method</span><span><?= htmlspecialchars(ucfirst($ord['payment_method'] ?? 'card')) ?> (<?= htmlspecialchars(ucfirst($ord['payment_status'] ?? 'pending')) ?>)</span></div>
    <div style="display:flex; justify-content:space-between; font-size:14px;"><span style="color:var(--mu);">Estimated ready date</span><span>7–10 business days</span></div>
    
    <div style="border-top:1px solid var(--ln); padding-top:12px; display:flex; flex-direction:column; gap:8px;">
      <?php foreach ($items as $it): ?>
        <div style="display:flex; justify-content:space-between; font-size:13px;">
          <span><?= intval($it['quantity']) ?>x <?= htmlspecialchars($it['product_name']) ?> <?= !empty($it['selected_size']) ? '('.htmlspecialchars($it['selected_size']).')' : '' ?></span>
          <span style="font-weight:600;">₦<?= number_format((float)$it['total'], 0) ?></span>
        </div>
      <?php endforeach; ?>
    </div>

    <div style="display:flex; justify-content:space-between; font-size:17px; font-weight:600; padding-top:12px; border-top:1px solid var(--ln);">
      <span>Total</span>
      <span>₦<?= number_format((float)($ord['total_amount'] ?? 0), 0) ?></span>
    </div>
  </div>

  <div style="display:flex; gap:12px; flex-wrap:wrap; justify-content:center; margin-top:8px;">
    <a href="/track" target="_blank" style="background:var(--ac); color:var(--aci); border-radius:var(--r); padding:14px 24px; font-size:14px; font-weight:600; cursor:pointer;">Track my order</a>
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>" style="border:1px solid var(--ink); border-radius:var(--r); padding:13px 22px; font-size:14px; font-weight:600; cursor:pointer; color:var(--ink);">Continue shopping</a>
  </div>
</section>

<script>
// Clear cart upon successful order completion
try {
  localStorage.removeItem(CART_KEY);
  if (typeof updateCartUI === 'function') updateCartUI();
} catch(e) {}
</script>
