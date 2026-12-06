<!DOCTYPE html>
<html lang="en" class="bg-paper text-slate h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Track Order - AtelierDesk') ?></title>
    <link rel="icon" type="image/svg+xml" href="/assets/favicon.svg">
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
<body class="min-h-full flex flex-col items-center justify-center p-6 font-sans antialiased bg-paper/50 relative">
    <div class="w-full max-w-md bg-white border border-paper-dark rounded-3xl p-8 shadow-sm text-center">
        <a href="/" class="inline-block mb-6">
            <span class="font-serif text-2xl text-ink font-bold">AtelierDesk</span>
        </a>
        
        <h1 class="text-3xl font-serif text-ink mb-2">Track Your Order</h1>
        <p class="text-slate text-sm mb-6">Enter your Order Number or Tracking Code provided by your studio.</p>

        <?php if (!empty($notFound)): ?>
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-2xl text-sm font-grotesk mb-6">
                Order not found for code: <span class="font-semibold"><?= htmlspecialchars($searchedCode) ?></span>. Please check and try again.
            </div>
        <?php endif; ?>

        <form method="GET" action="/track" class="space-y-4">
            <div class="text-left">
                <label class="block text-[12px] font-grotesk font-semibold uppercase tracking-wider text-slate mb-1">Tracking Code / Order #</label>
                <input type="text" name="code" value="<?= htmlspecialchars($searchedCode ?? '') ?>" placeholder="e.g. ORD-2026-0001 or Order UUID" required class="w-full bg-paper border border-paper-dark rounded-2xl px-4 py-3 text-ink text-sm outline-none focus:border-iris transition-colors" />
            </div>
            <button type="submit" class="w-full bg-iris hover:bg-indigo-600 text-white font-grotesk font-semibold py-3 px-6 rounded-2xl shadow-sm transition-colors text-sm">Track Progress &rarr;</button>
        </form>

        <div class="mt-8 pt-6 border-t border-paper-dark/60 text-xs text-slate">
            Need help? Contact the fashion studio or tailor where you placed your order.
        </div>
    </div>
</body>
</html>
