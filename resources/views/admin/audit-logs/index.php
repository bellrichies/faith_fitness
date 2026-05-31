<!-- Filters -->
<form method="GET" class="mb-5 flex flex-wrap gap-3">
    <select name="user_id" class="rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none">
        <option value="">All Users</option>
        <?php foreach ($users ?? [] as $u): ?>
        <option value="<?= e((string)$u['id']) ?>" <?= ($filters['user_id'] ?? '') === (string)$u['id'] ? 'selected' : '' ?>><?= e($u['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="text" name="action" value="<?= e($filters['action'] ?? '') ?>" placeholder="Action keyword…"
        class="rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none">
    <input type="date" name="date_from" value="<?= e($filters['date_from'] ?? '') ?>" class="rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none">
    <input type="date" name="date_to"   value="<?= e($filters['date_to'] ?? '') ?>"   class="rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none">
    <button type="submit" class="rounded-xl bg-[#0f3d2e] px-4 py-2 text-sm font-bold text-white hover:bg-[#166b51] transition">Filter</button>
    <a href="/admin/audit-logs" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Clear</a>
</form>

<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-slate-100 text-sm">
        <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-5 py-3 text-left">When</th>
                <th class="px-5 py-3 text-left">User</th>
                <th class="px-5 py-3 text-left">Action</th>
                <th class="px-5 py-3 text-left hidden md:table-cell">Entity</th>
                <th class="px-5 py-3 text-left hidden lg:table-cell">IP</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php if (empty($items)): ?>
            <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-slate-400">No audit log entries found.</td></tr>
            <?php else: ?>
            <?php foreach ($items as $log): ?>
            <tr class="hover:bg-slate-50">
                <td class="px-5 py-3 text-xs text-slate-400 whitespace-nowrap"><?= ! empty($log['created_at']) ? date('d M Y H:i:s', strtotime($log['created_at'])) : '' ?></td>
                <td class="px-5 py-3 text-slate-700"><?= e($log['user_name'] ?? '—') ?></td>
                <td class="px-5 py-3 font-mono text-xs text-[#0f3d2e] font-semibold"><?= e($log['action'] ?? '') ?></td>
                <td class="px-5 py-3 text-slate-500 hidden md:table-cell">
                    <?php if (! empty($log['entity_type'])): ?>
                    <?= e($log['entity_type']) ?><?= ! empty($log['entity_id']) ? ' #' . e((string)$log['entity_id']) : '' ?>
                    <?php else: ?>—<?php endif; ?>
                </td>
                <td class="px-5 py-3 text-xs text-slate-400 hidden lg:table-cell"><?= e($log['ip_address'] ?? '—') ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<p class="mt-3 text-sm text-slate-400">Total: <?= number_format($total ?? 0) ?> events</p>
