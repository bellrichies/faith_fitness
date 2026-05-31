<?php $s = $settings ?? []; ?>
<?php if (! empty($success)): ?>
<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-700" role="status"><?= e($success) ?></div>
<?php endif; ?>
<div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm max-w-2xl">
    <h1 class="mb-6 text-xl font-black text-[#17211f]">Event Settings</h1>
    <form method="POST" action="/admin/settings" class="space-y-5">
        <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
        <?php
        $fields = [
            ['name'=>'event_name',      'label'=>'Event Name',        'type'=>'text'],
            ['name'=>'tagline',         'label'=>'Tagline',           'type'=>'text'],
            ['name'=>'description',     'label'=>'Description',       'type'=>'textarea'],
            ['name'=>'event_date',      'label'=>'Event Date',        'type'=>'date'],
            ['name'=>'event_time',      'label'=>'Event Time',        'type'=>'time'],
            ['name'=>'venue',           'label'=>'Venue',             'type'=>'text'],
            ['name'=>'contact_phone',   'label'=>'Contact Phone',     'type'=>'tel'],
            ['name'=>'contact_email',   'label'=>'Contact Email',     'type'=>'email'],
            ['name'=>'whatsapp_group_url','label'=>'WhatsApp Group URL (shown to paid attendees only)', 'type'=>'url'],
            ['name'=>'capacity',        'label'=>'Capacity (optional)','type'=>'number'],
        ];
        foreach ($fields as $f):
        ?>
        <div>
            <label for="<?= e($f['name']) ?>" class="block text-sm font-semibold text-slate-700"><?= e($f['label']) ?></label>
            <?php if ($f['type'] === 'textarea'): ?>
            <textarea id="<?= e($f['name']) ?>" name="<?= e($f['name']) ?>" rows="3"
                class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0f3d2e] focus:outline-none focus:ring-1 focus:ring-[#0f3d2e]"><?= e($s[$f['name']] ?? '') ?></textarea>
            <?php else: ?>
            <input type="<?= e($f['type']) ?>" id="<?= e($f['name']) ?>" name="<?= e($f['name']) ?>" value="<?= e($s[$f['name']] ?? '') ?>"
                class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0f3d2e] focus:outline-none focus:ring-1 focus:ring-[#0f3d2e]">
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
        <div>
            <label for="sales_status" class="block text-sm font-semibold text-slate-700">Sales Status</label>
            <select id="sales_status" name="sales_status" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-[#0f3d2e] focus:outline-none focus:ring-1 focus:ring-[#0f3d2e]">
                <?php foreach (['draft','pre_launch','open','paused','closed','sold_out'] as $st): ?>
                <option value="<?= e($st) ?>" <?= ($s['sales_status'] ?? 'open') === $st ? 'selected' : '' ?>><?= e(ucwords(str_replace('_',' ',$st))) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="rounded-xl bg-[#0f3d2e] px-7 py-3 font-black text-white hover:bg-[#166b51] transition focus:outline-none focus:ring-2 focus:ring-[#0f3d2e] focus:ring-offset-2">
            Save Settings
        </button>
    </form>
</div>
