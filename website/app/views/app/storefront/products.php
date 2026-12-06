<?php
$title = $title ?? 'Products & Catalog - Storefront - AtelierDesk';
$cats = $categories ?? [];
$prods = $products ?? [];
$st = $settings ?? [];
?>

<div class="max-w-[1400px] mx-auto space-y-7">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl md:text-4xl text-ink leading-tight">Products & Catalog</h1>
            <p class="text-slate text-[14.5px] font-sans mt-1">
                Manage your ready-to-wear pieces, made-to-measure bespoke styles, and fabric showcases.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" onclick="openAddProductModal()" class="inline-flex items-center gap-2 bg-iris text-white px-5 py-2.5 rounded-full font-grotesk text-[13.5px] font-semibold hover:bg-iris-dark transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                + Add Product
            </button>
            <a href="/store/<?= htmlspecialchars($st['slug'] ?? 'store') ?>" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full border border-paper-dark bg-white font-grotesk text-[13.5px] text-ink hover:border-iris transition-colors">
                <svg class="w-4 h-4 text-slate" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                View Store
            </a>
        </div>
    </div>

    <!-- Navigation Sub-tabs -->
    <div class="flex items-center gap-2 border-b border-paper-dark pb-2 overflow-x-auto hide-scrollbar">
        <a href="/app/storefront" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold text-slate hover:text-ink hover:bg-paper transition-colors">
            Overview
        </a>
        <a href="/app/storefront/products" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold bg-ink text-white shadow-sm">
            Products & Catalog (<?= count($prods) ?>)
        </a>
        <a href="/app/storefront/orders" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold text-slate hover:text-ink hover:bg-paper transition-colors">
            Orders
        </a>
        <a href="/app/storefront/settings" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold text-slate hover:text-ink hover:bg-paper transition-colors">
            Theme & Payment Settings
        </a>
    </div>

    <!-- Search & Filters -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <div class="flex items-center gap-2 flex-wrap">
            <a href="/app/storefront/products" class="px-3.5 py-1.5 rounded-full text-[12.5px] font-grotesk font-semibold transition-colors <?= empty($currentFilter) ? 'bg-iris text-white' : 'bg-white border border-paper-dark text-slate hover:text-ink' ?>">
                All Items
            </a>
            <?php foreach ($cats as $cat): ?>
                <a href="?category=<?= urlencode($cat['slug']) ?>" class="px-3.5 py-1.5 rounded-full text-[12.5px] font-grotesk font-semibold transition-colors <?= ($currentFilter === $cat['slug']) ? 'bg-iris text-white' : 'bg-white border border-paper-dark text-slate hover:text-ink' ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <form method="GET" action="/app/storefront/products" class="relative max-w-xs">
            <?php if (!empty($currentFilter)): ?>
                <input type="hidden" name="category" value="<?= htmlspecialchars($currentFilter) ?>">
            <?php endif; ?>
            <input type="text" name="q" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Search product name..." class="w-full pl-9 pr-4 py-2 bg-white border border-paper-dark rounded-full text-[13px] text-ink placeholder-slate focus:outline-none focus:border-iris transition-colors shadow-sm">
            <svg class="w-4 h-4 text-slate absolute left-3 top-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        </form>
    </div>

    <!-- Products Table (Desktop) & Cards (Mobile) -->
    <div class="bg-white border border-paper-dark rounded-3xl shadow-sm overflow-hidden">
        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left font-grotesk text-[13.5px]">
                <thead class="bg-paper/50 border-b border-paper-dark text-slate text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-6 font-semibold">Product</th>
                        <th class="py-3.5 px-4 font-semibold">Type</th>
                        <th class="py-3.5 px-4 font-semibold">Category</th>
                        <th class="py-3.5 px-4 font-semibold">Sizes</th>
                        <th class="py-3.5 px-4 font-semibold">Stock</th>
                        <th class="py-3.5 px-4 font-semibold">Price</th>
                        <th class="py-3.5 px-4 font-semibold">Status</th>
                        <th class="py-3.5 px-6 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paper-dark/60">
                    <?php if (empty($prods)): ?>
                        <tr>
                            <td colspan="8" class="py-16 text-center text-slate">
                                <p class="text-[14.5px]">No products found.</p>
                                <button onclick="openAddProductModal()" class="mt-2 text-iris font-semibold hover:underline">+ Add your first product</button>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($prods as $p): 
                            $images = json_decode($p['images'] ?? '[]', true) ?: [];
                            $img = !empty($images[0]) ? $images[0] : 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400&q=80';
                            $sizes = json_decode($p['sizes'] ?? '[]', true) ?: [];
                        ?>
                            <tr class="hover:bg-paper/30 transition-colors">
                                <td class="py-3.5 px-6">
                                    <div class="flex items-center gap-3">
                                        <img src="<?= htmlspecialchars($img) ?>" alt="" class="w-11 h-13 object-cover rounded-xl border border-paper-dark bg-paper shrink-0">
                                        <div class="min-w-0">
                                            <div class="font-bold text-ink text-[14px] truncate"><?= htmlspecialchars($p['name']) ?></div>
                                            <div class="text-[12px] text-slate truncate max-w-xs"><?= htmlspecialchars(mb_strimwidth($p['description'] ?? '', 0, 45, '...')) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <?php if (!empty($p['is_bespoke'])): ?>
                                        <span class="inline-block bg-purple-50 text-purple-700 border border-purple-200 px-2.5 py-0.5 rounded-full text-[10.5px] font-bold uppercase">
                                            Bespoke
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-block bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-0.5 rounded-full text-[10.5px] font-bold uppercase">
                                            Ready to Wear
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3.5 px-4 text-slate">
                                    <?= htmlspecialchars($p['category_name'] ?? 'General') ?>
                                </td>
                                <td class="py-3.5 px-4 text-slate text-[12px]">
                                    <?= !empty($sizes) ? htmlspecialchars(implode(', ', $sizes)) : 'Custom' ?>
                                </td>
                                <td class="py-3.5 px-4">
                                    <?php if ($p['stock_quantity'] < 0): ?>
                                        <span class="text-slate italic text-[12.5px]">Made to order</span>
                                    <?php elseif ($p['stock_quantity'] == 0): ?>
                                        <span class="text-rose-600 font-semibold text-[12px] bg-rose-50 px-2 py-0.5 rounded">Sold out</span>
                                    <?php else: ?>
                                        <span class="font-semibold text-ink"><?= $p['stock_quantity'] ?> units</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-ink text-[14px]">₦<?= number_format($p['price'], 2) ?></div>
                                    <?php if (!empty($p['compare_at_price']) && $p['compare_at_price'] > $p['price']): ?>
                                        <div class="text-[11px] text-slate line-through">₦<?= number_format($p['compare_at_price'], 2) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10.5px] font-bold uppercase <?= $p['status'] === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' ?>">
                                        <?= htmlspecialchars($p['status']) ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="/store/<?= htmlspecialchars($st['slug'] ?? 'store') ?>/product/<?= htmlspecialchars($p['slug']) ?>" target="_blank" class="p-1.5 text-slate hover:text-ink rounded-lg hover:bg-paper transition-colors" title="View product in store">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                                        </a>
                                        <form method="POST" action="/app/storefront/products/<?= $p['uuid'] ?>/delete" onsubmit="return confirm('Delete this product?');" class="inline">
                                            <button type="submit" class="p-1.5 text-rose-500 hover:text-rose-700 rounded-lg hover:bg-rose-50 transition-colors" title="Delete">
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"></path><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile List View -->
        <div class="block md:hidden divide-y divide-paper-dark">
            <?php if (empty($prods)): ?>
                <div class="py-12 px-4 text-center text-slate">
                    <p class="font-grotesk text-[14px]">No products found.</p>
                    <button onclick="openAddProductModal()" class="mt-2 text-iris font-semibold text-[13px]">+ Add first product</button>
                </div>
            <?php else: ?>
                <?php foreach ($prods as $p): 
                    $images = json_decode($p['images'] ?? '[]', true) ?: [];
                    $img = !empty($images[0]) ? $images[0] : 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400&q=80';
                ?>
                    <div class="p-4 space-y-3">
                        <div class="flex items-start gap-3">
                            <img src="<?= htmlspecialchars($img) ?>" alt="" class="w-16 h-20 object-cover rounded-xl border border-paper-dark bg-paper shrink-0">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-1 mb-1">
                                    <span class="text-[11px] font-bold uppercase px-2 py-0.5 rounded-full <?= !empty($p['is_bespoke']) ? 'bg-purple-50 text-purple-700' : 'bg-blue-50 text-blue-700' ?>">
                                        <?= !empty($p['is_bespoke']) ? 'Bespoke' : 'Ready to Wear' ?>
                                    </span>
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full <?= $p['status'] === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' ?>">
                                        <?= htmlspecialchars($p['status']) ?>
                                    </span>
                                </div>
                                <h3 class="font-grotesk font-bold text-ink text-[15px] truncate"><?= htmlspecialchars($p['name']) ?></h3>
                                <div class="text-[12px] text-slate mt-0.5"><?= htmlspecialchars($p['category_name'] ?? 'General') ?></div>
                                <div class="font-grotesk font-bold text-ink text-[16px] mt-2">
                                    ₦<?= number_format($p['price'], 2) ?>
                                    <?php if (!empty($p['compare_at_price'])): ?>
                                        <span class="text-[11.5px] text-slate font-normal line-through ml-1">₦<?= number_format($p['compare_at_price'], 2) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-paper-dark/60 text-[12px]">
                            <a href="/store/<?= htmlspecialchars($st['slug'] ?? 'store') ?>/product/<?= htmlspecialchars($p['slug']) ?>" target="_blank" class="text-iris font-semibold hover:underline">
                                View in Store →
                            </a>
                            <form method="POST" action="/app/storefront/products/<?= $p['uuid'] ?>/delete" onsubmit="return confirm('Delete this product?');" class="inline">
                                <button type="submit" class="text-rose-500 font-semibold hover:text-rose-700">Delete</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add Product Modal -->
<div id="addProductModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl w-full max-w-2xl shadow-2xl border border-paper-dark my-8 overflow-hidden">
        <div class="px-6 py-5 border-b border-paper-dark flex items-center justify-between bg-paper/30">
            <div>
                <h3 class="font-serif text-2xl text-ink">Add New Product</h3>
                <p class="text-slate text-[13px] font-sans">Publish a ready-to-wear piece or bespoke design to your storefront.</p>
            </div>
            <button onclick="closeAddProductModal()" class="p-2 text-slate hover:text-ink rounded-lg focus:outline-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form method="POST" action="/app/storefront/products/create" enctype="multipart/form-data" class="p-6 md:p-8 space-y-5">
            <div>
                <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Product Title *</label>
                <input type="text" name="name" required placeholder="e.g. Silk Organza Corset Dress" class="w-full px-4 py-2.5 rounded-xl border border-paper-dark text-[14px] text-ink focus:outline-none focus:border-iris transition-colors">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Price (₦) *</label>
                    <input type="number" step="0.01" name="price" required placeholder="75000" class="w-full px-4 py-2.5 rounded-xl border border-paper-dark text-[14px] text-ink focus:outline-none focus:border-iris transition-colors font-grotesk">
                </div>
                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Compare at Price (₦)</label>
                    <input type="number" step="0.01" name="compare_at_price" placeholder="Optional slash price e.g. 95000" class="w-full px-4 py-2.5 rounded-xl border border-paper-dark text-[14px] text-ink focus:outline-none focus:border-iris transition-colors font-grotesk">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Category</label>
                    <select name="category_id" class="w-full px-4 py-2.5 rounded-xl border border-paper-dark text-[14px] text-ink bg-white focus:outline-none focus:border-iris transition-colors">
                        <option value="">Select category...</option>
                        <?php foreach ($cats as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Stock Quantity</label>
                    <input type="number" name="stock_quantity" value="-1" class="w-full px-4 py-2.5 rounded-xl border border-paper-dark text-[14px] text-ink focus:outline-none focus:border-iris transition-colors font-grotesk">
                    <span class="text-[11px] text-slate mt-1 block">Set -1 for unlimited / Made-to-order garments.</span>
                </div>
            </div>

            <div>
                <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Garment Type & Tailoring</label>
                <div class="flex items-center gap-3 p-3.5 rounded-xl border border-paper-dark bg-paper/30">
                    <input type="checkbox" id="is_bespoke_check" name="is_bespoke" value="1" class="w-4 h-4 text-iris rounded border-slate/30 focus:ring-iris">
                    <label for="is_bespoke_check" class="text-[13.5px] text-ink font-sans cursor-pointer">
                        <span class="font-semibold block font-grotesk">Allow Custom Bespoke Measurements</span>
                        <span class="text-[12px] text-slate">When checked, customers can submit their bust, waist, hips, and height measurements during checkout.</span>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Available Sizes (comma-separated)</label>
                    <input type="text" name="sizes" value="XS, S, M, L, XL, Custom" class="w-full px-4 py-2.5 rounded-xl border border-paper-dark text-[13.5px] text-ink focus:outline-none focus:border-iris transition-colors font-grotesk">
                </div>
                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Available Colors</label>
                    <input type="text" name="colors" placeholder="e.g. Emerald, Terracotta, Ivory, Black" class="w-full px-4 py-2.5 rounded-xl border border-paper-dark text-[13.5px] text-ink focus:outline-none focus:border-iris transition-colors font-grotesk">
                </div>
            </div>

            <div>
                <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Description & Fit</label>
                <textarea name="description" rows="3" placeholder="Describe the silhouette, fabric composition, lining, and care instructions..." class="w-full px-4 py-2.5 rounded-xl border border-paper-dark text-[13.5px] text-ink focus:outline-none focus:border-iris transition-colors"></textarea>
            </div>

            <div class="space-y-2">
                <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider">Product Photos</label>
                <div class="flex items-center gap-4">
                    <input type="file" name="image" accept="image/*" class="text-[13px] text-slate file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[12px] file:font-semibold file:bg-paper file:text-ink hover:file:bg-paper-dark">
                </div>
                <div>
                    <span class="text-[11.5px] text-slate block mb-1">Or paste image URLs (one per line):</span>
                    <textarea name="image_urls" rows="2" placeholder="https://images.unsplash.com/photo-..." class="w-full px-4 py-2 rounded-xl border border-paper-dark text-[12.5px] text-ink font-mono focus:outline-none focus:border-iris"></textarea>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" id="is_featured_check" name="is_featured" value="1" checked class="w-4 h-4 text-iris rounded">
                <label for="is_featured_check" class="text-[13px] font-grotesk font-semibold text-ink cursor-pointer">Feature on storefront homepage</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-paper-dark">
                <button type="button" onclick="closeAddProductModal()" class="px-5 py-2.5 rounded-full border border-paper-dark text-[13.5px] font-grotesk font-semibold text-slate hover:text-ink">Cancel</button>
                <button type="submit" class="bg-iris text-white px-6 py-2.5 rounded-full text-[13.5px] font-grotesk font-semibold hover:bg-iris-dark shadow-sm">Save & Publish</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddProductModal() {
    document.getElementById('addProductModal').classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}
function closeAddProductModal() {
    document.getElementById('addProductModal').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}
</script>
