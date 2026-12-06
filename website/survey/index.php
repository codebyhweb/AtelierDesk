<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AtelierDesk — Product & Workflow Survey</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Space+Grotesk:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style type="text/tailwindcss">
        @theme {
            --color-iris: #0E7A66;
            --color-iris-dark: #0A5647;
            --color-ink: #1C1A22;
            --color-terracotta: #C0714A;
            --color-paper: #FAF8F5;
            --color-paper-dark: #E9E5DF;
            --color-slate: #6B6672;
            --color-ink-light: #3A3740;
            --color-iris-light: #E4F1EC;
            
            --font-serif: 'Instrument Serif', serif;
            --font-grotesk: 'Space Grotesk', system-ui, sans-serif;
            --font-sans: 'Manrope', system-ui, sans-serif;
        }

        body {
            background-color: var(--color-paper);
            color: var(--color-ink);
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        ::selection {
            background-color: var(--color-iris);
            color: white;
        }

        .sf-card {
            background: #ffffff;
            border: 1px solid var(--color-paper-dark);
            box-shadow: 0 4px 20px rgba(28, 26, 34, 0.03);
        }

        .step-content { display: none; }
        .step-content.active { display: block; animation: fadeIn 0.25s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: translateY(0); } }

        /* Star rating active styling */
        .star-btn:has(input:checked) {
            background-color: var(--color-iris) !important;
            color: #ffffff !important;
            border-color: var(--color-iris-dark) !important;
        }
        .star-btn:has(input:checked) svg {
            color: #f59e0b !important;
            fill: #f59e0b !important;
        }
        .star-btn:hover {
            border-color: var(--color-iris);
        }
    </style>
</head>
<body class="font-sans leading-relaxed min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="max-w-[1200px] w-full mx-auto py-5 px-[clamp(20px,5vw,48px)] flex items-center justify-between shrink-0 relative z-50">
      <a href="/" class="flex items-center gap-3">
        <div class="w-[34px] h-[34px] rounded-[10px] bg-gradient-to-br from-iris to-iris-dark flex items-center justify-center">
          <svg viewBox="0 0 48 48" width="20" height="20" fill="none"><line x1="11" y1="37" x2="37" y2="11" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-dasharray="2 6"></line><circle cx="37" cy="11" r="3.6" fill="#fff"></circle><circle cx="11" cy="37" r="2.8" fill="#fff"></circle></svg>
        </div>
        <span class="font-grotesk font-semibold text-lg text-ink">AtelierDesk</span>
      </a>
    </nav>

    <!-- Main Container -->
    <main class="flex-1 max-w-3xl w-full mx-auto px-4 sm:px-6 py-6 sm:py-10">
        
        <!-- Header Banner -->
        <div class="mb-6 text-center sm:text-left">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-iris-light text-iris text-xs font-grotesk font-semibold mb-2.5">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Quick 2-Minute Survey
            </div>
            <h1 class="text-4xl sm:text-5xl font-serif text-ink tracking-tight">Fashion Business & Product Survey</h1>
            <p class="text-slate text-sm sm:text-base mt-1.5 max-w-2xl font-sans">
                Help us tailor AtelierDesk to your exact studio workflow. 4 quick sections.
            </p>
        </div>

        <!-- Progress Tracker -->
        <div class="sf-card p-4 sm:p-5 rounded-2xl mb-6">
            <div class="flex items-center justify-between text-xs font-grotesk font-semibold text-ink-light mb-2">
                <span id="stepIndicator" class="text-iris font-bold">Section 1 of 4</span>
                <span id="stepTitle" class="text-ink font-bold">Business & Workflow</span>
                <span id="percentIndicator" class="text-slate">25%</span>
            </div>
            <div class="w-full bg-paper-dark rounded-full h-2.5 overflow-hidden">
                <div id="progressBar" class="bg-gradient-to-r from-iris to-iris-dark h-full transition-all duration-300 w-[25%]"></div>
            </div>

            <!-- Steps Quick Badges -->
            <div class="flex items-center justify-between mt-3.5 border-t border-paper-dark/60 pt-3 text-[11px] font-grotesk font-semibold text-slate">
                <span class="step-badge step-1 font-bold text-iris">1. Business</span>
                <span class="step-badge step-2">2. Features</span>
                <span class="step-badge step-3">3. Pricing</span>
                <span class="step-badge step-4">4. Early Access</span>
            </div>
        </div>

        <!-- Survey Form -->
        <form id="surveyForm" action="submit.php" method="POST">
            
            <!-- SECTION 1: ABOUT YOUR BUSINESS & WORKFLOW -->
            <div class="step-content active" data-step="1">
                <div class="sf-card p-6 sm:p-8 rounded-2xl space-y-5">
                    <div class="border-b border-paper-dark pb-3">
                        <h2 class="text-2xl font-serif text-ink flex items-center gap-2">
                            <i data-lucide="building-2" class="w-5 h-5 text-iris"></i> Section 1: Business & Current Workflow
                        </h2>
                        <p class="text-xs text-slate mt-0.5">Tell us about your business setup and how you currently operate.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-grotesk font-bold text-ink mb-1">Business Name <span class="text-slate font-normal">(Optional)</span></label>
                        <input type="text" name="business_name" placeholder="e.g. Maison de Elégance" class="w-full bg-paper border border-paper-dark rounded-xl px-3.5 py-2 text-sm text-ink placeholder-slate focus:outline-none focus:border-iris">
                    </div>

                    <div>
                        <label class="block text-xs font-grotesk font-bold text-ink mb-2">What type of fashion business? <span class="text-terracotta">*</span></label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="business_type" value="Bespoke tailoring" required class="accent-iris">
                                <span class="text-xs font-medium text-ink">Bespoke Tailoring</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="business_type" value="Fashion designer" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Fashion Designer</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="business_type" value="Bridal" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Bridal Wear</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="business_type" value="Ready-to-wear" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Ready-To-Wear</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-grotesk font-bold text-ink mb-2">How many staff members? <span class="text-terracotta">*</span></label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="staff_count" value="Just me" required class="accent-iris">
                                <span class="text-xs font-medium text-ink">Just me</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="staff_count" value="2–5" class="accent-iris">
                                <span class="text-xs font-medium text-ink">2–5 staff</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="staff_count" value="6–10" class="accent-iris">
                                <span class="text-xs font-medium text-ink">6–10 staff</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="staff_count" value="10+" class="accent-iris">
                                <span class="text-xs font-medium text-ink">10+ staff</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-grotesk font-bold text-ink mb-2">How do you currently track customer orders & measurements? <span class="text-terracotta">*</span></label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="checkbox" name="current_workflow[]" value="Notebook" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Physical Notebook</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="checkbox" name="current_workflow[]" value="WhatsApp" class="accent-iris">
                                <span class="text-xs font-medium text-ink">WhatsApp Chats</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="checkbox" name="current_workflow[]" value="Excel" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Excel / Sheets</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="checkbox" name="current_workflow[]" value="Another software" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Another App</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="checkbox" name="current_workflow[]" value="Paper Slips / Receipts" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Paper Slips / Receipts</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="checkbox" name="current_workflow[]" value="Memory" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Memory</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-grotesk font-bold text-ink mb-2">What operational challenges have you experienced? <span class="text-slate font-normal">(Select all that apply)</span></label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2.5 cursor-pointer hover:border-iris transition">
                                <input type="checkbox" name="lost_measurements" value="Yes" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Lost client measurements before</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2.5 cursor-pointer hover:border-iris transition">
                                <input type="checkbox" name="forgotten_delivery_dates" value="Yes" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Missed or delayed delivery date</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2.5 cursor-pointer hover:border-iris transition">
                                <input type="checkbox" name="uncollected_deposits" value="Yes" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Uncollected deposits or balance payments</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2.5 cursor-pointer hover:border-iris transition">
                                <input type="checkbox" name="frequent_status_calls" value="Yes" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Frequent "Is my outfit ready?" calls</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2.5 cursor-pointer hover:border-iris transition">
                                <input type="checkbox" name="fabric_mixups" value="Yes" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Fabric swatch or material mix-ups</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2.5 cursor-pointer hover:border-iris transition">
                                <input type="checkbox" name="staff_style_errors" value="Yes" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Tailors/staff misinterpreting style notes</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: FEATURE VALIDATION -->
            <div class="step-content" data-step="2">
                <div class="sf-card p-6 sm:p-8 rounded-2xl space-y-5">
                    <div class="border-b border-paper-dark pb-3">
                        <h2 class="text-2xl font-serif text-ink flex items-center gap-2">
                            <i data-lucide="star" class="w-5 h-5 text-iris"></i> Section 2: Core Feature Utility
                        </h2>
                        <p class="text-xs text-slate mt-0.5">Rate how valuable these core modules would be for your business (1 = Not useful, 5 = Essential).</p>
                    </div>

                    <!-- Streamlined Feature Ratings -->
                    <div class="space-y-3">
                        <?php 
                        $featuresToRate = [
                            'Measurement storage' => 'Digital client body measurement vault & version history',
                            'Order tracking' => 'Stage-by-stage garment production tracking & status pipeline',
                            'Customer portal' => 'Live public tracking link for clients (reduces calls)',
                            'Staff management' => 'Assigning sewing tasks & managing tailor workloads',
                            'Payment tracking' => 'Deposit/balance tracking & automated PDF receipts'
                        ];
                        foreach ($featuresToRate as $featureName => $featureDesc): 
                        ?>
                        <div class="p-3.5 rounded-xl bg-paper border border-paper-dark flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="text-xs font-grotesk font-bold text-ink"><?= htmlspecialchars($featureName) ?></div>
                                <div class="text-[11px] text-slate"><?= htmlspecialchars($featureDesc) ?></div>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <?php for ($rating = 1; $rating <= 5; $rating++): ?>
                                <label class="star-btn cursor-pointer px-3 py-1.5 rounded-lg bg-white border border-paper-dark text-xs font-grotesk font-bold text-slate flex items-center gap-1 transition">
                                    <input type="radio" name="feature_ratings[<?= htmlspecialchars($featureName) ?>]" value="<?= $rating ?>" required class="sr-only">
                                    <span><?= $rating ?></span>
                                    <i data-lucide="star" class="w-3.5 h-3.5 text-terracotta"></i>
                                </label>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div>
                        <label class="block text-xs font-grotesk font-bold text-ink mb-1">What is the #1 feature your studio needs most?</label>
                        <input type="text" name="most_exciting_feature" placeholder="e.g. Instant measurement lookup, WhatsApp receipt sending..." class="w-full bg-paper border border-paper-dark rounded-xl px-3.5 py-2 text-sm text-ink placeholder-slate focus:outline-none focus:border-iris">
                    </div>
                </div>
            </div>

            <!-- SECTION 3: PRICING & INTENT -->
            <div class="step-content" data-step="3">
                <div class="sf-card p-6 sm:p-8 rounded-2xl space-y-5">
                    <div class="border-b border-paper-dark pb-3">
                        <h2 class="text-2xl font-serif text-ink flex items-center gap-2">
                            <i data-lucide="tag" class="w-5 h-5 text-iris"></i> Section 3: Pricing & Adoption
                        </h2>
                        <p class="text-xs text-slate mt-0.5">Help us validate pricing tiers for fashion studios.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-grotesk font-bold text-ink mb-2">Would you use AtelierDesk in your business? <span class="text-terracotta">*</span></label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="willingness_to_use" value="Definitely" required class="accent-iris">
                                <span class="text-xs font-medium text-ink">Definitely</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="willingness_to_use" value="Probably" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Probably</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="willingness_to_use" value="Maybe" class="accent-iris">
                                <span class="text-xs font-medium text-ink">Maybe</span>
                            </label>
                            <label class="bg-paper p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="willingness_to_use" value="No" class="accent-iris">
                                <span class="text-xs font-medium text-ink">No</span>
                            </label>
                        </div>
                    </div>

                    <div class="bg-paper p-4 rounded-xl border border-paper-dark">
                        <label class="block text-xs font-grotesk font-bold text-ink mb-2">
                            If AtelierDesk saved you several hours every week, which monthly price feels reasonable? <span class="text-terracotta">*</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 mt-2.5">
                            <label class="bg-white p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="reasonable_price" value="Under ₦3,000" required class="accent-iris">
                                <span class="text-xs font-grotesk font-bold text-ink">Under ₦3,000 / month</span>
                            </label>
                            <label class="bg-white p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="reasonable_price" value="₦3,000 – ₦5,000" class="accent-iris">
                                <span class="text-xs font-grotesk font-bold text-ink">₦3,000 – ₦5,000 / month</span>
                            </label>
                            <label class="bg-white p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="reasonable_price" value="₦5,000 – ₦10,000" class="accent-iris">
                                <span class="text-xs font-grotesk font-bold text-ink">₦5,000 – ₦10,000 / month</span>
                            </label>
                            <label class="bg-white p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="reasonable_price" value="₦10,000 – ₦20,000" class="accent-iris">
                                <span class="text-xs font-grotesk font-bold text-ink">₦10,000 – ₦20,000 / month</span>
                            </label>
                            <label class="bg-white p-3 rounded-xl border border-paper-dark flex items-center gap-2 cursor-pointer hover:border-iris transition">
                                <input type="radio" name="reasonable_price" value="More than ₦20,000" class="accent-iris">
                                <span class="text-xs font-grotesk font-bold text-ink">More than ₦20,000 / month</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: EARLY ACCESS & CONTACT -->
            <div class="step-content" data-step="4">
                <div class="sf-card p-6 sm:p-8 rounded-2xl space-y-5">
                    <div class="border-b border-paper-dark pb-3">
                        <h2 class="text-2xl font-serif text-ink flex items-center gap-2">
                            <i data-lucide="rocket" class="w-5 h-5 text-iris"></i> Section 4: Early Access & Contact
                        </h2>
                        <p class="text-xs text-slate mt-0.5">Reserve your early access spot when AtelierDesk launches.</p>
                    </div>

                    <div class="bg-paper p-4 rounded-xl border border-paper-dark">
                        <label class="block text-xs font-grotesk font-bold text-ink mb-2">Would you like early access when we launch? <span class="text-terracotta">*</span></label>
                        <div class="flex items-center gap-6">
                            <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-ink">
                                <input type="radio" name="early_access" value="Yes" required class="accent-iris"> Yes, reserve my spot
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-ink">
                                <input type="radio" name="early_access" value="No" class="accent-iris"> No, thanks
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-grotesk font-bold text-ink mb-1">Email Address</label>
                            <input type="email" name="email" placeholder="name@yourstudio.com" class="w-full bg-paper border border-paper-dark rounded-xl px-3.5 py-2 text-sm text-ink placeholder-slate focus:outline-none focus:border-iris">
                        </div>

                        <div>
                            <label class="block text-xs font-grotesk font-bold text-ink mb-1">Phone / WhatsApp Number</label>
                            <input type="text" name="phone" placeholder="+234 800 000 0000" class="w-full bg-paper border border-paper-dark rounded-xl px-3.5 py-2 text-sm text-ink placeholder-slate focus:outline-none focus:border-iris">
                        </div>
                    </div>

                    <div class="bg-paper p-4 rounded-xl border border-paper-dark">
                        <label class="block text-xs font-grotesk font-bold text-ink mb-2">Can we contact you for a brief 20-minute product feedback interview?</label>
                        <div class="flex items-center gap-6">
                            <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-ink">
                                <input type="radio" name="interview_consent" value="Yes" class="accent-iris"> Yes, I'm happy to give feedback
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-ink">
                                <input type="radio" name="interview_consent" value="No" class="accent-iris"> No
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buttons Navigation Bar -->
            <div class="mt-6 flex items-center justify-between gap-4">
                <button type="button" id="prevBtn" class="hidden px-5 py-2.5 rounded-xl border border-paper-dark bg-white font-grotesk text-xs font-bold text-ink hover:bg-paper transition flex items-center gap-2">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Previous Section
                </button>
                
                <div class="ml-auto flex items-center gap-3">
                    <button type="button" id="nextBtn" class="px-6 py-2.5 rounded-xl bg-ink text-paper hover:bg-ink-light font-grotesk text-xs font-bold transition flex items-center gap-2">
                        Next Section <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>

                    <button type="submit" id="submitBtn" class="hidden px-8 py-2.5 rounded-xl bg-gradient-to-r from-iris to-iris-dark text-white font-grotesk text-xs font-extrabold shadow-lg shadow-iris/20 transition flex items-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4"></i> Submit Survey
                    </button>
                </div>
            </div>
        </form>

    </main>

    <!-- Footer -->
    <footer class="border-t border-paper-dark/60 py-6 text-center text-xs text-slate font-sans">
        © 2026 AtelierDesk & H-Web Technologies Limited. All Rights Reserved.
    </footer>

    <script>
        lucide.createIcons();

        let currentStep = 1;
        const totalSteps = 4;

        const stepTitles = [
            "Business & Workflow",
            "Core Feature Utility",
            "Pricing & Adoption",
            "Early Access & Contact"
        ];

        function updateStepUI() {
            document.querySelectorAll('.step-content').forEach(el => {
                el.classList.remove('active');
                if (parseInt(el.dataset.step) === currentStep) {
                    el.classList.add('active');
                }
            });

            document.getElementById('stepIndicator').innerText = `Section ${currentStep} of ${totalSteps}`;
            document.getElementById('stepTitle').innerText = stepTitles[currentStep - 1];
            const pct = Math.round((currentStep / totalSteps) * 100);
            document.getElementById('percentIndicator').innerText = `${pct}%`;
            document.getElementById('progressBar').style.width = `${pct}%`;

            document.querySelectorAll('.step-badge').forEach((badge, idx) => {
                if (idx + 1 === currentStep) {
                    badge.className = `step-badge step-${idx+1} font-bold text-iris`;
                } else if (idx + 1 < currentStep) {
                    badge.className = `step-badge step-${idx+1} text-slate font-medium`;
                } else {
                    badge.className = `step-badge step-${idx+1} text-slate/50`;
                }
            });

            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const submitBtn = document.getElementById('submitBtn');

            if (currentStep === 1) {
                prevBtn.classList.add('hidden');
            } else {
                prevBtn.classList.remove('hidden');
            }

            if (currentStep === totalSteps) {
                nextBtn.classList.add('hidden');
                submitBtn.classList.remove('hidden');
            } else {
                nextBtn.classList.remove('hidden');
                submitBtn.classList.add('hidden');
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        document.getElementById('nextBtn').addEventListener('click', () => {
            const currentStepEl = document.querySelector(`.step-content[data-step="${currentStep}"]`);
            const requiredInputs = currentStepEl.querySelectorAll('[required]');
            let isValid = true;

            const radioGroups = {};

            requiredInputs.forEach(input => {
                if (input.type === 'radio') {
                    radioGroups[input.name] = false;
                } else if (!input.value.trim()) {
                    isValid = false;
                }
            });

            for (const name in radioGroups) {
                const checked = currentStepEl.querySelector(`input[name="${CSS.escape(name)}"]:checked`);
                if (!checked) {
                    isValid = false;
                    break;
                }
            }

            if (!isValid) {
                alert('Please complete all required fields (*) in this section before continuing.');
                return;
            }

            if (currentStep < totalSteps) {
                currentStep++;
                updateStepUI();
            }
        });

        document.getElementById('prevBtn').addEventListener('click', () => {
            if (currentStep > 1) {
                currentStep--;
                updateStepUI();
            }
        });

        document.getElementById('surveyForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Submitting...';
            lucide.createIcons();

            const formData = new FormData(this);

            // Relative submission endpoint works on Apache .htaccess, Nginx & php -S CLI server
            fetch('submit.php', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    window.location.href = 'thanks';
                } else {
                    alert(data.message || 'Submission error. Please try again.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i data-lucide="check-circle" class="w-4 h-4"></i> Submit Survey';
                }
            })
            .catch(err => {
                alert('Error submitting survey. Please check server connection.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i data-lucide="check-circle" class="w-4 h-4"></i> Submit Survey';
            });
        });
    </script>
</body>
</html>
