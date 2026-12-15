<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col items-center text-center gap-space-sm relative group hover:-translate-y-1 transition-transform">
    <div class="w-12 h-12 rounded-full bg-primary-container text-on-primary-container font-headline-sm text-headline-sm flex items-center justify-center shadow-sm">
        <?= (int) $stepNumber ?>
    </div>
    <div class="w-10 h-10 rounded-full bg-secondary-container/50 flex items-center justify-center text-primary">
        <span class="material-symbols-outlined text-[22px]"><?= htmlspecialchars($step['icon'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
    </div>
    <h4 class="font-headline-sm text-headline-sm text-on-surface"><?= htmlspecialchars($step['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h4>
    <p class="font-body-sm text-body-sm text-on-surface-variant">
        <?= htmlspecialchars($step['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
    </p>
</div>
