<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Admin | Faith & Fitness Rally Lagos') ?></title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = { theme: { extend: {
        fontFamily: { display:['"Space Grotesk"','sans-serif'], body:['Inter','sans-serif'] },
        colors: { primary:{DEFAULT:'#22C55E',dark:'#16A34A'} }
    }}}
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root { --p:#22C55E; --p-gl:rgba(34,197,94,0.15); }
        * { box-sizing:border-box; }
        body { font-family:Inter,sans-serif; }
        h1,h2,h3 { font-family:'Space Grotesk',sans-serif; }
        [x-cloak] { display:none !important; }
        :focus-visible { outline:2px solid var(--p); outline-offset:2px; }
        .badge { display:inline-flex; align-items:center; gap:4px; padding:3px 10px; border-radius:9999px; font-size:.72rem; font-weight:700; letter-spacing:.04em; text-transform:uppercase; }
        .b-green{background:#DCFCE7;color:#166534} .b-amber{background:#FEF3C7;color:#92400E}
        .b-red{background:#FEE2E2;color:#991B1B} .b-blue{background:#DBEAFE;color:#1E40AF}
        .b-teal{background:#CCFBF1;color:#0F766E} .b-grey{background:#F3F4F6;color:#4B5563}
        .a-inp,.a-sel{width:100%;height:42px;padding:0 .875rem;background:#fff;border:1.5px solid #E5E7EB;border-radius:10px;font-size:.875rem;color:#111;transition:border-color .15s}
        .a-sel{padding-right:2rem;appearance:none;-webkit-appearance:none;cursor:pointer;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right .625rem center}
        .a-inp:focus,.a-sel:focus{outline:none;border-color:var(--p);box-shadow:0 0 0 3px var(--p-gl)}
        .a-txa{width:100%;padding:.625rem .875rem;background:#fff;border:1.5px solid #E5E7EB;border-radius:10px;font-size:.875rem;color:#111;resize:vertical}
        .a-txa:focus{outline:none;border-color:var(--p);box-shadow:0 0 0 3px var(--p-gl)}
        .a-btn{display:inline-flex;align-items:center;justify-content:center;gap:.4rem;padding:.55rem 1.25rem;border-radius:10px;font-weight:700;font-size:.85rem;cursor:pointer;border:none;transition:all .15s;font-family:'Space Grotesk',sans-serif;text-decoration:none}
        .a-btn-p{background:var(--p);color:#000}.a-btn-p:hover{background:#16A34A}
        .a-btn-o{background:#fff;border:1.5px solid #E5E7EB;color:#374151}.a-btn-o:hover{background:#F9FAFB}
        .a-card{background:#fff;border:1px solid #EDEFF2;border-radius:16px}
        .a-lbl{display:block;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:4px}
    </style>
</head>
<body class="bg-[#F4F5F7] text-[#1F2937] antialiased">

<?php
$currentPath = strtok($_SERVER['REQUEST_URI'] ?? '/admin/dashboard', '?');
$role        = $adminRole ?? 'checkin_staff';
$adminName   = $adminName ?? 'Admin';

$nav = [
    ['/admin/dashboard',     'Dashboard',      'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10', ['super_admin','event_manager','checkin_staff']],
    ['/admin/registrations', 'Registrations',  'M16 4h2a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h2M9 2h6v4H9zM9 12h6M9 16h4', ['super_admin','event_manager','checkin_staff']],
    ['/admin/payments',      'Payments',       'M2 7h20v12H2zM2 11h20M6 15h2', ['super_admin','event_manager']],
    ['/admin/sponsors',      'Sponsors',       'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 7a4 4 0 108 0 4 4 0 00-8 0zM23 21v-2a4 4 0 00-3-3.87', ['super_admin','event_manager']],
    ['/admin/media',         'Media',          'M23 7l-7 5 7 5V7zM14 5H3a2 2 0 00-2 2v10a2 2 0 002 2h11a2 2 0 002-2V7a2 2 0 00-2-2z', ['super_admin','event_manager']],
    ['/admin/leads',         'Leads',          'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', ['super_admin','event_manager']],
    ['/admin/tickets',       'Tickets',        'M3 7a2 2 0 012-2h14a2 2 0 012 2v3a2 2 0 100 4v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 100-4zM14 5v14', ['super_admin','event_manager']],
    ['/admin/faqs',          'FAQs',           'M8.2 9c.5-1.2 2-2 3.8-2 2.2 0 4 1.3 4 3 0 1.4-1.3 2.6-3 2.9-.5.1-1 .5-1 1.1M12 17h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', ['super_admin','event_manager']],
    ['/admin/audit-logs',    'Audit Logs',     'M9 12h6m-6 4h4M9 2h6l5 5v13a2 2 0 01-2 2H6a2 2 0 01-2-2V4a2 2 0 012-2zM15 2v5h5', ['super_admin','event_manager']],
    ['/admin/selfie-frame', 'Selfie Frame',   'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z', ['super_admin','event_manager']],
];
$roleLabel = ucwords(str_replace('_',' ',$role));
?>

<div x-data="{ open:false }" class="flex h-screen overflow-hidden">

    <aside :class="open?'translate-x-0':'-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 w-64 transform bg-[#0F1115] transition-transform duration-200 lg:relative lg:translate-x-0 flex flex-col">
        <div class="flex h-16 items-center gap-3 px-5 border-b border-[#262B33]">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/5 ring-1 ring-[#22C55E]/20">
                <svg width="18" height="20" viewBox="0 0 18 22" fill="none" aria-hidden="true"><path d="M9 1C7.5 4 4 8.5 4 13a5 5 0 0010 0c0-4.5-3.5-9-5-12z" stroke="#22C55E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="leading-tight">
                <p class="text-[13px] font-bold text-white font-display">FF Rally</p>
                <p class="text-[10px] text-white/40 uppercase tracking-widest">Admin Panel</p>
            </div>
        </div>
        <nav class="flex-1 overflow-y-auto p-3 space-y-0.5" aria-label="Admin navigation">
            <?php foreach ($nav as [$href,$label,$icon,$roles]):
                if (! in_array($role, $roles, true)) continue;
                $active = $currentPath === $href || ($href !== '/admin/dashboard' && str_starts_with($currentPath, $href));
            ?>
            <a href="<?= e($href) ?>"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-all <?= $active ? 'bg-[#22C55E]/12 text-white border-l-2 border-[#22C55E] pl-[10px]' : 'text-white/55 hover:text-white hover:bg-white/5' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?= e($icon) ?>"/></svg>
                <?= e($label) ?>
            </a>
            <?php endforeach; ?>
        </nav>
        <div class="border-t border-[#262B33] p-4">
            <div class="flex items-center gap-3 mb-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#22C55E]/15 text-[#22C55E] font-bold text-sm"><?= e(strtoupper(substr($adminName,0,1))) ?></div>
                <div class="leading-tight min-w-0">
                    <p class="text-sm font-semibold text-white truncate"><?= e($adminName) ?></p>
                    <span class="text-[10px] text-white/40 uppercase tracking-wide"><?= e($roleLabel) ?></span>
                </div>
            </div>
            <form method="POST" action="/admin/logout">
                <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                <button type="submit" class="w-full rounded-lg border border-white/15 px-3 py-2 text-xs font-semibold text-white/60 hover:bg-white/5 hover:text-white transition-all">Sign Out</button>
            </form>
        </div>
    </aside>

    <div x-show="open" x-cloak @click="open=false" class="fixed inset-0 z-40 bg-black/50 lg:hidden" aria-hidden="true"></div>

    <div class="flex flex-1 flex-col overflow-hidden">
        <header class="flex h-16 items-center gap-4 border-b border-[#E5E7EB] bg-white px-4 sm:px-6">
            <button @click="open=!open" class="lg:hidden flex h-9 w-9 items-center justify-center rounded-lg text-[#6B7280] hover:bg-[#F4F5F7]" aria-label="Toggle sidebar">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <h1 class="flex-1 text-base font-bold text-[#111] font-display"><?= e(strip_tags($pageTitle ?? 'Admin')) ?></h1>
            <a href="/" target="_blank" class="text-xs font-medium text-[#6B7280] hover:text-[#111] transition-colors">View Site ↗</a>
        </header>
        <main class="flex-1 overflow-y-auto p-4 sm:p-6" id="main-content"><?= $content ?></main>
    </div>
</div>

</body>
</html>
