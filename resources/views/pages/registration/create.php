<?php
$oldData    = $old ?? [];
$formErrors = $errors ?? [];

function oldVal(array $old, string $key, string $default = ''): string { return e($old[$key] ?? $default); }
function hasErr(array $errors, string $field): bool { return ! empty($errors[$field]); }
function errMsg(array $errors, string $field): string { return e(implode(' ', (array) ($errors[$field] ?? []))); }
function inpCls(array $errors, string $field): string { return 'inp' . (hasErr($errors, $field) ? ' err' : ''); }
?>

<div class="bg-[#F8F8F8] min-h-screen py-12">
<div class="ctr max-w-2xl" x-data="regForm()" data-analytics="registration-form-start">

    <!-- Heading -->
    <div class="text-center mb-8">
        <span class="mlabel mlabel-p">Registration</span>
        <h1 class="mt-4 font-display font-bold text-[#111] tracking-tight" style="font-size:clamp(1.75rem,4vw,2.5rem)">Register for the Rally</h1>
        <?php if (! empty($eventDate) || ! empty($eventVenue)): ?>
        <div class="mt-4 flex flex-wrap gap-2 justify-center">
            <?php if (! empty($eventDate)): ?>
            <span class="inline-flex items-center gap-1.5 rounded-pill bg-white border border-[#E5E7EB] px-3 py-1.5 text-sm text-[#374151]">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <?= e($eventDate) ?>
            </span>
            <?php endif; ?>
            <?php if (! empty($eventVenue)): ?>
            <span class="inline-flex items-center gap-1.5 rounded-pill bg-white border border-[#E5E7EB] px-3 py-1.5 text-sm text-[#374151]">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <?= e($eventVenue) ?>
            </span>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- "Already registered" notice from server (blocked: applicant already paid) -->
    <?php if (! empty($_SESSION['_register_notice'])): ?>
    <div class="card mb-6 p-5 border-l-4" style="border-left-color:#F59E0B;background:#FFFBEB" role="alert">
        <div class="flex items-start gap-3">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" class="flex-shrink-0 mt-0.5" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            <div>
                <p class="font-bold text-[#92400E] font-display">You're Already Registered</p>
                <p class="mt-1 text-sm text-[#92400E]/90"><?= e($_SESSION['_register_notice']['message'] ?? '') ?></p>
                <?php if (! empty($whatsappSupportNumber)): ?>
                <a href="https://wa.me/<?= e($whatsappSupportNumber) ?>?text=I%20need%20help%20recovering%20my%20Faith%20%26%20Fitness%20Rally%20registration"
                   target="_blank" rel="noopener noreferrer"
                   class="mt-3 inline-flex items-center gap-2 rounded-pill bg-[#25D366] text-white text-xs font-bold px-4 py-2 hover:bg-[#1da554] transition-colors">
                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.004 2C6.477 2 2 6.477 2 12.004c0 1.776.463 3.448 1.271 4.9L2.05 21.95l5.153-1.195A9.96 9.96 0 0012.004 22C17.527 22 22 17.527 22 12.004 22 6.477 17.527 2 12.004 2z"/></svg>
                    Contact Support
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['_register_notice']); ?>
    <?php endif; ?>

    <!-- Error summary -->
    <?php if (! empty($formErrors)): ?>
    <div class="card mb-6 p-5 border-l-4 border-l-red-500" style="background:#FEF2F2" role="alert">
        <p class="font-bold text-red-700 font-display">Please correct the following:</p>
        <ul class="mt-2 list-disc pl-5 text-sm text-red-600 space-y-1">
            <?php foreach ($formErrors as $msgs): ?><?php foreach ((array) $msgs as $msg): ?>
            <li><?= e($msg) ?></li>
            <?php endforeach; endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <form method="POST" action="/register" class="space-y-6" novalidate data-analytics="registration-submit"
          @submit="submitting = true"
          :class="shake ? 'animate-[shake_0.4s]' : ''">
        <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">

        <!-- Section 1: Your Details -->
        <section class="card p-6">
            <h2 class="font-bold text-[#111] font-display mb-5 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#22C55E] text-black text-xs font-bold">1</span>
                Your Details
            </h2>
            <div class="space-y-4">
                <div>
                    <label class="lbl" for="full_name">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" id="full_name" name="full_name" value="<?= oldVal($oldData,'full_name') ?>" autocomplete="name" required class="<?= inpCls($formErrors,'full_name') ?>" placeholder="Your full name">
                    <?php if (hasErr($formErrors,'full_name')): ?><p class="ferr"><?= errMsg($formErrors,'full_name') ?></p><?php endif; ?>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="lbl" for="email">Email Address <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" value="<?= oldVal($oldData,'email') ?>" autocomplete="email" required @blur="checkDup('email',$event.target.value)" class="<?= inpCls($formErrors,'email') ?>" placeholder="you@example.com">
                        <?php if (hasErr($formErrors,'email')): ?><p class="ferr"><?= errMsg($formErrors,'email') ?></p><?php endif; ?>
                    </div>
                    <div>
                        <label class="lbl" for="phone">Phone Number <span class="text-red-500">*</span></label>
                        <input type="tel" id="phone" name="phone" value="<?= oldVal($oldData,'phone') ?>" autocomplete="tel" required @blur="checkDup('phone',$event.target.value)" class="<?= inpCls($formErrors,'phone') ?>" placeholder="+234 800 0000 000">
                        <?php if (hasErr($formErrors,'phone')): ?><p class="ferr"><?= errMsg($formErrors,'phone') ?></p><?php endif; ?>
                    </div>
                </div>

                <!-- Live recovery hint (resumable: unpaid registration exists) -->
                <div x-show="recovery === 'resumable'" x-cloak class="rounded-md border p-4" style="border-color:#93C5FD;background:#EFF6FF" role="status">
                    <div class="flex items-start gap-2.5">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2" class="flex-shrink-0 mt-0.5" aria-hidden="true"><path d="M3 12a9 9 0 109-9 9.75 9.75 0 00-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                        <div>
                            <p class="text-sm font-semibold text-[#1E40AF]">You already started a registration with this <span x-text="matched"></span>.</p>
                            <p class="mt-0.5 text-xs text-[#1E40AF]/80">No problem — just complete the form and submit, and we'll restore your existing registration so you can finish payment.</p>
                        </div>
                    </div>
                </div>

                <!-- Live block notice (blocked: already paid) -->
                <div x-show="recovery === 'blocked'" x-cloak class="rounded-md border p-4" style="border-color:#FCD34D;background:#FFFBEB" role="alert">
                    <div class="flex items-start gap-2.5">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" class="flex-shrink-0 mt-0.5" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        <div>
                            <p class="text-sm font-semibold text-[#92400E]">You're already registered with this <span x-text="matched"></span>.</p>
                            <p class="mt-0.5 text-xs text-[#92400E]/80">Your payment is already confirmed. Check your inbox for your registration code, or contact support if you need help.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 2: Select Pass -->
        <section class="card p-6">
            <h2 class="font-bold text-[#111] font-display mb-5 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#22C55E] text-black text-xs font-bold">2</span>
                Select Your Pass <span class="text-red-500">*</span>
            </h2>
            <?php if (hasErr($formErrors,'ticket_package_id')): ?><p class="ferr mb-3"><?= errMsg($formErrors,'ticket_package_id') ?></p><?php endif; ?>
            <div class="space-y-3" x-data="{ sel: '<?= oldVal($oldData,'ticket_package_id') ?>' }">
                <?php foreach (($packages ?? []) as $pkg):
                    $bs = is_string($pkg['benefits'] ?? null) ? json_decode($pkg['benefits'], true) : ($pkg['benefits'] ?? []);
                    $bs = is_array($bs) ? array_slice($bs, 0, 3) : [];
                    $preselect = ($selectedPackage ?? '') === $pkg['slug'];
                ?>
                <label class="block relative cursor-pointer rounded-xl border-2 p-5 transition-all"
                    :class="sel === '<?= e((string)$pkg['id']) ?>' ? 'border-[#22C55E] bg-[#22C55E]/5' : 'border-[#E5E7EB] hover:border-[#22C55E]/40'"
                    <?= ! $pkg['is_active'] ? 'style="opacity:.5;cursor:not-allowed"' : '' ?>>
                    <input type="radio" name="ticket_package_id" value="<?= e((string)$pkg['id']) ?>" x-model="sel"
                        <?= $preselect ? 'checked' : '' ?> <?= ! $pkg['is_active'] ? 'disabled' : '' ?> class="sr-only">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-[#111] font-display"><?= e($pkg['name']) ?></span>
                                <?php if ($pkg['slug'] === 'premium-pass' && $pkg['is_active']): ?>
                                <span class="badge b-green">Popular</span>
                                <?php elseif (! $pkg['is_active']): ?>
                                <span class="badge b-grey">Sold Out</span>
                                <?php endif; ?>
                            </div>
                            <ul class="mt-2 space-y-1">
                                <?php foreach ($bs as $b): ?>
                                <li class="flex items-center gap-1.5 text-xs text-[#6B7280]">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="3" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                                    <?= e($b) ?>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <span class="font-display font-extrabold text-[#22C55E] text-xl">₦<?= e(number_format((float)$pkg['price'])) ?></span>
                        </div>
                    </div>
                    <!-- selected check -->
                    <span x-show="sel === '<?= e((string)$pkg['id']) ?>'" x-cloak class="absolute top-4 right-4 flex h-5 w-5 items-center justify-center rounded-full bg-[#22C55E] text-white">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                    </span>
                </label>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Section 3: Safety & Consent -->
        <section class="card p-6" x-data="{ expanded: false }">
            <button type="button" @click="expanded=!expanded" class="w-full flex items-center justify-between">
                <h2 class="font-bold text-[#111] font-display flex items-center gap-2">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#22C55E] text-black text-xs font-bold">3</span>
                    Safety &amp; Health <span class="text-xs font-normal text-[#9CA3AF]">(optional)</span>
                </h2>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6B7280" stroke-width="2" :class="expanded ? 'rotate-180' : ''" class="transition-transform" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div x-show="expanded" x-collapse x-cloak class="mt-5 space-y-4">
                <div class="grid sm:grid-cols-3 gap-4">
                    <div>
                        <label class="lbl" for="gender">Gender</label>
                        <select id="gender" name="gender" class="sel">
                            <option value="">Prefer not to say</option>
                            <?php foreach (['male'=>'Male','female'=>'Female','other'=>'Other'] as $v=>$l): ?>
                            <option value="<?= e($v) ?>" <?= oldVal($oldData,'gender')===$v?'selected':'' ?>><?= e($l) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="lbl" for="age_range">Age Range</label>
                        <select id="age_range" name="age_range" class="sel">
                            <option value="">Select</option>
                            <?php foreach (['Under 18','18–24','25–34','35–44','45–54','55+'] as $r): ?>
                            <option value="<?= e($r) ?>" <?= oldVal($oldData,'age_range')===$r?'selected':'' ?>><?= e($r) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="lbl" for="fitness_level">Fitness Level</label>
                        <select id="fitness_level" name="fitness_level" class="sel">
                            <option value="">Select</option>
                            <?php foreach (['beginner'=>'Beginner','intermediate'=>'Intermediate','advanced'=>'Advanced'] as $v=>$l): ?>
                            <option value="<?= e($v) ?>" <?= oldVal($oldData,'fitness_level')===$v?'selected':'' ?>><?= e($l) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="lbl" for="emergency_contact">Emergency Contact</label>
                    <input type="text" id="emergency_contact" name="emergency_contact" value="<?= oldVal($oldData,'emergency_contact') ?>" class="inp" placeholder="Name & phone number">
                </div>
                <div>
                    <label class="lbl" for="medical_note">Medical Notes</label>
                    <textarea id="medical_note" name="medical_note" rows="2" class="txa" placeholder="Any conditions relevant to physical activity"><?= oldVal($oldData,'medical_note') ?></textarea>
                </div>
            </div>
        </section>

        <!-- Section 4: Agreements -->
        <section class="card p-6">
            <h2 class="font-bold text-[#111] font-display mb-5 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#22C55E] text-black text-xs font-bold">4</span>
                Agreements
            </h2>
            <div class="space-y-3">
                <label class="flex items-start gap-3 cursor-pointer rounded-xl border border-[#E5E7EB] p-4 hover:bg-[#F8F8F8] transition-colors">
                    <input type="checkbox" name="waiver_accepted" value="1" <?= ! empty($oldData['waiver_accepted'])?'checked':'' ?> required class="mt-0.5 h-5 w-5 rounded accent-[#22C55E]">
                    <span class="text-sm text-[#374151]">I understand this event involves physical activity and I participate at my own risk. I agree to follow all safety instructions. <span class="text-red-500">*</span></span>
                </label>
                <?php if (hasErr($formErrors,'waiver_accepted')): ?><p class="ferr"><?= errMsg($formErrors,'waiver_accepted') ?></p><?php endif; ?>
                <label class="flex items-start gap-3 cursor-pointer rounded-xl border border-[#E5E7EB] p-4 hover:bg-[#F8F8F8] transition-colors">
                    <input type="checkbox" name="communication_consent" value="1" <?= ! empty($oldData['communication_consent'])?'checked':'' ?> class="mt-0.5 h-5 w-5 rounded accent-[#22C55E]">
                    <span class="text-sm text-[#374151]">I consent to receiving event-related communications via email or WhatsApp. <span class="text-xs text-[#9CA3AF]">(optional)</span></span>
                </label>
                <label class="flex items-start gap-3 cursor-pointer rounded-xl border-2 p-4 transition-colors" style="border-color:rgba(34,197,94,0.25);background:rgba(34,197,94,0.04)">
                    <input type="checkbox" name="privacy_consent" value="1" <?= ! empty($oldData['privacy_consent'])?'checked':'' ?> required class="mt-0.5 h-5 w-5 rounded accent-[#22C55E]">
                    <span class="text-sm text-[#374151]">I have read and agree to the <a href="/privacy-policy" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#16A34A] underline">Privacy Policy</a> and consent to my data being processed for event registration. <span class="text-red-500">*</span></span>
                </label>
                <?php if (hasErr($formErrors,'privacy_consent')): ?><p class="ferr"><?= errMsg($formErrors,'privacy_consent') ?></p><?php endif; ?>
            </div>
        </section>

        <!-- Submit -->
        <div>
            <button type="submit" :disabled="submitting" class="btn btn-primary btn-full btn-lg">
                <svg x-show="submitting" x-cloak class="spin" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M21 12a9 9 0 11-6.219-8.56" stroke-linecap="round"/></svg>
                <span x-text="submitting ? 'Processing...' : 'Complete Registration'"></span>
                <svg x-show="!submitting" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
            <p class="mt-3 text-center text-xs text-[#9CA3AF]">You'll be redirected to our secure payment gateway.</p>
        </div>
    </form>
</div>
</div>

<style>
@keyframes shake { 0%,100%{transform:translateX(0)} 25%{transform:translateX(-8px)} 75%{transform:translateX(8px)} }
</style>

<script>
function regForm() {
    return {
        recovery: 'none',   // none | resumable | blocked
        matched: 'email',   // which field matched the existing record
        submitting: false,
        shake: false,
        ckEmail: '', ckPhone: '',
        async checkDup(type, val) {
            val = (val || '').trim();
            if (val.length < 3) return;
            if (type==='email' && val===this.ckEmail) return;
            if (type==='phone' && val===this.ckPhone) return;
            if (type==='email') this.ckEmail = val; else this.ckPhone = val;
            try {
                const res = await fetch('/register/check-duplicate', {
                    method:'POST', headers:{'Content-Type':'application/json'},
                    body: JSON.stringify({ [type]: val })
                });
                const d = await res.json();
                if (d.exists) {
                    this.recovery = d.outcome;            // resumable | blocked
                    this.matched  = d.matched || type;    // email | phone
                } else {
                    // Clear only if neither field currently flags a match.
                    this.recovery = 'none';
                }
            } catch(e) {}
        }
    };
}
</script>
