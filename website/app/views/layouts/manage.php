<?php $title = \app\services\PublicSeo::forPath($_SERVER['REQUEST_URI'] ?? '/')['title']; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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

    <script>
        // Flash Alert Auto-dismiss
        const flashAlerts = document.querySelectorAll('[id^="flash-alert"]');
        flashAlerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }, 4000);
        });
    </script>

    <div class="flex min-h-screen bg-paper">
      <aside class="w-64 bg-white border-r border-paper-dark min-h-screen p-6 flex flex-col shrink-0">
        <a href="/manage" class="flex items-center gap-3 mb-10">
          <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-terracotta to-ink flex items-center justify-center">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#fff" stroke-width="2"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path><circle cx="12" cy="12" r="3"></circle></svg>
          </div>
          <span class="font-grotesk font-semibold text-lg text-ink">Manage</span>
        </a>
        
        <nav class="flex-1 space-y-1 font-grotesk text-[15px]">
          <a href="/manage/settings" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-ink hover:bg-paper transition-colors">
            Settings
          </a>
          <a href="/manage/billing" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-ink hover:bg-paper transition-colors">
            Billing
          </a>
        </nav>
        
        <div class="pt-6 border-t border-paper-dark">
          <a href="/app/dashboard" class="flex items-center gap-3 px-3 py-2.5 text-sm text-slate hover:text-ink transition-colors font-grotesk">
            ← Back to App
          </a>
        </div>
      </aside>
      
      <main class="flex-1 p-10 max-w-[1000px]">
        {{content}}
      </main>
    </div>
</body>
</html>
