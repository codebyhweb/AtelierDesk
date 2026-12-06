<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <h1 class="font-serif text-3xl md:text-[38px] text-ink mb-2 leading-none">Announcements</h1>
        <p class="text-slate text-[15px] font-grotesk">Broadcast messages to all studio owners' dashboards.</p>
    </div>

    <?php if ($success = session()->getFlash('success')): ?>
        <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-4 rounded-xl mb-6 font-grotesk text-[14px]">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Create Announcement Form -->
        <div class="md:col-span-1">
            <div class="bg-white border border-paper-dark rounded-3xl shadow-sm p-6">
                <h3 class="font-serif text-2xl text-ink mb-4 pb-2 border-b border-paper-dark">New Broadcast</h3>
                <form action="/manage/announcements" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Title</label>
                        <input type="text" name="title" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors" required>
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Message Content</label>
                        <textarea name="content" rows="4" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors" required></textarea>
                    </div>
                    <button type="submit" class="bg-iris text-white px-5 py-2.5 rounded-xl font-grotesk font-medium text-[13px] hover:bg-iris/90 transition-colors w-full shadow-sm">Publish Broadcast</button>
                </form>
            </div>
        </div>

        <!-- Past Announcements -->
        <div class="md:col-span-2">
            <div class="bg-white border border-paper-dark rounded-3xl shadow-sm overflow-hidden flex flex-col h-full">
                <h3 class="font-serif text-2xl text-ink p-6 pb-4 border-b border-paper-dark">Published Announcements</h3>
                <div class="flex-1 overflow-auto">
                    <?php if (empty($announcements)): ?>
                        <div class="p-8 text-center text-slate text-[14px] font-grotesk">No announcements yet.</div>
                    <?php else: ?>
                        <div class="divide-y divide-paper-dark">
                            <?php foreach ($announcements as $a): ?>
                            <div class="p-6 hover:bg-paper transition-colors">
                                <div class="flex items-start justify-between mb-2">
                                    <h4 class="font-grotesk font-bold text-[15px] text-ink"><?= htmlspecialchars($a['title']) ?></h4>
                                    <span class="text-[11px] text-slate font-mono whitespace-nowrap ml-4"><?= date('M d, Y', strtotime($a['created_at'])) ?></span>
                                </div>
                                <p class="text-[14px] text-slate leading-relaxed font-grotesk"><?= nl2br(htmlspecialchars($a['content'])) ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
