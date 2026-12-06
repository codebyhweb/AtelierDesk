<?php
$staff = $staffMembers ?? [];
$daysList = $days ?? [];
$eventsByDate = $eventsByDate ?? [];
$monthName = $monthName ?? date('F Y');
$deliveriesThisWeek = $deliveriesThisWeek ?? 0;
$viewMode = $viewMode ?? 'week';
$y = $y ?? date('Y');
$m = $m ?? date('m');
$w = $w ?? date('W');
$staffFilter = $staffFilter ?? '';

// Helpers for pagination
if ($viewMode === 'week') {
    $prevW = $w - 1;
    $prevY = $y;
    if ($prevW < 1) {
        $prevW = 52;
        $prevY--;
    }
    $nextW = $w + 1;
    $nextY = $y;
    if ($nextW > 52) {
        $nextW = 1;
        $nextY++;
    }
    $prevUrl = "?view=week&w={$prevW}&y={$prevY}&staff=" . urlencode($staffFilter);
    $nextUrl = "?view=week&w={$nextW}&y={$nextY}&staff=" . urlencode($staffFilter);
} else {
    $prevM = $m - 1;
    $prevY = $y;
    if ($prevM < 1) {
        $prevM = 12;
        $prevY--;
    }
    $nextM = $m + 1;
    $nextY = $y;
    if ($nextM > 12) {
        $nextM = 1;
        $nextY++;
    }
    $prevUrl = "?view=month&m={$prevM}&y={$prevY}&staff=" . urlencode($staffFilter);
    $nextUrl = "?view=month&m={$nextM}&y={$nextY}&staff=" . urlencode($staffFilter);
}
?>

<div class="max-w-[1400px] mx-auto pb-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-8">
        <div>
            <h1 class="font-serif text-3xl md:text-[38px] text-ink mb-2 leading-none">Calendar</h1>
            <p class="text-slate text-[15px] font-grotesk"><?= htmlspecialchars($monthName) ?> &middot; <?= $deliveriesThisWeek ?> deliveries this week</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex gap-2">
                <a href="?view=month&m=<?= $m ?>&y=<?= $y ?>&staff=<?= urlencode($staffFilter) ?>" class="font-grotesk text-[13px] px-4 py-2 rounded-full cursor-pointer transition-colors <?= $viewMode === 'month' ? 'bg-ink text-white' : 'bg-white border border-paper-dark text-slate hover:bg-paper' ?>">Month</a>
                <a href="?view=week&w=<?= $w ?>&y=<?= $y ?>&staff=<?= urlencode($staffFilter) ?>" class="font-grotesk text-[13px] px-4 py-2 rounded-full cursor-pointer transition-colors <?= $viewMode === 'week' ? 'bg-ink text-white' : 'bg-white border border-paper-dark text-slate hover:bg-paper' ?>">Week</a>
            </div>
            
            <form method="GET" class="flex gap-2 items-center" id="filterForm">
                <input type="hidden" name="view" value="<?= $viewMode ?>">
                <?php if ($viewMode === 'month'): ?>
                    <input type="hidden" name="m" value="<?= $m ?>">
                    <input type="hidden" name="y" value="<?= $y ?>">
                <?php else: ?>
                    <input type="hidden" name="w" value="<?= $w ?>">
                    <input type="hidden" name="y" value="<?= $y ?>">
                <?php endif; ?>
                
                <select name="staff" class="bg-white border border-paper-dark text-ink text-[13px] font-medium font-grotesk px-4 py-2 rounded-full shadow-sm outline-none focus:border-iris transition-colors appearance-none pr-8 relative" onchange="document.getElementById('filterForm').submit();">
                    <option value="">All Staff</option>
                    <?php foreach ($staff as $s): ?>
                        <option value="<?= htmlspecialchars($s['assigned_staff']) ?>" <?= $staffFilter === $s['assigned_staff'] ? 'selected' : '' ?>><?= htmlspecialchars($s['assigned_staff']) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
            
            <div class="flex gap-1 ml-2">
                <a href="<?= $prevUrl ?>" class="p-2 bg-white border border-paper-dark rounded-lg hover:bg-paper text-slate"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg></a>
                <a href="<?= $nextUrl ?>" class="p-2 bg-white border border-paper-dark rounded-lg hover:bg-paper text-slate"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
            </div>
        </div>
    </div>

    <div class="bg-white border border-paper-dark rounded-2xl p-6 shadow-sm">
        <?php if ($viewMode === 'month'): ?>
            <div class="grid grid-cols-7 gap-2 font-grotesk text-[11px] uppercase tracking-wider text-slate mb-3 px-1">
                <div>Mon</div>
                <div>Tue</div>
                <div>Wed</div>
                <div>Thu</div>
                <div>Fri</div>
                <div>Sat</div>
                <div>Sun</div>
            </div>
            
            <div class="grid grid-cols-7 gap-2">
                <?php foreach ($daysList as $d): 
                    $dateStr = $d['date'];
                    $events = $eventsByDate[$dateStr] ?? [];
                    
                    $borderClass = 'border-paper-dark/50';
                    $bgClass = 'bg-transparent';
                    $textClass = $d['is_current_month'] ? 'text-ink' : 'text-slate/50';
                    $fontWeight = 'font-normal';
                    
                    if ($d['is_today']) {
                        $borderClass = 'border-iris border-2';
                        $bgClass = 'bg-iris/5';
                        $textClass = 'text-iris';
                        $fontWeight = 'font-bold';
                    }
                ?>
                    <div class="min-h-[96px] border <?= $borderClass ?> rounded-xl p-2 <?= $bgClass ?> transition-colors hover:border-iris/50 flex flex-col gap-1 dropzone" data-date="<?= $dateStr ?>" ondragover="allowDrop(event)" ondrop="drop(event)" ondragenter="dragEnter(event)" ondragleave="dragLeave(event)">
                        <div class="font-grotesk text-[13px] <?= $fontWeight ?> <?= $textClass ?> mb-1 px-1"><?= $d['day'] ?></div>
                        
                        <?php foreach ($events as $ev): 
                            $status = strtolower($ev['status'] ?? 'draft');
                            $isActive = !in_array($status, ['delivered', 'completed']);
                            $isOverdue = ($isActive && $ev['due_date'] < date('Y-m-d'));
                            
                            $pillBg = 'bg-iris/10';
                            $pillText = 'text-iris';
                            
                            if ($isOverdue) {
                                $pillBg = 'bg-rose-100';
                                $pillText = 'text-rose-600';
                                $statusLabel = 'overdue';
                            } elseif ($status === 'completed' || $status === 'delivered') {
                                $pillBg = 'bg-emerald-100';
                                $pillText = 'text-emerald-700';
                                $statusLabel = 'completed';
                            } elseif ($ev['priority'] === 'urgent') {
                                $pillBg = 'bg-amber-100';
                                $pillText = 'text-amber-700';
                                $statusLabel = 'urgent';
                            } else {
                                $statusLabel = $ev['garment_type'];
                            }
                        ?>
                            <div class="text-[10px] <?= $pillBg ?> <?= $pillText ?> rounded-md px-1.5 py-0.5 cursor-pointer hover:opacity-80 transition-opacity truncate w-full" 
                                 draggable="true" 
                                 ondragstart="drag(event, '<?= $ev['uuid'] ?>')" 
                                 onclick="window.location.href='/app/orders/<?= $ev['uuid'] ?>'"
                                 title="<?= htmlspecialchars($ev['customer_name'] . ' - ' . $ev['garment_type']) ?>">
                                <?= htmlspecialchars(explode(' ', trim($ev['customer_name']))[0]) ?> &middot; <?= htmlspecialchars($statusLabel) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- WEEK VIEW -->
            <div class="grid grid-cols-1 md:grid-cols-7 gap-4 md:min-h-[600px]">
                <?php 
                $weekDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                foreach ($daysList as $idx => $d): 
                    $dateStr = $d['date'];
                    $events = $eventsByDate[$dateStr] ?? [];
                    
                    $borderClass = 'border-paper-dark/50';
                    $bgClass = 'bg-paper/20';
                    $textClass = 'text-ink';
                    $fontWeight = 'font-normal';
                    $dayNameClass = 'text-slate';
                    
                    if ($d['is_today']) {
                        $borderClass = 'border-iris border-2';
                        $bgClass = 'bg-iris/5';
                        $textClass = 'text-iris';
                        $fontWeight = 'font-bold';
                        $dayNameClass = 'text-iris font-semibold';
                    }
                ?>
                    <div class="flex flex-col min-h-[150px] md:h-full border <?= $borderClass ?> rounded-2xl <?= $bgClass ?> transition-colors dropzone" data-date="<?= $dateStr ?>" ondragover="allowDrop(event)" ondrop="drop(event)" ondragenter="dragEnter(event)" ondragleave="dragLeave(event)">
                        
                        <!-- Header -->
                        <div class="p-3 border-b border-paper-dark/50 flex flex-row md:flex-col items-center justify-between md:justify-center">
                            <span class="font-grotesk text-[13px] md:text-[11px] uppercase tracking-wider <?= $dayNameClass ?> md:mb-1"><?= $weekDays[$idx] ?></span>
                            <span class="font-serif text-2xl md:text-3xl <?= $textClass ?> <?= $fontWeight ?>"><?= $d['day'] ?></span>
                        </div>
                        
                        <!-- Events Area -->
                        <div class="p-3 flex-1 overflow-y-auto sf-scroll flex flex-col gap-2">
                            <?php if(empty($events)): ?>
                                <div class="text-center text-slate/40 text-[11px] font-grotesk uppercase tracking-wider py-2 hidden md:block">No events</div>
                            <?php endif; ?>
                            <?php foreach ($events as $ev): 
                                $status = strtolower($ev['status'] ?? 'draft');
                                $isActive = !in_array($status, ['delivered', 'completed']);
                                $isOverdue = ($isActive && $ev['due_date'] < date('Y-m-d'));
                                
                                $pillBorder = 'border-iris/20';
                                $pillBg = 'bg-white';
                                $pillTitle = 'text-ink';
                                $pillSub = 'text-slate';
                                $badgeBg = 'bg-iris/10';
                                $badgeText = 'text-iris';
                                
                                if ($isOverdue) {
                                    $pillBorder = 'border-rose-200';
                                    $badgeBg = 'bg-rose-100';
                                    $badgeText = 'text-rose-600';
                                    $statusLabel = 'overdue';
                                } elseif ($status === 'completed' || $status === 'delivered') {
                                    $pillBorder = 'border-emerald-200';
                                    $badgeBg = 'bg-emerald-100';
                                    $badgeText = 'text-emerald-700';
                                    $statusLabel = 'completed';
                                } elseif ($ev['priority'] === 'urgent') {
                                    $pillBorder = 'border-amber-200';
                                    $badgeBg = 'bg-amber-100';
                                    $badgeText = 'text-amber-700';
                                    $statusLabel = 'urgent';
                                } else {
                                    $statusLabel = $ev['garment_type'];
                                }
                            ?>
                                <div class="border <?= $pillBorder ?> <?= $pillBg ?> rounded-xl p-3 shadow-sm cursor-pointer hover:shadow transition-shadow group relative"
                                     draggable="true" 
                                     ondragstart="drag(event, '<?= $ev['uuid'] ?>')" 
                                     onclick="window.location.href='/app/orders/<?= $ev['uuid'] ?>'"
                                     title="<?= htmlspecialchars($ev['garment_type']) ?>">
                                    
                                    <div class="font-grotesk text-[13px] font-semibold <?= $pillTitle ?> mb-1 truncate leading-tight group-hover:text-iris transition-colors">
                                        <?= htmlspecialchars($ev['customer_name']) ?>
                                    </div>
                                    <div class="text-[10px] <?= $badgeBg ?> <?= $badgeText ?> rounded px-1.5 py-0.5 inline-block font-medium mb-2">
                                        <?= htmlspecialchars($statusLabel) ?>
                                    </div>
                                    <div class="flex items-center gap-1.5 mt-auto pt-2 border-t border-slate/10">
                                        <div class="w-4 h-4 rounded-full bg-slate flex items-center justify-center text-white text-[8px] font-bold">
                                            <?= strtoupper(substr($ev['assigned_staff'] ?? '?', 0, 1)) ?>
                                        </div>
                                        <span class="text-[10px] <?= $pillSub ?> truncate"><?= htmlspecialchars($ev['assigned_staff'] ?? 'Unassigned') ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
let draggedOrderUuid = null;

function drag(ev, uuid) {
    draggedOrderUuid = uuid;
    ev.dataTransfer.setData("text", uuid);
    ev.target.style.opacity = '0.5';
}

function allowDrop(ev) {
    ev.preventDefault();
}

function dragEnter(ev) {
    ev.preventDefault();
    let dropzone = ev.target.closest('.dropzone');
    if (dropzone) {
        dropzone.classList.add('bg-paper');
    }
}

function dragLeave(ev) {
    let dropzone = ev.target.closest('.dropzone');
    if (dropzone) {
        dropzone.classList.remove('bg-paper');
    }
}

function drop(ev) {
    ev.preventDefault();
    let dropzone = ev.target.closest('.dropzone');
    if (dropzone) {
        dropzone.classList.remove('bg-paper');
        let newDate = dropzone.getAttribute('data-date');
        
        if (draggedOrderUuid && newDate) {
            updateOrderDate(draggedOrderUuid, newDate);
        }
    }
}

document.addEventListener('dragend', function(ev) {
    ev.target.style.opacity = '1';
});

function updateOrderDate(uuid, newDate) {
    fetch('/app/calendar/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `id=${uuid}&date=${newDate}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            alert('Failed to update delivery date.');
        }
    })
    .catch(err => {
        console.error(err);
        alert('An error occurred.');
    });
}
</script>
