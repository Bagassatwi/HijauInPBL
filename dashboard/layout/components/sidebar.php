<?php
if (session_status() === PHP_SESSION_NONE) {;
}
require_once APP_DIR . '/utils/level.php';
require_once APP_DIR . '/utils/connection.php';

$userProfile = $_SESSION['user'] ?? [
  'id' => '',
  'full_name' => 'Tamu',
  'xp' => 0
];
$levels = getLevelsFromDatabase();

$pathname = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$levelInfo = getCurrentLevel((int) ($userProfile['xp'] ?? 0), $levels);
$progress = getLevelProgress((int) ($userProfile['xp'] ?? 0), $levels);

$navItems = [];
$isAdmin = isset($_SESSION['user']['is_super_admin']) && !!$_SESSION['user']['is_super_admin'];
$navItems = $isAdmin ? [
  [
    'name' => 'Articles',
    'path' => '/dashboard/articles',
    'icon' => '<i class="fa-solid fa-book shrink-0 w-6 text-lg text-center"></i>'
  ],
  [
    'name' => 'Categories',
    'path' => '/dashboard/articles/categories',
    'icon' => '<i class="fa-solid fa-folder shrink-0 w-6 text-lg text-center"></i>'
  ],
  [
    'name' => 'Challenges',
    'path' => '/dashboard/challenges',
    'icon' => '<i class="fa-solid fa-award shrink-0 w-6 text-lg text-center"></i>'
  ],
  [
    'name' => 'Form Submissions',
    'path' => '/dashboard/submissions',
    'icon' => '<i class="fa-solid fa-file-lines shrink-0 w-6 text-lg text-center"></i>'
  ]
] : [
  [
    'name' => 'Dashboard',
    'path' => '/dashboard',
    'icon' => '<i class="fa-solid fa-house shrink-0 w-6 text-lg text-center"></i>'
  ],
  [
    'name' => 'Aktivitas',
    'path' => '/dashboard/aktivitas',
    'icon' => '<i class="fa-solid fa-leaf shrink-0 w-6 text-lg text-center"></i>'
  ],
  [
    'name' => 'AI Assistant',
    'path' => '/dashboard/ai-assistant',
    'icon' => '<i class="fa-solid fa-microchip shrink-0 w-6 text-lg text-center"></i>'
  ],
  [
    'name' => 'Challenge',
    'path' => '/dashboard/challenge',
    'icon' => '<i class="fa-solid fa-award shrink-0 w-6 text-lg text-center"></i>'
  ],
  [
    'name' => 'Komunitas',
    'path' => '/dashboard/komunitas',
    'icon' => '<i class="fa-solid fa-user-group shrink-0 w-6 text-lg text-center"></i>'
  ],
  [
    'name' => 'Leaderboard',
    'path' => '/dashboard/leaderboard',
    'icon' => '<i class="fa-solid fa-ranking-star shrink-0 w-6 text-lg text-center"></i>'
  ],
  [
    'name' => 'Profil',
    'path' => '/dashboard/profil',
    'icon' => '<i class="fa-solid fa-user shrink-0 w-6 text-lg text-center"></i>'
  ]
];
?>

<aside
  id="dashboardSidebar"
  class="h-dvh w-72 lg:visible lg:sticky lg:top-0 lg:z-10 lg:row-span-2 lg:h-screen lg:w-auto lg:max-w-70 lg:translate-x-0 z-998 fixed inset-y-0 left-0 flex flex-col invisible transition-transform duration-200 -translate-x-full bg-white border-r border-gray-100">
  <div class="flex items-center gap-4 px-6 py-5 mt-4">
    <img loading="lazy" src="/assets/dashboard/logo.webp" alt="HijauIn Logo" class="h-13 w-13 shrink-0 object-contain" />
    <div>
      <h1 class="text-[24px] font-bold leading-none tracking-tight">
        <span class="text-[#0B0F1F]">Hijau</span><span class="text-[#11773D]">In</span>
      </h1>
      <p class="mt-2 text-[10px] font-semibold text-[#667085]">
        Satu Langkah Hijau Setiap Hari
      </p>
    </div>
  </div>
  <div class="scrollbar-thin flex flex-col flex-1 min-h-0 overflow-y-auto">

    <!-- Navigation -->
    <nav class="flex flex-col flex-1 gap-3 px-5 py-3">
      <?php foreach ($navItems as $item) : ?>
        <?php
        $isActive = ($pathname === $item['path']);
        if ($pathname === '/dashboard' && $item['path'] === '/dashboard') {
          $isActive = TRUE;
        }
        if (strpos($pathname, 'komunitas') !== FALSE && $item['path'] === '/dashboard/komunitas') {
          $isActive = TRUE;
        }
        ?>
        <a href="<?= htmlspecialchars($item['path']) ?>"
          class="flex h-15 items-center gap-4 rounded-2xl px-5 transition-all duration-200 <?= $isActive ? 'bg-[#F1F8F3] text-[#11773D]' : 'text-[#344054] hover:bg-[#F8FAF8]' ?>">
          <div class="<?= $isActive ? 'text-[#11773D]' : 'text-[#2BA24C]' ?>">
            <?= $item['icon'] ?>
          </div>
          <span class="text-[18px] font-semibold"><?= htmlspecialchars($item['name']) ?></span>
        </a>
      <?php endforeach; ?>
    </nav>

    <!-- Promo Box -->
    <div
      class="bg-linear-to-b flex flex-col from-[#F1F8F3] to-white rounded-2xl relative p-4 mx-4 overflow-hidden text-center border border-gray-100 shrink-0">
      <h3 class="text-[#0B0F1F] relative z-10 mb-2 text-base font-bold">
        Ayo terus jaga bumi! 🌍
      </h3>
      <p class="relative z-10 mb-4 text-base text-gray-600">
        Setiap aksi kecil berdampak besar untuk masa depan kita.
      </p>
      <img loading="lazy" src="/assets/dashboard/bum.webp" alt="Earth" class="opacity-90 relative z-10 object-cover w-full h-32" />
    </div>
  </div>


  <!-- User Profile Mini -->
  <div class="p-4 border-t border-gray-100">
    <div class="flex items-center justify-between mb-3">
      <div class="flex items-center gap-3">
        <img loading="lazy" src="<?= htmlspecialchars($userProfile['avatar_url'] ?? '/assets/avatar.webp') ?>"
          alt="<?= htmlspecialchars($userProfile['full_name'] ?? 'User') ?>"
          class="shrink-0 object-cover w-12 h-12 rounded-full" />
        <div>
          <h4 class="text-base font-bold"><?= htmlspecialchars($userProfile['full_name'] ?? '') ?></h4>
          <span class="text-secondary flex items-center gap-1 text-base">
            <i class="fa-solid fa-leaf text-base text-[#11773D]" aria-hidden="true"></i>
            <?= htmlspecialchars($levelInfo['title']) ?>
          </span>
        </div>
      </div>
    </div>
    <div class="w-full bg-gray-200 rounded-full h-2.5 mb-1">
      <div class="bg-[#11773D] h-2.5 rounded-full transition-all duration-500"
        style="width: <?= (float) ($progress['isMaxLevel'] ? 100 : $progress['progress']) ?>%"></div>
    </div>
    <div class="flex justify-between text-base font-semibold text-gray-500">
      <span>Level <?= $userProfile['level'] ?></span>
      <span>
        <?php if ($progress['isMaxLevel']): ?>
          MAX • <?= (int) $progress['currentXp'] ?> XP
        <?php else: ?>
          <?= (int) $progress['currentXp'] ?> / <?= (int) $progress['nextXp'] ?> XP
        <?php endif; ?>
      </span>
    </div>
  </div>
</aside>