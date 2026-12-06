<?php
$pageMetadata = \app\services\PublicSeo::forPath($_SERVER['REQUEST_URI'] ?? '/');
$title = $pageMetadata['title'];
$description = $pageMetadata['description'];
$indexable = $pageMetadata['indexable'];
$canonical = $pageMetadata['canonical'];
$structuredData = $pageMetadata['structuredData'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? env('APP_NAME', 'AtelierDesk'), ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($description ?? 'AtelierDesk helps fashion studios manage customers, orders and payments.', ENT_QUOTES, 'UTF-8') ?>">
    <meta name="robots" content="<?= !empty($indexable) ? 'index,follow' : 'noindex,nofollow,noarchive,nosnippet' ?>">
    <?php if (!empty($canonical)): ?>
    <link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <?php if (!empty($indexable)): ?>
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="AtelierDesk">
    <meta property="og:title" content="<?= htmlspecialchars($title ?? 'AtelierDesk', ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($description ?? 'AtelierDesk helps fashion studios manage customers, orders and payments.', ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image" content="<?= htmlspecialchars(\app\services\PublicSeo::url('/assets/atelierdesk-social.png'), ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image:secure_url" content="<?= htmlspecialchars(\app\services\PublicSeo::url('/assets/atelierdesk-social.png'), ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="AtelierDesk tools for managing fashion studio clients, measurements, orders and payments">
    <?php if (!empty($canonical)): ?>
    <meta property="og:url" content="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($title ?? 'AtelierDesk', ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($description ?? 'AtelierDesk helps fashion studios manage customers, orders and payments.', ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars(\app\services\PublicSeo::url('/assets/atelierdesk-social.png'), ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:image:alt" content="AtelierDesk tools for managing fashion studio clients, measurements, orders and payments">
    <?php endif; ?>
    <?php if (!empty($structuredData)): ?>
    <script type="application/ld+json"><?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?></script>
    <?php endif; ?>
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
<body class="font-sans leading-relaxed overflow-x-hidden min-h-screen flex flex-col">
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
    
    <nav class="max-w-[1200px] w-full mx-auto py-5 px-[clamp(20px,5vw,48px)] flex items-center justify-between shrink-0 relative z-50">
      <a href="/" class="flex items-center gap-3">
        <div class="w-[34px] h-[34px] rounded-[10px] bg-gradient-to-br from-iris to-iris-dark flex items-center justify-center">
          <svg viewBox="0 0 48 48" width="20" height="20" fill="none"><line x1="11" y1="37" x2="37" y2="11" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-dasharray="2 6"></line><circle cx="37" cy="11" r="3.6" fill="#fff"></circle><circle cx="11" cy="37" r="2.8" fill="#fff"></circle></svg>
        </div>
        <span class="font-grotesk font-semibold text-lg text-ink">AtelierDesk</span>
      </a>
      
      <!-- Desktop Menu -->
      <div class="hidden md:flex items-center gap-7 font-grotesk text-sm text-ink-light">
        <a href="/features" class="hover:text-ink transition-colors">Features</a>
        <a href="/pricing" class="hover:text-ink transition-colors">Pricing</a>
        <a href="/stories" class="hover:text-ink transition-colors">Stories</a>
        <a href="/auth/signin" class="text-ink font-medium ml-2">Log in</a>
        <a href="/auth/signup" class="bg-ink text-paper font-semibold py-2.5 px-4.5 rounded-xl hover:bg-ink-light transition-colors">Start free</a>
      </div>

      <!-- Mobile Hamburger -->
      <button id="mobile-menu-btn" class="md:hidden text-ink p-2 -mr-2 cursor-pointer outline-none">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="12" x2="20" y2="12"></line><line x1="4" y1="6" x2="20" y2="6"></line><line x1="4" y1="18" x2="20" y2="18"></line></svg>
      </button>
    </nav>

    <!-- Mobile Sidebar Overlay -->
    <div id="mobile-overlay" class="fixed inset-0 bg-ink/50 backdrop-blur-sm z-[60] hidden opacity-0 transition-opacity duration-300"></div>
    
    <!-- Mobile Sidebar -->
    <aside id="mobile-sidebar" class="fixed top-0 right-0 h-full w-[280px] bg-paper shadow-2xl z-[70] translate-x-full transition-transform duration-300 ease-in-out flex flex-col">
      <div class="flex items-center justify-between p-6 border-b border-paper-dark">
        <span class="font-grotesk font-semibold text-lg text-ink">Menu</span>
        <button id="mobile-close-btn" class="text-ink p-2 -mr-2 cursor-pointer">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <div class="flex flex-col p-6 gap-6 font-grotesk text-lg">
        <a href="/features" class="text-ink font-medium border-b border-paper-dark pb-4">Features</a>
        <a href="/pricing" class="text-ink font-medium border-b border-paper-dark pb-4">Pricing</a>
        <a href="/stories" class="text-ink font-medium border-b border-paper-dark pb-4">Stories</a>
        <div class="mt-4 flex flex-col gap-3">
          <a href="/auth/signin" class="text-center text-ink font-semibold py-3.5 border border-paper-dark rounded-xl">Log in</a>
          <a href="/auth/signup" class="text-center bg-iris text-white font-semibold py-3.5 rounded-xl">Start free trial</a>
        </div>
      </div>
    </aside>

    <div class="flex-1 w-full">
        {{content}}
    </div>

    <footer class="w-full bg-white border-t border-paper-dark py-[clamp(60px,8vw,100px)] px-[clamp(20px,5vw,48px)] shrink-0 mt-auto relative z-10">
      <div class="max-w-[1200px] mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-12 mb-16">
          
          <!-- Brand & Description -->
          <div class="md:col-span-4 lg:col-span-5">
            <a href="/" class="flex items-center gap-3 mb-6">
              <div class="w-[34px] h-[34px] rounded-[10px] bg-gradient-to-br from-iris to-iris-dark flex items-center justify-center">
                <svg viewBox="0 0 48 48" width="20" height="20" fill="none"><line x1="11" y1="37" x2="37" y2="11" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-dasharray="2 6"></line><circle cx="37" cy="11" r="3.6" fill="#fff"></circle><circle cx="11" cy="37" r="2.8" fill="#fff"></circle></svg>
              </div>
              <span class="font-grotesk font-semibold text-xl text-ink">AtelierDesk</span>
            </a>
            <p class="text-slate font-grotesk text-[15px] leading-relaxed max-w-[320px] mb-8">
              The all-in-one operating system for Nigerian fashion studios. Stop losing measurements, track every order, and get paid faster.
            </p>
            <div class="flex gap-4">
              <a href="#" aria-label="Twitter" class="w-10 h-10 rounded-full bg-paper border border-paper-dark flex items-center justify-center text-slate hover:text-iris hover:border-iris transition-colors">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path></svg>
              </a>
              <a href="#" aria-label="Instagram" class="w-10 h-10 rounded-full bg-paper border border-paper-dark flex items-center justify-center text-slate hover:text-iris hover:border-iris transition-colors">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
              </a>
              <a href="#" aria-label="LinkedIn" class="w-10 h-10 rounded-full bg-paper border border-paper-dark flex items-center justify-center text-slate hover:text-iris hover:border-iris transition-colors">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
              </a>
            </div>
          </div>

          <!-- Links Grid -->
          <div class="md:col-span-8 lg:col-span-7 grid grid-cols-2 md:grid-cols-3 gap-8 font-grotesk">
            <div>
              <h4 class="font-semibold text-ink mb-6">Product</h4>
              <ul class="space-y-4 text-[15px]">
                <li><a href="/features" class="text-slate hover:text-ink transition-colors">Features</a></li>
                <li><a href="/pricing" class="text-slate hover:text-ink transition-colors">Pricing</a></li>
                <li><a href="/stories" class="text-slate hover:text-ink transition-colors">Customer Stories</a></li>
                <li><a href="/integrations" class="text-slate hover:text-ink transition-colors flex items-center gap-2">Integrations <span class="bg-iris-light text-iris text-[10px] py-0.5 px-2 rounded-full uppercase font-bold tracking-wider">New</span></a></li>
                <li><a href="/changelog" class="text-slate hover:text-ink transition-colors">Changelog</a></li>
              </ul>
            </div>
            <div>
              <h4 class="font-semibold text-ink mb-6">Resources</h4>
              <ul class="space-y-4 text-[15px]">
                <li><a href="/help" class="text-slate hover:text-ink transition-colors">Help Center</a></li>
                <li><a href="/guide" class="text-slate hover:text-ink transition-colors">Fashion Business Guide</a></li>
                <li><a href="/tutorials" class="text-slate hover:text-ink transition-colors">Video Tutorials</a></li>
                <li><a href="/forum" class="text-slate hover:text-ink transition-colors">Community Forum</a></li>
              </ul>
            </div>
            <div>
              <h4 class="font-semibold text-ink mb-6">Company</h4>
              <ul class="space-y-4 text-[15px]">
                <li><a href="/about" class="text-slate hover:text-ink transition-colors">About Us</a></li>
                <li><a href="/careers" class="text-slate hover:text-ink transition-colors">Careers</a></li>
                <li><a href="/contact" class="text-slate hover:text-ink transition-colors">Contact</a></li>
                <li><a href="/privacy" class="text-slate hover:text-ink transition-colors">Privacy Policy</a></li>
                <li><a href="/terms" class="text-slate hover:text-ink transition-colors">Terms of Service</a></li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Bottom Bar -->
        <div class="flex flex-col md:flex-row items-center justify-between pt-8 border-t border-paper-dark font-grotesk text-[13px] text-slate gap-4">
          <div class="flex items-center gap-6">
            <span>© <?= date('Y') ?> AtelierDesk Inc. All rights reserved.</span>
            <span class="flex items-center gap-2"><span class="relative flex h-2.5 w-2.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#4FC3A1] opacity-75"></span><span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-[#4FC3A1]"></span></span> All systems operational</span>
          </div>
          <div class="flex gap-6">
            <a href="/privacy" class="hover:text-ink transition-colors">Privacy</a>
            <a href="/terms" class="hover:text-ink transition-colors">Terms</a>
            <a href="/cookies" class="hover:text-ink transition-colors">Cookies</a>
          </div>
        </div>
      </div>
    </footer>
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('mobile-menu-btn');
        const closeBtn = document.getElementById('mobile-close-btn');
        const sidebar = document.getElementById('mobile-sidebar');
        const overlay = document.getElementById('mobile-overlay');

        const openMenu = () => {
          overlay.classList.remove('hidden');
          // Flash Alert Auto-dismiss
          const flashAlerts = document.querySelectorAll('[id^="flash-alert"]');
          flashAlerts.forEach(alert => {
              setTimeout(() => {
                  alert.style.opacity = '0';
                  setTimeout(() => alert.remove(), 500);
              }, 4000);
          });
          // small delay to allow display:block to apply before animating opacity
          setTimeout(() => {
            overlay.classList.remove('opacity-0');
            sidebar.classList.remove('translate-x-full');
          }, 10);
          document.body.style.overflow = 'hidden';
        };

        const closeMenu = () => {
          overlay.classList.add('opacity-0');
          sidebar.classList.add('translate-x-full');
          setTimeout(() => {
            overlay.classList.add('hidden');
          }, 300);
          document.body.style.overflow = '';
        };

        btn.addEventListener('click', openMenu);
        closeBtn.addEventListener('click', closeMenu);
        overlay.addEventListener('click', closeMenu);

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
      });
    </script>
</body>
</html>
