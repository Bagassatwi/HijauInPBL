<?php

require_once APP_DIR . '/dashboard/layout/layoutopen.php';
require_once APP_DIR . '/utils/connection.php';
require_once __DIR__ . '/services/community.php';

$userId = $_SESSION['user']['id'] ?? '';
?>

<div class="mx-auto flex w-full min-w-0 flex-col gap-6">
  <div class="lg:grid-cols-3 grid grid-cols-1 gap-6">
    <?php require_once __DIR__ . '/component/community-tabs.php'; ?>
    <?php require_once __DIR__ . '/component/community-summary.php'; ?>
  </div>
</div>


<?php require_once __DIR__ . '/component/community-create-modal.php'; ?>

<?php include_once APP_DIR . '/dashboard/layout/layoutclose.php'; ?>