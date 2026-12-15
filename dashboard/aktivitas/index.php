<?php

require_once APP_DIR . '/dashboard/layout/layoutopen.php';
require_once APP_DIR . '/utils/connection.php';
require_once __DIR__ . '/services/activity.php';

$userId = $_SESSION['user']['id'] ?? '';

// backfillActivityImpactEstimates($userId);
$activities = getAllActivities($userId);
$categories = getCategories($pdo);
$impactEstimateByTitle = [];
foreach (
  [
    'Membawa Tumbler' => 'Kebiasaan',
    'Naik Transportasi Umum' => 'Transportasi',
    'Hemat Air 20 Liter' => 'Penghematan',
    'Matikan Lampu 1 Jam' => 'Penghematan',
    'Pilah Sampah' => 'Lingkungan',
    'Menanam Pohon' => 'Lingkungan',
  ] as $title => $categoryName
) {
  $impactEstimateByTitle[$title] = estimateActivityImpact($categoryName, $title);
}

$activityImageMap = [
  'Membawa Tumbler'        => '/assets/tumbler.webp',
  'Naik Transportasi Umum' => '/assets/bus.webp',
  'Hemat Air 20 Liter'     => '/assets/air.webp',
  'Matikan Lampu 1 Jam'    => '/assets/lampu.webp',
  'Pilah Sampah'           => '/assets/sampah.webp',
  'Menanam Pohon'          => '/assets/menanampohon.webp',
];

$badgeColorMap = [
  'Kebiasaan'    => ['bg' => 'bg-[#EEF8F0]', 'text' => 'text-[#11773D]'],
  'Transportasi' => ['bg' => 'bg-[#EEF8F0]', 'text' => 'text-[#11773D]'],
  'Penghematan'  => ['bg' => 'bg-[#F1F9FC]', 'text' => 'text-[#286FBD]'],
  'Lingkungan'   => ['bg' => 'bg-[#EEF8F0]', 'text' => 'text-[#11773D]'],
];

$groupedActivities = [];
foreach ($activities as $act) {
  $dateKey = date('d F Y', strtotime($act['activity_date']));
  $groupedActivities[$dateKey][] = $act;
}

$userXp = getUserXp($pdo, $userId);
$dailyTarget = 200;
$todayPoints = array_sum(array_map(fn($activity) => (int)($activity['point'] ?? 0), array_filter($activities, fn($activity) => !empty($activity['activity_date']) && date('Y-m-d', strtotime($activity['activity_date'])) === date('Y-m-d'))));
$targetPercentage = min(100, round(($todayPoints / $dailyTarget) * 100));
$dashOffset = 301.6 - (301.6 * $targetPercentage / 100);
$categoryStats = [];

foreach ($categories as $category) {
  $categoryName = $category['name'] ?? 'Umum';
  $categoryStats[$categoryName] = [
    'icon' => $category['icon'] ?: '/assets/tumbler.webp',
    'count' => 0,
  ];
}

foreach ($activities as $act) {
  $catName = $act['category_name'] ?? 'Umum';
  if (!isset($categoryStats[$catName])) {
    $categoryStats[$catName] = [
      'icon' => '/assets/tumbler.webp',
      'count' => 0,
    ];
  }

  $categoryStats[$catName]['count']++;
}

$totalCategoryActions = array_sum(array_column($categoryStats, 'count'));
$weeklyInsight = getWeeklyActivityInsight($pdo, $userId);
?>

<div class="mx-auto flex min-w-0 flex-col gap-6">
  <div class="grid z-100 grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="flex min-w-0 flex-col gap-6 lg:col-span-2">
      <?php require_once __DIR__ . '/component/aktivitas-catat-aksi.php'; ?>
      <?php require_once __DIR__ . '/component/aktivitas-riwayat-aktivitas.php'; ?>
    </div>

    <div class="flex min-w-0 flex-col gap-6 lg:col-span-1">
      <?php require_once __DIR__ . '/component/aktivitas-ringkasan-aktivitas.php'; ?>
      <?php require_once __DIR__ . '/component/aktivitas-insight-minggu-ini.php'; ?>
      <?php require_once __DIR__ . '/component/aktivitas-kategori-aktivitas.php'; ?>
    </div>
  </div>
</div>

<!-- Modal Create Activity -->
<?php require_once __DIR__ . '/component/aktivitas-create-modal.php'; ?>

<dialog id="activityDetailModal" class="m-auto w-[min(90vw,36rem)] max-w-xl rounded-[28px] border-0 bg-transparent p-0 backdrop:bg-black/40">
  <div class="w-full max-w-xl bg-white p-6 pt-0 shadow-2xl max-h-[75dvh] overflow-y-scroll rounded-[28px]">
    <div class="mb-5 flex items-start justify-between gap-4 pt-6 top-0 sticky bg-inherit">
      <div>
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#11773D]">Detail Aktivitas</p>
        <h3 id="activityDetailTitle" class="mt-2 text-2xl font-bold text-[#101828]">Membawa Tumbler</h3>
      </div>
      <button type="button" class="rounded-full border-2 text-xl border-gray-200 text-gray-500 hover:bg-gray-50" data-close-dialog>✕</button>
    </div>

    <div id="activityDetailProofWrapper" class="mb-5 hidden overflow-hidden rounded-2xl border border-gray-200 bg-gray-50">
      <img loading="lazy" id="activityDetailProof" src="" alt="Bukti aktivitas" class="hidden h-64 w-full object-contain" />
      <div id="activityDetailProofPlaceholder" class="hidden h-64 w-full items-center justify-center bg-[#F7FBF8] text-center text-[#667085]">
        <div>
          <div class="mb-3 text-4xl">📷</div>
          <p class="font-semibold text-[#344054]">Tidak ada foto bukti</p>
          <p class="mt-1 text-sm">Aktivitas ini tidak dilengkapi dengan foto.</p>
        </div>
      </div>
    </div>

    <div class="mb-5 flex items-center justify-between rounded-2xl bg-[#F7FBF8] p-4">
      <div>
        <p class="text-sm text-[#667085]">Kategori</p>
        <p id="activityDetailCategory" class="mt-1 text-base font-semibold text-[#101828]">Kebiasaan</p>
      </div>
      <div class="text-right">
        <p class="text-sm text-[#667085]">XP</p>
        <p id="activityDetailPoint" class="mt-1 text-xl font-bold text-[#11773D]">+20</p>
      </div>
    </div>

    <div class="space-y-4 text-[15px] text-[#344054]">
      <div class="flex items-center justify-between gap-4 rounded-2xl border border-gray-200 px-4 py-3">
        <span class="font-medium text-[#667085]">Tanggal</span>
        <span id="activityDetailDate" class="font-semibold">-</span>
      </div>
      <div class="flex items-center justify-between gap-4 rounded-2xl border border-gray-200 px-4 py-3">
        <span class="font-medium text-[#667085]">Waktu</span>
        <span id="activityDetailTime" class="font-semibold">-</span>
      </div>
      <div class="flex items-center justify-between gap-4 rounded-2xl border border-gray-200 px-4 py-3">
        <span class="font-medium text-[#667085]">Lokasi</span>
        <span id="activityDetailLocation" class="max-w-[60%] text-right font-semibold">-</span>
      </div>
      <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4">
        <p class="font-medium text-[#667085]">Deskripsi</p>
        <p id="activityDetailDescription" class="mt-2 leading-7 text-[#344054]">-</p>
      </div>
      <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4">
        <p class="font-medium text-[#667085]">Status Aktivitas</p>
        <p id="activityDetailMeta" class="mt-2 text-[#344054]">-</p>
      </div>
      <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4">
        <p class="font-medium text-[#667085]">Estimasi Dampak</p>
        <p id="activityDetailImpact" class="mt-2 text-[#344054]">-</p>
      </div>
    </div>
  </div>
</dialog>

<dialog id="categoryFilterModal" class="m-auto max-w-lg rounded-[28px] border-0 bg-transparent p-0 backdrop:bg-black/40">
  <div class="w-full max-w-lg rounded-[28px] bg-white p-6 shadow-2xl">
    <div class="mb-5 flex items-center justify-between gap-4">
      <div>
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#11773D]">Kategori</p>
        <h3 class="mt-2 text-2xl font-bold text-[#101828]">Pilih Kategori</h3>
      </div>
      <button type="button" class="rounded-full border border-gray-200 p-2 text-gray-500 hover:bg-gray-50" data-close-dialog>✕</button>
    </div>

    <div class="space-y-3">
      <button type="button" class="category-filter-option flex w-full items-center justify-between rounded-2xl border border-gray-200 px-4 py-3 text-left hover:border-[#11773D] hover:bg-[#F2FAF4]" data-category="semua">
        <span class="flex items-center gap-3">
          <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#EEF8F0]">🌿</span>
          <span class="font-semibold text-[#101828]">Semua Kategori</span>
        </span>
        <span class="text-sm text-[#667085]">Tampilkan semua</span>
      </button>

      <?php foreach ($categories as $category): ?>
        <?php $categoryName = $category['name'] ?? 'Umum'; ?>
        <button type="button" class="category-filter-option flex w-full items-center justify-between rounded-2xl border border-gray-200 px-4 py-3 text-left hover:border-[#11773D] hover:bg-[#F2FAF4]" data-category="<?= htmlspecialchars($categoryName) ?>">
          <span class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#EEF8F0]">
              <img loading="lazy" src="<?= htmlspecialchars($category['icon'] ?: '/assets/tumbler.webp') ?>" alt="<?= htmlspecialchars($categoryName) ?>" class="h-6 w-6 object-contain" />
            </span>
            <span class="font-semibold text-[#101828]"><?= htmlspecialchars($categoryName) ?></span>
          </span>
          <span class="text-sm text-[#667085]">
            <?= (int)($categoryStats[$categoryName]['count'] ?? 0) ?> aksi
          </span>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</dialog>

<script src="/dashboard/aktivitas/component/js/activity.js" defer></script>

<?php include_once APP_DIR . '/dashboard/layout/layoutclose.php'; ?>