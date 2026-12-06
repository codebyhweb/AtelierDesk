<?php
$balance = $order['total_amount'] - $order['amount_paid'];
$progressStages = ['draft', 'measurements taken', 'fabric received', 'cutting', 'sewing', 'first fitting', 'alterations', 'quality check', 'ready for pickup', 'delivered', 'completed'];

$currentStageIndex = array_search(strtolower($order['status']), $progressStages);
if ($currentStageIndex === false) $currentStageIndex = 0;
?>
<!DOCTYPE html>
<html lang="en" class="bg-paper text-slate h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="icon" type="image/svg+xml" href="/assets/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/favicon-16x16.png">
    <link rel="apple-touch-icon" href="/assets/apple-touch-icon.png">
    <link rel="shortcut icon" href="/assets/favicon.ico">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { ink: '#0f172a', paper: '#f8fafc', 'paper-dark': '#e2e8f0', iris: '#4f46e5', slate: '#64748b' },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], serif: ['"Instrument Serif"', 'serif'], grotesk: ['"Space Grotesk"', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="h-full flex flex-col items-center p-4 md:p-10 font-sans antialiased bg-paper/50 relative overflow-y-auto">
    <!-- Header -->
    <div class="w-full max-w-2xl text-center mb-8">
        <h2 class="text-[14px] font-grotesk font-semibold text-slate uppercase tracking-widest mb-2"><?= htmlspecialchars($studio['name']) ?></h2>
        <h1 class="text-4xl md:text-5xl font-serif text-ink">Order Tracking</h1>
        <p class="text-slate mt-2 text-sm">Order #<?= htmlspecialchars($order['uuid']) ?></p>
    </div>

    <!-- Status & Progress -->
    <div class="w-full max-w-2xl bg-white border border-paper-dark rounded-3xl p-6 md:p-8 shadow-sm mb-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <div class="text-sm text-slate font-medium mb-1">Current Status</div>
                <div class="text-2xl font-serif text-ink capitalize"><?= htmlspecialchars($order['status']) ?></div>
            </div>
            <div class="text-right">
                <div class="text-sm text-slate font-medium mb-1">Expected Delivery</div>
                <div class="text-lg font-grotesk font-semibold text-iris"><?= $order['due_date'] ? date('d M Y', strtotime($order['due_date'])) : 'TBD' ?></div>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="relative w-full h-2 bg-paper-dark rounded-full overflow-hidden mt-8 mb-4">
            <?php 
                $percentage = ($currentStageIndex / (count($progressStages) - 1)) * 100;
            ?>
            <div class="absolute top-0 left-0 h-full bg-iris transition-all duration-1000" style="width: <?= $percentage ?>%;"></div>
        </div>
        <div class="flex justify-between text-[11px] text-slate font-grotesk uppercase tracking-wider">
            <span>Started</span>
            <span>Completed</span>
        </div>
    </div>

    <!-- Details Grid -->
    <div class="w-full max-w-2xl grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Order Details -->
        <div class="bg-white border border-paper-dark rounded-3xl p-6 shadow-sm">
            <h3 class="font-serif text-xl text-ink mb-4 border-b border-paper-dark pb-2">Order Details</h3>
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-slate">Garment Type</span>
                    <span class="font-medium text-ink"><?= htmlspecialchars($order['garment_type'] ?? 'Custom') ?></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate">Customer</span>
                    <span class="font-medium text-ink"><?= htmlspecialchars($customer['name']) ?></span>
                </div>
                <div class="flex justify-between text-sm pt-2 border-t border-paper-dark">
                    <span class="text-slate">Total Amount</span>
                    <span class="font-medium text-ink font-serif">₦<?= number_format($order['total_amount'], 2) ?></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate">Amount Paid</span>
                    <span class="font-medium text-emerald-600 font-serif">₦<?= number_format($order['amount_paid'], 2) ?></span>
                </div>
                <div class="flex justify-between text-sm pt-2 border-t border-paper-dark">
                    <span class="text-slate font-bold">Outstanding Balance</span>
                    <span class="font-bold text-rose-600 font-serif">₦<?= number_format($balance, 2) ?></span>
                </div>
            </div>
        </div>

        <!-- Timeline & Logs -->
        <div class="bg-white border border-paper-dark rounded-3xl p-6 shadow-sm flex flex-col max-h-[300px]">
            <h3 class="font-serif text-xl text-ink mb-4 border-b border-paper-dark pb-2 shrink-0">Updates</h3>
            <div class="flex-1 overflow-y-auto pr-2 space-y-4">
                <?php if (empty($logs)): ?>
                    <p class="text-slate text-sm italic text-center mt-4">No updates yet.</p>
                <?php else: ?>
                    <?php foreach (array_reverse($logs) as $log): ?>
                        <div class="relative pl-4 border-l-2 border-paper-dark">
                            <div class="absolute w-2 h-2 bg-iris rounded-full -left-[5px] top-1.5"></div>
                            <div class="text-[11px] text-slate font-grotesk mb-0.5"><?= date('d M, h:i A', strtotime($log['created_at'])) ?></div>
                            <div class="text-[13px] text-ink"><?= htmlspecialchars($log['message']) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Chat/Messages -->
    <div class="w-full max-w-2xl bg-white border border-paper-dark rounded-3xl p-6 shadow-sm mb-10">
        <h3 class="font-serif text-xl text-ink mb-4">Messages</h3>
        <div class="bg-paper rounded-2xl p-4 h-64 overflow-y-auto mb-4 flex flex-col gap-3">
            <?php if (empty($messages)): ?>
                <div class="m-auto text-slate text-sm text-center">Have a question or change request?<br>Send a message to the studio!</div>
            <?php else: ?>
                <?php foreach ($messages as $msg): 
                    $isCustomer = $msg['sender_type'] === 'customer';
                ?>
                    <div class="max-w-[80%] p-3 rounded-2xl text-[14px] <?= $isCustomer ? 'bg-iris text-white self-end rounded-tr-sm' : 'bg-white border border-paper-dark text-ink self-start rounded-tl-sm' ?>">
                        <div class="mb-1"><?= nl2br(htmlspecialchars($msg['message'])) ?></div>
                        <div class="text-[10px] <?= $isCustomer ? 'text-white/70 text-right' : 'text-slate/70' ?>"><?= date('h:i A', strtotime($msg['created_at'])) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <form action="/track/<?= $order['uuid'] ?>/message" method="POST" class="flex gap-2">
            <input type="text" name="message" required placeholder="Type a message..." class="flex-1 bg-white border border-paper-dark rounded-full px-4 py-2.5 text-[14px] outline-none focus:border-iris transition-colors">
            <button type="submit" class="bg-iris text-white rounded-full px-5 py-2.5 font-grotesk font-medium text-[13px] hover:bg-iris/90 transition-colors">Send</button>
        </form>
    </div>

</body>
</html>
