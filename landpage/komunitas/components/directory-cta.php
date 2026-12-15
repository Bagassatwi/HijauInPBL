<div class="relative w-full rounded-2xl bg-primary text-on-primary overflow-hidden p-space-lg md:p-space-xl shadow-md mt-space-md">
    <div class="absolute -right-16 -top-16 w-64 h-64 bg-primary-fixed/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -left-12 -bottom-12 w-48 h-48 bg-secondary-fixed/10 rounded-full blur-2xl pointer-events-none"></div>
    <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="space-y-1.5 max-w-xl">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-surface-container-lowest/15 flex items-center justify-center text-primary-fixed">
                    <span class="material-symbols-outlined text-base">group_add</span>
                </span>
                <h3 class="text-headline-md font-headline-md font-bold text-on-primary tracking-tight">
                    <?= htmlspecialchars($directoryCtaTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                </h3>
            </div>
            <p class="text-body-sm font-body-sm text-on-primary-container leading-relaxed">
                <?= htmlspecialchars($directoryCtaDescription, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </p>
        </div>
        <div class="flex-shrink-0">
            <a class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-surface-container-lowest text-primary hover:bg-secondary-container hover:text-on-secondary-container font-label-lg text-label-lg font-bold transition-all shadow-sm active:scale-95 whitespace-nowrap"
                href="<?= htmlspecialchars($directoryCtaUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                <span class="material-symbols-outlined text-xl">add_circle</span>
                <span><?= htmlspecialchars($directoryCtaButton, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
            </a>
        </div>
    </div>
</div>
