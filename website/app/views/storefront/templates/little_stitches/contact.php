<?php
$st = $settings ?? [];
$storeSlug = $st['slug'] ?? 'store';
$theme = \app\services\StorefrontThemes::get('little_stitches');
$studioName = !empty($st['store_name']) ? $st['store_name'] : ($studio['name'] ?? $theme['store']);
$city = !empty($st['city']) ? $st['city'] : (!empty($studio['city']) ? $studio['city'] : $theme['city']);
$address = !empty($st['address']) ? $st['address'] : ($studio['address'] ?? ($city . ', Nigeria'));
$email = !empty($st['contact_email']) ? $st['contact_email'] : ($studio['email'] ?? 'hello@' . $storeSlug . '.atelierdesk.store');
$phone = !empty($st['contact_phone']) ? $st['contact_phone'] : ($studio['phone'] ?? '+234 800 000 0000');
$whatsappNum = !empty($st['whatsapp_number']) ? preg_replace('/[^0-9]/', '', $st['whatsapp_number']) : preg_replace('/[^0-9]/', '', $phone);
?>

<section style="padding:clamp(24px,4vw,56px) clamp(16px,4vw,48px);">
  <div style="font-size:12px; color:var(--mu); margin-bottom:12px;">
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>">Home</a> / Contact
  </div>

  <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%, 300px),1fr)); gap:clamp(28px,4vw,56px); align-items:start;">
    <div style="display:flex; flex-direction:column; gap:16px;">
      <h1 style="margin:0; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(34px,5vw,64px); line-height:1.05;">Let's make something for you</h1>
      <p style="margin:0; font-size:15px; line-height:1.6; color:var(--mu);">Book a fitting, ask about a custom piece, or check on an order. We reply within a few hours.</p>
      
      <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%, 180px),1fr)); gap:12px; margin-top:8px;">
        <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:16px;">
          <div style="font-size:12px; color:var(--mu);">WhatsApp</div>
          <div style="font-size:14px; font-weight:600; margin-top:4px;">
            <?php if (!empty($whatsappNum)): ?>
              <a href="https://wa.me/<?= $whatsappNum ?>" target="_blank" style="text-decoration:underline;"><?= htmlspecialchars($phone) ?></a>
            <?php else: ?>
              <?= htmlspecialchars($phone) ?>
            <?php endif; ?>
          </div>
        </div>
        <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:16px;">
          <div style="font-size:12px; color:var(--mu);">Email</div>
          <div style="font-size:14px; font-weight:600; margin-top:4px; word-break:break-all;"><a href="mailto:<?= htmlspecialchars($email) ?>" style="text-decoration:underline;"><?= htmlspecialchars($email) ?></a></div>
        </div>
        <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:16px;">
          <div style="font-size:12px; color:var(--mu);">Studio</div>
          <div style="font-size:14px; font-weight:600; margin-top:4px;"><?= htmlspecialchars($address) ?></div>
        </div>
        <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:16px;">
          <div style="font-size:12px; color:var(--mu);">Hours</div>
          <div style="font-size:14px; font-weight:600; margin-top:4px;">Mon–Sat, 9am–7pm</div>
        </div>
      </div>
    </div>

    <div style="background:var(--sf); border:1px solid var(--ln); border-radius:var(--rc); padding:clamp(20px,3vw,32px); display:flex; flex-direction:column; gap:14px;">
      <div style="font-size:18px; font-weight:600;">Send a message</div>
      <form onsubmit="event.preventDefault(); alert('Message sent! Our atelier stylist will reach out promptly.');" style="display:flex; flex-direction:column; gap:12px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%, 140px),1fr)); gap:12px;">
          <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
            Full name
            <input required placeholder="Your name" style="padding:12px; border:1px solid var(--ln); border-radius:var(--r); background:var(--bg); font-size:14px; outline:none;">
          </label>
          <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
            Phone / WhatsApp
            <input required placeholder="+234..." style="padding:12px; border:1px solid var(--ln); border-radius:var(--r); background:var(--bg); font-size:14px; outline:none;">
          </label>
        </div>
        <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
          Email
          <input type="email" required placeholder="you@email.com" style="padding:12px; border:1px solid var(--ln); border-radius:var(--r); background:var(--bg); font-size:14px; outline:none;">
        </label>
        <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
          I'm interested in
          <select style="padding:12px; border:1px solid var(--ln); border-radius:var(--r); background:var(--bg); font-size:14px;">
            <option>Booking a fitting</option>
            <option>A custom bespoke piece</option>
            <option>Bridal / Wedding consultation</option>
            <option>An existing order status</option>
          </select>
        </label>
        <label style="display:flex; flex-direction:column; gap:6px; font-size:12px; color:var(--mu);">
          Message
          <textarea rows="4" placeholder="Tell us about the occasion, desired date, and styling ideas…" style="padding:12px; border:1px solid var(--ln); border-radius:var(--r); background:var(--bg); font-size:14px; outline:none; resize:vertical;"></textarea>
        </label>
        <button type="submit" style="background:var(--ac); color:var(--aci); border-radius:var(--r); padding:14px; font-size:14px; font-weight:600; text-align:center; cursor:pointer; border:none;">Send message</button>
      </form>
    </div>
  </div>
</section>