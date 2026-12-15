<div class="flex items-center gap-space-md">
    <div class="w-12 h-12 rounded-full bg-secondary-container flex items-center justify-center text-primary shrink-0">
        <span class="material-symbols-outlined text-[24px]"><?= htmlspecialchars($metric['icon'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
    </div>
    <div class="flex flex-col min-w-0">
        <span class="font-metric-num text-metric-num text-on-surface"><?= htmlspecialchars($metric['value'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
        <span class="font-label-md text-label-md text-outline truncate"><?= htmlspecialchars($metric['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
    </div>
</div>
