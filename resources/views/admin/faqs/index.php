<?php if (! empty($success)): ?>
<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-700"><?= e($success) ?></div>
<?php endif; ?>
<div class="grid gap-6 lg:grid-cols-2">
    <div>
        <h1 class="mb-4 text-xl font-black text-[#17211f]">FAQs (<?= count($faqs ?? []) ?>)</h1>
        <div class="space-y-3">
            <?php foreach ($faqs ?? [] as $faq): ?>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm" x-data="{ open: false }">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex-1">
                        <p class="font-semibold text-sm"><?= e($faq['question']) ?></p>
                        <p class="mt-1 text-xs text-slate-400 line-clamp-2"><?= e($faq['answer']) ?></p>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <span class="rounded-full px-2 py-0.5 text-xs font-bold <?= $faq['is_active'] ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>"><?= $faq['is_active'] ? 'Active' : 'Hidden' ?></span>
                        <button @click="open = !open" class="text-xs font-semibold text-[#0f3d2e] hover:underline">Edit</button>
                    </div>
                </div>
                <form x-show="open" x-cloak method="POST" action="/admin/faqs/<?= e((string)$faq['id']) ?>" class="mt-3 space-y-3">
                    <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                    <textarea name="question" rows="2" class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none"><?= e($faq['question']) ?></textarea>
                    <textarea name="answer" rows="3" class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none"><?= e($faq['answer']) ?></textarea>
                    <div class="flex gap-3">
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="is_active" value="1" <?= $faq['is_active'] ? 'checked' : '' ?> class="rounded">
                            Active
                        </label>
                        <input type="number" name="sort_order" value="<?= e((string)$faq['sort_order']) ?>" class="w-20 rounded-xl border border-slate-300 px-3 py-1 text-sm focus:outline-none" placeholder="Order">
                    </div>
                    <button type="submit" class="rounded-xl bg-[#0f3d2e] px-5 py-2 text-sm font-black text-white hover:bg-[#166b51]">Update</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-black text-[#17211f]">Add FAQ</h2>
        <form method="POST" action="/admin/faqs" class="space-y-4">
            <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
            <div>
                <label class="block text-sm font-semibold text-slate-700">Question</label>
                <textarea name="question" rows="2" required class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0f3d2e] focus:outline-none"></textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Answer</label>
                <textarea name="answer" rows="3" required class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0f3d2e] focus:outline-none"></textarea>
            </div>
            <button type="submit" class="rounded-xl bg-[#0f3d2e] px-6 py-2.5 font-black text-white hover:bg-[#166b51] transition">Add FAQ</button>
        </form>
    </div>
</div>
