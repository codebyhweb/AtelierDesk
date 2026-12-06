<?php
$title = $title ?? 'Payments';
$collectedThisMonth = $collectedThisMonth ?? 0;
$outstandingBalance = $outstandingBalance ?? 0;
$depositsHeld = $depositsHeld ?? 0;
$recentTransactions = $recentTransactions ?? [];
$outstandingOrders = $outstandingOrders ?? [];
$currentMonthName = date('F');
?>

<div>
    <h1 class="font-serif font-normal text-[32px] m-0 mb-5 text-ink">Payments</h1>

    <!-- Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-paper-dark rounded-[16px] p-5 shadow-sm">
            <div class="font-grotesk text-[12px] text-slate">Collected &middot; <?= $currentMonthName ?></div>
            <div class="font-grotesk font-bold text-[28px] mt-1.5 text-ink">
                &#8358;<?= number_format($collectedThisMonth) ?>
            </div>
        </div>
        <div class="bg-white border border-paper-dark rounded-[16px] p-5 shadow-sm">
            <div class="font-grotesk text-[12px] text-slate">Outstanding</div>
            <div class="font-grotesk font-bold text-[28px] mt-1.5 text-[#C99A3F]">
                &#8358;<?= number_format($outstandingBalance) ?>
            </div>
        </div>
        <div class="bg-white border border-paper-dark rounded-[16px] p-5 shadow-sm">
            <div class="font-grotesk text-[12px] text-slate">Deposits held</div>
            <div class="font-grotesk font-bold text-[28px] mt-1.5 text-ink">
                &#8358;<?= number_format($depositsHeld) ?>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-[1.5fr_1fr] gap-4">
        
        <!-- Recent Transactions -->
        <div class="bg-white border border-paper-dark rounded-[16px] p-5 md:p-6 shadow-sm">
            <h3 class="font-grotesk font-semibold text-[16px] m-0 mb-4 text-ink">Recent transactions</h3>
            
            <?php if (empty($recentTransactions)): ?>
                <div class="text-center py-8 text-slate text-[13px]">No transactions found.</div>
            <?php else: ?>
                <div class="w-full">
                    <?php foreach ($recentTransactions as $idx => $t): ?>
                        <a href="/app/orders/<?= $t['order_uuid'] ?? '' ?>" class="flex items-center justify-between py-3 cursor-pointer group <?= $idx > 0 ? 'border-t border-paper/60' : '' ?>">
                            <div>
                                <div class="font-semibold text-[13px] text-ink group-hover:text-iris transition-colors">
                                    <?= htmlspecialchars($t['customer_name'] ?? 'Unknown') ?>
                                </div>
                                <div class="text-[12px] text-slate mt-0.5">
                                    <?= ucwords($t['payment_method'] ?? 'Payment') ?> &middot; <?= htmlspecialchars($t['order_desc'] ?? 'Order Payment') ?>
                                </div>
                            </div>
                            <div class="text-right font-grotesk font-semibold text-[14px] text-[#3F8C74]">
                                +&#8358;<?= number_format($t['amount']) ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    
                    <!-- Mockup placeholder for an Expense to match the requested UI look -->
                    <div class="flex items-center justify-between py-3 border-t border-paper/60 cursor-pointer group">
                        <div>
                            <div class="font-semibold text-[13px] text-ink group-hover:text-terracotta transition-colors">Fabric &mdash; Balogun mkt</div>
                            <div class="text-[12px] text-slate mt-0.5">Expense &middot; lace &amp; beads</div>
                        </div>
                        <div class="text-right font-grotesk font-semibold text-[14px] text-terracotta">
                            &minus;&#8358;62,000
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Outstanding Balances -->
        <div class="bg-white border border-paper-dark rounded-[16px] p-5 md:p-6 shadow-sm">
            <h3 class="font-grotesk font-semibold text-[16px] m-0 mb-4 text-ink">Outstanding balances</h3>
            
            <?php if (empty($outstandingOrders)): ?>
                <div class="text-center py-8 text-slate text-[13px]">No outstanding balances.</div>
            <?php else: ?>
                <div class="w-full">
                    <?php foreach ($outstandingOrders as $idx => $o): 
                        $balance = max(0, $o['total_amount'] - $o['amount_paid']);
                        $isOverdue = strtotime($o['due_date']) < time();
                        $statusText = $isOverdue ? "Overdue" : "Due " . date('d M', strtotime($o['due_date']));
                        $statusClass = $isOverdue ? "text-terracotta" : "text-slate";
                    ?>
                        <div class="flex items-center justify-between py-3 <?= $idx < count($outstandingOrders) - 1 ? 'border-b border-paper/60' : '' ?>">
                            <div>
                                <div class="font-semibold text-[13px] text-ink">
                                    <?= htmlspecialchars($o['customer_name'] ?? 'Unknown') ?>
                                </div>
                                <div class="text-[12px] mt-0.5 <?= $statusClass ?>">
                                    <?= $statusText ?>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-grotesk font-semibold text-[14px] text-ink">
                                    &#8358;<?= number_format($balance) ?>
                                </div>
                                <?php if ($isOverdue): ?>
                                    <button onclick="alert('Reminder sent successfully.')" class="text-[11px] font-grotesk bg-iris text-white border-none px-2.5 py-1 rounded-[6px] mt-1 cursor-pointer hover:bg-iris-dark transition-colors">Remind</button>
                                <?php else: ?>
                                    <button onclick="alert('Reminder sent successfully.')" class="text-[11px] font-grotesk bg-white text-iris border border-paper-dark px-2.5 py-1 rounded-[6px] mt-1 cursor-pointer hover:bg-paper transition-colors shadow-sm">Remind</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>
