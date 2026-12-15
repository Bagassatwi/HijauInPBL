<div class="flex items-center gap-3.5 md:px-4">
    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-hijau-700 flex items-center justify-center shrink-0">
        <i class="<?= htmlspecialchars($quickStat['icon'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"></i>
    </div>
    <div class="<?= htmlspecialchars($quickStat['value_container_class'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        <div class="<?= htmlspecialchars($quickStat['value_class'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
            <?= htmlspecialchars($quickStat['value'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </div>
        <div class="text-xs text-gray-500"><?= htmlspecialchars($quickStat['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
    </div>
</div>
