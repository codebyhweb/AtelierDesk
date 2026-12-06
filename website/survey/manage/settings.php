<?php

declare(strict_types=1);

$pageTitle = 'Survey Admin Settings';
$activeTab = 'settings';
require_once __DIR__ . '/header.php';

use Survey\DBHelper;

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = trim($_POST['new_password'] ?? '');
    $confirmPassword = trim($_POST['confirm_password'] ?? '');

    if (empty($newPassword) || strlen($newPassword) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $adminId = (int)$_SESSION['survey_admin_id'];
        DBHelper::updateAdminPassword($adminId, $newPassword);
        $success = 'Survey admin password updated successfully!';
    }
}
?>

<div class="max-w-2xl mx-auto space-y-6">
    
    <div>
        <h1 class="text-3xl font-serif text-ink tracking-tight">Survey Admin Settings</h1>
        <p class="text-xs text-slate font-sans">Manage security and account credentials for the survey portal</p>
    </div>

    <?php if (!empty($error)): ?>
    <div class="p-3.5 rounded-xl bg-terracotta/10 border border-terracotta/20 text-terracotta text-xs font-grotesk flex items-center gap-2">
        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
        <span><?= htmlspecialchars($error) ?></span>
    </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
    <div class="p-3.5 rounded-xl bg-iris-light border border-iris/20 text-iris text-xs font-grotesk font-bold flex items-center gap-2">
        <i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i>
        <span><?= htmlspecialchars($success) ?></span>
    </div>
    <?php endif; ?>

    <!-- Update Password Card -->
    <div class="sf-card p-6 rounded-2xl space-y-4">
        <div class="border-b border-paper-dark pb-3">
            <h3 class="text-xl font-serif text-ink flex items-center gap-2">
                <i data-lucide="key" class="w-4 h-4 text-iris"></i> Change Admin Password
            </h3>
            <p class="text-xs text-slate font-sans mt-0.5">Update credentials for user: <strong class="text-ink"><?= htmlspecialchars($_SESSION['survey_admin_username'] ?? 'admin') ?></strong></p>
        </div>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-grotesk font-bold text-ink mb-1.5">New Password</label>
                <input type="password" name="new_password" required placeholder="At least 6 characters" class="w-full bg-paper border border-paper-dark rounded-xl px-4 py-2.5 text-sm text-ink placeholder-slate focus:outline-none focus:border-iris">
            </div>

            <div>
                <label class="block text-xs font-grotesk font-bold text-ink mb-1.5">Confirm New Password</label>
                <input type="password" name="confirm_password" required placeholder="Repeat new password" class="w-full bg-paper border border-paper-dark rounded-xl px-4 py-2.5 text-sm text-ink placeholder-slate focus:outline-none focus:border-iris">
            </div>

            <button type="submit" class="px-6 py-2.5 rounded-xl bg-ink text-paper hover:bg-ink-light font-grotesk font-bold text-xs shadow-md transition flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i> Update Password
            </button>
        </form>
    </div>

    <!-- System Info Card -->
    <div class="sf-card p-6 rounded-2xl space-y-3">
        <h3 class="text-xl font-serif text-ink flex items-center gap-2 border-b border-paper-dark pb-3">
            <i data-lucide="database" class="w-4 h-4 text-iris"></i> Standalone Survey Database Info
        </h3>
        <div class="text-xs font-sans space-y-2 text-ink">
            <div class="flex justify-between py-1.5 border-b border-paper-dark/60">
                <span class="text-slate font-grotesk">Database Engine:</span>
                <span class="font-mono text-iris font-bold">SQLite 3 (PDO)</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-paper-dark/60">
                <span class="text-slate font-grotesk">Storage File Location:</span>
                <span class="font-mono text-ink">survey/db/survey.sqlite</span>
            </div>
            <div class="flex justify-between py-1.5">
                <span class="text-slate font-grotesk">Survey Form Public Path:</span>
                <span class="font-mono text-iris font-bold">/survey</span>
            </div>
        </div>
    </div>

</div>

</main>

<footer class="border-t border-paper-dark/60 py-6 text-center text-xs text-slate font-sans mt-8">
    AtelierDesk Survey Management System &copy; 2026.
</footer>

<script> lucide.createIcons(); </script>
</body>
</html>
