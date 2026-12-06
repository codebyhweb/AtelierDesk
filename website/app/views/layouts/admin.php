<?php $title = \app\services\PublicSeo::forPath($_SERVER['REQUEST_URI'] ?? '/')['title']; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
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
<body class="bg-paper text-ink font-sans antialiased min-h-screen flex flex-col md:flex-row">

    <!-- Sidebar -->
    <aside class="w-full md:w-64 bg-ink text-white flex-shrink-0 md:min-h-screen flex flex-col transition-all duration-300 relative z-20">
        <div class="p-6 md:p-8 flex items-center justify-between">
            <a href="/manage/dashboard" class="flex items-center gap-2 group">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-iris to-purple-600 flex items-center justify-center text-white font-serif text-xl group-hover:scale-105 transition-transform">
                    S
                </div>
                <span class="font-grotesk font-bold text-lg tracking-tight">SuperAdmin</span>
            </a>
        </div>

        <?php
            $uri = $_SERVER['REQUEST_URI'];
            $activeClass = "flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white font-grotesk font-medium text-[14px] transition-all";
            $inactiveClass = "flex items-center gap-3 px-4 py-3 rounded-xl text-white/60 hover:bg-white/5 hover:text-white font-grotesk font-medium text-[14px] transition-all";
        ?>

        <nav class="flex-1 px-4 md:px-6 space-y-2 overflow-y-auto no-scrollbar pb-6">
            <div class="text-[10px] font-grotesk font-bold uppercase tracking-widest text-white/40 mb-3 mt-4 px-2">Platform</div>
            
            <a href="/manage/dashboard" class="<?= (strpos($uri, '/manage/dashboard') !== false || $uri === '/manage' || $uri === '/manage/') ? $activeClass : $inactiveClass ?>">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                Analytics
            </a>
            <a href="/manage/businesses" class="<?= strpos($uri, '/manage/businesses') !== false ? $activeClass : $inactiveClass ?>">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Businesses
            </a>
            <a href="/manage/plans" class="<?= strpos($uri, '/manage/plans') !== false ? $activeClass : $inactiveClass ?>">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                Manage Plans
            </a>

            <div class="text-[10px] font-grotesk font-bold uppercase tracking-widest text-white/40 mb-3 mt-8 px-2">Operations</div>

            <a href="/manage/support" class="<?= strpos($uri, '/manage/support') !== false ? $activeClass : $inactiveClass ?>">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                Support Tickets
            </a>
            <a href="/manage/announcements" class="<?= strpos($uri, '/manage/announcements') !== false ? $activeClass : $inactiveClass ?>">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                Announcements
            </a>
            <a href="/manage/audit" class="<?= strpos($uri, '/manage/audit') !== false ? $activeClass : $inactiveClass ?>">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                Audit Logs
            </a>

            <div class="my-6 border-t border-white/5"></div>
            
            <a href="/manage/logout" class="<?= $inactiveClass ?> text-rose-400 hover:text-rose-300 hover:bg-rose-500/10">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Sign Out
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto bg-paper min-h-screen p-6 md:p-10 lg:p-12">
        {{content}}
    </main>

</body>
</html>
