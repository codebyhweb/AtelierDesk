<?php
$title = $title ?? 'Inventory';
$groupedInventory = $groupedInventory ?? [];
$lowStockCount = $lowStockCount ?? 0;

$totalItems = 0;
$categoryMetrics = [];
$allItems = [];

foreach ($groupedInventory as $cat => $items) {
    $totalItems += count($items);
    $totalQty = 0;
    foreach ($items as $item) {
        $totalQty += $item['quantity'];
        $allItems[] = $item;
    }
    
    // Attempt to determine the most common unit in this category
    $units = array_column($items, 'unit');
    $commonUnit = !empty($units) ? array_count_values($units) : [];
    arsort($commonUnit);
    $topUnit = !empty($commonUnit) ? array_key_first($commonUnit) : 'pcs';

    // Count how many are low stock in this category
    $catLow = 0;
    foreach($items as $i) {
        if ($i['quantity'] <= $i['minimum_stock']) $catLow++;
    }

    $categoryMetrics[] = [
        'name' => $cat,
        'quantity' => $totalQty,
        'unit' => $topUnit,
        'lowCount' => $catLow
    ];
}

if (empty($categoryMetrics)) {
    $categoryMetrics = [
        ['name' => 'Fabric', 'quantity' => 0, 'unit' => 'rolls', 'lowCount' => 0],
        ['name' => 'Thread', 'quantity' => 0, 'unit' => 'spools', 'lowCount' => 0],
        ['name' => 'Accessory', 'quantity' => 0, 'unit' => 'pcs', 'lowCount' => 0],
        ['name' => 'Other', 'quantity' => 0, 'unit' => '', 'lowCount' => 0],
    ];
    $totalItems = 0;
    $lowStockCount = 0;
}

// Take only top 4 for the cards
$topCards = array_slice($categoryMetrics, 0, 4);

?>

<div>
    <div class="flex justify-between items-end mb-5">
        <div>
            <h1 class="font-serif font-normal text-[32px] m-0 text-ink">Inventory</h1>
            <p class="text-slate m-0 mt-1 text-[14px]">
                <?= $totalItems ?> items &middot; <?= $lowStockCount ?> low on stock &middot; <span class="text-[#0E7A66]">click a row to view</span>
            </p>
        </div>
        <button onclick="document.getElementById('addInventoryModal').classList.remove('hidden')" class="bg-[#0E7A66] text-white border-none font-grotesk font-semibold text-[13px] px-4 py-2.5 rounded-[10px] cursor-pointer hover:bg-[#0A5647] transition-colors shadow-sm">
            + Add item
        </button>
    </div>

    <!-- Category Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 mb-5">
        <?php foreach($topCards as $card): 
            $isLow = $card['lowCount'] > 0;
            $valColor = $isLow ? 'text-terracotta' : 'text-ink';
            // Formatting large numbers like 1200 -> 1.2k
            $displayQty = $card['quantity'] >= 1000 ? round($card['quantity']/1000, 1) . 'k' : $card['quantity'];
        ?>
            <div class="bg-white border border-paper-dark rounded-[14px] p-4 shadow-sm">
                <div class="font-grotesk text-[12px] text-slate"><?= htmlspecialchars($card['name']) ?></div>
                <div class="font-grotesk font-bold text-[24px] mt-1 <?= $valColor ?>">
                    <?= $displayQty ?> 
                    <?php if ($isLow): ?>
                        <span class="text-[12px] font-medium text-terracotta">low</span>
                    <?php elseif (!empty($card['unit'])): ?>
                        <span class="text-[12px] font-medium text-slate"><?= htmlspecialchars($card['unit']) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Inventory Table & Mobile List View -->
    <div class="bg-white border border-paper-dark rounded-[16px] overflow-hidden shadow-sm">
        <!-- Desktop Table View -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full border-collapse text-[13px]">
                <thead>
                    <tr class="text-left bg-[#FAF8F5] text-slate font-grotesk text-[11px] uppercase tracking-[0.06em]">
                        <th class="py-3.5 px-5 font-semibold">Item</th>
                        <th class="py-3.5 px-0 font-semibold">Category</th>
                        <th class="py-3.5 px-0 font-semibold">In stock</th>
                        <th class="py-3.5 px-0 font-semibold">Unit cost</th>
                        <th class="py-3.5 px-5 text-right font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="font-manrope">
                    <?php if (empty($allItems)): ?>
                        <tr>
                            <td colspan="5" class="py-12 text-center">
                                <div class="text-slate font-grotesk text-[14px]">Your inventory is empty.</div>
                                <div class="text-slate/70 text-[12px] mt-1">Click "+ Add item" to get started.</div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <!-- Real DB Rows -->
                        <?php foreach($allItems as $item): 
                            $isLow = $item['quantity'] <= $item['minimum_stock'];
                            $isNearing = !$isLow && $item['quantity'] <= ($item['minimum_stock'] * 1.5);
                            
                            $statusText = $isLow ? "Low stock" : ($isNearing ? "Reorder soon" : "In stock");
                            if ($isLow) {
                                $badgeClass = "bg-[#F7E3DF] text-[#C0503F]";
                            } elseif ($isNearing) {
                                $badgeClass = "bg-[#FBF0DA] text-[#C99A3F]";
                            } else {
                                $badgeClass = "bg-[#E4F1EC] text-[#0E7A66]";
                            }
                        ?>
                        <tr onclick="window.location.href='/app/inventory/<?= htmlspecialchars($item['uuid']) ?>'" class="border-t border-paper/60 cursor-pointer hover:bg-paper/30 transition-colors">
                            <td class="py-3.5 px-5 font-semibold text-ink"><?= htmlspecialchars($item['name']) ?></td>
                            <td class="py-3.5 px-0 text-ink"><?= htmlspecialchars($item['category']) ?></td>
                            <td class="py-3.5 px-0 text-ink"><?= $item['quantity'] ?> <?= htmlspecialchars($item['unit']) ?></td>
                            <td class="py-3.5 px-0 font-grotesk text-ink">&#8358;<?= number_format($item['purchase_price'] ?: $item['selling_price']) ?></td>
                            <td class="py-3.5 px-5 text-right">
                                <span class="text-[11px] font-grotesk <?= $badgeClass ?> px-2.5 py-1 rounded-[6px]"><?= $statusText ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile List View -->
        <div class="block md:hidden divide-y divide-paper-dark/60">
            <?php if (empty($allItems)): ?>
                <div class="py-10 px-4 text-center">
                    <div class="text-slate font-grotesk text-[14px]">Your inventory is empty.</div>
                    <div class="text-slate/70 text-[12px] mt-1">Click "+ Add item" to get started.</div>
                </div>
            <?php else: ?>
                <?php foreach($allItems as $item): 
                    $isLow = $item['quantity'] <= $item['minimum_stock'];
                    $isNearing = !$isLow && $item['quantity'] <= ($item['minimum_stock'] * 1.5);
                    
                    $statusText = $isLow ? "Low stock" : ($isNearing ? "Reorder soon" : "In stock");
                    if ($isLow) {
                        $badgeClass = "bg-[#F7E3DF] text-[#C0503F]";
                    } elseif ($isNearing) {
                        $badgeClass = "bg-[#FBF0DA] text-[#C99A3F]";
                    } else {
                        $badgeClass = "bg-[#E4F1EC] text-[#0E7A66]";
                    }
                ?>
                    <a href="/app/inventory/<?= htmlspecialchars($item['uuid']) ?>" class="block p-4 hover:bg-paper/30 transition-colors">
                        <div class="flex items-start justify-between gap-2 mb-1.5">
                            <div>
                                <div class="font-grotesk font-bold text-ink text-[15px]"><?= htmlspecialchars($item['name']) ?></div>
                                <div class="text-[12px] text-slate mt-0.5"><?= htmlspecialchars($item['category']) ?></div>
                            </div>
                            <span class="text-[10.5px] font-grotesk font-bold <?= $badgeClass ?> px-2 py-0.5 rounded-[6px] shrink-0">
                                <?= $statusText ?>
                            </span>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-paper-dark/40 text-[13px] mt-2">
                            <span class="text-slate">
                                In stock: <strong class="text-ink font-semibold"><?= $item['quantity'] ?> <?= htmlspecialchars($item['unit']) ?></strong>
                            </span>
                            <span class="font-grotesk font-bold text-ink">
                                &#8358;<?= number_format($item['purchase_price'] ?: $item['selling_price']) ?>
                            </span>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add Item Modal -->
    <div id="addInventoryModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-ink/40 backdrop-blur-sm p-4">
        <div class="bg-white rounded-[16px] shadow-xl w-full max-w-md overflow-hidden">
            <div class="p-5 border-b border-paper flex justify-between items-center bg-[#FAF8F5]">
                <h2 class="m-0 font-serif text-[24px] text-ink">Add Item</h2>
                <button onclick="document.getElementById('addInventoryModal').classList.add('hidden')" class="bg-transparent border-none text-slate hover:text-ink cursor-pointer">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <form method="POST" action="/app/inventory" class="p-5">
                <div class="mb-4">
                    <label class="block text-[13px] font-semibold text-ink mb-1.5">Item Name</label>
                    <input type="text" name="name" required class="w-full border border-paper-dark rounded-[10px] p-2.5 text-[14px] outline-none focus:border-[#0E7A66] transition-colors">
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-[13px] font-semibold text-ink mb-1.5">Category</label>
                        <select name="category" class="w-full border border-paper-dark rounded-[10px] p-2.5 text-[14px] outline-none focus:border-[#0E7A66] bg-white">
                            <option value="Fabric">Fabric</option>
                            <option value="Thread">Thread</option>
                            <option value="Accessory">Accessory</option>
                            <option value="Equipment">Equipment</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-ink mb-1.5">Unit Cost (₦)</label>
                        <input type="number" name="purchase_price" step="0.01" class="w-full border border-paper-dark rounded-[10px] p-2.5 text-[14px] outline-none focus:border-[#0E7A66] transition-colors">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4 mb-5">
                    <div>
                        <label class="block text-[13px] font-semibold text-ink mb-1.5">Quantity</label>
                        <input type="number" name="quantity" required step="0.01" class="w-full border border-paper-dark rounded-[10px] p-2.5 text-[14px] outline-none focus:border-[#0E7A66] transition-colors">
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-ink mb-1.5">Unit</label>
                        <input type="text" name="unit" value="pcs" class="w-full border border-paper-dark rounded-[10px] p-2.5 text-[14px] outline-none focus:border-[#0E7A66] transition-colors">
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-ink mb-1.5">Min Stock</label>
                        <input type="number" name="minimum_stock" step="0.01" value="5" class="w-full border border-paper-dark rounded-[10px] p-2.5 text-[14px] outline-none focus:border-[#0E7A66] transition-colors">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-2">
                    <button type="button" onclick="document.getElementById('addInventoryModal').classList.add('hidden')" class="px-5 py-2 text-[13px] font-semibold text-slate hover:text-ink transition-colors cursor-pointer bg-transparent border-none">Cancel</button>
                    <button type="submit" class="bg-[#0E7A66] text-white border-none font-grotesk font-semibold text-[13px] px-5 py-2.5 rounded-[10px] cursor-pointer hover:bg-[#0A5647] transition-colors">Save Item</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Item Modal -->
    <div id="editInventoryModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-ink/40 backdrop-blur-sm p-4">
        <div class="bg-white rounded-[16px] shadow-xl w-full max-w-md overflow-hidden">
            <div class="p-5 border-b border-paper flex justify-between items-center bg-[#FAF8F5]">
                <h2 class="m-0 font-serif text-[24px] text-ink">Edit Item</h2>
                <button onclick="document.getElementById('editInventoryModal').classList.add('hidden')" class="bg-transparent border-none text-slate hover:text-ink cursor-pointer">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <form method="POST" action="" id="editInventoryForm" class="p-5">
                <div class="mb-4">
                    <label class="block text-[13px] font-semibold text-ink mb-1.5">Item Name</label>
                    <input type="text" name="name" id="edit_name" required class="w-full border border-paper-dark rounded-[10px] p-2.5 text-[14px] outline-none focus:border-[#0E7A66] transition-colors">
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-[13px] font-semibold text-ink mb-1.5">Category</label>
                        <select name="category" id="edit_category" class="w-full border border-paper-dark rounded-[10px] p-2.5 text-[14px] outline-none focus:border-[#0E7A66] bg-white">
                            <option value="Fabric">Fabric</option>
                            <option value="Thread">Thread</option>
                            <option value="Accessory">Accessory</option>
                            <option value="Equipment">Equipment</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-ink mb-1.5">Unit Cost (₦)</label>
                        <input type="number" name="purchase_price" id="edit_purchase_price" step="0.01" class="w-full border border-paper-dark rounded-[10px] p-2.5 text-[14px] outline-none focus:border-[#0E7A66] transition-colors">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4 mb-5">
                    <div>
                        <label class="block text-[13px] font-semibold text-ink mb-1.5">Quantity</label>
                        <input type="number" name="quantity" id="edit_quantity" required step="0.01" class="w-full border border-paper-dark rounded-[10px] p-2.5 text-[14px] outline-none focus:border-[#0E7A66] transition-colors">
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-ink mb-1.5">Unit</label>
                        <input type="text" name="unit" id="edit_unit" class="w-full border border-paper-dark rounded-[10px] p-2.5 text-[14px] outline-none focus:border-[#0E7A66] transition-colors">
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-ink mb-1.5">Min Stock</label>
                        <input type="number" name="minimum_stock" id="edit_minimum_stock" step="0.01" class="w-full border border-paper-dark rounded-[10px] p-2.5 text-[14px] outline-none focus:border-[#0E7A66] transition-colors">
                    </div>
                </div>
                <div class="flex justify-between items-center mt-2">
                    <button type="button" id="deleteItemBtn" class="text-[13px] font-semibold text-terracotta hover:text-[#A04030] bg-transparent border-none cursor-pointer">Delete</button>
                    <div class="flex gap-3">
                        <button type="button" onclick="document.getElementById('editInventoryModal').classList.add('hidden')" class="px-5 py-2 text-[13px] font-semibold text-slate hover:text-ink transition-colors cursor-pointer bg-transparent border-none">Cancel</button>
                        <button type="submit" class="bg-[#0E7A66] text-white border-none font-grotesk font-semibold text-[13px] px-5 py-2.5 rounded-[10px] cursor-pointer hover:bg-[#0A5647] transition-colors">Update Item</button>
                    </div>
                </div>
            </form>
            <form method="POST" id="deleteInventoryForm" class="hidden"></form>
        </div>
    </div>
</div>

<script>
function openEditModal(item) {
    document.getElementById('editInventoryModal').classList.remove('hidden');
    document.getElementById('editInventoryForm').action = '/app/inventory/' + item.uuid + '/update';
    document.getElementById('deleteInventoryForm').action = '/app/inventory/' + item.uuid + '/delete';
    
    document.getElementById('edit_name').value = item.name;
    document.getElementById('edit_category').value = item.category;
    document.getElementById('edit_quantity').value = item.quantity;
    document.getElementById('edit_unit').value = item.unit;
    document.getElementById('edit_purchase_price').value = item.purchase_price;
    document.getElementById('edit_minimum_stock').value = item.minimum_stock;
}

document.getElementById('deleteItemBtn').addEventListener('click', function() {
    if (confirm('Are you sure you want to delete this item?')) {
        document.getElementById('deleteInventoryForm').submit();
    }
});
</script>
