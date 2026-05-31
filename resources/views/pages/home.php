<?php
// Resolve packages
$regularPass = null; $premiumPass = null;
foreach (($ticketPackages ?? []) as $pkg) {
    if ($pkg['slug'] === 'regular-pass') $regularPass = $pkg;
    if ($pkg['slug'] === 'premium-pass') $premiumPass = $pkg;
}
$isPreLaunch = ($salesStatus ?? 'open') === 'pre_launch';

function pkgBenefits($pkg, array $fallback): array {
    if (! $pkg) return $fallback;
    $b = is_string($pkg['benefits'] ?? null) ? json_decode($pkg['benefits'], true) : ($pkg['benefits'] ?? null);
    return (is_array($b) && $b) ? $b : $fallback;
}
$regularBenefits = pkgBenefits($regularPass, ['Access to all fitness sessions','Networking break included','Inspirational session access','Games & activities','Group photo participation']);
$premiumBenefits = pkgBenefits($premiumPass, ['All Regular Pass benefits','Priority seating & registration','Premium event kit','VIP networking session','Exclusive community access']);
?>

<!-- ══ HERO ══════════════════════════════════════════════════════ -->
<section class="relative min-h-[90vh] lg:min-h-screen flex items-center overflow-hidden bg-[#0A0A0A]">
    <!-- Background image + gradient -->
    <div class="absolute inset-0" aria-hidden="true">
        <img src="<?= e(asset('assets/faith-fitness-hero.png')) ?>" alt="" class="h-full w-full object-cover opacity-55" fetchpriority="high">
        <div class="absolute inset-0" style="background:linear-gradient(135deg,rgba(10,10,10,0.92) 0%,rgba(10,10,10,0.55) 55%,rgba(10,10,10,0.75) 100%)"></div>
        <div class="absolute inset-0" style="background:radial-gradient(circle at 80% 20%,rgba(34,197,94,0.12),transparent 45%)"></div>
    </div>

    <!-- Decorative blurred orbs -->
    <div class="absolute top-1/4 -right-20 h-72 w-72 rounded-full bg-[#22C55E]/10 blur-3xl" aria-hidden="true"></div>
    <div class="absolute bottom-0 left-10 h-64 w-64 rounded-full bg-[#F59E0B]/8 blur-3xl" aria-hidden="true"></div>

    <div class="ctr relative z-10 py-20">
        <div class="max-w-3xl text-center lg:text-left mx-auto lg:mx-0">
            <span class="mlabel mlabel-p fade-up">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3" fill="currentColor"/></svg>
                Lagos &middot; 2026
            </span>

            <h1 class="fade-up d1 mt-6 font-display font-extrabold text-white leading-[0.95] tracking-tight"
                style="font-size:clamp(2.75rem,8vw,5rem)">
                Faith.<br>
                Fitness.<br>
                <span class="tg">Community.</span>
            </h1>

            <p class="fade-up d2 mt-6 text-lg sm:text-xl text-white/75 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                Strengthen your body. Renew your spirit. Connect with purpose at Lagos's most energising community rally.
            </p>

            <!-- Event info strip -->
            <div class="fade-up d2 mt-8 flex flex-wrap gap-3 justify-center lg:justify-start">
                <?php
                $infoItems = [
                    ['icon' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>', 'val' => $eventDate ?? 'Date TBA'],
                    ['icon' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>', 'val' => $eventTime ?? 'Time TBA'],
                    ['icon' => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/>', 'val' => $eventVenue ?? 'Venue TBA'],
                ];
                foreach ($infoItems as $item):
                ?>
                <div class="flex items-center gap-2 rounded-pill bg-white/8 backdrop-blur border border-white/12 px-4 py-2 text-sm text-white/85">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $item['icon'] ?></svg>
                    <span class="font-medium"><?= e($item['val']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- CTAs -->
            <div class="fade-up d3 mt-10 flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                <a href="/register" class="btn btn-primary btn-lg pulse" data-analytics="register-cta-click">
                    Register Now
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="#sponsor" class="btn btn-outline-white btn-lg" data-analytics="sponsor-cta-click">
                    Become a Sponsor
                </a>
            </div>

            <!-- Hero trust signal -->
            <div class="fade-up d3 mt-7 flex flex-wrap items-center gap-x-5 gap-y-2 justify-center lg:justify-start text-xs text-white/55">
                <span class="inline-flex items-center gap-1.5">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 12l2 2 4-4"/><path d="M21 12c0 5-3.5 7.5-8.5 9.5C7.5 19.5 4 17 4 12V6l8-3 8 3z"/></svg>
                    Organised by <span class="font-semibold text-white/80"><?= e(company_name()) ?></span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                    Secure Paystack payments
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2l3 7h7l-5.5 4 2 7L12 17l-6.5 4 2-7L2 9h7z"/></svg>
                    Registered Business <span class="font-mono text-white/75">RC <?= e(company_reg()) ?></span>
                </span>
            </div>
        </div>
    </div>

    <!-- Scroll cue -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 text-white/30" aria-hidden="true">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="animate-bounce"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
    </div>
</section>

<!-- ══ WHAT TO EXPECT ════════════════════════════════════════════ -->
<section id="about" class="scroll-target sec bg-white">
    <div class="ctr">
        <div class="text-center max-w-2xl mx-auto fade-up">
            <span class="mlabel mlabel-p">What To Expect</span>
            <h2 class="mt-4 font-display font-bold text-[#111] tracking-tight" style="font-size:clamp(1.875rem,4vw,2.75rem)">A Day That Transforms</h2>
            <p class="mt-4 text-lg text-[#6B7280] leading-relaxed">The perfect blend of physical wellness, spiritual renewal, and authentic community connection.</p>
        </div>

        <div class="mt-14 grid gap-6 md:grid-cols-3">
            <?php
            $expectCards = [
                ['icon'=>'<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>', 'color'=>'#22C55E', 'bg'=>'rgba(34,197,94,0.1)', 'title'=>'Fitness & Movement', 'body'=>'Group fitness sessions, dynamic warm-ups, and high-energy workouts led by expert trainers for all levels.'],
                ['icon'=>'<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>', 'color'=>'#F59E0B', 'bg'=>'rgba(245,158,11,0.1)', 'title'=>'Faith & Inspiration', 'body'=>'Powerful messages, spiritual encouragement, and a community grounded in faith and purpose.'],
                ['icon'=>'<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>', 'color'=>'#22C55E', 'bg'=>'rgba(34,197,94,0.1)', 'title'=>'Networking & Community', 'body'=>'Connect with like-minded Lagos professionals, wellness advocates, and community leaders.'],
            ];
            foreach ($expectCards as $i => $card):
            ?>
            <article class="card p-8 fade-up d<?= $i + 1 ?> hover:shadow-lg hover:-translate-y-1 transition-all duration-200">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl" style="background:<?= $card['bg'] ?>">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="<?= $card['color'] ?>" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $card['icon'] ?></svg>
                </div>
                <h3 class="mt-5 text-xl font-bold text-[#111] font-display"><?= e($card['title']) ?></h3>
                <p class="mt-3 text-[#6B7280] leading-relaxed"><?= e($card['body']) ?></p>
            </article>
            <?php endforeach; ?>
        </div>

        <!-- Operated-by credibility band -->
        <div class="mt-14 fade-up">
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 sm:p-8 shadow-sm">
                <div class="flex flex-col sm:flex-row items-center gap-6 sm:gap-8">
                    <div class="flex items-center gap-4">
                        <span class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-2xl bg-[#0A0A0A]" aria-hidden="true">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3 7h7l-5.5 4 2 7L12 17l-6.5 4 2-7L2 9h7z"/></svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-[#22C55E]">Brought to you by</p>
                            <p class="text-lg font-bold text-[#111] font-display"><?= e(company_name()) ?></p>
                            <p class="text-sm text-[#6B7280]">Registered Business No. <span class="font-mono font-semibold text-[#374151]"><?= e(company_reg()) ?></span></p>
                        </div>
                    </div>
                    <div class="hidden sm:block h-14 w-px bg-[#E5E7EB]"></div>
                    <p class="flex-1 text-sm leading-relaxed text-[#6B7280] text-center sm:text-left">
                        This event is organised and operated by <strong class="text-[#374151]"><?= e(company_name()) ?></strong>, a registered fitness and wellness organisation.
                        Your registration and payment are handled securely and backed by a legitimate business entity.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══ MEDIA (conditional) ═══════════════════════════════════════ -->
<?php if (! empty($mediaItems)): ?>
<section id="media" class="scroll-target sec bg-[#0A0A0A] text-white" x-data="{ filter: 'all', modal: null }">
    <div class="ctr">
        <div class="text-center max-w-2xl mx-auto fade-up">
            <span class="mlabel mlabel-p">See The Energy</span>
            <h2 class="mt-4 font-display font-bold tracking-tight" style="font-size:clamp(1.875rem,4vw,2.75rem)">Feel The Atmosphere</h2>
        </div>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($mediaItems as $i => $item): ?>
            <article class="group fade-up d<?= ($i % 3) + 1 ?> card-dk overflow-hidden hover:border-[#22C55E]/30 transition-all">
                <div class="relative aspect-video overflow-hidden bg-black">
                    <?php if ($item['media_type'] === 'video' && ! empty($item['url'])): ?>
                    <iframe src="<?= e($item['url']) ?>" title="<?= e($item['title']) ?>" loading="lazy" class="h-full w-full" allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope;picture-in-picture" allowfullscreen></iframe>
                    <?php elseif (! empty($item['url'])): ?>
                    <img src="<?= e($item['url']) ?>" alt="<?= e($item['title']) ?>" loading="lazy" class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <?php if (! empty($item['category'])): ?>
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#22C55E]"><?= e(str_replace('_',' ',$item['category'])) ?></span>
                    <?php endif; ?>
                    <h3 class="mt-1 font-bold font-display text-white"><?= e($item['title']) ?></h3>
                    <?php if (! empty($item['description'])): ?>
                    <p class="mt-1 text-sm text-white/50 line-clamp-2"><?= e($item['description']) ?></p>
                    <?php endif; ?>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ══ SCHEDULE ══════════════════════════════════════════════════ -->
<section id="schedule" class="scroll-target sec bg-[#F8F8F8]">
    <div class="ctr">
        <div class="text-center max-w-2xl mx-auto fade-up">
            <span class="mlabel mlabel-a">Programme</span>
            <h2 class="mt-4 font-display font-bold text-[#111] tracking-tight" style="font-size:clamp(1.875rem,4vw,2.75rem)">Event Day Schedule</h2>
            <p class="mt-4 text-lg text-[#6B7280]">A full day packed with fitness, faith, fun, and community.</p>
        </div>

        <div class="relative mt-14 max-w-3xl mx-auto">
            <!-- center line -->
            <div class="absolute left-5 md:left-1/2 top-0 bottom-0 w-0.5 bg-[#E5E7EB] md:-translate-x-1/2" aria-hidden="true"></div>

            <ol class="space-y-6 md:space-y-0">
                <?php
                $schedule = [
                    ['8:00 AM','Registration & Check-In','Sign in, collect your kit, and meet fellow participants.'],
                    ['8:30 AM','Warm-Up Session','High-energy group warm-up to get your body ready.'],
                    ['9:00 AM','Fitness Activities','Guided fitness sessions designed for every experience level.'],
                    ['10:30 AM','Networking Break','Connect, share, and build meaningful relationships.'],
                    ['11:00 AM','Inspirational Session','A powerful faith and purpose-driven talk to uplift your spirit.'],
                    ['12:00 PM','Games & Engagement','Fun team games and community engagement activities.'],
                    ['1:00 PM','Closing & Group Photos','Final address, recognition, and group photos.'],
                ];
                foreach ($schedule as $i => [$time,$title,$desc]):
                    $left = $i % 2 === 0;
                ?>
                <li class="relative md:flex md:items-center md:min-h-[88px] <?= $left ? 'md:flex-row' : 'md:flex-row-reverse' ?> fade-up">
                    <!-- node -->
                    <div class="absolute left-5 md:left-1/2 -translate-x-1/2 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-[#22C55E] text-black font-bold text-xs shadow-md ring-4 ring-[#F8F8F8]">
                        <?= $i + 1 ?>
                    </div>
                    <!-- card -->
                    <div class="ml-16 md:ml-0 md:w-1/2 <?= $left ? 'md:pr-12 md:text-right' : 'md:pl-12' ?>">
                        <div class="card p-5">
                            <span class="inline-block rounded-pill bg-[#22C55E] text-black text-xs font-bold px-3 py-1 font-display" style="font-variant-numeric:tabular-nums"><?= e($time) ?></span>
                            <h3 class="mt-2 font-bold text-[#111] font-display"><?= e($title) ?></h3>
                            <p class="mt-1 text-sm text-[#6B7280] leading-relaxed"><?= e($desc) ?></p>
                        </div>
                    </div>
                    <div class="hidden md:block md:w-1/2"></div>
                </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>

<!-- ══ TICKETS / PRE-LAUNCH ══════════════════════════════════════ -->
<section id="tickets" class="scroll-target sec bg-[#0A0A0A] text-white">
    <div class="ctr">
        <?php if ($isPreLaunch): ?>
        <!-- Pre-launch override -->
        <div class="max-w-xl mx-auto text-center" x-data="leadForm()">
            <span class="mlabel mlabel-p">Coming Soon</span>
            <h2 class="mt-4 font-display font-bold tracking-tight" style="font-size:clamp(1.875rem,4vw,2.75rem)">Registration Opening Soon</h2>
            <p class="mt-4 text-lg text-white/65">Secure your spot — be the first to know when registration opens.</p>

            <div x-show="!done" class="mt-8 card-dk p-6 text-left">
                <form @submit.prevent="submit" novalidate data-analytics="lead-capture-submit">
                    <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="space-y-4">
                        <div>
                            <label class="lbl text-white/80" for="pl-email">Email Address</label>
                            <input type="email" id="pl-email" x-model="form.email" required class="inp" placeholder="you@example.com">
                        </div>
                        <div>
                            <label class="lbl text-white/80" for="pl-wa">WhatsApp Number</label>
                            <input type="tel" id="pl-wa" x-model="form.whatsapp_number" required class="inp" placeholder="+234 800 000 0000">
                        </div>
                        <p x-show="err" x-cloak class="ferr" x-text="err"></p>
                        <button type="submit" :disabled="loading" class="btn btn-primary btn-full btn-lg">
                            <svg x-show="loading" x-cloak class="spin" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M21 12a9 9 0 11-6.219-8.56" stroke-linecap="round"/></svg>
                            <span x-text="loading ? 'Saving...' : 'Notify Me'"></span>
                        </button>
                    </div>
                </form>
            </div>
            <div x-show="done" x-cloak class="mt-8 card-dk p-8 text-center">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#22C55E]/15 mx-auto">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                </div>
                <p class="mt-4 font-bold text-lg font-display">You're on the list!</p>
                <p class="mt-1 text-white/60">We'll reach you the moment registration opens.</p>
            </div>
        </div>
        <?php else: ?>
        <!-- Tickets -->
        <div class="text-center max-w-2xl mx-auto fade-up">
            <span class="mlabel mlabel-p">Tickets</span>
            <h2 class="mt-4 font-display font-bold tracking-tight" style="font-size:clamp(1.875rem,4vw,2.75rem)">Choose Your Pass</h2>
            <p class="mt-4 text-lg text-white/65">Join us for a day of energy, faith, and community.</p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-2 max-w-3xl mx-auto">
            <!-- Regular -->
            <article class="fade-up d1 rounded-2xl bg-white text-[#111] p-8 flex flex-col border border-white/10">
                <span class="text-xs font-bold uppercase tracking-wider text-[#6B7280]">Entry Pass</span>
                <h3 class="mt-1 text-2xl font-bold font-display">Regular Pass</h3>
                <p class="mt-4 font-display font-extrabold text-[#111]" style="font-size:2.75rem">₦<?= e(number_format((float)($regularPass['price'] ?? 3500))) ?></p>
                <p class="text-sm text-[#6B7280] -mt-1">per person · NGN</p>
                <ul class="mt-6 space-y-3 flex-1">
                    <?php foreach ($regularBenefits as $b): ?>
                    <li class="flex items-start gap-2.5 text-sm text-[#374151]">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0 mt-0.5" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                        <?= e($b) ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php $regActive = $regularPass['is_active'] ?? true; ?>
                <a href="<?= $regActive ? '/register?package=regular-pass' : '#' ?>"
                   class="btn <?= $regActive ? 'btn-outline' : '' ?> btn-full mt-8 <?= $regActive ? '' : 'opacity-50 pointer-events-none bg-gray-100 text-gray-400' ?>"
                   <?= $regActive ? 'data-analytics="register-cta-click"' : '' ?>>
                    <?= $regActive ? 'Register — Regular' : 'Sold Out' ?>
                </a>
            </article>

            <!-- Premium -->
            <article class="fade-up d2 relative rounded-2xl bg-[#161616] p-8 flex flex-col border-2 border-[#22C55E]" style="box-shadow:0 0 50px rgba(34,197,94,0.12)">
                <span class="absolute -top-3 right-6 rounded-pill bg-[#22C55E] text-black text-xs font-bold px-4 py-1 font-display">MOST POPULAR</span>
                <span class="text-xs font-bold uppercase tracking-wider text-[#22C55E]">VIP Experience</span>
                <h3 class="mt-1 text-2xl font-bold font-display text-white">Premium Pass</h3>
                <p class="mt-4 font-display font-extrabold tg" style="font-size:2.75rem">₦<?= e(number_format((float)($premiumPass['price'] ?? 9500))) ?></p>
                <p class="text-sm text-white/45 -mt-1">per person · NGN</p>
                <ul class="mt-6 space-y-3 flex-1">
                    <?php foreach ($premiumBenefits as $b): ?>
                    <li class="flex items-start gap-2.5 text-sm text-white/80">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0 mt-0.5" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                        <?= e($b) ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php $premActive = $premiumPass['is_active'] ?? true; ?>
                <a href="<?= $premActive ? '/register?package=premium-pass' : '#' ?>"
                   class="btn <?= $premActive ? 'btn-primary' : '' ?> btn-full mt-8 <?= $premActive ? '' : 'opacity-50 pointer-events-none bg-white/10 text-white/40' ?>"
                   <?= $premActive ? 'data-analytics="register-cta-click"' : '' ?>>
                    <?= $premActive ? 'Register — Premium' : 'Sold Out' ?>
                </a>
            </article>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ══ TESTIMONIALS (conditional) ════════════════════════════════ -->
<?php if (! empty($testimonials)): ?>
<section class="sec bg-white">
    <div class="ctr">
        <div class="text-center max-w-2xl mx-auto fade-up">
            <span class="mlabel mlabel-a">Testimonials</span>
            <h2 class="mt-4 font-display font-bold text-[#111] tracking-tight" style="font-size:clamp(1.875rem,4vw,2.75rem)">Voices From The Community</h2>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            <?php foreach ($testimonials as $i => $t): ?>
            <figure class="card p-7 fade-up d<?= ($i % 3) + 1 ?>">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="#22C55E" opacity="0.18" aria-hidden="true"><path d="M9.983 3v7.391c0 5.704-3.731 9.57-8.983 10.609l-.995-2.151c2.432-.917 3.995-3.638 3.995-5.849h-4v-10h9.983zm14.017 0v7.391c0 5.704-3.748 9.571-9 10.609l-.996-2.151c2.433-.917 3.996-3.638 3.996-5.849h-3.983v-10h9.983z"/></svg>
                <blockquote class="mt-4 text-[#374151] leading-relaxed italic">"<?= e($t['quote']) ?>"</blockquote>
                <figcaption class="mt-5 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#22C55E]/10 text-[#22C55E] font-bold font-display">
                        <?= e(strtoupper(substr($t['name'] ?? 'A', 0, 1))) ?>
                    </div>
                    <div>
                        <p class="font-bold text-[#111] text-sm"><?= e($t['name'] ?? 'Anonymous') ?></p>
                        <?php if (! empty($t['role_label'])): ?>
                        <p class="text-xs text-[#6B7280]"><?= e($t['role_label']) ?></p>
                        <?php endif; ?>
                    </div>
                </figcaption>
            </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ══ SPONSOR ═══════════════════════════════════════════════════ -->
<section id="sponsor" class="scroll-target sec bg-[#0A0A0A] text-white" x-data="sponsorForm()">
    <div class="ctr">
        <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
            <div class="fade-up">
                <span class="mlabel mlabel-a">Partnership</span>
                <h2 class="mt-4 font-display font-bold tracking-tight" style="font-size:clamp(1.875rem,4vw,2.75rem)">Partner With Us</h2>
                <p class="mt-4 text-lg text-white/65 leading-relaxed">
                    Connect your brand with a passionate community of health-conscious, faith-driven individuals across Lagos.
                </p>
                <div class="mt-8 grid grid-cols-2 gap-3">
                    <?php
                    $types = [['💰','Financial Sponsor'],['📦','Product Sponsor'],['🏃','Fitness Partner'],['📸','Media Partner']];
                    foreach ($types as [$icon,$label]):
                    ?>
                    <div class="flex items-center gap-3 rounded-xl bg-white/5 border border-white/8 px-4 py-3">
                        <span class="text-xl" aria-hidden="true"><?= $icon ?></span>
                        <span class="text-sm font-medium text-white/80"><?= e($label) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Form -->
            <div class="fade-up d1 card-dk p-7">
                <div x-show="done" x-cloak class="text-center py-10">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#22C55E]/15 mx-auto">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                    </div>
                    <h3 class="mt-4 text-xl font-bold font-display">Enquiry Received!</h3>
                    <p class="mt-2 text-white/60">Our team will be in touch shortly.</p>
                </div>
                <form x-show="!done" @submit.prevent="submit" novalidate data-analytics="sponsor-enquiry-submit">
                    <h3 class="text-xl font-bold font-display">Sponsorship Enquiry</h3>
                    <div class="mt-5 space-y-4">
                        <div>
                            <label class="lbl text-white/80" for="sp-org">Organization Name</label>
                            <input type="text" id="sp-org" x-model="f.organization_name" required class="inp" placeholder="Your company">
                        </div>
                        <div>
                            <label class="lbl text-white/80" for="sp-name">Contact Name</label>
                            <input type="text" id="sp-name" x-model="f.contact_name" required class="inp" placeholder="Your full name">
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="lbl text-white/80" for="sp-email">Email</label>
                                <input type="email" id="sp-email" x-model="f.email" required class="inp" placeholder="you@company.com">
                            </div>
                            <div>
                                <label class="lbl text-white/80" for="sp-phone">Phone</label>
                                <input type="tel" id="sp-phone" x-model="f.phone" class="inp" placeholder="+234...">
                            </div>
                        </div>
                        <div>
                            <label class="lbl text-white/80" for="sp-type">Interest Type</label>
                            <select id="sp-type" x-model="f.interest_type" required class="sel">
                                <option value="">Select sponsorship type</option>
                                <option value="financial_sponsor">Financial Sponsor</option>
                                <option value="product_sponsor">Product Sponsor</option>
                                <option value="fitness_partner">Fitness Partner</option>
                                <option value="media_partner">Media Partner</option>
                            </select>
                        </div>
                        <div>
                            <label class="lbl text-white/80" for="sp-msg">Message</label>
                            <textarea id="sp-msg" x-model="f.message" rows="3" class="txa" placeholder="Tell us about your interest..."></textarea>
                        </div>
                        <p x-show="err" x-cloak class="ferr" x-text="err"></p>
                        <button type="submit" :disabled="loading" class="btn btn-primary btn-full">
                            <svg x-show="loading" x-cloak class="spin" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M21 12a9 9 0 11-6.219-8.56" stroke-linecap="round"/></svg>
                            <span x-text="loading ? 'Sending...' : 'Submit Enquiry'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ══ FAQ ═══════════════════════════════════════════════════════ -->
<section id="faq" class="scroll-target sec bg-[#F8F8F8]">
    <div class="ctr">
        <div class="text-center max-w-2xl mx-auto fade-up">
            <span class="mlabel mlabel-p">Help</span>
            <h2 class="mt-4 font-display font-bold text-[#111] tracking-tight" style="font-size:clamp(1.875rem,4vw,2.75rem)">Frequently Asked Questions</h2>
        </div>

        <div class="mt-12 max-w-3xl mx-auto" x-data="{ open: 0 }">
            <?php
            $faqList = ! empty($faqs) ? $faqs : [
                ['question'=>'Who can attend?','answer'=>'Anyone interested in fitness, faith, wellness, and community — regardless of fitness level or background.'],
                ['question'=>'What is included in the Regular Pass?','answer'=>'Full access to all fitness sessions, the inspirational session, networking break, games, and activities.'],
                ['question'=>'What should I wear?','answer'=>'Comfortable sportswear and trainers. Bring a water bottle and be ready to move.'],
            ];
            foreach ($faqList as $i => $faq):
            ?>
            <div class="border-b border-[#E5E7EB] fade-up">
                <button type="button" @click="open = open === <?= $i ?> ? null : <?= $i ?>"
                    class="flex w-full items-center justify-between gap-4 py-5 text-left"
                    :aria-expanded="open === <?= $i ?>" aria-controls="faq-<?= $i ?>">
                    <span class="font-semibold text-[#111] font-display"><?= e($faq['question']) ?></span>
                    <span class="flex-shrink-0 flex h-7 w-7 items-center justify-center rounded-full bg-[#22C55E]/10 text-[#22C55E] transition-transform duration-200" :class="open === <?= $i ?> ? 'rotate-45' : ''">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                </button>
                <div id="faq-<?= $i ?>" x-show="open === <?= $i ?>" x-collapse x-cloak>
                    <p class="pb-5 pr-10 text-[#6B7280] leading-relaxed"><?= e($faq['answer']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══ FINAL CTA ═════════════════════════════════════════════════ -->
<?php if (! $isPreLaunch): ?>
<section class="sec-sm bg-[#0A0A0A] text-white border-t border-[#1A1A1A]">
    <div class="ctr">
        <div class="rounded-2xl bg-gradient-to-br from-[#161616] to-[#0F0F0F] border border-[#22C55E]/20 p-10 sm:p-14 text-center fade-up" style="box-shadow:0 0 60px rgba(34,197,94,0.08)">
            <h2 class="font-display font-bold tracking-tight" style="font-size:clamp(1.5rem,3.5vw,2.25rem)">Ready to Join Us?</h2>
            <p class="mt-3 text-white/60 max-w-md mx-auto">Secure your spot today — spaces are limited.</p>
            <a href="/register" class="btn btn-primary btn-lg mt-7" data-analytics="register-cta-click">
                Register Now
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
function sponsorForm() {
    return {
        done: false, loading: false, err: '',
        f: { organization_name:'', contact_name:'', email:'', phone:'', interest_type:'', message:'' },
        async submit() {
            this.err = '';
            if (!this.f.organization_name || !this.f.contact_name || !this.f.email || !this.f.interest_type) {
                this.err = 'Please fill in all required fields.'; return;
            }
            this.loading = true;
            try {
                const res = await fetch('/sponsor-enquiry', {
                    method:'POST',
                    headers:{'Content-Type':'application/json','X-CSRF-Token':'<?= e(csrf_token()) ?>'},
                    body: JSON.stringify(this.f)
                });
                const d = await res.json();
                if (d.success) this.done = true; else this.err = d.message || 'Something went wrong.';
            } catch(e) { this.err = 'Unable to submit. Please try again.'; }
            finally { this.loading = false; }
        }
    };
}
function leadForm() {
    return {
        done: false, loading: false, err: '',
        form: { email:'', whatsapp_number:'' },
        async submit() {
            this.err = '';
            if (!this.form.email || !this.form.whatsapp_number) { this.err = 'Please fill in both fields.'; return; }
            this.loading = true;
            try {
                const res = await fetch('/pre-launch', {
                    method:'POST',
                    headers:{'Content-Type':'application/json','X-CSRF-Token':'<?= e(csrf_token()) ?>'},
                    body: JSON.stringify(this.form)
                });
                const d = await res.json();
                if (d.success) this.done = true; else this.err = d.message || 'Something went wrong.';
            } catch(e) { this.err = 'Unable to connect. Please try again.'; }
            finally { this.loading = false; }
        }
    };
}
</script>
