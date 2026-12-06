<?php
$userObj = \core\Application::$app->user;
$firstName = $userObj->first_name ?? '';
$studioName = $studio['name'] ?? 'Owner';
$userName = ($userObj && trim($firstName) !== '') ? trim($firstName) : $studioName;

$m = $metrics ?? [
    'revenue_current' => 0, 'revenue_growth' => 0, 
    'today_orders' => 0, 'pending_deliveries' => 0, 
    'completed_orders' => 0, 'total_customers' => 0, 
    'outstanding_balance' => 0, 'orders_overdue' => 0
];
$ro = $recentOrders ?? [];
$rp = $recentPayments ?? [];
$ts = $todaySchedule ?? [];
?>

<div class="max-w-[1400px] mx-auto space-y-8">
    
    <!-- Header & Quick Actions -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
        <div>
            <h1 class="font-serif text-3xl md:text-[38px] text-ink mb-2 leading-none">Good morning, <?= htmlspecialchars($userName) ?> ☀️</h1>
            <p class="text-slate text-sm font-grotesk">Here's what's happening with your business today.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <button onclick="alert('Feature coming soon')" class="bg-white text-ink border border-paper-dark text-[13px] font-semibold font-grotesk px-4 py-2.5 rounded-[10px] hover:border-iris transition-colors shadow-sm">
                Record Payment
            </button>
            <button onclick="alert('Feature coming soon')" class="bg-white text-ink border border-paper-dark text-[13px] font-semibold font-grotesk px-4 py-2.5 rounded-[10px] hover:border-iris transition-colors shadow-sm">
                + New Customer
            </button>
            <button onclick="alert('Feature coming soon')" class="bg-iris text-white text-[13px] font-semibold font-grotesk px-4 py-2.5 rounded-[10px] hover:bg-iris-dark transition-colors shadow-sm">
                + New Order
            </button>
        </div>
    </div>

    <!-- Core Metrics Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5">
        <!-- Revenue -->
        <div class="bg-white border border-paper-dark rounded-2xl p-5 md:p-6 shadow-[0_2px_10px_rgb(0,0,0,0.02)]">
            <div class="text-xs text-slate font-grotesk mb-2 tracking-wide uppercase">Revenue This Month</div>
            <div class="text-2xl md:text-[32px] font-bold font-grotesk text-ink leading-none">₦<?= number_format($m['revenue_current']) ?></div>
            <div class="text-[11px] mt-3 font-grotesk font-semibold <?= $m['revenue_growth'] >= 0 ? 'text-emerald-600' : 'text-rose-600' ?>">
                <?= $m['revenue_growth'] >= 0 ? '▲' : '▼' ?> <?= abs($m['revenue_growth']) ?>% vs last month
            </div>
        </div>
        <!-- Outstanding -->
        <div class="bg-white border border-paper-dark rounded-2xl p-5 md:p-6 shadow-[0_2px_10px_rgb(0,0,0,0.02)]">
            <div class="text-xs text-slate font-grotesk mb-2 tracking-wide uppercase">Outstanding Payments</div>
            <div class="text-2xl md:text-[32px] font-bold font-grotesk text-terracotta leading-none">₦<?= number_format($m['outstanding_balance']) ?></div>
            <div class="text-[11px] text-slate mt-3 font-grotesk font-medium">Total pending collection</div>
        </div>
        <!-- Customers -->
        <div class="bg-white border border-paper-dark rounded-2xl p-5 md:p-6 shadow-[0_2px_10px_rgb(0,0,0,0.02)]">
            <div class="text-xs text-slate font-grotesk mb-2 tracking-wide uppercase">Total Customers</div>
            <div class="text-2xl md:text-[32px] font-bold font-grotesk text-ink leading-none"><?= number_format($m['total_customers']) ?></div>
            <div class="text-[11px] text-slate mt-3 font-grotesk font-medium">Registered profiles</div>
        </div>
        <!-- Completed Orders -->
        <div class="bg-white border border-paper-dark rounded-2xl p-5 md:p-6 shadow-[0_2px_10px_rgb(0,0,0,0.02)]">
            <div class="text-xs text-slate font-grotesk mb-2 tracking-wide uppercase">Completed Orders</div>
            <div class="text-2xl md:text-[32px] font-bold font-grotesk text-ink leading-none"><?= number_format($m['completed_orders']) ?></div>
            <div class="text-[11px] text-slate mt-3 font-grotesk font-medium">All-time</div>
        </div>
    </div>

    <!-- Secondary Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5">
        <div class="bg-iris text-white rounded-2xl p-6 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[13px] font-grotesk font-medium opacity-90 mb-1">Today's Orders</div>
                <div class="text-[36px] font-bold font-grotesk leading-none"><?= $m['today_orders'] ?></div>
            </div>
            <div class="w-14 h-14 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                <svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            </div>
        </div>
        <div class="bg-ink text-white rounded-2xl p-6 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-[13px] font-grotesk font-medium opacity-90 mb-1">Pending Deliveries</div>
                <div class="flex items-end gap-3">
                    <div class="text-[36px] font-bold font-grotesk leading-none"><?= $m['pending_deliveries'] ?></div>
                    <?php if ($m['orders_overdue'] > 0): ?>
                        <div class="text-xs bg-rose-500/20 text-rose-300 px-2 py-1 rounded mb-1 font-grotesk font-semibold"><?= $m['orders_overdue'] ?> overdue</div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="w-14 h-14 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                <svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
            </div>
        </div>
    </div>

    <!-- Main Content Split -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">
        
        <!-- Left Column: Tables -->
        <div class="lg:col-span-2 space-y-6 md:space-y-8">
            
            <!-- Recent Orders -->
            <div class="bg-white border border-paper-dark rounded-2xl p-5 md:p-7 shadow-[0_2px_10px_rgb(0,0,0,0.02)]">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-grotesk font-semibold text-ink text-[17px]">Recent Orders</h3>
                    <a href="/app/orders" class="text-[13px] font-grotesk font-semibold text-iris hover:underline">View all →</a>
                </div>
                
                <!-- Desktop Table View -->
                <div class="hidden md:block overflow-x-auto sf-scroll pb-2">
                    <table class="w-full text-left border-collapse min-w-[500px]">
                        <thead>
                            <tr class="text-[11px] text-slate font-grotesk uppercase tracking-wider border-b border-paper-dark">
                                <th class="pb-3 font-semibold w-1/3">Customer</th>
                                <th class="pb-3 font-semibold">Item</th>
                                <th class="pb-3 font-semibold text-center">Status</th>
                                <th class="pb-3 font-semibold text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="text-[13.5px] font-sans text-ink">
                            <?php if (empty($ro)): ?>
                                <tr><td colspan="4" class="py-10 text-center text-slate">No recent orders found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($ro as $order): ?>
                                    <?php
                                        $status = strtolower($order['status'] ?? 'pending');
                                        if ($order['due_date'] < date('Y-m-d') && !in_array($status, ['completed', 'delivered'])) {
                                            $status = 'overdue';
                                        }
                                        $styles = [
                                            'pending' => 'bg-amber-50 text-amber-600 border-amber-200',
                                            'sewing' => 'bg-blue-50 text-blue-600 border-blue-200',
                                            'ready' => 'bg-emerald-50 text-emerald-600 border-emerald-200',
                                            'completed' => 'bg-gray-100 text-gray-600 border-gray-200',
                                            'delivered' => 'bg-gray-100 text-gray-600 border-gray-200',
                                            'overdue' => 'bg-rose-50 text-rose-600 border-rose-200'
                                        ];
                                        $style = $styles[$status] ?? $styles['pending'];
                                    ?>
                                    <tr class="border-b border-paper-dark/60 last:border-0 hover:bg-paper/30 transition-colors">
                                        <td class="py-4 font-semibold text-ink-light"><?= htmlspecialchars($order['customer_name'] ?? 'Unknown') ?></td>
                                        <td class="py-4 text-slate"><?= htmlspecialchars(mb_strimwidth($order['description'] ?? 'Unnamed', 0, 30, '...')) ?></td>
                                        <td class="py-4 text-center">
                                            <span class="inline-block px-2.5 py-1 rounded-[6px] border text-[10px] font-grotesk font-bold uppercase tracking-widest <?= $style ?>">
                                                <?= $status ?>
                                            </span>
                                        </td>
                                        <td class="py-4 text-right font-grotesk font-bold">₦<?= number_format($order['total_amount'] ?? 0) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile List View -->
                <div class="block md:hidden divide-y divide-paper-dark/60">
                    <?php if (empty($ro)): ?>
                        <div class="py-8 text-center text-slate text-[13px]">No recent orders found.</div>
                    <?php else: ?>
                        <?php foreach ($ro as $order): ?>
                            <?php
                                $status = strtolower($order['status'] ?? 'pending');
                                if ($order['due_date'] < date('Y-m-d') && !in_array($status, ['completed', 'delivered'])) {
                                    $status = 'overdue';
                                }
                                $styles = [
                                    'pending' => 'bg-amber-50 text-amber-600 border-amber-200',
                                    'sewing' => 'bg-blue-50 text-blue-600 border-blue-200',
                                    'ready' => 'bg-emerald-50 text-emerald-600 border-emerald-200',
                                    'completed' => 'bg-gray-100 text-gray-600 border-gray-200',
                                    'delivered' => 'bg-gray-100 text-gray-600 border-gray-200',
                                    'overdue' => 'bg-rose-50 text-rose-600 border-rose-200'
                                ];
                                $style = $styles[$status] ?? $styles['pending'];
                            ?>
                            <div class="py-3.5 first:pt-0 last:pb-0">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="font-grotesk font-semibold text-ink text-[14px]"><?= htmlspecialchars($order['customer_name'] ?? 'Unknown') ?></span>
                                    <span class="inline-block px-2 py-0.5 rounded-[5px] border text-[9.5px] font-grotesk font-bold uppercase tracking-wider <?= $style ?>">
                                        <?= $status ?>
                                    </span>
                                </div>
                                <div class="flex items-center justify-between text-[13px]">
                                    <span class="text-slate text-[12.5px] truncate max-w-[180px]"><?= htmlspecialchars($order['description'] ?? 'Unnamed') ?></span>
                                    <span class="font-grotesk font-bold text-ink">₦<?= number_format($order['total_amount'] ?? 0) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Payments -->
            <div class="bg-white border border-paper-dark rounded-2xl p-5 md:p-7 shadow-[0_2px_10px_rgb(0,0,0,0.02)]">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-grotesk font-semibold text-ink text-[17px]">Recent Payments</h3>
                    <button onclick="alert('Payments page coming soon')" class="text-[13px] font-grotesk font-semibold text-iris hover:underline bg-transparent border-none cursor-pointer p-0">View all →</button>
                </div>
                
                <!-- Desktop Table View -->
                <div class="hidden md:block overflow-x-auto sf-scroll pb-2">
                    <table class="w-full text-left border-collapse min-w-[500px]">
                        <thead>
                            <tr class="text-[11px] text-slate font-grotesk uppercase tracking-wider border-b border-paper-dark">
                                <th class="pb-3 font-semibold">Date</th>
                                <th class="pb-3 font-semibold">Customer</th>
                                <th class="pb-3 font-semibold">Order</th>
                                <th class="pb-3 font-semibold">Method</th>
                                <th class="pb-3 font-semibold text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="text-[13.5px] font-sans text-ink">
                            <?php if (empty($rp)): ?>
                                <tr><td colspan="5" class="py-10 text-center text-slate">No recent payments found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($rp as $pay): ?>
                                    <tr class="border-b border-paper-dark/60 last:border-0 hover:bg-paper/30 transition-colors">
                                        <td class="py-4 text-slate"><?= date('M j', strtotime($pay['created_at'])) ?></td>
                                        <td class="py-4 font-semibold text-ink-light"><?= htmlspecialchars($pay['customer_name'] ?? 'Unknown') ?></td>
                                        <td class="py-4 text-slate"><?= htmlspecialchars(mb_strimwidth($pay['order_desc'] ?? 'Order', 0, 20, '...')) ?></td>
                                        <td class="py-4">
                                            <span class="inline-block px-2 py-0.5 bg-paper border border-paper-dark rounded text-[10px] font-grotesk font-bold text-slate uppercase tracking-wider">
                                                <?= htmlspecialchars($pay['payment_method'] ?? 'cash') ?>
                                            </span>
                                        </td>
                                        <td class="py-4 text-right font-grotesk font-bold text-emerald-600">+₦<?= number_format($pay['amount'] ?? 0) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile List View -->
                <div class="block md:hidden divide-y divide-paper-dark/60">
                    <?php if (empty($rp)): ?>
                        <div class="py-8 text-center text-slate text-[13px]">No recent payments found.</div>
                    <?php else: ?>
                        <?php foreach ($rp as $pay): ?>
                            <div class="py-3.5 first:pt-0 last:pb-0">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="font-grotesk font-semibold text-ink text-[14px]"><?= htmlspecialchars($pay['customer_name'] ?? 'Unknown') ?></span>
                                    <span class="text-slate text-[12px]"><?= date('M j', strtotime($pay['created_at'])) ?></span>
                                </div>
                                <div class="flex items-center justify-between text-[13px]">
                                    <div class="flex items-center gap-2">
                                        <span class="text-slate text-[12px] truncate max-w-[140px]"><?= htmlspecialchars($pay['order_desc'] ?? 'Order') ?></span>
                                        <span class="inline-block px-1.5 py-0.5 bg-paper border border-paper-dark rounded text-[9px] font-grotesk font-bold text-slate uppercase tracking-wider">
                                            <?= htmlspecialchars($pay['payment_method'] ?? 'cash') ?>
                                        </span>
                                    </div>
                                    <span class="font-grotesk font-bold text-emerald-600">+₦<?= number_format($pay['amount'] ?? 0) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Right Column: Sidebar Widgets -->
        <div class="space-y-6 md:space-y-8">
            
            <!-- Calendar / Today's Schedule -->
            <div class="bg-white border border-paper-dark rounded-2xl p-5 md:p-6 shadow-[0_2px_10px_rgb(0,0,0,0.02)]">
                <div class="flex items-center gap-2 mb-5">
                    <svg class="w-5 h-5 text-slate" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <h3 class="font-grotesk font-semibold text-ink text-[16px]">Today's Schedule</h3>
                </div>
                
                <?php if (empty($ts)): ?>
                    <div class="text-[13px] text-slate text-center py-8 bg-paper rounded-xl border border-dashed border-paper-dark font-medium">
                        No orders scheduled for delivery today.
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($ts as $sched): ?>
                            <div class="flex gap-3.5 items-start border-b border-paper-dark/60 pb-4 last:border-0 last:pb-0">
                                <div class="w-10 h-10 rounded-xl bg-iris-light border border-iris/20 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-iris" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                                </div>
                                <div class="pt-0.5">
                                    <div class="font-grotesk text-[14px] font-bold text-ink leading-snug"><?= htmlspecialchars($sched['customer_name'] ?? 'Unknown') ?></div>
                                    <div class="text-[13px] text-slate mt-0.5 leading-snug"><?= htmlspecialchars(mb_strimwidth($sched['description'] ?? '', 0, 45, '...')) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Notifications Empty State -->
            <div class="bg-white border border-paper-dark rounded-2xl p-5 md:p-6 shadow-[0_2px_10px_rgb(0,0,0,0.02)]">
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-slate" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                        <h3 class="font-grotesk font-semibold text-ink text-[16px]">Notifications</h3>
                    </div>
                    <span class="w-5 h-5 rounded-full bg-paper border border-paper-dark text-slate text-[10px] font-bold flex items-center justify-center">0</span>
                </div>
                
                <div class="text-center py-8">
                    <div class="w-12 h-12 bg-paper rounded-full flex items-center justify-center mx-auto mb-3 border border-paper-dark">
                        <svg class="w-5 h-5 text-slate/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    </div>
                    <div class="text-[14px] font-bold text-ink font-grotesk">You're all caught up!</div>
                    <div class="text-[13px] text-slate mt-1">No new notifications.</div>
                </div>
            </div>

        </div>

    </div>
</div>
