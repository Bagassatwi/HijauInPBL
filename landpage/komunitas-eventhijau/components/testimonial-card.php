<div class="bg-surface-container-lowest rounded-2xl p-space-xl shadow-sm flex flex-col justify-between">
    <p class="font-body-md text-body-md text-on-surface-variant italic">
        <?= htmlspecialchars($testimonial['quote'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
    </p>
    <div class="flex items-center gap-space-md mt-space-lg pt-space-md bg-surface-container-low/40 rounded-xl p-space-sm">
        <img loading="lazy" class="w-12 h-12 rounded-full object-cover shrink-0"
            data-alt="<?= htmlspecialchars($testimonial['alt'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
            src="<?= htmlspecialchars($testimonial['image'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" />
        <div class="flex flex-col min-w-0">
            <span class="font-headline-sm text-headline-sm text-on-surface truncate"><?= htmlspecialchars($testimonial['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
            <div class="flex items-center text-primary-container text-[16px]">
                <?php for ($star = 0; $star < 5; $star++): ?>
                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</div>
