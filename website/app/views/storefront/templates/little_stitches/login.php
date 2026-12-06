<?php
$st = $settings ?? [];
$storeSlug = $st['slug'] ?? 'store';
$theme = \app\services\StorefrontThemes::get('little_stitches');
$studioName = !empty($st['store_name']) ? $st['store_name'] : ($studio['name'] ?? $theme['store']);
$heroPhoto = !empty($st['banner_url']) ? $st['banner_url'] : '';
$whatsappNum = !empty($st['whatsapp_number']) ? preg_replace('/[^0-9]/', '', $st['whatsapp_number']) : preg_replace('/[^0-9]/', '', $studio['phone'] ?? '');
?>

<section style="padding:clamp(28px,6vw,88px) clamp(16px,4vw,48px);">
  <div style="font-size:12px; color:var(--mu); margin-bottom:18px;">
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>">Home</a> / Account
  </div>

  <?php if (!empty($error)): ?>
    <div style="max-width:960px; margin:0 auto 20px; padding:14px 18px; background:#FDF2F2; border:1px solid #F8B4B4; color:#9B1C1C; border-radius:var(--r); font-size:14px;">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>
  <?php if (!empty($success)): ?>
    <div style="max-width:960px; margin:0 auto 20px; padding:14px 18px; background:#F3FAF7; border:1px solid #84E1BC; color:#0E5A4B; border-radius:var(--r); font-size:14px;">
      <?= htmlspecialchars($success) ?>
    </div>
  <?php endif; ?>

  <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%, 320px),1fr)); gap:clamp(28px,4vw,56px); align-items:center; max-width:960px; margin:0 auto;">
    <div class="sf-desktop-only" style="aspect-ratio:4/5; max-height:560px; background:repeating-linear-gradient(135deg,var(--ph) 0 16px,var(--ph2) 16px 17px); border-radius:var(--rc); overflow:hidden; position:relative;">
      <?php if (!empty($heroPhoto)): ?>
        <img src="<?= htmlspecialchars($heroPhoto) ?>" alt="<?= htmlspecialchars($studioName) ?>" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
      <?php endif; ?>
    </div>

    <div style="max-width:440px; width:100%; display:flex; flex-direction:column; gap:16px;">
      <h1 id="authTitle" style="margin:0; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(32px,4vw,50px);">Welcome back</h1>
      <p id="authSub" style="margin:0; font-size:15px; color:var(--mu); line-height:1.6;">Sign in to access your saved measurements and track orders.</p>
      
      <div style="display:flex; border:1px solid var(--ln); border-radius:var(--r); padding:4px;">
        <div onclick="switchAuthTab('login')" id="tabLogin" style="flex:1; text-align:center; padding:10px; font-size:13px; font-weight:600; cursor:pointer; background:var(--ink); color:var(--bg); border-radius:var(--r);">Sign in</div>
        <div onclick="switchAuthTab('reg')" id="tabReg" style="flex:1; text-align:center; padding:10px; font-size:13px; font-weight:600; cursor:pointer; background:transparent; color:var(--ink); border-radius:var(--r);">Create account</div>
      </div>

      <form id="authForm" method="POST" action="/store/<?= htmlspecialchars($storeSlug) ?>/login" style="display:flex; flex-direction:column; gap:14px;">
        <label id="fullNameField" style="display:none; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
          Full name
          <input name="name" id="nameInput" placeholder="Ada Nwosu" style="padding:13px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
        </label>
        
        <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
          <span id="identLabel">Email or phone</span>
          <input required name="identifier" id="identInput" placeholder="ada.nwosu@gmail.com" style="padding:13px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
        </label>

        <label id="phoneField" style="display:none; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
          Phone / WhatsApp
          <input name="phone" id="phoneInput" placeholder="+234 803 555 0192" style="padding:13px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
        </label>

        <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
          Password
          <input type="password" required name="password" placeholder="••••••••" style="padding:13px; border:1px solid var(--ln); border-radius:var(--r); background:var(--sf); font-size:14px; outline:none; color:inherit;">
        </label>

        <div id="keepSignedInRow" style="display:flex; justify-content:space-between; font-size:13px; align-items:center;">
          <label style="display:flex; gap:8px; align-items:center; cursor:pointer;"><input type="checkbox" name="remember" value="1" checked style="accent-color:var(--ac);"> Keep me signed in</label>
          <span onclick="alert('Contact studio via WhatsApp or email to reset credentials.')" style="text-decoration:underline; cursor:pointer;">Forgot password?</span>
        </div>

        <button type="submit" id="authSubmitBtn" class="btn-theme" style="width:100%; padding:14px;">Sign in</button>
        <?php if (!empty($whatsappNum)): ?>
          <a href="https://wa.me/<?= $whatsappNum ?>?text=<?= urlencode('Hello, I would like to sign in or order via WhatsApp.') ?>" target="_blank" class="btn-outline" style="width:100%; padding:13px; text-align:center; box-sizing:border-box;">Continue with WhatsApp</a>
        <?php endif; ?>
      </form>
    </div>
  </div>
</section>

<script>
let currentAuthMode = 'login';
function switchAuthTab(tab) {
  currentAuthMode = tab;
  const isLogin = tab === 'login';
  document.getElementById('tabLogin').style.background = isLogin ? 'var(--ink)' : 'transparent';
  document.getElementById('tabLogin').style.color = isLogin ? 'var(--bg)' : 'var(--ink)';
  document.getElementById('tabReg').style.background = !isLogin ? 'var(--ink)' : 'transparent';
  document.getElementById('tabReg').style.color = !isLogin ? 'var(--bg)' : 'var(--ink)';
  
  const form = document.getElementById('authForm');
  form.action = isLogin ? '/store/<?= htmlspecialchars($storeSlug) ?>/login' : '/store/<?= htmlspecialchars($storeSlug) ?>/register';
  
  document.getElementById('fullNameField').style.display = isLogin ? 'none' : 'flex';
  document.getElementById('phoneField').style.display = isLogin ? 'none' : 'flex';
  document.getElementById('identLabel').innerText = isLogin ? 'Email or phone' : 'Email address';
  document.getElementById('identInput').name = isLogin ? 'identifier' : 'email';
  document.getElementById('identInput').type = isLogin ? 'text' : 'email';
  
  document.getElementById('authTitle').innerText = isLogin ? 'Welcome back' : 'Create an account';
  document.getElementById('authSub').innerText = isLogin ? 'Sign in to access your saved measurements and track orders.' : 'Save your measurements once, track every stitch, and reorder effortlessly.';
  document.getElementById('authSubmitBtn').innerText = isLogin ? 'Sign in' : 'Create account';
}
</script>
