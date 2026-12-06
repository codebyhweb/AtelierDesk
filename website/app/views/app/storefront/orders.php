<?php
$title = $title ?? 'Store Orders - Storefront - AtelierDesk';
$st = $settings ?? [];
$ords = $orders ?? [];
$status = $currentStatus ?? 'all';
?>

<div class="max-w-[1400px] mx-auto space-y-7">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl md:text-4xl text-ink leading-tight">Storefront Orders</h1>
            <p class="text-slate text-[14.5px] font-sans mt-1">
                Incoming online orders and bespoke tailoring requests from your public storefront.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="/store/<?= htmlspecialchars($st['slug'] ?? 'store') ?>" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full border border-paper-dark bg-white font-grotesk text-[13.5px] text-ink hover:border-iris transition-colors shadow-sm">
                <svg class="w-4 h-4 text-slate" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                View Live Store
            </a>
        </div>
    </div>

    <!-- Navigation Sub-tabs -->
    <div class="flex items-center gap-2 border-b border-paper-dark pb-2 overflow-x-auto hide-scrollbar">
        <a href="/app/storefront" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold text-slate hover:text-ink hover:bg-paper transition-colors">
            Overview
        </a>
        <a href="/app/storefront/products" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold text-slate hover:text-ink hover:bg-paper transition-colors">
            Products & Catalog
        </a>
        <a href="/app/storefront/orders" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold bg-ink text-white shadow-sm">
            Orders (<?= count($ords) ?>)
        </a>
        <a href="/app/storefront/settings" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold text-slate hover:text-ink hover:bg-paper transition-colors">
            Theme & Payment Settings
        </a>
    </div>

    <!-- Status Filters -->
    <div class="flex items-center gap-2 flex-wrap">
        <a href="?status=all" class="px-3.5 py-1.5 rounded-full text-[12.5px] font-grotesk font-semibold transition-colors <?= $status === 'all' ? 'bg-ink text-white' : 'bg-white border border-paper-dark text-slate hover:text-ink' ?>">
            All Orders
        </a>
        <a href="?status=pending" class="px-3.5 py-1.5 rounded-full text-[12.5px] font-grotesk font-semibold transition-colors <?= $status === 'pending' ? 'bg-amber-600 text-white' : 'bg-white border border-paper-dark text-slate hover:text-ink' ?>">
            Pending Confirmation
        </a>
        <a href="?status=confirmed" class="px-3.5 py-1.5 rounded-full text-[12.5px] font-grotesk font-semibold transition-colors <?= $status === 'confirmed' ? 'bg-emerald-600 text-white' : 'bg-white border border-paper-dark text-slate hover:text-ink' ?>">
            Confirmed
        </a>
        <a href="?status=processing" class="px-3.5 py-1.5 rounded-full text-[12.5px] font-grotesk font-semibold transition-colors <?= $status === 'processing' ? 'bg-blue-600 text-white' : 'bg-white border border-paper-dark text-slate hover:text-ink' ?>">
            In Production
        </a>
        <a href="?status=completed" class="px-3.5 py-1.5 rounded-full text-[12.5px] font-grotesk font-semibold transition-colors <?= $status === 'completed' ? 'bg-slate-800 text-white' : 'bg-white border border-paper-dark text-slate hover:text-ink' ?>">
            Completed / Delivered
        </a>
    </div>

    <!-- Orders Table (Desktop) & Cards (Mobile) -->
    <div class="bg-white border border-paper-dark rounded-3xl shadow-sm overflow-hidden">
        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left font-grotesk text-[13.5px]">
                <thead class="bg-paper/50 border-b border-paper-dark text-slate text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="py-4 px-6 font-semibold">Order</th>
                        <th class="py-4 px-4 font-semibold">Customer</th>
                        <th class="py-4 px-4 font-semibold">Items</th>
                        <th class="py-4 px-4 font-semibold">Payment</th>
                        <th class="py-4 px-4 font-semibold">Total</th>
                        <th class="py-4 px-4 font-semibold">Status</th>
                        <th class="py-4 px-6 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paper-dark/60 font-sans">
                    <?php if (empty($ords)): ?>
                        <tr>
                            <td colspan="7" class="py-16 text-center text-slate font-grotesk">
                                <p class="text-[14.5px]">No storefront orders found.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ords as $ord): 
                            $items = $ord['items'] ?? [];
                            $measurements = !empty($ord['custom_measurements']) ? json_decode($ord['custom_measurements'], true) : null;
                        ?>
                            <tr class="hover:bg-paper/20 transition-colors">
                                <td class="py-4 px-6 font-grotesk">
                                    <div class="font-bold text-ink">#<?= htmlspecialchars($ord['order_number']) ?></div>
                                    <div class="text-[11.5px] text-slate"><?= date('M d, Y h:i A', strtotime($ord['created_at'])) ?></div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="font-grotesk font-bold text-ink"><?= htmlspecialchars($ord['customer_name']) ?></div>
                                    <div class="text-[12px] text-slate"><?= htmlspecialchars($ord['customer_phone']) ?></div>
                                    <div class="text-[11.5px] text-slate truncate max-w-xs"><?= htmlspecialchars($ord['shipping_address']) ?></div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="space-y-1">
                                        <?php foreach ($items as $item): ?>
                                            <div class="text-[13px] text-ink flex items-center gap-1.5">
                                                <span class="font-bold"><?= $item['quantity'] ?>x</span>
                                                <span class="truncate max-w-[180px]"><?= htmlspecialchars($item['product_name']) ?></span>
                                                <?php if (!empty($item['selected_size'])): ?>
                                                    <span class="text-[11px] px-1.5 py-0.2 bg-paper rounded border border-paper-dark text-slate"><?= htmlspecialchars($item['selected_size']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                        <?php if (!empty($measurements)): ?>
                                            <span class="inline-block bg-purple-50 text-purple-700 text-[10.5px] font-grotesk font-semibold px-2 py-0.5 rounded-full mt-1">
                                                ★ Custom Measurements Attached
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10.5px] font-grotesk font-bold uppercase <?= $ord['payment_status'] === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' ?>">
                                            <?= htmlspecialchars($ord['payment_status']) ?>
                                        </span>
                                        <span class="text-[11px] text-slate capitalize font-grotesk"><?= htmlspecialchars(str_replace('_', ' ', $ord['payment_method'])) ?></span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 font-grotesk font-bold text-ink text-[15px]">
                                    ₦<?= number_format($ord['total_amount'], 2) ?>
                                </td>
                                <td class="py-4 px-4">
                                    <form method="POST" action="/app/storefront/orders/<?= $ord['uuid'] ?>/status">
                                        <select name="order_status" onchange="this.form.submit()" class="text-[12px] font-grotesk font-semibold px-2.5 py-1 rounded-lg border border-paper-dark bg-white focus:outline-none focus:border-iris">
                                            <option value="pending" <?= $ord['order_status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="confirmed" <?= $ord['order_status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                            <option value="processing" <?= $ord['order_status'] === 'processing' ? 'selected' : '' ?>>In Production</option>
                                            <option value="completed" <?= $ord['order_status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                                            <option value="cancelled" <?= $ord['order_status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="py-4 px-6 text-right font-grotesk">
                                    <?php if (!empty($ord['synced_order_id'])): ?>
                                        <span class="text-emerald-700 text-[12px] font-semibold bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">
                                            ✓ Synced to Atelier
                                        </span>
                                    <?php else: ?>
                                        <form method="POST" action="/app/storefront/orders/<?= $ord['uuid'] ?>/sync" class="inline">
                                            <button type="submit" class="bg-ink hover:bg-ink-light text-white text-[12px] font-semibold px-3.5 py-1.5 rounded-full transition-colors shadow-sm inline-flex items-center gap-1">
                                                <span>Convert to Order →</span>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile List View -->
        <div class="block md:hidden divide-y divide-paper-dark">
            <?php if (empty($ords)): ?>
                <div class="py-12 px-4 text-center text-slate font-grotesk text-[14px]">
                    No storefront orders found.
                </div>
            <?php else: ?>
                <?php foreach ($ords as $ord): 
                    $items = $ord['items'] ?? [];
                ?>
                    <div class="p-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-grotesk font-bold text-ink text-[15px]">#<?= htmlspecialchars($ord['order_number']) ?></span>
                            <span class="text-[11px] font-grotesk font-bold uppercase px-2 py-0.5 rounded-full <?= $ord['payment_status'] === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' ?>">
                                <?= htmlspecialchars($ord['payment_status']) ?>
                            </span>
                        </div>
                        <div>
                            <div class="font-grotesk font-bold text-ink text-[14px]"><?= htmlspecialchars($ord['customer_name']) ?></div>
                            <div class="text-[12px] text-slate"><?= htmlspecialchars($ord['customer_phone']) ?> &middot; <?= htmlspecialchars($ord['customer_email']) ?></div>
                            <div class="text-[12px] text-slate mt-0.5"><?= htmlspecialchars($ord['shipping_address']) ?></div>
                        </div>

                        <!-- Items list -->
                        <div class="bg-paper/40 p-2.5 rounded-xl text-[12.5px] text-ink space-y-1">
                            <?php foreach ($items as $item): ?>
                                <div class="flex justify-between">
                                    <span><?= $item['quantity'] ?>x <?= htmlspecialchars($item['product_name']) ?></span>
                                    <span class="font-grotesk font-semibold">₦<?= number_format($item['total'], 2) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-paper-dark/60">
                            <div>
                                <span class="text-[11px] text-slate uppercase block font-grotesk">Total</span>
                                <span class="font-grotesk font-bold text-ink text-[16px]">₦<?= number_format($ord['total_amount'], 2) ?></span>
                            </div>
                            <?php if (!empty($ord['synced_order_id'])): ?>
                                <span class="text-emerald-700 text-[11.5px] font-semibold bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                                    ✓ Atelier Order
                                </span>
                            <?php else: ?>
                                <form method="POST" action="/app/storefront/orders/<?= $ord['uuid'] ?>/sync">
                                    <button type="submit" class="bg-ink text-white text-[12px] font-semibold px-4 py-1.5 rounded-full shadow-sm">
                                        Sync to Atelier →
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
