<?php
$apiKeyConfigured = $apiKeyConfigured ?? false;
$tasks = [
    'suggest_prices' => ['icon' => '<circle cx="12" cy="12" r="10"></circle><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"></path><path d="M12 18V6"></path>', 'title' => 'Suggest Prices', 'desc' => 'Get optimal pricing for your garments based on past data.'],
    'estimate_delivery' => ['icon' => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line>', 'title' => 'Estimate Delivery', 'desc' => 'Predict delivery timelines based on current workload.'],
    'summarize_orders' => ['icon' => '<line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line>', 'title' => 'Summarize Orders', 'desc' => 'Get a quick brief on your active orders.'],
    'write_message' => ['icon' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>', 'title' => 'Write Message', 'desc' => 'Draft professional SMS or emails for customers.'],
    'predict_busy' => ['icon' => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>', 'title' => 'Predict Busy Periods', 'desc' => 'Forecast upcoming spikes in order volume.'],
    'analyze_profits' => ['icon' => '<line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>', 'title' => 'Analyze Profits', 'desc' => 'Receive a health check on your current financials.'],
    'suggest_inventory' => ['icon' => '<rect x="4" y="4" width="16" height="6" rx="1"></rect><rect x="4" y="14" width="16" height="6" rx="1"></rect>', 'title' => 'Suggest Purchases', 'desc' => 'Get restocking advice for low inventory items.'],
    'overdue_accounts' => ['icon' => '<circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line>', 'title' => 'Overdue Accounts', 'desc' => 'Draft collection messages for outstanding balances.']
];
?>

<div class="max-w-[1400px] mx-auto pb-10">
    <div class="mb-8">
        <h1 class="font-serif text-3xl md:text-[38px] text-ink mb-2 leading-none flex items-center gap-3">
            AI Assistant
            <span class="px-2.5 py-1 rounded-full bg-gradient-to-r from-purple-500 to-indigo-500 text-white text-[10px] font-grotesk font-bold uppercase tracking-widest relative -top-1">Beta</span>
        </h1>
        <p class="text-slate text-[15px] font-grotesk max-w-2xl">Your built-in, intelligent assistant powered by DeepSeek. Automate mundane tasks, gain insights, and communicate better.</p>
    </div>

    <?php if (!$apiKeyConfigured): ?>
        <div class="bg-rose-50 border border-rose-200 text-rose-700 p-4 rounded-2xl mb-8 font-grotesk text-[14px]">
            <strong>Missing Configuration:</strong> Please add your <code>DEEPSEEK_API_KEY</code> to the <code>.env</code> file to enable AI functionality.
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <!-- Result Display Area -->
        <div class="md:col-span-3 lg:col-span-4 bg-ink text-white rounded-3xl p-6 md:p-8 min-h-[250px] shadow-lg relative overflow-hidden mb-4">
            <div class="absolute top-0 right-0 w-64 h-64 bg-iris/20 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
            
            <h3 class="font-grotesk font-semibold text-white/50 text-[12px] uppercase tracking-widest mb-4">AI Output</h3>
            
            <div id="aiOutput" class="font-sans text-[15px] leading-relaxed text-white">
                <div class="h-full flex flex-col items-center justify-center text-center opacity-50 py-10">
                    <svg class="w-12 h-12 mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"></path></svg>
                    <p>Select a task below to let the AI analyze your data.</p>
                </div>
            </div>

            <div id="aiLoading" class="hidden absolute inset-0 bg-ink/80 backdrop-blur-sm flex items-center justify-center">
                <div class="flex flex-col items-center">
                    <svg class="w-8 h-8 text-iris animate-spin mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle><path d="M12 2v4" stroke-linecap="round"></path></svg>
                    <span class="font-grotesk text-[13px] text-white/70 animate-pulse">Thinking...</span>
                </div>
            </div>
        </div>

        <!-- Task Cards -->
        <?php foreach ($tasks as $id => $task): ?>
            <button onclick="runAiTask('<?= $id ?>')" <?= !$apiKeyConfigured ? 'disabled' : '' ?> class="bg-white border border-paper-dark hover:border-iris hover:shadow-md transition-all rounded-2xl p-5 text-left group <?= !$apiKeyConfigured ? 'opacity-50 cursor-not-allowed' : '' ?>">
                <div class="w-10 h-10 rounded-xl bg-paper flex items-center justify-center text-iris mb-4 group-hover:scale-110 transition-transform">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <?= $task['icon'] ?>
                    </svg>
                </div>
                <h4 class="font-serif text-xl text-ink mb-1"><?= $task['title'] ?></h4>
                <p class="text-[13px] text-slate leading-relaxed"><?= $task['desc'] ?></p>
            </button>
        <?php endforeach; ?>
    </div>
</div>

<script>
async function runAiTask(task) {
    const outputDiv = document.getElementById('aiOutput');
    const loadingDiv = document.getElementById('aiLoading');
    
    loadingDiv.classList.remove('hidden');
    
    try {
        const response = await fetch('/app/assistant/analyze', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ task: task })
        });
        
        const data = await response.json();
        
        if (data.error) {
            outputDiv.innerHTML = `<div class="text-rose-400 font-medium">Error: ${data.error}</div>`;
        } else if (data.result) {
            // Replace newlines with <br> for HTML rendering
            outputDiv.innerHTML = data.result.replace(/\n/g, '<br>');
        }
    } catch (error) {
        outputDiv.innerHTML = `<div class="text-rose-400 font-medium">Request failed. Check your network or API Key.</div>`;
    } finally {
        loadingDiv.classList.add('hidden');
    }
}
</script>
