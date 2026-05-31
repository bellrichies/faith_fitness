<?php $reg = $registration ?? []; ?>
<div class="bg-[#F8F8F8] min-h-screen py-12">
<div class="ctr max-w-xl" data-analytics="payment-success">

    <!-- Success hero -->
    <div class="text-center">
        <div class="relative mx-auto flex h-24 w-24 items-center justify-center">
            <span class="absolute inset-0 rounded-full bg-[#22C55E]/15 animate-ping" style="animation-duration:2s" aria-hidden="true"></span>
            <span class="relative flex h-20 w-20 items-center justify-center rounded-full bg-[#22C55E]/15">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
            </span>
        </div>
        <h1 class="mt-6 font-display font-bold text-[#111] tracking-tight" style="font-size:clamp(1.75rem,4vw,2.5rem)">You're In! 🎉</h1>
        <p class="mt-2 text-[#6B7280]">Welcome to Faith &amp; Fitness Rally Lagos, <?= e($reg['full_name'] ?? 'Attendee') ?>. See you there!</p>
    </div>

    <!-- Registration code (tap to copy) -->
    <div class="mt-8 rounded-2xl border-2 border-[#22C55E] bg-[#F0FDF4] p-6 text-center" x-data="{ copied:false }">
        <p class="text-xs font-bold uppercase tracking-widest text-[#16A34A]">Your Registration Code</p>
        <button type="button"
            @click="navigator.clipboard?.writeText('<?= e($reg['registration_code'] ?? '') ?>').then(()=>{copied=true;setTimeout(()=>copied=false,2000)})"
            class="mt-2 inline-flex items-center gap-2 font-mono font-extrabold text-[#16A34A] tracking-widest hover:opacity-70 transition-opacity"
            style="font-size:1.75rem"
            :aria-label="copied ? 'Copied' : 'Tap to copy registration code'">
            <?= e($reg['registration_code'] ?? '') ?>
            <svg x-show="!copied" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
            <svg x-show="copied" x-cloak width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
        </button>
        <p class="mt-1 text-xs text-[#6B7280]"><span x-show="!copied">Tap to copy</span><span x-show="copied" x-cloak class="font-semibold text-[#16A34A]">Copied!</span> · Bring this to check-in</p>
    </div>

    <!-- Details card -->
    <div class="card mt-6 p-6">
        <h2 class="font-bold text-[#111] font-display mb-4">Booking Details</h2>
        <dl class="grid grid-cols-2 gap-4">
            <?php
            $details = [
                'Package'     => $reg['package_name'] ?? '',
                'Amount Paid' => '₦'.number_format((float)($reg['amount'] ?? 0)).' NGN',
                'Event Date'  => $eventDate ?? 'TBA',
                'Start Time'  => $eventTime ?? 'TBA',
                'Venue'       => $eventVenue ?? 'TBA',
                'Status'      => ($isPaid ?? false) ? 'Confirmed' : 'Pending Payment',
            ];
            if (! empty($transactionReference)) {
                $details['Transaction Ref'] = $transactionReference;
            }
            if (! empty($paymentDate)) {
                $details['Paid On'] = $paymentDate;
            }
            foreach ($details as $label => $val):
            ?>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-[#9CA3AF]"><?= e($label) ?></dt>
                <dd class="mt-0.5 text-sm font-semibold <?= $label==='Status' ? 'text-[#16A34A]' : 'text-[#111]' ?>"><?= e($val) ?></dd>
            </div>
            <?php endforeach; ?>
        </dl>
    </div>

    <!-- Email notice -->
    <div class="mt-4 flex items-center gap-2 rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-700">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="flex-shrink-0" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        A confirmation email has been sent to <strong><?= e($reg['email'] ?? '') ?></strong>.
    </div>

    <!-- WhatsApp community (paid only) -->
    <?php if ($showWhatsAppCommunity ?? false): ?>
    <div class="mt-6 rounded-2xl bg-[#25D366] p-6 text-center text-white" style="box-shadow:0 8px 30px rgba(37,211,102,0.25)">
        <svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24" class="mx-auto" aria-hidden="true"><path d="M12.004 2C6.477 2 2 6.477 2 12.004c0 1.776.463 3.448 1.271 4.9L2.05 21.95l5.153-1.195A9.96 9.96 0 0012.004 22C17.527 22 22 17.527 22 12.004 22 6.477 17.527 2 12.004 2z"/></svg>
        <h3 class="mt-3 font-bold text-lg font-display">Join the Attendee Community</h3>
        <p class="mt-1 text-sm text-white/90">Get event updates, preparation tips, and connect with other attendees.</p>
        <a href="<?= e($whatsappGroupUrl ?? '') ?>" target="_blank" rel="noopener noreferrer" data-analytics="whatsapp-community-click"
           class="mt-5 inline-flex items-center justify-center gap-2 rounded-pill bg-white text-[#1da554] font-bold px-7 py-3 hover:bg-white/90 transition-colors">
            Join WhatsApp Group
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
    </div>
    <?php endif; ?>

    <!-- Support -->
    <?php if (! empty($whatsappSupportNumber)): ?>
    <div class="mt-6 text-center">
        <a href="https://wa.me/<?= e($whatsappSupportNumber) ?>?text=Hi%2C%20my%20code%20is%20<?= e($reg['registration_code'] ?? '') ?>"
           target="_blank" rel="noopener noreferrer" data-analytics="whatsapp-support-click"
           class="inline-flex items-center gap-2 text-sm font-semibold text-[#1da554] hover:underline">
            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.004 2C6.477 2 2 6.477 2 12.004c0 1.776.463 3.448 1.271 4.9L2.05 21.95l5.153-1.195A9.96 9.96 0 0012.004 22C17.527 22 22 17.527 22 12.004 22 6.477 17.527 2 12.004 2z"/></svg>
            Questions? Chat with us on WhatsApp
        </a>
    </div>
    <?php endif; ?>

    <div class="mt-8 text-center">
        <a href="/" class="text-sm font-semibold text-[#16A34A] hover:underline">← Back to Home</a>
    </div>
</div>
</div>
