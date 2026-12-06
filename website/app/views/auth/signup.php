<div class="min-h-screen grid lg:grid-cols-[1.1fr_1fr]">
  <!-- Left Side (Dark) -->
  <div class="bg-ink text-paper p-[clamp(32px,5vw,64px)] flex-col justify-between hidden lg:flex relative overflow-hidden">
    <!-- Subtle Background Graphic -->
    <div class="absolute -top-[20%] -right-[10%] w-[80%] aspect-square rounded-full bg-gradient-to-br from-iris/10 to-transparent blur-3xl pointer-events-none"></div>

    <a href="/" class="flex items-center gap-3 relative z-10">
      <div class="w-[34px] h-[34px] rounded-[10px] bg-gradient-to-br from-iris to-iris-dark flex items-center justify-center">
        <svg viewBox="0 0 48 48" width="20" height="20" fill="none"><line x1="11" y1="37" x2="37" y2="11" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-dasharray="2 6"></line><circle cx="37" cy="11" r="3.6" fill="#fff"></circle><circle cx="11" cy="37" r="2.8" fill="#fff"></circle></svg>
      </div>
      <span class="font-grotesk font-semibold text-lg">AtelierDesk</span>
    </a>
    
    <div class="relative z-10">
      <div class="font-serif text-[clamp(30px,3.6vw,48px)] leading-tight">Modernize your fashion business today.</div>
      <p class="text-white/60 mt-[18px] max-w-[400px]">Join over 1,000 Nigerian designers who use AtelierDesk to track orders, manage measurements, and collect payments.</p>
      
      <div class="flex items-center gap-4 mt-8">
        <div class="flex -space-x-2">
          <div class="w-8 h-8 rounded-full bg-gray-600 border-2 border-ink"></div>
          <div class="w-8 h-8 rounded-full bg-gray-500 border-2 border-ink"></div>
          <div class="w-8 h-8 rounded-full bg-gray-400 border-2 border-ink"></div>
        </div>
        <div class="text-sm font-grotesk text-white/60">Includes 30-day free trial</div>
      </div>
    </div>
    
    <div class="font-grotesk text-[13px] text-white/40 relative z-10">© <?= date('Y') ?> AtelierDesk Inc.</div>
  </div>

  <!-- Right Side (Light) -->
  <div class="bg-paper p-[clamp(32px,5vw,64px)] flex flex-col justify-center min-h-screen">
    <div class="max-w-full w-full mx-auto">
      <h1 class="font-grotesk font-semibold text-[28px] mb-2 text-ink">Create an account</h1>
      <p class="text-slate mb-7">Start your 30-day free trial</p>
      
      <form action="/auth/signup" method="POST">
        <input type="hidden" name="ref" value="<?= htmlspecialchars($ref ?? '') ?>">
        <label class="font-grotesk text-xs text-slate">Full Name</label>
        <input type="text" name="name" placeholder="Amara Eze" class="w-full bg-white border border-paper-dark rounded-[10px] px-[15px] py-[13px] text-sm mt-1.5 mb-4 text-ink outline-none focus:border-iris focus:ring-1 focus:ring-iris transition-shadow">

        <label class="font-grotesk text-xs text-slate">Studio/Brand Name</label>
        <input type="text" name="studio" placeholder="Amara Stitches" class="w-full bg-white border border-paper-dark rounded-[10px] px-[15px] py-[13px] text-sm mt-1.5 mb-4 text-ink outline-none focus:border-iris focus:ring-1 focus:ring-iris transition-shadow">
        
        <label class="font-grotesk text-xs text-slate">Email</label>
        <input type="email" name="email" placeholder="amara@example.com" class="w-full bg-white border border-paper-dark rounded-[10px] px-[15px] py-[13px] text-sm mt-1.5 mb-4 text-ink outline-none focus:border-iris focus:ring-1 focus:ring-iris transition-shadow">
        
        <label class="font-grotesk text-xs text-slate">Phone Number</label>
        <input type="tel" name="phone" placeholder="+234 800 000 0000" class="w-full bg-white border border-paper-dark rounded-[10px] px-[15px] py-[13px] text-sm mt-1.5 mb-4 text-ink outline-none focus:border-iris focus:ring-1 focus:ring-iris transition-shadow">

        
        <label class="font-grotesk text-xs text-slate">Password</label>
        <div class="relative mt-1.5 mb-6">
          <input type="password" name="password" placeholder="••••••••••" class="w-full bg-white border border-paper-dark rounded-[10px] pl-[15px] pr-[40px] py-[13px] text-sm text-ink outline-none focus:border-iris focus:ring-1 focus:ring-iris transition-shadow">
          <button type="button" class="password-toggle absolute right-3 top-1/2 -translate-y-1/2 text-slate hover:text-ink transition-colors cursor-pointer" aria-label="Toggle password visibility">
            <svg class="eye-open w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
            <svg class="eye-closed w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
          </button>
        </div>
        
        <button type="submit" class="w-full bg-iris text-white font-grotesk font-semibold text-[15px] py-3.5 rounded-[11px] hover:bg-iris-dark transition-colors">Sign up</button>
      </form>
      
      <div class="text-center my-4 text-xs text-slate font-grotesk">or</div>
      
      <button type="button" class="w-full bg-white text-ink border border-paper-dark font-grotesk font-semibold text-sm py-3 rounded-[11px] hover:bg-gray-50 transition-colors flex items-center justify-center gap-2">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
        Sign up with Google
      </button>
      
      <p class="text-center text-[13px] text-slate mt-6">Already have an account? <a href="/auth/signin" class="text-iris hover:underline">Sign in</a></p>
    </div>
  </div>
</div>
