<?php if (! empty($success)): ?>
<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-700"><?= e($success) ?></div>
<?php endif; ?>
<div class="grid gap-6 lg:grid-cols-2">
    <div>
        <h1 class="mb-4 text-xl font-black text-[#17211f]">Media Items (<?= count($mediaItems ?? []) ?>)</h1>
        <div class="space-y-3">
            <?php foreach ($mediaItems ?? [] as $item): ?>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm" x-data="{ open: false }">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-600 uppercase"><?= e($item['media_type']) ?></span>
                            <p class="font-semibold text-sm"><?= e($item['title']) ?></p>
                        </div>
                        <p class="mt-0.5 text-xs text-slate-400">Sort: <?= e((string)$item['sort_order']) ?></p>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <span class="rounded-full px-2 py-0.5 text-xs font-bold <?= $item['is_active'] ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>"><?= $item['is_active'] ? 'Active' : 'Hidden' ?></span>
                        <button @click="open = !open" class="text-xs font-semibold text-[#0f3d2e] hover:underline">Edit</button>
                        <form method="POST" action="/admin/media/<?= e((string)$item['id']) ?>/delete" onsubmit="return confirm('Delete this media item?')">
                            <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                            <button type="submit" class="text-xs font-semibold text-red-500 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
                <form x-show="open" x-cloak method="POST" action="/admin/media/<?= e((string)$item['id']) ?>" class="mt-3 space-y-3">
                    <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="text" name="title" value="<?= e($item['title']) ?>" class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:outline-none" placeholder="Title">
                    <select name="media_type" class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:outline-none">
                        <option value="video" <?= $item['media_type'] === 'video' ? 'selected' : '' ?>>Video</option>
                        <option value="image" <?= $item['media_type'] === 'image' ? 'selected' : '' ?>>Image</option>
                    </select>
                    <input type="url" name="url" value="<?= e($item['url'] ?? '') ?>" class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:outline-none" placeholder="URL (for images or direct video links)">
                    <input type="number" name="sort_order" value="<?= e((string)$item['sort_order']) ?>" class="w-24 rounded-xl border border-slate-300 px-3 py-2 text-sm focus:outline-none" placeholder="Order">
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?= $item['is_active'] ? 'checked' : '' ?> class="rounded"> Active</label>
                    <button type="submit" class="rounded-xl bg-[#0f3d2e] px-5 py-2 text-sm font-black text-white hover:bg-[#166b51]">Update</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-black text-[#17211f]">Add Media Item</h2>
        <form method="POST" action="/admin/media" class="space-y-4">
            <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
            <div>
                <label class="block text-sm font-semibold text-slate-700">Title</label>
                <input type="text" name="title" required class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0f3d2e] focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Description</label>
                <textarea name="description" rows="2" class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0f3d2e] focus:outline-none"></textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Type</label>
                <select name="media_type" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-[#0f3d2e] focus:outline-none">
                    <option value="video">Video</option>
                    <option value="image">Image</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">URL</label>
                <input type="url" name="url" class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0f3d2e] focus:outline-none" placeholder="https://...">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Category</label>
                <input type="text" name="category" class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0f3d2e] focus:outline-none" placeholder="e.g. promotional">
            </div>
            <div class="flex gap-4">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked class="rounded"> Active</label>
                <input type="number" name="sort_order" value="0" class="w-24 rounded-xl border border-slate-300 px-3 py-2 text-sm focus:outline-none" placeholder="Order">
            </div>
            <button type="submit" class="rounded-xl bg-[#0f3d2e] px-6 py-2.5 font-black text-white hover:bg-[#166b51] transition">Add Media</button>
        </form>
    </div>
</div>
