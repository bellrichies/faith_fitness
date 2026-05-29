<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? $appName ?? 'Faith & Fitness Rally Lagos') ?></title>
    <meta name="description" content="<?= e($description ?? 'Faith & Fitness Rally Lagos registration platform.') ?>">
    <meta name="theme-color" content="#0f3d2e">
    <link rel="canonical" href="<?= e($appUrl ?? '/') ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($appName ?? 'Faith & Fitness Rally Lagos') ?>">
    <meta property="og:description" content="<?= e($description ?? 'Fitness, faith, wellness, networking, and community in Lagos.') ?>">
    <meta property="og:image" content="<?= e(asset('assets/faith-fitness-hero.png')) ?>">
    <meta property="og:url" content="<?= e($appUrl ?? '/') ?>">
    <meta name="twitter:card" content="summary_large_image">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#f5f7f1] text-[#17211f] antialiased">
    <header class="border-b border-emerald-900/10 bg-[#0f3d2e] text-white">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4">
            <a href="/" class="font-black tracking-wide">Faith & Fitness Rally Lagos</a>
            <nav class="flex items-center gap-4 text-sm font-semibold">
                <a href="/health" class="text-white/80 hover:text-white">Health</a>
            </nav>
        </div>
    </header>

    <main>
        <?= $content ?>
    </main>

    <footer class="border-t border-slate-200 bg-white py-6">
        <div class="mx-auto max-w-6xl px-4 text-sm text-slate-600">
            &copy; <?= e(date('Y')) ?> Faith & Fitness Rally Lagos. Phase 0 foundation.
        </div>
    </footer>
</body>
</html>
