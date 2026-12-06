<?php
$title = $title ?? 'Staff';
$staff = $staff ?? [];
$totalJobs = $totalJobs ?? 0;

$colors = [
    'bg-iris', 
    'bg-terracotta', 
    'bg-forest', 
    'bg-slate-dark',
    'bg-[#8D5B4C]',
    'bg-[#5C715E]'
];
?>

<div>
    <div class="flex justify-between items-end mb-5">
        <div>
            <h1 class="font-serif font-normal text-[32px] m-0 text-ink">Staff</h1>
            <p class="text-slate mt-1 mb-0 text-[14px]"><?= count($staff) ?> team members &middot; <?= $totalJobs ?> jobs assigned</p>
        </div>
        <button onclick="document.getElementById('addStaffModal').classList.remove('hidden')" class="bg-iris text-white border-none font-grotesk font-semibold text-[13px] py-2.5 px-4 rounded-[10px] cursor-pointer hover:bg-iris-dark transition-colors">
            + Invite staff
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        <?php foreach ($staff as $index => $member): 
            $initials = strtoupper(substr($member['first_name'], 0, 1) . substr($member['last_name'], 0, 1));
            $name = trim($member['first_name'] . ' ' . $member['last_name']);
            if (empty($name)) {
                $name = $member['email'];
                $initials = strtoupper(substr($name, 0, 2));
            }
            $roleLabel = ucfirst($member['role']);
            if ($member['role'] === 'owner') {
                $roleLabel = 'Owner &middot; Admin';
            }

            $colorClass = $colors[$index % count($colors)];
            
            $pctColor = 'text-forest';
            if ($member['on_time_pct'] < 90) {
                $pctColor = 'text-[#C99A3F]'; // yellow-ish
            }
            if ($member['on_time_pct'] < 80) {
                $pctColor = 'text-terracotta';
            }
        ?>
        <div onclick="openEditStaff('<?= htmlspecialchars($member['uuid']) ?>', '<?= htmlspecialchars($member['first_name']) ?>', '<?= htmlspecialchars($member['last_name']) ?>', '<?= htmlspecialchars($member['email']) ?>', '<?= htmlspecialchars($member['role']) ?>')" class="bg-white border border-paper-dark rounded-[16px] p-5 cursor-pointer hover:shadow-md transition-shadow relative">
            <div class="flex items-center gap-3.5 mb-4">
                <div class="w-[46px] h-[46px] rounded-full <?= $colorClass ?> text-white flex items-center justify-center font-grotesk font-semibold shrink-0">
                    <?= htmlspecialchars($initials) ?>
                </div>
                <div class="min-w-0">
                    <div class="font-grotesk font-semibold text-[15px] text-ink truncate"><?= htmlspecialchars($name) ?></div>
                    <div class="text-[12px] text-slate truncate"><?= htmlspecialchars($roleLabel) ?></div>
                </div>
            </div>
            
            <div class="flex justify-between text-[13px] py-2 border-t border-paper/60">
                <span class="text-slate">Jobs</span>
                <span class="font-grotesk font-semibold text-ink">
                    <?= $member['role'] === 'owner' && $member['active_jobs'] == 0 ? '—' : $member['active_jobs'] . ' active' ?>
                </span>
            </div>
            
            <div class="flex justify-between text-[13px] py-2">
                <span class="text-slate">On time</span>
                <span class="font-grotesk font-semibold <?= $pctColor ?>">
                    <?= $member['on_time_pct'] ?>%
                </span>
            </div>
            
            <?php if ($member['role'] !== 'owner'): ?>
            <div class="absolute top-4 right-4" onclick="event.stopPropagation();">
                <form action="/app/staff/delete/<?= htmlspecialchars($member['uuid']) ?>" method="POST" onsubmit="return confirm('Remove this staff member?');">
                    <button type="submit" class="text-slate hover:text-terracotta bg-transparent border-none cursor-pointer p-1 rounded hover:bg-paper transition-colors">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                    </button>
                </form>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Add Staff Modal -->
<div id="addStaffModal" class="hidden fixed inset-0 bg-ink/50 backdrop-blur-sm flex justify-center items-center z-50">
    <div class="bg-white rounded-[16px] w-[500px] max-w-[90%] overflow-hidden shadow-2xl">
        <div class="px-5 py-4 border-b border-paper flex justify-between items-center">
            <h2 class="font-serif text-[24px] text-ink m-0">Invite Staff</h2>
            <button onclick="document.getElementById('addStaffModal').classList.add('hidden')" class="text-slate hover:text-ink cursor-pointer bg-transparent border-none">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        
        <form method="POST" action="/app/staff" class="p-5">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-[13px] font-semibold text-ink mb-1.5">First Name</label>
                    <input type="text" name="first_name" required class="w-full bg-paper/30 border border-paper-dark rounded-[10px] px-3.5 py-2.5 font-grotesk text-[14px] text-ink focus:outline-none focus:border-iris transition-colors">
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-ink mb-1.5">Last Name</label>
                    <input type="text" name="last_name" required class="w-full bg-paper/30 border border-paper-dark rounded-[10px] px-3.5 py-2.5 font-grotesk text-[14px] text-ink focus:outline-none focus:border-iris transition-colors">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-[13px] font-semibold text-ink mb-1.5">Email Address</label>
                <input type="email" name="email" required class="w-full bg-paper/30 border border-paper-dark rounded-[10px] px-3.5 py-2.5 font-grotesk text-[14px] text-ink focus:outline-none focus:border-iris transition-colors">
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block text-[13px] font-semibold text-ink mb-1.5">Role</label>
                    <select name="role" class="w-full bg-paper/30 border border-paper-dark rounded-[10px] px-3.5 py-2.5 font-grotesk text-[14px] text-ink focus:outline-none focus:border-iris transition-colors appearance-none">
                        <option value="tailor">Tailor</option>
                        <option value="senior_tailor">Senior Tailor</option>
                        <option value="manager">Manager</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-ink mb-1.5">Temporary Password</label>
                    <input type="text" name="password" required value="AtelierDesk123" class="w-full bg-paper/30 border border-paper-dark rounded-[10px] px-3.5 py-2.5 font-grotesk text-[14px] text-ink focus:outline-none focus:border-iris transition-colors">
                </div>
            </div>
            
            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="document.getElementById('addStaffModal').classList.add('hidden')" class="px-4 py-2 rounded-[10px] font-grotesk font-semibold text-[13px] text-slate hover:bg-paper transition-colors cursor-pointer border-none bg-transparent">Cancel</button>
                <button type="submit" class="bg-iris text-white border-none font-grotesk font-semibold text-[13px] py-2 px-5 rounded-[10px] cursor-pointer hover:bg-iris-dark transition-colors shadow-sm">Send Invite</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Staff Modal -->
<div id="editStaffModal" class="hidden fixed inset-0 bg-ink/50 backdrop-blur-sm flex justify-center items-center z-50">
    <div class="bg-white rounded-[16px] w-[500px] max-w-[90%] overflow-hidden shadow-2xl">
        <div class="px-5 py-4 border-b border-paper flex justify-between items-center">
            <h2 class="font-serif text-[24px] text-ink m-0">Edit Staff</h2>
            <button onclick="document.getElementById('editStaffModal').classList.add('hidden')" class="text-slate hover:text-ink cursor-pointer bg-transparent border-none">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        
        <form method="POST" id="editStaffForm" class="p-5">
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-[13px] font-semibold text-ink mb-1.5">First Name</label>
                    <input type="text" name="first_name" id="edit_first_name" required class="w-full bg-paper/30 border border-paper-dark rounded-[10px] px-3.5 py-2.5 font-grotesk text-[14px] text-ink focus:outline-none focus:border-iris transition-colors">
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-ink mb-1.5">Last Name</label>
                    <input type="text" name="last_name" id="edit_last_name" required class="w-full bg-paper/30 border border-paper-dark rounded-[10px] px-3.5 py-2.5 font-grotesk text-[14px] text-ink focus:outline-none focus:border-iris transition-colors">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-[13px] font-semibold text-ink mb-1.5">Email Address</label>
                <input type="email" name="email" id="edit_email" required class="w-full bg-paper/30 border border-paper-dark rounded-[10px] px-3.5 py-2.5 font-grotesk text-[14px] text-ink focus:outline-none focus:border-iris transition-colors">
            </div>
            
            <div class="mb-5">
                <label class="block text-[13px] font-semibold text-ink mb-1.5">Role</label>
                <select name="role" id="edit_role" class="w-full bg-paper/30 border border-paper-dark rounded-[10px] px-3.5 py-2.5 font-grotesk text-[14px] text-ink focus:outline-none focus:border-iris transition-colors appearance-none">
                    <option value="owner">Owner / Admin</option>
                    <option value="tailor">Tailor</option>
                    <option value="senior_tailor">Senior Tailor</option>
                    <option value="manager">Manager</option>
                    <option value="bead_finishing">Bead & Finishing</option>
                </select>
            </div>
            
            <div class="flex justify-between items-center mt-4 pt-4 border-t border-paper/60">
                <div class="text-[12px] text-slate">Changes apply immediately.</div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('editStaffModal').classList.add('hidden')" class="px-4 py-2 rounded-[10px] font-grotesk font-semibold text-[13px] text-slate hover:bg-paper transition-colors cursor-pointer border-none bg-transparent">Cancel</button>
                    <button type="submit" class="bg-iris text-white border-none font-grotesk font-semibold text-[13px] py-2 px-5 rounded-[10px] cursor-pointer hover:bg-iris-dark transition-colors shadow-sm">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function openEditStaff(uuid, firstName, lastName, email, role) {
    document.getElementById('editStaffForm').action = '/app/staff/update/' + uuid;
    document.getElementById('edit_first_name').value = firstName;
    document.getElementById('edit_last_name').value = lastName;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_role').value = role;
    
    // Protect owner role from accidentally being changed easily unless they want to
    if (role === 'owner') {
        document.getElementById('edit_role').disabled = true;
    } else {
        document.getElementById('edit_role').disabled = false;
    }

    document.getElementById('editStaffModal').classList.remove('hidden');
}
</script>
