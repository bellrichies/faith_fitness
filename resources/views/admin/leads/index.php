<!-- Filters + export -->
<div class="mb-5 flex flex-wrap items-end gap-3">
    <form method="GET" class="flex gap-3">
        <input type="date" name="date_from" value="<?= e($filters['date_from'] ?? '') ?>" class="rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none">
        <input type="date" name="date_to"   value="<?= e($filters['date_to'] ?? '') ?>"   class="rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none">
        <button type="submit" class="rounded-xl bg-[#0f3d2e] px-4 py-2 text-sm font-bold text-white hover:bg-[#166b51] transition">Filter</button>
        <a href="/admin/leads" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Clear</a>
    </form>
    <a href="/admin/leads/export.csv?<?= http_build_query(array_filter($filters ?? [])) ?>"
       class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-50 transition ml-auto">
        ↓ Export CSV
    </a>
</div>

<div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-100 text-sm">
        <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-5 py-3 text-left">#</th>
                <th class="px-5 py-3 text-left">Email</th>
                <th class="px-5 py-3 text-left">WhatsApp Number</th>
                <th class="px-5 py-3 text-left">Date Captured</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php if (empty($items)): ?>
            <tr><td colspan="4" class="px-5 py-12 text-center text-sm text-slate-400">No leads captured yet.</td></tr>
            <?php else: ?>
            <?php foreach ($items as $i => $lead): ?>
            <tr class="hover:bg-slate-50">
                <td class="px-5 py-3 text-slate-400"><?= e((string)((($page ?? 1) - 1) * ($perPage ?? 1) + $i + 1)) ?></td>
                <td class="px-5 py-3 font-semibold"><?= e($lead['email'] ?? '') ?></td>
                <td class="px-5 py-3 text-slate-600"><?= e($lead['whatsapp_number'] ?? '') ?></td>
                <td class="px-5 py-3 text-slate-400"><?= ! empty($lead['created_at']) ? date('d M Y, H:i', strtotime($lead['created_at'])) : '' ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<p class="mt-3 text-sm text-slate-400">Total: <?= number_format($total ?? 0) ?> leads</p>
