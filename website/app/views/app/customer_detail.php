<?php
$active = $activeCustomer ?? null;
$aOrders = $activeOrders ?? [];
$payments = $active['payments'] ?? [];
$mList = $measurementsList ?? [];
$successMsg = session()->getFlash('success');
?>
<div class="max-w-[1000px] mx-auto space-y-6 relative pb-10">
  
  <?php if ($successMsg): ?>
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-[12px] flex items-center justify-between shadow-sm mb-4">
        <div class="flex items-center gap-3">
            <svg class="text-emerald-500" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <span class="font-grotesk font-medium text-[14px]"><?= htmlspecialchars($successMsg) ?></span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
    </div>
  <?php endif; ?>

  <a href="/app/customers" class="inline-flex items-center gap-1.5 text-slate hover:text-ink text-[13px] font-medium font-grotesk mb-2">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg> Back to Customers
  </a>

  <!-- Header Card -->
  <div class="bg-white border border-paper-dark rounded-2xl p-6 md:p-10 shadow-sm mb-6">
    <div class="flex flex-col md:flex-row justify-between md:items-start gap-6">
      <div class="flex flex-col md:flex-row md:items-start gap-5">
        <div class="w-20 h-20 rounded-full flex items-center justify-center text-white font-grotesk font-semibold text-[32px] shrink-0 mx-auto md:mx-0 <?= $active['color_class'] ?>">
          <?= $active['initials'] ?>
        </div>
        <div class="text-center md:text-left">
          <h2 class="font-grotesk font-semibold text-[28px] text-ink mb-2 leading-none"><?= htmlspecialchars($active['name']) ?></h2>
          <div class="text-[14px] text-slate mt-2 flex flex-col gap-2">
            <?php if ($active['phone']): ?>
              <div class="flex items-center justify-center md:justify-start gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg> <?= htmlspecialchars($active['phone']) ?></div>
            <?php endif; ?>
            <?php if ($active['email']): ?>
              <div class="flex items-center justify-center md:justify-start gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg> <?= htmlspecialchars($active['email']) ?></div>
            <?php endif; ?>
            <?php if ($active['address']): ?>
              <div class="flex items-center justify-center md:justify-start gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg> <?= htmlspecialchars($active['address']) ?></div>
            <?php endif; ?>
            <?php $loc = trim(($active['state'] ?? '') . ', ' . ($active['country'] ?? ''), ', '); ?>
            <?php if ($loc !== ''): ?>
              <div class="flex items-center justify-center md:justify-start gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"></path><circle cx="12" cy="9" r="2.5"></circle></svg> <?= htmlspecialchars($loc) ?></div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="flex flex-col items-center md:items-end gap-4 mt-6 md:mt-0">
          <?php if ($active['balance'] > 0): ?>
            <span class="inline-block text-[14px] font-grotesk bg-amber-50 text-amber-700 px-4 py-2 rounded-xl font-semibold border border-amber-100">
              ₦<?= number_format($active['balance']) ?> outstanding balance
            </span>
          <?php else: ?>
            <span class="inline-block text-[14px] font-grotesk bg-emerald-50 text-emerald-700 px-4 py-2 rounded-xl font-semibold border border-emerald-100">
              All Orders Paid
            </span>
          <?php endif; ?>
          <div class="flex gap-2">
            <button onclick="document.getElementById('edit-customer-modal').classList.remove('hidden')" class="text-[13px] font-grotesk font-semibold bg-paper text-slate px-4 py-2 rounded-xl hover:bg-paper-dark hover:text-ink transition-colors border border-paper-dark">Edit Profile</button>
            <button onclick="document.getElementById('delete-customer-modal').classList.remove('hidden')" class="text-[13px] font-grotesk font-semibold bg-rose-50 text-rose-600 px-4 py-2 rounded-xl hover:bg-rose-100 transition-colors border border-rose-100">Delete</button>
          </div>
      </div>
    </div>
  </div>

  <!-- Measurements Card -->
  <div class="bg-white border border-paper-dark rounded-2xl p-6 shadow-sm mb-6">
    <div class="flex justify-between items-center mb-5">
      <div class="font-grotesk text-[12px] uppercase tracking-widest text-slate font-semibold">Measurement Profiles</div>
      <div class="flex gap-2">
          <?php if (count($mList) > 1): ?>
            <button onclick="openCompareModal()" class="text-[12px] font-grotesk font-semibold bg-paper text-slate px-3 py-1.5 rounded-lg hover:bg-paper-dark transition-colors border border-paper-dark">Compare</button>
          <?php endif; ?>
          <button onclick="openMeasurementModal('new')" class="text-[12px] font-grotesk font-semibold bg-iris text-white px-3 py-1.5 rounded-lg hover:bg-iris-dark transition-colors">+ Add Profile</button>
      </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <?php if (empty($mList)): ?>
        <div class="col-span-full py-6 text-[14px] text-slate bg-paper/30 rounded-xl text-center border border-paper-dark/50">No measurement profiles saved.</div>
      <?php else: ?>
        <?php foreach ($mList as $m): ?>
          <div class="border border-paper-dark rounded-xl p-5 hover:border-paper-dark/80 transition-colors bg-white shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-2">
                    <h4 class="font-grotesk font-semibold text-ink text-[16px] leading-tight truncate pr-2" title="<?= htmlspecialchars($m['profile_name']) ?>"><?= htmlspecialchars($m['profile_name']) ?></h4>
                    <span class="text-[10px] font-bold tracking-widest uppercase bg-paper px-2 py-1 rounded text-slate shrink-0"><?= htmlspecialchars($m['template']) ?></span>
                </div>
                <div class="text-[12px] text-slate mb-4"><?= date('M d, Y', strtotime($m['created_at'])) ?> &middot; <?= count($m['data']) ?> fields</div>
                
                <div class="grid grid-cols-2 gap-x-2 gap-y-1 mb-4">
                    <?php 
                    $previewCount = 0;
                    foreach ($m['data'] as $k => $v): 
                        if ($previewCount >= 4) break;
                    ?>
                        <div class="text-[12px] truncate">
                            <span class="text-slate capitalize"><?= htmlspecialchars($k) ?>:</span> 
                            <span class="font-medium text-ink"><?= htmlspecialchars($v) ?></span>
                        </div>
                    <?php 
                        $previewCount++;
                    endforeach; 
                    ?>
                    <?php if (count($m['data']) > 4): ?>
                        <div class="text-[12px] text-slate italic mt-1 col-span-2">+ <?= count($m['data']) - 4 ?> more</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="flex gap-2 border-t border-paper-dark/60 pt-3 mt-2">
                <button onclick='openMeasurementModal("edit", <?= json_encode($m) ?>)' class="flex-1 text-[12px] font-semibold text-ink bg-paper py-1.5 rounded-lg hover:bg-paper-dark transition-colors">Edit</button>
                <form action="/app/customers/<?= $active['uuid'] ?>/measurements/<?= $m['uuid'] ?>/duplicate" method="POST" class="flex-1">
                    <button type="submit" class="w-full text-[12px] font-semibold text-ink bg-paper py-1.5 rounded-lg hover:bg-paper-dark transition-colors">Duplicate</button>
                </form>
                <form action="/app/customers/<?= $active['uuid'] ?>/measurements/<?= $m['uuid'] ?>/delete" method="POST" onsubmit="return confirm('Delete this profile?');">
                    <button type="submit" class="px-3 text-[12px] font-semibold text-rose-600 bg-rose-50 py-1.5 rounded-lg hover:bg-rose-100 transition-colors"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"></path><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></button>
                </form>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
    
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">
    <!-- Order History -->
    <div class="bg-white border border-paper-dark rounded-2xl p-6 shadow-sm">
      <div class="font-grotesk text-[12px] uppercase tracking-widest text-slate mb-5 font-semibold">Order History</div>
      <div class="space-y-0">
        <?php if (empty($aOrders)): ?>
          <div class="py-6 text-[14px] text-slate bg-paper/30 rounded-xl px-4 text-center border border-paper-dark/50">No past orders.</div>
        <?php else: ?>
          <?php foreach ($aOrders as $o): ?>
            <?php
              $status = strtolower($o['status'] ?? 'pending');
              $styles = [
                  'pending' => 'bg-amber-50 text-amber-600',
                  'sewing' => 'bg-blue-50 text-blue-600',
                  'cutting' => 'bg-purple-50 text-purple-600',
                  'ready' => 'bg-iris-light text-iris',
                  'completed' => 'bg-gray-100 text-gray-500',
                  'delivered' => 'text-slate',
                  'overdue' => 'bg-rose-50 text-rose-600'
              ];
              $style = $styles[$status] ?? $styles['pending'];
            ?>
            <div class="flex justify-between items-center py-4 border-b border-paper-dark/60 last:border-0">
              <div>
                <div class="text-[14.5px] font-semibold text-ink"><?= htmlspecialchars($o['description'] ?? 'Unnamed') ?></div>
                <div class="text-[13px] text-slate mt-1">
                  <?php if ($status === 'delivered' || $status === 'completed'): ?>
                    <?= date('d M Y', strtotime($o['created_at'])) ?>
                  <?php else: ?>
                    Due <?= $o['due_date'] ? date('d M Y', strtotime($o['due_date'])) : 'TBD' ?>
                  <?php endif; ?>
                </div>
              </div>
              <?php if ($status === 'delivered' || $status === 'completed'): ?>
                <span class="text-[11px] font-grotesk text-slate uppercase tracking-widest font-semibold"><?= $status ?></span>
              <?php else: ?>
                <span class="text-[11px] font-grotesk <?= $style ?> px-3 py-1.5 rounded-lg uppercase tracking-widest font-bold"><?= $status ?></span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Payment History -->
    <div class="bg-white border border-paper-dark rounded-2xl p-6 shadow-sm">
      <div class="font-grotesk text-[12px] uppercase tracking-widest text-slate mb-5 font-semibold">Payment History</div>
      <div class="border border-paper-dark/60 rounded-[16px] overflow-hidden">
          <!-- Desktop Table View -->
          <div class="hidden md:block">
            <table class="w-full text-left">
                <thead class="bg-paper/50 border-b border-paper-dark/60 text-[11px] font-grotesk uppercase tracking-widest text-slate">
                    <tr>
                        <th class="py-3 px-5 font-semibold">Date</th>
                        <th class="py-3 px-5 font-semibold">Method</th>
                        <th class="py-3 px-5 font-semibold text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="text-[14px]">
                    <?php if (empty($payments)): ?>
                        <tr><td colspan="3" class="py-6 px-5 text-center text-slate">No payments found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($payments as $p): ?>
                        <tr class="border-b border-paper-dark/30 last:border-0 hover:bg-paper/30 transition-colors">
                            <td class="py-4 px-5 text-slate"><?= date('d M Y', strtotime($p['created_at'])) ?></td>
                            <td class="py-4 px-5 text-slate capitalize"><?= htmlspecialchars($p['payment_method']) ?></td>
                            <td class="py-4 px-5 text-right font-semibold text-ink">₦<?= number_format($p['amount']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
          </div>

          <!-- Mobile List View -->
          <div class="block md:hidden">
              <?php if (empty($payments)): ?>
                  <div class="py-6 px-5 text-center text-slate text-[14px] bg-paper/30">No payments found.</div>
              <?php else: ?>
                  <?php foreach ($payments as $p): ?>
                  <div class="border-b border-paper-dark/30 last:border-0 p-4">
                      <div class="flex justify-between items-center mb-1">
                          <span class="font-semibold text-ink">₦<?= number_format($p['amount']) ?></span>
                          <span class="text-[12px] font-medium text-slate capitalize bg-paper px-2 py-1 rounded-md border border-paper-dark/50"><?= htmlspecialchars($p['payment_method']) ?></span>
                      </div>
                      <div class="text-[13px] text-slate"><?= date('d M Y', strtotime($p['created_at'])) ?></div>
                  </div>
                  <?php endforeach; ?>
              <?php endif; ?>
          </div>
      </div>
    </div>
  </div>
</div>

<!-- Add/Edit Measurement Modal -->
<div id="measurement-modal" class="fixed inset-0 z-[100] hidden">
    <div class="absolute inset-0 bg-ink/40 backdrop-blur-sm" onclick="document.getElementById('measurement-modal').classList.add('hidden')"></div>
    <div class="absolute inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl flex flex-col transform transition-transform sf-scroll overflow-y-auto">
        <div class="flex items-center justify-between p-6 border-b border-paper-dark/60">
            <h2 id="m-modal-title" class="font-serif text-2xl text-ink leading-none">Add Measurement</h2>
            <button type="button" onclick="document.getElementById('measurement-modal').classList.add('hidden')" class="text-slate hover:text-ink">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="p-6 flex-1">
            <form id="measurement-form" action="" method="POST" class="space-y-6">
                <div>
                    <label class="block text-[13px] font-semibold text-ink mb-1.5">Profile Name *</label>
                    <input type="text" id="m-profile-name" name="profile_name" required class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-2.5 text-[14px] outline-none focus:border-iris transition-colors" placeholder="e.g. Traditional Agbada Fit" />
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-ink mb-1.5">Template</label>
                    <select id="m-template" name="template" onchange="renderMeasurementFields()" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-2.5 text-[14px] outline-none focus:border-iris transition-colors appearance-none">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="child">Child</option>
                        <option value="custom">Custom (Blank)</option>
                    </select>
                </div>
                
                <div class="border-t border-paper-dark/60 pt-5">
                    <h3 class="font-grotesk text-[11px] uppercase tracking-widest text-slate font-semibold mb-4">Measurements</h3>
                    
                    <div id="m-fields-container" class="grid grid-cols-2 gap-4">
                        <!-- Fields injected by JS -->
                    </div>
                    
                    <div id="m-custom-container" class="mt-4 space-y-3">
                        <!-- Custom fields injected by JS -->
                    </div>
                    
                    <button type="button" onclick="addCustomField()" class="mt-4 text-[12px] font-semibold text-iris bg-iris-light/30 px-3 py-1.5 rounded-lg hover:bg-iris-light/50 transition-colors">+ Add Custom Field</button>
                </div>

                <div class="pt-4 border-t border-paper-dark/60">
                    <button type="submit" class="w-full bg-iris text-white font-grotesk font-semibold text-[14px] py-3 rounded-xl hover:bg-iris-dark transition-colors">
                        Save Measurements
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Compare Measurements Modal -->
<div id="compare-modal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-ink/40 backdrop-blur-sm" onclick="document.getElementById('compare-modal').classList.add('hidden')"></div>
    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-4xl p-0 transform transition-all flex flex-col max-h-[90vh]">
        <div class="flex items-center justify-between p-6 border-b border-paper-dark/60 shrink-0">
            <h2 class="font-serif text-2xl text-ink leading-none">Compare Profiles</h2>
            <button onclick="document.getElementById('compare-modal').classList.add('hidden')" class="text-slate hover:text-ink">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="p-6 flex-1 overflow-y-auto sf-scroll bg-paper/30">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Profile A -->
                <div class="bg-white border border-paper-dark rounded-xl p-5 shadow-sm">
                    <select id="compare-a" onchange="renderCompare()" class="w-full bg-paper/50 border border-paper-dark rounded-lg px-3 py-2 text-[14px] font-semibold text-ink outline-none mb-4">
                        <option value="">Select Profile 1...</option>
                        <?php foreach ($mList as $m): ?>
                            <option value="<?= $m['uuid'] ?>"><?= htmlspecialchars($m['profile_name']) ?> (<?= date('M y', strtotime($m['created_at'])) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                    <div id="compare-a-fields" class="space-y-2"></div>
                </div>
                <!-- Profile B -->
                <div class="bg-white border border-paper-dark rounded-xl p-5 shadow-sm">
                    <select id="compare-b" onchange="renderCompare()" class="w-full bg-paper/50 border border-paper-dark rounded-lg px-3 py-2 text-[14px] font-semibold text-ink outline-none mb-4">
                        <option value="">Select Profile 2...</option>
                        <?php foreach ($mList as $m): ?>
                            <option value="<?= $m['uuid'] ?>"><?= htmlspecialchars($m['profile_name']) ?> (<?= date('M y', strtotime($m['created_at'])) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                    <div id="compare-b-fields" class="space-y-2"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Customer Modal (Hidden, same as before) -->
<div id="edit-customer-modal" class="fixed inset-0 z-[100] hidden">
    <div class="absolute inset-0 bg-ink/40 backdrop-blur-sm" onclick="document.getElementById('edit-customer-modal').classList.add('hidden')"></div>
    <div class="absolute inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl flex flex-col transform transition-transform sf-scroll overflow-y-auto">
        <div class="flex items-center justify-between p-6 border-b border-paper-dark/60">
            <h2 class="font-serif text-2xl text-ink leading-none">Edit Profile</h2>
            <button onclick="document.getElementById('edit-customer-modal').classList.add('hidden')" class="text-slate hover:text-ink">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="p-6 flex-1">
            <form action="/app/customers/<?= $active['uuid'] ?>/edit" method="POST" class="space-y-6">
                <!-- Basic Info -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-[13px] font-semibold text-ink mb-1.5">Full Name *</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($active['name'] ?? '') ?>" required class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-2.5 text-[14px] outline-none focus:border-iris transition-colors" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[13px] font-semibold text-ink mb-1.5">Phone</label>
                            <input type="tel" name="phone" value="<?= htmlspecialchars($active['phone'] ?? '') ?>" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-2.5 text-[14px] outline-none focus:border-iris transition-colors" />
                        </div>
                        <div>
                            <label class="block text-[13px] font-semibold text-ink mb-1.5">Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($active['email'] ?? '') ?>" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-2.5 text-[14px] outline-none focus:border-iris transition-colors" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-ink mb-1.5">Address</label>
                        <textarea name="address" rows="2" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-2.5 text-[14px] outline-none focus:border-iris transition-colors"><?= htmlspecialchars($active['address'] ?? '') ?></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[13px] font-semibold text-ink mb-1.5">Country</label>
                            <select name="country" id="customer-country" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-2.5 text-[14px] outline-none focus:border-iris transition-colors">
                                <?php $editCountry = $active['country'] ?? ''; $hasEditCountry = false; ?>
                                <?php foreach (($countries ?? []) as $c): ?>
                                    <?php $sel = ($editCountry !== '' && $editCountry === $c['name']) ? ' selected' : ''; if ($sel !== '') { $hasEditCountry = true; } ?>
                                    <option value="<?= htmlspecialchars($c['name']) ?>"<?= $sel ?>><?= htmlspecialchars($c['name']) ?></option>
                                <?php endforeach; ?>
                                <?php if ($editCountry !== '' && !$hasEditCountry): ?>
                                    <option value="<?= htmlspecialchars($editCountry) ?>" selected><?= htmlspecialchars($editCountry) ?></option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="relative" id="customer-state-select">
                            <label class="block text-[13px] font-semibold text-ink mb-1.5">State / Region</label>
                            <input type="hidden" name="state" id="customer-state-input" value="<?= htmlspecialchars($active['state'] ?? '') ?>">
                            <button type="button" id="customer-state-trigger" class="w-full bg-paper/50 border border-paper-dark rounded-xl px-4 py-2.5 text-[14px] text-left text-ink outline-none focus:border-iris transition-colors flex items-center justify-between gap-2">
                                <span id="customer-state-label" class="truncate <?= ($active['state'] ?? '') === '' ? 'text-slate' : '' ?>"><?= htmlspecialchars($active['state'] ?? '') ?: 'Select state…' ?></span>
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
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Customer Modal -->
<div id="delete-customer-modal" class="fixed inset-0 z-[100] hidden flex items-center justify-center">
    <div class="absolute inset-0 bg-ink/40 backdrop-blur-sm" onclick="document.getElementById('delete-customer-modal').classList.add('hidden')"></div>
    <div class="relative bg-white rounded-3xl shadow-xl w-full max-w-md p-8 transform transition-all">
        <div class="w-14 h-14 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center mb-5">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"></path><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
        </div>
        <h3 class="font-serif text-3xl text-ink mb-3">Delete Customer?</h3>
        <p class="text-slate text-[15px] mb-8 leading-relaxed">
            Are you sure you want to delete <strong><?= htmlspecialchars($active['name']) ?></strong>? This action will archive their profile, but past orders and payment history will remain for accounting purposes.
        </p>
        <div class="flex gap-4">
            <button type="button" onclick="document.getElementById('delete-customer-modal').classList.add('hidden')" class="flex-1 px-5 py-3 bg-paper text-slate font-semibold rounded-xl hover:bg-paper-dark transition-colors">Cancel</button>
            <form action="/app/customers/<?= $active['uuid'] ?>/delete" method="POST" class="flex-1">
                <button type="submit" class="w-full px-5 py-3 bg-rose-600 text-white font-semibold rounded-xl hover:bg-rose-700 transition-colors">Yes, Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
const TEMPLATES = {
    male: ['Neck', 'Chest', 'Waist', 'Hip', 'Shoulder', 'Sleeve', 'Armhole', 'Trouser Length', 'Thigh', 'Knee', 'Ankle'],
    female: ['Neck', 'Chest', 'Bust', 'Waist', 'Hip', 'Shoulder', 'Sleeve', 'Armhole', 'Dress Length', 'Skirt Length'],
    child: ['Neck', 'Chest', 'Waist', 'Shoulder', 'Sleeve', 'Trouser Length'],
    custom: []
};

let currentEditingProfile = null;
const allProfiles = <?= json_encode($mList) ?>;

function openMeasurementModal(action, profile = null) {
    currentEditingProfile = profile;
    const modal = document.getElementById('measurement-modal');
    const form = document.getElementById('measurement-form');
    const title = document.getElementById('m-modal-title');
    const cUuid = '<?= $active['uuid'] ?>';
    
    document.getElementById('m-custom-container').innerHTML = ''; // clear custom
    
    if (action === 'new') {
        title.textContent = 'Add Measurement';
        form.action = `/app/customers/${cUuid}/measurements`;
        document.getElementById('m-profile-name').value = '';
        document.getElementById('m-template').value = 'male';
        renderMeasurementFields();
    } else if (action === 'edit' && profile) {
        title.textContent = 'Edit Measurement';
        form.action = `/app/customers/${cUuid}/measurements/${profile.uuid}/update`;
        document.getElementById('m-profile-name').value = profile.profile_name;
        document.getElementById('m-template').value = profile.template;
        renderMeasurementFields(profile.data);
    }
    
    modal.classList.remove('hidden');
}

function renderMeasurementFields(existingData = null) {
    const template = document.getElementById('m-template').value;
    const fields = TEMPLATES[template] || [];
    const container = document.getElementById('m-fields-container');
    const customContainer = document.getElementById('m-custom-container');
    
    let html = '';
    fields.forEach(field => {
        const key = field.toLowerCase().replace(/ /g, '_');
        const val = existingData && existingData[key] ? existingData[key] : '';
        html += `
            <div>
                <label class="block text-[11.5px] font-semibold text-slate mb-1">${field}</label>
                <input type="text" name="measurements[${key}]" value="${val}" class="w-full bg-paper/50 border border-paper-dark rounded-lg px-3 py-2 text-[13px] outline-none focus:border-iris" />
            </div>
        `;
    });
    container.innerHTML = html;
    
    // For edit mode, inject any extra fields not in the template into custom container
    if (existingData) {
        customContainer.innerHTML = '';
        const templateKeys = fields.map(f => f.toLowerCase().replace(/ /g, '_'));
        Object.keys(existingData).forEach(k => {
            if (!templateKeys.includes(k)) {
                addCustomField(k, existingData[k]);
            }
        });
    }
}

function addCustomField(key = '', val = '') {
    const container = document.getElementById('m-custom-container');
    const div = document.createElement('div');
    div.className = 'flex items-center gap-2';
    div.innerHTML = `
        <input type="text" name="custom_keys[]" value="${key}" placeholder="Field name" class="flex-1 bg-paper/50 border border-paper-dark rounded-lg px-3 py-2 text-[13px] outline-none focus:border-iris" />
        <input type="text" name="custom_values[]" value="${val}" placeholder="Value" class="flex-1 bg-paper/50 border border-paper-dark rounded-lg px-3 py-2 text-[13px] outline-none focus:border-iris" />
        <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:bg-rose-50 p-2 rounded-lg shrink-0">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    `;
    container.appendChild(div);
}

function openCompareModal() {
    document.getElementById('compare-modal').classList.remove('hidden');
    renderCompare();
}

function renderCompare() {
    const aId = document.getElementById('compare-a').value;
    const bId = document.getElementById('compare-b').value;
    
    const profA = allProfiles.find(p => p.uuid === aId);
    const profB = allProfiles.find(p => p.uuid === bId);
    
    const contA = document.getElementById('compare-a-fields');
    const contB = document.getElementById('compare-b-fields');
    
    if (!profA) {
        contA.innerHTML = '<div class="text-[13px] text-slate italic p-4 text-center border border-dashed border-paper-dark rounded-xl">Select a profile above to view measurements.</div>';
    } else {
        contA.innerHTML = renderProfileData(profA, profB);
    }
    
    if (!profB) {
        contB.innerHTML = '<div class="text-[13px] text-slate italic p-4 text-center border border-dashed border-paper-dark rounded-xl">Select a profile to compare.</div>';
    } else {
        contB.innerHTML = renderProfileData(profB, profA);
    }
}

function renderProfileData(prof, compareWithProf) {
    if (Object.keys(prof.data).length === 0) return '<div class="text-[13px] text-slate">No data recorded.</div>';
    let html = '';
    
    // Sort keys alphabetically for easier comparison
    const keys = Object.keys(prof.data).sort();
    
    keys.forEach(k => {
        const val = prof.data[k];
        const compareVal = compareWithProf ? compareWithProf.data[k] : null;
        
        let diffClass = '';
        if (compareWithProf && compareVal !== undefined && compareVal !== val) {
            diffClass = 'bg-amber-50 text-amber-800 border-l-2 border-amber-400 pl-2 -ml-2.5 rounded-r';
        }
        
        html += `
            <div class="flex justify-between items-center py-2 border-b border-paper-dark/30 last:border-0 ${diffClass}">
                <span class="text-[13px] text-slate capitalize font-medium">${k.replace(/_/g, ' ')}</span>
                <span class="text-[14px] text-ink font-semibold">${val}</span>
            </div>
        `;
    });
    
    return html;
}
</script>
<script>
// Searchable State / Region select (edit customer modal) — same source as setup & add forms.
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
            if (input.value && currentCountryId() !== null && !CUSTOMER_STATES.some((st) => st.name === input.value && st.country_id === currentCountryId())) {
                input.value = '';
                label.textContent = 'Select state…';
                label.classList.add('text-slate');
            }
            if (!dropdown.classList.contains('hidden')) render(search.value);
        });
    }
    document.addEventListener('click', function (e) {
        const box = document.getElementById('customer-state-select');
        if (box && !box.contains(e.target)) closeDropdown();
    });
})();
</script>
