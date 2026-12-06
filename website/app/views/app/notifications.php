<?php
$notifs = $notifications ?? [];
$unreadCount = $unread ?? 0;

function notifDotClass(string $type): string
{
    return match ($type) {
        'order', 'order_created', 'order_overdue', 'delivery_reminder' => 'bg-blue-500 ring-blue-50',
        'payment', 'payment_received' => 'bg-emerald-500 ring-emerald-50',
        'inventory', 'inventory_low' => 'bg-amber-500 ring-amber-50',
        'customer', 'customer_new', 'customers_imported' => 'bg-purple-500 ring-purple-50',
        default => 'bg-slate-400 ring-paper',
    };
}

function notifLink(array $n): string
{
    $d = $n['data'] ?? null;
    $t = $d['entity_type'] ?? null;
    $u = $d['entity_uuid'] ?? null;
    if ($t === 'order' && $u) {
        return '/app/orders/' . $u;
    }
    if ($t === 'customer' && $u) {
        return '/app/customers/' . $u;
    }
    if ($t === 'inventory' && $u) {
        return '/app/inventory';
    }
    return '';
}
?>

<div class="max-w-[900px] mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="font-serif text-3xl md:text-[38px] text-ink leading-none mb-2">Notifications</h1>
            <p class="text-slate text-[14px] font-grotesk">Alerts for orders, payments, customers and your studio.</p>
        </div>
        <?php if ($unreadCount > 0): ?>
            <form method="POST" action="/app/notifications/read" onsubmit="this.querySelector('button').disabled = true;">
                <button class="bg-iris text-white font-grotesk font-semibold text-[13px] px-5 py-2.5 rounded-full hover:bg-iris-dark transition-colors shadow-sm whitespace-nowrap">
                    Mark all as read
                </button>
            </form>
        <?php endif; ?>
    </div>

    <?php if (empty($notifs)): ?>
        <div class="bg-white border border-paper-dark rounded-3xl p-12 text-center shadow-sm">
            <div class="w-14 h-14 mx-auto rounded-full bg-paper flex items-center justify-center mb-4 text-slate">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
            </div>
            <h3 class="font-grotesk font-semibold text-[16px] text-ink mb-1">You're all caught up</h3>
            <p class="text-[14px] text-slate">Notifications for new orders, payments, customers and deliveries will show here.</p>
        </div>
    <?php else: ?>
        <div class="bg-white border border-paper-dark rounded-3xl overflow-hidden shadow-sm divide-y divide-paper-dark">
            <?php foreach ($notifs as $n): ?>
                <?php $link = notifLink($n); ?>
                <div class="p-4 md:p-5 hover:bg-paper/50 transition-colors <?= empty($n['is_read']) ? 'bg-iris/5' : '' ?>">
                    <div class="flex items-start gap-3">
                        <div class="mt-1 shrink-0">
                            <div class="w-2.5 h-2.5 rounded-full ring-4 <?= notifDotClass($n['type']) ?>"></div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-0.5">
                                <span class="font-grotesk font-semibold text-[14px] text-ink"><?= htmlspecialchars($n['title']) ?></span>
                                <?php if (empty($n['is_read'])): ?>
                                    <span class="bg-iris text-white text-[9px] px-2 py-0.5 rounded-full font-bold uppercase tracking-widest">New</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-[13px] text-slate leading-snug"><?= htmlspecialchars($n['message']) ?></p>
                            <div class="flex items-center gap-3 mt-2">
                                <span class="text-[11px] text-slate/70 font-medium"><?= htmlspecialchars($n['time_ago'] ?? '') ?></span>
                                <?php if ($link): ?>
                                    <a href="<?= $link ?>" class="text-[12px] font-grotesk font-semibold text-iris hover:underline">View details →</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
