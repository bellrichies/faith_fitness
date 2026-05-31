<?php
$reg  = $registration ?? [];
$role = $adminRole ?? 'checkin_staff';
$csrfToken = csrf_token();
$statusColors = ['paid'=>'text-emerald-600','checked_in'=>'text-teal-600','pending_payment'=>'text-amber-600','payment_processing'=>'text-blue-600','failed'=>'text-red-600','cancelled'=>'text-slate-500'];
$color = $statusColors[$reg['status'] ?? ''] ?? 'text-slate-500';
?>
<div class="mb-5">
    <a href="/admin/registrations" class="text-sm font-semibold text-[#0f3d2e] hover:underline">← Back to Registrations</a>
</div>

<div class="grid gap-6 lg:grid-cols-3">
    <!-- Main details -->
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-xl font-black text-[#17211f]"><?= e($reg['full_name'] ?? '') ?></h1>
                    <p class="mt-1 font-mono text-sm font-bold text-[#0f3d2e]"><?= e($reg['registration_code'] ?? '') ?></p>
                </div>
                <span class="rounded-full border px-3 py-1 text-sm font-bold <?= e($color) ?> border-current">
                    <?= e(ucwords(str_replace('_',' ',$reg['status'] ?? ''))) ?>
                </span>
            </div>

            <dl class="mt-6 grid gap-3 sm:grid-cols-2">
                <?php
                $fields = [
                    'Email'        => $reg['email'] ?? '',
                    'Phone'        => $reg['phone'] ?? '',
                    'Package'      => $reg['package_name'] ?? '',
                    'Amount'       => '₦'.number_format((float)($reg['amount'] ?? 0)).' NGN',
                    'Gender'       => $reg['gender'] ?? '—',
                    'Age Range'    => $reg['age_range'] ?? '—',
                    'Fitness Level'=> $reg['fitness_level'] ?? '—',
                    'Registered'   => ! empty($reg['created_at']) ? date('d M Y, H:i', strtotime($reg['created_at'])) : '—',
                    'Paid At'      => ! empty($reg['paid_at']) ? date('d M Y, H:i', strtotime($reg['paid_at'])) : '—',
                ];
                if (in_array($role, ['super_admin','event_manager'], true)) {
                    $fields['Emergency Contact'] = $reg['emergency_contact'] ?? '—';
                }
                foreach ($fields as $label => $value):
                ?>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400"><?= e($label) ?></dt>
                    <dd class="mt-0.5 text-sm font-semibold text-slate-700"><?= e((string)$value) ?></dd>
                </div>
                <?php endforeach; ?>
            </dl>

            <?php if (in_array($role, ['super_admin','event_manager'], true) && ! empty($reg['medical_note'])): ?>
            <div class="mt-4 rounded-xl bg-amber-50 border border-amber-100 px-4 py-3">
                <p class="text-xs font-bold uppercase tracking-wider text-amber-600">Medical Note</p>
                <p class="mt-1 text-sm text-amber-800"><?= e($reg['medical_note']) ?></p>
            </div>
            <?php endif; ?>

            <!-- Consent timestamps -->
            <div class="mt-4 grid gap-2 sm:grid-cols-3 text-xs text-slate-400">
                <div>Waiver: <?= ! empty($reg['waiver_accepted_at']) ? '<span class="text-emerald-600 font-semibold">Accepted</span>' : '<span class="text-red-500">Not accepted</span>' ?></div>
                <div>Privacy: <?= ! empty($reg['privacy_consent_at']) ? '<span class="text-emerald-600 font-semibold">Accepted</span>' : '<span class="text-red-500">Not captured</span>' ?></div>
                <div>Comms: <?= ! empty($reg['consent_accepted_at']) ? '<span class="text-emerald-600 font-semibold">Yes</span>' : '<span class="text-slate-400">No</span>' ?></div>
            </div>
        </div>

        <!-- Payments -->
        <?php if (! empty($payments)): ?>
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 font-black text-[#17211f]">Payment Attempts</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm divide-y divide-slate-100">
                    <thead class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="pb-2 text-left">Reference</th>
                            <th class="pb-2 text-left">Gateway</th>
                            <th class="pb-2 text-right">Amount</th>
                            <th class="pb-2 text-center">Status</th>
                            <th class="pb-2 text-left">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php foreach ($payments as $pay): ?>
                        <?php $pc = ['success'=>'text-emerald-600','failed'=>'text-red-500','pending'=>'text-amber-600','abandoned'=>'text-slate-400'][$pay['status']] ?? 'text-slate-500'; ?>
                        <tr>
                            <td class="py-2 font-mono text-xs"><?= e($pay['reference'] ?? '') ?></td>
                            <td class="py-2 capitalize"><?= e($pay['gateway'] ?? '') ?></td>
                            <td class="py-2 text-right">₦<?= e(number_format((float)($pay['amount'] ?? 0))) ?></td>
                            <td class="py-2 text-center"><span class="font-bold <?= e($pc) ?>"><?= e(ucfirst($pay['status'] ?? '')) ?></span></td>
                            <td class="py-2 text-slate-400"><?= ! empty($pay['created_at']) ? date('d M Y', strtotime($pay['created_at'])) : '' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Actions sidebar -->
    <div class="space-y-4">
        <?php if (($reg['status'] ?? '') === 'paid' && in_array($role, ['super_admin','event_manager','checkin_staff'], true)): ?>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-3 font-black text-[#17211f]">Check-In</h2>
            <form method="POST" action="/admin/registrations/<?= e((string)$reg['id']) ?>/check-in"
                  onsubmit="return confirm('Check in <?= e(addslashes($reg['full_name'] ?? '')) ?>?')">
                <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
                <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 font-bold text-white hover:bg-emerald-700 transition focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2">
                    Mark as Checked In
                </button>
            </form>
        </div>
        <?php endif; ?>

        <?php if (in_array($role, ['super_admin','event_manager'], true)): ?>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-3 font-black text-[#17211f]">Update Status</h2>
            <form method="POST" action="/admin/registrations/<?= e((string)$reg['id']) ?>/status"
                  onsubmit="return confirm('Change registration status?')">
                <input type="hidden" name="_csrf_token" value="<?= e($csrfToken) ?>">
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none">
                    <?php foreach (['pending_payment','paid','failed','cancelled'] as $s): ?>
                    <option value="<?= e($s) ?>" <?= ($reg['status'] ?? '') === $s ? 'selected' : '' ?>><?= e(ucwords(str_replace('_',' ',$s))) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="mt-3 w-full rounded-xl border border-slate-300 px-4 py-2 text-sm font-bold text-slate-600 hover:bg-slate-50 transition">Update</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</div>
