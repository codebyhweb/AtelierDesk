<?php
$plansList = $plans ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="icon" type="image/svg+xml" href="/assets/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/favicon-16x16.png">
    <link rel="apple-touch-icon" href="/assets/apple-touch-icon.png">
    <link rel="shortcut icon" href="/assets/favicon.ico">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { ink: '#0f172a', paper: '#f8fafc', 'paper-dark': '#e2e8f0', iris: '#4f46e5', slate: '#64748b' },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], serif: ['"Instrument Serif"', 'serif'], grotesk: ['"Space Grotesk"', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-paper min-h-screen p-8 antialiased font-sans">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="font-serif text-4xl text-ink">SuperAdmin: Manage Plans</h1>
                <p class="text-slate font-grotesk mt-2">Configure which features are available to which subscription plans.</p>
            </div>
            <a href="/app/dashboard" class="bg-white border border-paper-dark text-ink px-4 py-2 rounded-xl text-sm font-grotesk font-semibold hover:bg-paper transition-colors">Back to App</a>
        </div>

        <?php if ($flash = session()->getFlash('success')): ?>
            <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-4 rounded-xl mb-6 font-grotesk text-sm">
                <?= htmlspecialchars($flash) ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($plansList as $plan): 
                $features = json_decode($plan['features_json'] ?? '{}', true);
            ?>
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-paper-dark relative overflow-hidden">
                <div class="absolute right-0 top-0 w-32 h-32 bg-iris/5 rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>
                <h2 class="font-serif text-3xl text-ink mb-1"><?= htmlspecialchars($plan['name']) ?></h2>
                <div class="text-slate font-grotesk text-lg mb-6">₦<?= number_format($plan['price'], 2) ?></div>

                <form action="/manage/plans/update" method="POST" class="space-y-4">
                    <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">

                    <div class="space-y-3">
                        <label class="flex items-center justify-between p-4 bg-paper rounded-xl cursor-pointer hover:bg-paper-dark/50 transition-colors">
                            <div>
                                <div class="font-grotesk font-semibold text-ink text-[14px]">AI Assistant</div>
                                <div class="text-[12px] text-slate font-grotesk">Access to DeepSeek AI tools</div>
                            </div>
                            <input type="checkbox" name="feature_ai" class="w-5 h-5 rounded border-paper-dark text-iris focus:ring-iris" <?= ($features['ai'] ?? false) ? 'checked' : '' ?>>
                        </label>

                        <label class="flex items-center justify-between p-4 bg-paper rounded-xl cursor-pointer hover:bg-paper-dark/50 transition-colors">
                            <div>
                                <div class="font-grotesk font-semibold text-ink text-[14px]">Advanced Reports</div>
                                <div class="text-[12px] text-slate font-grotesk">Access to Analytics and Exports</div>
                            </div>
                            <input type="checkbox" name="feature_reports" class="w-5 h-5 rounded border-paper-dark text-iris focus:ring-iris" <?= ($features['reports'] ?? false) ? 'checked' : '' ?>>
                        </label>

                        <div class="p-4 bg-paper rounded-xl">
                            <label class="block font-grotesk font-semibold text-ink text-[14px] mb-1">Orders Limit</label>
                            <p class="text-[12px] text-slate font-grotesk mb-2">Maximum number of orders allowed.</p>
                            <input type="number" name="orders_limit" value="<?= htmlspecialchars($features['orders_limit'] ?? 50) ?>" class="w-full bg-white border border-paper-dark rounded-xl px-3 py-2 text-sm outline-none focus:border-iris">
                        </div>
                    </div>

                    <button type="submit" class="w-full mt-6 bg-iris text-white px-4 py-3 rounded-xl font-grotesk font-medium hover:bg-iris/90 transition-colors">Save Plan Configuration</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
