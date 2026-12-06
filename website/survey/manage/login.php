<?php

declare(strict_types=1);

require_once __DIR__ . '/../db_helper.php';

use Survey\DBHelper;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['survey_admin_id'])) {
    header('Location: /survey/manage/dashboard');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $admin = DBHelper::authenticateAdmin($username, $password);

    if ($admin) {
        $_SESSION['survey_admin_id'] = $admin['id'];
        $_SESSION['survey_admin_username'] = $admin['username'];
        $_SESSION['survey_admin_email'] = $admin['email'];

        header('Location: /survey/manage/dashboard');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Admin Login — AtelierDesk</title>
    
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
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full sf-card p-8 rounded-3xl space-y-6">
        
        <div class="text-center space-y-2">
            <div class="w-[42px] h-[42px] rounded-[12px] bg-gradient-to-br from-iris to-iris-dark flex items-center justify-center mx-auto shadow-md">
                <svg viewBox="0 0 48 48" width="24" height="24" fill="none"><line x1="11" y1="37" x2="37" y2="11" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-dasharray="2 6"></line><circle cx="37" cy="11" r="3.6" fill="#fff"></circle><circle cx="11" cy="37" r="2.8" fill="#fff"></circle></svg>
            </div>
            <h1 class="text-3xl font-serif text-ink tracking-tight">Survey Admin Portal</h1>
            <p class="text-xs font-sans text-slate">Sign in to manage responses & view business metrics</p>
        </div>

        <?php if (!empty($error)): ?>
        <div class="p-3.5 rounded-xl bg-terracotta/10 border border-terracotta/20 text-terracotta text-xs font-grotesk flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-grotesk font-bold text-ink mb-1.5">Username or Email</label>
                <input type="text" name="username" required placeholder="admin" value="admin" class="w-full bg-paper border border-paper-dark rounded-xl px-4 py-2.5 text-sm text-ink placeholder-slate focus:outline-none focus:border-iris">
            </div>

            <div>
                <label class="block text-xs font-grotesk font-bold text-ink mb-1.5">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full bg-paper border border-paper-dark rounded-xl px-4 py-2.5 text-sm text-ink placeholder-slate focus:outline-none focus:border-iris">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-ink text-paper hover:bg-ink-light font-grotesk font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                <i data-lucide="log-in" class="w-4 h-4"></i> Sign In To Survey Admin
            </button>
        </form>

        <div class="text-center pt-2 border-t border-paper-dark">
            <a href="/survey" class="text-xs font-grotesk font-semibold text-slate hover:text-ink transition flex items-center justify-center gap-1">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back to Public Survey
            </a>
        </div>
    </div>

    <script> lucide.createIcons(); </script>
</body>
</html>
