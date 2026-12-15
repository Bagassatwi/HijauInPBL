<?php

require_once APP_DIR . '/dashboard/layout/layoutopen.php';
require_once APP_DIR . '/utils/connection.php';
require_once dirname(__DIR__) . '/services/community.php';

$userId = (string) ($_SESSION['user']['id'] ?? '');
?>

<div class="z-10 flex w-full min-w-0 flex-col gap-6">
  <!-- Navigation -->
  <a href="/dashboard/komunitas/index.php" class="hover:text-[#11773D] w-max flex items-center gap-3 text-base font-bold text-gray-800 transition-colors">
    ⬅ Kembali ke Komunitas
  </a>

  <?php require_once __DIR__ . '/component/community-detail-header.php'; ?>
<!-- Main Grid Layout -->
  <div class="lg:grid-cols-3 grid grid-cols-1 gap-6">
    <?php require_once __DIR__ . '/component/community-detail-tabs.php'; ?>
    <?php require_once __DIR__ . '/component/community-detail-sidebar.php'; ?>
  </div>
</div>


<?php include_once APP_DIR . '/dashboard/layout/layoutclose.php'; ?>