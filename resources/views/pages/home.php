<section class="bg-[#0f3d2e] text-white">
    <div class="mx-auto grid min-h-[70vh] max-w-6xl items-center gap-8 px-4 py-16 lg:grid-cols-[1.05fr_0.95fr]">
        <div>
            <p class="text-sm font-black uppercase tracking-wide text-[#f4b84a]">Phase 0 foundation</p>
            <h1 class="mt-4 max-w-3xl text-4xl font-black leading-tight sm:text-5xl">
                Faith & Fitness Rally Lagos
            </h1>
            <p class="mt-5 max-w-2xl text-lg leading-8 text-white/85">
                Strengthen Your Body. Renew Your Spirit. Connect With Purpose.
            </p>
            <p class="mt-4 max-w-2xl leading-8 text-white/72">
                The PHP MVC foundation is booting with environment configuration, routing, sessions, logging, views, and secure defaults. Full landing page integration begins in Phase 1.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="/health" class="inline-flex min-h-12 items-center justify-center rounded-lg bg-[#f4b84a] px-5 font-black text-[#0f3d2e]">
                    Check App Health
                </a>
                <a href="#setup" class="inline-flex min-h-12 items-center justify-center rounded-lg border border-white/25 px-5 font-black text-white">
                    View Setup Status
                </a>
            </div>
        </div>
        <div class="overflow-hidden rounded-lg border border-white/15 bg-white/10 shadow-2xl">
            <img src="<?= e(asset('assets/faith-fitness-hero.png')) ?>" alt="Participants warming up together at a community fitness event" class="h-full w-full object-cover">
        </div>
    </div>
</section>

<section id="setup" class="py-12">
    <div class="mx-auto grid max-w-6xl gap-4 px-4 md:grid-cols-3">
        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-black text-[#0f3d2e]">Routing</h2>
            <p class="mt-2 leading-7 text-slate-700">GET and POST route registration is available through the base router.</p>
        </article>
        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-black text-[#0f3d2e]">Configuration</h2>
            <p class="mt-2 leading-7 text-slate-700">App, database, mail, payment, Paystack, WhatsApp, and admin notification settings are environment-driven.</p>
        </article>
        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-black text-[#0f3d2e]">Next Phase</h2>
            <p class="mt-2 leading-7 text-slate-700">The template landing page will move into reusable PHP layouts and views in Phase 1.</p>
        </article>
    </div>
</section>
