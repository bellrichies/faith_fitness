<?php if (! empty($success)): ?>
<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-700"><?= e($success) ?></div>
<?php endif; ?>
<div class="grid gap-6 lg:grid-cols-2">
    <!-- Package list -->
    <div>
        <h1 class="mb-4 text-xl font-black text-[#17211f]">Ticket Packages</h1>
        <div class="space-y-4">
            <?php foreach ($packages ?? [] as $pkg): ?>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" x-data="{ editing: false }">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-black text-[#17211f]"><?= e($pkg['name']) ?></p>
                        <p class="text-xl font-black text-[#0f3d2e]">₦<?= e(number_format((float)$pkg['price'])) ?></p>
                        <p class="text-xs text-slate-400">slug: <?= e($pkg['slug']) ?></p>
                    </div>
                    <div class="flex flex-col gap-2 items-end">
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-bold <?= $pkg['is_active'] ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                            <?= $pkg['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                        <div class="flex gap-2">
                            <button @click="editing = !editing" class="text-xs font-semibold text-[#0f3d2e] hover:underline">Edit</button>
                            <form method="POST" action="/admin/tickets/<?= e((string)$pkg['id']) ?>/toggle">
                                <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                                <button type="submit" class="text-xs font-semibold text-slate-500 hover:underline">
                                    <?= $pkg['is_active'] ? 'Deactivate' : 'Activate' ?>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <form x-show="editing" x-cloak @submit.prevent method="POST" action="/admin/tickets/<?= e((string)$pkg['id']) ?>" class="mt-4 space-y-3">
                    <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="text" name="name" value="<?= e($pkg['name']) ?>" class="block w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none" placeholder="Package name">
                    <input type="number" name="price" value="<?= e((string)(float)$pkg['price']) ?>" step="0.01" class="block w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-[#0f3d2e] focus:outline-none" placeholder="Price">
                    <input type="hidden" name="slug" value="<?= e($pkg['slug']) ?>">
                    <button type="submit" class="rounded-xl bg-[#0f3d2e] px-5 py-2 text-sm font-black text-white hover:bg-[#166b51]">Save</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <!-- Add new -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-black text-[#17211f]">Add New Package</h2>
        <form method="POST" action="/admin/tickets" class="space-y-4">
            <input type="hidden" name="_csrf_token" value="<?= e(csrf_token()) ?>">
            <div>
                <label class="block text-sm font-semibold text-slate-700">Name</label>
                <input type="text" name="name" required class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0f3d2e] focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Slug (URL-safe)</label>
                <input type="text" name="slug" required pattern="[a-z0-9\-]+" class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0f3d2e] focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Price (NGN)</label>
                <input type="number" name="price" required step="0.01" min="0" class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0f3d2e] focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Benefits (one per line)</label>
                <textarea name="benefits" rows="4" class="mt-1 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0f3d2e] focus:outline-none"></textarea>
            </div>
            <button type="submit" class="rounded-xl bg-[#0f3d2e] px-6 py-2.5 font-black text-white hover:bg-[#166b51] transition">Create Package</button>
        </form>
    </div>
</div>
