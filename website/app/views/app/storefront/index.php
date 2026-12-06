<?php
$title = $title ?? 'Storefront - AtelierDesk';
$st = $settings ?? [];
$slug = $st['slug'] ?? 'my-store';
$storeUrl = '/store/' . htmlspecialchars($slug);
$isActive = !empty($st['is_active']);
?>

<div class="max-w-[1400px] mx-auto space-y-7">
    <!-- Storefront Header / Banner -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white border border-paper-dark p-6 md:p-8 rounded-3xl shadow-sm">
        <div class="space-y-1.5">
            <div class="flex items-center gap-3">
                <h1 class="font-serif text-3xl md:text-4xl text-ink leading-tight">Storefront</h1>
                <?php if ($isActive): ?>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-grotesk font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Live Online
                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-grotesk font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                        <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                        Store Offline
                    </span>
                <?php endif; ?>
            </div>
            <p class="text-slate text-[14.5px] font-sans">
                Manage your public online atelier, catalog, bespoke bookings, and online customer orders.
            </p>
        </div>

        <div class="flex items-center gap-3 flex-wrap">
            <a href="<?= $storeUrl ?>" target="_blank" class="inline-flex items-center gap-2 bg-iris text-white px-5 py-2.5 rounded-full font-grotesk text-[13.5px] font-semibold hover:bg-iris-dark transition-all shadow-sm">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                View Live Store
            </a>
            <button onclick="navigator.clipboard.writeText(window.location.origin + '<?= $storeUrl ?>'); alert('Storefront link copied to clipboard!');" class="p-2.5 rounded-full border border-paper-dark bg-paper/60 hover:bg-paper text-slate hover:text-ink transition-colors" title="Copy Store Link">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
            </button>
            <a href="/app/storefront/settings" class="inline-flex items-center gap-2 bg-white border border-paper-dark text-ink px-4 py-2.5 rounded-full font-grotesk text-[13.5px] font-semibold hover:border-iris transition-colors shadow-sm">
                <svg class="w-4 h-4 text-slate" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                Store Settings
            </a>
        </div>
    </div>

    <!-- Navigation Sub-tabs -->
    <div class="flex items-center gap-2 border-b border-paper-dark pb-2 overflow-x-auto hide-scrollbar">
        <a href="/app/storefront" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold bg-ink text-white shadow-sm">
            Overview
        </a>
        <a href="/app/storefront/products" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold text-slate hover:text-ink hover:bg-paper transition-colors">
            Products & Catalog (<?= $productCount ?>)
        </a>
        <a href="/app/storefront/orders" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold text-slate hover:text-ink hover:bg-paper transition-colors flex items-center gap-2">
            Orders (<?= $orderCount ?>)
            <?php if ($pendingOrderCount > 0): ?>
                <span class="w-5 h-5 rounded-full bg-rose-500 text-white text-[11px] font-bold flex items-center justify-center">
                    <?= $pendingOrderCount ?>
                </span>
            <?php endif; ?>
        </a>
        <a href="/app/storefront/settings" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold text-slate hover:text-ink hover:bg-paper transition-colors">
            Theme & Payment Settings
        </a>
    </div>

    <!-- Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5">
        <div class="bg-white border border-paper-dark rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between text-slate text-[13px] font-grotesk font-semibold mb-3">
                <span>ONLINE SALES</span>
                <span class="p-2 rounded-xl bg-emerald-50 text-emerald-700">₦</span>
            </div>
            <div class="text-2xl font-serif text-ink mb-1">₦<?= number_format($totalRevenue, 2) ?></div>
            <div class="text-[12px] text-slate font-sans">Settled customer payments</div>
        </div>

        <div class="bg-white border border-paper-dark rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between text-slate text-[13px] font-grotesk font-semibold mb-3">
                <span>STORE ORDERS</span>
                <svg class="w-4 h-4 text-iris" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line></svg>
            </div>
            <div class="text-2xl font-serif text-ink mb-1"><?= $orderCount ?></div>
            <div class="text-[12px] text-slate font-sans"><?= $pendingOrderCount ?> pending action</div>
        </div>

        <div class="bg-white border border-paper-dark rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between text-slate text-[13px] font-grotesk font-semibold mb-3">
                <span>CATALOG ITEMS</span>
                <svg class="w-4 h-4 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            </div>
            <div class="text-2xl font-serif text-ink mb-1"><?= $productCount ?></div>
            <div class="text-[12px] text-slate font-sans">Ready-to-wear & Bespoke</div>
        </div>

        <div class="bg-white border border-paper-dark rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between text-slate text-[13px] font-grotesk font-semibold mb-3">
                <span>ACTIVE THEME</span>
                <span class="w-2.5 h-2.5 rounded-full" style="background-color: <?= htmlspecialchars($st['primary_color'] ?? '#0E7A66') ?>"></span>
            </div>
            <div class="text-lg font-serif text-ink capitalize mb-1">
                <?= htmlspecialchars(str_replace('_', ' ', $st['template'] ?? 'Luxury Atelier')) ?>
            </div>
            <div class="text-[12px] text-slate font-sans">
                <a href="/app/storefront/settings" class="text-iris hover:underline font-semibold">Change theme →</a>
            </div>
        </div>
    </div>

    <!-- Two Column: Recent Store Orders & Featured Products -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Store Orders -->
        <div class="bg-white border border-paper-dark rounded-3xl p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-5 pb-3 border-b border-paper-dark">
                    <h3 class="font-serif text-xl text-ink">Recent Storefront Orders</h3>
                    <a href="/app/storefront/orders" class="text-iris hover:underline text-[13px] font-grotesk font-semibold">View all orders →</a>
                </div>

                <?php if (empty($recentOrders)): ?>
                    <div class="py-12 text-center text-slate">
                        <svg class="w-10 h-10 mx-auto text-slate/40 mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line></svg>
                        <p class="font-grotesk text-[14px]">No storefront orders received yet.</p>
                        <p class="text-[12.5px] text-slate/70 mt-1">Share your store link with customers to start receiving orders.</p>
                    </div>
                <?php else: ?>
                    <div class="divide-y divide-paper-dark">
                        <?php foreach ($recentOrders as $ord): ?>
                            <div class="py-3.5 flex items-center justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-grotesk font-bold text-ink text-[14px]">#<?= htmlspecialchars($ord['order_number']) ?></span>
                                        <span class="text-[11px] px-2 py-0.5 rounded-full font-grotesk font-semibold uppercase 
                                            <?= $ord['order_status'] === 'confirmed' ? 'bg-emerald-50 text-emerald-700' : ($ord['order_status'] === 'pending' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-700') ?>">
                                            <?= htmlspecialchars($ord['order_status']) ?>
                                        </span>
                                    </div>
                                    <div class="text-[13px] text-slate mt-0.5">
                                        <?= htmlspecialchars($ord['customer_name']) ?> &middot; <?= date('M d, g:i A', strtotime($ord['created_at'])) ?>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-grotesk font-bold text-ink text-[15px]">₦<?= number_format($ord['total_amount'], 2) ?></div>
                                    <div class="text-[11.5px] text-slate capitalize"><?= htmlspecialchars(str_replace('_', ' ', $ord['payment_method'])) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="pt-4 border-t border-paper-dark mt-4">
                <a href="/app/storefront/orders" class="block text-center py-2 text-iris font-grotesk font-semibold text-[13px] hover:bg-paper/40 rounded-xl transition-colors">
                    Manage All Online Orders
                </a>
            </div>
        </div>

        <!-- Featured Catalog Spotlight -->
        <div class="bg-white border border-paper-dark rounded-3xl p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-5 pb-3 border-b border-paper-dark">
                    <h3 class="font-serif text-xl text-ink">Catalog Spotlight</h3>
                    <a href="/app/storefront/products" class="text-iris hover:underline text-[13px] font-grotesk font-semibold">Manage catalog →</a>
                </div>

                <?php if (empty($topProducts)): ?>
                    <div class="py-12 text-center text-slate">
                        <p class="font-grotesk text-[14px]">Your storefront has no products published yet.</p>
                        <a href="/app/storefront/products" class="inline-block mt-3 bg-ink text-white px-5 py-2 rounded-full font-grotesk text-[13px] font-semibold hover:bg-ink-light transition-colors">
                            + Add First Product
                        </a>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <?php foreach ($topProducts as $prod): 
                            $images = json_decode($prod['images'] ?? '[]', true) ?: [];
                            $img = !empty($images[0]) ? $images[0] : 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400&q=80';
                        ?>
                            <div class="group border border-paper-dark rounded-2xl overflow-hidden hover:border-iris transition-all bg-paper/20">
                                <div class="aspect-[4/5] bg-paper-dark/30 overflow-hidden relative">
                                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($prod['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    <?php if (!empty($prod['is_bespoke'])): ?>
                                        <span class="absolute top-2 left-2 bg-black/70 backdrop-blur-sm text-white text-[10px] font-grotesk uppercase px-2 py-0.5 rounded-full font-semibold">
                                            Bespoke
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="p-3">
                                    <div class="font-grotesk font-semibold text-[13.5px] text-ink truncate mb-0.5"><?= htmlspecialchars($prod['name']) ?></div>
                                    <div class="font-grotesk font-bold text-ink text-[14px]">₦<?= number_format($prod['price'], 2) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="pt-4 border-t border-paper-dark mt-4">
                <a href="/app/storefront/products" class="block text-center py-2 text-iris font-grotesk font-semibold text-[13px] hover:bg-paper/40 rounded-xl transition-colors">
                    + Add or Edit Products
                </a>
            </div>
        </div>
    </div>
</div>
