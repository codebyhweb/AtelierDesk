<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You — AtelierDesk Survey</title>
    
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

    <!-- Navbar -->
    <nav class="max-w-[1200px] w-full mx-auto py-5 px-[clamp(20px,5vw,48px)] flex items-center justify-between shrink-0 relative z-50">
      <a href="/" class="flex items-center gap-3">
        <div class="w-[34px] h-[34px] rounded-[10px] bg-gradient-to-br from-iris to-iris-dark flex items-center justify-center">
          <svg viewBox="0 0 48 48" width="20" height="20" fill="none"><line x1="11" y1="37" x2="37" y2="11" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-dasharray="2 6"></line><circle cx="37" cy="11" r="3.6" fill="#fff"></circle><circle cx="11" cy="37" r="2.8" fill="#fff"></circle></svg>
        </div>
        <span class="font-grotesk font-semibold text-lg text-ink">AtelierDesk</span>
      </a>
      
    </nav>

    <!-- Main Content -->
    <main class="flex-1 max-w-2xl w-full mx-auto px-4 sm:px-6 flex items-center justify-center py-12">
        <div class="sf-card p-8 sm:p-12 rounded-3xl text-center space-y-6">
            
            <div class="h-20 w-20 rounded-full bg-iris-light border border-iris/20 text-iris mx-auto flex items-center justify-center">
                <i data-lucide="check-circle-2" class="w-10 h-10"></i>
            </div>

            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-iris-light text-iris text-xs font-grotesk font-bold">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Response Recorded Successfully
                </span>
                <h1 class="text-4xl sm:text-5xl font-serif text-ink tracking-tight">Thank You For Your Feedback!</h1>
                <p class="text-slate text-sm sm:text-base leading-relaxed max-w-lg mx-auto font-sans">
                    Your insights directly influence how we build AtelierDesk to eliminate operational bottlenecks for fashion studios.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-left pt-2">
                <div class="bg-paper p-4 rounded-2xl border border-paper-dark space-y-1">
                    <div class="text-iris font-grotesk font-bold text-xs flex items-center gap-1.5">
                        <i data-lucide="rocket" class="w-4 h-4"></i> Early Access
                    </div>
                    <p class="text-slate text-xs">If you opted in for early access, our team will reach out as soon as beta spots open.</p>
                </div>

                <div class="bg-paper p-4 rounded-2xl border border-paper-dark space-y-1">
                    <div class="text-terracotta font-grotesk font-bold text-xs flex items-center gap-1.5">
                        <i data-lucide="message-square" class="w-4 h-4"></i> Product Interviews
                    </div>
                    <p class="text-slate text-xs">We value deep insights! If selected for an interview, we'll schedule a brief 20-minute chat.</p>
                </div>
            </div>

            <div class="pt-4 border-t border-paper-dark flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="/" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-ink text-paper font-grotesk font-bold text-xs hover:bg-ink-light transition">
                    Return to Main Website <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
                <a href="/survey" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-paper border border-paper-dark text-ink font-grotesk font-semibold text-xs hover:bg-paper-dark/50 transition">
                    Submit Another Response
                </a>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-paper-dark/60 py-6 text-center text-xs text-slate font-sans">
        © 2026 AtelierDesk & H-Web Technologies Limited. All Rights Reserved.
    </footer>

    <script> lucide.createIcons(); </script>
</body>
</html>
