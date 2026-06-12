<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Faith & Fitness Rally Lagos | Fitness, Faith & Community') ?></title>
    <meta name="description" content="<?= e($metaDescription ?? 'Register for Faith & Fitness Rally Lagos — a powerful event combining fitness, faith, inspiration, networking, and community growth.') ?>">
    <meta name="theme-color" content="#0A0A0A">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230A0A0A'/%3E%3Cpath d='M16 4c-2.5 5-6 9.2-6 15a6 6 0 0 0 12 0c0-5.8-3.5-10-6-15z' fill='none' stroke='%2322C55E' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">
    <?php if (! empty($canonicalUrl)): ?>
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($ogTitle ?? $pageTitle ?? 'Faith & Fitness Rally Lagos') ?>">
    <meta property="og:description" content="<?= e($ogDescription ?? $metaDescription ?? 'Register for Faith & Fitness Rally Lagos.') ?>">
    <meta property="og:image" content="<?= e(url('assets/faith-fitness-hero.png')) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl ?? url()) ?>">
    <meta property="og:site_name" content="Faith &amp; Fitness Rally Lagos">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle ?? 'Faith & Fitness Rally Lagos') ?>">
    <meta name="twitter:description" content="<?= e($metaDescription ?? 'Register for Faith & Fitness Rally Lagos.') ?>">
    <meta name="twitter:image" content="<?= e(url('assets/faith-fitness-hero.png')) ?>">
    <?php if (! empty($eventSchema)): ?>
    <script type="application/ld+json"><?= $eventSchema ?></script>
    <?php endif; ?>

    <!-- Fonts: Space Grotesk (display) + Inter (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    display: ['"Space Grotesk"', 'system-ui', 'sans-serif'],
                    body:    ['Inter', 'system-ui', 'sans-serif'],
                },
                colors: {
                    primary:  { DEFAULT: '#22C55E', dark: '#16A34A', light: '#4ADE80' },
                    accent:   { DEFAULT: '#F59E0B', dark: '#D97706' },
                    dark:     { DEFAULT: '#0A0A0A', 2: '#111111', card: '#161616', surface: '#1C1C1C', border: '#2A2A2A' },
                },
            }
        }
    }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* ── Design Tokens ──────────────────────────────────── */
        :root {
            --p:    #22C55E;
            --p-dk: #16A34A;
            --p-gl: rgba(34,197,94,0.16);
            --a:    #F59E0B;
            --dk:   #0A0A0A;
            --dk2:  #111111;
            --dkc:  #161616;
            --dks:  #1C1C1C;
            --dkb:  #2A2A2A;
            --ow:   #F8F8F8;
            --txt:  #111111;
            --muted:#6B7280;
            --tl:   rgba(255,255,255,0.82);
            --td:   rgba(255,255,255,0.50);
            --r-sm: 8px;  --r-md: 12px;
            --r-lg: 16px; --r-xl: 20px; --r-p: 9999px;
            --sh-sm: 0 2px 8px rgba(0,0,0,0.06);
            --sh:    0 4px 24px rgba(0,0,0,0.10);
            --sh-lg: 0 8px 40px rgba(0,0,0,0.16);
            --sh-gl: 0 0 40px rgba(34,197,94,0.18);
            --t-f: 150ms ease-out;
            --t:   200ms ease-out;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { font-family: Inter, system-ui, sans-serif; }
        h1,h2,h3,h4 { font-family: 'Space Grotesk', system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
        body { overflow-x: hidden; }

        /* Focus */
        :focus-visible { outline: 2px solid var(--p); outline-offset: 3px; }

        /* Scroll anchor offset */
        .scroll-target { scroll-margin-top: 80px; }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            padding: .875rem 2rem; border-radius: var(--r-p); font-family: 'Space Grotesk', sans-serif;
            font-weight: 700; font-size: .9375rem; cursor: pointer; text-decoration: none;
            transition: all var(--t); white-space: nowrap; border: none; line-height: 1;
        }
        .btn:active { transform: scale(.98); }
        .btn:disabled { opacity: .45; cursor: not-allowed; transform: none !important; }
        .btn-primary { background: var(--p); color: #000; }
        .btn-primary:hover { background: var(--p-dk); transform: translateY(-1px); box-shadow: var(--sh-gl); }
        .btn-primary.pulse { animation: ctapulse 2.5s ease-in-out infinite; }
        @keyframes ctapulse { 0%,100%{box-shadow:0 0 0 0 var(--p-gl)} 55%{box-shadow:0 0 0 14px rgba(34,197,94,0)} }
        .btn-outline { background: transparent; color: var(--p); border: 1.5px solid var(--p); }
        .btn-outline:hover { background: var(--p-gl); transform: translateY(-1px); }
        .btn-outline-white { color: #fff; border: 1.5px solid rgba(255,255,255,.4); }
        .btn-outline-white:hover { background: rgba(255,255,255,.08); border-color: rgba(255,255,255,.7); }
        .btn-lg { padding: 1rem 2.5rem; font-size: 1rem; min-height: 56px; }
        .btn-full { width: 100%; }

        /* Forms */
        .lbl { display: block; font-size: .875rem; font-weight: 600; color: #374151; margin-bottom: 4px; }
        .inp, .sel, .txa {
            display: block; width: 100%; background: #fff;
            border: 1.5px solid #E5E7EB; border-radius: var(--r-sm);
            font-size: 1rem; font-family: Inter, sans-serif; color: #111;
            transition: border-color var(--t-f), box-shadow var(--t-f);
        }
        .inp, .sel { height: 52px; padding: 0 1rem; }
        .sel { padding: 0 2.5rem 0 1rem; appearance: none; -webkit-appearance: none; cursor: pointer;
               background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
               background-repeat: no-repeat; background-position: right .875rem center; }
        .txa { padding: .875rem 1rem; resize: vertical; }
        .inp:focus, .sel:focus, .txa:focus { outline: none; border-color: var(--p); box-shadow: 0 0 0 3px var(--p-gl); }
        .inp.err, .sel.err, .txa.err { border-color: #EF4444; }
        .inp.err:focus { box-shadow: 0 0 0 3px rgba(239,68,68,.15); }
        .ferr { font-size: .8125rem; color: #EF4444; margin-top: 4px; }
        .fhint { font-size: .8125rem; color: var(--muted); margin-top: 4px; }

        /* Cards */
        .card  { background: #fff; border-radius: var(--r-lg); box-shadow: var(--sh-sm); border: 1px solid #F0F0F0; }
        .card-dk { background: var(--dkc); border-radius: var(--r-lg); border: 1px solid var(--dkb); }

        /* Layout */
        .sec   { padding: 6rem 0; }
        .sec-sm{ padding: 4rem 0; }
        @media(max-width:768px) { .sec{padding:4rem 0;} .sec-sm{padding:2.5rem 0;} }
        .ctr   { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }

        /* Labels */
        .mlabel {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: .75rem; font-weight: 700; letter-spacing: .1em;
            text-transform: uppercase; padding: 5px 12px; border-radius: var(--r-p);
        }
        .mlabel-p { background: var(--p-gl); color: var(--p); }
        .mlabel-a { background: rgba(245,158,11,.12); color: var(--a); }
        .mlabel-dk{ background: rgba(255,255,255,.07); color: rgba(255,255,255,.7); border: 1px solid rgba(255,255,255,.1); }

        /* Badges */
        .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: var(--r-p); font-size: .72rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
        .b-green{ background: #DCFCE7; color: #166534; }
        .b-amber{ background: #FEF3C7; color: #92400E; }
        .b-red  { background: #FEE2E2; color: #991B1B; }
        .b-blue { background: #DBEAFE; color: #1E40AF; }
        .b-teal { background: #CCFBF1; color: #0F766E; }
        .b-grey { background: #F3F4F6; color: #4B5563; }

        /* Animations */
        .fade-up { opacity: 0; transform: translateY(24px); transition: opacity .55s ease-out, transform .55s ease-out; }
        .fade-up.vis { opacity: 1; transform: translateY(0); }
        .d1{transition-delay:.1s} .d2{transition-delay:.2s} .d3{transition-delay:.3s}
        @media(prefers-reduced-motion:reduce) { .fade-up{opacity:1;transform:none;transition:none;} }
        .spin { animation: sp .7s linear infinite; }
        @keyframes sp { to{transform:rotate(360deg)} }

        /* Text gradient */
        .tg { background: linear-gradient(135deg,var(--p) 0%,#6EE7B7 100%); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
    </style>
    <?php if (! empty($pageStyles)): ?>
    <style><?= $pageStyles ?></style>
    <?php endif; ?>
</head>
<body class="bg-[#F8F8F8] text-[#111111] antialiased" x-data>

<!-- ── Header ─────────────────────────────────────────────────── -->
<header class="fixed top-0 inset-x-0 z-50 transition-all duration-300"
    x-data="{ sc:false, mo:false }"
    x-init="window.addEventListener('scroll',()=>sc=scrollY>40,{passive:true})"
    :class="sc?'bg-[#0A0A0A]/95 backdrop-blur-xl shadow-lg':'bg-[#0A0A0A]/80 backdrop-blur-md'">

    <div class="ctr flex h-[70px] items-center justify-between">
        <!-- Logo -->
        <a href="/" class="flex items-center gap-3 group" aria-label="Faith & Fitness Rally Lagos">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/5 ring-1 ring-[#22C55E]/20 group-hover:ring-[#22C55E]/40 transition-all">
                <svg width="18" height="20" viewBox="0 0 18 22" fill="none" aria-hidden="true">
                    <path d="M9 1C7.5 4 4 8.5 4 13a5 5 0 0010 0c0-4.5-3.5-9-5-12z" stroke="#22C55E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M6.5 17.5C6.5 19 7.6 20.1 9 20.5" stroke="#22C55E" stroke-width="1.5" stroke-linecap="round" opacity=".6"/>
                </svg>
            </div>
            <div class="leading-tight">
                <span class="block text-[13px] font-bold text-white font-display tracking-tight">Faith &amp; Fitness</span>
                <span class="block text-[10px] font-medium text-white/40 tracking-[.18em] uppercase">Rally Lagos</span>
            </div>
        </a>

        <!-- Desktop nav -->
        <nav class="hidden lg:flex items-center gap-0.5" aria-label="Main navigation">
            <?php foreach ([['/#about','About'],['/#schedule','Schedule'],['/#tickets','Tickets'],['/#faq','FAQ'],['/#sponsor','Sponsor']] as [$h,$l]): ?>
            <a href="<?= e($h) ?>" class="px-3.5 py-2 text-[13.5px] font-medium text-white/65 hover:text-white hover:bg-white/6 rounded-lg transition-all"><?= e($l) ?></a>
            <?php endforeach; ?>
        </nav>

        <!-- CTA + Hamburger -->
        <div class="flex items-center gap-2.5">
            <a href="/register" class="btn btn-primary hidden lg:inline-flex" data-analytics="register-cta-click">
                Register Now
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
            <button @click="mo=!mo"
                class="lg:hidden flex h-10 w-10 items-center justify-center rounded-lg text-white hover:bg-white/10 transition-colors"
                :aria-expanded="mo" aria-label="Toggle navigation">
                <svg x-show="!mo" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="7" x2="21" y2="7"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="17" x2="21" y2="17"/></svg>
                <svg x-show="mo" x-cloak width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
    </div>

    <!-- Mobile overlay -->
    <div x-show="mo" x-cloak @click="mo=false"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 lg:hidden"
        x-transition:enter="transition duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        aria-hidden="true"></div>

    <!-- Mobile drawer -->
    <nav x-show="mo" x-cloak
        class="fixed top-0 right-0 bottom-0 w-72 bg-[#0D0D0D] border-l border-[#2A2A2A] z-50 flex flex-col p-6 shadow-2xl lg:hidden"
        x-transition:enter="transition ease-out duration-250" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
        aria-label="Mobile navigation">
        <div class="flex items-center justify-between mb-8">
            <span class="text-xs font-bold text-white/30 uppercase tracking-[.2em]">Menu</span>
            <button @click="mo=false" class="h-8 w-8 flex items-center justify-center rounded-lg text-white/50 hover:text-white hover:bg-white/10 transition-colors" aria-label="Close">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="flex-1 space-y-1">
            <?php foreach ([['/#about','About'],['/#schedule','Schedule'],['/#tickets','Tickets'],['/#faq','FAQ'],['/#sponsor','Sponsor']] as [$h,$l]): ?>
            <a href="<?= e($h) ?>" @click="mo=false" class="flex items-center px-4 py-3 rounded-xl text-white/70 font-medium hover:text-white hover:bg-white/6 transition-all"><?= e($l) ?></a>
            <?php endforeach; ?>
        </div>
        <a href="/register" @click="mo=false" class="btn btn-primary btn-full mt-4" data-analytics="register-cta-click">
            Register Now
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
    </nav>
</header>

<div class="h-[70px]" aria-hidden="true"></div>

<!-- ── Main ───────────────────────────────────────────────────── -->
<main id="main-content"><?= $content ?? '' ?></main>

<!-- ── Footer ─────────────────────────────────────────────────── -->
<footer class="bg-[#0A0A0A] text-white">
    <div class="ctr py-16">
        <div class="grid gap-10 md:grid-cols-3">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/5 ring-1 ring-[#22C55E]/20">
                        <svg width="18" height="20" viewBox="0 0 18 22" fill="none" aria-hidden="true">
                            <path d="M9 1C7.5 4 4 8.5 4 13a5 5 0 0010 0c0-4.5-3.5-9-5-12z" stroke="#22C55E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <p class="font-bold text-base font-display text-white">Faith &amp; Fitness Rally Lagos</p>
                </div>
                <p class="text-sm leading-relaxed text-white/45 max-w-xs">A community event combining fitness, faith, inspiration, networking, and wellness in Lagos, Nigeria.</p>
                <div class="flex gap-2.5 mt-5">
                    <?php foreach ([['M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z','Instagram'],['M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z','X'],['M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z','Facebook']] as [$path,$name]): ?>
                    <a href="#" aria-label="<?= e($name) ?>" class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/5 text-white/35 hover:bg-[#22C55E]/15 hover:text-[#22C55E] border border-white/7 transition-all">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="<?= e($path) ?>"/></svg>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-[.2em] text-white/30 mb-5">Event</p>
                <ul class="space-y-2.5 text-sm">
                    <?php foreach ([['/#about','About'],['/#schedule','Schedule'],['/#tickets','Tickets & Pricing'],['/#faq','FAQs'],['/register','Register Now'],['/#sponsor','Sponsor Us']] as [$h,$l]): ?>
                    <li><a href="<?= e($h) ?>" class="text-white/50 hover:text-white transition-colors"><?= e($l) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-[.2em] text-white/30 mb-5">Contact</p>
                <ul class="space-y-3 text-sm">
                    <?php if (! empty($contactPhone)): ?>
                    <li class="flex items-center gap-2.5 text-white/50">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 8.63 19.79 19.79 0 01.02 2.18 2 2 0 012 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                        <a href="tel:<?= e($contactPhone) ?>" class="hover:text-white"><?= e($contactPhone) ?></a>
                    </li>
                    <?php endif; ?>
                    <?php if (! empty($contactEmail)): ?>
                    <li class="flex items-center gap-2.5 text-white/50">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <a href="mailto:<?= e($contactEmail) ?>" class="hover:text-white"><?= e($contactEmail) ?></a>
                    </li>
                    <?php endif; ?>
                    <?php if (! empty($whatsappSupportNumber)): ?>
                    <li>
                        <a href="https://wa.me/<?= e($whatsappSupportNumber) ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 text-[#22D56C] hover:text-[#22C55E] font-medium transition-colors">
                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.004 2C6.477 2 2 6.477 2 12.004c0 1.776.463 3.448 1.271 4.9L2.05 21.95l5.153-1.195A9.96 9.96 0 0012.004 22C17.527 22 22 17.527 22 12.004 22 6.477 17.527 2 12.004 2zm0 18.215a8.198 8.198 0 01-4.184-1.145l-.299-.178-3.09.716.744-2.99-.195-.308A8.199 8.199 0 013.804 12.004c0-4.525 3.677-8.201 8.2-8.201 4.524 0 8.2 3.676 8.2 8.2 0 4.524-3.676 8.2-8.2 8.2z"/></svg>
                            WhatsApp Support
                        </a>
                    </li>
                    <?php endif; ?>
                    <li><a href="/privacy-policy" class="text-white/35 hover:text-white/60 transition-colors text-xs">Privacy Policy</a></li>
                </ul>
            </div>
        </div>

        <!-- Powered-by / registered business strip -->
        <div class="mt-12 pt-6 border-t border-[#2A2A2A]">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#22C55E]/10 ring-1 ring-[#22C55E]/20" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3 7h7l-5.5 4 2 7L12 17l-6.5 4 2-7L2 9h7z"/></svg>
                    </span>
                    <div class="leading-tight">
                        <p class="text-xs text-white/55">Powered by <span class="font-semibold text-white/80"><?= e(company_name()) ?></span></p>
                        <p class="text-[11px] text-white/35">Registered Business No. <span class="font-mono tracking-wide"><?= e(company_reg()) ?></span></p>
                    </div>
                </div>
                <div class="flex items-center gap-2 rounded-pill border border-white/10 bg-white/5 px-3 py-1.5">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                    <span class="text-[11px] font-medium text-white/50">Payments secured by Paystack</span>
                </div>
            </div>
            <p class="mt-5 text-center text-xs text-white/25">
                &copy; <?= date('Y') ?> <?= e(company_name()) ?>. All rights reserved.
                &nbsp;&middot;&nbsp; <a href="/privacy-policy" class="hover:text-white/50 transition-colors">Privacy Policy</a>
            </p>
        </div>
    </div>
</footer>

<!-- ── Floating WhatsApp ──────────────────────────────────────── -->
<?php if (! empty($whatsappSupportNumber)): ?>
<a href="https://wa.me/<?= e($whatsappSupportNumber) ?>?text=Hi%2C%20I%20need%20help%20with%20Faith%20%26%20Fitness%20Rally%20Lagos."
   target="_blank" rel="noopener noreferrer"
   data-analytics="whatsapp-support-click"
   class="fixed bottom-6 right-6 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-xl hover:shadow-2xl hover:scale-110 transition-all duration-200"
   aria-label="Chat with us on WhatsApp"
   title="Chat with us on WhatsApp">
    <svg width="28" height="28" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
        <path d="M12.004 2C6.477 2 2 6.477 2 12.004c0 1.776.463 3.448 1.271 4.9L2.05 21.95l5.153-1.195A9.96 9.96 0 0012.004 22C17.527 22 22 17.527 22 12.004 22 6.477 17.527 2 12.004 2zm0 18.215a8.198 8.198 0 01-4.184-1.145l-.299-.178-3.09.716.744-2.99-.195-.308A8.199 8.199 0 013.804 12.004c0-4.525 3.677-8.201 8.2-8.201 4.524 0 8.2 3.676 8.2 8.2 0 4.524-3.676 8.2-8.2 8.2z"/>
    </svg>
</a>
<?php endif; ?>

<!-- Scroll animation init -->
<script>
(function(){
    var els = document.querySelectorAll('.fade-up');
    if (!els.length) return;
    var obs = new IntersectionObserver(function(entries){
        entries.forEach(function(e){ if(e.isIntersecting){e.target.classList.add('vis');obs.unobserve(e.target);} });
    },{threshold:0.1});
    els.forEach(function(el){obs.observe(el);});
})();
document.addEventListener('DOMContentLoaded',function(){
    document.querySelectorAll('[data-analytics]').forEach(function(el){
        el.addEventListener('click',function(){
            if(typeof gtag==='function') gtag('event',el.getAttribute('data-analytics'),{event_category:'interaction'});
        });
    });
});
</script>
<?php if (! empty($pageScripts)): ?>
<script><?= $pageScripts ?></script>
<?php endif; ?>
<?php if (! empty($pageBodyScripts)): ?>
<?= $pageBodyScripts ?>
<?php endif; ?>
</body>
</html>
