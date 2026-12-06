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
      <div class="font-serif text-[clamp(30px,3.6vw,48px)] leading-tight">Almost there.</div>
      <p class="text-white/60 mt-[18px] max-w-[400px]">We just need to verify your email address to secure your new AtelierDesk workspace.</p>
    </div>
    
    <div class="font-grotesk text-[13px] text-white/40 relative z-10">© <?= date('Y') ?> AtelierDesk Inc.</div>
  </div>

  <!-- Right Side (Light) -->
  <div class="bg-paper p-[clamp(32px,5vw,64px)] flex flex-col justify-center min-h-screen">
    <div class="max-w-full w-full mx-auto">
      <h1 class="font-grotesk font-semibold text-[28px] mb-2 text-ink">Check your email</h1>
      <p class="text-slate mb-7">We sent a verification code to your email.</p>
      
      <form action="/auth/verify" method="POST">
        <label class="font-grotesk text-xs text-slate">Verification Code</label>
        <div class="mt-1.5 mb-6">
          <input type="text" name="otp" placeholder="A6SD436" class="w-full bg-white border border-paper-dark rounded-[10px] px-[15px] py-[13px] text-lg text-ink outline-none focus:border-iris focus:ring-1 focus:ring-iris transition-shadow tracking-[0.2em] uppercase font-mono text-center">
        </div>
        
        <button type="submit" class="w-full bg-iris text-white font-grotesk font-semibold text-[15px] py-3.5 rounded-[11px] hover:bg-iris-dark transition-colors">Verify account</button>
      </form>
      
      <form action="/auth/resend" method="POST" id="resend-form" class="hidden">
        <input type="hidden" name="type" value="verify">
      </form>
      <p class="text-center text-[13px] text-slate mt-8">Didn't receive the code? 
        <button type="button" onclick="document.getElementById('resend-form').submit()" id="resend-btn" class="text-iris hover:underline disabled:opacity-50 disabled:no-underline disabled:cursor-not-allowed">Click to resend</button>
        <span id="resend-timer" class="text-slate hidden"> (in <span>60</span>s)</span>
      </p>
    </div>
  </div>
</div>

<?php
$lastResend = \core\Application::$app->session->get('last_resend_time') ?? 0;
$now = time();
$remaining = 60 - ($now - $lastResend);
if ($remaining < 0) $remaining = 0;
?>
<script>
    const remainingTime = <?= $remaining ?>;
    const resendBtn = document.getElementById('resend-btn');
    const resendTimer = document.getElementById('resend-timer');
    const timerSpan = resendTimer.querySelector('span');
    
    if (remainingTime > 0) {
        resendBtn.disabled = true;
        resendTimer.classList.remove('hidden');
        let timeLeft = remainingTime;
        
        const interval = setInterval(() => {
            timeLeft--;
            if (timeLeft <= 0) {
                clearInterval(interval);
                resendBtn.disabled = false;
                resendTimer.classList.add('hidden');
            } else {
                timerSpan.textContent = timeLeft;
            }
        }, 1000);
    }
</script>
