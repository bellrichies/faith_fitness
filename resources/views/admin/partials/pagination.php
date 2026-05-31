<?php
/**
 * Reusable admin pagination control.
 *
 * Expects:
 *   $page      int    current page (1-based)
 *   $perPage   int    records per page
 *   $total     int    total records
 *   $filters   array  active filters/search to preserve in links (optional)
 *   $baseUrl   string path to link to (optional; defaults to current path)
 *   $perPageOptions array (optional)
 */
$page    = max(1, (int) ($page ?? 1));
$perPage = max(1, (int) ($perPage ?? 20));
$total   = max(0, (int) ($total ?? 0));
$filters = array_filter($filters ?? [], static fn ($v) => $v !== '' && $v !== null);
$baseUrl = $baseUrl ?? strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$perPageOptions = $perPageOptions ?? [10, 20, 50, 100];

$totalPages = max(1, (int) ceil($total / $perPage));
$page       = min($page, $totalPages);
$from       = $total === 0 ? 0 : (($page - 1) * $perPage) + 1;
$to         = min($total, $page * $perPage);

/** Build a URL preserving filters + per_page, overriding given params. */
$buildUrl = static function (array $overrides) use ($baseUrl, $filters, $perPage): string {
    $params = array_merge($filters, ['per_page' => $perPage], $overrides);
    $params = array_filter($params, static fn ($v) => $v !== '' && $v !== null);
    return $baseUrl . '?' . http_build_query($params);
};

// Compact page-number window
$window = 2;
$start  = max(1, $page - $window);
$end    = min($totalPages, $page + $window);
?>
<nav class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between" aria-label="Pagination">
    <!-- Summary + per-page selector -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-5">
        <p class="text-sm text-[#6B7280]">
            <?php if ($total === 0): ?>
                No records found
            <?php else: ?>
                Showing <span class="font-semibold text-[#111]"><?= e((string) $from) ?>–<?= e((string) $to) ?></span>
                of <span class="font-semibold text-[#111]"><?= e(number_format($total)) ?></span>
            <?php endif; ?>
        </p>
        <div class="flex items-center gap-2 text-sm">
            <label for="per_page_select" class="text-[#6B7280]">Per page</label>
            <select id="per_page_select" class="a-sel" style="width:auto;height:36px;padding:0 1.75rem 0 .625rem"
                    onchange="window.location.href=this.value">
                <?php foreach ($perPageOptions as $opt): ?>
                <option value="<?= e($buildUrl(['per_page' => $opt, 'page' => 1])) ?>" <?= $perPage === $opt ? 'selected' : '' ?>><?= e((string) $opt) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Page navigation -->
    <?php if ($totalPages > 1): ?>
    <div class="flex items-center gap-1">
        <!-- Prev -->
        <?php if ($page > 1): ?>
        <a href="<?= e($buildUrl(['page' => $page - 1])) ?>" rel="prev"
           class="inline-flex h-9 items-center gap-1 rounded-lg border border-[#E5E7EB] bg-white px-3 text-sm font-semibold text-[#374151] hover:bg-[#F4F5F7] transition" aria-label="Previous page">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
            <span class="hidden sm:inline">Prev</span>
        </a>
        <?php else: ?>
        <span class="inline-flex h-9 items-center gap-1 rounded-lg border border-[#EDEFF2] bg-[#F9FAFB] px-3 text-sm font-semibold text-[#C5CAD1] cursor-not-allowed" aria-disabled="true">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
            <span class="hidden sm:inline">Prev</span>
        </span>
        <?php endif; ?>

        <!-- First + ellipsis -->
        <?php if ($start > 1): ?>
        <a href="<?= e($buildUrl(['page' => 1])) ?>" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#E5E7EB] bg-white text-sm font-semibold text-[#374151] hover:bg-[#F4F5F7] transition">1</a>
        <?php if ($start > 2): ?><span class="px-1 text-[#9CA3AF]">…</span><?php endif; ?>
        <?php endif; ?>

        <!-- Window -->
        <?php for ($p = $start; $p <= $end; $p++): ?>
        <?php if ($p === $page): ?>
        <span aria-current="page" class="flex h-9 min-w-9 items-center justify-center rounded-lg bg-[#22C55E] px-2 text-sm font-bold text-black"><?= $p ?></span>
        <?php else: ?>
        <a href="<?= e($buildUrl(['page' => $p])) ?>" class="flex h-9 min-w-9 items-center justify-center rounded-lg border border-[#E5E7EB] bg-white px-2 text-sm font-semibold text-[#374151] hover:bg-[#F4F5F7] transition"><?= $p ?></a>
        <?php endif; ?>
        <?php endfor; ?>

        <!-- Last + ellipsis -->
        <?php if ($end < $totalPages): ?>
        <?php if ($end < $totalPages - 1): ?><span class="px-1 text-[#9CA3AF]">…</span><?php endif; ?>
        <a href="<?= e($buildUrl(['page' => $totalPages])) ?>" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#E5E7EB] bg-white text-sm font-semibold text-[#374151] hover:bg-[#F4F5F7] transition"><?= $totalPages ?></a>
        <?php endif; ?>

        <!-- Next -->
        <?php if ($page < $totalPages): ?>
        <a href="<?= e($buildUrl(['page' => $page + 1])) ?>" rel="next"
           class="inline-flex h-9 items-center gap-1 rounded-lg border border-[#E5E7EB] bg-white px-3 text-sm font-semibold text-[#374151] hover:bg-[#F4F5F7] transition" aria-label="Next page">
            <span class="hidden sm:inline">Next</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
        </a>
        <?php else: ?>
        <span class="inline-flex h-9 items-center gap-1 rounded-lg border border-[#EDEFF2] bg-[#F9FAFB] px-3 text-sm font-semibold text-[#C5CAD1] cursor-not-allowed" aria-disabled="true">
            <span class="hidden sm:inline">Next</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
        </span>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <p class="text-xs text-[#9CA3AF]">Page <?= e((string) $page) ?> of <?= e((string) $totalPages) ?></p>
    <?php endif; ?>
</nav>
