<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <h1 class="font-serif text-3xl md:text-[38px] text-ink mb-2 leading-none">Manage Businesses</h1>
        <p class="text-slate text-[15px] font-grotesk">Suspend accounts, review enterprise requests, and process refunds.</p>
    </div>

    <?php if ($success = session()->getFlash('success')): ?>
        <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-4 rounded-xl mb-6 font-grotesk text-[14px]">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <div class="bg-white border border-paper-dark rounded-3xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left font-grotesk text-[14px]">
                <thead class="text-slate border-b border-paper-dark text-[11px] uppercase tracking-wider bg-paper">
                    <tr>
                        <th class="py-4 px-6 font-medium">Studio Name</th>
                        <th class="py-4 px-6 font-medium">Owner</th>
                        <th class="py-4 px-6 font-medium">Current Plan</th>
                        <th class="py-4 px-6 font-medium">Status</th>
                        <th class="py-4 px-6 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paper-dark">
                    <?php foreach ($studios as $studio): ?>
                    <tr class="hover:bg-paper transition-colors">
                        <td class="py-4 px-6 font-semibold text-ink"><?= htmlspecialchars($studio['name']) ?></td>
                        <td class="py-4 px-6 text-slate"><?= htmlspecialchars($studio['first_name'] . ' ' . $studio['last_name']) ?><br><span class="text-[12px] opacity-70"><?= htmlspecialchars($studio['email']) ?></span></td>
                        <td class="py-4 px-6 font-medium"><?= htmlspecialchars($studio['plan_name'] ?? 'Free') ?></td>
                        <td class="py-4 px-6">
                            <?php if ($studio['status'] === 'active'): ?>
                                <span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded text-[10px] uppercase font-bold tracking-widest">Active</span>
                            <?php elseif ($studio['status'] === 'suspended'): ?>
                                <span class="bg-rose-100 text-rose-700 px-2 py-1 rounded text-[10px] uppercase font-bold tracking-widest">Suspended</span>
                            <?php elseif ($studio['status'] === 'pending_enterprise'): ?>
                                <span class="bg-amber-100 text-amber-700 px-2 py-1 rounded text-[10px] uppercase font-bold tracking-widest">Enterprise Pending</span>
                            <?php else: ?>
                                <span class="bg-slate-100 text-slate-700 px-2 py-1 rounded text-[10px] uppercase font-bold tracking-widest"><?= htmlspecialchars($studio['status'] ?? 'Unknown') ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6 text-right space-x-2">
                            <form action="/manage/businesses/status" method="POST" class="inline-block">
                                <input type="hidden" name="studio_id" value="<?= $studio['id'] ?>">
                                <?php if ($studio['status'] === 'active'): ?>
                                    <input type="hidden" name="status" value="suspended">
                                    <button class="text-rose-600 hover:underline text-[13px] font-medium">Suspend</button>
                                <?php else: ?>
                                    <input type="hidden" name="status" value="active">
                                    <button class="text-emerald-600 hover:underline text-[13px] font-medium">Restore</button>
                                <?php endif; ?>
                            </form>
                            <span class="text-paper-dark">|</span>
                            <button onclick="alert('Refund processed in mock environment.')" class="text-iris hover:underline text-[13px] font-medium">Refund</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
