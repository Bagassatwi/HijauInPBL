<?php

require_once __DIR__ . '/layout/layoutopen.php';
require_once APP_DIR . '/utils/connection.php';
require_once APP_DIR . '/utils/level.php';
require_once __DIR__ . '/aktivitas/services/activity.php';
require_once __DIR__ . '/challenge/services/challenge.php';
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
$userId = $_SESSION['user']['id'] ?? null;
if (!$userId) {
  header('Location: /login.php');
  exit();
}

// backfillActivityImpactEstimates($pdo, (string)$userId);
refreshUserEcoScore($pdo, (string)$userId);

try {
  $pdo->beginTransaction();
  syncChallengeProgress($pdo, (string)$userId);
  $pdo->commit();
} catch (Throwable $e) {
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }
}

$normalizeMissionText = function (string $value): string {
  $value = strtolower(trim($value));
  $value = preg_replace('/\s+/', ' ', $value);
  return str_replace(['-', '_'], ' ', $value);
};

$userStmt = $pdo->prepare("SELECT * FROM public.profiles WHERE id = :id LIMIT 1");
$userStmt->execute([':id' => $userId]);
$userProfile = $userStmt->fetch(PDO::FETCH_ASSOC) ?: [];

$fullName = $userProfile['full_name'] ?? ($_SESSION['user']['full_name'] ?? $_SESSION['user']['name'] ?? 'User');
$avatarUrl = !empty($userProfile['avatar_url']) ? $userProfile['avatar_url'] : '/assets/avatar.webp';
$ecoScore = (int) ($userProfile['eco_score'] ?? 0);
$xp = (int) ($userProfile['xp'] ?? 0);
$levels = getLevelsFromDatabase();
$levelInfo = getCurrentLevel($xp, $levels);
$level = (int) ($userProfile['level'] ?? $levelInfo['level'] ?? 1);
$streak = (int) ($userProfile['streak'] ?? 0);

$levelLabel = $levelInfo['title'] ?? 'Eco Guardian';
$progressInfo = getLevelProgress($xp, $levels);
$nextLevelXp = max(1, (int) ($progressInfo['nextXp'] ?? 100));
$xpProgressPercentage = $progressInfo['isMaxLevel'] ? 100 : min(100, round(($xp / max(1, $nextLevelXp)) * 100));

$todayStatsStmt = $pdo->prepare("
  SELECT
    COUNT(*) AS total_actions,
    COALESCE(SUM(point), 0) AS total_points,
    COALESCE(SUM(COALESCE(co2_saved, 0)), 0) AS co2_saved,
    COALESCE(SUM(COALESCE(water_saved, 0)), 0) AS water_saved,
    COALESCE(SUM(COALESCE(energy_saved, 0)), 0) AS energy_saved
  FROM public.eco_actions
  WHERE user_id = :user_id AND activity_date::date = CURRENT_DATE
");
$todayStatsStmt->execute([':user_id' => $userId]);
$todayStats = $todayStatsStmt->fetch(PDO::FETCH_ASSOC) ?: [
  'total_actions' => 0,
  'total_points' => 0,
  'co2_saved' => 0,
  'water_saved' => 0,
  'energy_saved' => 0,
];

$todayActionsCount = (int) ($todayStats['total_actions'] ?? 0);
$todayActionsTarget = 5;
$todayActionsPercent = min(100, round(($todayActionsCount / max(1, $todayActionsTarget)) * 100));

$weeklyStmt = $pdo->prepare("
  WITH last7 AS (
    SELECT generate_series(CURRENT_DATE - INTERVAL '6 days', CURRENT_DATE, INTERVAL '1 day')::date AS activity_day
  )
  SELECT
    last7.activity_day AS day,
    COALESCE(SUM(e.point), 0) AS eco,
    COALESCE(SUM(COALESCE(e.co2_saved, 0)), 0) AS co2
  FROM last7
  LEFT JOIN public.eco_actions e
    ON e.user_id = :user_id AND e.activity_date::date = last7.activity_day
  GROUP BY last7.activity_day
  ORDER BY last7.activity_day ASC
");
$weeklyStmt->execute([':user_id' => $userId]);
$weeklyRows = $weeklyStmt->fetchAll(PDO::FETCH_ASSOC);

$dayMap = [
  'Mon' => 'Sen',
  'Tue' => 'Sel',
  'Wed' => 'Rab',
  'Thu' => 'Kam',
  'Fri' => 'Jum',
  'Sat' => 'Sab',
  'Sun' => 'Min',
];

$chartData = [];
foreach ($weeklyRows as $row) {
  $date = $row['day'] ?? null;
  $chartData[] = [
    'day' => $dayMap[date('D', strtotime($date))] ?? 'Sen',
    'eco' => (int) ($row['eco'] ?? 0),
    'co2' => (float) ($row['co2'] ?? 0),
  ];
}

if (count($chartData) < 7) {
  $filledData = [];
  $cursor = new DateTimeImmutable('-6 days');
  foreach ($chartData as $item) {
    $filledData[] = $item;
    $cursor = $cursor->modify('+1 day');
  }

  while (count($filledData) < 7) {
    $filledData[] = [
      'day' => $dayMap[$cursor->format('D')] ?? $cursor->format('D'),
      'eco' => 0,
      'co2' => 0,
    ];
    $cursor = $cursor->modify('+1 day');
  }
  $chartData = $filledData;
}

$recentActionsStmt = $pdo->prepare("
  SELECT *
  FROM public.eco_actions
  WHERE user_id = :user_id
  ORDER BY activity_date DESC
  LIMIT 5
");
$recentActionsStmt->execute([':user_id' => $userId]);
$recentActions = $recentActionsStmt->fetchAll(PDO::FETCH_ASSOC);

$missionSeeds = [
  ['title' => 'Membawa tumbler', 'point' => '+20'],
  ['title' => 'Matikan lampu 1 jam', 'point' => '+20'],
  ['title' => 'Naik transportasi umum', 'point' => '+30'],
  ['title' => 'Hemat air 20 liter', 'point' => '+20'],
  ['title' => 'Menanam pohon', 'point' => '+50'],
];

$completedMissionTitles = [];
foreach ($recentActions as $action) {
  $completedMissionTitles[] = $normalizeMissionText((string) ($action['title'] ?? ''));
}

$missions = [];
foreach ($missionSeeds as $mission) {
  $missions[] = [
    'title' => $mission['title'],
    'point' => $mission['point'],
    'done' => in_array($normalizeMissionText($mission['title']), $completedMissionTitles, true),
  ];
}

$activityIconMap = [
  'membawa tumbler' => '/assets/tumbler.webp',
  'naik transportasi umum' => '/assets/bus.webp',
  'hemat air 20 liter' => '/assets/air.webp',
  'matikan lampu 1 jam' => '/assets/dashboard/lampu.webp',
  'pilah sampah' => '/assets/sampah.webp',
  'menanam pohon' => '/assets/pohon.webp',
  'tanam pohon' => '/assets/pohon.webp',
];

$latestActivities = [];
foreach (array_slice($recentActions, 0, 3) as $activity) {
  $title = trim((string) ($activity['title'] ?? 'Aktivitas baru'));
  $normalizedTitle = $normalizeMissionText($title);

  $latestActivities[] = [
    'title' => $title,
    'point' => (int) ($activity['point'] ?? 0),
    'time' => date('d.m H:i', strtotime((string) ($activity['activity_date'] ?? date('Y-m-d H:i:s')))),
    'icon' => $activityIconMap[$normalizedTitle] ?? '/assets/tumbler.webp',
  ];
}

$activeChallengeStmt = $pdo->prepare("
  SELECT
    uc.progress,
    uc.target,
    uc.status,
    ch.title,
    ch.image,
    ch.reward_point,
    ch.duration
  FROM public.user_challenges uc
  JOIN public.challenges ch ON ch.id = uc.challenge_id
  WHERE uc.user_id = :user_id AND uc.status = 'active'
  ORDER BY uc.joined_at DESC
  LIMIT 1
");
$activeChallengeStmt->execute([':user_id' => $userId]);
$activeChallenge = $activeChallengeStmt->fetch(PDO::FETCH_ASSOC);

if ($activeChallenge) {
  $challengeTitle = (string) ($activeChallenge['title'] ?? 'Challenge aktif');
  $challengeImage = !empty($activeChallenge['image']) ? $activeChallenge['image'] : null;
  $challengeProgress = (int) ($activeChallenge['progress'] ?? 0);
  $challengeTarget = max(1, (int) ($activeChallenge['target'] ?? $activeChallenge['duration'] ?? 30));
  $challengePercent = min(100, round(($challengeProgress / $challengeTarget) * 100));
  $challengeReward = (int) ($activeChallenge['reward_point'] ?? 500);
  $challengeDayText = $challengeTarget > 0 ? "Hari <span class='font-bold text-[#11773D]'>" . min($challengeProgress, $challengeTarget) . "</span> / " . $challengeTarget : 'Belum dimulai';
} else {
  $challengeTitle = 'Belum ada challenge aktif';
  $challengeImage = null;
  $challengeProgress = 0;
  $challengeTarget = 1;
  $challengePercent = 0;
  $challengeReward = 0;
  $challengeDayText = "Belum ada challenge";
}

$badgeStmt = $pdo->prepare("
  SELECT b.name, b.image
  FROM public.user_badges ub
  JOIN public.badges b ON b.id = ub.badge_id
  WHERE ub.user_id = :user_id
  ORDER BY ub.earned_at DESC
  LIMIT 4
");
$badgeStmt->execute([':user_id' => $userId]);
$badges = $badgeStmt->fetchAll(PDO::FETCH_ASSOC);

$badgeFallback = [
  ['name' => 'Eco Warrior', 'image' => '/assets/dashboard/ecowarrior.webp'],
  ['name' => 'Plastic Free', 'image' => '/assets/dashboard/plastic-free.webp'],
  ['name' => 'Water Saver', 'image' => '/assets/dashboard/water-saver.webp'],
  ['name' => 'Earth Lover', 'image' => '/assets/dashboard/earth.webp'],
];

if (empty($badges)) {
  $badges = $badgeFallback;
}

$usageText = $todayActionsCount > 0
  ? 'Kamu sudah menorehkan aksi hijau hari ini.'
  : 'Mulai hari ini dengan satu aksi hijau kecil!';
?>

<div class="flex flex-col w-full min-w-0 gap-6 mx-auto">
  <div class="sm:grid-cols-12 *:col-span-1 grid grid-cols-1 gap-4">
    <!-- Eco Score -->
    <div class="rounded-3xl sm:p-6 2xl:col-span-4 lg:col-span-7 xl:col-span-5 sm:col-span-8 min-w-0 p-4 bg-white shadow-sm">
      <div class="sm:flex-row flex flex-col h-full gap-5">
        <div class="sm:pr-4 lg:pr-6 flex flex-col justify-between flex-1 min-w-0">
          <div class="flex items-center gap-2">
            <h3 class="text-[22px] font-semibold text-[#101828]">Eco Score</h3>
            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#EEF8F0]">
              <svg class="w-4.5 h-4.5 text-[#11773D]" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17 8C8 10 59 16.17 3.82 22 2c0 0 1.34-3.52 2.66-5.83C4.4 12.08 7.37 7.02 12 5c5.33-2.33 10-1 10-1s-1.33 2.33-5 4z" />
              </svg>
            </div>
          </div>

          <div class="mt-6">
            <h2 class="text-4xl font-semibold leading-none text-[#11773D] sm:text-[64px]"><?= number_format($ecoScore, 0, ',', '.') ?></h2>
            <p class="mt-3 text-[18px] font-medium text-[#667085]">Skor profil • terpisah dari XP</p>
          </div>
        </div>
        <div class="hidden w-px bg-[#EAECF0] sm:block"></div>
        <div class="sm:w-45 sm:shrink-0 sm:pl-4 lg:pl-6 flex flex-col items-center justify-between w-full gap-4">
          <div class="text-center">
            <p class="text-[18px] font-semibold text-[#667085]">Level</p>
            <p class="mt-1 text-[20px] font-bold text-[#11773D]"><?= htmlspecialchars($levelLabel) ?></p>
          </div>

          <div class="relative mt-4">
            <img loading="lazy" src="/assets/dashboard/ecoguardian.webp" alt="Eco Guardian" class="w-22.5 h-30 object-contain" />
            <div class="absolute -bottom-2 left-1/2 flex h-7 w-7 -translate-x-1/2 items-center justify-center rounded-full bg-[#11773D] text-[12px] font-bold text-white">
              <?= (int) $level ?>
            </div>
          </div>

          <div class="w-full mt-5">
            <div class="h-2.5 overflow-hidden rounded-full bg-[#DCE7DE]">
              <div class="h-full rounded-full bg-[#11773D]" style="width: <?= $xpProgressPercentage ?>%;"></div>
            </div>
            <p class="mt-3 text-center text-[18px] font-semibold text-[#475467]">
              <?php if ($progressInfo['isMaxLevel']): ?>
                MAX • <?= number_format($xp, 0, ',', '.') ?> XP
              <?php else: ?>
                <?= number_format($xp, 0, ',', '.') ?> / <?= number_format($nextLevelXp, 0, ',', '.') ?> XP
              <?php endif; ?>
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Aksi Hari Ini -->
    <div class="rounded-3xl sm:p-6 lg:col-span-5 xl:col-span-3 2xl:col-span-2 sm:col-span-4 min-w-0 p-4 bg-white shadow-sm">
      <div class="flex items-center gap-3 mb-8">
        <svg class="h-7 w-7 text-[#11773D]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <h3 class="text-[22px] font-semibold text-[#101828]">Aksi Hari Ini</h3>
      </div>

      <div>
        <div class="flex items-end gap-2">
          <span class="text-5xl font-bold leading-none text-[#11773D] sm:text-[58px]"><?= $todayActionsCount ?></span>
          <span class="text-5xl font-bold leading-none text-[#11773D] sm:text-[58px]">/ <?= $todayActionsTarget ?></span>
        </div>
        <p class="mt-3 text-[20px] font-semibold text-[#475467]">Selesai</p>

        <div class="mt-8 h-2.5 w-full overflow-hidden rounded-full bg-[#DFE7E2]">
          <div class="h-full rounded-full bg-[#11773D]" style="width: <?= $todayActionsPercent ?>%;"></div>
        </div>

        <p class="mt-7 text-[15px] font-medium text-[#667085]"><?= htmlspecialchars($usageText) ?> 💚</p>
      </div>
    </div>

    <!-- Dampak Hari Ini -->
    <div class="rounded-3xl sm:p-8 lg:col-span-8 xl:col-span-12 2xl:col-span-4 2xl:order-3 sm:col-span-8 flex flex-col justify-between order-4 min-w-0 gap-8 p-4 bg-white shadow-sm">
      <h3 class="flex items-center gap-2 text-lg font-semibold text-[#101828] sm:text-[22px]">
        <svg class="w-6 h-6 text-[#11773D]" fill="currentColor" viewBox="0 0 24 24">
          <path d="M17 8C8 10 59 16.17 3.82 22 2c0 0 1.34-3.52 2.66-5.83C4.4 12.08 7.37 7.02 12 5c5.33-2.33 10-1 10-1s-1.33 2.33-5 4z" />
        </svg>
        Dampak Hari Ini
      </h3>

      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 *:grid *:grid-rows-[1fr_1fr_auto] *:*:m-auto text-center">
        <div>
          <img loading="lazy" src="/assets/co2.webp" alt="CO2" class="h-15 w-15 object-contain mb-4" />
          <p class="text-[14px] font-medium text-[#667085]">CO₂ Dihindari</p>
          <p class="mt-3 text-[20px] font-bold text-[#11773D]"><?= number_format((float) ($todayStats['co2_saved'] ?? 0), 1, ',', '.') ?> kg</p>
        </div>

        <div>
          <img loading="lazy" src="/assets/air.webp" alt="Air" class="h-9.5 w-9.5 object-contain text-center" />
          <p class="text-[14px] font-medium text-[#667085]">Air Dihemat</p>
          <p class="mt-3 text-[20px] font-bold text-[#11773D]"><?= number_format((float) ($todayStats['water_saved'] ?? 0), 0, ',', '.') ?> L</p>
        </div>

        <div>
          <img loading="lazy" src="/assets/dashboard/petir.webp" alt="Energi" class="mb-4 h-9.5 w-9.5 object-contain" />
          <p class="text-[14px] font-medium text-[#667085]">Energi Dihemat</p>
          <p class="mt-3 text-[20px] font-bold text-[#11773D]"><?= number_format((float) ($todayStats['energy_saved'] ?? 0), 1, ',', '.') ?> kWh</p>
        </div>

        <div>
          <img loading="lazy" src="/assets/pohon.webp" alt="Pohon" class="h-15 w-15 object-contain mb-4" />
          <p class="text-[14px] font-medium text-[#667085]">Pohon Ditanam</p>
          <p class="mt-3 text-[20px] font-bold text-[#11773D]"><?= min(99, (int) round((float) ($todayStats['co2_saved'] ?? 0) / 1.2)) ?> Pohon</p>
        </div>
      </div>
    </div>

    <!-- Streak -->
    <div class="grid min-w-0 sm:grid-cols-2 grid-cols-1 2xl:col-span-2 rounded-3xl border border-[#EAECF0] sm:col-span-4 lg:col-span-4 order-3 2xl:order-4 bg-white p-4 shadow-sm sm:p-6">
      <div class="flex flex-col justify-between">
        <h3 class="flex items-center gap-2 text-[22px] font-semibold text-[#101828]">
          <svg class="w-6 h-6 text-[#FF8A00]" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 23c6.075 0 11-4.925 11-11 0-4.12-2.264-7.71-5.618-9.61-.417-.237-.946.035-.97.513-.15 2.94-1.895 5.485-4.412 6.643C10.66 4.975 8.12 2.37 8.082 2.33c-.34-.352-.924-.23-1.106.233C5.698 5.764 5 8.783 5 12c0 6.075 4.925 11 11 11z" />
          </svg>
          Streak
        </h3>
        <span class="text-center">
          <h2 class="text-5xl font-semibold leading-none text-[#11773D]"><?= $streak ?></h2>
          <p class="mt-2 text-2xl font-semibold text-[#475467]">Hari</p>
        </span>
        <p class="font-medium leading-relaxed text-[#667085] wrap-break-word">Pertahankan streak-mu!</p>
      </div>
      <div class="sm:flex items-center hidden">
        <img loading="lazy" src="/assets/dashboard/streak.webp" alt="Streak" class="max-w-25 object-contain w-full h-auto scale-125" />
      </div>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 2xl:grid-cols-[11.5fr_9fr_6.5fr]">
    <div class="rounded-3xl sm:p-8 lg:col-span-2 2xl:col-span-1 h-auto min-w-0 p-4 bg-white shadow-sm">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-[22px] font-semibold text-[#101828]">Progress Mingguan</h3>
        <select class="rounded-xl border border-[#EAECF0] px-4 py-2 text-[16px] font-semibold text-[#344054] outline-none">
          <option>Minggu Ini</option>
        </select>
      </div>

      <div class="sm:gap-8 flex flex-wrap gap-4 mb-6">
        <div class="flex items-center gap-2">
          <span class="h-3 w-8 rounded-full bg-[#11773D]"></span>
          <span class="text-[15px] font-medium text-[#667085]">XP Aktivitas</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="h-3 w-8 rounded-full bg-[#7AC943]"></span>
          <span class="text-[15px] font-medium text-[#667085]">CO₂ Dihindari (kg)</span>
        </div>
      </div>

      <div class="h-70 relative w-full">
        <canvas id="weeklyCanvas" class="w-full h-full"></canvas>
      </div>
    </div>

    <div class="rounded-3xl sm:p-6 h-auto min-w-0 p-4 bg-white shadow-sm">
      <div class="flex items-center justify-between mb-5">
        <h3 class="text-[22px] font-semibold text-[#101828]">Misi Hari Ini</h3>
        <button class="text-[16px] font-semibold text-[#11773D]">Lihat Semua</button>
      </div>

      <div class="overflow-hidden rounded-2xl border border-[#EAECF0]">
        <?php foreach ($missions as $item): ?>
          <div class="flex items-center justify-between border-b border-[#EAECF0] px-5 py-3.5 last:border-b-0">
            <div class="flex items-center gap-4">
              <?php if ($item['done']): ?>
                <div class="flex h-6 w-6 items-center justify-center rounded-md bg-[#11773D]">
                  <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
              <?php else: ?>
                <div class="h-6 w-6 rounded-full border-2 border-[#D0D5DD]"></div>
              <?php endif; ?>
              <span class="text-[16px] font-medium text-[#344054]"><?= htmlspecialchars($item['title']) ?></span>
            </div>
            <span class="text-[16px] font-bold text-[#11773D]"><?= htmlspecialchars($item['point']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>

      <button class="mt-6 flex w-full items-center justify-center gap-2 text-[18px] font-semibold text-[#11773D]">
        Lihat Semua Misi
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
      </button>
    </div>

    <div class="rounded-3xl sm:p-7 flex flex-col h-auto min-w-0 p-4 bg-white shadow-sm">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-[22px] font-semibold text-[#101828]">AI Green Coach</h3>
        <span class="rounded-full bg-[#EEF8F0] px-3 py-1 text-[14px] font-semibold text-[#11773D]">Baru</span>
      </div>

      <div class="flex flex-col justify-between flex-1">
        <div class="flex gap-4">
          <img loading="lazy" src="/assets/dashboard/ai.webp" alt="AI Robot" class="shrink-0 object-contain w-20 h-20" />
          <div class="relative rounded-[20px] bg-[#F8FAFC] p-4 text-[13px] leading-relaxed text-[#667085]">
            <h4 class="mb-1 text-[16px] font-bold text-[#101828]">Halo <?= htmlspecialchars(explode(' ', $fullName)[0]) ?>! 👋</h4>
            <p>
              <?= $todayActionsCount > 0
                ? 'Hari ini kamu sudah mencatat ' . $todayActionsCount . ' aksi hijau. Lanjutkan momentummu dengan satu aksi baru lagi.'
                : 'Kamu belum mencatat aksi hijau hari ini. Mulai dengan membawa tumbler atau naik transportasi umum.'; ?>
            </p>
          </div>
        </div>

        <button class="mt-4 flex h-12.5 w-full items-center justify-center gap-2 rounded-[14px] bg-[#11773D] text-[18px] font-semibold text-white hover:bg-[#0D6433]">
          Tanya Sekarang
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  <div class="xl:grid-cols-3 lg:grid-cols-4 grid grid-cols-1 gap-6">
    <div class="rounded-3xl xl:col-span-1 col-span-2 p-6 bg-white shadow-sm">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-[22px] font-semibold text-[#0B0F1F]">Challenge Aktif</h3>
        <button class="flex items-center gap-1 text-base font-bold text-[#11773D]">Lihat Semua</button>
      </div>
      <div class="sm:flex-row sm:items-center sm:gap-6 flex flex-col items-start gap-4">
        <div class="h-24 w-24 shrink-0 items-center justify-center rounded-full bg-[#F1F8F3] sm:h-32 sm:w-32
        <?php
        if (!$challengeImage) {
        ?>hidden<?php
              } else {
                ?>flex<?php
                    }
                      ?>
        ">
          <img loading="lazy" src="<?= htmlspecialchars($challengeImage) ?>" alt="Challenge" class="object-cover w-24 h-24" />
        </div>
        <div class="flex-1">
          <h4 class="mb-1 text-xl font-bold"><?= htmlspecialchars($challengeTitle) ?></h4>
          <div class="mb-3 text-base font-semibold text-gray-500">
            <?= $challengeDayText ?>
          </div>
          <div class="w-full h-2 mb-4 bg-gray-200 rounded-full">
            <div class="h-2 rounded-full bg-[#11773D]" style="width: <?= $challengePercent ?>%;"></div>
          </div>
          <div class="sm:flex-row sm:gap-4 flex flex-col gap-1 text-sm font-bold text-gray-600">
            <span>✓ <?= number_format($challengeReward, 0, ',', '.') ?> XP</span>
            <span>🏆 Badge</span>
          </div>
        </div>
      </div>
    </div>

    <div class="rounded-3xl xl:col-span-1 p-7 col-span-2 bg-white shadow-sm">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-[22px] font-semibold text-[#101828]">Achievement Terbaru</h3>
        <button class="text-[16px] font-semibold text-[#11773D]">Lihat Semua →</button>
      </div>

      <div class="sm:grid-cols-4 sm:gap-2 grid grid-cols-2 gap-4 text-center">
        <?php foreach (array_slice($badges, 0, 4) as $badge): ?>
          <div>
            <img loading="lazy" src="<?= htmlspecialchars($badge['image'] ?? '/assets/dashboard/earth.webp') ?>" alt="<?= htmlspecialchars($badge['name'] ?? 'Badge') ?>" class="object-contain w-16 h-16 mx-auto" />
            <h4 class="mt-2 text-xs font-semibold text-[#344054]"><?= htmlspecialchars($badge['name'] ?? 'Badge') ?></h4>
            <p class="mt-1 text-xs font-medium text-[#11773D]">Diperoleh</p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="rounded-3xl xl:col-span-1 col-span-4 p-6 bg-white shadow-sm">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-[22px] font-bold text-[#0B0F1F]">Aktivitas Terbaru</h3>
        <button class="text-base font-bold text-[#11773D]">Lihat Semua</button>
      </div>
      <div class="flex flex-col gap-4">
        <?php foreach ($latestActivities as $activity): ?>
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="rounded-xl bg-[#EEF8F0] p-2.5">
                <img loading="lazy" src="<?= htmlspecialchars($activity['icon']) ?>" alt="<?= htmlspecialchars($activity['title']) ?>" class="object-contain w-6 h-6" />
              </div>
              <div>
                <div class="text-sm font-bold text-[#0B0F1F]"><?= htmlspecialchars($activity['title']) ?></div>
                <div class="text-xs text-gray-500">Hari ini • <?= htmlspecialchars($activity['time']) ?></div>
              </div>
            </div>
            <span class="text-sm font-bold text-[#11773D]">+<?= (int) $activity['point'] ?> XP</span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const rawData = <?= json_encode($chartData); ?>;
    const canvas = document.getElementById('weeklyCanvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const dpr = window.devicePixelRatio || 1;

    function renderChart() {
      const rect = canvas.getBoundingClientRect();
      canvas.width = rect.width * dpr;
      canvas.height = rect.height * dpr;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

      const width = rect.width;
      const height = rect.height;
      const padding = {
        top: 20,
        right: 10,
        bottom: 30,
        left: 35
      };
      const chartWidth = width - padding.left - padding.right;
      const chartHeight = height - padding.top - padding.bottom;
      const maxY = 500;

      ctx.clearRect(0, 0, width, height);

      ctx.strokeStyle = '#F2F4F7';
      ctx.fillStyle = '#667085';
      ctx.font = '12px sans-serif';
      ctx.lineWidth = 1;

      const steps = 5;
      for (let i = 0; i <= steps; i++) {
        const val = (maxY / steps) * i;
        const y = height - padding.bottom - (val / maxY) * chartHeight;
        ctx.beginPath();
        ctx.moveTo(padding.left, y);
        ctx.lineTo(width - padding.right, y);
        ctx.stroke();
        ctx.fillText(val, 0, y + 4);
      }

      function drawSeries(key, strokeColor, fillColor) {
        ctx.beginPath();
        rawData.forEach((d, i) => {
          const x = padding.left + (i / (rawData.length - 1)) * chartWidth;
          const y = height - padding.bottom - (d[key] / maxY) * chartHeight;
          if (i === 0) ctx.moveTo(x, y);
          else ctx.lineTo(x, y);
        });

        ctx.strokeStyle = strokeColor;
        ctx.lineWidth = 3;
        ctx.stroke();

        const lastX = padding.left + chartWidth;
        const firstX = padding.left;
        const bottomY = height - padding.bottom;

        ctx.lineTo(lastX, bottomY);
        ctx.lineTo(firstX, bottomY);
        ctx.closePath();
        ctx.fillStyle = fillColor;
        ctx.fill();
      }

      rawData.forEach((d, i) => {
        const x = padding.left + (i / (rawData.length - 1)) * chartWidth;
        ctx.fillStyle = '#667085';
        ctx.fillText(d.day, x - 8, height - 8);
      });

      drawSeries('co2', '#7AC943', 'rgba(122, 201, 67, 0.15)');
      drawSeries('eco', '#11773D', 'rgba(17, 119, 61, 0.15)');
    }

    renderChart();
    window.addEventListener('resize', renderChart);
  });
</script>

<?php include_once APP_DIR . '/dashboard/layout/layoutclose.php'; ?>