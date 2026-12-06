<?php
$st = $settings ?? [];
$storeSlug = $st['slug'] ?? 'store';
$theme = \app\services\StorefrontThemes::get('little_stitches');
$studioName = !empty($st['store_name']) ? $st['store_name'] : ($studio['name'] ?? $theme['store']);
$sinceYear = !empty($studio['created_at']) ? date('Y', strtotime($studio['created_at'])) : $theme['since'];
$city = !empty($st['city']) ? $st['city'] : (!empty($studio['city']) ? $studio['city'] : $theme['city']);
$stands = array (
  0 => 
  array (
    0 => 'Gentle on sensitive skin',
    1 => '100% soft breathable cotton lining with tagless smooth flatlock seams.',
  ),
  1 => 
  array (
    0 => 'Room to grow',
    1 => 'Smart seam allowances designed to let out gracefully as children grow.',
  ),
  2 => 
  array (
    0 => 'Party-ready cheer',
    1 => 'Miniature traditional & festive wear packed with joyous personality.',
  ),
);
$heroPhoto = !empty($st['banner_url']) ? $st['banner_url'] : '';
?>

<section style="padding:clamp(24px,4vw,56px) clamp(16px,4vw,48px) 0;">
  <div style="font-size:12px; color:var(--mu); margin-bottom:12px;">
    <a href="/store/<?= htmlspecialchars($storeSlug) ?>">Home</a> / About
  </div>
  <span style="font-size:12px; letter-spacing:.16em; text-transform:uppercase; color:var(--mu); font-weight:600;">Our story</span>
  <h1 style="margin:14px 0 0; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); letter-spacing:var(--ls); font-size:clamp(34px,5.5vw,72px); line-height:1.02; max-width:920px; text-wrap:balance;">
    Every stitch has a purpose. We make pieces you hold onto for years.
  </h1>
</section>

<section style="padding:clamp(28px,4vw,56px) clamp(16px,4vw,48px); display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%, 300px),1fr)); gap:clamp(24px,4vw,56px); align-items:start;">
  <div style="aspect-ratio:4/5; background:repeating-linear-gradient(135deg,var(--ph) 0 16px,var(--ph2) 16px 17px); border-radius:var(--rc); display:flex; align-items:flex-end; padding:16px; position:relative; overflow:hidden;">
    <?php if (!empty($heroPhoto)): ?>
      <img src="<?= htmlspecialchars($heroPhoto) ?>" alt="<?= htmlspecialchars($studioName) ?>" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
    <?php endif; ?>
    <span style="position:relative; z-index:2; background:var(--sf); color:var(--ink); padding:6px 12px; border-radius:var(--r); font-size:11px; font-weight:600;">The Studio · <?= htmlspecialchars($city) ?></span>
  </div>
  <div style="display:flex; flex-direction:column; gap:16px; font-size:15px; line-height:1.7; color:var(--mu);">
    <p style="margin:0; color:var(--ink); font-size:18px; line-height:1.5;">
      Founded in <?= htmlspecialchars($sinceYear) ?> in <?= htmlspecialchars($city) ?>, <?= htmlspecialchars($studioName) ?> was created to bring back reverence and craft to bespoke fashion.
    </p>
    <p style="margin:0;">Every order starts with a conversation and a tape measure. We keep your measurements on file, so your second piece fits as perfectly as your first, and you can follow each stage from cutting to delivery.</p>
    <p style="margin:0;">We work with local weavers and dyers, pay fair wages, and cut to order to keep waste low.</p>
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; padding-top:16px; border-top:1px solid var(--ln); color:var(--ink);">
      <div><div style="font-family:var(--fd); font-size:clamp(26px, 3.5vw, 36px);"><?= htmlspecialchars($sinceYear) ?></div><div style="font-size:12px; color:var(--mu);">Founded</div></div>
      <div><div style="font-family:var(--fd); font-size:clamp(26px, 3.5vw, 36px);">2,400+</div><div style="font-size:12px; color:var(--mu);">Pieces sewn</div></div>
      <div><div style="font-family:var(--fd); font-size:clamp(26px, 3.5vw, 36px);"><?= htmlspecialchars($city) ?></div><div style="font-size:12px; color:var(--mu);">Studio</div></div>
    </div>
  </div>
</section>

<section style="padding:0 clamp(16px,4vw,48px) clamp(48px,6vw,88px);">
  <h2 style="margin:0 0 20px; font-family:var(--fd); font-weight:var(--dw); text-transform:var(--tt); font-size:clamp(26px,3vw,40px);">What we stand for</h2>
  <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%, 220px),1fr)); gap:16px;">
    <?php foreach ($stands as $s): ?>
      <div style="border:1px solid var(--ln); border-radius:var(--rc); padding:20px; display:flex; flex-direction:column; gap:8px;">
        <div style="font-size:16px; font-weight:600;"><?= htmlspecialchars($s[0]) ?></div>
        <div style="font-size:14px; line-height:1.6; color:var(--mu);"><?= htmlspecialchars($s[1]) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>