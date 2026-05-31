<div class="bg-[#F8F8F8] min-h-[calc(100vh-70px)] flex items-center py-16">
<div class="ctr max-w-md text-center">
    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-slate-100 mx-auto">
        <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
    </div>
    <h1 class="mt-6 font-display font-bold text-[#111] text-2xl">Registration is Closed</h1>
    <p class="mt-3 text-[#6B7280]">Registration for this event is no longer available. Contact us if you need assistance.</p>
    <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
        <?php if (! empty($whatsappSupportNumber)): ?>
        <a href="https://wa.me/<?= e($whatsappSupportNumber) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.004 2C6.477 2 2 6.477 2 12.004c0 1.776.463 3.448 1.271 4.9L2.05 21.95l5.153-1.195A9.96 9.96 0 0012.004 22C17.527 22 22 17.527 22 12.004 22 6.477 17.527 2 12.004 2z"/></svg>
            Contact us on WhatsApp
        </a>
        <?php endif; ?>
        <a href="/" class="btn btn-outline">Back to Home</a>
    </div>
</div>
</div>
