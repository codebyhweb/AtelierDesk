<?php
// Extracted studio to prepopulate
$s = $studio ?? [];
?>

<div class="min-h-screen flex items-center justify-center p-6 bg-paper">
    <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-paper-dark w-full max-w-2xl overflow-hidden relative">
        
        <div class="p-8 md:p-10">
            <h1 class="font-grotesk font-semibold text-2xl text-ink mb-1">Business Setup</h1>
            <p class="text-slate text-sm mb-8">Let's configure your workspace before you start.</p>

            <form id="setup-form" action="/app/setup" method="POST" enctype="multipart/form-data">
                
                <div>
                    <h2 class="font-grotesk font-semibold text-lg text-ink mb-4">Business Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="block font-grotesk text-xs text-slate mb-2">Business Logo</label>
                            <div class="flex items-center gap-4">
                                <div id="logo-preview-container" class="w-16 h-16 rounded-xl bg-paper border border-paper-dark flex items-center justify-center overflow-hidden shrink-0">
                                    <svg id="logo-placeholder" class="w-6 h-6 text-slate" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <img id="logo-preview-img" class="w-full h-full object-cover hidden" src="" alt="Preview">
                                </div>
                                <div class="flex-1">
                                    <input type="file" id="logo-upload" name="logo" accept="image/*" class="hidden">
                                    <label for="logo-upload" class="cursor-pointer inline-block bg-white border border-paper-dark hover:border-iris transition-colors rounded-[10px] px-4 py-2 text-sm font-medium text-ink shadow-sm">
                                        Choose Image
                                    </label>
                                    <p id="logo-meta" class="text-xs text-slate mt-1.5 hidden">Size: <span id="logo-size" class="font-medium text-ink"></span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="block font-grotesk text-xs text-slate mb-1">Business Name</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($s['name'] ?? '') ?>" placeholder="e.g. Amara's Boutique" required class="w-full bg-white border border-paper-dark rounded-[10px] px-[15px] py-[10px] text-sm text-ink outline-none focus:border-iris focus:ring-1 focus:ring-iris">
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="block font-grotesk text-xs text-slate mb-1">Phone Number</label>
                            <input type="tel" name="phone" value="<?= htmlspecialchars($s['phone'] ?? \core\Application::$app->user->phone ?? '') ?>" placeholder="+234 800 000 0000" class="w-full bg-white border border-paper-dark rounded-[10px] px-[15px] py-[10px] text-sm text-ink outline-none focus:border-iris focus:ring-1 focus:ring-iris">
                        </div>
                        <input type="hidden" name="email" value="<?= htmlspecialchars($s['email'] ?? \core\Application::$app->user->email ?? '') ?>">
                        <div class="col-span-2">
                            <label class="block font-grotesk text-xs text-slate mb-1">Business Address</label>
                            <input type="text" name="address" value="<?= htmlspecialchars($s['address'] ?? '') ?>" placeholder="123 Fashion Ave, Lagos" class="w-full bg-white border border-paper-dark rounded-[10px] px-[15px] py-[10px] text-sm text-ink outline-none focus:border-iris focus:ring-1 focus:ring-iris">
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="block font-grotesk text-xs text-slate mb-1">Country</label>
                            <select name="country" id="country" class="w-full bg-white border border-paper-dark rounded-[10px] px-[15px] py-[10px] text-sm text-ink outline-none focus:border-iris focus:ring-1 focus:ring-iris">
                                <?php $savedCountry = $s['country'] ?? ''; $hasSavedCountry = false; ?>
                                <?php foreach (($countries ?? []) as $c): ?>
                                    <?php $sel = ($savedCountry !== '' && $savedCountry === $c['name']) ? ' selected' : ''; if ($sel !== '') { $hasSavedCountry = true; } ?>
                                    <option value="<?= htmlspecialchars($c['name']) ?>"<?= $sel ?>><?= htmlspecialchars($c['name']) ?></option>
                                <?php endforeach; ?>
                                <?php if ($savedCountry !== '' && !$hasSavedCountry): ?>
                                    <option value="<?= htmlspecialchars($savedCountry) ?>" selected><?= htmlspecialchars($savedCountry) ?></option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="block font-grotesk text-xs text-slate mb-1">State / Region</label>
                            <div class="relative" id="state-select">
                                <input type="hidden" name="state" id="state-input" value="<?= htmlspecialchars($s['state'] ?? '') ?>">
                                <button type="button" id="state-trigger" class="w-full bg-white border border-paper-dark rounded-[10px] px-[15px] py-[10px] text-sm text-left text-ink outline-none focus:border-iris focus:ring-1 focus:ring-iris flex items-center justify-between gap-2">
                                    <span id="state-label" class="truncate"><?= htmlspecialchars($s['state'] ?? '') ?: 'Select your state…' ?></span>
                                    <svg class="w-4 h-4 text-slate shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                <div id="state-dropdown" class="hidden absolute z-20 mt-1 w-full bg-white border border-paper-dark rounded-[10px] shadow-lg overflow-hidden">
                                    <input type="text" id="state-search" placeholder="Search states…" class="w-full border-b border-paper-dark px-3 py-2.5 text-sm text-ink outline-none">
                                    <ul id="state-list" class="max-h-52 overflow-y-auto py-1"></ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="block font-grotesk text-xs text-slate mb-1">Currency</label>
                            <select name="currency" class="w-full bg-white border border-paper-dark rounded-[10px] px-[15px] py-[10px] text-sm text-ink outline-none focus:border-iris focus:ring-1 focus:ring-iris">
                                <option value="NGN">NGN (₦)</option>
                                <option value="USD">USD ($)</option>
                                <option value="GBP">GBP (£)</option>
                                <option value="EUR">EUR (€)</option>
                                <option value="KES">KES (KSh)</option>
                                <option value="GHS">GHS (GH₵)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="bg-iris text-white font-grotesk font-semibold text-sm px-8 py-2.5 rounded-[10px] hover:bg-iris-dark transition-colors shadow-lg shadow-iris/20">Complete Setup</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    // ---- Searchable State / Region select (tom-select style) ----
    const COUNTRIES = <?= json_encode(array_map(fn($c) => ['id' => (int)$c['id'], 'name' => $c['name']], $countries ?? []), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const STATES = <?= json_encode(array_map(fn($st) => ['name' => $st['name'], 'country_id' => (int)$st['country_id']], $states ?? []), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    (function () {
        const trigger = document.getElementById('state-trigger');
        const dropdown = document.getElementById('state-dropdown');
        const search = document.getElementById('state-search');
        const list = document.getElementById('state-list');
        const label = document.getElementById('state-label');
        const input = document.getElementById('state-input');
        const countrySel = document.getElementById('country');
        if (!trigger || !dropdown) return;

        function currentCountryId() {
            if (!countrySel) return null;
            const c = COUNTRIES.find((x) => x.name === countrySel.value);
            return c ? c.id : null;
        }

        function render(filter) {
            list.innerHTML = '';
            const q = (filter || '').trim().toLowerCase();
            const cid = currentCountryId();
            const matches = STATES.filter((st) => (cid === null || st.country_id === cid) && (!q || st.name.toLowerCase().includes(q)));
            if (matches.length === 0) {
                const li = document.createElement('li');
                li.className = 'px-3 py-2.5 text-sm text-slate';
                li.textContent = 'No states found.';
                list.appendChild(li);
                return;
            }
            matches.forEach((st) => {
                const li = document.createElement('li');
                li.className = 'px-3 py-2.5 text-sm text-ink cursor-pointer hover:bg-paper transition-colors';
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
        search.addEventListener('input', function () {
            render(this.value);
        });
        search.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeDropdown();
            if (e.key === 'Enter') {
                const first = list.querySelector('li[data-active], li');
                if (first) first.click();
                e.preventDefault();
            }
        });
        if (countrySel) {
            countrySel.addEventListener('change', function () {
                const cid = currentCountryId();
                if (input.value && cid !== null && !STATES.some((st) => st.name === input.value && st.country_id === cid)) {
                    input.value = '';
                    label.textContent = 'Select your state…';
                    label.classList.add('text-slate');
                }
                if (!dropdown.classList.contains('hidden')) render(search.value);
            });
        }
        document.addEventListener('click', function (e) {
            if (!document.getElementById('state-select').contains(e.target)) closeDropdown();
        });

        // Preselect from saved value
        if (input.value) {
            label.textContent = input.value;
            label.classList.remove('text-slate');
        }
    })();
</script>

<script>
    // Image Compressor & Preview
    document.getElementById('logo-upload').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function(event) {
            const img = new Image();
            img.onload = function() {
                const canvas = document.createElement('canvas');
                const MAX_WIDTH = 500;
                const MAX_HEIGHT = 500;
                let width = img.width;
                let height = img.height;

                if (width > height) {
                    if (width > MAX_WIDTH) {
                        height *= MAX_WIDTH / width;
                        width = MAX_WIDTH;
                    }
                } else {
                    if (height > MAX_HEIGHT) {
                        width *= MAX_HEIGHT / height;
                        height = MAX_HEIGHT;
                    }
                }
                canvas.width = width;
                canvas.height = height;

                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, width, height);

                // Default to webp for better compression, fallback to jpeg
                let type = 'image/webp';
                let dataUrl = canvas.toDataURL('image/webp', 0.8);
                if (!dataUrl.startsWith('data:image/webp')) {
                    type = 'image/jpeg';
                    dataUrl = canvas.toDataURL('image/jpeg', 0.8);
                }

                canvas.toBlob(function(blob) {
                    // Update preview using dataUrl to avoid CSP blob: block
                    const previewImg = document.getElementById('logo-preview-img');
                    previewImg.src = dataUrl;
                    previewImg.classList.remove('hidden');
                    document.getElementById('logo-placeholder').classList.add('hidden');
                    
                    // Show size
                    const sizeKb = (blob.size / 1024).toFixed(1);
                    const originalSizeKb = (file.size / 1024).toFixed(1);
                    document.getElementById('logo-size').textContent = `${sizeKb} KB (Compressed from ${originalSizeKb} KB)`;
                    document.getElementById('logo-meta').classList.remove('hidden');

                    // Overwrite input file
                    try {
                        const dt = new DataTransfer();
                        // ensure extension matches type
                        let ext = type === 'image/webp' ? '.webp' : '.jpg';
                        let newName = file.name.replace(/\.[^/.]+$/, "") + ext;
                        dt.items.add(new File([blob], newName, { type: type }));
                        document.getElementById('logo-upload').files = dt.files;
                    } catch (err) {
                        console.warn("DataTransfer not supported, falling back to original file");
                    }
                }, type, 0.8);
            }
            img.src = event.target.result;
        }
        reader.readAsDataURL(file);
    });
</script>
