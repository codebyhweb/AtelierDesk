<?php
$st = $settings ?? [];
$storeSlug = $st['slug'] ?? 'store';
$theme = \app\services\StorefrontThemes::get('little_stitches');
$studioName = !empty($st['store_name']) ? $st['store_name'] : ($studio['name'] ?? $theme['store']);
$whatsappNum = !empty($st['whatsapp_number']) ? preg_replace('/[^0-9]/', '', $st['whatsapp_number']) : preg_replace('/[^0-9]/', '', $studio['phone'] ?? '');

$p = $product ?? [];
$imageList = $p['image_list'] ?? [];
$mainImage = $p['main_image'] ?? null;
$related = $relatedProducts ?? [];
$price = (float)($p['price'] ?? 0);
$splitPrice = $price / 3;
$turnaround = !empty($p['turnaround_days']) ? $p['turnaround_days'] : '7–10';
?>

<section style="padding:clamp(20px,3vw,40px) clamp(16px,4vw,48px);">
  <div style="font-size:12px; color:var(--mu); margin-bottom:18px;">
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>" style="cursor:pointer;">Home</a> / 
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>#shop" style="cursor:pointer;">Shop</a> / 
    <?= htmlspecialchars($p['name'] ?? 'Design') ?>
  </div>

  <div class="sf-product-detail-grid">
    
    <!-- Gallery Section (Mobile horizontal thumbnails, Desktop vertical stack) -->
    <div class="sf-product-gallery">
      <div class="sf-product-thumbnails">
        <?php if (!empty($imageList)): ?>
          <?php foreach ($imageList as $idx => $img): ?>
            <div onclick="switchProductPreview('<?= htmlspecialchars($img) ?>', this)" class="thumb-pill" style="width:64px; aspect-ratio:3/4; background:var(--ph2); border-radius:var(--rc); overflow:hidden; cursor:pointer; flex-shrink:0; <?= $idx === 0 ? 'outline:2px solid var(--ink); outline-offset:2px;' : '' ?>">
              <img src="<?= htmlspecialchars($img) ?>" style="width:100%; height:100%; object-fit:cover;">
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div style="width:64px; aspect-ratio:3/4; background:var(--ph2); border-radius:var(--rc); outline:2px solid var(--ink); outline-offset:2px; flex-shrink:0;"></div>
        <?php endif; ?>
      </div>

      <div style="aspect-ratio:3/4; background:repeating-linear-gradient(135deg,var(--ph) 0 16px,var(--ph2) 16px 17px); border-radius:var(--rc); display:flex; align-items:flex-end; padding:16px; position:relative; overflow:hidden;">
        <?php if (!empty($mainImage)): ?>
          <img id="mainImageTarget" src="<?= htmlspecialchars($mainImage) ?>" alt="<?= htmlspecialchars($p['name'] ?? '') ?>" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
        <?php else: ?>
          <span style="font-family:monospace; font-size:11px; color:var(--mu);">product photo — front</span>
        <?php endif; ?>
      </div>
    </div>

    <!-- Product Purchasing Info -->
    <div class="sf-sticky-col">
      <div>
        <div style="font-size:12px; letter-spacing:.14em; text-transform:uppercase; color:var(--mu); font-weight:600;"><?= htmlspecialchars($p['category_name'] ?? 'Collection') ?></div>
        <h1 style="margin:8px 0 0; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(30px,4vw,52px); line-height:1.05;">
          <?= htmlspecialchars($p['name'] ?? 'Bespoke Design') ?>
        </h1>
        <div style="font-size:22px; margin-top:10px; font-weight:600;">₦<?= number_format($price, 0) ?></div>
        <div style="font-size:13px; color:var(--mu); margin-top:4px;">or 3 payments of ₦<?= number_format($splitPrice, 0) ?> · Ready in <?= htmlspecialchars($turnaround) ?> days</div>
      </div>

      <p style="margin:0; font-size:15px; line-height:1.65; color:var(--mu);">
        <?= nl2br(htmlspecialchars($p['description'] ?: "Cut from premium fabric, fully lined, and finished by hand. Available ready to wear or made to your exact measurements.")) ?>
      </p>

      <!-- Size Selection -->
      <div style="display:flex; flex-direction:column; gap:10px;">
        <div style="display:flex; justify-content:space-between; font-size:13px;">
          <span style="font-weight:600;">Size: <span id="currentChosenSize">M</span></span>
          <span onclick="alert('Standard sizes: XS (Bust 32 Waist 26), S (34/28), M (36/30), L (38/32), XL (41/35), 2XL (44/38). For Made to Measure, we tailor to your exact tape measurements.')" style="text-decoration:underline; color:var(--mu); cursor:pointer;">Size guide</span>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
          <?php foreach (['XS', 'S', 'M', 'L', 'XL', '2XL', 'Custom'] as $sz): ?>
            <div onclick="selectSize('<?= $sz ?>', this)" class="product-size-btn" style="border:1px solid <?= $sz === 'M' ? 'var(--ink)' : 'var(--ln)' ?>; background:<?= $sz === 'M' ? 'var(--ink)' : 'var(--sf)' ?>; color:<?= $sz === 'M' ? 'var(--bg)' : 'var(--ink)' ?>; border-radius:var(--r); padding:9px 15px; font-size:13px; font-weight:600; cursor:pointer;">
              <?= $sz === 'Custom' ? 'Made-to-Measure' : $sz ?>
            </div>
          <?php endforeach; ?>
        </div>
        <div id="madeToMeasureNote" style="display:none; font-size:13px; line-height:1.5; background:var(--sf); border:1px dashed var(--ln); border-radius:var(--rc); padding:12px 14px;">
          We'll use the measurements saved in your profile or confirm them directly with you on WhatsApp after your order.
        </div>
      </div>

      <!-- Quantity & Add to Cart -->
      <div style="display:flex; gap:10px;">
        <div style="display:flex; align-items:center; border:1px solid var(--ln); border-radius:var(--r);">
          <span onclick="changeQty(-1)" style="padding:14px 16px; cursor:pointer; user-select:none; font-size:18px;">−</span>
          <span id="productQtyDisplay" style="min-width:24px; text-align:center; font-weight:600;">1</span>
          <span onclick="changeQty(1)" style="padding:14px 16px; cursor:pointer; user-select:none; font-size:18px;">+</span>
        </div>
        <button onclick="addProductToBag()" class="btn-theme" style="flex:1; padding:15px; font-size:14px; text-align:center; cursor:pointer; border:none;">
          Add to bag · ₦<span id="productTotalPrice"><?= number_format($price, 0) ?></span>
        </button>
      </div>

      <button onclick="buyProductNow()" class="btn-outline" style="padding:14px; font-size:14px; font-weight:600; text-align:center; cursor:pointer; width:100%;">
        Buy now
      </button>

      <!-- Accordions -->
      <div style="border-top:1px solid var(--ln); margin-top:8px;">
        <div style="border-bottom:1px solid var(--ln);">
          <div onclick="toggleAcc('accMtm')" style="display:flex; justify-content:space-between; padding:15px 0; font-size:14px; font-weight:600; cursor:pointer;">
            <span>Made to Measure details</span><span id="accMtm-sign">+</span>
          </div>
          <div id="accMtm-body" style="display:none; font-size:14px; line-height:1.6; color:var(--mu); padding-bottom:15px;">
            Every piece is made for your body. Our master cutters draft each pattern individually according to your bust, waist, hip, and length measurements.
          </div>
        </div>

        <div style="border-bottom:1px solid var(--ln);">
          <div onclick="toggleAcc('accCare')" style="display:flex; justify-content:space-between; padding:15px 0; font-size:14px; font-weight:600; cursor:pointer;">
            <span>Fabric &amp; Care</span><span id="accCare-sign">+</span>
          </div>
          <div id="accCare-body" style="display:none; font-size:14px; line-height:1.6; color:var(--mu); padding-bottom:15px;">
            Dry clean only or gentle hand wash in cold water with mild detergent. Hang to dry in shade. Warm iron inside out.
          </div>
        </div>

        <div style="border-bottom:1px solid var(--ln);">
          <div onclick="toggleAcc('accShip')" style="display:flex; justify-content:space-between; padding:15px 0; font-size:14px; font-weight:600; cursor:pointer;">
            <span>Delivery &amp; Returns</span><span id="accShip-sign">+</span>
          </div>
          <div id="accShip-body" style="display:none; font-size:14px; line-height:1.6; color:var(--mu); padding-bottom:15px;">
            Ready in <?= htmlspecialchars($turnaround) ?> days. Track every step live from cutting to dispatch. Free adjustments within 14 days of delivery.
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Related Products (Responsive 2 cols on mobile, 4 on desktop) -->
  <?php if (!empty($related)): ?>
    <h2 style="margin:56px 0 20px; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); font-size:clamp(24px,3vw,36px);">You may also like</h2>
    <div class="sf-products-grid">
      <?php foreach ($related as $rp): 
        $rImg = $rp['main_image'] ?? null;
      ?>
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>/product/<?= htmlspecialchars($rp['slug']) ?>" style="cursor:pointer; display:flex; flex-direction:column; gap:8px;">
          <div style="aspect-ratio:3/4; background:repeating-linear-gradient(135deg,var(--ph) 0 14px,var(--ph2) 14px 15px); border-radius:var(--rc); position:relative; overflow:hidden;">
            <?php if (!empty($rImg)): ?>
              <img src="<?= htmlspecialchars($rImg) ?>" alt="<?= htmlspecialchars($rp['name']) ?>" style="width:100%; height:100%; object-fit:cover;">
            <?php endif; ?>
          </div>
          <div style="font-size:14px; font-weight:600; line-height:1.3;"><?= htmlspecialchars($rp['name']) ?></div>
          <div style="font-size:14px; color:var(--mu);">₦<?= number_format((float)$rp['price'], 0) ?></div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<script>
let activeProductSize = 'M';
let activeProductQty = 1;
const baseUnitPrice = <?= $price ?>;

function switchProductPreview(src, el) {
  const target = document.getElementById('mainImageTarget');
  if (target) target.src = src;
  document.querySelectorAll('.thumb-pill').forEach(t => t.style.outline = 'none');
  if (el) {
    el.style.outline = '2px solid var(--ink)';
    el.style.outlineOffset = '2px';
  }
}

function selectSize(sz, el) {
  activeProductSize = sz;
  document.getElementById('currentChosenSize').innerText = sz === 'Custom' ? 'Made-to-Measure' : sz;
  document.querySelectorAll('.product-size-btn').forEach(b => {
    b.style.background = 'var(--sf)';
    b.style.color = 'var(--ink)';
    b.style.borderColor = 'var(--ln)';
  });
  el.style.background = 'var(--ink)';
  el.style.color = 'var(--bg)';
  el.style.borderColor = 'var(--ink)';

  const note = document.getElementById('madeToMeasureNote');
  if (note) note.style.display = (sz === 'Custom') ? 'block' : 'none';
}

function changeQty(delta) {
  activeProductQty = Math.max(1, activeProductQty + delta);
  document.getElementById('productQtyDisplay').innerText = activeProductQty;
  document.getElementById('productTotalPrice').innerText = (baseUnitPrice * activeProductQty).toLocaleString();
}

function addProductToBag() {
  const item = {
    id: <?= intval($p['id'] ?? 0) ?>,
    name: '<?= addslashes($p['name'] ?? 'Design') ?>',
    price: <?= floatval($p['price'] ?? 0) ?>,
    image: '<?= addslashes($mainImage ?? '') ?>'
  };
  addToCart(item, activeProductSize, '', activeProductQty);
}

function buyProductNow() {
  addProductToBag();
  window.location.href = '/store/<?= htmlspecialchars($storeSlug) ?>/checkout';
}

function toggleAcc(id) {
  const body = document.getElementById(id + '-body');
  const sign = document.getElementById(id + '-sign');
  if (body.style.display === 'none') {
    body.style.display = 'block';
    sign.innerText = '−';
  } else {
    body.style.display = 'none';
    sign.innerText = '+';
  }
}
</script>