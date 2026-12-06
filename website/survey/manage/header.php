<?php

declare(strict_types=1);

require_once __DIR__ . '/../db_helper.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['survey_admin_id'])) {
    header('Location: /survey/manage/login');
    exit;
}

$activeTab = $activeTab ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Survey Admin') ?> — AtelierDesk</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Space+Grotesk:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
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

        .sf-card {
            background: #ffffff;
            border: 1px solid var(--color-paper-dark);
            box-shadow: 0 4px 20px rgba(28, 26, 34, 0.03);
        }
    </style>
</head>
<body class="font-sans leading-relaxed min-h-screen flex flex-col">

    <!-- Top Admin Header Bar -->
    <header class="border-b border-paper-dark bg-white/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            
            <div class="flex items-center gap-3">
                <div class="w-[34px] h-[34px] rounded-[10px] bg-gradient-to-br from-iris to-iris-dark flex items-center justify-center">
                    <svg viewBox="0 0 48 48" width="20" height="20" fill="none"><line x1="11" y1="37" x2="37" y2="11" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-dasharray="2 6"></line><circle cx="37" cy="11" r="3.6" fill="#fff"></circle><circle cx="11" cy="37" r="2.8" fill="#fff"></circle></svg>
                </div>
                <div>
                    <span class="font-grotesk font-bold text-base text-ink tracking-tight leading-none block">Survey Admin</span>
                    <span class="text-[11px] text-slate font-sans">AtelierDesk Insights</span>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <nav class="hidden md:flex items-center gap-1 bg-paper p-1.5 rounded-xl border border-paper-dark text-xs font-grotesk font-bold">
                <a href="/survey/manage/dashboard" class="px-3.5 py-1.5 rounded-lg flex items-center gap-2 transition <?= $activeTab === 'dashboard' ? 'bg-ink text-paper' : 'text-slate hover:text-ink' ?>">
                    <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i> Dashboard
                </a>
                <a href="/survey/manage/responses" class="px-3.5 py-1.5 rounded-lg flex items-center gap-2 transition <?= $activeTab === 'responses' ? 'bg-ink text-paper' : 'text-slate hover:text-ink' ?>">
                    <i data-lucide="users" class="w-3.5 h-3.5"></i> Responses
                </a>
                <a href="/survey/manage/export" class="px-3.5 py-1.5 rounded-lg flex items-center gap-2 text-slate hover:text-iris transition">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i> Export CSV
                </a>
                <a href="/survey/manage/settings" class="px-3.5 py-1.5 rounded-lg flex items-center gap-2 transition <?= $activeTab === 'settings' ? 'bg-ink text-paper' : 'text-slate hover:text-ink' ?>">
                    <i data-lucide="settings" class="w-3.5 h-3.5"></i> Settings
                </a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="/survey" target="_blank" class="text-xs font-grotesk font-semibold text-slate hover:text-ink px-3 py-1.5 rounded-lg border border-paper-dark hover:bg-paper transition flex items-center gap-1.5">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i> View Survey
                </a>
                <a href="/survey/manage/logout" class="text-xs font-grotesk font-semibold text-terracotta hover:text-rose-700 px-3 py-1.5 rounded-lg border border-terracotta/20 bg-terracotta/10 hover:bg-terracotta/20 transition flex items-center gap-1.5">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Sign Out
                </a>
            </div>

        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-6">
