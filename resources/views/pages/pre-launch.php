<!-- Pre-launch lead capture page -->
<?php if (! empty($isAdminPreview)): ?>
<div class="bg-[#F59E0B] text-[#0A0A0A] text-center text-sm font-semibold py-2 px-4">
    Admin preview — this page is only public when Sales Status is set to “Pre Launch”.
</div>
<?php endif; ?>
<section class="relative flex min-h-[calc(100vh-70px)] items-center justify-center overflow-hidden bg-[#0A0A0A] py-16">
    <!-- Decorative orbs -->
    <div class="absolute top-1/4 -right-20 h-72 w-72 rounded-full bg-[#22C55E]/10 blur-3xl" aria-hidden="true"></div>
    <div class="absolute bottom-0 left-10 h-64 w-64 rounded-full bg-[#F59E0B]/8 blur-3xl" aria-hidden="true"></div>

    <div class="ctr relative z-10 max-w-lg text-center" x-data="leadCaptureForm()">

        <!-- Success state -->
        <div x-show="submitted" x-cloak>
            <div class="relative mx-auto flex h-24 w-24 items-center justify-center">
                <span class="absolute inset-0 rounded-full bg-[#22C55E]/15 animate-ping" style="animation-duration:2s" aria-hidden="true"></span>
                <span class="relative flex h-20 w-20 items-center justify-center rounded-full bg-[#22C55E]/15">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                </span>
            </div>
            <h2 class="mt-6 font-display font-bold text-white text-2xl">You're on the list!</h2>
            <p class="mt-3 text-white/60">We'll reach you on WhatsApp and email the moment registration opens.</p>
            <?php if (! empty($whatsappSupportNumber)): ?>
            <a href="https://wa.me/<?= e($whatsappSupportNumber) ?>" target="_blank" rel="noopener noreferrer"
               class="mt-6 inline-flex items-center gap-2 rounded-pill bg-[#25D366] text-white font-bold px-6 py-3 hover:bg-[#1da554] transition-colors">
                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.004 2C6.477 2 2 6.477 2 12.004c0 1.776.463 3.448 1.271 4.9L2.05 21.95l5.153-1.195A9.96 9.96 0 0012.004 22C17.527 22 22 17.527 22 12.004 22 6.477 17.527 2 12.004 2z"/></svg>
                Chat with us on WhatsApp
            </a>
            <?php endif; ?>
        </div>

        <!-- Form -->
        <div x-show="!submitted">
            <span class="mlabel mlabel-p">Coming Soon</span>
            <h1 class="mt-5 font-display font-extrabold text-white tracking-tight leading-tight" style="font-size:clamp(2.25rem,6vw,3.5rem)">Registration<br>Opens Soon</h1>
            <p class="mt-4 text-lg text-white/65">Be the first to know and secure your place at Lagos's most energising community rally.</p>

            <div class="mt-8 mx-auto max-w-md card p-7 text-left">
                <form @submit.prevent="submit" novalidate data-analytics="lead-capture-submit">
                    <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl" for="lead-email">Email Address</label>
                            <input type="email" id="lead-email" name="email" x-model="form.email" required autocomplete="email"
                                class="inp" :class="errors.email ? 'err' : ''" placeholder="you@example.com">
                            <p x-show="errors.email" x-cloak class="ferr" x-text="errors.email"></p>
                        </div>
                        <div>
                            <label class="lbl" for="lead-wa">WhatsApp Number</label>
                            <input type="tel" id="lead-wa" name="whatsapp_number" x-model="form.whatsapp_number" required autocomplete="tel"
                                class="inp" :class="errors.whatsapp_number ? 'err' : ''" placeholder="+234 800 000 0000">
                            <p x-show="errors.whatsapp_number" x-cloak class="ferr" x-text="errors.whatsapp_number"></p>
                        </div>
                        <p x-show="serverError" x-cloak class="ferr" x-text="serverError"></p>
                        <button type="submit" :disabled="loading" class="btn btn-primary btn-full btn-lg">
                            <svg x-show="loading" x-cloak class="spin" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M21 12a9 9 0 11-6.219-8.56" stroke-linecap="round"/></svg>
                            <span x-text="loading ? 'Saving...' : 'Notify Me When Registration Opens'"></span>
                        </button>
                    </div>
                </form>
                <p class="mt-4 text-xs text-[#9CA3AF] text-center">
                    By submitting, you agree to our <a href="/privacy-policy" target="_blank" rel="noopener" class="underline hover:text-[#6B7280]">Privacy Policy</a>.
                </p>
            </div>
        </div>
    </div>
</section>

<script>
function leadCaptureForm() {
    return {
        submitted:false, loading:false, serverError:'',
        form:{ email:'', whatsapp_number:'' },
        errors:{ email:'', whatsapp_number:'' },
        validate() {
            this.errors = { email:'', whatsapp_number:'' };
            let ok = true;
            if (!this.form.email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email)) { this.errors.email = 'Enter a valid email address.'; ok = false; }
            if (!this.form.whatsapp_number || this.form.whatsapp_number.trim().length < 7) { this.errors.whatsapp_number = 'Enter a valid WhatsApp number.'; ok = false; }
            return ok;
        },
        async submit() {
            if (!this.validate()) return;
            this.serverError = ''; this.loading = true;
            try {
                const csrf = document.querySelector('input[name="_csrf_token"]')?.value || '';
                const res = await fetch('/pre-launch', { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-Token':csrf}, body: JSON.stringify(this.form) });
                const d = await res.json();
                if (d.success) this.submitted = true; else this.serverError = d.message || 'Something went wrong.';
            } catch(e) { this.serverError = 'Unable to connect. Please try again.'; }
            finally { this.loading = false; }
        }
    };
}
</script>
