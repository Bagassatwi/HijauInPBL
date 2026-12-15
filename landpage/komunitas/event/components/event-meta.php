<div>
    <div class="flex items-center gap-1.5 text-xs text-hijau-800 font-semibold mb-1">
        <i class="<?= htmlspecialchars($eventMeta['icon'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"></i>
        <span><?= htmlspecialchars($eventMeta['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
    </div>
    <div class="text-xs font-semibold <?= htmlspecialchars($eventMeta['value_class'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        <?= htmlspecialchars($eventMeta['value'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
    </div>
</div>
