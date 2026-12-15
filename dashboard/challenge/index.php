<?php
require_once APP_DIR . '/dashboard/layout/layoutopen.php';
require_once APP_DIR . '/utils/connection.php';
require_once __DIR__ . '/services/challenge.php';
require_once APP_DIR . '/utils/supabaseHelper.php';

$userId = $_SESSION['user']['id'] ?? null;
if (!$userId) {
  header('Location: /login.php');
  exit;
}

try {
  $pdo->beginTransaction();
  syncChallengeProgress($pdo, (string)$userId);
  $pdo->commit();
} catch (Throwable $e) {
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }
}

$tagColorMap = [
  'Kebiasaan' => 'bg-[#E8F5E9] text-[#11773D]',
  'Penghematan' => 'bg-[#E3F2FD] text-[#2196F3]',
  'Transportasi' => 'bg-[#E8F5E9] text-[#11773D]',
  'Lingkungan' => 'bg-[#E8F5E9] text-[#11773D]',
  'default' => 'bg-[#E8F5E9] text-[#11773D]',
];

$badgeImageMap = [
  'eco warrior' => '/assets/challange/ecowarrior.webp',
  'water saver' => '/assets/challange/water-saver.webp',
  'green starter' => '/assets/challange/green.webp',
  'earth lover' => '/assets/challange/earth.webp',
  'eco hero' => '/assets/challange/ecowarrior.webp',
  'energy saver' => '/assets/challange/listrik.webp',
  'plastic free' => '/assets/challange/30hari.webp',
  'default' => '/assets/challange/ecowarrior.webp',
];

$monthMap = [
  'January' => 'Januari',
  'February' => 'Februari',
  'March' => 'Maret',
  'April' => 'April',
  'May' => 'Mei',
  'June' => 'Juni',
  'July' => 'Juli',
  'August' => 'Agustus',
  'September' => 'September',
  'October' => 'Oktober',
  'November' => 'November',
  'December' => 'Desember',
];

$formatIndoDate = function (?string $dateString): string {
  if (empty($dateString)) {
    return 'Belum ada tanggal';
  }
  global $monthMap;

  $date = new DateTimeImmutable($dateString);
  $formatted = $date->format('d F Y');
  return strtr($formatted, $monthMap);
};

$normalizeBadgeKey = function (string $value): string {
  $normalized = strtolower(trim($value));
  $normalized = preg_replace('/[-_]+/', ' ', $normalized);
  $normalized = preg_replace('/\s+/', ' ', $normalized);
  return trim($normalized);
};
$challengeResponse = supabaseRequestRPC('f_get_challenges_with_user_progress', HttpMethod::Get, [
  'p_user_id' => (string) $userId,
]);
$challengeRows = [];
foreach ($challengeResponse as $challengeRow) {
  $challengeRows[] = array_merge($challengeRow, [
    'challenge_id' => $challengeRow['id'],
  ]);
}

$activeChallenges = [];
$allChallenges = [];
$completedChallenges = [];

foreach ($challengeRows as $row) {
  $title = trim((string) ($row['title'] ?? 'Challenge'));
  $description = trim((string) ($row['description'] ?? 'Ikuti challenge ini untuk meningkatkan dampak positifmu.'));
  $image = !empty($row['image']) ? $row['image'] : '/assets/challange/30hari.webp';
  $rewardPoint = (int) ($row['reward_point'] ?? 0);
  $duration = max(1, (int) ($row['duration'] ?? 30));
  $progress = (int) ($row['progress'] ?? 0);
  $target = max(1, (int) ($row['target'] ?? $duration));
  $status = strtolower((string) ($row['status'] ?? ''));
  $tag = trim((string) ($row['tag'] ?? 'Kebiasaan'));
  $badgeName = trim((string) ($row['reward_badge_name'] ?? 'Eco Warrior'));
  $badgeKey = $normalizeBadgeKey($badgeName);
  $badgeImage = !empty($row['reward_badge_image'])
    ? (string) $row['reward_badge_image']
    : ($badgeImageMap[$badgeKey] ?? $badgeImageMap['default']);
  $tagColor = $tagColorMap[$tag] ?? $tagColorMap['default'];
  $percent = min(100, (int) round(($progress / max(1, $target)) * 100));

  $allChallengeItem = [
    'challengeId' => (string) ($row['challenge_id'] ?? ''),
    'joined' => $status !== '',
    'status' => $status,
    'image' => $image,
    'title' => $title,
    'tag' => $tag,
    'tagColor' => $tagColor,
    'desc' => $description,
    'current' => (string) min($progress, $target),
    'total' => (string) $target,
    'percent' => $percent . '%',
    'point' => (string) $rewardPoint,
    'badge' => $badgeName ?: 'Eco Warrior',
    'badgeImage' => $badgeImage,
  ];

  $allChallenges[] = $allChallengeItem;

  if ($status === 'active') {
    $activeChallenges[] = [
      'challengeId' => (string) ($row['challenge_id'] ?? ''),
      'image' => $image,
      'title' => $title,
      'desc' => $description,
      'progress' => min($progress, $target) . ' / ' . $target . ' Hari',
      'percent' => $percent . '%',
      'point' => (string) $rewardPoint,
      'currentCount' => (string) min($progress, $target),
      'totalDays' => (string) $target,
      'pointLabel' => $rewardPoint . ' XP',
      'badge' => $badgeName ?: 'Eco Warrior',
      'badgeImage' => $badgeImage,
    ];
  }

  if ($status === 'completed') {
    $completedChallenges[] = [
      'image' => $image,
      'title' => $title,
      'desc' => $description,
      'date' => 'Selesai pada ' . $formatIndoDate((string) ($row['completed_at'] ?? '')),
      'point' => (string) $rewardPoint,
      'badge' => $badgeName ?: 'Eco Warrior',
      'badgeImage' => $badgeImage,
    ];
  }
}

if (empty($activeChallenges) && !empty($allChallenges)) {
  $activeChallenges = [];
}

if (empty($completedChallenges) && !empty($allChallenges)) {
  $completedChallenges = [];
}

$featuredChallenge = $activeChallenges[0] ?? null;
$chartStart = new DateTimeImmutable('today -6 days');
$chartEnd = new DateTimeImmutable('tomorrow');
$weeklyActivityRows = supabaseRequest('eco_actions', HttpMethod::Get, [
  'select' => 'point,activity_date',
  'user_id' => EQUALS((string) $userId),
  'activity_date' => GREATER_THAN_OR_EQUAL($chartStart->format('Y-m-d 00:00:00')),
  'and' => '(activity_date.lt.' . $chartEnd->format('Y-m-d 00:00:00') . ')',
]);
$weeklyPointsByDay = [];
foreach ($weeklyActivityRows as $activity) {
  if (empty($activity['activity_date'])) {
    continue;
  }
  $activityDay = date('Y-m-d', strtotime((string) $activity['activity_date']));
  $weeklyPointsByDay[$activityDay] = ($weeklyPointsByDay[$activityDay] ?? 0) + (int) ($activity['point'] ?? 0);
}

$weeklyChartData = [];
$dayMap = [
  'Mon' => 'Sen',
  'Tue' => 'Sel',
  'Wed' => 'Rab',
  'Thu' => 'Kam',
  'Fri' => 'Jum',
  'Sat' => 'Sab',
  'Sun' => 'Min',
];

for ($dayOffset = 0; $dayOffset < 7; $dayOffset++) {
  $date = $chartStart->modify('+' . $dayOffset . ' days');
  $weeklyChartData[] = [
    'day' => $dayMap[$date->format('D')] ?? 'Sen',
    'value' => $weeklyPointsByDay[$date->format('Y-m-d')] ?? 0,
  ];
}
$userBadgeRows = supabaseRequestRPC('f_get_user_badges', HttpMethod::Get, [
  'p_user_id' => (string) $userId,
  'p_limit' => 4,
]);
$userBadges = array_map(function (array $row): array {
  return ['name' => $row['name'] ?? null, 'image' => $row['image'] ?? null];
}, $userBadgeRows);

if (empty($userBadges)) {
  $userBadges = [
    ['name' => 'Eco Warrior', 'image' => '/assets/challange/ecowarrior.webp'],
    ['name' => 'Water Saver', 'image' => '/assets/challange/water-saver.webp'],
    ['name' => 'Green Starter', 'image' => '/assets/challange/green.webp'],
    ['name' => 'Earth Lover', 'image' => '/assets/challange/earth.webp'],
  ];
}

$weeklyTotalPoints = array_sum(array_column($weeklyChartData, 'value'));
$completedChallengeTotalPoints = array_sum(array_map(function ($item) {
  return (int) ($item['point'] ?? 0);
}, $completedChallenges));
$completedChallengeCount = count($completedChallenges);
$userBadgeCount = count($userBadges);
?>

<div class="mx-auto flex w-full min-w-0 flex-col gap-6">
  <div class="lg:grid-cols-3 grid grid-cols-1 gap-6">
    <div class="lg:col-span-2 flex flex-col gap-6">
      <div class="rounded-3xl flex flex-col flex-1 p-6 bg-white shadow-sm">
        <?php include __DIR__ . '/component/tab-nav.php'; ?>
        <?php include __DIR__ . '/component/challenge-active.php'; ?>
        <?php include __DIR__ . '/component/challenge-all.php'; ?>
        <?php include __DIR__ . '/component/challenge-completed.php'; ?>
      </div>
    </div>

    <div class="lg:col-span-1 flex flex-col gap-6">
      <?php include __DIR__ . '/component/challenge-summary.php'; ?>
      <?php include __DIR__ . '/component/challenge-weekly-progress.php'; ?>
      <?php include __DIR__ . '/component/challenge-badges.php'; ?>
      <?php include __DIR__ . '/component/challenge-tips.php'; ?>
    </div>
  </div>
</div>

<script src="/dashboard/challenge/component/js/challenge.js" defer></script>

<?php include_once APP_DIR . '/dashboard/layout/layoutclose.php'; ?>