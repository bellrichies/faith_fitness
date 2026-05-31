<?php
$perPage = $perPage ?? 20;
$total   = $total ?? 0;
$pages   = $perPage > 0 ? (int) ceil($total / $perPage) : 1;
$role    = $adminRole ?? 'checkin_staff';
?>
<!-- Filters -->
<form method="GET" class="mb-5 grid gap-3 sm:grid-cols-4 lg:grid-cols-6">
    <input type="text" name="search" value="<?= e($filters['search'] ?? '') ?>" placeholder="Name, email, phone, code…"
        class="col-span-2 rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none focus:ring-1 focus:ring-[#0f3d2e]">
    <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none focus:ring-1 focus:ring-[#0f3d2e]">
        <option value="">All Statuses</option>
        <?php foreach (['pending_payment','payment_processing','paid','failed','cancelled','checked_in'] as $s): ?>
        <option value="<?= e($s) ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= e(ucwords(str_replace('_',' ',$s))) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="package_id" class="rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none focus:ring-1 focus:ring-[#0f3d2e]">
        <option value="">All Packages</option>
        <?php foreach ($packages ?? [] as $pkg): ?>
        <option value="<?= e((string)$pkg['id']) ?>" <?= ($filters['package_id'] ?? '') === (string)$pkg['id'] ? 'selected' : '' ?>><?= e($pkg['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 rounded-xl bg-[#0f3d2e] px-4 py-2 text-sm font-bold text-white hover:bg-[#166b51] transition">Filter</button>
        <a href="/admin/registrations" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">Clear</a>
    </div>
</form>

<!-- Export link -->
<?php if (in_array($role, ['super_admin','event_manager','checkin_staff'], true)): ?>
<div class="mb-4 flex justify-end">
    <a href="/admin/export/registrations.csv?<?= http_build_query(array_filter($filters ?? [])) ?>"
       class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-50 transition">
        ↓ Export CSV
    </a>
</div>
<?php endif; ?>

<!-- Table -->
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-slate-100 text-sm">
        <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-5 py-3 text-left">Code</th>
                <th class="px-5 py-3 text-left">Name</th>
                <th class="px-5 py-3 text-left hidden sm:table-cell">Email</th>
                <th class="px-5 py-3 text-left hidden md:table-cell">Package</th>
                <th class="px-5 py-3 text-right hidden lg:table-cell">Amount</th>
                <th class="px-5 py-3 text-center">Status</th>
                <th class="px-5 py-3 text-left hidden xl:table-cell">Date</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php if (empty($items)): ?>
            <tr><td colspan="8" class="px-5 py-12 text-center text-sm text-slate-400">No registrations found.</td></tr>
            <?php else: ?>
            <?php foreach ($items as $reg): ?>
            <?php
            $statusColors = [
                'paid'               => 'bg-emerald-100 text-emerald-700',
                'checked_in'         => 'bg-teal-100 text-teal-700',
                'pending_payment'    => 'bg-amber-100 text-amber-700',
                'payment_processing' => 'bg-blue-100 text-blue-700',
                'failed'             => 'bg-red-100 text-red-700',
                'cancelled'          => 'bg-slate-100 text-slate-500',
            ];
            $color = $statusColors[$reg['status'] ?? ''] ?? 'bg-slate-100 text-slate-500';
            ?>
            <tr class="hover:bg-slate-50 transition">
                <td class="px-5 py-3 font-mono text-xs font-bold text-[#0f3d2e]"><?= e($reg['registration_code'] ?? '') ?></td>
                <td class="px-5 py-3 font-semibold"><?= e($reg['full_name'] ?? '') ?></td>
                <td class="px-5 py-3 text-slate-500 hidden sm:table-cell"><?= e($reg['email'] ?? '') ?></td>
                <td class="px-5 py-3 text-slate-500 hidden md:table-cell"><?= e($reg['package_name'] ?? '') ?></td>
                <td class="px-5 py-3 text-right font-semibold hidden lg:table-cell">₦<?= e(number_format((float)($reg['amount'] ?? 0))) ?></td>
                <td class="px-5 py-3 text-center">
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-bold <?= e($color) ?>">
                        <?= e(ucwords(str_replace('_', ' ', $reg['status'] ?? ''))) ?>
                    </span>
                </td>
                <td class="px-5 py-3 text-slate-400 hidden xl:table-cell"><?= e(date('d M Y', strtotime($reg['created_at'] ?? ''))) ?></td>
                <td class="px-5 py-3 text-right">
                    <a href="/admin/registrations/<?= e((string)$reg['id']) ?>" class="text-xs font-semibold text-[#0f3d2e] hover:underline">View →</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if ($pages > 1): ?>
<div class="mt-4 flex items-center justify-between text-sm">
    <p class="text-slate-500">Showing <?= e(number_format((int)count($items ?? []))) ?> of <?= e(number_format($total)) ?> results</p>
    <div class="flex gap-1">
        <?php for ($p = 1; $p <= min($pages, 10); $p++): ?>
        <a href="?<?= http_build_query(array_merge($filters ?? [], ['page' => $p])) ?>"
           class="rounded-lg px-3 py-1.5 font-semibold transition <?= $p === ($page ?? 1) ? 'bg-[#0f3d2e] text-white' : 'border border-slate-200 text-slate-600 hover:bg-slate-50' ?>">
            <?= $p ?>
        </a>
        <?php endfor; ?>
    </div>
</div>
<?php endif; ?>
