<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <h1 class="font-serif text-3xl md:text-[38px] text-ink mb-2 leading-none">Audit Logs</h1>
        <p class="text-slate text-[15px] font-grotesk">Review platform-wide activity logs across all studios.</p>
    </div>

    <div class="bg-white border border-paper-dark rounded-3xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left font-grotesk text-[13px]">
                <thead class="text-slate border-b border-paper-dark text-[11px] uppercase tracking-wider bg-paper">
                    <tr>
                        <th class="py-3 px-6 font-medium">Timestamp</th>
                        <th class="py-3 px-6 font-medium">Studio</th>
                        <th class="py-3 px-6 font-medium">User</th>
                        <th class="py-3 px-6 font-medium">Action</th>
                        <th class="py-3 px-6 font-medium w-1/3">Description</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paper-dark">
                    <?php foreach ($logs as $log): ?>
                        <tr class="hover:bg-paper transition-colors">
                            <td class="py-3 px-6 text-slate whitespace-nowrap"><?= date('M d, g:i A', strtotime($log['created_at'])) ?></td>
                            <td class="py-3 px-6 font-semibold text-ink whitespace-nowrap"><?= htmlspecialchars($log['studio_name'] ?? 'Unknown Studio') ?></td>
                            <td class="py-3 px-6 font-medium text-slate whitespace-nowrap"><?= htmlspecialchars($log['first_name'] . ' ' . $log['last_name']) ?></td>
                            <td class="py-3 px-6 font-semibold text-iris whitespace-nowrap"><?= htmlspecialchars($log['action']) ?></td>
                            <td class="py-3 px-6 text-slate"><?= htmlspecialchars($log['description'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
