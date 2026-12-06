<?php
$title = $title ?? 'Expenses';
$expensesList = $expenses ?? [];

$totalCount = count($expensesList);
$totalAmount = 0;
$catGroups = [];

foreach ($expensesList as $ex) {
    $totalAmount += $ex['amount'];
    $cat = $ex['category'] ?: 'General';
    if (!isset($catGroups[$cat])) $catGroups[$cat] = 0;
    $catGroups[$cat] += $ex['amount'];
}

arsort($catGroups);

$topCards = [];
foreach (array_slice($catGroups, 0, 4, true) as $cat => $amount) {
    $topCards[] = [
        'name' => $cat,
        'amount' => $amount
    ];
}

// Fill up to 4 cards if not enough categories
while (count($topCards) < 4) {
    $topCards[] = ['name' => '-', 'amount' => 0];
}
?>

<div>
    <div class="flex justify-between items-end mb-5">
        <div>
            <h1 class="font-serif font-normal text-[32px] m-0 text-ink">Expenses</h1>
            <p class="text-slate m-0 mt-1 text-[14px]">
                <?= $totalCount ?> total records &middot; &#8358;<?= number_format($totalAmount, 2) ?> total spent
            </p>
        </div>
        <button onclick="document.getElementById('addExpenseModal').classList.remove('hidden')" class="bg-[#0E7A66] text-white border-none font-grotesk font-semibold text-[13px] px-4 py-2.5 rounded-[10px] cursor-pointer hover:bg-[#0A5647] transition-colors shadow-sm">
            + Add expense
        </button>
    </div>

    <!-- Category Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 mb-5">
        <?php foreach($topCards as $card): 
            // Formatting large amounts
            if ($card['amount'] >= 1000000) {
                $displayAmt = round($card['amount'] / 1000000, 2) . 'm';
            } elseif ($card['amount'] >= 1000) {
                $displayAmt = round($card['amount'] / 1000, 1) . 'k';
            } else {
                $displayAmt = $card['amount'];
            }
        ?>
            <div class="bg-white border border-paper-dark rounded-[14px] p-4 shadow-sm">
                <div class="font-grotesk text-[12px] text-slate"><?= htmlspecialchars($card['name']) ?></div>
                <div class="font-grotesk font-bold text-[24px] mt-1 text-ink">
                    <?php if ($card['name'] !== '-'): ?>
                        <span class="text-[14px] font-medium text-slate">&#8358;</span><?= $displayAmt ?>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Expenses Table & Mobile List View -->
    <div class="bg-white border border-paper-dark rounded-[16px] overflow-hidden shadow-sm">
        <!-- Desktop Table View -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full border-collapse text-[13px]">
                <thead>
                    <tr class="text-left bg-[#FAF8F5] text-slate font-grotesk text-[11px] uppercase tracking-[0.06em]">
                        <th class="py-3.5 px-5 font-semibold">Date</th>
                        <th class="py-3.5 px-0 font-semibold">Category</th>
                        <th class="py-3.5 px-0 font-semibold">Description</th>
                        <th class="py-3.5 px-0 font-semibold text-right">Amount</th>
                        <th class="py-3.5 px-5 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="font-manrope">
                    <?php if (empty($expensesList)): ?>
                        <tr>
                            <td colspan="5" class="py-12 text-center">
                                <div class="text-slate font-grotesk text-[14px]">No expenses recorded yet.</div>
                                <div class="text-slate/70 text-[12px] mt-1">Click "+ Add expense" to get started.</div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($expensesList as $ex): ?>
                        <tr class="border-t border-paper/60 hover:bg-paper/30 transition-colors group">
                            <td class="py-3.5 px-5 text-ink"><?= date('M d, Y', strtotime($ex['expense_date'])) ?></td>
                            <td class="py-3.5 px-0 text-ink">
                                <span class="bg-[#E4F1EC] text-[#0E7A66] px-2 py-1 rounded-[6px] text-[11px] font-grotesk">
                                    <?= htmlspecialchars($ex['category']) ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-0 text-slate"><?= htmlspecialchars($ex['description']) ?: '<span class="italic text-slate/50">None</span>' ?></td>
                            <td class="py-3.5 px-0 font-grotesk font-semibold text-ink text-right">&#8358;<?= number_format($ex['amount'], 2) ?></td>
                            <td class="py-3.5 px-5 text-right">
                                <form action="/app/expenses/<?= $ex['uuid'] ?>/delete" method="POST" onsubmit="return confirm('Are you sure you want to delete this expense?');" class="inline">
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 bg-transparent border-none cursor-pointer p-1 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile List View -->
        <div class="block md:hidden divide-y divide-paper-dark/60">
            <?php if (empty($expensesList)): ?>
                <div class="py-10 px-4 text-center">
                    <div class="text-slate font-grotesk text-[14px]">No expenses recorded yet.</div>
                    <div class="text-slate/70 text-[12px] mt-1">Click "+ Add expense" to get started.</div>
                </div>
            <?php else: ?>
                <?php foreach($expensesList as $ex): ?>
                    <div class="p-4 hover:bg-paper/30 transition-colors">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-slate text-[12px]"><?= date('M d, Y', strtotime($ex['expense_date'])) ?></span>
                            <span class="bg-[#E4F1EC] text-[#0E7A66] px-2 py-0.5 rounded-[6px] text-[11px] font-grotesk font-medium">
                                <?= htmlspecialchars($ex['category']) ?>
                            </span>
                        </div>
                        <div class="text-ink font-medium text-[14px] mb-3">
                            <?= htmlspecialchars($ex['description']) ?: '<span class="italic text-slate/50">No description</span>' ?>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-paper-dark/40">
                            <span class="font-grotesk font-bold text-ink text-[16px]">&#8358;<?= number_format($ex['amount'], 2) ?></span>
                            <form action="/app/expenses/<?= $ex['uuid'] ?>/delete" method="POST" onsubmit="return confirm('Are you sure you want to delete this expense?');" class="inline">
                                <button type="submit" class="text-rose-500 hover:text-rose-700 bg-transparent border-none cursor-pointer p-1.5 rounded-lg flex items-center gap-1 text-[12px] font-grotesk">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path></svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add Expense Modal -->
<div id="addExpenseModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-ink/40 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[24px] w-full max-w-md shadow-xl overflow-hidden border border-paper-dark">
        <div class="p-6 border-b border-paper flex justify-between items-center bg-[#FAF8F5]">
            <h3 class="font-serif text-[24px] text-ink m-0">Log Expense</h3>
            <button onclick="document.getElementById('addExpenseModal').classList.add('hidden')" class="bg-transparent border-none text-slate hover:text-ink cursor-pointer">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <form action="/app/expenses" method="POST" class="p-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Amount (&#8358;)</label>
                    <input type="number" step="0.01" name="amount" required class="w-full bg-white border border-paper-dark text-ink text-[14px] px-4 py-2.5 rounded-[12px] outline-none focus:border-[#0E7A66] transition-colors" placeholder="0.00">
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Category</label>
                    <select name="category" required class="w-full bg-white border border-paper-dark text-ink text-[14px] px-4 py-2.5 rounded-[12px] outline-none focus:border-[#0E7A66] transition-colors appearance-none">
                        <option value="Fabric">Fabric & Materials</option>
                        <option value="Equipment">Equipment & Maintenance</option>
                        <option value="Utilities">Utilities & Rent</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Logistics">Logistics & Delivery</option>
                        <option value="General">General / Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Date</label>
                    <input type="date" name="expense_date" required value="<?= date('Y-m-d') ?>" class="w-full bg-white border border-paper-dark text-ink text-[14px] px-4 py-2.5 rounded-[12px] outline-none focus:border-[#0E7A66] transition-colors">
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Description (Optional)</label>
                    <input type="text" name="description" class="w-full bg-white border border-paper-dark text-ink text-[14px] px-4 py-2.5 rounded-[12px] outline-none focus:border-[#0E7A66] transition-colors" placeholder="e.g., 5 yards of blue lace">
                </div>
            </div>
            
            <div class="mt-8 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('addExpenseModal').classList.add('hidden')" class="bg-white border border-paper-dark text-slate font-grotesk font-semibold text-[13px] px-5 py-2.5 rounded-[10px] hover:text-ink cursor-pointer transition-colors">
                    Cancel
                </button>
                <button type="submit" class="bg-[#0E7A66] border-none text-white font-grotesk font-semibold text-[13px] px-5 py-2.5 rounded-[10px] hover:bg-[#0A5647] cursor-pointer transition-colors shadow-sm">
                    Save expense
                </button>
            </div>
        </form>
    </div>
</div>
