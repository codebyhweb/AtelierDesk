<?php
/** @var $exception \Exception */
$title = 'Error ' . $exception->getCode() . ' - AtelierDesk';
?>

<div class="min-h-[75vh] flex items-center justify-center py-20 px-[clamp(20px,5vw,48px)]">
    <div class="max-w-2xl w-full text-center">
        <!-- Error Code with Glassmorphism/Glow -->
        <div class="text-[clamp(80px,15vw,180px)] font-serif text-iris-dark leading-none tracking-tighter mb-6 relative inline-block">
            <?= $exception->getCode() ?>
            <!-- Decorative blur -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-gradient-to-r from-iris via-terracotta to-iris-dark blur-3xl opacity-20 -z-10 rounded-full pointer-events-none"></div>
        </div>
        
        <!-- Error Message -->
        <h1 class="text-[clamp(24px,3vw,36px)] font-grotesk font-bold text-ink mb-6 tracking-tight">
            <?= htmlspecialchars($exception->getMessage()) ?>
        </h1>
        
        <p class="text-slate text-[17px] leading-relaxed max-w-lg mx-auto mb-10">
            We're sorry, but something went wrong. The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
        </p>
        
        <!-- Actions -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="/" class="bg-ink text-white font-grotesk font-semibold px-8 py-4 rounded-xl hover:bg-slate transition-colors inline-flex items-center gap-2 group">
                <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                Return Home
            </a>
            <button onclick="window.history.back()" class="bg-paper border border-paper-dark text-ink font-grotesk font-semibold px-8 py-4 rounded-xl hover:border-slate transition-colors inline-flex items-center gap-2 group">
                <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Go Back
            </button>
        </div>
    </div>
</div>
