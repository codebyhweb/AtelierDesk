<?php $title = \app\services\PublicSeo::forPath($_SERVER['REQUEST_URI'] ?? '/')['title']; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/svg+xml" href="/assets/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/favicon-16x16.png">
    <link rel="apple-touch-icon" href="/assets/apple-touch-icon.png">
    <link rel="shortcut icon" href="/assets/favicon.ico">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Space+Grotesk:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    
    <style type="text/tailwindcss">
        @theme {
            --color-iris: #0E7A66;
            --color-iris-dark: #0A5647;
            --color-ink: #1C1A22;
            --color-terracotta: #C0714A;
            --color-paper: #FAF8F5;
            --color-paper-dark: #E9E5DF;
            --color-slate: #6B6672;
            --color-ink-light: #3A3740;
            --color-iris-light: #E4F1EC;
            
            --font-serif: 'Instrument Serif', serif;
            --font-grotesk: 'Space Grotesk', system-ui, sans-serif;
            --font-sans: 'Manrope', system-ui, sans-serif;
        }

        body {
            background-color: var(--color-paper);
            color: var(--color-ink);
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        ::selection {
            background-color: var(--color-iris);
            color: white;
        }

        .sf-scroll::-webkit-scrollbar { width:6px; height:6px; }
        .sf-scroll::-webkit-scrollbar-thumb { background:#D8D2C8; border-radius:8px; }
        
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        
        .pb-safe { padding-bottom: env(safe-area-inset-bottom); }
    </style>
</head>
<body class="font-sans leading-relaxed overflow-hidden bg-paper h-screen w-screen">
    
    <!-- Flash Messages -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const flashAlerts = document.querySelectorAll('[id^="flash-alert"]');
            flashAlerts.forEach(flashAlert => {
                if (flashAlert) {
                    setTimeout(() => {
                        flashAlert.style.opacity = '0';
                        setTimeout(() => flashAlert.remove(), 300);
                    }, 4000);
                }
            });
        });
    </script>
    <?php if ($successMsg = \core\Application::$app->session->getFlash('success')): ?>
        <div id="flash-alert-success" class="fixed top-6 right-6 z-[100] flex items-center gap-4 bg-white/90 backdrop-blur-xl border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.08)] p-3 pr-4 rounded-2xl w-auto max-w-sm transition-opacity duration-500">
            <div class="w-10 h-10 shrink-0 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
            </div>
            <div class="flex flex-col mr-6">
                <span class="text-sm font-bold text-gray-900 font-grotesk tracking-tight">Success</span>
                <span class="text-[13px] font-medium text-gray-500 leading-snug"><?= $successMsg ?></span>
            </div>
            <button onclick="this.parentElement.remove()" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    <?php endif; ?>
    <?php if ($errorMsg = \core\Application::$app->session->getFlash('error')): ?>
        <div id="flash-alert-error" class="fixed top-6 right-6 z-[100] flex items-center gap-4 bg-white/90 backdrop-blur-xl border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.08)] p-3 pr-4 rounded-2xl w-auto max-w-sm transition-opacity duration-500">
            <div class="w-10 h-10 shrink-0 rounded-full bg-rose-50 border border-rose-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </div>
            <div class="flex flex-col mr-6">
                <span class="text-sm font-bold text-gray-900 font-grotesk tracking-tight">Error</span>
                <span class="text-[13px] font-medium text-gray-500 leading-snug"><?= $errorMsg ?></span>
            </div>
            <button onclick="this.parentElement.remove()" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    <?php endif; ?>

    <?php
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        
        $userObj = \core\Application::$app->user;
        $firstName = $userObj->first_name ?? '';
        $lastName = $userObj->last_name ?? '';
        $userName = $userObj && (trim($firstName) !== '') ? trim($firstName . ' ' . $lastName) : 'Owner';
        $userInitials = $userObj && (trim($firstName) !== '') ? strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1)) : 'OW';
        
        // Fetch studio details
        $studio = null;
        if ($userObj) {
            $studio = \core\Application::$app->db->table('studios')->where('user_id', $userObj->id)->first();
        }
        $studioName = $studio['name'] ?? 'AtelierDesk';
        $studioLogo = !empty($studio['logo_path']) ? '/app/settings/logo' : null;
        
        $appBase = \core\Application::$app->controller;
        $unreadNotifs = ($appBase && method_exists($appBase, 'getStudioData')) ? (\core\Application::$app->db->fetchAll("SELECT * FROM notifications WHERE studio_id = ? AND is_read = 0 ORDER BY created_at DESC", [$studio['id'] ?? 0]) ?? []) : [];
        $recentNotifs = ($appBase && method_exists($appBase, 'getStudioData')) ? (\core\Application::$app->db->fetchAll("SELECT * FROM notifications WHERE studio_id = ? ORDER BY created_at DESC LIMIT 5", [$studio['id'] ?? 0]) ?? []) : [];
        $unreadCount = count($unreadNotifs);
        
        $hasPermission = function($module) use ($appBase) {
            if ($appBase && method_exists($appBase, 'hasPermission')) {
                return $appBase->hasPermission($module);
            }
            return true;
        };

        $navClasses = "flex items-center gap-3 px-3 py-2.5 rounded-[10px] font-grotesk text-[14px] font-medium transition-all ";
        $activeClass = $navClasses . "bg-iris-light text-iris shadow-sm";
        $inactiveClass = $navClasses . "text-paper/65 hover:bg-white/5 hover:text-paper";
        $disabledClass = $navClasses . "text-paper/30 cursor-not-allowed";

        $renderNavItems = function() use ($uri, $activeClass, $inactiveClass, $hasPermission, $appBase) {
            ?>
            <a href="/app/dashboard" class="<?= strpos($uri, '/app/dashboard') !== false ? $activeClass : $inactiveClass ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                Dashboard
            </a>
            <?php if ($appBase && method_exists($appBase, 'hasPlanFeature') && $appBase->hasPlanFeature('ai')): ?>
            <a href="/app/assistant" class="<?= strpos($uri, '/app/assistant') !== false ? $activeClass : $inactiveClass ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"></path></svg>
                AI Assistant
            </a>
            <?php endif; ?>
            <?php if ($hasPermission('reports') && $appBase && method_exists($appBase, 'hasPlanFeature') && $appBase->hasPlanFeature('reports')): ?>
            <a href="/app/reports" class="<?= strpos($uri, '/app/reports') !== false ? $activeClass : $inactiveClass ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                Reports
            </a>
            <?php endif; ?>
            <?php if ($hasPermission('orders')): ?>
            <a href="/app/orders" class="<?= strpos($uri, '/app/orders') !== false ? $activeClass : $inactiveClass ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                Orders
            </a>
            <?php endif; ?>
            <a href="/app/tasks" class="<?= strpos($uri, '/app/tasks') !== false ? $activeClass : $inactiveClass ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                Tasks
            </a>
            <a href="/app/calendar" class="<?= strpos($uri, '/app/calendar') !== false ? $activeClass : $inactiveClass ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                Calendar
            </a>
            <?php if ($hasPermission('customers')): ?>
            <a href="/app/customers" class="<?= strpos($uri, '/app/customers') !== false ? $activeClass : $inactiveClass ?>">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"></circle><path d="M5 20c0-3.3 3.1-6 7-6s7 2.7 7 6" stroke-linecap="round"></path></svg>
                Customers
            </a>
            <?php endif; ?>
            <?php if ($hasPermission('payments')): ?>
            <a href="/app/payments" class="<?= strpos($uri, '/app/payments') !== false ? $activeClass : $inactiveClass ?>">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="6" width="18" height="12" rx="2"></rect><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                Payments
            </a>
            <?php endif; ?>
            <?php if ($hasPermission('finance')): ?>
            <a href="/app/expenses" class="<?= strpos($uri, '/app/expenses') !== false ? $activeClass : $inactiveClass ?>">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                Expenses
            </a>
            <?php endif; ?>
            <?php if ($hasPermission('inventory')): ?>
            <a href="/app/inventory" class="<?= strpos($uri, '/app/inventory') !== false ? $activeClass : $inactiveClass ?>">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="6" rx="1"></rect><rect x="4" y="14" width="16" height="6" rx="1"></rect></svg>
                Inventory
            </a>
            <?php endif; ?>

            <a href="/app/storefront" class="<?= strpos($uri, '/app/storefront') !== false ? $activeClass : $inactiveClass ?>">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                Storefront
                <span class="ml-auto text-[9.5px] uppercase font-bold tracking-wider px-1.5 py-0.5 rounded bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">New</span>
            </a>
            
            <div class="my-3 border-t border-white/5"></div>
            
            <?php if ($hasPermission('settings')): ?>
            <a href="/app/settings" class="<?= strpos($uri, '/app/settings') !== false && strpos($uri, 'security') === false ? $activeClass : $inactiveClass ?>">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                General Settings
            </a>
            <a href="/app/settings/security" class="<?= strpos($uri, '/app/settings/security') !== false ? $activeClass : $inactiveClass ?>">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                Security
            </a>
            <a href="/app/staff" class="<?= strpos($uri, '/app/staff') !== false ? $activeClass : $inactiveClass ?>">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Staff
            </a>
            <a href="/app/billing" class="<?= strpos($uri, '/app/billing') !== false ? $activeClass : $inactiveClass ?>">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                Billing
            </a>
            <?php endif; ?>
            <?php
        };

        $renderUserProfile = function() use ($userInitials, $userName, $inactiveClass) {
            ?>
            <div class="mt-auto">
                <div class="flex items-center gap-3 px-3 py-3 border-t border-white/10 mb-1">
                    <div class="w-8 h-8 rounded-full bg-terracotta flex items-center justify-center font-grotesk font-semibold text-[13px] text-white shrink-0">
                        <?= htmlspecialchars($userInitials) ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-grotesk text-[13px] font-semibold truncate text-white"><?= htmlspecialchars($userName) ?></div>
                        <div class="text-[11px] text-paper/50">Owner</div>
                    </div>
                </div>
                <a href="/auth/logout" class="<?= $inactiveClass ?>">
                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                    Log out
                </a>
            </div>
            <?php
        };
    ?>

    <div class="flex h-full w-full relative">

        <!-- Mobile Sidebar Backdrop Overlay -->
        <div id="mobileSidebarBackdrop" class="fixed inset-0 bg-black/60 z-40 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300 md:hidden" onclick="closeMobileSidebar()"></div>

        <!-- Mobile Sidebar Drawer (Similar to desktop) -->
        <aside id="mobileSidebar" class="fixed inset-y-0 left-0 w-72 max-w-[85vw] bg-ink text-paper px-4 py-6 gap-1 flex flex-col h-full border-r border-ink-light z-50 overflow-y-auto hide-scrollbar -translate-x-full transition-transform duration-300 ease-in-out md:hidden shadow-2xl">
            <!-- Studio Brand Header with Close Button -->
            <div class="flex items-center justify-between px-2 pb-6">
                <a href="/app/dashboard" onclick="closeMobileSidebar()" class="flex items-center gap-3 hover:opacity-90 transition-opacity min-w-0">
                    <?php if ($studioLogo): ?>
                        <img src="<?= htmlspecialchars($studioLogo) ?>" alt="Logo" class="w-8 h-8 rounded-lg object-cover bg-white shrink-0">
                    <?php else: ?>
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-iris to-iris-dark flex items-center justify-center shrink-0 shadow-lg border border-white/10">
                            <span class="font-grotesk font-bold text-white text-[15px]"><?= strtoupper(substr($studioName, 0, 1)) ?></span>
                        </div>
                    <?php endif; ?>
                    <span class="font-grotesk font-semibold text-[15px] truncate text-white leading-tight"><?= htmlspecialchars($studioName) ?></span>
                </a>
                <button type="button" onclick="closeMobileSidebar()" class="p-1.5 -mr-1 text-paper/60 hover:text-white rounded-lg focus:outline-none transition-colors" aria-label="Close menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <?php $renderNavItems(); ?>

            <!-- User Profile & Logout -->
            <?php $renderUserProfile(); ?>
        </aside>
      
        <!-- Desktop Sidebar (Hidden on mobile) -->
        <aside class="hidden md:flex flex-col w-64 bg-ink text-paper px-4 py-6 gap-1 shrink-0 h-full border-r border-ink-light z-20 overflow-y-auto hide-scrollbar">
            <!-- Studio Brand Header -->
            <a href="/app/dashboard" class="flex items-center gap-3 px-2 pb-6 hover:opacity-90 transition-opacity">
                <?php if ($studioLogo): ?>
                    <img src="<?= htmlspecialchars($studioLogo) ?>" alt="Logo" class="w-8 h-8 rounded-lg object-cover bg-white shrink-0">
                <?php else: ?>
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-iris to-iris-dark flex items-center justify-center shrink-0 shadow-lg border border-white/10">
                        <span class="font-grotesk font-bold text-white text-[15px]"><?= strtoupper(substr($studioName, 0, 1)) ?></span>
                    </div>
                <?php endif; ?>
                <span class="font-grotesk font-semibold text-[15px] truncate text-white leading-tight"><?= htmlspecialchars($studioName) ?></span>
            </a>

            <!-- Navigation Links -->
            <?php $renderNavItems(); ?>

            <!-- User Profile & Logout -->
            <?php $renderUserProfile(); ?>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col h-full min-w-0 bg-paper">
            
            <!-- Top Header (Responsive) -->
            <header class="flex items-center justify-between px-4 md:px-7 py-3 md:py-4 bg-white/70 backdrop-blur-xl border-b border-paper-dark z-10 shrink-0">
                <!-- Mobile Hamburger & Studio Name -->
                <div class="md:hidden flex items-center gap-2 min-w-0">
                    <button type="button" onclick="openMobileSidebar()" class="p-1.5 -ml-1 text-ink hover:text-iris focus:outline-none rounded-lg hover:bg-paper transition-colors shrink-0" aria-label="Open menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <a href="/app/dashboard" class="flex items-center gap-2 min-w-0 truncate">
                        <span class="font-grotesk font-bold text-[16px] truncate text-ink tracking-tight"><?= htmlspecialchars($studioName) ?></span>
                    </a>
                </div>

                <!-- Desktop Global Search -->
                <div class="hidden md:flex items-center gap-2.5 bg-white border border-paper-dark rounded-[10px] px-3.5 py-2 w-full max-w-[320px] text-slate focus-within:border-iris transition-colors shadow-sm">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.5" y2="16.5" stroke-linecap="round"></line></svg>
                    <input type="text" placeholder="Search customers, orders..." class="bg-transparent border-none outline-none text-[13px] w-full text-ink placeholder-slate font-sans">
                </div>

                <!-- Header Actions -->
                <div class="flex items-center gap-3 md:gap-5">
                    <div class="relative">
                        <button onclick="toggleNotifications()" class="relative p-2 text-slate hover:text-ink transition-colors rounded-full hover:bg-paper focus:outline-none">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                            <?php if ($unreadCount > 0): ?>
                                <span id="notifBadge" class="absolute top-1 right-1.5 w-2 h-2 bg-rose-500 rounded-full border border-white"></span>
                            <?php endif; ?>
                        </button>
                        
                        <!-- Notifications Dropdown -->
                        <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.12)] border border-paper-dark overflow-hidden z-50 transform origin-top-right transition-all">
                            <div class="px-4 py-3 border-b border-paper-dark flex justify-between items-center bg-paper/50">
                                <h3 class="font-semibold text-[13px] text-ink font-grotesk uppercase tracking-widest">Notifications</h3>
                                <?php if ($unreadCount > 0): ?>
                                    <span id="notifCountLabel" class="bg-iris text-white text-[10px] px-2 py-0.5 rounded-full font-bold"><?= $unreadCount ?> New</span>
                                <?php endif; ?>
                            </div>
                            <div class="max-h-[300px] overflow-y-auto sf-scroll">
                                <?php if (empty($recentNotifs)): ?>
                                    <div class="p-6 text-center text-[13px] text-slate italic">You're all caught up!</div>
                                <?php else: ?>
                                    <div class="divide-y divide-paper-dark">
                                        <?php foreach ($recentNotifs as $n): ?>
                                            <div class="p-4 hover:bg-slate-50 transition-colors <?= !$n['is_read'] ? 'bg-iris/5' : '' ?>">
                                                <div class="flex items-start gap-3">
                                                    <div class="mt-0.5 shrink-0">
                                                        <?php if ($n['type'] === 'order'): ?>
                                                            <div class="w-2 h-2 rounded-full bg-blue-500 ring-4 ring-blue-50"></div>
                                                        <?php elseif ($n['type'] === 'payment'): ?>
                                                            <div class="w-2 h-2 rounded-full bg-emerald-500 ring-4 ring-emerald-50"></div>
                                                        <?php elseif ($n['type'] === 'inventory'): ?>
                                                            <div class="w-2 h-2 rounded-full bg-amber-500 ring-4 ring-amber-50"></div>
                                                        <?php elseif ($n['type'] === 'customer'): ?>
                                                            <div class="w-2 h-2 rounded-full bg-purple-500 ring-4 ring-purple-50"></div>
                                                        <?php else: ?>
                                                            <div class="w-2 h-2 rounded-full bg-slate-400 ring-4 ring-paper"></div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <div class="text-[13px] font-semibold text-ink leading-tight mb-1"><?= htmlspecialchars($n['title']) ?></div>
                                                        <div class="text-[12px] text-slate leading-snug"><?= htmlspecialchars($n['message']) ?></div>
                                                        <div class="text-[10px] text-slate/70 mt-2 font-medium"><?= date('M d, g:i A', strtotime($n['created_at'])) ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <a href="/app/notifications" class="block text-center text-[12px] font-grotesk font-semibold text-iris border-t border-paper-dark py-2.5 hover:bg-paper transition-colors">
                                View all notifications
                            </a>
                        </div>
                    </div>

                    <span class="hidden md:inline font-grotesk font-medium text-[13px] text-slate/80 border-l border-paper-dark pl-5"><?= date('D, j M') ?></span>
                    <a href="/app/orders/create" class="hidden md:flex bg-ink text-white font-grotesk font-semibold text-[13px] px-4 py-2.5 rounded-[10px] hover:bg-ink-light transition-colors shadow-sm items-center gap-1.5 whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                        <span>New order</span>
                    </a>

                    <!-- User Avatar (Right side) -->
                    <div class="relative">
                        <button type="button" onclick="toggleUserMenu()" class="w-8 h-8 rounded-full bg-terracotta flex items-center justify-center font-grotesk font-semibold text-[12px] text-white shrink-0 shadow-sm border border-black/5 hover:opacity-90 transition-opacity focus:outline-none" aria-label="User menu">
                            <?= htmlspecialchars($userInitials) ?>
                        </button>

                        <!-- User Profile Dropdown -->
                        <div id="userMenuDropdown" class="hidden absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.12)] border border-paper-dark overflow-hidden z-50 transform origin-top-right transition-all">
                            <div class="px-4 py-3 border-b border-paper-dark bg-paper/50">
                                <div class="font-grotesk font-semibold text-[13px] text-ink truncate"><?= htmlspecialchars($userName) ?></div>
                                <div class="text-[11px] text-slate font-medium">Owner</div>
                            </div>
                            <div class="py-1">
                                <a href="/app/settings" class="flex items-center gap-2.5 px-4 py-2.5 text-[13px] text-ink hover:bg-paper font-grotesk transition-colors">
                                    <svg class="w-4 h-4 text-slate" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                                    Settings
                                </a>
                                <a href="/auth/logout" class="flex items-center gap-2.5 px-4 py-2.5 text-[13px] text-rose-600 hover:bg-rose-50 font-grotesk transition-colors border-t border-paper-dark/60">
                                    <svg class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                    Log out
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Scrollable Page Content -->
            <main class="flex-1 overflow-y-auto sf-scroll p-4 pb-6 md:pb-8">
                {{content}}
            </main>
        </div>
    </div>
    <script>
    function openMobileSidebar() {
        const backdrop = document.getElementById('mobileSidebarBackdrop');
        const sidebar = document.getElementById('mobileSidebar');
        if (!backdrop || !sidebar) return;
        backdrop.classList.remove('hidden');
        requestAnimationFrame(() => {
            backdrop.classList.remove('opacity-0');
            sidebar.classList.remove('-translate-x-full');
        });
        document.body.classList.add('overflow-hidden');
    }

    function closeMobileSidebar() {
        const backdrop = document.getElementById('mobileSidebarBackdrop');
        const sidebar = document.getElementById('mobileSidebar');
        if (!backdrop || !sidebar) return;
        backdrop.classList.add('opacity-0');
        sidebar.classList.add('-translate-x-full');
        setTimeout(() => {
            backdrop.classList.add('hidden');
        }, 300);
        document.body.classList.remove('overflow-hidden');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeMobileSidebar();
            const notifDropdown = document.getElementById('notifDropdown');
            if (notifDropdown) notifDropdown.classList.add('hidden');
            const userMenuDropdown = document.getElementById('userMenuDropdown');
            if (userMenuDropdown) userMenuDropdown.classList.add('hidden');
        }
    });

    function toggleNotifications() {
        const dropdown = document.getElementById('notifDropdown');
        const userMenu = document.getElementById('userMenuDropdown');
        if (userMenu) userMenu.classList.add('hidden');
        dropdown.classList.toggle('hidden');
        
        // If opening, mark as read via ajax
        if (!dropdown.classList.contains('hidden')) {
            fetch('/app/notifications/read', { method: 'POST' })
            .then(() => {
                const badge = document.getElementById('notifBadge');
                if (badge) badge.remove();
                const label = document.getElementById('notifCountLabel');
                if (label) label.remove();
            });
        }
    }

    function toggleUserMenu() {
        const userMenu = document.getElementById('userMenuDropdown');
        const notifDropdown = document.getElementById('notifDropdown');
        if (notifDropdown) notifDropdown.classList.add('hidden');
        if (userMenu) userMenu.classList.toggle('hidden');
    }
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', (e) => {
        const notifDropdown = document.getElementById('notifDropdown');
        if (notifDropdown && !notifDropdown.classList.contains('hidden')) {
            if (!notifDropdown.contains(e.target) && !e.target.closest('button[onclick="toggleNotifications()"]')) {
                notifDropdown.classList.add('hidden');
            }
        }
        const userMenuDropdown = document.getElementById('userMenuDropdown');
        if (userMenuDropdown && !userMenuDropdown.classList.contains('hidden')) {
            if (!userMenuDropdown.contains(e.target) && !e.target.closest('button[onclick="toggleUserMenu()"]')) {
                userMenuDropdown.classList.add('hidden');
            }
        }
    });
    </script>
</body>
</html>
