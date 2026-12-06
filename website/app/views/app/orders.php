<?php
$o = $orders ?? [];
$active = $activeCount ?? 0;
$overdue = $overdueCount ?? 0;
?>
<div class="max-w-[1400px] mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-4">
        <div>
            <h1 class="font-serif text-3xl md:text-[38px] text-ink mb-2 leading-none">Orders</h1>
            <p class="text-slate text-[15px] font-grotesk"><?= $active ?> active &middot; <?= $overdue ?> overdue</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="/app/orders/create" class="bg-iris text-white text-[13px] font-semibold font-grotesk px-5 py-2.5 rounded-full hover:bg-iris-dark transition-colors shadow-sm">
                + New Order
            </a>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="flex gap-2 flex-wrap mb-2">
        <a href="?filter=all" class="font-grotesk text-[13px] px-4 py-2 rounded-full bg-ink text-white font-medium shadow-sm transition-colors cursor-pointer">All</a>
        <a href="?filter=sewing" class="font-grotesk text-[13px] px-4 py-2 rounded-full bg-white border border-paper-dark text-ink font-medium shadow-[0_2px_4px_rgb(0,0,0,0.02)] hover:border-iris transition-colors cursor-pointer">Sewing</a>
        <a href="?filter=ready" class="font-grotesk text-[13px] px-4 py-2 rounded-full bg-white border border-paper-dark text-ink font-medium shadow-[0_2px_4px_rgb(0,0,0,0.02)] hover:border-iris transition-colors cursor-pointer">Ready</a>
        <a href="?filter=overdue" class="font-grotesk text-[13px] px-4 py-2 rounded-full bg-white border border-paper-dark text-ink font-medium shadow-[0_2px_4px_rgb(0,0,0,0.02)] hover:border-iris transition-colors cursor-pointer">Overdue</a>
    </div>

    <!-- Table & Mobile List View -->
    <div class="bg-white border border-paper-dark rounded-2xl shadow-[0_2px_10px_rgb(0,0,0,0.02)] overflow-hidden">
        <!-- Desktop Table View -->
        <div class="hidden md:block overflow-x-auto sf-scroll">
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead>
                    <tr class="bg-paper/30 text-slate font-grotesk text-[11px] uppercase tracking-widest border-b border-paper-dark">
                        <th class="py-4 px-6 font-semibold w-24">Order</th>
                        <th class="py-4 px-3 font-semibold">Customer</th>
                        <th class="py-4 px-3 font-semibold">Item</th>
                        <th class="py-4 px-3 font-semibold w-28">Delivery</th>
                        <th class="py-4 px-3 font-semibold w-32">Priority</th>
                        <th class="py-4 px-3 font-semibold w-28">Status</th>
                        <th class="py-4 px-6 font-semibold text-right w-32">Amount</th>
                    </tr>
                </thead>
                <tbody class="font-sans text-[13.5px] text-ink">
                    <?php if (empty($o)): ?>
                        <tr><td colspan="7" class="py-16 text-center text-slate font-grotesk">No orders found in the database.</td></tr>
                    <?php else: ?>
                        <?php foreach ($o as $order): ?>
                            <?php
                                $status = strtolower($order['status'] ?? 'draft');
                                if ($order['is_overdue'] ?? false) {
                                    $status = 'overdue';
                                }
                                $styles = [
                                    'draft' => 'bg-gray-50 text-gray-600',
                                    'measurements taken' => 'bg-blue-50 text-blue-600',
                                    'fabric received' => 'bg-indigo-50 text-indigo-600',
                                    'cutting' => 'bg-purple-50 text-purple-600',
                                    'sewing' => 'bg-amber-50 text-amber-600',
                                    'first fitting' => 'bg-orange-50 text-orange-600',
                                    'alterations' => 'bg-rose-50 text-rose-600',
                                    'quality check' => 'bg-teal-50 text-teal-600',
                                    'ready for pickup' => 'bg-emerald-50 text-emerald-600',
                                    'delivered' => 'bg-green-100 text-green-700',
                                    'completed' => 'bg-slate-100 text-slate-600',
                                    'overdue' => 'bg-rose-50 text-rose-600'
                                ];
                                $style = $styles[$status] ?? $styles['draft'];
                                
                                $priorityColorClass = '';
                                if ($order['priority'] === 'High') {
                                    $priorityColorClass = 'bg-rose-600';
                                } elseif ($order['priority'] === 'Medium') {
                                    $priorityColorClass = 'bg-amber-500';
                                } else {
                                    $priorityColorClass = 'bg-emerald-600';
                                }
                            ?>
                            <tr class="border-b border-paper-dark/60 last:border-0 hover:bg-paper/30 transition-colors cursor-pointer group" onclick="window.location='/app/orders/<?= $order['uuid'] ?>'">
                                <td class="py-4 px-6 font-grotesk text-slate font-medium group-hover:text-iris transition-colors">#<?= htmlspecialchars($order['order_number'] ?? str_pad($order['id'], 4, '0', STR_PAD_LEFT)) ?></td>
                                <td class="py-4 px-3 font-bold text-ink-light group-hover:text-ink"><?= htmlspecialchars($order['customer_name'] ?? 'Unknown') ?></td>
                                <td class="py-4 px-3 text-slate"><?= htmlspecialchars(mb_strimwidth($order['description'] ?? 'Unnamed', 0, 30, '...')) ?></td>
                                <td class="py-4 px-3 font-medium <?= ($order['is_overdue'] ?? false) ? 'text-rose-600' : 'text-slate' ?>">
                                    <?= $order['due_date'] ? date('d M', strtotime($order['due_date'])) : 'TBD' ?>
                                </td>
                                <td class="py-4 px-3">
                                    <span class="inline-flex items-center gap-2 font-medium text-slate text-[13px]">
                                        <span class="w-2 h-2 rounded-full <?= $priorityColorClass ?>"></span>
                                        <?= htmlspecialchars($order['priority'] ?? 'Low') ?>
                                    </span>
                                </td>
                                <td class="py-4 px-3">
                                    <span class="inline-block px-2.5 py-1 rounded-[6px] text-[10.5px] font-grotesk font-bold uppercase tracking-widest <?= $style ?>">
                                        <?= $status ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right font-grotesk font-bold">₦<?= number_format($order['total_amount'] ?? 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile List View -->
        <div class="block md:hidden divide-y divide-paper-dark/60">
            <?php if (empty($o)): ?>
                <div class="py-12 px-4 text-center text-slate font-grotesk text-[14px]">No orders found in the database.</div>
            <?php else: ?>
                <?php foreach ($o as $order): ?>
                    <?php
                        $status = strtolower($order['status'] ?? 'draft');
                        if ($order['is_overdue'] ?? false) {
                            $status = 'overdue';
                        }
                        $styles = [
                            'draft' => 'bg-gray-50 text-gray-600',
                            'measurements taken' => 'bg-blue-50 text-blue-600',
                            'fabric received' => 'bg-indigo-50 text-indigo-600',
                            'cutting' => 'bg-purple-50 text-purple-600',
                            'sewing' => 'bg-amber-50 text-amber-600',
                            'first fitting' => 'bg-orange-50 text-orange-600',
                            'alterations' => 'bg-rose-50 text-rose-600',
                            'quality check' => 'bg-teal-50 text-teal-600',
                            'ready for pickup' => 'bg-emerald-50 text-emerald-600',
                            'delivered' => 'bg-green-100 text-green-700',
                            'completed' => 'bg-slate-100 text-slate-600',
                            'overdue' => 'bg-rose-50 text-rose-600'
                        ];
                        $style = $styles[$status] ?? $styles['draft'];
                        
                        $priorityColorClass = '';
                        if ($order['priority'] === 'High') {
                            $priorityColorClass = 'bg-rose-600';
                        } elseif ($order['priority'] === 'Medium') {
                            $priorityColorClass = 'bg-amber-500';
                        } else {
                            $priorityColorClass = 'bg-emerald-600';
                        }
                    ?>
                    <a href="/app/orders/<?= $order['uuid'] ?>" class="block p-4 hover:bg-paper/30 transition-colors">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-grotesk font-semibold text-slate text-[13px]">
                                #<?= htmlspecialchars($order['order_number'] ?? str_pad($order['id'], 4, '0', STR_PAD_LEFT)) ?>
                            </span>
                            <span class="inline-block px-2 py-0.5 rounded-[6px] text-[10px] font-grotesk font-bold uppercase tracking-wider <?= $style ?>">
                                <?= $status ?>
                            </span>
                        </div>
                        <div class="font-grotesk font-bold text-ink text-[16px] mb-1">
                            <?= htmlspecialchars($order['customer_name'] ?? 'Unknown Customer') ?>
                        </div>
                        <div class="text-[13px] text-slate mb-3">
                            <?= htmlspecialchars($order['description'] ?? 'No description') ?>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-paper-dark/40 text-[12.5px]">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center gap-1.5 <?= ($order['is_overdue'] ?? false) ? 'text-rose-600 font-semibold' : 'text-slate' ?>">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    <?= $order['due_date'] ? date('d M', strtotime($order['due_date'])) : 'TBD' ?>
                                </span>
                                <span class="inline-flex items-center gap-1.5 text-slate">
                                    <span class="w-2 h-2 rounded-full <?= $priorityColorClass ?>"></span>
                                    <?= htmlspecialchars($order['priority'] ?? 'Low') ?>
                                </span>
                            </div>
                            <span class="font-grotesk font-bold text-ink text-[15px]">
                                ₦<?= number_format($order['total_amount'] ?? 0) ?>
                            </span>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
