<?php
$reg          = $registration ?? [];
$status       = $reg['status'] ?? 'pending_payment';
$failed       = ! empty($_GET['payment_failed']);
$initErr      = isset($_GET['error']) ? trim((string) $_GET['error']) : '';
$payable      = in_array($status, ['pending_payment','payment_processing','failed'], true);
$resumeNotice = $_SESSION['_payment_notice'] ?? null;
unset($_SESSION['_payment_notice']);
?>
<div class="bg-[#F8F8F8] min-h-screen py-12">
<div class="ctr max-w-4xl">

    <div class="text-center mb-8">
        <span class="mlabel mlabel-p">Secure Checkout</span>
        <h1 class="mt-4 font-display font-bold text-[#111] tracking-tight" style="font-size:clamp(1.75rem,4vw,2.5rem)">Complete Your Payment</h1>
        <p class="mt-2 text-[#6B7280]"><?= e($eventName ?? 'Faith & Fitness Rally Lagos') ?></p>
    </div>

    <?php if ($resumeNotice): ?>
    <div class="card mb-6 p-5 border-l-4" style="border-left-color:#22C55E;background:#F0FDF4" role="status">
        <div class="flex items-start gap-2.5">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2" class="flex-shrink-0 mt-0.5" aria-hidden="true"><path d="M3 12a9 9 0 109-9 9.75 9.75 0 00-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
            <p class="text-sm font-semibold text-[#166534]"><?= e($resumeNotice) ?></p>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($failed): ?>
    <div class="card mb-6 p-5 border-l-4 border-l-red-500" style="background:#FEF2F2" role="alert">
        <p class="font-bold text-red-700 font-display">Payment was not completed.</p>
        <p class="mt-1 text-sm text-red-600">Your registration is still saved. Please try again below or contact support.</p>
    </div>
    <?php elseif ($initErr !== ''): ?>
    <div class="card mb-6 p-5 border-l-4 border-l-red-500" style="background:#FEF2F2" role="alert">
        <p class="font-bold text-red-700 font-display">We couldn't start your payment.</p>
        <p class="mt-1 text-sm text-red-600"><?= e($initErr) ?></p>
        <p class="mt-1 text-xs text-red-500">Your registration is saved. Please try again below, or contact support if this persists.</p>
    </div>
    <?php endif; ?>

    <div class="grid gap-6 lg:grid-cols-5">
        <!-- Summary -->
        <div class="lg:col-span-3">
            <div class="card p-6">
                <h2 class="font-bold text-[#111] font-display mb-5">Order Summary</h2>
                <dl class="space-y-3">
                    <div class="flex justify-between py-2 border-b border-dashed border-[#E5E7EB]">
                        <dt class="text-sm text-[#6B7280]">Attendee</dt>
                        <dd class="text-sm font-semibold text-[#111]"><?= e($reg['full_name'] ?? '') ?></dd>
                    </div>
                    <div class="flex justify-between py-2 border-b border-dashed border-[#E5E7EB]">
                        <dt class="text-sm text-[#6B7280]">Email</dt>
                        <dd class="text-sm font-semibold text-[#111]"><?= e($reg['email'] ?? '') ?></dd>
                    </div>
                    <div class="flex justify-between py-2 border-b border-dashed border-[#E5E7EB]">
                        <dt class="text-sm text-[#6B7280]">Package</dt>
                        <dd class="text-sm font-semibold text-[#111]"><?= e($reg['package_name'] ?? '') ?></dd>
                    </div>
                    <div class="flex justify-between py-2 border-b border-dashed border-[#E5E7EB]">
                        <dt class="text-sm text-[#6B7280]">Registration Code</dt>
                        <dd class="text-sm font-mono font-bold text-[#16A34A]"><?= e($reg['registration_code'] ?? '') ?></dd>
                    </div>
                    <div class="flex items-center justify-between pt-3">
                        <dt class="font-bold text-[#111] font-display">Amount Due</dt>
                        <dd class="font-display font-extrabold text-[#16A34A]" style="font-size:2rem">₦<?= e(number_format((float)($reg['amount'] ?? 0))) ?></dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Action -->
        <div class="lg:col-span-2 space-y-4">
            <?php if ($payable): ?>
            <!-- Trust block -->
            <div class="card p-5" style="background:#F9FAFB">
                <ul class="space-y-2.5 text-sm text-[#374151]">
                    <li class="flex items-center gap-2.5">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        Secured by SSL Encryption
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        Powered by <strong class="font-semibold"><?= e(ucfirst($gateway ?? 'Paystack')) ?></strong>
                    </li>
                    <?php if (! empty($contactPhone) || ! empty($contactEmail)): ?>
                    <li class="flex items-center gap-2.5">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 8.63 19.79 19.79 0 01.02 2.18 2 2 0 012 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                        Support: <?= e($contactPhone ?? $contactEmail ?? '') ?>
                    </li>
                    <?php endif; ?>
                    <li class="flex items-start gap-2.5">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2" class="flex-shrink-0 mt-0.5" aria-hidden="true"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
                        <span class="text-xs text-[#6B7280]">Refunds: see our refund &amp; cancellation policy.</span>
                    </li>
                    <li class="flex items-start gap-2.5 border-t border-[#E5E7EB] pt-2.5 mt-0.5">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2" class="flex-shrink-0 mt-0.5" aria-hidden="true"><path d="M12 2l3 7h7l-5.5 4 2 7L12 17l-6.5 4 2-7L2 9h7z"/></svg>
                        <span class="text-xs text-[#6B7280]">Operated by <strong class="text-[#374151]"><?= e(company_name()) ?></strong> · Reg. No. <span class="font-mono"><?= e(company_reg()) ?></span></span>
                    </li>
                </ul>
            </div>

            <?php if ($status === 'payment_processing'): ?>
            <div class="card p-5 text-center" style="background:#EFF6FF">
                <svg class="spin mx-auto" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#1E40AF" stroke-width="2.5" aria-hidden="true"><path d="M21 12a9 9 0 11-6.219-8.56" stroke-linecap="round"/></svg>
                <p class="mt-3 text-sm font-semibold text-[#1E40AF]">Verifying your payment…</p>
                <p class="mt-1 text-xs text-[#6B7280]">Taking too long? You can retry below or contact support.</p>
            </div>
            <?php endif; ?>

            <form method="POST" action="/payment/initialize" x-data="{ loading:false }" @submit="loading=true">
                <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="registration_code" value="<?= e($reg['registration_code'] ?? '') ?>">
                <button type="submit" :disabled="loading" class="btn btn-primary btn-full btn-lg" data-analytics="payment-initialize">
                    <svg x-show="loading" x-cloak class="spin" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M21 12a9 9 0 11-6.219-8.56" stroke-linecap="round"/></svg>
                    <svg x-show="!loading" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    <span x-text="loading ? 'Redirecting...' : '<?= $status === 'failed' ? 'Retry Payment' : 'Proceed to Payment' ?>'"></span>
                </button>
            </form>

            <?php elseif (in_array($status, ['paid','checked_in'], true)): ?>
            <div class="card p-6 text-center border-l-4 border-l-[#22C55E]" style="background:#F0FDF4">
                <p class="font-bold text-[#166534] font-display">Payment received!</p>
                <a href="/registration/success/<?= e($reg['registration_code'] ?? '') ?>" class="btn btn-primary btn-full mt-4">View Confirmation</a>
            </div>
            <?php elseif ($status === 'cancelled'): ?>
            <div class="card p-6 text-center">
                <p class="font-semibold text-[#6B7280]">This registration was cancelled.</p>
            </div>
            <?php endif; ?>

            <!-- WhatsApp support -->
            <?php if (! empty($whatsappSupportNumber)): ?>
            <a href="https://wa.me/<?= e($whatsappSupportNumber) ?>?text=I%20need%20help%20with%20payment%20for%20<?= e($reg['registration_code'] ?? '') ?>"
               target="_blank" rel="noopener noreferrer" data-analytics="whatsapp-support-click"
               class="flex items-center justify-center gap-2 rounded-pill border border-[#25D366]/30 bg-[#25D366]/5 px-5 py-3 text-sm font-semibold text-[#1da554] hover:bg-[#25D366]/10 transition-colors">
                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.004 2C6.477 2 2 6.477 2 12.004c0 1.776.463 3.448 1.271 4.9L2.05 21.95l5.153-1.195A9.96 9.96 0 0012.004 22C17.527 22 22 17.527 22 12.004 22 6.477 17.527 2 12.004 2z"/></svg>
                Need help? Chat with us
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>
