<?php
$communityTags = $community['tags'];
if (is_string($communityTags)) {
    $communityTags = trim($communityTags, '{}');
    $communityTags = $communityTags === '' ? [] : str_getcsv($communityTags, ',', '"', '\\');
}
$communityTag = is_array($communityTags) && !empty($communityTags[0])
    ? trim((string) $communityTags[0], '"')
    : 'Lingkungan';
?>
<article class="group bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between">
    <div>
        <div class="relative w-full h-40 overflow-hidden bg-surface-container">
            <img loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                src="<?= htmlspecialchars($community['image'] ?: '/assets/dashboard-komunitas/bumi.webp', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($community['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20"></div>
            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-sm text-primary text-label-sm font-bold shadow-sm">
                <?= htmlspecialchars($communityTag, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </span>
        </div>
        <div class="p-4 space-y-2">
            <h2 class="text-body-md font-headline-sm font-bold text-on-surface truncate group-hover:text-primary transition-colors">
                <?= htmlspecialchars($community['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </h2>
            <div class="flex items-center gap-1.5 text-on-surface-variant text-body-sm">
                <span class="material-symbols-outlined text-sm text-secondary">location_on</span>
                <span class="truncate"><?= htmlspecialchars($community['city'] ?: 'Indonesia', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
            </div>
            <div class="flex items-center gap-3 pt-2 text-label-md text-on-surface-variant">
                <span class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm text-primary">group</span>
                    <strong class="text-on-surface"><?= number_format((int) $community['member_count'], 0, ',', '.') ?></strong> Anggota
                </span>
                <span class="text-outline-variant">•</span>
                <span class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm text-primary">event_available</span>
                    <strong class="text-on-surface"><?= number_format((int) $community['action_count'], 0, ',', '.') ?></strong> Aksi
                </span>
            </div>
        </div>
    </div>
    <div class="p-4 pt-0">
        <a href="/landpage/komunitas/detail?slug=<?= rawurlencode((string) $community['id']) ?>"
            class="w-full py-2 px-3 rounded-xl bg-surface-container text-primary font-label-lg text-label-lg font-semibold hover:bg-primary hover:text-on-primary transition-all duration-200 flex items-center justify-center gap-1.5">
            <span>Lihat Komunitas</span>
            <span class="material-symbols-outlined text-base">arrow_forward</span>
        </a>
    </div>
</article>
