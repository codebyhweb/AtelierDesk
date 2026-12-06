<?php
$cList = $customers ?? [];
$search = $_GET['search'] ?? '';
$successMsg = session()->getFlash('success');
?>
<div class="max-w-[1400px] mx-auto space-y-6 relative pb-10">
  
  <?php if ($successMsg): ?>
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-[12px] flex items-center justify-between shadow-sm mb-4">
        <div class="flex items-center gap-3">
            <svg class="text-emerald-500" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <span class="font-grotesk font-medium text-[14px]"><?= htmlspecialchars($successMsg) ?></span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
    </div>
  <?php endif; ?>

  <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-4">
    <h1 class="font-serif text-3xl md:text-[38px] text-ink leading-none">Customers</h1>
    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
      <form method="GET" action="/app/customers" class="relative flex-1 sm:w-[300px]">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search customers..." class="w-full bg-white border border-paper-dark rounded-full px-5 py-2.5 text-[14px] font-grotesk outline-none focus:border-iris transition-colors shadow-sm" />
        <button type="submit" class="absolute right-4 top-3 text-slate hover:text-ink"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></button>
      </form>
      <button onclick="document.getElementById('add-customer-modal').classList.remove('hidden')" class="bg-iris text-white font-grotesk font-semibold text-[14px] py-2.5 px-6 rounded-full hover:bg-iris-dark transition-colors shadow-sm whitespace-nowrap">+ Add Customer</button>
    </div>
  </div>
  
  <div>
    <?php if (empty($cList)): ?>
      <div class="p-16 text-center text-slate bg-white border border-paper-dark rounded-2xl shadow-[0_2px_10px_rgb(0,0,0,0.02)]">
        <div class="w-16 h-16 bg-paper rounded-2xl flex items-center justify-center mb-4 mx-auto text-slate">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"></circle><path d="M5 20c0-3.3 3.1-6 7-6s7 2.7 7 6"></path></svg>
        </div>
        <h3 class="font-grotesk font-semibold text-[18px] text-ink mb-1">No customers found</h3>
        <p class="text-[14px]">You don't have any customers matching that criteria.</p>
      </div>
    <?php else: ?>
      <!-- Desktop Table View -->
      <div class="hidden md:block overflow-x-auto bg-white border border-paper-dark rounded-2xl shadow-[0_2px_10px_rgb(0,0,0,0.02)]">
        <table class="w-full text-left border-collapse min-w-[700px]">
          <thead class="bg-paper/50 border-b border-paper-dark/60 text-[11px] font-grotesk uppercase tracking-widest text-slate">
            <tr>
              <th class="py-4 px-6 font-semibold w-[300px]">Customer</th>
              <th class="py-4 px-6 font-semibold">Contact Info</th>
              <th class="py-4 px-6 font-semibold text-center">Orders</th>
              <th class="py-4 px-6 font-semibold text-right">Balance</th>
              <th class="py-4 px-6 font-semibold w-[50px]"></th>
            </tr>
          </thead>
          <tbody class="text-[14px]">
            <?php foreach ($cList as $c): ?>
              <tr onclick="window.location.href='/app/customers/<?= $c['uuid'] ?>'" class="border-b border-paper-dark/30 hover:bg-paper/30 cursor-pointer transition-colors group">
                <td class="py-4 px-6">
                  <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-grotesk font-semibold text-[14px] shrink-0 <?= $c['color_class'] ?>">
                      <?= $c['initials'] ?>
                    </div>
                    <div class="font-grotesk font-semibold text-ink"><?= htmlspecialchars($c['name']) ?></div>
                  </div>
                </td>
                <td class="py-4 px-6">
                  <div class="text-slate text-[13px] flex flex-col gap-1">
                    <?php if ($c['phone']): ?><div><?= htmlspecialchars($c['phone']) ?></div><?php endif; ?>
                    <?php if ($c['email']): ?><div><?= htmlspecialchars($c['email']) ?></div><?php endif; ?>
                    <?php if (!$c['phone'] && !$c['email']): ?><span class="text-slate/50 italic">No contact info</span><?php endif; ?>
                  </div>
                </td>
                <td class="py-4 px-6 text-center text-slate">
                  <span class="inline-flex items-center justify-center bg-paper border border-paper-dark rounded-lg px-3 py-1 font-medium">
                    <?= $c['order_count'] ?>
                  </span>
                </td>
                <td class="py-4 px-6 text-right">
                  <?php if ($c['balance'] > 0): ?>
                    <span class="inline-block font-grotesk bg-amber-50 text-amber-700 px-2.5 py-1 rounded-md font-semibold text-[13px]">
                      ₦<?= number_format($c['balance'] / 1000) ?>k
                    </span>
                  <?php else: ?>
                    <span class="text-slate text-[13px] italic">paid</span>
                  <?php endif; ?>
                </td>
                <td class="py-4 px-6 text-right">
                  <div class="text-slate opacity-0 group-hover:opacity-100 transition-opacity">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Mobile List View -->
      <div class="block md:hidden space-y-4">
        <?php foreach ($cList as $c): ?>
          <a href="/app/customers/<?= $c['uuid'] ?>" class="block bg-white border border-paper-dark rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
              <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-grotesk font-semibold text-[16px] shrink-0 <?= $c['color_class'] ?>">
                  <?= $c['initials'] ?>
                </div>
                <div>
                  <div class="font-grotesk font-semibold text-[16px] text-ink"><?= htmlspecialchars($c['name']) ?></div>
                  <div class="text-[13px] text-slate mt-0.5">
                    <?= $c['order_count'] ?> order<?= $c['order_count'] != 1 ? 's' : '' ?>
                  </div>
                </div>
              </div>
            </div>
            <div class="flex items-center justify-between pt-4 border-t border-paper-dark/60">
                <div class="flex flex-col gap-1.5 text-[13px] text-slate">
                  <?php if ($c['phone']): ?>
                    <div class="flex items-center gap-1.5"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg> <?= htmlspecialchars($c['phone']) ?></div>
                  <?php endif; ?>
                  <?php if ($c['email']): ?>
                    <div class="flex items-center gap-1.5 truncate"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg> <?= htmlspecialchars($c['email']) ?></div>
                  <?php endif; ?>
                </div>
                <div class="text-right shrink-0 ml-4">
                  <?php if ($c['balance'] > 0): ?>
                    <div class="font-grotesk bg-amber-50 text-amber-700 px-3 py-1.5 rounded-lg font-semibold text-[13px] inline-block border border-amber-100">
                      ₦<?= number_format($c['balance'] / 1000) ?>k
                    </div>
                  <?php else: ?>
                    <div class="text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg font-semibold text-[13px] inline-block border border-emerald-100">Paid</div>
                  <?php endif; ?>
                </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Add Customer Modal -->
<div id="add-customer-modal" class="fixed inset-0 z-[100] hidden">
    <div class="absolute inset-0 bg-ink/40 backdrop-blur-sm" onclick="document.getElementById('add-customer-modal').classList.add('hidden')"></div>
    <div class="absolute inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl flex flex-col transform transition-transform sf-scroll overflow-y-auto">
        <div class="flex items-center justify-between p-6 border-b border-paper-dark/60">
            <h2 class="font-serif text-2xl text-ink leading-none">Add Customer</h2>
            <button onclick="document.getElementById('add-customer-modal').classList.add('hidden')" class="text-slate hover:text-ink">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="p-6 flex-1">
            <form action="/app/customers" method="POST" class="space-y-6">
                <!-- Basic Info -->
                <div class="space-y-4">
                    <h3 class="font-grotesk text-[11px] uppercase tracking-widest text-slate font-semibold">Basic Details</h3>
                    <div>
                        <label class="block text-[13px] font-semibold text-ink mb-1.5">Full Name *</label>
                        <input type="text" name="name" required class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-2.5 text-[14px] outline-none focus:border-iris transition-colors" placeholder="e.g. Amara Okafor" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[13px] font-semibold text-ink mb-1.5">Phone</label>
                            <input type="tel" name="phone" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-2.5 text-[14px] outline-none focus:border-iris transition-colors" placeholder="+234..." />
                        </div>
                        <div>
                            <label class="block text-[13px] font-semibold text-ink mb-1.5">Email</label>
                            <input type="email" name="email" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-2.5 text-[14px] outline-none focus:border-iris transition-colors" placeholder="email@example.com" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-ink mb-1.5">Address</label>
                        <textarea name="address" rows="2" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-2.5 text-[14px] outline-none focus:border-iris transition-colors" placeholder="Lekki, Lagos..."></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[13px] font-semibold text-ink mb-1.5">Country</label>
                            <select name="country" id="customer-country" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-2.5 text-[14px] outline-none focus:border-iris transition-colors">
                                <?php foreach (($countries ?? []) as $c): ?>
                                    <option value="<?= htmlspecialchars($c['name']) ?>"><?= htmlspecialchars($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="relative" id="customer-state-select">
                            <label class="block text-[13px] font-semibold text-ink mb-1.5">State / Region</label>
                            <input type="hidden" name="state" id="customer-state-input" value="">
                            <button type="button" id="customer-state-trigger" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-2.5 text-[14px] text-left text-ink outline-none focus:border-iris transition-colors flex items-center justify-between gap-2">
                                <span id="customer-state-label" class="truncate text-slate">Select state…</span>
                                <svg class="w-4 h-4 text-slate shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div id="customer-state-dropdown" class="hidden absolute z-30 mt-1 w-full bg-white border border-paper-dark rounded-xl shadow-lg overflow-hidden">
                                <input type="text" id="customer-state-search" placeholder="Search states…" class="w-full border-b border-paper-dark px-3 py-2 text-[13px] text-ink outline-none">
                                <ul id="customer-state-list" class="max-h-48 overflow-y-auto py-1"></ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-paper-dark/60">
                    <button type="submit" class="w-full bg-iris text-white font-grotesk font-semibold text-[14px] py-3 rounded-xl hover:bg-iris-dark transition-colors">
                        Save Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const CUSTOMER_COUNTRIES = <?= json_encode(array_map(fn($c) => ['id' => (int)$c['id'], 'name' => $c['name']], $countries ?? []), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const CUSTOMER_STATES = <?= json_encode(array_map(fn($st) => ['name' => $st['name'], 'country_id' => (int)$st['country_id']], $states ?? []), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
(function () {
    const trigger = document.getElementById('customer-state-trigger');
    const dropdown = document.getElementById('customer-state-dropdown');
    const search = document.getElementById('customer-state-search');
    const list = document.getElementById('customer-state-list');
    const label = document.getElementById('customer-state-label');
    const input = document.getElementById('customer-state-input');
    const countrySel = document.getElementById('customer-country');
    if (!trigger || !dropdown) return;

    function currentCountryId() {
        const c = CUSTOMER_COUNTRIES.find((x) => x.name === countrySel.value);
        return c ? c.id : null;
    }
    function render(filter) {
        list.innerHTML = '';
        const q = (filter || '').trim().toLowerCase();
        const cid = currentCountryId();
        const matches = CUSTOMER_STATES.filter((st) => (cid === null || st.country_id === cid) && (!q || st.name.toLowerCase().includes(q)));
        if (matches.length === 0) {
            const li = document.createElement('li');
            li.className = 'px-3 py-2 text-[13px] text-slate';
            li.textContent = 'No states found.';
            list.appendChild(li);
            return;
        }
        matches.forEach((st) => {
            const li = document.createElement('li');
            li.className = 'px-3 py-2 text-[13px] text-ink cursor-pointer hover:bg-paper transition-colors';
            li.textContent = st.name;
            li.addEventListener('click', () => {
                input.value = st.name;
                label.textContent = st.name;
                label.classList.remove('text-slate');
                closeDropdown();
            });
            list.appendChild(li);
        });
    }
    function openDropdown() {
        dropdown.classList.remove('hidden');
        search.value = '';
        render('');
        search.focus();
    }
    function closeDropdown() {
        dropdown.classList.add('hidden');
    }
    trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        dropdown.classList.contains('hidden') ? openDropdown() : closeDropdown();
    });
    search.addEventListener('input', function () { render(this.value); });
    search.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeDropdown();
        if (e.key === 'Enter') { const first = list.querySelector('li'); if (first) first.click(); e.preventDefault(); }
    });
    if (countrySel) {
        countrySel.addEventListener('change', function () {
            if (!dropdown.classList.contains('hidden')) render(search.value);
        });
    }
    document.addEventListener('click', function (e) {
        const box = document.getElementById('customer-state-select');
        if (box && !box.contains(e.target)) closeDropdown();
    });
    <?php if (!empty($autoOpenModal)): ?>
    document.getElementById('add-customer-modal')?.classList.remove('hidden');
    <?php endif; ?>
})();
</script>
