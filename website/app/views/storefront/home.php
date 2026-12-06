<?php
$st = $settings ?? [];
$prods = $products ?? [];
$cats = $categories ?? [];
$templateId = $st['template'] ?? 'atelier';
$theme = \app\services\StorefrontThemes::get($templateId);
$storeSlug = $st['slug'] ?? 'store';
$activeCategory = $currentCategory ?? null;

// Determine hero type
$heroType = $theme['hero'] ?? 'split';

// Default banner photos per theme aesthetic
$defaultHeroPhotos = [
    'atelier' => 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=1200&q=80',
    'adire' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=1200&q=80',
    'ankara_pop' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=1200&q=80',
    'lagos_street' => 'https://images.unsplash.com/photo-1552374196-1ab2a1c593e8?w=1200&q=80',
    'blush_veil' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=1200&q=80',
    'heritage' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=1200&q=80',
    'kaftan_coast' => 'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=1200&q=80',
    'uniform_pro' => 'https://images.unsplash.com/photo-1487222477894-8943e31ef7b2?w=1200&q=80',
    'maison_noir' => 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=1200&q=80',
    'little_stitches' => 'https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=1200&q=80'
];
$heroPhoto = !empty($st['banner_url']) ? $st['banner_url'] : ($defaultHeroPhotos[$templateId] ?? $defaultHeroPhotos['atelier']);
?>

<!-- ================= HERO SECTION (Split, Full, or Center) ================= -->

<?php if ($heroType === 'split'): ?>
    <!-- 1. SPLIT HERO (Atelier, Heritage, Uniform Pro, Little Stitches) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-14 items-center">
            <!-- Left Copy -->
            <div class="flex flex-col gap-5 sm:gap-6">
                <span class="text-xs uppercase tracking-[0.2em] font-semibold" style="color: var(--mu);">
                    <?= htmlspecialchars($theme['kind']) ?> · <?= htmlspecialchars($theme['city']) ?>
                </span>
                <h1 class="font-display text-4xl sm:text-5xl md:text-6xl lg:text-7xl leading-[1.02] text-balance">
                    <?= htmlspecialchars($st['headline'] ?: $theme['tagline']) ?>
                </h1>
                <p class="text-base sm:text-lg leading-relaxed max-w-lg" style="color: var(--mu);">
                    <?= htmlspecialchars($st['bio'] ?: $theme['intro']) ?>
                </p>
                <div class="flex items-center gap-3 sm:gap-4 pt-2 flex-wrap">
                    <a href="#catalog" class="px-7 py-3.5 btn-theme text-xs font-semibold uppercase tracking-wider shadow-sm">
                        Shop the collection
                    </a>
                    <?php if (!empty($st['whatsapp_number'])): ?>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $st['whatsapp_number']) ?>" target="_blank" class="px-6 py-3.5 border rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors hover:bg-black/5" style="border-color: var(--ink); border-radius: var(--r);">
                            Book a fitting
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Visual Lookbook -->
            <div class="aspect-[4/5] rounded-2xl overflow-hidden relative shadow-lg" style="border-radius: var(--rc); border: 1px solid var(--ln);">
                <img src="<?= htmlspecialchars($heroPhoto) ?>" alt="Atelier Lookbook" class="w-full h-full object-cover">
                <div class="absolute bottom-4 left-4 right-4 p-4 rounded-xl backdrop-blur-md bg-black/40 text-white text-xs flex justify-between items-center">
                    <span class="font-semibold"><?= htmlspecialchars($theme['name']) ?> Collection</span>
                    <span class="opacity-80">Est. <?= htmlspecialchars($theme['since']) ?></span>
                </div>
            </div>
        </div>
    </section>

<?php elseif ($heroType === 'full'): ?>
    <!-- 2. FULL-BLEED HERO (Adire, Lagos Street, Kaftan Coast) -->
    <section class="relative min-h-[580px] md:min-h-[640px] flex items-end p-6 sm:p-12 lg:p-16 overflow-hidden">
        <img src="<?= htmlspecialchars($heroPhoto) ?>" alt="Campaign" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
        
        <!-- Overlay Card -->
        <div class="relative z-10 p-6 sm:p-10 max-w-xl card-theme shadow-2xl flex flex-col gap-4">
            <span class="text-xs uppercase tracking-[0.2em] font-semibold" style="color: var(--mu);">
                <?= htmlspecialchars($theme['kind']) ?> · <?= htmlspecialchars($theme['city']) ?>
            </span>
            <h1 class="font-display text-3xl sm:text-4xl md:text-5xl leading-tight">
                <?= htmlspecialchars($st['headline'] ?: $theme['tagline']) ?>
            </h1>
            <p class="text-sm sm:text-base leading-relaxed" style="color: var(--mu);">
                <?= htmlspecialchars($st['bio'] ?: $theme['intro']) ?>
            </p>
            <div class="flex items-center gap-3 pt-2">
                <a href="#catalog" class="px-6 py-3 btn-theme text-xs font-semibold uppercase tracking-wider">
                    Shop now
                </a>
                <a href="#about" class="px-4 py-3 text-xs font-semibold underline" style="color: var(--ink);">
                    Our story
                </a>
            </div>
        </div>
    </section>

<?php else: ?>
    <!-- 3. CENTERED HERO (Ankara Pop, Blush & Veil, Maison Noir) -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 md:pt-20 text-center flex flex-col items-center gap-6">
        <span class="text-xs uppercase tracking-[0.25em] font-semibold" style="color: var(--mu);">
            <?= htmlspecialchars($theme['kind']) ?> · <?= htmlspecialchars($theme['city']) ?>
        </span>
        <h1 class="font-display text-4xl sm:text-6xl md:text-7xl lg:text-8xl leading-[0.98] text-balance">
            <?= htmlspecialchars($st['headline'] ?: $theme['tagline']) ?>
        </h1>
        <p class="text-base sm:text-lg leading-relaxed max-w-xl" style="color: var(--mu);">
            <?= htmlspecialchars($st['bio'] ?: $theme['intro']) ?>
        </p>
        <div class="pt-2">
            <a href="#catalog" class="px-8 py-3.5 btn-theme text-xs font-semibold uppercase tracking-wider shadow-sm">
                Explore the collection
            </a>
        </div>
        <!-- Wide Campaign Photo Underneath -->
        <div class="w-full aspect-[16/8] sm:aspect-[16/7] mt-8 rounded-2xl overflow-hidden shadow-xl" style="border-radius: var(--rc); border: 1px solid var(--ln);">
            <img src="<?= htmlspecialchars($heroPhoto) ?>" alt="Wide Campaign" class="w-full h-full object-cover">
        </div>
    </section>
<?php endif; ?>

<!-- ================= SHOP BY COLLECTION ================= -->
<?php if (!empty($cats)): ?>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="flex items-end justify-between mb-8">
            <div>
                <span class="text-xs uppercase tracking-widest font-semibold" style="color: var(--mu);">Curated Categories</span>
                <h2 class="font-display text-3xl sm:text-4xl mt-1">Shop by Collection</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">
            <?php foreach ($cats as $idx => $c): ?>
                <?php
                $catImgs = [
                    'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=600&q=80',
                    'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=600&q=80',
                    'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=600&q=80',
                    'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=600&q=80'
                ];
                $cImg = $catImgs[$idx % count($catImgs)];
                ?>
                <a href="/store/<?= htmlspecialchars($storeSlug) ?>?category=<?= htmlspecialchars($c['slug']) ?>#catalog" class="group block space-y-3">
                    <div class="aspect-[4/3] rounded-xl overflow-hidden relative shadow-sm transition-transform group-hover:scale-[1.02]" style="border-radius: var(--rc); border: 1px solid var(--ln);">
                        <img src="<?= $cImg ?>" alt="<?= htmlspecialchars($c['name']) ?>" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-colors"></div>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-bold" style="color: var(--ink);"><?= htmlspecialchars($c['name']) ?></span>
                        <span class="text-xs transition-transform group-hover:translate-x-1" style="color: var(--mu);">Explore →</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<!-- ================= MAIN CATALOG / NEW ARRIVALS ================= -->
<section id="catalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs uppercase tracking-widest font-semibold" style="color: var(--mu);">Available for Order</span>
            <h2 class="font-display text-3xl sm:text-4xl mt-1">Atelier Designs & Pieces</h2>
        </div>

        <!-- Category filter pills -->
        <div class="flex items-center gap-2 overflow-x-auto hide-scrollbar pb-1">
            <a href="/store/<?= htmlspecialchars($storeSlug) ?>#catalog" class="px-4 py-2 text-xs font-semibold rounded-full border transition-colors <?= empty($activeCategory) ? 'btn-theme shadow-sm' : 'hover:border-black/30' ?>" style="<?= !empty($activeCategory) ? 'border-color: var(--ln); color: var(--mu);' : '' ?>">
                All Pieces
            </a>
            <?php foreach ($cats as $c): ?>
                <a href="/store/<?= htmlspecialchars($storeSlug) ?>?category=<?= htmlspecialchars($c['slug']) ?>#catalog" class="px-4 py-2 text-xs font-semibold rounded-full border transition-colors <?= $activeCategory === $c['slug'] ? 'btn-theme shadow-sm' : 'hover:border-black/30' ?>" style="<?= $activeCategory !== $c['slug'] ? 'border-color: var(--ln); color: var(--mu);' : '' ?>">
                    <?= htmlspecialchars($c['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (empty($prods)): ?>
        <div class="py-20 text-center card-theme p-10">
            <svg class="w-12 h-12 mx-auto mb-3 opacity-30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"></circle><line x1="8" y1="12" x2="16" y2="12"></line></svg>
            <p class="font-display text-2xl">No designs found in this collection.</p>
            <p class="text-xs mt-1" style="color: var(--mu);">Check back soon or explore our other bespoke categories.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-5 md:gap-7">
            <?php foreach ($prods as $p): ?>
                <?php
                $img = !empty($p['primary_image']) ? $p['primary_image'] : 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=600&q=80';
                $badge = !empty($p['is_bespoke']) ? 'Made to measure' : (!empty($p['is_featured']) ? 'Bestseller' : 'New');
                ?>
                <div class="group flex flex-col gap-3">
                    <a href="/store/<?= htmlspecialchars($storeSlug) ?>/product/<?= htmlspecialchars($p['slug']) ?>" class="aspect-[3/4] rounded-2xl overflow-hidden relative shadow-sm block bg-black/5" style="border-radius: var(--rc); border: 1px solid var(--ln);">
                        <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                        
                        <!-- Badge Top Left -->
                        <span class="absolute top-2.5 left-2.5 text-[10.5px] font-semibold px-2.5 py-1 shadow-sm backdrop-blur-md" style="background: var(--sf); color: var(--ink); border-radius: var(--r);">
                            <?= htmlspecialchars($badge) ?>
                        </span>
                    </a>

                    <!-- Product Info -->
                    <div class="space-y-1">
                        <div class="flex items-start justify-between gap-2">
                            <a href="/store/<?= htmlspecialchars($storeSlug) ?>/product/<?= htmlspecialchars($p['slug']) ?>" class="font-bold text-[14.5px] leading-snug line-clamp-1 hover:underline" style="color: var(--ink);">
                                <?= htmlspecialchars($p['name']) ?>
                            </a>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-bold" style="color: var(--ink);">
                                ₦<?= number_format($p['price'], 2) ?>
                            </span>
                            <button type="button" onclick="addToCart({ id: <?= $p['id'] ?>, name: '<?= addslashes($p['name']) ?>', price: <?= (float)$p['price'] ?>, image: '<?= addslashes($img) ?>', is_bespoke: <?= !empty($p['is_bespoke']) ? 1 : 0 ?> }, 'M', '', 1)" class="text-xs font-semibold px-2.5 py-1 rounded transition-colors" style="background: var(--bg); color: var(--ac); border: 1px solid var(--ln);">
                                + Add
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- ================= MADE TO YOUR MEASUREMENTS (Value Proposition) ================= -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="rounded-3xl p-8 sm:p-12 md:p-16 grid grid-cols-1 md:grid-cols-2 gap-10 items-center shadow-xl" style="background: var(--ac); color: var(--aci); border-radius: var(--rc);">
        <div class="space-y-4">
            <h2 class="font-display text-3xl sm:text-4xl md:text-5xl leading-tight">
                Made to your measurements
            </h2>
            <p class="text-sm sm:text-base leading-relaxed opacity-90 max-w-md">
                Every bespoke piece can be sewn exactly to your silhouette. Provide your measurements once, and reuse them across every future collection order.
            </p>
        </div>

        <div class="grid grid-cols-3 gap-4 sm:gap-6 border-t md:border-t-0 md:border-l pt-6 md:pt-0 md:pl-10" style="border-color: rgba(255,255,255,0.2);">
            <div class="space-y-1.5">
                <span class="font-display text-2xl sm:text-3xl opacity-60">01</span>
                <div class="font-bold text-xs sm:text-sm">Pick a Style</div>
                <div class="text-[11px] opacity-80 leading-snug">Choose from the catalog or custom inspiration</div>
            </div>
            <div class="space-y-1.5">
                <span class="font-display text-2xl sm:text-3xl opacity-60">02</span>
                <div class="font-bold text-xs sm:text-sm">Add Sizes</div>
                <div class="text-[11px] opacity-80 leading-snug">Enter measurements or book a studio fitting</div>
            </div>
            <div class="space-y-1.5">
                <span class="font-display text-2xl sm:text-3xl opacity-60">03</span>
                <div class="font-bold text-xs sm:text-sm">We Sew & Deliver</div>
                <div class="text-[11px] opacity-80 leading-snug">Track cutting, sewing, and delivery live</div>
            </div>
        </div>
    </div>
</section>

<!-- ================= ATELIER TESTIMONIAL QUOTE ================= -->
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 text-center flex flex-col items-center gap-4">
    <p class="font-display text-2xl sm:text-3xl md:text-4xl leading-snug text-balance">
        “<?= htmlspecialchars($theme['quote']) ?>”
    </p>
    <span class="text-xs font-semibold tracking-wider uppercase" style="color: var(--mu);">
        — <?= htmlspecialchars($theme['quote_by']) ?>
    </span>
</section>
