<?php
$st = $settings ?? [];
$p = $product ?? [];
$storeSlug = $st['slug'] ?? 'store';
$images = json_decode($p['images'] ?? '[]', true) ?: [];
if (empty($images)) {
    $images = ['https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=800&q=80'];
}
$sizes = json_decode($p['sizes'] ?? '[]', true) ?: ['XS', 'S', 'M', 'L', 'XL'];
$colors = json_decode($p['colors'] ?? '[]', true) ?: [];
$isBespoke = !empty($p['is_bespoke']);
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
    
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs font-grotesk text-slate-500">
        <a href="/store/<?= htmlspecialchars($storeSlug) ?>" class="hover:text-ink">Storefront</a>
        <span>/</span>
        <span class="text-slate-400"><?= htmlspecialchars($p['category_name'] ?? 'Collection') ?></span>
        <span>/</span>
        <span class="text-ink font-semibold truncate max-w-xs"><?= htmlspecialchars($p['name']) ?></span>
    </nav>

    <!-- Product Grid: Gallery + Info -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-start">
        
        <!-- Left: Image Gallery -->
        <div class="space-y-4">
            <div class="aspect-[3/4] bg-paper-dark/30 rounded-3xl overflow-hidden border border-paper-dark relative shadow-md">
                <img id="mainProductImage" src="<?= htmlspecialchars($images[0]) ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="w-full h-full object-cover">
                
                <?php if ($isBespoke): ?>
                    <span class="absolute top-4 left-4 bg-black/80 backdrop-blur-md text-white font-grotesk text-xs uppercase font-bold tracking-wider px-3 py-1 rounded-full shadow-sm">
                        ★ Custom Bespoke Tailoring Available
                    </span>
                <?php endif; ?>
            </div>

            <!-- Thumbnail Carousel if more than 1 image -->
            <?php if (count($images) > 1): ?>
                <div class="flex items-center gap-3 overflow-x-auto hide-scrollbar py-1">
                    <?php foreach ($images as $idx => $img): ?>
                        <button type="button" onclick="document.getElementById('mainProductImage').src = '<?= htmlspecialchars($img) ?>'" class="w-20 h-24 rounded-2xl overflow-hidden border-2 border-paper-dark hover:border-brand transition-all shrink-0 focus:outline-none">
                            <img src="<?= htmlspecialchars($img) ?>" alt="" class="w-full h-full object-cover">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right: Purchase Details & Form -->
        <div class="space-y-6">
            
            <div class="space-y-2">
                <div class="text-xs font-grotesk uppercase tracking-widest text-slate-500">
                    <?= htmlspecialchars($p['category_name'] ?? 'Atelier Piece') ?>
                </div>
                <h1 class="font-display text-3xl sm:text-4xl text-ink leading-tight">
                    <?= htmlspecialchars($p['name']) ?>
                </h1>
                <div class="flex items-baseline gap-3 pt-1">
                    <span class="font-bold text-2xl" style="color: var(--ink);">
                        ₦<?= number_format($p['price'], 2) ?>
                    </span>
                    <?php if (!empty($p['compare_at_price']) && $p['compare_at_price'] > $p['price']): ?>
                        <span class="text-base line-through" style="color: var(--mu);">
                            ₦<?= number_format($p['compare_at_price'], 2) ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Description -->
            <div class="text-sm leading-relaxed border-t border-b py-4 space-y-2" style="border-color: var(--ln); color: var(--mu);">
                <p><?= nl2br(htmlspecialchars($p['description'] ?: 'Exquisitely crafted atelier silhouette designed with attention to precision, drape, and movement.')) ?></p>
            </div>

            <form id="productForm" onsubmit="handleFormAddToCart(event)" class="space-y-6">
                
                <!-- Size Selector -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="text-xs uppercase font-bold tracking-wider" style="color: var(--mu);">Select Size</label>
                        <?php if ($isBespoke): ?>
                            <span class="text-xs font-semibold cursor-pointer underline" style="color: var(--ac);" onclick="toggleMeasurements()">Custom Fit Specs ↓</span>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <?php foreach ($sizes as $idx => $s): ?>
                            <label class="cursor-pointer">
                                <input type="radio" name="selected_size" value="<?= htmlspecialchars($s) ?>" <?= $idx === 0 ? 'checked' : '' ?> class="sr-only peer">
                                <span class="inline-block px-4 py-2.5 border text-xs font-semibold peer-checked:text-white transition-all shadow-sm" style="border-radius: var(--r); border-color: var(--ln); background: var(--sf); color: var(--ink);" onmouseover="this.style.borderColor='var(--ac)'" onmouseout="if(!this.previousElementSibling.checked)this.style.borderColor='var(--ln)'">
                                    <?= htmlspecialchars($s) ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Color Selector (if available) -->
                <?php if (!empty($colors)): ?>
                    <div>
                        <label class="block text-xs uppercase font-bold tracking-wider mb-2" style="color: var(--mu);">Select Color</label>
                        <div class="flex items-center gap-2 flex-wrap">
                            <?php foreach ($colors as $idx => $c): ?>
                                <label class="cursor-pointer">
                                    <input type="radio" name="selected_color" value="<?= htmlspecialchars($c) ?>" <?= $idx === 0 ? 'checked' : '' ?> class="sr-only peer">
                                    <span class="inline-block px-3.5 py-1.5 border text-xs font-semibold transition-all" style="border-radius: var(--r); border-color: var(--ln); background: var(--sf); color: var(--ink);">
                                        <?= htmlspecialchars($c) ?>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Optional Bespoke Measurements Section -->
                <?php if ($isBespoke): ?>
                    <div id="measurementsBox" class="border rounded-2xl p-4 space-y-3" style="border-color: var(--ln); background: var(--sf); border-radius: var(--rc);">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-xs uppercase tracking-wider flex items-center gap-1.5" style="color: var(--ac);">
                                <span>★</span> Custom Bespoke Tailoring Measurements (Inches)
                            </span>
                            <span class="text-[11px]" style="color: var(--mu);">Optional</span>
                        </div>
                        <p class="text-xs" style="color: var(--mu);">Enter your key measurements so our atelier cuts this garment specifically to your body.</p>
                        
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-1 text-xs">
                            <div>
                                <label class="block mb-1" style="color: var(--mu);">Bust</label>
                                <input type="text" id="m_bust" placeholder='e.g. 36"' class="w-full px-2.5 py-1.5 bg-white rounded-lg border text-ink" style="border-color: var(--ln);">
                            </div>
                            <div>
                                <label class="block mb-1" style="color: var(--mu);">Waist</label>
                                <input type="text" id="m_waist" placeholder='e.g. 28"' class="w-full px-2.5 py-1.5 bg-white rounded-lg border text-ink" style="border-color: var(--ln);">
                            </div>
                            <div>
                                <label class="block mb-1" style="color: var(--mu);">Hips</label>
                                <input type="text" id="m_hips" placeholder='e.g. 40"' class="w-full px-2.5 py-1.5 bg-white rounded-lg border text-ink" style="border-color: var(--ln);">
                            </div>
                            <div>
                                <label class="block mb-1" style="color: var(--mu);">Height</label>
                                <input type="text" id="m_height" placeholder="e.g. 5'8" class="w-full px-2.5 py-1.5 bg-white rounded-lg border text-ink" style="border-color: var(--ln);">
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Quantity & Actions -->
                <div class="flex items-center gap-3 pt-2">
                    <div class="flex items-center border rounded-full overflow-hidden bg-white" style="border-color: var(--ln);">
                        <button type="button" onclick="changeQuantity(-1)" class="px-4 py-3 text-slate-600 hover:bg-black/5">-</button>
                        <span id="qtyDisplay" class="px-3 text-sm font-semibold">1</span>
                        <button type="button" onclick="changeQuantity(1)" class="px-4 py-3 text-slate-600 hover:bg-black/5">+</button>
                    </div>

                    <button type="submit" class="flex-1 btn-theme py-3.5 px-6 text-xs font-semibold uppercase tracking-wider flex items-center justify-center gap-2 shadow-sm cursor-pointer">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line></svg>
                        <span>Add to Bag</span>
                    </button>
                </div>
                    </button>
                </div>

                <!-- Instant WhatsApp Inquiry -->
                <?php if (!empty($st['whatsapp_number'])): ?>
                    <button type="button" onclick="inquireOnWhatsApp()" class="w-full flex items-center justify-center gap-2 border border-paper-dark bg-white hover:bg-paper font-grotesk font-semibold py-3 rounded-full text-xs text-ink transition-colors uppercase tracking-wider">
                        <svg class="w-4 h-4 text-green-600" viewBox="0 0 24 24" fill="currentColor"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.288.043.088.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.043.072.043.419-.101.824z"/></svg>
                        <span>Ask Designer About This Piece</span>
                    </button>
                <?php endif; ?>

            </form>

            <!-- Atelier Guarantees -->
            <div class="grid grid-cols-2 gap-4 pt-6 border-t border-paper-dark text-xs text-slate-500 font-grotesk">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand shrink-0"></span>
                    <span>Direct Atelier Production</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-accent shrink-0"></span>
                    <span>Bespoke Alterations Guarantee</span>
                </div>
            </div>

        </div>

    </div>

</div>

<script>
let currentQuantity = 1;

function changeQuantity(delta) {
    currentQuantity = Math.max(1, currentQuantity + delta);
    document.getElementById('qtyDisplay').innerText = currentQuantity;
}

function toggleMeasurements() {
    const box = document.getElementById('measurementsBox');
    if (box) box.classList.toggle('hidden');
}

function handleFormAddToCart(e) {
    e.preventDefault();
    const form = document.getElementById('productForm');
    const selectedSize = form.elements['selected_size'] ? form.elements['selected_size'].value : 'Standard';
    const selectedColor = form.elements['selected_color'] ? form.elements['selected_color'].value : '';

    let measurements = null;
    const isBespoke = <?= $isBespoke ? 'true' : 'false' ?>;
    if (isBespoke) {
        measurements = {
            bust: document.getElementById('m_bust') ? document.getElementById('m_bust').value : '',
            waist: document.getElementById('m_waist') ? document.getElementById('m_waist').value : '',
            hips: document.getElementById('m_hips') ? document.getElementById('m_hips').value : '',
            height: document.getElementById('m_height') ? document.getElementById('m_height').value : ''
        };
    }

    addToCart({
        id: <?= $p['id'] ?>,
        name: '<?= addslashes($p['name']) ?>',
        price: <?= $p['price'] ?>,
        image: '<?= addslashes($images[0]) ?>',
        is_bespoke: isBespoke
    }, selectedSize, selectedColor, currentQuantity, measurements);
}

function inquireOnWhatsApp() {
    const url = window.location.href;
    const productName = '<?= addslashes($p['name']) ?>';
    const msg = `Hello *${STORE_NAME}*, I have a question about the piece *${productName}*: ${url}`;
    window.open(`https://wa.me/${WHATSAPP_NUM}?text=${encodeURIComponent(msg)}`, '_blank');
}
</script>
