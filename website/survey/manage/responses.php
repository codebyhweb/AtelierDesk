<?php

declare(strict_types=1);

$pageTitle = 'Survey Submissions';
$activeTab = 'responses';
require_once __DIR__ . '/header.php';

use Survey\DBHelper;

// Delete action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $delId = (int)($_POST['id'] ?? 0);
    if ($delId > 0) {
        DBHelper::deleteResponse($delId);
    }
    header('Location: /survey/manage/responses');
    exit;
}

$search = trim($_GET['q'] ?? '');
$willingness = trim($_GET['willingness'] ?? '');

$responses = DBHelper::getAllResponses($search, $willingness);
$viewId = (int)($_GET['id'] ?? 0);
$selectedResponse = $viewId > 0 ? DBHelper::getResponseById($viewId) : null;
?>

<!-- Header & Controls -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-3xl font-serif text-ink tracking-tight">Survey Submissions</h1>
        <p class="text-xs text-slate font-sans">View and inspect individual survey respondent entries</p>
    </div>

    <div class="flex items-center gap-3">
        <a href="/survey/manage/export" class="px-4 py-2 rounded-xl bg-iris-light text-iris hover:bg-iris hover:text-white text-xs font-grotesk font-bold transition flex items-center gap-2">
            <i data-lucide="download" class="w-4 h-4"></i> Export All to CSV
        </a>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="sf-card p-4 rounded-2xl mb-6 flex flex-col sm:flex-row gap-3">
    <form method="GET" action="" class="flex-1 flex gap-3">
        <div class="relative flex-1">
            <i data-lucide="search" class="w-4 h-4 text-slate absolute left-3.5 top-3"></i>
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search by business name, email, country, or category..." class="w-full bg-paper border border-paper-dark rounded-xl pl-10 pr-4 py-2 text-xs text-ink placeholder-slate focus:outline-none focus:border-iris">
        </div>

        <select name="willingness" onchange="this.form.submit()" class="bg-paper border border-paper-dark rounded-xl px-3 py-2 text-xs text-ink font-grotesk font-semibold focus:outline-none focus:border-iris">
            <option value="">All Willingness Tiers</option>
            <option value="Definitely" <?= $willingness === 'Definitely' ? 'selected' : '' ?>>Definitely</option>
            <option value="Probably" <?= $willingness === 'Probably' ? 'selected' : '' ?>>Probably</option>
            <option value="Maybe" <?= $willingness === 'Maybe' ? 'selected' : '' ?>>Maybe</option>
            <option value="No" <?= $willingness === 'No' ? 'selected' : '' ?>>No</option>
        </select>

        <button type="submit" class="px-4 py-2 rounded-xl bg-ink text-paper hover:bg-ink-light text-xs font-grotesk font-bold transition">
            Filter
        </button>
    </form>
</div>

<?php if ($selectedResponse): ?>
<!-- Response Detail Card Modal/Panel -->
<div class="sf-card p-6 sm:p-8 rounded-3xl mb-8 border-2 border-iris/30">
    <div class="flex items-center justify-between border-b border-paper-dark pb-4 mb-6">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full bg-iris-light text-iris text-xs font-grotesk font-bold">
                    Response #<?= $selectedResponse['id'] ?>
                </span>
                <span class="text-xs text-slate"><?= $selectedResponse['created_at'] ?></span>
            </div>
            <h2 class="text-2xl font-serif text-ink mt-1">
                <?= htmlspecialchars($selectedResponse['business_name'] ?: 'Unnamed Business') ?>
            </h2>
            <div class="text-xs text-slate font-sans">
                <?= htmlspecialchars($selectedResponse['country'] ?: 'Unknown Location') ?> &bull; 
                <?= htmlspecialchars($selectedResponse['business_type'] ?: 'N/A') ?> &bull; 
                <?= htmlspecialchars($selectedResponse['staff_count'] ?: 'N/A') ?> Staff
            </div>
        </div>

        <a href="/survey/manage/responses" class="p-2 rounded-xl bg-paper border border-paper-dark text-slate hover:text-ink transition">
            <i data-lucide="x" class="w-5 h-5"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs font-sans">
        
        <!-- Contact Details -->
        <div class="space-y-3 bg-paper p-4 rounded-2xl border border-paper-dark">
            <h4 class="font-grotesk font-bold text-iris uppercase text-[10px]">Respondent Contact Details</h4>
            <div>
                <span class="text-slate block">Early Access Opt-in:</span>
                <span class="font-bold text-ink"><?= htmlspecialchars($selectedResponse['early_access'] ?: 'No') ?></span>
            </div>
            <div>
                <span class="text-slate block">Email:</span>
                <span class="font-bold text-ink"><?= htmlspecialchars($selectedResponse['email'] ?: 'Not provided') ?></span>
            </div>
            <div>
                <span class="text-slate block">Phone / WhatsApp:</span>
                <span class="font-bold text-ink"><?= htmlspecialchars($selectedResponse['phone'] ?: 'Not provided') ?></span>
            </div>
            <div>
                <span class="text-slate block">Interview Consent:</span>
                <span class="font-bold text-iris"><?= htmlspecialchars($selectedResponse['interview_consent'] ?: 'No') ?></span>
            </div>
        </div>

        <!-- Adoption & Pricing -->
        <div class="space-y-3 bg-paper p-4 rounded-2xl border border-paper-dark">
            <h4 class="font-grotesk font-bold text-iris uppercase text-[10px]">Willingness & Pricing Feedback</h4>
            <div>
                <span class="text-slate block">Would Use In Business:</span>
                <span class="font-bold text-ink"><?= htmlspecialchars($selectedResponse['willingness_to_use'] ?: 'N/A') ?></span>
            </div>
            <div>
                <span class="text-slate block">Reasonable Price Tier:</span>
                <span class="font-bold text-iris"><?= htmlspecialchars($selectedResponse['reasonable_price'] ?: 'N/A') ?></span>
            </div>
            <div>
                <span class="text-slate block">What Makes Price Worth It:</span>
                <span class="text-ink font-medium"><?= htmlspecialchars($selectedResponse['price_worth_it'] ?: 'N/A') ?></span>
            </div>
        </div>

        <!-- Workflow & Pain Points -->
        <div class="space-y-3 bg-paper p-4 rounded-2xl border border-paper-dark md:col-span-2">
            <h4 class="font-grotesk font-bold text-iris uppercase text-[10px]">Current Workflow & Operational Pain Points</h4>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <span class="text-slate block">Current Tooling:</span>
                    <span class="text-ink font-semibold"><?= htmlspecialchars($selectedResponse['current_workflow'] ?: 'N/A') ?></span>
                </div>
                <div>
                    <span class="text-slate block">Lost Measurements:</span>
                    <span class="font-bold text-terracotta"><?= htmlspecialchars($selectedResponse['lost_measurements'] ?: 'N/A') ?></span>
                </div>
                <div>
                    <span class="text-slate block">Forgotten Deliveries:</span>
                    <span class="font-bold text-terracotta"><?= htmlspecialchars($selectedResponse['forgotten_delivery_dates'] ?: 'N/A') ?></span>
                </div>
            </div>
            <div>
                <span class="text-slate block">Biggest Challenge:</span>
                <span class="text-ink font-medium"><?= htmlspecialchars($selectedResponse['biggest_challenge'] ?: 'N/A') ?></span>
            </div>
            <div>
                <span class="text-slate block">Most Time-Consuming Task:</span>
                <span class="text-ink font-medium"><?= htmlspecialchars($selectedResponse['time_consuming_task'] ?: 'N/A') ?></span>
            </div>
        </div>

        <!-- Feature Ratings -->
        <div class="space-y-3 bg-paper p-4 rounded-2xl border border-paper-dark md:col-span-2">
            <h4 class="font-grotesk font-bold text-iris uppercase text-[10px]">Feature Utility Ratings (1 to 5)</h4>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                <?php 
                $ratings = json_decode($selectedResponse['feature_ratings'] ?? '[]', true);
                if (is_array($ratings)):
                    foreach ($ratings as $featKey => $featVal):
                ?>
                <div class="p-2.5 rounded-xl bg-white border border-paper-dark">
                    <span class="text-slate text-[10px] block truncate font-grotesk font-semibold"><?= htmlspecialchars($featKey) ?></span>
                    <span class="font-extrabold text-iris text-sm"><?= $featVal ?> ★</span>
                </div>
                <?php endforeach; endif; ?>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                <div>
                    <span class="text-slate block">Most Exciting Feature:</span>
                    <span class="text-ink font-bold"><?= htmlspecialchars($selectedResponse['most_exciting_feature'] ?: 'N/A') ?></span>
                </div>
                <div>
                    <span class="text-slate block">Unnecessary Feature:</span>
                    <span class="text-ink font-medium"><?= htmlspecialchars($selectedResponse['unnecessary_feature'] ?: 'N/A') ?></span>
                </div>
                <div>
                    <span class="text-slate block">Missing Feature Needed:</span>
                    <span class="text-iris font-bold"><?= htmlspecialchars($selectedResponse['missing_feature'] ?: 'N/A') ?></span>
                </div>
            </div>
        </div>

    </div>
</div>
<?php endif; ?>

<!-- Responses Data Table -->
<div class="sf-card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-ink font-sans">
            <thead class="bg-paper border-b border-paper-dark text-slate font-grotesk font-bold uppercase text-[10px] tracking-wider">
                <tr>
                    <th class="p-4">Business / Contact</th>
                    <th class="p-4">Type & Staff</th>
                    <th class="p-4">Willingness</th>
                    <th class="p-4">Price Pref.</th>
                    <th class="p-4">Early Access</th>
                    <th class="p-4">Submitted</th>
                    <th class="p-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-paper-dark">
                <?php if (empty($responses)): ?>
                <tr>
                    <td colspan="7" class="p-8 text-center text-slate font-sans">
                        No survey responses found matching your query.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($responses as $r): ?>
                    <tr class="hover:bg-paper/60 transition">
                        <td class="p-4">
                            <div class="font-grotesk font-bold text-ink text-sm"><?= htmlspecialchars($r['business_name'] ?: 'Unnamed Business') ?></div>
                            <div class="text-[11px] text-slate"><?= htmlspecialchars($r['email'] ?: $r['country'] ?: 'Anonymous') ?></div>
                        </td>
                        <td class="p-4">
                            <div class="text-ink font-semibold"><?= htmlspecialchars($r['business_type'] ?: 'N/A') ?></div>
                            <div class="text-[10px] text-slate"><?= htmlspecialchars($r['staff_count'] ?: 'N/A') ?> staff</div>
                        </td>
                        <td class="p-4">
                            <?php 
                            $will = $r['willingness_to_use'] ?? '';
                            $badgeColor = match($will) {
                                'Definitely' => 'bg-iris-light text-iris border-iris/30',
                                'Probably' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Maybe' => 'bg-amber-50 text-amber-700 border-amber-200',
                                default => 'bg-paper text-slate border-paper-dark'
                            };
                            ?>
                            <span class="px-2.5 py-1 rounded-lg border text-[10px] font-grotesk font-bold <?= $badgeColor ?>">
                                <?= htmlspecialchars($will ?: 'N/A') ?>
                            </span>
                        </td>
                        <td class="p-4 text-iris font-grotesk font-bold">
                            <?= htmlspecialchars($r['reasonable_price'] ?: 'N/A') ?>
                        </td>
                        <td class="p-4 font-grotesk font-bold">
                            <?php if (($r['early_access'] ?? '') === 'Yes'): ?>
                                <span class="px-2 py-0.5 rounded bg-iris-light text-iris text-[10px]">Yes</span>
                            <?php else: ?>
                                <span class="text-slate">No</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4 text-[11px] text-slate">
                            <?= date('M j, Y H:i', strtotime($r['created_at'])) ?>
                        </td>
                        <td class="p-4 text-right space-x-2 font-grotesk">
                            <a href="/survey/manage/responses?id=<?= $r['id'] ?>" class="px-2.5 py-1 rounded-lg bg-iris-light text-iris hover:bg-iris hover:text-white transition font-bold">
                                Inspect
                            </a>
                            <form method="POST" action="" class="inline" onsubmit="return confirm('Are you sure you want to delete this response?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <button type="submit" class="px-2 py-1 rounded-lg bg-terracotta/10 text-terracotta hover:bg-terracotta hover:text-white transition font-bold">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</main>

<footer class="border-t border-paper-dark/60 py-6 text-center text-xs text-slate font-sans mt-8">
    AtelierDesk Survey Management System &copy; 2026.
</footer>

<script> lucide.createIcons(); </script>
</body>
</html>
