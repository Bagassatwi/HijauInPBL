<div class="flex items-center gap-space-md p-space-sm bg-surface-container-low rounded-xl">
    <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-bold">
        <?= htmlspecialchars($location['number'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
    </div>
    <div class="flex flex-col">
        <span class="font-headline-sm text-headline-sm text-on-surface"><?= htmlspecialchars($location['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
        <span class="font-body-sm text-body-sm text-tertiary"><?= htmlspecialchars($location['activity'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
    </div>
</div>
