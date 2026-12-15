<button type="button"
    class="<?= htmlspecialchars($registrationButtonClass, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
    data-event-id="<?= htmlspecialchars((string) $event['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <span><?= htmlspecialchars($registrationButtonText, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
    <i class="<?= htmlspecialchars($registrationButtonIcon, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"></i>
</button>
