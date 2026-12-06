<?php
$title = $title ?? 'Inventory Detail';
$item = $item ?? [];
$usage = $usage ?? [];
?>

<div class="max-w-[820px]">
    <a href="/app/inventory" class="inline-flex items-center gap-2 font-grotesk text-[13px] text-slate hover:text-ink cursor-pointer mb-4 transition-colors">
        &larr; Back to inventory
    </a>
    
    <div class="flex justify-between items-start mb-6">
        <div>
            <h1 class="font-serif font-normal text-[32px] m-0 text-ink"><?= htmlspecialchars($item['name']) ?></h1>
            <p class="text-slate mt-1.5 mb-0 text-[14px]"><?= htmlspecialchars(ucfirst($item['category'])) ?> &middot; SKU <?= htmlspecialchars(strtoupper(substr($item['category'], 0, 2)) . '-' . substr(md5($item['uuid']), 0, 5)) ?></p>
        </div>
        <button class="bg-iris text-white border-none font-grotesk font-semibold text-[13px] py-2.5 px-4 rounded-[10px] cursor-pointer hover:bg-iris-dark transition-colors shadow-sm">
            Restock
        </button>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-[200px_1fr] gap-4 mb-4">
        <!-- Image Placeholder Box -->
        <div class="aspect-square rounded-[16px] flex items-end justify-center p-3 relative overflow-hidden bg-paper/50" 
             style="background-image: repeating-linear-gradient(45deg, #EFEBE4, #EFEBE4 10px, #F5F2EC 10px, #F5F2EC 20px);">
            <span class="font-mono text-[10px] text-slate bg-white px-1.5 py-1 rounded-[5px] shadow-sm relative z-10"><?= strtolower(str_replace(' ', '_', $item['category'])) ?>.jpg</span>
        </div>
        
        <!-- Stats Grid -->
        <div class="bg-white border border-paper-dark rounded-[16px] p-6 grid grid-cols-2 gap-y-4 gap-x-4">
            <div>
                <div class="text-[12px] text-slate font-grotesk">In stock</div>
                <div class="font-grotesk font-bold text-[24px] mt-1 text-ink"><?= floatval($item['quantity']) ?> <?= htmlspecialchars($item['unit']) ?></div>
            </div>
            <div>
                <div class="text-[12px] text-slate font-grotesk">Unit cost</div>
                <div class="font-grotesk font-bold text-[24px] mt-1 text-ink">
                    &#8358;<?= number_format($item['purchase_price']) ?>
                    <span class="text-[13px] text-slate font-medium">/<?= htmlspecialchars($item['unit'] === 'rolls' ? 'yd' : $item['unit']) ?></span>
                </div>
            </div>
            <div>
                <div class="text-[12px] text-slate font-grotesk">Reorder level</div>
                <div class="font-grotesk font-bold text-[24px] mt-1 text-ink"><?= floatval($item['minimum_stock']) ?> <?= htmlspecialchars($item['unit']) ?></div>
            </div>
            <div>
                <div class="text-[12px] text-slate font-grotesk">Supplier</div>
                <div class="font-grotesk font-semibold text-[16px] mt-2 text-ink"><?= htmlspecialchars($item['supplier'] ?: 'Not Specified') ?></div>
            </div>
        </div>
    </div>
    
    <!-- Recent Usage -->
    <div class="bg-white border border-paper-dark rounded-[16px] p-[22px] mt-4">
        <h3 class="font-grotesk font-semibold text-[15px] m-0 mb-4 text-ink">Recent usage</h3>
        
        <?php foreach ($usage as $index => $row): ?>
            <div class="flex justify-between text-[13px] py-2.5 <?= $index !== count($usage) - 1 ? 'border-b border-paper/60' : '' ?>">
                <span class="text-ink"><?= htmlspecialchars($row['desc']) ?></span>
                <span class="font-grotesk font-medium <?= $row['color'] ?>"><?= htmlspecialchars($row['change']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>
