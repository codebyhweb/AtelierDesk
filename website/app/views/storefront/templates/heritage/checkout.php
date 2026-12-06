<?php
$st = $settings ?? [];
$storeSlug = $st['slug'] ?? 'store';
$payments = json_decode($st['payment_methods'] ?? '{}', true) ?: [];
$studioPhone = !empty($st['contact_phone']) ? $st['contact_phone'] : ($studio['phone'] ?? '');
$whatsappNum = !empty($st['whatsapp_number']) ? preg_replace('/[^0-9]/', '', $st['whatsapp_number']) : preg_replace('/[^0-9]/', '', $studioPhone);
?>

<section style="padding:clamp(28px,4vw,56px) clamp(16px,4vw,48px);">
  <div style="font-size:12px; color:var(--mu); margin-bottom:10px;">
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>" style="cursor:pointer;">Bag</a> / Checkout
  </div>
  <h1 style="margin:0 0 28px; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(36px,4.5vw,60px);">
    Checkout
  </h1>

  <div class="sf-checkout-grid">
    
    <!-- Left: Form -->
    <form id="checkoutForm" method="POST" action="/store/<?= htmlspecialchars($storeSlug) ?>/checkout" onsubmit="prepareCheckout(event)" style="display:flex; flex-direction:column; gap:24px;">
      <input type="hidden" name="cart_data" id="cartDataInput">
      <input type="hidden" name="shipping_cost" id="shippingCostInput" value="3500">
      <input type="hidden" name="payment_method" id="paymentMethodInput" value="paystack">

      <!-- 1. Contact -->
      <div style="display:flex; flex-direction:column; gap:12px;">
        <div style="font-size:16px; font-weight:600;">1. Contact</div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:12px;">
          <input name="customer_name" required placeholder="Full Name (e.g. Ada Nwosu)" style="padding:13px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); outline:none;">
          <input name="customer_phone" required placeholder="Phone / WhatsApp (+234 800...)" style="padding:13px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); outline:none;">
        </div>
        <input name="customer_email" type="email" required placeholder="Email Address (ada.nwosu@gmail.com)" style="padding:13px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); outline:none;">
      </div>

      <!-- 2. Delivery -->
      <div style="display:flex; flex-direction:column; gap:12px;">
        <div style="font-size:16px; font-weight:600;">2. Delivery</div>

        <div onclick="selectShipOption(3500, this)" class="ship-select-card" style="display:flex; align-items:center; gap:14px; padding:14px 16px; border-radius:var(--rc); cursor:pointer; background:var(--sf); border:2px solid var(--ink); margin:0;">
          <span class="ship-dot" style="width:18px; height:18px; border-radius:50%; border:2px solid var(--ink); box-shadow:inset 0 0 0 4px var(--sf); background:var(--ink); flex-shrink:0;"></span>
          <div style="flex:1;">
            <div style="font-size:14px; font-weight:600;">Standard Delivery</div>
            <div style="font-size:12px; color:var(--mu);">3–5 business days across Nigeria</div>
          </div>
          <span style="font-size:14px;">₦3,500</span>
        </div>

        <div onclick="selectShipOption(7500, this)" class="ship-select-card" style="display:flex; align-items:center; gap:14px; padding:14px 16px; border-radius:var(--rc); cursor:pointer; background:var(--sf); border:1px solid var(--ln); margin:1px;">
          <span class="ship-dot" style="width:18px; height:18px; border-radius:50%; border:2px solid var(--ink); box-shadow:none; background:transparent; flex-shrink:0;"></span>
          <div style="flex:1;">
            <div style="font-size:14px; font-weight:600;">Express Priority Dispatch</div>
            <div style="font-size:12px; color:var(--mu);">Priority cutting &amp; next-day courier dispatch</div>
          </div>
          <span style="font-size:14px;">₦7,500</span>
        </div>

        <div onclick="selectShipOption(0, this)" class="ship-select-card" style="display:flex; align-items:center; gap:14px; padding:14px 16px; border-radius:var(--rc); cursor:pointer; background:var(--sf); border:1px solid var(--ln); margin:1px;">
          <span class="ship-dot" style="width:18px; height:18px; border-radius:50%; border:2px solid var(--ink); box-shadow:none; background:transparent; flex-shrink:0;"></span>
          <div style="flex:1;">
            <div style="font-size:14px; font-weight:600;">Studio Fitting &amp; Pickup</div>
            <div style="font-size:12px; color:var(--mu);">Collect directly at the atelier</div>
          </div>
          <span style="font-size:14px;">Free</span>
        </div>

        <input name="shipping_address" required placeholder="Delivery Street Address" style="padding:13px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); outline:none;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:12px;">
          <input name="city" required placeholder="City" style="padding:13px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); outline:none;">
          <input name="state" required placeholder="State (e.g. Lagos)" style="padding:13px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); outline:none;">
        </div>
        <textarea name="notes" rows="2" placeholder="Special tailoring, height, or delivery notes (optional)..." style="padding:13px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); outline:none; resize:vertical; font-size:14px;"></textarea>
      </div>

      <!-- 3. Payment -->
      <div style="display:flex; flex-direction:column; gap:12px;">
        <div style="font-size:16px; font-weight:600;">3. Payment</div>

        <div onclick="selectPayOption('paystack', this)" class="pay-select-card" style="display:flex; align-items:center; gap:14px; padding:14px 16px; border-radius:var(--rc); cursor:pointer; background:var(--sf); border:2px solid var(--ink); margin:0;">
          <span class="pay-dot" style="width:18px; height:18px; border-radius:50%; border:2px solid var(--ink); box-shadow:inset 0 0 0 4px var(--sf); background:var(--ink); flex-shrink:0;"></span>
          <div style="flex:1;">
            <div style="font-size:14px; font-weight:600;">Card / Bank / USSD (Paystack)</div>
            <div style="font-size:12px; color:var(--mu);">Instant automated order verification</div>
          </div>
        </div>

        <div onclick="selectPayOption('bank_transfer', this)" class="pay-select-card" style="display:flex; align-items:center; gap:14px; padding:14px 16px; border-radius:var(--rc); cursor:pointer; background:var(--sf); border:1px solid var(--ln); margin:1px;">
          <span class="pay-dot" style="width:18px; height:18px; border-radius:50%; border:2px solid var(--ink); box-shadow:none; background:transparent; flex-shrink:0;"></span>
          <div style="flex:1;">
            <div style="font-size:14px; font-weight:600;">Direct Studio Transfer</div>
            <div style="font-size:12px; color:var(--mu);">Manual bank transfer with receipt confirmation</div>
          </div>
        </div>

        <?php if (!empty($whatsappNum)): ?>
          <div onclick="selectPayOption('whatsapp', this)" class="pay-select-card" style="display:flex; align-items:center; gap:14px; padding:14px 16px; border-radius:var(--rc); cursor:pointer; background:var(--sf); border:1px solid var(--ln); margin:1px;">
            <span class="pay-dot" style="width:18px; height:18px; border-radius:50%; border:2px solid var(--ink); box-shadow:none; background:transparent; flex-shrink:0;"></span>
            <div style="flex:1;">
              <div style="font-size:14px; font-weight:600;">Order via WhatsApp</div>
              <div style="font-size:12px; color:var(--mu);">Confirm tailoring specifications with the designer</div>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <button type="submit" style="background:var(--ac); color:var(--aci); border-radius:var(--r); padding:16px; font-size:14px; font-weight:600; text-align:center; cursor:pointer; border:none;">
        Pay <span id="submitTotalLabel">₦0</span>
      </button>
      <div style="font-size:12px; color:var(--mu); text-align:center;">Secured by Paystack · Powered by AtelierDesk</div>
    </form>

    <!-- Right: Order Summary (Sticky on Desktop) -->
    <div class="sf-sticky-col" style="background:var(--sf); border:1px solid var(--ln); border-radius:var(--rc); padding:clamp(16px,3vw,24px); display:flex; flex-direction:column; gap:14px;">
      <div style="font-size:17px; font-weight:600;">Your order (<span id="chkCount">0</span>)</div>
      <div id="chkLines" style="display:flex; flex-direction:column; gap:12px; max-height:360px; overflow-y:auto;"></div>

      <div style="display:flex; justify-content:space-between; font-size:14px; padding-top:12px; border-top:1px solid var(--ln);">
        <span style="color:var(--mu);">Subtotal</span>
        <span id="chkSubtotal">₦0</span>
      </div>
      <div style="display:flex; justify-content:space-between; font-size:14px;">
        <span style="color:var(--mu);">Delivery</span>
        <span id="chkShipping">₦3,500</span>
      </div>
      <div style="display:flex; justify-content:space-between; font-size:18px; font-weight:600; padding-top:12px; border-top:1px solid var(--ln);">
        <span>Total</span>
        <span id="chkGrandTotal">₦3,500</span>
      </div>
    </div>
  </div>
</section>

<script>
let currentShipCost = 3500;
let currentPaymentMethod = 'paystack';

function selectShipOption(cost, el) {
  currentShipCost = cost;
  document.getElementById('shippingCostInput').value = cost;
  document.querySelectorAll('.ship-select-card').forEach(c => {
    c.style.border = '1px solid var(--ln)';
    c.style.margin = '1px';
    const dot = c.querySelector('.ship-dot');
    if (dot) {
      dot.style.boxShadow = 'none';
      dot.style.background = 'transparent';
    }
  });
  el.style.border = '2px solid var(--ink)';
  el.style.margin = '0';
  const activeDot = el.querySelector('.ship-dot');
  if (activeDot) {
    activeDot.style.boxShadow = 'inset 0 0 0 4px var(--sf)';
    activeDot.style.background = 'var(--ink)';
  }
  recalcSummary();
}

function selectPayOption(method, el) {
  currentPaymentMethod = method;
  document.getElementById('paymentMethodInput').value = method;
  document.querySelectorAll('.pay-select-card').forEach(c => {
    c.style.border = '1px solid var(--ln)';
    c.style.margin = '1px';
    const dot = c.querySelector('.pay-dot');
    if (dot) {
      dot.style.boxShadow = 'none';
      dot.style.background = 'transparent';
    }
  });
  el.style.border = '2px solid var(--ink)';
  el.style.margin = '0';
  const activeDot = el.querySelector('.pay-dot');
  if (activeDot) {
    activeDot.style.boxShadow = 'inset 0 0 0 4px var(--sf)';
    activeDot.style.background = 'var(--ink)';
  }
}

function renderCheckoutPage() {
  const cart = getCart();
  const count = cart.reduce((a, b) => a + b.qty, 0);
  document.getElementById('chkCount').innerText = count;

  const linesEl = document.getElementById('chkLines');
  if (cart.length === 0) {
    linesEl.innerHTML = '<div style="color:var(--mu); font-size:13px; text-align:center; padding:20px 0;">No items in bag. <a href="/store/' + STORE_SLUG + '" style="text-decoration:underline;">Shop collection</a></div>';
    recalcSummary(0);
    return;
  }

  let sub = 0;
  let html = '';
  cart.forEach(item => {
    const lineTotal = item.price * item.qty;
    sub += lineTotal;
    html += `
      <div style="display:flex; gap:12px; align-items:center;">
        <div style="width:52px; aspect-ratio:3/4; ${item.image ? `background-image:url('${item.image}'); background-size:cover; background-position:center;` : 'background:var(--ph);'} border-radius:var(--rc); flex-shrink:0;"></div>
        <div style="flex:1; font-size:13px;">
          <div style="font-weight:600;">${item.name}</div>
          <div style="color:var(--mu);">Size ${item.size} · Qty ${item.qty}</div>
        </div>
        <span style="font-size:14px; font-weight:600;">₦${lineTotal.toLocaleString()}</span>
      </div>
    `;
  });
  linesEl.innerHTML = html;
  recalcSummary(sub);
}

function recalcSummary(sub) {
  if (sub === undefined) {
    const cart = getCart();
    sub = cart.reduce((a, b) => a + (b.price * b.qty), 0);
  }
  const grand = sub + currentShipCost;
  document.getElementById('chkSubtotal').innerText = '₦' + sub.toLocaleString();
  document.getElementById('chkShipping').innerText = currentShipCost === 0 ? 'Free' : '₦' + currentShipCost.toLocaleString();
  document.getElementById('chkGrandTotal').innerText = '₦' + grand.toLocaleString();
  document.getElementById('submitTotalLabel').innerText = '₦' + grand.toLocaleString();
}

function prepareCheckout(e) {
  const cart = getCart();
  if (cart.length === 0) {
    e.preventDefault();
    alert('Your shopping bag is empty!');
    return false;
  }
  document.getElementById('cartDataInput').value = JSON.stringify(cart);
}

document.addEventListener('DOMContentLoaded', renderCheckoutPage);
</script>
