<?php
$s    = $settings ?? [];
$tmpl = $templates ?? [];
$ctxt = $campaignTexts ?? [];
$anal = $analytics ?? [];
?>

<?php if (! empty($success)): ?>
<div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-700" role="status"><?= e($success) ?></div>
<?php endif; ?>
<?php if (! empty($error)): ?>
<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm font-semibold text-red-700" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<!-- ── Analytics Cards ──────────────────────────────────────── -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <?php
    $statCards = [
        ['Page Views',        $anal['page_views']       ?? 0, 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
        ['Photos Uploaded',   $anal['photos_uploaded']  ?? 0, 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['Frames Generated',  $anal['frames_generated'] ?? 0, 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z'],
        ['Downloads',         $anal['downloads']        ?? 0, 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4'],
        ['Share Clicks',      $anal['shares']           ?? 0, 'M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z'],
        ['Register Clicks',   $anal['register_clicks']  ?? 0, 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
        ['Gen → Download %',  ($anal['gen_to_download_pct'] ?? 0) . '%', 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
        ['DL → Register %',   ($anal['download_to_reg_pct'] ?? 0) . '%', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
    ];
    foreach ($statCards as [$label, $value, $iconPath]):
    ?>
    <div class="a-card p-4">
        <div class="flex items-start justify-between mb-2">
            <p class="text-xs font-semibold text-[#6B7280] uppercase tracking-wide"><?= e($label) ?></p>
            <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#22C55E]/10">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?= e($iconPath) ?>"/></svg>
            </div>
        </div>
        <p class="text-2xl font-black text-[#111] font-display"><?= e($value) ?></p>
    </div>
    <?php endforeach; ?>
</div>

<div class="grid lg:grid-cols-2 gap-6">

    <!-- ── Generator Settings ─────────────────────────────────── -->
    <div class="a-card p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-base font-black text-[#111]">Generator Settings</h2>
            <span class="badge <?= ($s['is_enabled'] ?? 1) ? 'b-green' : 'b-red' ?>">
                <?= ($s['is_enabled'] ?? 1) ? 'Enabled' : 'Disabled' ?>
            </span>
        </div>
        <form method="POST" action="/admin/selfie-frame/settings" class="space-y-4">
            <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">

            <div class="flex items-center justify-between rounded-xl border border-[#EDEFF2] p-3">
                <div>
                    <p class="text-sm font-semibold text-[#111]">Generator Enabled</p>
                    <p class="text-xs text-[#6B7280]">Allow visitors to use the selfie frame generator</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_enabled" value="1" class="sr-only peer" <?= ($s['is_enabled'] ?? 1) ? 'checked' : '' ?>>
                    <div class="w-10 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#22C55E]"></div>
                </label>
            </div>

            <div>
                <label class="a-lbl" for="sf-event-date">Event Date (display text)</label>
                <input class="a-inp" type="text" id="sf-event-date" name="event_date" value="<?= e($s['event_date'] ?? 'Saturday, July 18, 2026') ?>" placeholder="Saturday, July 18, 2026">
            </div>

            <div>
                <label class="a-lbl" for="sf-event-venue">Event Venue</label>
                <input class="a-inp" type="text" id="sf-event-venue" name="event_venue" value="<?= e($s['event_venue'] ?? '') ?>" placeholder="12/13 Phidel College Street, Idimu, Lagos">
            </div>

            <div>
                <label class="a-lbl" for="sf-website-url">Website URL (shown on frame)</label>
                <input class="a-inp" type="text" id="sf-website-url" name="website_url" value="<?= e($s['website_url'] ?? '') ?>" placeholder="faithfitness.cardinapoints.com.ng">
            </div>

            <div>
                <label class="a-lbl" for="sf-default-text">Default Campaign Text</label>
                <input class="a-inp" type="text" id="sf-default-text" name="default_campaign_text" value="<?= e($s['default_campaign_text'] ?? "I'M JOINING THE MOVEMENT") ?>" placeholder="I'M JOINING THE MOVEMENT">
            </div>

            <div class="flex items-center justify-between rounded-xl border border-[#EDEFF2] p-3">
                <div>
                    <p class="text-sm font-semibold text-[#111]">Allow Text Selection</p>
                    <p class="text-xs text-[#6B7280]">Let visitors choose their campaign message</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="allow_text_selection" value="1" class="sr-only peer" <?= ($s['allow_text_selection'] ?? 1) ? 'checked' : '' ?>>
                    <div class="w-10 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#22C55E]"></div>
                </label>
            </div>

            <button type="submit" class="a-btn a-btn-p w-full">Save Settings</button>
        </form>
    </div>

    <!-- ── Campaign Texts ─────────────────────────────────────── -->
    <div class="a-card p-6">
        <h2 class="text-base font-black text-[#111] mb-4">Campaign Texts</h2>

        <!-- Add new -->
        <form method="POST" action="/admin/selfie-frame/campaign-texts" class="flex gap-2 mb-4">
            <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
            <input class="a-inp flex-1" type="text" name="text" placeholder="I'M JOINING THE MOVEMENT" maxlength="255" required>
            <button type="submit" class="a-btn a-btn-p whitespace-nowrap">Add Text</button>
        </form>

        <!-- List -->
        <?php if (empty($ctxt)): ?>
        <p class="text-sm text-[#6B7280] py-4 text-center">No campaign texts yet. Add one above.</p>
        <?php else: ?>
        <div class="space-y-2 max-h-80 overflow-y-auto pr-1">
            <?php foreach ($ctxt as $ct): ?>
            <div class="flex items-center justify-between gap-2 rounded-lg border border-[#EDEFF2] px-3 py-2">
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-[#111] truncate"><?= e($ct['text']) ?></p>
                    <span class="badge <?= $ct['is_active'] ? 'b-green' : 'b-grey' ?> text-[10px]">
                        <?= $ct['is_active'] ? 'Active' : 'Inactive' ?>
                    </span>
                </div>
                <div class="flex gap-1.5 shrink-0">
                    <!-- Toggle -->
                    <form method="POST" action="/admin/selfie-frame/campaign-texts/<?= (int) $ct['id'] ?>">
                        <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="is_active" value="<?= $ct['is_active'] ? '0' : '1' ?>">
                        <button type="submit" class="a-btn a-btn-o text-[11px]" style="padding:.3rem .75rem" title="<?= $ct['is_active'] ? 'Disable' : 'Enable' ?>">
                            <?= $ct['is_active'] ? 'Disable' : 'Enable' ?>
                        </button>
                    </form>
                    <!-- Delete -->
                    <form method="POST" action="/admin/selfie-frame/campaign-texts/<?= (int) $ct['id'] ?>/delete" onsubmit="return confirm('Delete this campaign text?')">
                        <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                        <button type="submit" class="a-btn text-[11px]" style="padding:.3rem .75rem;background:#FEE2E2;color:#991B1B;border:none" aria-label="Delete campaign text">Delete</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ── Frame Templates ─────────────────────────────────────────── -->
<div class="a-card p-6 mt-6">
    <h2 class="text-base font-black text-[#111] mb-5">Frame Templates</h2>

    <!-- Upload form -->
    <form method="POST" action="/admin/selfie-frame/templates" enctype="multipart/form-data" class="mb-6 rounded-xl border border-dashed border-[#D1D5DB] p-5">
        <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
        <h3 class="text-sm font-bold text-[#374151] mb-3">Upload New Frame Overlay</h3>
        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label class="a-lbl" for="tpl-name">Template Name</label>
                <input class="a-inp" type="text" id="tpl-name" name="name" placeholder="Faith &amp; Fitness Rally 2026 Default" maxlength="150" required>
            </div>
            <div>
                <label class="a-lbl" for="tpl-overlay">Frame Overlay PNG</label>
                <input type="file" id="tpl-overlay" name="overlay" accept="image/png" required
                    class="block w-full text-sm text-[#374151] file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#22C55E]/10 file:text-[#16A34A] hover:file:bg-[#22C55E]/20 transition">
                <p class="text-[11px] text-[#6B7280] mt-1">PNG only &bull; Exactly 1080&times;1080 px &bull; Max 5&nbsp;MB</p>
            </div>
        </div>
        <button type="submit" class="a-btn a-btn-p mt-3">Upload Template</button>
    </form>

    <!-- Template list -->
    <?php if (empty($tmpl)): ?>
    <div class="rounded-xl border border-[#EDEFF2] p-6 text-center text-sm text-[#6B7280]">
        No frame templates uploaded yet. Upload a 1080&times;1080 transparent PNG overlay above.
    </div>
    <?php else: ?>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($tmpl as $t): ?>
        <div class="rounded-xl border <?= $t['is_active'] ? 'border-[#22C55E] ring-2 ring-[#22C55E]/20' : 'border-[#EDEFF2]' ?> p-4 relative">
            <?php if ($t['is_active']): ?>
            <span class="absolute top-3 right-3 badge b-green text-[10px]">Active</span>
            <?php endif; ?>

            <!-- Preview -->
            <div class="mb-3 h-24 rounded-lg bg-[#F4F5F7] flex items-center justify-center overflow-hidden">
                <?php
                $overlayUrl = '/assets/selfie-frames/templates/' . basename((string) ($t['overlay_path'] ?? ''));
                ?>
                <img src="<?= e($overlayUrl) ?>" alt="<?= e($t['name']) ?> preview"
                    class="max-h-full max-w-full object-contain"
                    onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                <div class="hidden h-full w-full items-center justify-center text-xs text-[#6B7280]">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                </div>
            </div>

            <p class="text-sm font-semibold text-[#111] mb-1 truncate" title="<?= e($t['name']) ?>"><?= e($t['name']) ?></p>
            <p class="text-xs text-[#6B7280] mb-3"><?= (int) $t['canvas_width'] ?>&times;<?= (int) $t['canvas_height'] ?> px</p>

            <div class="flex gap-1.5 flex-wrap">
                <?php if (! $t['is_active']): ?>
                <form method="POST" action="/admin/selfie-frame/templates/<?= (int) $t['id'] ?>/activate">
                    <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                    <button type="submit" class="a-btn a-btn-p text-[11px]" style="padding:.35rem .875rem">Set Active</button>
                </form>
                <?php endif; ?>
                <form method="POST" action="/admin/selfie-frame/templates/<?= (int) $t['id'] ?>/delete"
                    onsubmit="return confirm('Delete this template? This cannot be undone.')">
                    <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                    <button type="submit" class="a-btn text-[11px]" style="padding:.35rem .875rem;background:#FEE2E2;color:#991B1B;border:none" aria-label="Delete template">Delete</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
