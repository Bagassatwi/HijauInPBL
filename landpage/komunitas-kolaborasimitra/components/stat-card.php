<div class="flex items-center gap-space-sm p-space-xs">
    <div class="w-12 h-12 rounded-full bg-secondary-container/60 flex items-center justify-center text-primary shrink-0">
        <span class="material-symbols-outlined text-[26px]"><?= htmlspecialchars($stat['icon'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
    </div>
    <div>
        <div class="font-metric-num text-headline-md text-on-surface"><?= htmlspecialchars($stat['value'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
        <div class="font-body-sm text-body-sm text-on-surface-variant"><?= htmlspecialchars($stat['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
    </div>
</div>
