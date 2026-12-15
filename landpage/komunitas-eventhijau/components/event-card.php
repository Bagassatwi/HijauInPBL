<article class="group bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col">
    <div class="relative h-48 w-full overflow-hidden bg-surface-container">
        <img loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            data-alt="<?= htmlspecialchars($eventCard['alt'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
            src="<?= htmlspecialchars($eventCard['image'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" />
        <div class="absolute top-3 left-3 bg-secondary-container text-on-secondary-container font-label-md text-label-md px-3 py-1 rounded-full flex items-center gap-1 shadow-sm">
            <span class="material-symbols-outlined text-[14px]"><?= htmlspecialchars($eventCard['icon'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
            <span><?= htmlspecialchars($eventCard['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
        </div>
        <div class="absolute top-3 right-3 bg-surface-container-lowest/90 backdrop-blur-md text-primary font-label-md text-label-md px-2.5 py-1 rounded-full">
            +<?= (int) $eventCard['points'] ?> Eco Poin
        </div>
    </div>
    <div class="p-space-lg flex-1 flex flex-col justify-between">
        <div>
            <div class="flex items-center gap-space-sm text-outline font-label-md text-label-md mb-2">
                <span class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px] text-primary">calendar_month</span>
                    <?= htmlspecialchars($eventCard['date'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                </span>
                <span>•</span>
                <span class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
                    <?= htmlspecialchars($eventCard['time'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                </span>
            </div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                <?= htmlspecialchars($eventCard['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-2 line-clamp-2">
                <?= htmlspecialchars($eventCard['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </p>
            <div class="flex items-center gap-1.5 text-tertiary font-body-sm text-body-sm mt-3">
                <span class="material-symbols-outlined text-[18px] text-secondary">location_on</span>
                <span class="truncate"><?= htmlspecialchars($eventCard['location'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
            </div>
        </div>
        <div class="pt-space-md mt-space-md bg-surface-container-low/50 -mx-space-lg px-space-lg pb-0">
            <div class="flex justify-between items-center text-label-md mb-1.5">
                <span class="text-tertiary">Kapasitas Peserta</span>
                <span class="font-bold <?= htmlspecialchars($eventCard['capacity_class'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                    <?= htmlspecialchars($eventCard['capacity'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                </span>
            </div>
            <div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
                <div class="bg-primary-container h-full rounded-full" style="width: <?= htmlspecialchars($eventCard['progress'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>%;"></div>
            </div>
            <div class="py-space-md flex items-center justify-between gap-space-sm">
                <div>
                    <span class="block text-outline text-[11px] uppercase tracking-wider">Tiket</span>
                    <span class="font-headline-sm text-headline-sm text-primary">Gratis</span>
                </div>
                <button class="inline-flex items-center gap-1.5 bg-primary-container hover:bg-primary text-on-primary font-label-lg text-label-lg px-space-lg py-2.5 rounded-full transition-all shadow-sm" type="button">
                    <span>Daftar Event</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </button>
            </div>
        </div>
    </div>
</article>
