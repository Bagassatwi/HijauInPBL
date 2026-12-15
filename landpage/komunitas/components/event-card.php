<?php
$eventDate = new DateTime($event['event_date']);
$eventDate->setTimezone(new DateTimeZone('Asia/Jakarta'));
?>
<article class="group bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between">
    <a href="/landpage/komunitas/event?slug=<?= rawurlencode((string) $event['id']) ?>" class="block">
        <div class="relative w-full h-40 overflow-hidden bg-surface-container">
            <img loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                src="<?= htmlspecialchars($event['image'] ?: '/assets/komunitas/aksi.webp', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($event['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20"></div>
            <span class="absolute top-3 left-3 max-w-[70%] truncate px-2.5 py-1 rounded-full bg-surface-container-lowest/90 text-primary text-label-sm font-bold shadow-sm">
                <?= htmlspecialchars($event['community_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </span>
            <span class="absolute bottom-3 left-3 rounded-lg bg-primary px-2.5 py-1 text-sm font-bold text-on-primary">
                <?= $eventDate->format('d') ?> <?= $eventMonthNames[(int) $eventDate->format('n')] ?>
            </span>
        </div>
        <div class="p-4 space-y-2">
            <h2 class="text-body-md font-headline-sm font-bold text-on-surface line-clamp-2 group-hover:text-primary transition-colors">
                <?= htmlspecialchars($event['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </h2>
            <div class="flex items-center gap-1.5 text-on-surface-variant text-body-sm">
                <span class="material-symbols-outlined text-sm text-secondary">location_on</span>
                <span class="truncate"><?= htmlspecialchars($event['location'] ?: $event['community_city'] ?: 'Lokasi belum ditentukan', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
            </div>
            <div class="flex items-center gap-1.5 text-on-surface-variant text-body-sm">
                <span class="material-symbols-outlined text-sm text-secondary">schedule</span>
                <span><?= htmlspecialchars($eventDate->format('H.i'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> WIB</span>
            </div>
            <div class="flex items-center gap-1.5 pt-1 text-label-md text-on-surface-variant">
                <span class="material-symbols-outlined text-sm text-primary">group</span>
                <strong class="text-on-surface"><?= number_format((int) $event['participant_count'], 0, ',', '.') ?></strong> Peserta
            </div>
        </div>
    </a>
    <div class="p-4 pt-0">
        <a href="/landpage/komunitas/event?slug=<?= rawurlencode((string) $event['id']) ?>"
            class="w-full py-2 px-3 rounded-xl bg-surface-container text-primary font-label-lg text-label-lg font-semibold hover:bg-primary hover:text-on-primary transition-all duration-200 flex items-center justify-center gap-1.5">
            <span>Lihat Kegiatan</span>
            <span class="material-symbols-outlined text-base">arrow_forward</span>
        </a>
    </div>
</article>
