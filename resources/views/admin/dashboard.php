<?php $role = $adminRole ?? 'checkin_staff'; ?>

<!-- ── Analytics widgets ─────────────────────────────────────── -->
<div class="grid gap-4 sm:grid-cols-3 mb-6">
    <?php
    $widgets = [
        ['label'=>'Conversion Rate',     'val'=>number_format((float)($conversionRate ?? 0),1).'%',     'sub'=>'Paid / total registrations', 'accent'=>'#22C55E'],
        ['label'=>'Payment Success Rate','val'=>number_format((float)($paymentSuccessRate ?? 0),1).'%', 'sub'=>'Successful / total attempts',  'accent'=>'#3B82F6'],
        ['label'=>'Abandoned',           'val'=>number_format((int)($abandonedCount ?? 0)),               'sub'=>'Unpaid > 24 hours',          'accent'=>(($abandonedCount ?? 0)>0?'#F59E0B':'#9CA3AF'), 'link'=>(($abandonedCount ?? 0)>0?'/admin/registrations?status=pending_payment':null)],
    ];
    foreach ($widgets as $w):
    ?>
    <div class="a-card p-5 relative overflow-hidden">
        <div class="absolute left-0 top-0 bottom-0 w-1" style="background:<?= $w['accent'] ?>"></div>
        <p class="text-xs font-semibold uppercase tracking-wider text-[#9CA3AF]"><?= e($w['label']) ?></p>
        <p class="mt-2 font-display font-extrabold text-[#111]" style="font-size:2rem;color:<?= $w['accent'] ?>"><?= e($w['val']) ?></p>
        <div class="flex items-center justify-between mt-1">
            <p class="text-xs text-[#9CA3AF]"><?= e($w['sub']) ?></p>
            <?php if (! empty($w['link'])): ?>
            <a href="<?= e($w['link']) ?>" class="text-xs font-semibold text-[#16A34A] hover:underline">View →</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- ── Metric cards ──────────────────────────────────────────── -->
<div class="grid grid-cols-2 gap-4 lg:grid-cols-4 mb-6">
    <?php
    $cards = [
        ['Total Registrations', number_format((int)($totalRegs ?? 0)),       '#1F2937'],
        ['Paid Registrations',  number_format((int)($paidRegs ?? 0)),        '#16A34A'],
        ['Pending Payments',    number_format((int)($pendingRegs ?? 0)),     '#D97706'],
        ['Failed Payments',     number_format((int)($failedPayments ?? 0)),  '#DC2626'],
        ['Total Revenue',       '₦'.number_format((float)($totalRevenue ?? 0)), '#16A34A'],
        ['Sponsor Enquiries',   number_format((int)($sponsorCount ?? 0)),    '#2563EB'],
        ['Check-ins',           number_format((int)($checkinCount ?? 0)),    '#0F766E'],
        ['Failed Emails',       number_format((int)($failedEmails ?? 0)),    (($failedEmails ?? 0)>0?'#DC2626':'#9CA3AF')],
    ];
    foreach ($cards as [$label,$val,$color]):
    ?>
    <div class="a-card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#9CA3AF]"><?= e($label) ?></p>
        <p class="mt-2 font-display font-extrabold" style="font-size:1.5rem;color:<?= $color ?>"><?= e($val) ?></p>
    </div>
    <?php endforeach; ?>
</div>

<!-- ── Package split ─────────────────────────────────────────── -->
<?php if (! empty($regByPackage)): ?>
<div class="flex flex-wrap gap-3 mb-6">
    <?php foreach ($regByPackage as $pkg): ?>
    <div class="a-card px-4 py-2.5 text-sm">
        <span class="text-[#6B7280]"><?= e($pkg['package_name']) ?>:</span>
        <span class="ml-1 font-bold text-[#16A34A]"><?= e(number_format((int)$pkg['cnt'])) ?> paid</span>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- ── Payment health alert ──────────────────────────────────── -->
<?php if (($recentFailed ?? 0) > 5 || ($stalePending ?? 0) > 10): ?>
<div class="a-card p-5 mb-6 border-l-4 border-l-red-500" style="background:#FEF2F2">
    <p class="font-bold text-red-700 font-display flex items-center gap-2">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        Payment Health Alert
    </p>
    <ul class="mt-2 space-y-1 text-sm text-red-600">
        <?php if (($recentFailed ?? 0) > 5): ?><li><?= e((string)$recentFailed) ?> payments failed in the last 24 hours.</li><?php endif; ?>
        <?php if (($stalePending ?? 0) > 10): ?><li><?= e((string)$stalePending) ?> registrations stuck pending &gt; 2 hours.</li><?php endif; ?>
    </ul>
</div>
<?php endif; ?>

<div class="grid gap-6 lg:grid-cols-2">
    <!-- Registrations over time -->
    <?php if (! empty($regsOverTime)): ?>
    <div class="a-card p-6">
        <h2 class="font-bold text-[#111] font-display mb-4">Registrations · Last 30 Days</h2>
        <div class="flex h-24 items-end gap-1">
            <?php $maxCount = max(array_column($regsOverTime,'count') ?: [1]);
            foreach ($regsOverTime as $day): $h = max(4, round(($day['count']/$maxCount)*100)); ?>
            <div title="<?= e($day['date']) ?>: <?= e((string)$day['count']) ?>" class="flex-1 rounded-t bg-[#22C55E]/80 hover:bg-[#22C55E] transition-colors" style="height:<?= e((string)$h) ?>%"></div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Launch readiness -->
    <?php if (in_array($role,['super_admin','event_manager'],true) && ! empty($readiness)):
        $done = count(array_filter($readiness, fn($r)=>$r['pass'])); $total = count($readiness);
    ?>
    <div class="a-card p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-[#111] font-display">Launch Readiness</h2>
            <span class="badge <?= $done===$total?'b-green':'b-amber' ?>"><?= e("$done/$total") ?> ready</span>
        </div>
        <div class="grid gap-1.5 sm:grid-cols-2">
            <?php foreach ($readiness as $item): ?>
            <div class="flex items-center gap-2 text-sm">
                <?php if ($item['pass']): ?>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2.5" class="flex-shrink-0" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                <span class="text-[#374151]"><?= e($item['label']) ?></span>
                <?php else: ?>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2.5" class="flex-shrink-0" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                <span class="text-[#9CA3AF]"><?= e($item['label']) ?></span>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- ── Quick actions ─────────────────────────────────────────── -->
<div class="flex flex-wrap gap-3 mt-6">
    <a href="/admin/registrations" class="a-btn a-btn-o">All Registrations</a>
    <a href="/admin/export/registrations.csv" class="a-btn a-btn-o">↓ Export CSV</a>
    <?php if (in_array($role,['super_admin','event_manager'],true)): ?>
    <a href="/admin/sponsors" class="a-btn a-btn-o">Sponsor Enquiries</a>
    <a href="/admin/settings" class="a-btn a-btn-o">Event Settings</a>
    <?php endif; ?>
</div>
