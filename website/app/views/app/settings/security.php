<div class="max-w-[1000px] mx-auto pb-10">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-serif text-3xl md:text-[38px] text-ink mb-2 leading-none">Security</h1>
            <p class="text-slate text-[15px] font-grotesk max-w-2xl">Protect your account and monitor activity logs.</p>
        </div>
    </div>

    <!-- Tabs Navigation (Matched with Settings) -->
    <div class="flex items-center gap-6 border-b border-paper-dark mb-8 overflow-x-auto no-scrollbar font-grotesk text-[14px] font-medium">
        <a href="/app/settings?tab=business" class="pb-3 border-b-2 border-transparent text-slate hover:text-ink whitespace-nowrap transition-colors">Business Profile</a>
        <a href="/app/settings?tab=notifications" class="pb-3 border-b-2 border-transparent text-slate hover:text-ink whitespace-nowrap transition-colors">Notifications</a>
        <a href="/app/settings/security" class="pb-3 border-b-2 border-iris text-iris whitespace-nowrap transition-colors">Security</a>
        <a href="/app/settings?tab=integrations" class="pb-3 border-b-2 border-transparent text-slate hover:text-ink whitespace-nowrap transition-colors">Integrations</a>
    </div>

    <?php if ($success = session()->getFlash('success')): ?>
        <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 p-4 rounded-xl mb-6 font-grotesk text-[14px]">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>
    <?php if ($error = session()->getFlash('error')): ?>
        <div class="bg-rose-50 text-rose-700 border border-rose-200 p-4 rounded-xl mb-6 font-grotesk text-[14px]">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
        <!-- Change Password -->
        <div class="bg-white border border-paper-dark rounded-3xl p-6 shadow-sm">
            <h3 class="font-serif text-2xl text-ink mb-4 pb-2 border-b border-paper-dark">Change Password</h3>
            <form action="/app/security/password" method="POST" class="space-y-4">
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Current Password</label>
                    <input type="password" name="current_password" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors" required>
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">New Password</label>
                    <input type="password" name="new_password" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors" required>
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-slate uppercase tracking-wider mb-1.5 font-grotesk">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="w-full bg-paper border border-paper-dark px-4 py-2.5 rounded-xl outline-none focus:border-iris transition-colors" required>
                </div>
                <button type="submit" class="bg-ink text-white px-5 py-2.5 rounded-xl font-grotesk font-medium text-[13px] hover:bg-ink/90 transition-colors w-full">Update Password</button>
            </form>
        </div>

        <!-- 2FA -->
        <div class="bg-white border border-paper-dark rounded-3xl p-6 shadow-sm">
            <h3 class="font-serif text-2xl text-ink mb-4 pb-2 border-b border-paper-dark">Two-Factor Auth</h3>
            <p class="text-slate text-[14px] font-grotesk mb-6">Add an extra layer of security to your account. You will need an Authenticator app (like Google Authenticator) to log in.</p>
            
            <form action="/app/security/2fa/toggle" method="POST" class="flex items-center justify-between p-4 bg-paper rounded-xl">
                <div>
                    <div class="font-grotesk font-semibold text-ink text-[14px]">Require 2FA</div>
                    <div class="text-[12px] text-slate">Secure account via Authenticator App</div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="enable_2fa" value="1" onchange="this.form.submit()" class="sr-only peer" <?= ($user->two_factor_enabled ?? false) ? 'checked' : '' ?>>
                    <div class="w-11 h-6 bg-paper-dark peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                </label>
            </form>

            <div class="mt-6">
                <h4 class="font-grotesk font-bold text-ink text-[14px] mb-2">Email Verification</h4>
                <?php if ($user->email_verified_at): ?>
                    <div class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-lg text-[13px] font-bold font-grotesk">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        Verified
                    </div>
                <?php else: ?>
                    <div class="inline-flex items-center gap-2 bg-rose-50 text-rose-700 px-3 py-1.5 rounded-lg text-[13px] font-bold font-grotesk">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        Unverified
                    </div>
                    <button class="ml-3 text-iris text-[13px] font-semibold hover:underline">Resend Email</button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Logs Section -->
    <div class="bg-white border border-paper-dark rounded-3xl shadow-sm overflow-hidden mb-8">
        <h3 class="font-serif text-2xl text-ink p-6 md:p-8 pb-4 border-b border-paper-dark">Login History & Trusted Devices</h3>
        <!-- Desktop Table View -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left font-grotesk text-[13px]">
                <thead class="text-slate border-b border-paper-dark text-[11px] uppercase tracking-wider bg-paper">
                    <tr>
                        <th class="py-3 px-6 font-medium">Date & Time</th>
                        <th class="py-3 px-6 font-medium">IP Address</th>
                        <th class="py-3 px-6 font-medium">Device / Browser</th>
                        <th class="py-3 px-6 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paper-dark">
                    <?php foreach ($loginHistory as $log): ?>
                        <tr>
                            <td class="py-3 px-6 text-ink whitespace-nowrap"><?= date('M d, Y - h:i A', strtotime($log['created_at'])) ?></td>
                            <td class="py-3 px-6 font-mono text-[12px] text-slate"><?= htmlspecialchars($log['ip_address'] ?? 'Unknown') ?></td>
                            <td class="py-3 px-6 text-ink truncate max-w-xs" title="<?= htmlspecialchars($log['user_agent']) ?>"><?= htmlspecialchars($log['user_agent'] ?? 'Unknown Device') ?></td>
                            <td class="py-3 px-6">
                                <?php if ($log['status'] === 'success'): ?>
                                    <span class="text-emerald-600 font-semibold">Success</span>
                                <?php else: ?>
                                    <span class="text-rose-600 font-semibold"><?= htmlspecialchars($log['status']) ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile List View -->
        <div class="block md:hidden divide-y divide-paper-dark">
            <?php foreach ($loginHistory as $log): ?>
                <div class="p-4">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="font-grotesk font-semibold text-ink text-[13.5px]"><?= date('M d, Y - h:i A', strtotime($log['created_at'])) ?></span>
                        <?php if ($log['status'] === 'success'): ?>
                            <span class="text-emerald-600 font-semibold text-[12px] bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100">Success</span>
                        <?php else: ?>
                            <span class="text-rose-600 font-semibold text-[12px] bg-rose-50 px-2 py-0.5 rounded border border-rose-100"><?= htmlspecialchars($log['status']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="text-[12px] text-slate font-mono mb-1"><?= htmlspecialchars($log['ip_address'] ?? 'Unknown IP') ?></div>
                    <div class="text-[12px] text-slate truncate"><?= htmlspecialchars($log['user_agent'] ?? 'Unknown Device') ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Activity Logs -->
    <div class="bg-white border border-paper-dark rounded-3xl shadow-sm overflow-hidden">
        <h3 class="font-serif text-2xl text-ink p-6 md:p-8 pb-4 border-b border-paper-dark">Recent Activity Logs</h3>
        <!-- Desktop Table View -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left font-grotesk text-[13px]">
                <thead class="text-slate border-b border-paper-dark text-[11px] uppercase tracking-wider bg-paper">
                    <tr>
                        <th class="py-3 px-6 font-medium">Timestamp</th>
                        <th class="py-3 px-6 font-medium">User</th>
                        <th class="py-3 px-6 font-medium">Action</th>
                        <th class="py-3 px-6 font-medium w-1/3">Description</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paper-dark">
                    <?php foreach ($activityLogs as $log): ?>
                        <tr>
                            <td class="py-3 px-6 text-slate whitespace-nowrap"><?= date('M d, g:i A', strtotime($log['created_at'])) ?></td>
                            <td class="py-3 px-6 font-medium text-ink whitespace-nowrap"><?= htmlspecialchars($log['first_name'] . ' ' . $log['last_name']) ?></td>
                            <td class="py-3 px-6 font-semibold text-ink whitespace-nowrap"><?= htmlspecialchars($log['action']) ?></td>
                            <td class="py-3 px-6 text-slate"><?= htmlspecialchars($log['description'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile List View -->
        <div class="block md:hidden divide-y divide-paper-dark">
            <?php foreach ($activityLogs as $log): ?>
                <div class="p-4">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-grotesk font-semibold text-ink text-[13.5px]"><?= htmlspecialchars($log['action']) ?></span>
                        <span class="text-slate text-[11.5px]"><?= date('M d, g:i A', strtotime($log['created_at'])) ?></span>
                    </div>
                    <div class="text-[12.5px] text-slate mb-1">By <span class="text-ink font-medium"><?= htmlspecialchars($log['first_name'] . ' ' . $log['last_name']) ?></span></div>
                    <?php if (!empty($log['description']) && $log['description'] !== '-'): ?>
                        <div class="text-[12px] text-slate bg-paper/60 p-2 rounded-lg border border-paper-dark/40"><?= htmlspecialchars($log['description']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
