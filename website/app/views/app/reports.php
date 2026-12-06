<?php
$title = $title ?? 'Reports';
$reportsData = $reportsData ?? [];
?>

<div>
    <h1 class="font-serif font-normal text-[32px] m-0 mb-6 text-ink">Reports</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
        <!-- Total Sales -->
        <div class="bg-white border border-paper-dark rounded-[16px] p-5">
            <div class="font-grotesk text-[13px] text-slate mb-2">Total sales &middot; Jul</div>
            <div class="font-serif text-[40px] leading-none text-ink">&#8358;<?= number_format($reportsData['total_sales']) ?></div>
            <div class="text-[13px] text-forest font-grotesk font-semibold mt-3.5">&#8599; <?= $reportsData['sales_growth'] ?>% vs last month</div>
        </div>

        <!-- Expenses -->
        <div class="bg-white border border-paper-dark rounded-[16px] p-5">
            <div class="font-grotesk text-[13px] text-slate mb-2">Expenses &middot; Jul</div>
            <div class="font-serif text-[40px] leading-none text-ink">&#8358;<?= number_format($reportsData['expenses']) ?></div>
            <div class="text-[13px] text-terracotta font-grotesk font-semibold mt-3.5">&#8600; <?= abs($reportsData['expense_growth']) ?>% vs last month</div>
        </div>
    </div>

    <!-- Monthly Sales Chart -->
    <div class="bg-white border border-paper-dark rounded-[16px] p-6 mb-5">
        <div class="flex justify-between items-center mb-6">
            <span class="font-grotesk font-semibold text-[15px] text-ink">Monthly sales</span>
            <select class="border border-paper-dark px-2.5 py-1 rounded-[6px] font-grotesk text-[13px] outline-none cursor-pointer text-ink bg-paper transition-colors focus:border-iris hover:bg-white">
                <option value="2026">2026</option>
                <option value="2025">2025</option>
            </select>
        </div>
        <div class="flex items-end gap-2 h-[140px] pb-2.5 border-b border-dashed border-paper-dark">
            <?php foreach ($reportsData['monthly_sales'] as $month): ?>
                <div class="flex-1 flex flex-col items-center gap-2">
                    <div class="w-full rounded-t-[8px] transition-colors <?= $month['highlight'] ? 'bg-iris' : 'bg-iris-light' ?>" style="height: <?= $month['value'] ?>px;"></div>
                    <span class="font-grotesk text-[11px] <?= $month['highlight'] ? 'text-ink font-semibold' : 'text-slate' ?>"><?= $month['month'] ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[2fr_1fr] gap-5">
        <!-- Best Customers -->
        <div class="bg-white border border-paper-dark rounded-[16px] p-6">
            <span class="font-grotesk font-semibold text-[15px] text-ink">Best customers</span>
            
            <div class="mt-4 flex flex-col gap-3">
                <?php foreach ($reportsData['best_customers'] as $index => $customer): ?>
                    <div class="flex justify-between items-center <?= $index !== count($reportsData['best_customers']) - 1 ? 'pb-3 border-b border-paper/60' : '' ?>">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-grotesk font-semibold text-[11px] <?= $customer['color'] ?>">
                                <?= htmlspecialchars($customer['initials']) ?>
                            </div>
                            <span class="text-[14px] text-ink"><?= htmlspecialchars($customer['name']) ?></span>
                        </div>
                        <span class="font-grotesk font-semibold text-[14px] text-ink">&#8358;<?= number_format($customer['spent']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Most popular items -->
        <div class="bg-white border border-paper-dark rounded-[16px] p-6 flex flex-col">
            <span class="font-grotesk font-semibold text-[15px] text-ink">Most popular items</span>
            
            <div class="mt-4 flex flex-col gap-4 mb-4 flex-1">
                <?php foreach ($reportsData['popular_items'] as $item): ?>
                    <div class="flex justify-between text-[13px]">
                        <span class="text-ink"><?= htmlspecialchars($item['name']) ?></span>
                        <span class="text-slate"><?= $item['orders'] ?> orders</span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-auto p-3.5 bg-iris-light rounded-[10px] text-[12px] text-iris leading-relaxed flex gap-2 items-start">
                <span>💡</span>
                <span>AI: <?= htmlspecialchars($reportsData['ai_insight']) ?></span>
            </div>
        </div>
    </div>
</div>
