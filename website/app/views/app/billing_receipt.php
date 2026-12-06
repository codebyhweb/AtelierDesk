<?php
$inv = $invoice ?? [];
$studio = $studio ?? [];
$sub = $subscription ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt <?= htmlspecialchars($inv['uuid'] ?? '') ?> - AtelierDesk</title>
    <link rel="icon" type="image/svg+xml" href="/assets/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/favicon-16x16.png">
    <link rel="shortcut icon" href="/assets/favicon.ico">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        @media print {
            body { background-color: white; }
            .no-print { display: none; }
            .print-border { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="text-slate-800 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm max-w-md w-full p-8 print-border">
        
        <div class="text-center mb-8 border-b border-slate-200 pb-8">
            <h1 class="font-serif text-3xl font-bold text-slate-900 mb-1"><?= htmlspecialchars($studio['name'] ?? 'AtelierDesk') ?></h1>
            <p class="text-[13px] text-slate-500">Subscription Payment Receipt</p>
        </div>

        <div class="space-y-4 mb-8 text-[14px]">
            <div class="flex justify-between">
                <span class="text-slate-500">Date</span>
                <span class="font-medium text-slate-900"><?= date('F j, Y, g:i a', strtotime($inv['paid_at'] ?? $inv['created_at'] ?? 'now')) ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Invoice No</span>
                <span class="font-medium text-slate-900 uppercase"><?= substr($inv['uuid'] ?? '', 0, 8) ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Plan</span>
                <span class="font-medium text-slate-900"><?= htmlspecialchars($sub['plan_name'] ?? 'Subscription') ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Billed To</span>
                <span class="font-medium text-slate-900 text-right max-w-[60%]"><?= htmlspecialchars($studio['name'] ?? '') ?><br><span class="text-[12px] text-slate-500 font-normal"><?= htmlspecialchars($studio['email'] ?? '') ?></span></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Status</span>
                <span class="font-medium <?= ($inv['status'] ?? '') === 'paid' ? 'text-emerald-600' : 'text-rose-600' ?> capitalize"><?= htmlspecialchars($inv['status'] ?? 'pending') ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Due Date</span>
                <span class="font-medium text-slate-900"><?= date('F j, Y', strtotime($inv['due_date'] ?? 'now')) ?></span>
            </div>
        </div>

        <div class="bg-slate-50 rounded-xl p-5 mb-8 text-center border border-slate-100">
            <div class="text-[12px] font-semibold tracking-widest text-slate-500 uppercase mb-1">Amount Paid</div>
            <div class="text-4xl font-bold text-slate-900">₦<?= number_format($inv['amount'] ?? 0) ?></div>
        </div>

        <div class="text-center text-[12px] text-slate-500 mb-6">
            <p>Thank you for subscribing to AtelierDesk!</p>
        </div>

        <div class="no-print space-y-3">
            <button onclick="window.print()" class="w-full bg-emerald-600 text-white font-semibold rounded-xl py-3 hover:bg-emerald-700 transition-colors">
                Print Receipt
            </button>
            <a href="/app/billing" class="block w-full bg-white border border-slate-200 text-slate-700 font-semibold rounded-xl py-3 hover:bg-slate-50 transition-colors text-center">
                Back to Billing
            </a>
        </div>
    </div>
</body>
</html>
