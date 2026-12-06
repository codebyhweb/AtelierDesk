<div class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md bg-white p-8 rounded-3xl shadow-lg border border-paper-dark relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-iris/10 rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>
        
        <h1 class="font-serif text-4xl text-ink mb-2">Admin Portal</h1>
        <p class="text-slate font-grotesk text-sm mb-8">Sign in to manage the SaaS platform.</p>

        <?php if ($error = session()->getFlash('error')): ?>
            <div class="bg-rose-50 text-rose-700 border border-rose-200 p-4 rounded-xl mb-6 font-grotesk text-sm">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="/manage/login" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Email Address</label>
                <input type="email" name="email" class="w-full bg-paper border border-paper-dark px-4 py-3 rounded-xl focus:border-iris outline-none" required>
            </div>
            
            <div>
                <label class="block text-xs font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Password</label>
                <input type="password" name="password" class="w-full bg-paper border border-paper-dark px-4 py-3 rounded-xl focus:border-iris outline-none" required>
            </div>

            <button type="submit" class="w-full bg-ink text-white py-3 rounded-xl font-grotesk font-semibold hover:bg-ink/90 transition-colors mt-2">Sign In</button>
        </form>
    </div>
</div>
