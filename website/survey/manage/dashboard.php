<?php

declare(strict_types=1);

$pageTitle = 'Survey Analytics & Dashboard';
$activeTab = 'dashboard';
require_once __DIR__ . '/header.php';

use Survey\DBHelper;

$analytics = DBHelper::getAnalytics();
$total = $analytics['total'];

$lostPct = $total > 0 ? round(($analytics['lost_measurements_count'] / $total) * 100) : 0;
$forgottenPct = $total > 0 ? round(($analytics['forgotten_dates_count'] / $total) * 100) : 0;
$earlyPct = $total > 0 ? round(($analytics['early_access_count'] / $total) * 100) : 0;
$interviewPct = $total > 0 ? round(($analytics['interview_count'] / $total) * 100) : 0;
?>

<!-- Header -->
<div class="mb-6">
    <h1 class="text-3xl font-serif text-ink tracking-tight">Survey Analytics Dashboard</h1>
    <p class="text-xs text-slate font-sans">Comprehensive user feedback, feature ratings, and pricing validation metrics</p>
</div>

<!-- Overview KPI Widgets -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    
    <div class="sf-card p-5 rounded-2xl border-l-4 border-l-iris">
        <div class="flex items-center justify-between text-slate text-xs font-grotesk font-bold">
            <span>TOTAL SUBMISSIONS</span>
            <i data-lucide="file-text" class="w-4 h-4 text-iris"></i>
        </div>
        <div class="text-3xl font-serif font-extrabold text-ink mt-2"><?= number_format($total) ?></div>
        <div class="text-[11px] text-slate mt-1">Completed survey forms</div>
    </div>

    <div class="sf-card p-5 rounded-2xl border-l-4 border-l-iris">
        <div class="flex items-center justify-between text-slate text-xs font-grotesk font-bold">
            <span>EARLY ACCESS LEADS</span>
            <i data-lucide="rocket" class="w-4 h-4 text-iris"></i>
        </div>
        <div class="text-3xl font-serif font-extrabold text-ink mt-2"><?= number_format($analytics['early_access_count']) ?></div>
        <div class="text-[11px] text-iris mt-1 font-bold"><?= $earlyPct ?>% conversion rate</div>
    </div>

    <div class="sf-card p-5 rounded-2xl border-l-4 border-l-terracotta">
        <div class="flex items-center justify-between text-slate text-xs font-grotesk font-bold">
            <span>INTERVIEW VOLUNTEERS</span>
            <i data-lucide="message-square" class="w-4 h-4 text-terracotta"></i>
        </div>
        <div class="text-3xl font-serif font-extrabold text-ink mt-2"><?= number_format($analytics['interview_count']) ?></div>
        <div class="text-[11px] text-terracotta mt-1 font-bold"><?= $interviewPct ?>% of respondents</div>
    </div>

    <div class="sf-card p-5 rounded-2xl border-l-4 border-l-terracotta">
        <div class="flex items-center justify-between text-slate text-xs font-grotesk font-bold">
            <span>LOST MEASUREMENTS RATE</span>
            <i data-lucide="alert-triangle" class="w-4 h-4 text-terracotta"></i>
        </div>
        <div class="text-3xl font-serif font-extrabold text-ink mt-2"><?= $lostPct ?>%</div>
        <div class="text-[11px] text-terracotta mt-1 font-bold">Experience lost client data</div>
    </div>

</div>

<!-- Feature Ratings & Analytics Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    
    <!-- Feature Ratings Breakdown -->
    <div class="sf-card p-6 rounded-2xl space-y-4">
        <div class="flex items-center justify-between border-b border-paper-dark pb-3">
            <div>
                <h3 class="text-xl font-serif text-ink flex items-center gap-2">
                    <i data-lucide="star" class="w-4 h-4 text-terracotta"></i> Feature Utility Ratings (1 to 5)
                </h3>
                <p class="text-xs text-slate">Average respondent score per planned module</p>
            </div>
            <span class="text-xs font-grotesk font-bold text-iris bg-iris-light px-2.5 py-1 rounded-lg">
                <?= $total ?> Responses
            </span>
        </div>

        <div class="space-y-3">
            <?php foreach ($analytics['feature_averages'] as $featName => $score): 
                $pct = round(($score / 5) * 100);
            ?>
            <div class="space-y-1">
                <div class="flex justify-between text-xs font-grotesk font-bold text-ink">
                    <span><?= htmlspecialchars($featName) ?></span>
                    <span class="text-iris font-extrabold"><?= number_format((float)$score, 2) ?> / 5.0</span>
                </div>
                <div class="w-full bg-paper-dark h-2.5 rounded-full overflow-hidden">
                    <div class="bg-gradient-to-r from-iris to-iris-dark h-full rounded-full transition-all duration-500" style="width: <?= $pct ?>%"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Pricing & Willingness Breakdown -->
    <div class="sf-card p-6 rounded-2xl space-y-6">
        
        <!-- Pricing Expectations -->
        <div>
            <div class="flex items-center justify-between border-b border-paper-dark pb-3 mb-3">
                <h3 class="text-xl font-serif text-ink flex items-center gap-2">
                    <i data-lucide="tag" class="w-4 h-4 text-iris"></i> Monthly Price Preference
                </h3>
                <span class="text-xs text-slate font-grotesk font-semibold">Reasonable Price Band</span>
            </div>
            <div class="space-y-2.5">
                <?php if (empty($analytics['prices'])): ?>
                    <p class="text-xs text-slate">No pricing data submitted yet.</p>
                <?php else: ?>
                    <?php foreach ($analytics['prices'] as $p): 
                        $pCount = (int)$p['count'];
                        $pPct = $total > 0 ? round(($pCount / $total) * 100) : 0;
                    ?>
                    <div class="space-y-1">
                        <div class="flex justify-between text-xs font-grotesk font-semibold text-ink">
                            <span><?= htmlspecialchars($p['reasonable_price']) ?></span>
                            <span class="text-iris font-extrabold"><?= $pCount ?> respondents (<?= $pPct ?>%)</span>
                        </div>
                        <div class="w-full bg-paper-dark h-2 rounded-full overflow-hidden">
                            <div class="bg-iris h-full rounded-full" style="width: <?= $pPct ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Willingness to Use -->
        <div class="border-t border-paper-dark pt-4">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-xl font-serif text-ink flex items-center gap-2">
                    <i data-lucide="thumbs-up" class="w-4 h-4 text-iris"></i> Willingness to Adopt
                </h3>
                <span class="text-xs text-slate font-grotesk">Conversion Intent</span>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center">
                <?php foreach ($analytics['willingness'] as $w): 
                    $wCount = (int)$w['count'];
                    $wPct = $total > 0 ? round(($wCount / $total) * 100) : 0;
                ?>
                <div class="bg-paper border border-paper-dark p-3 rounded-xl">
                    <div class="text-xs font-grotesk font-bold text-ink"><?= htmlspecialchars($w['willingness_to_use']) ?></div>
                    <div class="text-xl font-serif font-extrabold text-iris mt-1"><?= $wCount ?></div>
                    <div class="text-[10px] text-slate font-sans"><?= $wPct ?>%</div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

</div>

<!-- Business Demographics Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    
    <!-- Business Types -->
    <div class="sf-card p-6 rounded-2xl space-y-4">
        <h3 class="text-xl font-serif text-ink flex items-center gap-2 border-b border-paper-dark pb-3">
            <i data-lucide="building" class="w-4 h-4 text-iris"></i> Business Category Breakdown
        </h3>
        <div class="space-y-2">
            <?php foreach ($analytics['business_types'] as $b): 
                $bPct = $total > 0 ? round(($b['count'] / $total) * 100) : 0;
            ?>
            <div class="flex items-center justify-between p-3 rounded-xl bg-paper border border-paper-dark text-xs">
                <span class="font-grotesk font-bold text-ink"><?= htmlspecialchars($b['business_type']) ?></span>
                <span class="font-grotesk font-bold text-iris bg-iris-light px-2.5 py-0.5 rounded">
                    <?= $b['count'] ?> (<?= $bPct ?>%)
                </span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Staff Sizes -->
    <div class="sf-card p-6 rounded-2xl space-y-4">
        <h3 class="text-xl font-serif text-ink flex items-center gap-2 border-b border-paper-dark pb-3">
            <i data-lucide="users" class="w-4 h-4 text-iris"></i> Team / Staff Sizes
        </h3>
        <div class="space-y-2">
            <?php foreach ($analytics['staff_counts'] as $s): 
                $sPct = $total > 0 ? round(($s['count'] / $total) * 100) : 0;
            ?>
            <div class="flex items-center justify-between p-3 rounded-xl bg-paper border border-paper-dark text-xs">
                <span class="font-grotesk font-bold text-ink"><?= htmlspecialchars($s['staff_count']) ?></span>
                <span class="font-grotesk font-bold text-iris bg-iris-light px-2.5 py-0.5 rounded">
                    <?= $s['count'] ?> (<?= $sPct ?>%)
                </span>
            </div>
            <?php endforeach; ?>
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
