<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <h1 class="font-serif text-3xl md:text-[38px] text-ink mb-2 leading-none">Platform Analytics</h1>
        <p class="text-slate text-[15px] font-grotesk">Monitor AtelierDesk's high-level health and growth metrics.</p>
    </div>

    <!-- KPIs -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white border border-paper-dark rounded-3xl p-6 shadow-sm relative overflow-hidden">
            <div class="absolute right-0 top-0 w-24 h-24 bg-iris/10 rounded-full blur-2xl -mr-8 -mt-8 pointer-events-none"></div>
            <div class="text-[12px] font-grotesk font-bold uppercase tracking-widest text-slate mb-2">Total Studios</div>
            <div class="font-serif text-4xl text-ink"><?= number_format($stats['studios']) ?></div>
            <div class="text-emerald-500 text-[13px] font-grotesk font-medium mt-2">↑ Active Growth</div>
        </div>
        <div class="bg-white border border-paper-dark rounded-3xl p-6 shadow-sm relative overflow-hidden">
            <div class="absolute right-0 top-0 w-24 h-24 bg-purple-500/10 rounded-full blur-2xl -mr-8 -mt-8 pointer-events-none"></div>
            <div class="text-[12px] font-grotesk font-bold uppercase tracking-widest text-slate mb-2">Total MRR</div>
            <div class="font-serif text-4xl text-ink">₦<?= number_format($stats['mrr'], 0) ?></div>
            <div class="text-emerald-500 text-[13px] font-grotesk font-medium mt-2">Monthly Recurring Rev.</div>
        </div>
        <div class="bg-white border border-paper-dark rounded-3xl p-6 shadow-sm relative overflow-hidden">
            <div class="absolute right-0 top-0 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl -mr-8 -mt-8 pointer-events-none"></div>
            <div class="text-[12px] font-grotesk font-bold uppercase tracking-widest text-slate mb-2">Garments Processed</div>
            <div class="font-serif text-4xl text-ink"><?= number_format($stats['orders']) ?></div>
            <div class="text-slate text-[13px] font-grotesk mt-2">Total platform orders</div>
        </div>
    </div>

    <!-- System Health (Mockup) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
        <div class="bg-white border border-paper-dark rounded-3xl p-6 shadow-sm">
            <h3 class="font-serif text-2xl text-ink mb-4 pb-2 border-b border-paper-dark">System Health</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="font-grotesk text-[14px] font-medium text-slate">Database Response</span>
                    <span class="text-[13px] font-mono text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md">12ms</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="font-grotesk text-[14px] font-medium text-slate">API Latency</span>
                    <span class="text-[13px] font-mono text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md">45ms</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="font-grotesk text-[14px] font-medium text-slate">Storage Used</span>
                    <span class="text-[13px] font-mono text-amber-600 bg-amber-50 px-2.5 py-1 rounded-md">68%</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="font-grotesk text-[14px] font-medium text-slate">DeepSeek API</span>
                    <span class="text-[13px] font-mono text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md">Operational</span>
                </div>
            </div>
        </div>

        <!-- Recent Studios -->
        <div class="bg-white border border-paper-dark rounded-3xl shadow-sm overflow-hidden flex flex-col">
            <h3 class="font-serif text-2xl text-ink p-6 pb-2 border-b border-paper-dark">Recent Signups</h3>
            <div class="flex-1 overflow-auto">
                <ul class="divide-y divide-paper-dark">
                    <?php foreach ($recentStudios as $studio): ?>
                    <li class="p-4 px-6 flex items-center justify-between hover:bg-paper transition-colors">
                        <div>
                            <div class="font-grotesk font-semibold text-[14px] text-ink"><?= htmlspecialchars($studio['name']) ?></div>
                            <div class="text-[12px] text-slate"><?= htmlspecialchars($studio['email']) ?></div>
                        </div>
                        <div class="text-[11px] font-mono text-slate"><?= date('M d', strtotime($studio['created_at'])) ?></div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
