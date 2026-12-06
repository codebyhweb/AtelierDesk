<?php
$o = $order ?? [];
$c = $customer ?? [];
$f = $files ?? [];
$logs = $logs ?? [];
$payments = $payments ?? [];
$qrUrl = $qrCodeUrl ?? '';
$barUrl = $barcodeUrl ?? '';
$successMsg = session()->getFlash('success');

$stages = ['draft', 'measurements taken', 'fabric received', 'cutting', 'sewing', 'first fitting', 'alterations', 'quality check', 'ready for pickup', 'delivered', 'completed'];
$status = strtolower($o['status'] ?? 'draft');
$isOverdue = ($status === 'overdue');
if ($isOverdue) {
    $actual_stage = 'draft';
    foreach ($logs as $l) {
        if ($l['type'] === 'status_change') {
            $msg = strtolower($l['message']);
            foreach ($stages as $s) {
                if (strpos($msg, $s) !== false) {
                    $actual_stage = $s;
                    break 2;
                }
            }
        }
    }
} else {
    $actual_stage = in_array($status, $stages) ? $status : 'draft';
}

$currentStageIndex = array_search($actual_stage, $stages);
if ($currentStageIndex === false) $currentStageIndex = 0;

$nextStage = $currentStageIndex < (count($stages) - 1) ? $stages[$currentStageIndex + 1] : null;

$styles = [
    'draft' => 'bg-gray-50 text-gray-600 border-gray-200',
    'measurements taken' => 'bg-blue-50 text-blue-600 border-blue-200',
    'fabric received' => 'bg-indigo-50 text-indigo-600 border-indigo-200',
    'cutting' => 'bg-purple-50 text-purple-600 border-purple-200',
    'sewing' => 'bg-amber-50 text-amber-600 border-amber-200',
    'first fitting' => 'bg-orange-50 text-orange-600 border-orange-200',
    'alterations' => 'bg-rose-50 text-rose-600 border-rose-200',
    'quality check' => 'bg-teal-50 text-teal-600 border-teal-200',
    'ready for pickup' => 'bg-emerald-50 text-emerald-600 border-emerald-200',
    'delivered' => 'bg-green-100 text-green-700 border-green-200',
    'completed' => 'bg-slate-100 text-slate-600 border-slate-200',
    'overdue' => 'bg-rose-50 text-rose-600 border-rose-200'
];
$statusStyle = $styles[$status] ?? $styles['draft'];

// Priority Color
$prio = strtolower($o['priority'] ?? 'normal');
$prioColor = 'text-slate';
$prioDot = 'bg-slate-400';
if ($prio === 'high' || $prio === 'urgent') {
    $prioColor = 'text-rose-600 font-bold';
    $prioDot = 'bg-rose-600';
}

// Financials Calculations
$total = (float)($o['total_amount'] ?? 0);
$discount = (float)($o['discount'] ?? 0);
$paid = (float)($o['amount_paid'] ?? 0);
$balance = max(0, $total - $discount - $paid);
?>

<div class="max-w-[900px] mx-auto pb-10">
    <?php if ($successMsg): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-[12px] flex items-center justify-between shadow-sm mb-6">
            <div class="flex items-center gap-3">
                <svg class="text-emerald-500" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                <span class="font-grotesk font-medium text-[14px]"><?= htmlspecialchars($successMsg) ?></span>
            </div>
        </div>
    <?php endif; ?>

    <a href="/app/orders" class="inline-flex items-center gap-2 text-[13px] text-slate font-grotesk hover:text-ink transition-colors mb-4">
        &larr; Back to orders
    </a>

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start mb-6 gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="font-serif text-[32px] font-normal leading-none text-ink m-0">Order <?= htmlspecialchars($o['order_number'] ?: '#' . $o['id']) ?></h1>
                <span class="text-[12px] font-grotesk <?= $statusStyle ?> px-3 py-1.5 rounded-lg border capitalize"><?= $status ?></span>
            </div>
            <p class="text-[13px] text-slate mt-2">
                Created <?= date('d M Y', strtotime($o['created_at'])) ?> &middot; 
                Due <?= $o['due_date'] ? date('d M Y', strtotime($o['due_date'])) : 'TBD' ?>
            </p>
        </div>
        <div class="flex items-center gap-2.5">
            <button class="bg-white text-ink border border-paper-dark font-grotesk font-semibold text-[13px] px-4 py-2.5 rounded-[10px] hover:bg-paper transition-colors">Edit</button>
            <?php if ($nextStage && !$isOverdue && !in_array($status, ['delivered', 'completed'])): ?>
                <form action="/app/orders/<?= $o['uuid'] ?>/status" method="POST" class="inline-block m-0">
                    <input type="hidden" name="status" value="<?= htmlspecialchars($nextStage) ?>" />
                    <button type="submit" class="bg-iris text-white border-none font-grotesk font-semibold text-[13px] px-4 py-2.5 rounded-[10px] hover:bg-iris-dark transition-colors cursor-pointer">
                        Mark <?= ucwords($nextStage) ?>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_320px] gap-4">
        
        <!-- Left Column -->
        <div class="flex flex-col gap-4">
            
            <!-- Design & details -->
            <div class="bg-white border border-paper-dark rounded-[16px] p-5 md:p-6 shadow-sm">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-grotesk font-semibold text-[15px] text-ink m-0">Design & details</h3>
                    
                    <form action="/app/orders/<?= $o['uuid'] ?>/status" method="POST" class="m-0 flex items-center gap-2">
                        <select name="status" onchange="this.form.submit()" class="bg-paper/50 border border-paper-dark rounded-lg px-2 py-1 text-[12px] outline-none focus:border-iris transition-colors appearance-none cursor-pointer">
                            <?php foreach ($stages as $s): ?>
                                <option value="<?= $s ?>" <?= $actual_stage === $s ? 'selected' : '' ?>><?= ucwords($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>
                <div class="grid grid-cols-[100px_1fr] sm:grid-cols-[120px_1fr] gap-4">
                    <!-- Image -->
                    <div class="aspect-[3/4] rounded-[10px] bg-paper-dark relative overflow-hidden flex items-end justify-center pb-2 border border-paper-dark">
                        <?php 
                        $refFile = null;
                        if (!empty($f)) {
                            foreach ($f as $file) {
                                if (preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $file['file_path'])) {
                                    $refFile = $file;
                                    break;
                                }
                            }
                        }
                        if ($refFile): ?>
                            <img src="<?= htmlspecialchars($refFile['secure_url']) ?>" class="absolute inset-0 w-full h-full object-cover" />
                            <a href="<?= htmlspecialchars($refFile['secure_url']) ?>" target="_blank" rel="noopener" class="relative z-10 font-mono text-[9px] text-slate bg-white px-1.5 py-0.5 rounded shadow-sm opacity-90 hover:opacity-100">
                                Open reference
                            </a>
                        <?php else: ?>
                            <div class="absolute inset-0 bg-paper/50"></div>
                            <span class="relative z-10 font-mono text-[9px] text-slate bg-white px-1.5 py-0.5 rounded shadow-sm opacity-90">no_design.jpg</span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Details list -->
                    <div class="text-[14px] leading-[1.9]">
                        <div class="flex justify-between border-b border-paper-dark/40 pb-1 mb-1">
                            <span class="text-slate">Item</span>
                            <span class="font-semibold text-ink"><?= htmlspecialchars($o['garment_type'] ?? 'N/A') ?> &times;<?= htmlspecialchars($o['quantity'] ?? '1') ?></span>
                        </div>
                        <div class="flex justify-between border-b border-paper-dark/40 pb-1 mb-1">
                            <span class="text-slate">Fabric</span>
                            <span class="text-ink text-right">Provided by customer</span>
                        </div>
                        <div class="flex justify-between border-b border-paper-dark/40 pb-1 mb-1">
                            <span class="text-slate">Priority</span>
                            <span class="inline-flex items-center gap-1.5 text-ink capitalize <?= $prioColor ?>">
                                <span class="w-2 h-2 rounded-full <?= $prioDot ?>"></span><?= htmlspecialchars($prio) ?>
                            </span>
                        </div>
                        <div class="flex justify-between border-b border-paper-dark/40 pb-1 mb-1">
                            <span class="text-slate">Assigned to</span>
                            <span class="text-ink"><?= htmlspecialchars($o['assigned_staff'] ?? 'Unassigned') ?></span>
                        </div>
                        <?php if (!empty($f) && count($f) > 1): ?>
                            <div class="flex justify-between items-center mt-2">
                                <span class="text-slate">Files</span>
                                <div class="flex gap-1.5">
                                    <?php foreach ($f as $index => $file): if ($index > 3) break; ?>
                                        <a href="<?= htmlspecialchars($file['secure_url']) ?>" target="_blank" rel="noopener" class="w-6 h-6 bg-paper border border-paper-dark rounded flex items-center justify-center text-[10px] text-slate hover:text-iris transition-colors" title="Open attachment">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (!empty($o['special_instructions'])): ?>
                    <div class="mt-4 p-3.5 bg-paper rounded-[10px] text-[13px] text-ink border border-paper-dark/50">
                        <span class="font-semibold text-slate">Note:</span> <?= nl2br(htmlspecialchars($o['special_instructions'])) ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Progress timeline -->
            <div class="bg-white border border-paper-dark rounded-[16px] p-5 md:p-6 shadow-sm">
                <h3 class="font-grotesk font-semibold text-[15px] text-ink m-0 mb-4">Progress timeline</h3>
                
                <div class="space-y-0">
                    <?php 
                        // Derive timeline steps based on actual stage
                        $timelineSteps = [
                            ['label' => 'Order placed', 'date' => date('d M', strtotime($o['created_at'])) . ' · deposit ₦'.number_format($paid).' received', 'active' => true],
                            ['label' => 'Cutting & sewing', 'date' => ($currentStageIndex >= 3 ? 'Started' : 'Pending'), 'active' => ($currentStageIndex >= 3)],
                            ['label' => 'Ready for pickup', 'date' => ($currentStageIndex >= 8 ? 'Client notified' : 'Pending'), 'active' => ($currentStageIndex >= 8)],
                            ['label' => 'Delivered', 'date' => ($currentStageIndex >= 9 ? 'Completed' : 'pending — balance ₦'.number_format($balance).' on pickup'), 'active' => ($currentStageIndex >= 9)],
                        ];
                    ?>
                    
                    <?php foreach ($timelineSteps as $i => $step): 
                        $isLast = $i === count($timelineSteps) - 1;
                        $dotColor = $step['active'] ? 'bg-iris' : 'bg-paper border border-slate/20';
                        $titleColor = $step['active'] ? 'text-ink' : 'text-slate';
                        $subColor = $step['active'] ? 'text-slate' : 'text-slate/60';
                    ?>
                        <div class="flex gap-3 <?= !$isLast ? 'pb-3.5' : '' ?> relative">
                            <?php if (!$isLast): ?>
                                <div class="absolute left-[4px] top-[14px] bottom-0 w-[2px] <?= $timelineSteps[$i+1]['active'] ? 'bg-iris' : 'bg-paper' ?>"></div>
                            <?php endif; ?>
                            
                            <div class="w-2.5 h-2.5 rounded-full mt-1.5 z-10 <?= $dotColor ?>"></div>
                            <div>
                                <div class="font-semibold text-[13px] <?= $titleColor ?>"><?= htmlspecialchars($step['label']) ?></div>
                                <div class="text-[12px] <?= $subColor ?>"><?= htmlspecialchars($step['date']) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if (!empty($logs)): ?>
                    <div class="mt-6 pt-4 border-t border-paper-dark/60">
                        <div class="text-[11px] font-grotesk uppercase tracking-widest text-slate font-semibold mb-3">Recent Activity</div>
                        <div class="space-y-3 max-h-[150px] overflow-y-auto pr-2 sf-scroll">
                            <?php foreach (array_slice($logs, 0, 5) as $log): ?>
                                <div class="flex gap-3">
                                    <div class="text-[12px] text-slate whitespace-nowrap mt-0.5"><?= date('M d', strtotime($log['created_at'])) ?></div>
                                    <div class="text-[12.5px] text-ink leading-snug"><?= htmlspecialchars($log['message']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
        </div>
        
        <!-- Right Column -->
        <div class="flex flex-col gap-4">
            
            <!-- Customer -->
            <div class="bg-white border border-paper-dark rounded-[16px] p-5 md:p-6 shadow-sm">
                <h3 class="font-grotesk font-semibold text-[15px] text-ink m-0 mb-4">Customer</h3>
                <div class="flex items-center gap-3">
                    <?php 
                        $cName = $c['name'] ?? 'Unknown';
                        $parts = explode(' ', trim($cName));
                        $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                    ?>
                    <div class="w-[42px] h-[42px] rounded-full bg-iris text-white flex items-center justify-center font-grotesk font-semibold shrink-0">
                        <?= htmlspecialchars($initials) ?>
                    </div>
                    <div class="min-w-0">
                        <div class="font-grotesk font-semibold text-[14px] text-ink truncate"><?= htmlspecialchars($cName) ?></div>
                        <div class="text-[12px] text-slate truncate"><?= htmlspecialchars($c['phone'] ?? 'No phone') ?></div>
                    </div>
                </div>
                <a href="/app/customers/<?= htmlspecialchars($c['uuid'] ?? '') ?>" class="inline-block mt-3.5 font-grotesk text-[13px] text-iris hover:underline cursor-pointer">
                    View full profile &rarr;
                </a>
            </div>
            
            <!-- Payment -->
            <div class="bg-white border border-paper-dark rounded-[16px] p-5 md:p-6 shadow-sm">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-grotesk font-semibold text-[15px] text-ink m-0">Payment</h3>
                    <button onclick="document.getElementById('discountModal').classList.remove('hidden')" class="text-[12px] text-slate hover:text-iris transition-colors border-b border-dashed border-slate/40 cursor-pointer">Apply discount</button>
                </div>
                
                <div class="flex justify-between text-[13px] py-1.5">
                    <span class="text-slate">Total</span>
                    <span class="font-grotesk font-medium text-ink">₦<?= number_format($total) ?></span>
                </div>
                <div class="flex justify-between text-[13px] py-1.5">
                    <span class="text-slate">Discount</span>
                    <span class="font-grotesk text-rose-600">−₦<?= number_format($discount) ?></span>
                </div>
                <div class="flex justify-between text-[13px] py-1.5 mb-1">
                    <span class="text-slate">Deposit paid</span>
                    <span class="font-grotesk text-emerald-600">−₦<?= number_format($paid) ?></span>
                </div>
                
                <div class="flex justify-between pt-3 border-t border-paper-dark mt-1 items-end">
                    <span class="font-grotesk font-semibold text-ink leading-tight">Balance</span>
                    <span class="font-grotesk font-bold text-[18px] leading-tight <?= $balance > 0 ? 'text-amber-600' : 'text-emerald-600' ?>">₦<?= number_format($balance) ?></span>
                </div>
                
                <button onclick="document.getElementById('paymentModal').classList.remove('hidden')" class="w-full mt-4 bg-white text-iris border border-paper-dark font-grotesk font-semibold text-[13px] p-2.5 rounded-[10px] hover:bg-paper transition-colors cursor-pointer">
                    Record Payment
                </button>
                
                <?php if (!empty($payments)): ?>
                    <a href="/app/orders/<?= $o['uuid'] ?>/receipt/<?= $payments[0]['uuid'] ?>" target="_blank" class="w-full inline-block text-center mt-2 bg-paper/50 text-slate border border-transparent font-grotesk font-medium text-[13px] p-2 rounded-[10px] hover:bg-paper hover:text-ink transition-colors">
                        View Receipt
                    </a>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</div>

<!-- Modals -->

<!-- Discount Modal -->
<div id="discountModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-ink/40 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm overflow-hidden border border-paper-dark">
        <form action="/app/orders/<?= $o['uuid'] ?>/discount" method="POST">
            <div class="p-6">
                <h3 class="font-serif text-2xl text-ink mb-2">Apply Discount</h3>
                <p class="text-[13px] text-slate mb-5">Enter the discount amount to subtract from the total cost.</p>
                
                <div>
                    <label class="block text-[12px] font-semibold text-ink mb-1.5">Discount Amount (₦)</label>
                    <input type="number" name="discount" step="100" min="0" max="<?= $total ?>" value="<?= $discount ?>" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-3 text-[14px] outline-none focus:border-iris transition-colors" />
                </div>
            </div>
            <div class="p-4 bg-paper/50 flex justify-end gap-3 border-t border-paper-dark">
                <button type="button" onclick="document.getElementById('discountModal').classList.add('hidden')" class="px-5 py-2 text-[13px] font-semibold text-slate hover:text-ink transition-colors cursor-pointer">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-iris text-white text-[13px] font-semibold rounded-lg hover:bg-iris-dark transition-colors cursor-pointer">Save Discount</button>
            </div>
        </form>
    </div>
</div>

<!-- Payment Modal -->
<div id="paymentModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-ink/40 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden border border-paper-dark">
        <form action="/app/orders/<?= $o['uuid'] ?>/payment" method="POST">
            <div class="p-6">
                <h3 class="font-serif text-2xl text-ink mb-2">Record Payment</h3>
                <p class="text-[13px] text-slate mb-5">Enter the details of the received payment.</p>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-[12px] font-semibold text-ink mb-1.5">Amount Received (₦) *</label>
                        <input type="number" name="amount" step="100" min="1" max="<?= $balance ?>" value="<?= $balance ?>" required class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-3 text-[14px] outline-none focus:border-iris transition-colors" />
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-ink mb-1.5">Payment Method *</label>
                        <select name="payment_method" required class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-3 text-[14px] outline-none focus:border-iris transition-colors appearance-none cursor-pointer">
                            <option value="cash">Cash</option>
                            <option value="bank transfer">Bank Transfer</option>
                            <option value="pos">POS</option>
                            <option value="card">Card</option>
                            <option value="mobile money">Mobile Money</option>
                            <option value="wallet">Wallet</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-ink mb-1.5">Reference Number (Optional)</label>
                        <input type="text" name="reference_number" placeholder="e.g. TXN-12345" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-3 text-[14px] outline-none focus:border-iris transition-colors" />
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-ink mb-1.5">Notes (Optional)</label>
                        <input type="text" name="notes" placeholder="Any extra details" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-3 text-[14px] outline-none focus:border-iris transition-colors" />
                    </div>
                </div>
            </div>
            <div class="p-4 bg-paper/50 flex justify-end gap-3 border-t border-paper-dark">
                <button type="button" onclick="document.getElementById('paymentModal').classList.add('hidden')" class="px-5 py-2 text-[13px] font-semibold text-slate hover:text-ink transition-colors cursor-pointer">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 text-white text-[13px] font-semibold rounded-lg hover:bg-emerald-700 transition-colors cursor-pointer">Record Payment</button>
            </div>
        </form>
    </div>
</div>
