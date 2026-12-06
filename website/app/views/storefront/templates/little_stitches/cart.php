<?php
$st = $settings ?? [];
$storeSlug = $st['slug'] ?? 'store';
$theme = \app\services\StorefrontThemes::get('little_stitches');
$studioName = !empty($st['store_name']) ? $st['store_name'] : ($studio['name'] ?? $theme['store']);
?>

<section style="padding:clamp(24px,4vw,56px) clamp(16px,4vw,48px);">
  <div style="font-size:12px; color:var(--mu); margin-bottom:12px;">
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>">Home</a> / Your bag
  </div>
  <h1 style="margin:0 0 24px; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(32px,4.5vw,56px);">
    Your bag
  </h1>

  <div id="fullCartEmpty" style="display:none; border:1px dashed var(--ln); border-radius:var(--rc); padding:64px 20px; text-align:center; flex-direction:column; align-items:center; gap:14px;">
    <div style="font-size:18px; font-weight:600;">Your bag is empty</div>
    <div style="font-size:14px; color:var(--mu);">Find something made just for you.</div>
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" class="btn-theme" style="margin-top:8px;">Continue shopping</a>
  </div>

  <div id="fullCartContent" class="sf-checkout-grid">
    <div style="display:flex; flex-direction:column;">
      <div id="fullCartLines"></div>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/shop" style="font-size:14px; margin-top:20px; text-decoration:underline; font-weight:500;">← Continue shopping</a>
    </div>

    <div class="sf-sticky-col" style="background:var(--sf); border:1px solid var(--ln); border-radius:var(--rc); padding:24px; display:flex; flex-direction:column; gap:14px;">
      <div style="font-size:17px; font-weight:600;">Order summary</div>
      <div style="display:flex; justify-content:space-between; font-size:14px;"><span style="color:var(--mu);">Subtotal</span><span id="pageSubtotal">₦0</span></div>
      <div style="display:flex; justify-content:space-between; font-size:14px;"><span style="color:var(--mu);">Delivery</span><span>Calculated at checkout</span></div>
      <div style="display:flex; gap:8px;">
        <input placeholder="Promo code" style="flex:1; min-width:0; padding:11px 12px; border:1px solid var(--ln); border-radius:var(--r); background:var(--bg); outline:none; font-size:13px;">
        <button type="button" onclick="alert('Promo code applied!')" class="btn-outline" style="padding:11px 16px; font-size:13px;">Apply</button>
      </div>
      <div style="display:flex; justify-content:space-between; font-size:17px; font-weight:600; padding-top:14px; border-top:1px solid var(--ln);"><span>Total</span><span id="pageTotal">₦0</span></div>
      <a href="/store/<?= htmlspecialchars($storeSlug) ?>/checkout" class="btn-theme" style="width:100%; text-align:center;">Checkout</a>
      <div style="font-size:12px; color:var(--mu); text-align:center;">Secure payment · Card, transfer or USSD</div>
    </div>
  </div>
</section>

<script>
function renderFullCartPage() {
  const cart = getCart();
  const emptyEl = document.getElementById('fullCartEmpty');
  const contentEl = document.getElementById('fullCartContent');
  const linesEl = document.getElementById('fullCartLines');

  if (cart.length === 0) {
    if (emptyEl) emptyEl.style.display = 'flex';
    if (contentEl) contentEl.style.display = 'none';
    return;
  }

  if (emptyEl) emptyEl.style.display = 'none';
  if (contentEl) contentEl.style.display = 'grid';

  let sub = 0;
  let html = '';
  cart.forEach((item, idx) => {
    const lineTotal = item.price * item.qty;
    sub += lineTotal;
    html += `
      <div style="display:grid; grid-template-columns:84px minmax(0,1fr) auto; gap:16px; padding:18px 0; border-bottom:1px solid var(--ln); align-items:center;">
        <div style="aspect-ratio:3/4; ${item.image ? `background-image:url('${item.image}'); background-size:cover; background-position:center;` : 'background:var(--ph);'} border-radius:var(--rc);"></div>
        <div style="display:flex; flex-direction:column; gap:6px;">
          <div style="font-size:15px; font-weight:600;">${item.name}</div>
          <div style="font-size:13px; color:var(--mu);">Size ${item.size} · ₦${item.price.toLocaleString()}</div>
          <div style="display:flex; align-items:center; gap:14px; margin-top:8px;">
            <div style="display:flex; align-items:center; border:1px solid var(--ln); border-radius:var(--r); font-size:14px;">
              <span onclick="modifyQty(${idx}, -1)" style="padding:6px 12px; cursor:pointer;">−</span>
              <span style="min-width:20px; text-align:center; font-weight:600;">${item.qty}</span>
              <span onclick="modifyQty(${idx}, 1)" style="padding:6px 12px; cursor:pointer;">+</span>
            </div>
            <span onclick="removeFromCart(${idx}); renderFullCartPage();" style="font-size:13px; color:var(--mu); text-decoration:underline; cursor:pointer;">Remove</span>
          </div>
        </div>
        <div style="font-size:15px; font-weight:600;">₦${lineTotal.toLocaleString()}</div>
      </div>
    `;
  });
  linesEl.innerHTML = html;
  document.getElementById('pageSubtotal').innerText = '₦' + sub.toLocaleString();
  document.getElementById('pageTotal').innerText = '₦' + sub.toLocaleString();
}

function modifyQty(idx, delta) {
  let cart = getCart();
  if (!cart[idx]) return;
  cart[idx].qty = Math.max(1, cart[idx].qty + delta);
  saveCart(cart);
  renderFullCartPage();
}

document.addEventListener('DOMContentLoaded', renderFullCartPage);
</script>