<!-- Filters -->
<form method="GET" class="mb-5 flex flex-wrap gap-3">
    <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none focus:ring-1 focus:ring-[#0f3d2e]">
        <option value="">All Statuses</option>
        <?php foreach (['new','contacted','converted','closed'] as $s): ?>
        <option value="<?= e($s) ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= e(ucfirst($s)) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="interest_type" class="rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none focus:ring-1 focus:ring-[#0f3d2e]">
        <option value="">All Interest Types</option>
        <?php foreach (['financial_sponsor','product_sponsor','fitness_partner','media_partner'] as $t): ?>
        <option value="<?= e($t) ?>" <?= ($filters['interest_type'] ?? '') === $t ? 'selected' : '' ?>><?= e(ucwords(str_replace('_',' ',$t))) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="rounded-xl bg-[#0f3d2e] px-4 py-2 text-sm font-bold text-white hover:bg-[#166b51] transition">Filter</button>
    <a href="/admin/sponsors" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Clear</a>
</form>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-slate-100 text-sm">
        <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-5 py-3 text-left">Organization</th>
                <th class="px-5 py-3 text-left hidden sm:table-cell">Contact</th>
                <th class="px-5 py-3 text-left hidden md:table-cell">Interest</th>
                <th class="px-5 py-3 text-center">Status</th>
                <th class="px-5 py-3 text-left hidden lg:table-cell">Date</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php if (empty($items)): ?>
            <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-slate-400">No sponsor enquiries found.</td></tr>
            <?php else: ?>
            <?php foreach ($items as $s): ?>
            <?php $sc = ['new'=>'bg-blue-100 text-blue-700','contacted'=>'bg-amber-100 text-amber-700','converted'=>'bg-emerald-100 text-emerald-700','closed'=>'bg-slate-100 text-slate-500'][$s['status'] ?? 'new']; ?>
            <tr class="hover:bg-slate-50" x-data="{ open: false }">
                <td class="px-5 py-3 font-semibold"><?= e($s['organization_name'] ?? '') ?></td>
                <td class="px-5 py-3 hidden sm:table-cell">
                    <div><?= e($s['contact_name'] ?? '') ?></div>
                    <div class="text-xs text-slate-400"><?= e($s['email'] ?? '') ?></div>
                </td>
                <td class="px-5 py-3 hidden md:table-cell text-slate-500"><?= e(ucwords(str_replace('_',' ',$s['interest_type'] ?? ''))) ?></td>
                <td class="px-5 py-3 text-center"><span class="rounded-full px-2.5 py-0.5 text-xs font-bold <?= e($sc) ?>"><?= e(ucfirst($s['status'] ?? '')) ?></span></td>
                <td class="px-5 py-3 text-slate-400 hidden lg:table-cell"><?= ! empty($s['created_at']) ? date('d M Y', strtotime($s['created_at'])) : '' ?></td>
                <td class="px-5 py-3">
                    <form method="POST" action="/admin/sponsors/<?= e((string)$s['id']) ?>/status" class="flex gap-1">
                        <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                        <select name="status" class="rounded-lg border border-slate-200 px-2 py-1 text-xs">
                            <?php foreach (['new','contacted','converted','closed'] as $st): ?>
                            <option value="<?= e($st) ?>" <?= ($s['status'] ?? '') === $st ? 'selected' : '' ?>><?= e(ucfirst($st)) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-semibold hover:bg-slate-200 transition">Save</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../partials/pagination.php'; ?>
