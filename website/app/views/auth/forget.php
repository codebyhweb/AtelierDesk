<div class="min-h-screen grid lg:grid-cols-[1.1fr_1fr]">
  <!-- Left Side (Dark) -->
  <div class="bg-ink text-paper p-[clamp(32px,5vw,64px)] flex-col justify-between hidden lg:flex relative overflow-hidden">
    <!-- Subtle Background Graphic -->
    <div class="absolute -top-[20%] -right-[10%] w-[80%] aspect-square rounded-full bg-gradient-to-br from-terracotta/10 to-transparent blur-3xl pointer-events-none"></div>

    <a href="/" class="flex items-center gap-3 relative z-10">
      <div class="w-[34px] h-[34px] rounded-[10px] bg-gradient-to-br from-iris to-iris-dark flex items-center justify-center">
        <svg viewBox="0 0 48 48" width="20" height="20" fill="none"><line x1="11" y1="37" x2="37" y2="11" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-dasharray="2 6"></line><circle cx="37" cy="11" r="3.6" fill="#fff"></circle><circle cx="11" cy="37" r="2.8" fill="#fff"></circle></svg>
      </div>
      <span class="font-grotesk font-semibold text-lg">AtelierDesk</span>
    </a>
    
    <div class="relative z-10">
      <div class="font-serif text-[clamp(30px,3.6vw,48px)] leading-tight">Secure your studio.</div>
      <p class="text-white/60 mt-[18px] max-w-[400px]">We'll send you a secure OTP to reset your password and get you back into your workspace.</p>
    </div>
    
    <div class="font-grotesk text-[13px] text-white/40 relative z-10">© <?= date('Y') ?> AtelierDesk Inc.</div>
  </div>

  <!-- Right Side (Light) -->
  <div class="bg-paper p-[clamp(32px,5vw,64px)] flex flex-col justify-center min-h-screen">
    <div class="max-w-full w-full mx-auto">
      <h1 class="font-grotesk font-semibold text-[28px] mb-2 text-ink">Forgot password?</h1>
      <p class="text-slate mb-7">Enter your email and we'll send you a recovery code.</p>
      
      <form action="/auth/forget" method="POST">
        <label class="font-grotesk text-xs text-slate">Email</label>
        <input type="email" name="email" placeholder="amara@example.com" class="w-full bg-white border border-paper-dark rounded-[10px] px-[15px] py-[13px] text-sm mt-1.5 mb-6 text-ink outline-none focus:border-iris focus:ring-1 focus:ring-iris transition-shadow">
        
        <button type="submit" class="w-full bg-ink text-white font-grotesk font-semibold text-[15px] py-3.5 rounded-[11px] hover:bg-ink-light transition-colors">Send recovery code</button>
      </form>
      
      <p class="text-center text-[13px] text-slate mt-8"><a href="/auth/signin" class="text-iris hover:underline">&larr; Back to sign in</a></p>
    </div>
  </div>
</div>
