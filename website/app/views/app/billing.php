<?php
$sub = $subscription ?? null;
$details = $billingDetails ?? null;
$plansList = $plans ?? [];
$invoicesList = $invoices ?? [];
?>

<div class="max-w-[1000px] mx-auto pb-10">
    <div class="mb-8">
        <h1 class="font-serif text-3xl md:text-[38px] text-ink mb-2 leading-none">Billing & Subscription</h1>
        <p class="text-slate text-[15px] font-grotesk max-w-2xl">Manage your active plan, view payment history, and update billing information.</p>
    </div>

    <!-- Current Plan -->
    <div class="bg-white border border-paper-dark rounded-3xl p-6 md:p-8 shadow-sm mb-8 flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-32 h-32 bg-iris/5 rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>
        <div>
            <div class="flex items-center gap-3 mb-2">
                <h3 class="font-serif text-2xl text-ink">Current Plan: <?= htmlspecialchars($sub['plan_name'] ?? 'Free') ?></h3>
                <span class="bg-emerald-100 text-emerald-700 font-bold font-grotesk text-[10px] uppercase tracking-widest px-2.5 py-1 rounded-full">Active</span>
            </div>
            <p class="text-[14px] text-slate font-grotesk">
                <?= $sub['plan_price'] > 0 ? "₦" . number_format($sub['plan_price'], 2) . " / month" : "Free Forever" ?>
            </p>
        </div>
        <div class="text-right">
            <button onclick="document.getElementById('plansSection').scrollIntoView({behavior: 'smooth'})" class="bg-iris text-white px-6 py-3 rounded-full font-grotesk font-medium text-[14px] hover:bg-iris/90 transition-colors shadow-sm">
                Change Plan
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
        <!-- Billing Details -->
        <div class="bg-white border border-paper-dark rounded-3xl p-6 md:p-8 shadow-sm">
            <h3 class="font-serif text-xl text-ink mb-4 pb-2 border-b border-paper-dark">Billing Details</h3>
            <form action="/app/billing/details" method="POST" class="space-y-4">
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Billing Address</label>
                    <textarea name="address" rows="3" class="w-full bg-white border border-paper-dark text-ink text-[14px] px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors"><?= htmlspecialchars($details['address'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Tax ID / VAT Number</label>
                    <input type="text" name="tax_id" value="<?= htmlspecialchars($details['tax_id'] ?? '') ?>" class="w-full bg-white border border-paper-dark text-ink text-[14px] px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors">
                </div>
                <button type="submit" class="bg-white border border-paper-dark text-ink px-5 py-2.5 rounded-full font-grotesk font-medium text-[13px] hover:bg-paper transition-colors w-full">Save Details</button>
            </form>
        </div>

        <!-- Preferences & Auto-renew -->
        <div class="bg-white border border-paper-dark rounded-3xl p-6 md:p-8 shadow-sm">
            <h3 class="font-serif text-xl text-ink mb-4 pb-2 border-b border-paper-dark">Preferences</h3>
            <form action="/app/billing/renew" method="POST" class="flex items-center justify-between p-4 bg-paper rounded-xl mb-4">
                <div>
                    <div class="font-grotesk font-semibold text-ink text-[14px]">Auto-Renew Plan</div>
                    <div class="text-[12px] text-slate">Automatically bill me each cycle</div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="auto_renew" value="1" onchange="this.form.submit()" class="sr-only peer" <?= ($sub['auto_renew'] ?? true) ? 'checked' : '' ?>>
                    <div class="w-11 h-6 bg-paper-dark peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                </label>
            </form>
            <p class="text-[13px] text-slate leading-relaxed">
                Your next billing date is <strong><?= $sub['end_date'] ? date('M d, Y', strtotime($sub['end_date'])) : 'Not Applicable' ?></strong>.
            </p>
        </div>
    </div>

    <!-- Available Plans -->
    <div id="plansSection" class="mb-10">
        <h3 class="font-serif text-2xl text-ink mb-6">Available Plans</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($plansList as $plan): 
                $isCurrent = ($sub['plan_id'] == $plan['id']);
            ?>
                <div class="bg-white border <?= $isCurrent ? 'border-iris ring-1 ring-iris' : 'border-paper-dark' ?> rounded-3xl p-6 shadow-sm relative">
                    <?php if ($isCurrent): ?>
                        <div class="absolute top-0 right-0 bg-iris text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-bl-xl rounded-tr-3xl">Current</div>
                    <?php endif; ?>
                    <h4 class="font-serif text-2xl text-ink mb-1"><?= htmlspecialchars($plan['name']) ?></h4>
                    <div class="font-grotesk text-3xl font-bold text-ink mb-4">
                        <?= $plan['price'] > 0 ? '₦' . number_format($plan['price'], 0) : 'Free' ?>
                        <?php if ($plan['price'] > 0): ?><span class="text-sm font-normal text-slate">/mo</span><?php endif; ?>
                    </div>
                    
                    <ul class="space-y-3 mb-6">
                        <?php foreach (explode(',', $plan['features']) as $feature): ?>
                            <li class="flex items-start gap-2 text-[14px] text-slate font-grotesk">
                                <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <?= htmlspecialchars(trim($feature)) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <?php if (!$isCurrent): ?>
                        <form action="/app/billing/plan" method="POST">
                            <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                            <button class="w-full bg-paper text-ink hover:bg-iris hover:text-white transition-colors rounded-xl py-3 font-grotesk font-semibold text-[14px]">
                                <?= $plan['price'] > ($sub['plan_price'] ?? 0) ? 'Upgrade to ' . $plan['name'] : 'Downgrade to ' . $plan['name'] ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="w-full bg-paper/50 text-slate text-center rounded-xl py-3 font-grotesk font-semibold text-[14px] cursor-not-allowed">Active Plan</div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Invoices & Payment History -->
    <div class="bg-white border border-paper-dark rounded-3xl p-6 md:p-8 shadow-sm">
        <h3 class="font-serif text-xl text-ink mb-4 pb-2 border-b border-paper-dark">Payment History</h3>
        <?php if (empty($invoicesList)): ?>
            <p class="text-slate text-[13px] italic">No payment history available.</p>
        <?php else: ?>
            <!-- Desktop Table View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left font-grotesk text-[13px]">
                    <thead class="text-slate border-b border-paper-dark text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="py-3 font-medium">Date</th>
                            <th class="py-3 font-medium">Amount</th>
                            <th class="py-3 font-medium">Status</th>
                            <th class="py-3 font-medium text-right">Invoice</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-paper-dark">
                        <?php foreach ($invoicesList as $inv): ?>
                            <tr>
                                <td class="py-3 text-ink"><?= date('M d, Y', strtotime($inv['created_at'])) ?></td>
                                <td class="py-3 font-semibold text-ink">₦<?= number_format($inv['amount'], 2) ?></td>
                                <td class="py-3">
                                    <?php if ($inv['status'] === 'paid'): ?>
                                        <span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded text-[10px] uppercase font-bold tracking-widest">Paid</span>
                                    <?php else: ?>
                                        <span class="bg-rose-100 text-rose-700 px-2 py-1 rounded text-[10px] uppercase font-bold tracking-widest"><?= htmlspecialchars($inv['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 text-right">
                                    <a href="/app/billing/receipt/<?= htmlspecialchars($inv['uuid']) ?>" class="text-iris hover:underline font-medium text-[12px]" target="_blank" rel="noopener">View Receipt</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile List View -->
            <div class="block md:hidden divide-y divide-paper-dark">
                <?php foreach ($invoicesList as $inv): ?>
                    <div class="py-3.5 first:pt-0 last:pb-0">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="font-grotesk font-semibold text-ink text-[14px]">₦<?= number_format($inv['amount'], 2) ?></span>
                            <?php if ($inv['status'] === 'paid'): ?>
                                <span class="bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded text-[10px] uppercase font-bold tracking-wider">Paid</span>
                            <?php else: ?>
                                <span class="bg-rose-100 text-rose-700 px-2 py-0.5 rounded text-[10px] uppercase font-bold tracking-wider"><?= htmlspecialchars($inv['status']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="flex items-center justify-between text-[12.5px] text-slate">
                            <span><?= date('M d, Y', strtotime($inv['created_at'])) ?></span>
                            <a href="/app/billing/receipt/<?= htmlspecialchars($inv['uuid']) ?>" class="text-iris font-semibold hover:underline" target="_blank" rel="noopener">Receipt →</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
