<?php
$title = $title ?? 'Theme & Store Customization - AtelierDesk';
$st = $settings ?? [];
$pay = $payments ?? [];
$allThemes = $themes ?? \app\services\StorefrontThemes::all();
$selectedTemplate = $st['template'] ?? 'atelier';
$currentTheme = $activeTheme ?? \app\services\StorefrontThemes::get($selectedTemplate);
$storeSlug = $st['slug'] ?? 'my-studio';
$depositPercent = $pay['deposit_percent'] ?? '50%';
?>

<div class="max-w-[1400px] mx-auto space-y-7 pb-16">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl md:text-4xl text-ink leading-tight">Storefront Theme & Customization</h1>
            <p class="text-slate text-[14.5px] font-sans mt-1">
                Select your atelier design template, customize colors and announcement messages, and configure payments.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="/store/<?= htmlspecialchars($storeSlug) ?>" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-paper-dark bg-white font-grotesk text-[13.5px] font-semibold text-ink hover:border-iris hover:text-iris transition-colors shadow-sm">
                <svg class="w-4 h-4 text-iris" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                Preview Live Store (<?= htmlspecialchars($currentTheme['name']) ?>)
            </a>
        </div>
    </div>

    <!-- Navigation Sub-tabs -->
    <div class="flex items-center gap-2 border-b border-paper-dark pb-2 overflow-x-auto hide-scrollbar">
        <a href="/app/storefront" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold text-slate hover:text-ink hover:bg-paper transition-colors">
            Overview
        </a>
        <a href="/app/storefront/products" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold text-slate hover:text-ink hover:bg-paper transition-colors">
            Products & Catalog
        </a>
        <a href="/app/storefront/orders" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold text-slate hover:text-ink hover:bg-paper transition-colors">
            Orders
        </a>
        <a href="/app/storefront/settings" class="px-4 py-2 rounded-full font-grotesk text-[13.5px] font-semibold bg-ink text-white shadow-sm">
            Theme & Store Customization
        </a>
    </div>

    <form method="POST" action="/app/storefront/settings" enctype="multipart/form-data" class="space-y-8" id="storeSettingsForm">
        
        <!-- 1. Storefront Design & 10 Templates (Direct from AtelierDesk App UI) -->
        <div class="bg-white border border-paper-dark rounded-3xl p-6 md:p-8 shadow-sm space-y-7">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-paper-dark pb-5">
                <div>
                    <h2 class="font-serif text-2xl text-ink">Choose a Storefront Template</h2>
                    <p class="text-slate text-[13.5px] font-sans mt-0.5">10 handcrafted atelier templates designed for African fashion houses and independent designers.</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 font-grotesk text-xs font-semibold border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                    Current: <?= htmlspecialchars($currentTheme['name']) ?> (<?= htmlspecialchars($currentTheme['kind']) ?>)
                </span>
            </div>

            <!-- 10 Template Cards Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                <?php foreach ($allThemes as $tId => $t): ?>
                    <?php 
                        $isCur = ($selectedTemplate === $tId || ($tId === 'atelier' && $selectedTemplate === 'luxury_atelier'));
                    ?>
                    <label class="group relative block cursor-pointer">
                        <input type="radio" name="template" value="<?= htmlspecialchars($tId) ?>" class="sr-only theme-radio-input" <?= $isCur ? 'checked' : '' ?> onchange="onThemeSelect('<?= htmlspecialchars($tId) ?>', '<?= htmlspecialchars($t['ac']) ?>')">
                        
                        <div class="border rounded-2xl p-3 transition-all flex flex-col gap-2.5 bg-white <?= $isCur ? 'border-[#0E7A66] ring-2 ring-[#0E7A66]/20 shadow-md' : 'border-[#E9E5DF] hover:border-slate-400' ?>">
                            
                            <!-- Preview Swatch Box (4:3 aspect ratio) -->
                            <div class="aspect-[4/3] rounded-xl flex items-end p-2.5 relative overflow-hidden transition-transform group-hover:scale-[1.02]" style="background: <?= $t['bg'] ?>; border: 1px solid <?= $t['ln'] ?>;">
                                <!-- Top preview indicator -->
                                <div class="absolute top-2 left-2 flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full" style="background: <?= $t['ink'] ?>; opacity: 0.3;"></span>
                                    <span class="w-1.5 h-1.5 rounded-full" style="background: <?= $t['ink'] ?>; opacity: 0.3;"></span>
                                    <span class="w-1.5 h-1.5 rounded-full" style="background: <?= $t['ink'] ?>; opacity: 0.3;"></span>
                                </div>
                                <span class="absolute top-2 right-2 text-[9px] font-mono uppercase" style="color: <?= $t['mu'] ?>;"><?= $t['hero'] ?></span>
                                
                                <!-- Accent Color Bar -->
                                <div class="w-8 h-2 rounded-full shadow-sm" style="background: <?= $t['ac'] ?>;"></div>
                            </div>

                            <!-- Template Meta -->
                            <div class="space-y-0.5">
                                <div class="flex items-center justify-between">
                                    <span class="font-grotesk font-semibold text-[13.5px] text-ink leading-tight">
                                        <?= htmlspecialchars($t['name']) ?>
                                    </span>
                                    <?php if ($isCur): ?>
                                        <span class="text-[10.5px] font-grotesk font-bold text-[#0E7A66] bg-emerald-50 px-1.5 py-0.5 rounded">Live</span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-[11px] text-slate font-sans line-clamp-1">
                                    <?= htmlspecialchars($t['kind']) ?>
                                </p>
                            </div>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>

            <!-- Design Toggles (Announcement Bar, Watermark, Colors) -->
            <div class="border-t border-paper-dark pt-6 space-y-5">
                <h3 class="font-grotesk font-bold text-base text-ink">Storefront Styling & Announcements</h3>

                <div class="divide-y divide-paper-dark border border-paper-dark rounded-2xl px-5 bg-[#FAF8F5]/50">
                    
                    <!-- Announcement Bar Toggle -->
                    <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="font-grotesk font-semibold text-[14px] text-ink">Top Announcement Banner</div>
                            <div class="text-[12.5px] text-slate font-sans">Highlight free delivery thresholds, bridal bookings, or current promotions above the header.</div>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <input type="checkbox" id="announcement_active" name="announcement_active" value="1" <?= !empty($pay['announcement_active']) || !empty($st['announcement_bar']) ? 'checked' : '' ?> class="w-4 h-4 text-iris rounded">
                            <label for="announcement_active" class="text-xs font-grotesk font-semibold text-ink cursor-pointer">Show Banner</label>
                        </div>
                    </div>

                    <!-- Announcement Bar Text Input -->
                    <div class="py-4 space-y-1.5">
                        <label class="block font-grotesk text-[12px] uppercase font-bold text-slate tracking-wider">Announcement Text</label>
                        <input type="text" name="announcement_bar" value="<?= htmlspecialchars($st['announcement_bar'] ?: 'Free Lagos delivery on orders over ₦100,000 · Made-to-measure available') ?>" placeholder="e.g. Free Lagos delivery on orders over ₦100,000" class="w-full px-4 py-2.5 rounded-xl border border-paper-dark bg-white text-[13.5px] text-ink focus:outline-none focus:border-iris">
                    </div>

                    <!-- "Powered by AtelierDesk" Watermark Toggle -->
                    <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="font-grotesk font-semibold text-[14px] text-ink">“Powered by AtelierDesk” Watermark</div>
                            <div class="text-[12.5px] text-slate font-sans">Displayed elegantly in the footer of your public storefront.</div>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <input type="checkbox" id="show_watermark" name="show_watermark" value="1" <?= !empty($pay['show_watermark']) ? 'checked' : '' ?> class="w-4 h-4 text-iris rounded">
                            <label for="show_watermark" class="text-xs font-grotesk font-semibold text-ink cursor-pointer">Enable Badge</label>
                        </div>
                    </div>

                    <!-- Brand Color Overrides -->
                    <div class="py-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-grotesk text-[12px] uppercase font-bold text-slate tracking-wider mb-1.5">Primary Color</label>
                            <div class="flex items-center gap-3">
                                <input type="color" id="primaryColorPicker" name="primary_color" value="<?= htmlspecialchars($st['primary_color'] ?: $currentTheme['ac']) ?>" class="w-10 h-10 rounded-lg cursor-pointer border border-paper-dark p-0.5">
                                <input type="text" id="primaryColorText" value="<?= htmlspecialchars($st['primary_color'] ?: $currentTheme['ac']) ?>" class="w-28 px-3 py-2 rounded-xl border border-paper-dark text-xs font-mono" readonly>
                                <button type="button" onclick="resetThemeColors()" class="text-xs font-grotesk font-semibold text-slate hover:text-iris underline">Reset to Template</button>
                            </div>
                        </div>

                        <div>
                            <label class="block font-grotesk text-[12px] uppercase font-bold text-slate tracking-wider mb-1.5">Accent Color</label>
                            <div class="flex items-center gap-3">
                                <input type="color" id="accentColorPicker" name="accent_color" value="<?= htmlspecialchars($st['accent_color'] ?: $currentTheme['ac']) ?>" class="w-10 h-10 rounded-lg cursor-pointer border border-paper-dark p-0.5">
                                <input type="text" id="accentColorText" value="<?= htmlspecialchars($st['accent_color'] ?: $currentTheme['ac']) ?>" class="w-28 px-3 py-2 rounded-xl border border-paper-dark text-xs font-mono" readonly>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- 2. Storefront Identity & Web Address -->
        <div class="bg-white border border-paper-dark rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
            <div class="border-b border-paper-dark pb-4">
                <h2 class="font-serif text-2xl text-ink">Storefront Identity & URL</h2>
                <p class="text-slate text-[13.5px] font-sans">Set your public studio name, bio, and web address.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Public Store Name *</label>
                    <input type="text" name="store_name" required value="<?= htmlspecialchars($st['store_name'] ?? '') ?>" class="w-full px-4 py-2.5 rounded-xl border border-paper-dark text-[14px] text-ink focus:outline-none focus:border-iris">
                </div>

                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Custom Store URL Slug *</label>
                    <div class="flex items-center rounded-xl border border-paper-dark overflow-hidden focus-within:border-iris">
                        <span class="bg-paper px-3.5 py-2.5 text-slate text-[13px] border-r border-paper-dark font-mono">/store/</span>
                        <input type="text" name="slug" required value="<?= htmlspecialchars($st['slug'] ?? '') ?>" class="w-full px-3 py-2.5 text-[14px] text-ink outline-none font-mono">
                    </div>
                    <span class="text-[11.5px] text-slate mt-1 block">Live link: <strong>https://atelierdesk.example/store/<?= htmlspecialchars($st['slug'] ?? 'my-studio') ?></strong></span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Hero Tagline / Headline</label>
                    <input type="text" name="headline" value="<?= htmlspecialchars($st['headline'] ?: $currentTheme['tagline']) ?>" placeholder="e.g. <?= htmlspecialchars($currentTheme['tagline']) ?>" class="w-full px-4 py-2.5 rounded-xl border border-paper-dark text-[14px] text-ink focus:outline-none focus:border-iris">
                </div>
                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Studio City / Region</label>
                    <input type="text" name="city" value="<?= htmlspecialchars($currentTheme['city']) ?>" readonly class="w-full px-4 py-2.5 rounded-xl border border-paper-dark bg-paper text-[14px] text-slate">
                </div>
            </div>

            <div>
                <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Studio Bio & Introduction</label>
                <textarea name="bio" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-paper-dark text-[14px] text-ink focus:outline-none focus:border-iris"><?= htmlspecialchars($st['bio'] ?: $currentTheme['intro']) ?></textarea>
            </div>

            <!-- Logo Upload -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Studio Logo Image</label>
                    <input type="file" name="logo_file" accept="image/*" class="w-full text-xs text-slate file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-paper-dark file:text-ink hover:file:bg-iris hover:file:text-white transition-all">
                    <?php if (!empty($st['logo_url'])): ?>
                        <div class="mt-2 flex items-center gap-3">
                            <img src="<?= htmlspecialchars($st['logo_url']) ?>" alt="Logo" class="w-12 h-12 object-contain rounded-lg border border-paper-dark p-1">
                            <span class="text-xs text-slate">Current active logo</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Campaign Lookbook Banner (Hero)</label>
                    <input type="file" name="banner_file" accept="image/*" class="w-full text-xs text-slate file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-paper-dark file:text-ink hover:file:bg-iris hover:file:text-white transition-all">
                    <?php if (!empty($st['banner_url'])): ?>
                        <div class="mt-2 flex items-center gap-3">
                            <img src="<?= htmlspecialchars($st['banner_url']) ?>" alt="Banner" class="w-20 h-12 object-cover rounded-lg border border-paper-dark">
                            <span class="text-xs text-slate">Current campaign banner</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <input type="checkbox" id="store_active_check" name="is_active" value="1" <?= !empty($st['is_active']) ? 'checked' : '' ?> class="w-4 h-4 text-iris rounded">
                <label for="store_active_check" class="text-[14px] font-grotesk font-semibold text-ink cursor-pointer">
                    Enable Public Storefront (Store is accessible online to customers)
                </label>
            </div>
        </div>

        <!-- 3. Custom Domain Configuration (AtelierDesk App UI Line 821) -->
        <div class="bg-white border border-paper-dark rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
            <div class="border-b border-paper-dark pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="font-serif text-2xl text-ink">Web Address & Custom Domain</h2>
                    <p class="text-slate text-[13.5px] font-sans">Connect a custom domain like yourstudio.com or use your free AtelierDesk subdomain.</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 font-grotesk text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    SSL Secured
                </span>
            </div>

            <!-- Free Subdomain Box -->
            <div class="border border-paper-dark rounded-2xl p-4 bg-[#FAF8F5] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs text-slate uppercase font-grotesk tracking-wider font-semibold">Free AtelierDesk Subdomain</span>
                    <div class="font-grotesk font-bold text-base text-ink mt-0.5"><?= htmlspecialchars($storeSlug) ?>.atelierdesk.store</div>
                </div>
                <a href="/store/<?= htmlspecialchars($storeSlug) ?>" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg border border-paper-dark bg-white font-grotesk text-xs font-semibold text-ink hover:border-iris transition-colors">
                    Visit Link ↗
                </a>
            </div>

            <!-- Custom Domain Setup -->
            <div class="space-y-4">
                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Custom Domain (Optional)</label>
                    <div class="flex gap-3">
                        <input type="text" name="custom_domain" value="<?= htmlspecialchars($pay['custom_domain'] ?? '') ?>" placeholder="e.g. amarasatelier.com" class="flex-1 px-4 py-2.5 rounded-xl border border-paper-dark text-[14px] text-ink focus:outline-none focus:border-iris font-mono">
                    </div>
                    <span class="text-xs text-slate mt-1 block">Buy from any Nigerian or global registrar (QServers, Whogohost, Namecheap) and point DNS records below:</span>
                </div>

                <!-- DNS Records Table -->
                <div class="border border-paper-dark rounded-xl overflow-hidden text-xs">
                    <div class="grid grid-cols-3 gap-2 px-4 py-2.5 bg-paper font-grotesk font-semibold text-slate uppercase tracking-wider">
                        <span>Record Type</span>
                        <span>Host / Name</span>
                        <span>Points To / Value</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 px-4 py-3 border-t border-paper-dark font-mono bg-white">
                        <span class="font-bold text-ink">A</span>
                        <span>@</span>
                        <span class="text-iris">76.76.21.21</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 px-4 py-3 border-t border-paper-dark font-mono bg-white">
                        <span class="font-bold text-ink">CNAME</span>
                        <span>www</span>
                        <span class="text-iris">stores.atelierdesk.example</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Checkout & Payment Methods (AtelierDesk App UI Line 848) -->
        <div class="bg-white border border-paper-dark rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
            <div class="border-b border-paper-dark pb-4">
                <h2 class="font-serif text-2xl text-ink">Checkout & Payment Methods</h2>
                <p class="text-slate text-[13.5px] font-sans">Choose how your customers can pay for ready-to-wear pieces and made-to-measure deposits.</p>
            </div>

            <!-- Made-to-Measure Deposit Option -->
            <div class="border border-paper-dark rounded-2xl p-4 bg-[#FAF8F5] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="font-grotesk font-semibold text-[14px] text-ink">Deposit for Made-to-Measure Orders</div>
                    <div class="text-[12.5px] text-slate font-sans">Allow bespoke clients to initiate sewing with an initial deposit; balance due before pickup/dispatch.</div>
                </div>
                <div class="shrink-0">
                    <select name="deposit_percent" class="px-4 py-2 rounded-xl border border-paper-dark bg-white font-grotesk text-[13.5px] font-semibold text-ink focus:outline-none focus:border-iris">
                        <option value="50%" <?= $depositPercent === '50%' ? 'selected' : '' ?>>50% Deposit (Standard)</option>
                        <option value="30%" <?= $depositPercent === '30%' ? 'selected' : '' ?>>30% Deposit</option>
                        <option value="70%" <?= $depositPercent === '70%' ? 'selected' : '' ?>>70% Deposit</option>
                        <option value="100%" <?= $depositPercent === '100%' ? 'selected' : '' ?>>Full 100% Payment Only</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Gateway 1: Paystack -->
                <div class="border border-paper-dark rounded-2xl p-5 space-y-4 bg-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-200 flex items-center justify-center font-bold text-blue-600 text-xs font-mono">P</div>
                            <div>
                                <h3 class="font-grotesk font-bold text-[14.5px] text-ink">Paystack Gateway</h3>
                                <p class="text-[12px] text-slate">Cards (Visa, Mastercard, Verve), USSD, Apple Pay</p>
                            </div>
                        </div>
                        <input type="checkbox" name="paystack_enabled" value="1" <?= !empty($pay['paystack']['enabled']) ? 'checked' : '' ?> class="w-4 h-4 text-iris rounded">
                    </div>

                    <div class="space-y-3 pt-2">
                        <div>
                            <label class="block font-grotesk text-[11px] uppercase font-bold text-slate tracking-wider mb-1">Public Key</label>
                            <input type="text" name="paystack_public_key" value="<?= htmlspecialchars($pay['paystack']['public_key'] ?? '') ?>" placeholder="pk_live_xxxx / pk_test_xxxx" class="w-full px-3 py-2 rounded-xl border border-paper-dark text-xs font-mono">
                        </div>
                        <div>
                            <label class="block font-grotesk text-[11px] uppercase font-bold text-slate tracking-wider mb-1">Secret Key</label>
                            <input type="password" name="paystack_secret_key" value="<?= htmlspecialchars($pay['paystack']['secret_key'] ?? '') ?>" placeholder="sk_live_xxxx / sk_test_xxxx" class="w-full px-3 py-2 rounded-xl border border-paper-dark text-xs font-mono">
                        </div>
                    </div>
                </div>

                <!-- Gateway 2: Direct Bank Transfer -->
                <div class="border border-paper-dark rounded-2xl p-5 space-y-4 bg-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-center font-bold text-emerald-600 text-xs font-mono">🏛</div>
                            <div>
                                <h3 class="font-grotesk font-bold text-[14.5px] text-ink">Bank Transfer (Nigeria)</h3>
                                <p class="text-[12px] text-slate">Direct transfer to your official studio account</p>
                            </div>
                        </div>
                        <input type="checkbox" name="bank_transfer_enabled" value="1" <?= !empty($pay['bank_transfer']['enabled']) ? 'checked' : '' ?> class="w-4 h-4 text-iris rounded">
                    </div>

                    <div class="space-y-3 pt-2">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-grotesk text-[11px] uppercase font-bold text-slate tracking-wider mb-1">Bank Name</label>
                                <input type="text" name="bank_name" value="<?= htmlspecialchars($pay['bank_transfer']['bank_name'] ?? '') ?>" placeholder="e.g. GTBank / Access" class="w-full px-3 py-2 rounded-xl border border-paper-dark text-xs">
                            </div>
                            <div>
                                <label class="block font-grotesk text-[11px] uppercase font-bold text-slate tracking-wider mb-1">Account Number</label>
                                <input type="text" name="account_number" value="<?= htmlspecialchars($pay['bank_transfer']['account_number'] ?? '') ?>" placeholder="10-digit NUBAN" class="w-full px-3 py-2 rounded-xl border border-paper-dark text-xs font-mono">
                            </div>
                        </div>
                        <div>
                            <label class="block font-grotesk text-[11px] uppercase font-bold text-slate tracking-wider mb-1">Account Name</label>
                            <input type="text" name="account_name" value="<?= htmlspecialchars($pay['bank_transfer']['account_name'] ?? '') ?>" placeholder="Registered business name" class="w-full px-3 py-2 rounded-xl border border-paper-dark text-xs">
                        </div>
                    </div>
                </div>

                <!-- Gateway 3: WhatsApp Checkout -->
                <div class="border border-paper-dark rounded-2xl p-5 space-y-4 bg-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-green-50 border border-green-200 flex items-center justify-center font-bold text-green-600 text-xs font-mono">WA</div>
                            <div>
                                <h3 class="font-grotesk font-bold text-[14.5px] text-ink">WhatsApp Direct Order</h3>
                                <p class="text-[12px] text-slate">Send complete order details and receipts directly to WhatsApp</p>
                            </div>
                        </div>
                        <input type="checkbox" name="whatsapp_checkout_enabled" value="1" <?= !empty($pay['whatsapp']['enabled']) ? 'checked' : '' ?> class="w-4 h-4 text-iris rounded">
                    </div>

                    <div class="space-y-3 pt-2">
                        <div>
                            <label class="block font-grotesk text-[11px] uppercase font-bold text-slate tracking-wider mb-1">WhatsApp Business Phone</label>
                            <input type="text" name="whatsapp_checkout_number" value="<?= htmlspecialchars($pay['whatsapp']['number'] ?? $st['whatsapp_number'] ?? '') ?>" placeholder="+234 800 000 0000" class="w-full px-3 py-2 rounded-xl border border-paper-dark text-xs font-mono">
                        </div>
                    </div>
                </div>

                <!-- Gateway 4: Studio Pickup -->
                <div class="border border-paper-dark rounded-2xl p-5 space-y-4 bg-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-amber-50 border border-amber-200 flex items-center justify-center font-bold text-amber-600 text-xs font-mono">🏬</div>
                            <div>
                                <h3 class="font-grotesk font-bold text-[14.5px] text-ink">Pay on Studio Pickup</h3>
                                <p class="text-[12px] text-slate">Customer pays cash or POS when collecting garment</p>
                            </div>
                        </div>
                        <input type="checkbox" name="pickup_enabled" value="1" <?= !empty($pay['pickup']['enabled']) ? 'checked' : '' ?> class="w-4 h-4 text-iris rounded">
                    </div>

                    <div class="space-y-3 pt-2">
                        <div>
                            <label class="block font-grotesk text-[11px] uppercase font-bold text-slate tracking-wider mb-1">Pickup Instructions</label>
                            <input type="text" name="pickup_instructions" value="<?= htmlspecialchars($pay['pickup']['instructions'] ?? 'Collect at atelier during studio working hours.') ?>" class="w-full px-3 py-2 rounded-xl border border-paper-dark text-xs">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. Studio Contact & Physical Location -->
        <div class="bg-white border border-paper-dark rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
            <div class="border-b border-paper-dark pb-4">
                <h2 class="font-serif text-2xl text-ink">Contact & Studio Location</h2>
                <p class="text-slate text-[13.5px] font-sans">Displayed in your storefront footer and customer order receipts.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Official Email</label>
                    <input type="email" name="contact_email" value="<?= htmlspecialchars($st['contact_email'] ?? '') ?>" placeholder="orders@yourstudio.com" class="w-full px-4 py-2.5 rounded-xl border border-paper-dark text-[14px]">
                </div>

                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Phone Number</label>
                    <input type="text" name="contact_phone" value="<?= htmlspecialchars($st['contact_phone'] ?? '') ?>" placeholder="+234 800 000 0000" class="w-full px-4 py-2.5 rounded-xl border border-paper-dark text-[14px]">
                </div>

                <div>
                    <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Instagram Handle</label>
                    <div class="flex items-center rounded-xl border border-paper-dark overflow-hidden focus-within:border-iris">
                        <span class="bg-paper px-3 py-2.5 text-slate text-xs font-mono">@</span>
                        <input type="text" name="instagram_handle" value="<?= htmlspecialchars($st['instagram_handle'] ?? '') ?>" placeholder="yourstudio" class="w-full px-3 py-2.5 text-[14px] outline-none">
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-grotesk text-[12.5px] uppercase font-bold text-slate tracking-wider mb-1.5">Studio Physical Address</label>
                <input type="text" name="address" value="<?= htmlspecialchars($st['address'] ?? '') ?>" placeholder="e.g. 12 Studio Road, Off Admiralty Way, Lekki Phase 1, Lagos" class="w-full px-4 py-2.5 rounded-xl border border-paper-dark text-[14px]">
            </div>
        </div>

        <!-- Submit Sticky Bar -->
        <div class="sticky bottom-4 z-30 bg-ink text-white p-4 rounded-2xl shadow-xl flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                <span class="text-xs font-grotesk font-semibold text-white/90">Store Settings & Template Ready to Save</span>
            </div>
            <div class="flex items-center gap-3">
                <a href="/app/storefront" class="px-4 py-2 rounded-xl text-xs font-grotesk font-semibold text-white/80 hover:text-white transition-colors">
                    Discard
                </a>
                <button type="submit" class="bg-iris hover:bg-emerald-600 text-white font-grotesk font-semibold text-xs uppercase tracking-wider px-6 py-2.5 rounded-xl shadow transition-all">
                    Save Changes
                </button>
            </div>
        </div>

    </form>
</div>

<script>
const THEME_DEFAULTS = <?= json_encode($allThemes) ?>;

function onThemeSelect(themeId, accentColor) {
    // Highlight selected card visually
    document.querySelectorAll('.theme-radio-input').forEach(input => {
        const card = input.closest('label').querySelector('div');
        if (input.value === themeId) {
            card.classList.add('border-[#0E7A66]', 'ring-2', 'ring-[#0E7A66]/20', 'shadow-md');
            card.classList.remove('border-[#E9E5DF]');
        } else {
            card.classList.remove('border-[#0E7A66]', 'ring-2', 'ring-[#0E7A66]/20', 'shadow-md');
            card.classList.add('border-[#E9E5DF]');
        }
    });

    // Update color inputs
    const picker = document.getElementById('primaryColorPicker');
    const text = document.getElementById('primaryColorText');
    const accentPicker = document.getElementById('accentColorPicker');
    const accentText = document.getElementById('accentColorText');
    if (picker && text && accentColor) {
        picker.value = accentColor;
        text.value = accentColor;
        if (accentPicker && accentText) {
            accentPicker.value = accentColor;
            accentText.value = accentColor;
        }
    }
}

function resetThemeColors() {
    const selected = document.querySelector('input[name="template"]:checked');
    if (selected && THEME_DEFAULTS[selected.value]) {
        const t = THEME_DEFAULTS[selected.value];
        const picker = document.getElementById('primaryColorPicker');
        const text = document.getElementById('primaryColorText');
        const accentPicker = document.getElementById('accentColorPicker');
        const accentText = document.getElementById('accentColorText');
        if (picker && text && t.ac) {
            picker.value = t.ac;
            text.value = t.ac;
            if (accentPicker && accentText) {
                accentPicker.value = t.ac;
                accentText.value = t.ac;
            }
        }
    }
}

// Sync color inputs
document.getElementById('primaryColorPicker')?.addEventListener('input', e => {
    document.getElementById('primaryColorText').value = e.target.value;
});
document.getElementById('accentColorPicker')?.addEventListener('input', e => {
    document.getElementById('accentColorText').value = e.target.value;
});
</script>
