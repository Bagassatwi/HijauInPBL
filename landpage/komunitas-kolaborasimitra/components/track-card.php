<div class="bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between gap-space-md">
    <div class="flex flex-col gap-space-sm">
        <div class="flex items-center justify-between">
            <div class="w-14 h-14 rounded-2xl bg-secondary-container/70 flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-[32px]"><?= htmlspecialchars($track['icon'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
            </div>
            <span class="px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-md text-[11px]">
                <?= htmlspecialchars($track['badge'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </span>
        </div>
        <h3 class="font-headline-md text-headline-md text-on-surface pt-space-xs">
            <?= htmlspecialchars($track['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </h3>
        <p class="font-body-md text-body-md text-on-surface-variant">
            <?= htmlspecialchars($track['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </p>
    </div>
    <div class="flex flex-col gap-space-xs pt-space-sm border-t-0">
        <?php foreach ($track['features'] as $feature): ?>
            <div class="flex items-center gap-2 text-primary font-body-sm text-body-sm">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                <span><?= htmlspecialchars($feature, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>
