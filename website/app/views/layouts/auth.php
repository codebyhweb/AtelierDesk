<?php $title = \app\services\PublicSeo::forPath($_SERVER['REQUEST_URI'] ?? '/')['title']; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? env('APP_NAME', 'AtelierDesk'), ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="robots" content="noindex,nofollow,noarchive,nosnippet">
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
    </style>
</head>
<body class="font-sans leading-relaxed overflow-x-hidden min-h-screen bg-paper">
    <?php if ($successMsg = \core\Application::$app->session->getFlash('success')): ?>
        <div id="flash-alert-success" class="fixed top-6 right-6 z-[100] flex items-center gap-4 bg-white/90 backdrop-blur-xl border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.08)] p-3 pr-4 rounded-2xl w-auto max-w-sm transition-all duration-500 translate-x-0 opacity-100">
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
        <div id="flash-alert-error" class="fixed top-6 right-6 z-[100] flex items-center gap-4 bg-white/90 backdrop-blur-xl border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.08)] p-3 pr-4 rounded-2xl w-auto max-w-sm transition-all duration-500 translate-x-0 opacity-100">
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
    {{content}}
    <script>
        document.addEventListener('click', function(e) {
            const toggleBtn = e.target.closest('.password-toggle');
            if (!toggleBtn) return;
            
            const input = toggleBtn.parentElement.querySelector('input');
            const svgOpen = toggleBtn.querySelector('.eye-open');
            const svgClosed = toggleBtn.querySelector('.eye-closed');
            
            if (input.type === 'password') {
                input.type = 'text';
                svgOpen.classList.add('hidden');
                svgClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                svgOpen.classList.remove('hidden');
                svgClosed.classList.add('hidden');
            }
        });

        // Flash Alert Auto-dismiss
        const flashAlerts = document.querySelectorAll('[id^="flash-alert"]');
        flashAlerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }, 4000);
        });

        // Form Loading Animation
        document.addEventListener('submit', function(e) {
            if (e.target.tagName === 'FORM') {
                const btn = e.target.querySelector('button[type="submit"]') || e.target.querySelector('button:not([type="button"])');
                if (btn && !btn.disabled) {
                    btn.disabled = true;
                    btn.style.opacity = '0.7';
                    btn.style.cursor = 'not-allowed';
                    btn.innerHTML = `<svg class="animate-spin -ml-1 mr-2 h-5 w-5 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Please wait...`;
                }
            }
        });
    </script>
</body>
</html>
