<?php if ($totalPages > 1): ?>
    <?php
    $pageStart = max(1, $currentPage - 2);
    $pageEnd = min($totalPages, $currentPage + 2);
    ?>
    <nav class="flex items-center justify-center gap-1.5 pt-4" aria-label="<?= htmlspecialchars($paginationLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        <?php if ($currentPage > 1): ?>
            <a href="<?= htmlspecialchars($paginationUrl($currentPage - 1), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                class="w-10 h-10 rounded-xl bg-surface-container-lowest text-on-surface hover:bg-surface-container flex items-center justify-center transition-colors shadow-sm"
                aria-label="Halaman sebelumnya">
                <span class="material-symbols-outlined text-lg">chevron_left</span>
            </a>
        <?php endif; ?>
        <?php for ($pageNumber = $pageStart; $pageNumber <= $pageEnd; $pageNumber++): ?>
            <a href="<?= htmlspecialchars($paginationUrl($pageNumber), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                class="w-10 h-10 rounded-xl <?= $pageNumber === $currentPage ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface hover:bg-surface-container' ?> font-label-lg text-label-lg font-bold flex items-center justify-center shadow-sm"
                <?= $pageNumber === $currentPage ? 'aria-current="page"' : '' ?>>
                <?= $pageNumber ?>
            </a>
        <?php endfor; ?>
        <?php if ($currentPage < $totalPages): ?>
            <a href="<?= htmlspecialchars($paginationUrl($currentPage + 1), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                class="w-10 h-10 rounded-xl bg-surface-container-lowest text-on-surface hover:bg-surface-container flex items-center justify-center transition-colors shadow-sm"
                aria-label="Halaman berikutnya">
                <span class="material-symbols-outlined text-lg">chevron_right</span>
            </a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
