<div class="bg-[#F8F8F8] min-h-[calc(100vh-70px)] flex items-center py-16">
<div class="ctr max-w-lg text-center">
    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-amber-100 mx-auto">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
    </div>
    <h1 class="mt-6 font-display font-bold text-[#111] text-2xl">Payment Status Pending</h1>
    <p class="mt-3 text-[#6B7280] leading-relaxed">
        We were unable to confirm your payment right now. Your registration is still saved.
        Please <strong>do not pay again</strong> until you've confirmed the status with our support team.
    </p>
    <?php if (! empty($registrationCode)): ?>
    <div class="mt-6 card p-5 border-l-4 border-l-amber-400" style="background:#FFFBEB">
        <p class="text-sm text-[#92400E]">Contact support with your registration code:</p>
        <p class="mt-1 font-mono font-extrabold text-[#16A34A] tracking-wider" style="font-size:1.5rem"><?= e($registrationCode) ?></p>
    </div>
    <?php endif; ?>
    <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
        <?php if (! empty($whatsappSupportNumber)): ?>
        <a href="https://wa.me/<?= e($whatsappSupportNumber) ?>?text=I%20need%20help%20with%20payment%20for%20<?= e($registrationCode ?? '') ?>"
           target="_blank" rel="noopener noreferrer" class="btn btn-primary">
            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.004 2C6.477 2 2 6.477 2 12.004c0 1.776.463 3.448 1.271 4.9L2.05 21.95l5.153-1.195A9.96 9.96 0 0012.004 22C17.527 22 22 17.527 22 12.004 22 6.477 17.527 2 12.004 2z"/></svg>
            Contact Support
        </a>
        <?php endif; ?>
        <a href="/" class="btn btn-outline">Back to Home</a>
    </div>
</div>
</div>
