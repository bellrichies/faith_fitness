<!-- Filters -->
<form method="GET" class="mb-5 flex flex-wrap gap-3">
    <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none focus:ring-1 focus:ring-[#0f3d2e]">
        <option value="">All Statuses</option>
        <?php foreach (['pending','success','failed','abandoned'] as $s): ?>
        <option value="<?= e($s) ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= e(ucfirst($s)) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="gateway" class="rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none focus:ring-1 focus:ring-[#0f3d2e]">
        <option value="">All Gateways</option>
        <option value="paystack" <?= ($filters['gateway'] ?? '') === 'paystack' ? 'selected' : '' ?>>Paystack</option>
        <option value="flutterwave" <?= ($filters['gateway'] ?? '') === 'flutterwave' ? 'selected' : '' ?>>Flutterwave</option>
    </select>
    <button type="submit" class="rounded-xl bg-[#0f3d2e] px-4 py-2 text-sm font-bold text-white hover:bg-[#166b51] transition">Filter</button>
    <a href="/admin/payments" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Clear</a>
</form>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-slate-100 text-sm">
        <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-5 py-3 text-left">Reference</th>
                <th class="px-5 py-3 text-left">Registrant</th>
                <th class="px-5 py-3 text-left hidden sm:table-cell">Gateway</th>
                <th class="px-5 py-3 text-right">Amount</th>
                <th class="px-5 py-3 text-center">Status</th>
                <th class="px-5 py-3 text-left hidden lg:table-cell">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php if (empty($items)): ?>
            <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-slate-400">No payments found.</td></tr>
            <?php else: ?>
            <?php foreach ($items as $p): ?>
            <?php $c = ['success'=>'bg-emerald-100 text-emerald-700','failed'=>'bg-red-100 text-red-700','pending'=>'bg-amber-100 text-amber-700','abandoned'=>'bg-slate-100 text-slate-500'][$p['status'] ?? ''] ?? 'bg-slate-100 text-slate-500'; ?>
            <tr class="hover:bg-slate-50">
                <td class="px-5 py-3 font-mono text-xs"><?= e($p['reference'] ?? '') ?></td>
                <td class="px-5 py-3">
                    <div class="font-semibold"><?= e($p['full_name'] ?? '') ?></div>
                    <div class="text-xs text-slate-400"><?= e($p['registration_code'] ?? '') ?></div>
                </td>
                <td class="px-5 py-3 capitalize hidden sm:table-cell"><?= e($p['gateway'] ?? '') ?></td>
                <td class="px-5 py-3 text-right font-semibold">₦<?= e(number_format((float)($p['amount'] ?? 0))) ?></td>
                <td class="px-5 py-3 text-center"><span class="rounded-full px-2.5 py-0.5 text-xs font-bold <?= e($c) ?>"><?= e(ucfirst($p['status'] ?? '')) ?></span></td>
                <td class="px-5 py-3 text-slate-400 hidden lg:table-cell"><?= ! empty($p['created_at']) ? date('d M Y', strtotime($p['created_at'])) : '' ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php if (($total ?? 0) > ($perPage ?? 20)): ?>
<p class="mt-3 text-sm text-slate-400">Showing <?= count($items ?? []) ?> of <?= number_format($total ?? 0) ?> payments</p>
<?php endif; ?>
