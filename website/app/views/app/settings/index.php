<?php
$tab = $tab ?? 'business';
$prefs = $studio['notification_prefs'] ?? [];
?>

<div class="max-w-[1000px] mx-auto pb-10">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-serif text-3xl md:text-[38px] text-ink mb-2 leading-none">Settings</h1>
            <p class="text-slate text-[15px] font-grotesk max-w-2xl">Manage your studio's configuration, branding, and preferences.</p>
        </div>
    </div>

    <?php if ($success = session()->getFlash('success')): ?>
        <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-4 rounded-xl mb-6 font-grotesk text-[14px]">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <!-- Tabs Navigation -->
    <div class="flex items-center gap-6 border-b border-paper-dark mb-8 overflow-x-auto no-scrollbar font-grotesk text-[14px] font-medium">
        <a href="?tab=business" class="pb-3 border-b-2 whitespace-nowrap transition-colors <?= $tab === 'business' ? 'border-iris text-iris' : 'border-transparent text-slate hover:text-ink' ?>">Business Profile</a>
        <a href="?tab=notifications" class="pb-3 border-b-2 whitespace-nowrap transition-colors <?= $tab === 'notifications' ? 'border-iris text-iris' : 'border-transparent text-slate hover:text-ink' ?>">Notifications</a>
        <a href="/app/settings/security" class="pb-3 border-b-2 whitespace-nowrap transition-colors border-transparent text-slate hover:text-ink">Security</a>
        <a href="?tab=integrations" class="pb-3 border-b-2 whitespace-nowrap transition-colors <?= $tab === 'integrations' ? 'border-iris text-iris' : 'border-transparent text-slate hover:text-ink' ?>">Integrations</a>
        <a href="?tab=support" class="pb-3 border-b-2 whitespace-nowrap transition-colors <?= $tab === 'support' ? 'border-iris text-iris' : 'border-transparent text-slate hover:text-ink' ?>">Support</a>
    </div>

    <!-- Tab Content -->
    <div class="bg-white border border-paper-dark rounded-3xl shadow-sm p-6 md:p-8">
        
        <?php if ($tab === 'business'): ?>
        <!-- Business Profile Form -->
        <form action="/app/settings/business" method="POST" enctype="multipart/form-data" class="space-y-6">
            <h3 class="font-serif text-2xl text-ink mb-4 pb-2 border-b border-paper-dark">Branding & Identity</h3>
            
            <div class="flex items-start gap-6">
                <div class="shrink-0">
                    <?php if (!empty($studio['logo_path'])): ?>
                        <img src="/app/settings/logo" class="w-24 h-24 rounded-2xl object-cover border border-paper-dark" alt="Studio logo">
                    <?php else: ?>
                        <div class="w-24 h-24 rounded-2xl bg-paper flex items-center justify-center text-slate font-serif text-2xl border border-paper-dark">
                            <?= substr($studio['name'], 0, 1) ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="flex-1">
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Upload Logo</label>
                    <input type="file" name="logo" accept="image/*" class="w-full text-sm text-slate file:mr-4 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-paper file:text-iris hover:file:bg-paper-dark">
                    <p class="text-[12px] text-slate mt-2">Recommended size: 256x256px. PNG or JPG.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Studio Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($studio['name']) ?>" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors" required>
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Email Address</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($studio['email'] ?? '') ?>" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors">
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Phone Number</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($studio['phone'] ?? '') ?>" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors">
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Currency Symbol</label>
                    <input type="text" name="currency" value="<?= htmlspecialchars($studio['currency'] ?? '₦') ?>" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Studio Address</label>
                    <textarea name="address" rows="2" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors"><?= htmlspecialchars($studio['address'] ?? '') ?></textarea>
                </div>
            </div>

            <h3 class="font-serif text-2xl text-ink mb-4 pb-2 border-b border-paper-dark mt-8">Operations</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Measurement Unit</label>
                    <select name="measurement_system" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors">
                        <option value="inches" <?= ($studio['measurement_system'] ?? '') == 'inches' ? 'selected' : '' ?>>Inches (Imperial)</option>
                        <option value="cm" <?= ($studio['measurement_system'] ?? '') == 'cm' ? 'selected' : '' ?>>Centimeters (Metric)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Working Days</label>
                    <input type="text" name="working_days" value="<?= htmlspecialchars($studio['working_days'] ?? 'Mon - Sat') ?>" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors" placeholder="e.g. Mon - Fri">
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Business Hours</label>
                    <input type="text" name="working_hours" value="<?= htmlspecialchars($studio['working_hours'] ?? '9:00 AM - 6:00 PM') ?>" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors" placeholder="e.g. 9 AM - 5 PM">
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="bg-iris text-white px-8 py-3 rounded-xl font-grotesk font-semibold hover:bg-iris/90 transition-colors shadow-sm">Save Business Profile</button>
            </div>
        </form>
        <?php endif; ?>

        <?php if ($tab === 'notifications'): ?>
        <!-- Notifications Form -->
        <form action="/app/settings/notifications" method="POST" class="space-y-6">
            <h3 class="font-serif text-2xl text-ink mb-4 pb-2 border-b border-paper-dark">Automated Alerts</h3>
            <p class="text-slate text-[14px] font-grotesk mb-6">Choose which events trigger automatic emails or SMS to you and your customers.</p>
            
            <div class="space-y-4 max-w-2xl">
                <!-- Toggle Item -->
                <label class="flex items-center justify-between p-4 bg-paper rounded-xl cursor-pointer border border-transparent hover:border-paper-dark transition-all">
                    <div>
                        <div class="font-grotesk font-semibold text-ink text-[15px]">New Order Created</div>
                        <div class="text-[13px] text-slate mt-0.5">Send a confirmation email to the customer when a new order is logged.</div>
                    </div>
                    <div class="relative inline-flex items-center">
                        <input type="checkbox" name="email_on_order" class="sr-only peer" <?= !empty($prefs['email_on_order']) ? 'checked' : '' ?>>
                        <div class="w-11 h-6 bg-paper-dark rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                    </div>
                </label>
                
                <label class="flex items-center justify-between p-4 bg-paper rounded-xl cursor-pointer border border-transparent hover:border-paper-dark transition-all">
                    <div>
                        <div class="font-grotesk font-semibold text-ink text-[15px]">Payment Received</div>
                        <div class="text-[13px] text-slate mt-0.5">Send an automated email receipt to the customer when payment is added.</div>
                    </div>
                    <div class="relative inline-flex items-center">
                        <input type="checkbox" name="email_on_payment" class="sr-only peer" <?= !empty($prefs['email_on_payment']) ? 'checked' : '' ?>>
                        <div class="w-11 h-6 bg-paper-dark rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                    </div>
                </label>

                <label class="flex items-center justify-between p-4 bg-paper rounded-xl cursor-pointer border border-transparent hover:border-paper-dark transition-all">
                    <div>
                        <div class="font-grotesk font-semibold text-ink text-[15px]">Delivery Tomorrow (SMS)</div>
                        <div class="text-[13px] text-slate mt-0.5">Send an SMS reminder to the customer 24 hours before due date.</div>
                    </div>
                    <div class="relative inline-flex items-center">
                        <input type="checkbox" name="sms_on_delivery" class="sr-only peer" <?= !empty($prefs['sms_on_delivery']) ? 'checked' : '' ?>>
                        <div class="w-11 h-6 bg-paper-dark rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                    </div>
                </label>

                <label class="flex items-center justify-between p-4 bg-paper rounded-xl cursor-pointer border border-transparent hover:border-paper-dark transition-all">
                    <div>
                        <div class="font-grotesk font-semibold text-ink text-[15px]">Low Stock Alerts</div>
                        <div class="text-[13px] text-slate mt-0.5">Notify the studio owner when inventory items fall below minimum stock.</div>
                    </div>
                    <div class="relative inline-flex items-center">
                        <input type="checkbox" name="alert_low_stock" class="sr-only peer" <?= !empty($prefs['alert_low_stock']) ? 'checked' : '' ?>>
                        <div class="w-11 h-6 bg-paper-dark rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                    </div>
                </label>
            </div>

            <div class="pt-4">
                <button type="submit" class="bg-iris text-white px-8 py-3 rounded-xl font-grotesk font-semibold hover:bg-iris/90 transition-colors shadow-sm">Save Preferences</button>
            </div>
        </form>
        <?php endif; ?>

        <?php if ($tab === 'integrations'): ?>
        <!-- Integrations (Placeholder) -->
        <h3 class="font-serif text-2xl text-ink mb-4 pb-2 border-b border-paper-dark">API & Integrations</h3>
        <p class="text-slate text-[14px] font-grotesk mb-6">Connect AtelierDesk with your favorite external tools.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border border-paper-dark p-6 rounded-2xl flex items-start gap-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                </div>
                <div>
                    <h4 class="font-grotesk font-bold text-ink mb-1">Twilio SMS</h4>
                    <p class="text-[13px] text-slate mb-3">Send automated SMS updates to your customers.</p>
                    <button class="text-iris text-[13px] font-bold uppercase tracking-wider hover:underline">Connect</button>
                </div>
            </div>
            <div class="border border-paper-dark p-6 rounded-2xl flex items-start gap-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                </div>
                <div>
                    <h4 class="font-grotesk font-bold text-ink mb-1">Paystack</h4>
                    <p class="text-[13px] text-slate mb-3">Accept online card payments on customer invoices.</p>
                    <button class="text-iris text-[13px] font-bold uppercase tracking-wider hover:underline">Connect</button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($tab === 'support'): ?>
        <!-- Support Tickets -->
        <h3 class="font-serif text-2xl text-ink mb-4 pb-2 border-b border-paper-dark">Contact Support</h3>
        <p class="text-slate text-[14px] font-grotesk mb-6">Need help with AtelierDesk? Send a message to our team.</p>
        
        <form action="/app/settings/support" method="POST" class="space-y-4 max-w-2xl">
            <div>
                <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Subject</label>
                <input type="text" name="subject" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors" required>
            </div>
            <div>
                <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Message</label>
                <textarea name="message" rows="5" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors" required></textarea>
            </div>
            <button type="submit" class="bg-iris text-white px-8 py-3 rounded-xl font-grotesk font-semibold hover:bg-iris/90 transition-colors shadow-sm">Submit Ticket</button>
        </form>
        <?php endif; ?>

    </div>
</div>
