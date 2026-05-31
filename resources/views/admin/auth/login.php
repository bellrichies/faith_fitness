<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Admin Login') ?></title>
<meta name="robots" content="noindex">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
    body{font-family:Inter,sans-serif}
    h1{font-family:'Space Grotesk',sans-serif}
    :focus-visible{outline:2px solid #22C55E;outline-offset:2px}
    .inp{width:100%;height:48px;padding:0 1rem;background:#161A20;border:1.5px solid #2A2F38;border-radius:10px;font-size:.95rem;color:#fff;transition:border-color .15s}
    .inp:focus{outline:none;border-color:#22C55E;box-shadow:0 0 0 3px rgba(34,197,94,0.15)}
    .inp::placeholder{color:#6B7280}
</style>
</head>
<body class="min-h-screen bg-[#0A0A0A] flex items-center justify-center p-4 relative overflow-hidden">

<!-- Decorative orbs -->
<div class="absolute top-1/4 -right-20 h-72 w-72 rounded-full bg-[#22C55E]/8 blur-3xl"></div>
<div class="absolute bottom-0 left-10 h-64 w-64 rounded-full bg-[#22C55E]/5 blur-3xl"></div>

<div class="relative w-full max-w-sm">
    <div class="text-center mb-8">
        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/5 ring-1 ring-[#22C55E]/25 mx-auto">
            <svg width="24" height="26" viewBox="0 0 18 22" fill="none" aria-hidden="true"><path d="M9 1C7.5 4 4 8.5 4 13a5 5 0 0010 0c0-4.5-3.5-9-5-12z" stroke="#22C55E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <h1 class="mt-4 text-2xl font-bold text-white">Admin Login</h1>
        <p class="text-sm text-white/40">Faith &amp; Fitness Rally Lagos</p>
    </div>

    <?php if (! empty($error)): ?>
    <div class="mb-5 rounded-xl border border-red-500/30 bg-red-500/10 px-5 py-3 text-sm font-medium text-red-300" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/admin/login" class="rounded-2xl border border-[#2A2F38] bg-[#111418] p-6">
        <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="space-y-4">
            <div>
                <label for="email" class="block text-sm font-semibold text-white/70 mb-1.5">Email Address</label>
                <input type="email" id="email" name="email" value="<?= e(($old ?? [])['email'] ?? '') ?>" autocomplete="email" required class="inp" placeholder="admin@example.com">
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-white/70 mb-1.5">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required class="inp" placeholder="••••••••">
            </div>
        </div>
        <button type="submit" class="mt-6 w-full h-12 flex items-center justify-center rounded-xl bg-[#22C55E] font-bold text-black hover:bg-[#16A34A] transition-colors" style="font-family:'Space Grotesk',sans-serif">
            Sign In
        </button>
    </form>

    <p class="mt-6 text-center text-xs text-white/30">
        <a href="/" class="hover:text-white/50 transition-colors">← Back to site</a>
    </p>
</div>
</body>
</html>
