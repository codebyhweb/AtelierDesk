<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <h1 class="font-serif text-3xl md:text-[38px] text-ink mb-2 leading-none">Support Tickets</h1>
        <p class="text-slate text-[15px] font-grotesk">Manage incoming support requests from studios.</p>
    </div>

    <div class="bg-white border border-paper-dark rounded-3xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left font-grotesk text-[14px]">
                <thead class="text-slate border-b border-paper-dark text-[11px] uppercase tracking-wider bg-paper">
                    <tr>
                        <th class="py-4 px-6 font-medium">Ticket ID</th>
                        <th class="py-4 px-6 font-medium">Studio</th>
                        <th class="py-4 px-6 font-medium">Subject</th>
                        <th class="py-4 px-6 font-medium w-1/3">Message</th>
                        <th class="py-4 px-6 font-medium">Status</th>
                        <th class="py-4 px-6 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paper-dark">
                    <?php if(empty($tickets)): ?>
                        <tr><td colspan="6" class="py-8 text-center text-slate">No support tickets found.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($tickets as $ticket): ?>
                    <tr class="hover:bg-paper transition-colors">
                        <td class="py-4 px-6 text-slate font-mono text-[12px]">#<?= str_pad($ticket['id'], 5, '0', STR_PAD_LEFT) ?></td>
                        <td class="py-4 px-6 font-semibold text-ink"><?= htmlspecialchars($ticket['studio_name']) ?></td>
                        <td class="py-4 px-6 font-medium text-ink"><?= htmlspecialchars($ticket['subject']) ?></td>
                        <td class="py-4 px-6 text-slate text-[13px]"><div class="line-clamp-2" title="<?= htmlspecialchars($ticket['message']) ?>"><?= htmlspecialchars($ticket['message']) ?></div></td>
                        <td class="py-4 px-6">
                            <?php if ($ticket['status'] === 'open'): ?>
                                <span class="bg-amber-100 text-amber-700 px-2 py-1 rounded text-[10px] uppercase font-bold tracking-widest flex items-center w-max gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Open
                                </span>
                            <?php else: ?>
                                <span class="bg-slate-100 text-slate-700 px-2 py-1 rounded text-[10px] uppercase font-bold tracking-widest flex items-center w-max gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span> Closed
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <?php if ($ticket['status'] === 'open'): ?>
                            <form action="/manage/support/close" method="POST" class="inline-block">
                                <input type="hidden" name="ticket_id" value="<?= $ticket['id'] ?>">
                                <button class="text-iris hover:underline text-[13px] font-medium">Mark Closed</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
