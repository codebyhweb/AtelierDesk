<?php
$title = $title ?? 'New Order';
$customers = $customers ?? [];
$errorMsg = session()->getFlash('error');
?>

<div class="max-w-full mx-auto pb-10">
    <a href="/app/orders" class="inline-flex items-center gap-2 text-[13px] text-slate font-grotesk hover:text-ink transition-colors mb-4">
        &larr; Back to orders
    </a>

    <h1 class="font-serif font-normal text-[32px] text-ink m-0 mb-6">New order</h1>

    <?php if ($errorMsg): ?>
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-[12px] flex items-center justify-between shadow-sm mb-6">
            <div class="flex items-center gap-3">
                <svg class="text-rose-500" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span class="font-grotesk font-medium text-[14px]"><?= htmlspecialchars($errorMsg) ?></span>
            </div>
        </div>
    <?php endif; ?>

    <form action="/app/orders/create" method="POST" enctype="multipart/form-data">
        <div class="bg-white border border-paper-dark rounded-[16px] p-5 md:p-6 shadow-sm">
            
            <!-- Customer -->
            <div class="font-grotesk text-[11px] uppercase tracking-widest text-slate mb-3">Customer</div>
            <div class="grid grid-cols-1 md:grid-cols-[1fr_auto] gap-3 mb-6">
                <div class="relative">
                    <select name="customer_id" required class="w-full bg-paper border border-paper-dark rounded-[10px] px-4 py-3.5 text-[14px] outline-none focus:border-iris transition-colors appearance-none text-ink cursor-pointer">
                        <option value="">-- Choose a customer --</option>
                        <?php foreach ($customers as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </div>
                </div>
                <!-- Link to create customer page -->
                <a href="/app/customers/create" class="inline-flex items-center justify-center bg-white border border-paper-dark text-iris font-grotesk font-semibold text-[13px] px-5 py-3.5 rounded-[10px] hover:bg-paper transition-colors whitespace-nowrap">
                    + New customer
                </a>
            </div>

            <!-- Order Details -->
            <div class="font-grotesk text-[11px] uppercase tracking-widest text-slate mb-3 mt-6">Order details</div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-[12px] text-slate font-grotesk">Item / garment</label>
                    <div class="relative mt-1.5">
                        <select name="garment_type" required class="w-full bg-paper border border-paper-dark rounded-[10px] px-4 py-3 text-[14px] outline-none focus:border-iris transition-colors appearance-none text-ink cursor-pointer">
                            <option value="Suit">Suit</option>
                            <option value="Senator">Senator</option>
                            <option value="Agbada">Agbada</option>
                            <option value="Kaftan">Kaftan</option>
                            <option value="Dress">Dress</option>
                            <option value="Wedding Gown">Wedding Gown</option>
                            <option value="Uniform">Uniform</option>
                            <option value="Shirt">Shirt</option>
                            <option value="Trouser">Trouser</option>
                            <option value="Skirt">Skirt</option>
                            <option value="Other">Other</option>
                        </select>
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-[12px] text-slate font-grotesk">Quantity</label>
                    <input type="number" name="quantity" min="1" value="1" class="block w-full bg-paper border border-paper-dark rounded-[10px] px-4 py-3 text-[14px] mt-1.5 outline-none focus:border-iris transition-colors text-ink" />
                </div>
                
                <div>
                    <label class="block text-[12px] text-slate font-grotesk">Delivery date</label>
                    <div class="relative mt-1.5">
                        <input type="date" name="due_date" class="block w-full bg-paper border border-paper-dark rounded-[10px] pl-4 pr-10 py-3 text-[14px] outline-none focus:border-iris transition-colors text-ink appearance-none cursor-pointer" />
                    </div>
                </div>
                
                <div>
                    <label class="block text-[12px] text-slate font-grotesk">Priority</label>
                    <div class="flex gap-2 mt-1.5">
                        <label class="flex-1 text-center font-grotesk text-[13px] py-3 rounded-[10px] border border-paper-dark bg-paper text-slate cursor-pointer relative transition-colors has-[:checked]:bg-[#F7E3DF] has-[:checked]:text-[#C0503F] has-[:checked]:border-[#C0503F]">
                            <input type="radio" name="priority" value="high" class="sr-only" />
                            High
                        </label>
                        <label class="flex-1 text-center font-grotesk text-[13px] py-3 rounded-[10px] border border-paper-dark bg-paper text-slate cursor-pointer relative transition-colors has-[:checked]:bg-white has-[:checked]:text-ink has-[:checked]:border-paper-dark">
                            <input type="radio" name="priority" value="normal" checked class="sr-only" />
                            Med
                        </label>
                        <label class="flex-1 text-center font-grotesk text-[13px] py-3 rounded-[10px] border border-paper-dark bg-paper text-slate cursor-pointer relative transition-colors has-[:checked]:bg-white has-[:checked]:text-ink has-[:checked]:border-paper-dark">
                            <input type="radio" name="priority" value="low" class="sr-only" />
                            Low
                        </label>
                    </div>
                </div>
                
                <div class="md:col-span-2 mt-1">
                    <label class="block text-[12px] text-slate font-grotesk">Notes</label>
                    <textarea name="special_instructions" rows="2" placeholder="Design references, special instructions…" class="block w-full bg-paper border border-paper-dark rounded-[10px] px-4 py-3 text-[14px] mt-1.5 outline-none focus:border-iris transition-colors text-ink min-h-[64px] sf-scroll"></textarea>
                </div>
            </div>

            <!-- Uploads -->
            <div class="mb-6 flex items-center gap-3">
                <label for="file-upload" class="cursor-pointer group flex items-center gap-3">
                    <div class="w-[64px] h-[80px] rounded-[8px] bg-paper/50 border border-dashed border-paper-dark flex items-end justify-center pb-1.5 group-hover:border-iris transition-colors relative overflow-hidden" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 8px, rgba(233,229,223,0.3) 8px, rgba(233,229,223,0.3) 16px);">
                        <span class="font-mono text-[9px] text-slate group-hover:text-iris">+ image</span>
                        <input id="file-upload" name="files[]" type="file" multiple class="sr-only" accept="image/*,application/pdf">
                    </div>
                    <span class="font-grotesk text-[13px] text-iris group-hover:underline">Attach design image</span>
                </label>
                <!-- Container to show selected files -->
                <div id="file-list" class="flex flex-wrap gap-2 flex-1 ml-2"></div>
            </div>

            <!-- Pricing -->
            <div class="font-grotesk text-[11px] uppercase tracking-widest text-slate mb-3 mt-6">Pricing</div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-[12px] text-slate font-grotesk">Total price (₦)</label>
                    <input type="number" name="estimated_price" placeholder="0" min="0" step="100" class="block w-full bg-paper border border-paper-dark rounded-[10px] px-4 py-3 text-[14px] mt-1.5 outline-none focus:border-iris transition-colors font-grotesk text-ink" />
                </div>
                <div>
                    <label class="block text-[12px] text-slate font-grotesk">Deposit (₦)</label>
                    <input type="number" name="deposit" placeholder="0" min="0" step="100" class="block w-full bg-paper border border-paper-dark rounded-[10px] px-4 py-3 text-[14px] mt-1.5 outline-none focus:border-iris transition-colors font-grotesk text-ink" />
                </div>
            </div>

            <!-- Submit -->
            <div class="flex justify-end gap-3 mt-2">
                <a href="/app/orders" class="px-5 py-3 bg-white border border-paper-dark text-ink font-grotesk font-semibold text-[14px] rounded-[11px] hover:bg-paper transition-colors cursor-pointer">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-3 bg-iris text-white border-none font-grotesk font-semibold text-[14px] rounded-[11px] hover:bg-iris-dark transition-colors cursor-pointer shadow-sm">
                    Create order
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('file-upload').addEventListener('change', function(e) {
    const fileList = document.getElementById('file-list');
    fileList.innerHTML = '';
    Array.from(this.files).forEach(file => {
        const div = document.createElement('div');
        div.className = 'text-[11px] text-slate bg-paper border border-paper-dark px-2 py-1 rounded-[6px] truncate max-w-[120px] font-mono';
        div.textContent = file.name;
        fileList.appendChild(div);
    });
});
</script>
