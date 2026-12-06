<?php
$pendingList = $pending ?? [];
$inProgressList = $in_progress ?? [];
$completedList = $completed ?? [];
$staffListItems = $staffList ?? [];
$activeOrdersList = $activeOrders ?? [];
$role = $userRole ?? 'tailor';
$canAssign = in_array($role, ['owner', 'manager']);
?>

<div class="max-w-[1400px] mx-auto pb-10 h-[calc(100vh-140px)] flex flex-col">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-8 shrink-0">
        <div>
            <h1 class="font-serif text-3xl md:text-[38px] text-ink mb-2 leading-none">Tasks</h1>
            <p class="text-slate text-[15px] font-grotesk">Track and manage studio workflow.</p>
        </div>
        <div class="flex items-center gap-3">
            <?php if ($canAssign): ?>
            <button onclick="openModal('addTaskModal')" class="bg-iris hover:bg-iris-dark text-white font-grotesk font-semibold text-[13px] px-5 py-2.5 rounded-xl shadow-sm transition-colors flex items-center gap-2">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Assign Task
            </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Kanban Board -->
    <div class="flex-1 flex gap-6 overflow-x-auto sf-scroll pb-4 items-start">
        
        <!-- Pending Column -->
        <div class="w-80 shrink-0 bg-paper-dark/30 rounded-2xl flex flex-col max-h-full border border-paper-dark/50">
            <div class="px-4 py-3 border-b border-paper-dark/50 flex justify-between items-center">
                <h3 class="font-grotesk font-bold text-[13px] text-ink uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span> Pending
                </h3>
                <span class="text-xs font-semibold text-slate bg-white px-2 py-0.5 rounded-full shadow-sm"><?= count($pendingList) ?></span>
            </div>
            <div class="p-3 overflow-y-auto sf-scroll flex-1 space-y-3">
                <?php foreach ($pendingList as $t): ?>
                    <?= renderTaskCard($t) ?>
                <?php endforeach; ?>
                <?php if(empty($pendingList)): ?>
                    <div class="p-4 text-center text-xs text-slate italic bg-white/50 rounded-xl border border-dashed border-paper-dark">No pending tasks</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- In Progress Column -->
        <div class="w-80 shrink-0 bg-paper-dark/30 rounded-2xl flex flex-col max-h-full border border-paper-dark/50">
            <div class="px-4 py-3 border-b border-paper-dark/50 flex justify-between items-center">
                <h3 class="font-grotesk font-bold text-[13px] text-ink uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span> In Progress
                </h3>
                <span class="text-xs font-semibold text-slate bg-white px-2 py-0.5 rounded-full shadow-sm"><?= count($inProgressList) ?></span>
            </div>
            <div class="p-3 overflow-y-auto sf-scroll flex-1 space-y-3">
                <?php foreach ($inProgressList as $t): ?>
                    <?= renderTaskCard($t) ?>
                <?php endforeach; ?>
                <?php if(empty($inProgressList)): ?>
                    <div class="p-4 text-center text-xs text-slate italic bg-white/50 rounded-xl border border-dashed border-paper-dark">No active tasks</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Completed Column -->
        <div class="w-80 shrink-0 bg-paper-dark/30 rounded-2xl flex flex-col max-h-full border border-paper-dark/50">
            <div class="px-4 py-3 border-b border-paper-dark/50 flex justify-between items-center">
                <h3 class="font-grotesk font-bold text-[13px] text-ink uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Completed
                </h3>
                <span class="text-xs font-semibold text-slate bg-white px-2 py-0.5 rounded-full shadow-sm"><?= count($completedList) ?></span>
            </div>
            <div class="p-3 overflow-y-auto sf-scroll flex-1 space-y-3">
                <?php foreach ($completedList as $t): ?>
                    <?= renderTaskCard($t) ?>
                <?php endforeach; ?>
                <?php if(empty($completedList)): ?>
                    <div class="p-4 text-center text-xs text-slate italic bg-white/50 rounded-xl border border-dashed border-paper-dark">No completed tasks</div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?php
function renderTaskCard($t) {
    $isOverdue = $t['deadline'] && $t['deadline'] < date('Y-m-d') && $t['status'] !== 'completed';
    $ob = ob_start();
?>
    <div class="bg-white p-4 rounded-xl shadow-sm border border-paper-dark hover:shadow-md transition-shadow cursor-pointer relative group">
        <div class="flex justify-between items-start mb-2">
            <div class="font-semibold text-[14px] text-ink leading-snug pr-4"><?= htmlspecialchars($t['title']) ?></div>
            <!-- Update Status Dropdown -->
            <div class="relative">
                <button onclick="toggleDropdown('drop_<?= $t['uuid'] ?>')" class="text-slate hover:text-ink"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg></button>
                <div id="drop_<?= $t['uuid'] ?>" class="hidden absolute right-0 mt-1 w-36 bg-white rounded-xl shadow-lg border border-paper-dark py-1 z-10">
                    <form action="/app/tasks/<?= $t['uuid'] ?>/status" method="POST">
                        <?php if($t['status'] !== 'pending'): ?><button type="submit" name="status" value="pending" class="w-full text-left px-4 py-2 text-xs hover:bg-paper">Mark Pending</button><?php endif; ?>
                        <?php if($t['status'] !== 'in_progress'): ?><button type="submit" name="status" value="in_progress" class="w-full text-left px-4 py-2 text-xs hover:bg-paper">Mark In Progress</button><?php endif; ?>
                        <?php if($t['status'] !== 'completed'): ?><button type="submit" name="status" value="completed" class="w-full text-left px-4 py-2 text-xs hover:bg-paper">Mark Completed</button><?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
        
        <?php if ($t['order_number']): ?>
            <div class="text-[11px] text-iris font-semibold mb-3 bg-iris/5 inline-block px-2 py-0.5 rounded">Order: <?= $t['order_number'] ?></div>
        <?php endif; ?>

        <div class="flex justify-between items-end mt-4">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-full bg-terracotta flex items-center justify-center text-white text-[9px] font-bold" title="Assigned to <?= htmlspecialchars($t['first_name']) ?>">
                    <?= strtoupper(substr($t['first_name'], 0, 1) . substr($t['last_name'], 0, 1)) ?>
                </div>
                <span class="text-[11px] text-slate font-medium truncate max-w-[80px]"><?= htmlspecialchars($t['first_name']) ?></span>
            </div>
            <?php if ($t['deadline']): ?>
                <div class="flex items-center gap-1 text-[11px] font-semibold <?= $isOverdue ? 'text-rose-500' : 'text-slate' ?>">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    <?= date('M d', strtotime($t['deadline'])) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php
    return ob_get_clean();
}
?>

<!-- Add Task Modal -->
<?php if ($canAssign): ?>
<div id="addTaskModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-ink/40 backdrop-blur-sm p-4 sf-scroll overflow-y-auto py-10">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden m-auto">
        <form action="/app/tasks" method="POST">
            <div class="p-6">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="font-serif text-2xl text-ink">Assign New Task</h3>
                    <button type="button" onclick="closeModal('addTaskModal')" class="text-slate hover:text-ink"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-[12px] font-semibold text-ink mb-1.5">Task Description *</label>
                        <input type="text" name="title" required placeholder="e.g. Cut Agbada Material" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-3 text-[14px] outline-none focus:border-iris transition-colors" />
                    </div>

                    <div>
                        <label class="block text-[12px] font-semibold text-ink mb-1.5">Assign To *</label>
                        <select name="assigned_to" required class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-3 text-[14px] outline-none focus:border-iris transition-colors appearance-none">
                            <?php foreach ($staffListItems as $st): ?>
                                <option value="<?= $st['id'] ?>"><?= htmlspecialchars($st['first_name'] . ' ' . $st['last_name'] . ' (' . ucfirst($st['role']) . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[12px] font-semibold text-ink mb-1.5">Related Order (Optional)</label>
                            <select name="order_id" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-3 text-[14px] outline-none focus:border-iris transition-colors appearance-none">
                                <option value="">-- None --</option>
                                <?php foreach ($activeOrdersList as $ord): ?>
                                    <option value="<?= $ord['id'] ?>"><?= $ord['order_number'] ?> - <?= htmlspecialchars($ord['garment_type']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[12px] font-semibold text-ink mb-1.5">Deadline</label>
                            <input type="date" name="deadline" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-3 text-[14px] outline-none focus:border-iris transition-colors" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-4 bg-paper/50 flex justify-end gap-3 border-t border-paper-dark">
                <button type="button" onclick="closeModal('addTaskModal')" class="px-5 py-2 text-[13px] font-semibold text-slate hover:text-ink transition-colors">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-iris text-white text-[13px] font-semibold rounded-lg hover:bg-iris-dark transition-colors">Assign Task</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
}
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}
function toggleDropdown(id) {
    document.getElementById(id).classList.toggle('hidden');
}
// Close dropdowns on click outside
document.addEventListener('click', (e) => {
    if (!e.target.closest('.relative')) {
        document.querySelectorAll('[id^="drop_"]').forEach(d => d.classList.add('hidden'));
    }
});
</script>
