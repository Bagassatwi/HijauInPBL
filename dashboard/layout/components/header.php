<?php
require_once $_SERVER["DOCUMENT_ROOT"] . '/utils/level.php';
require_once $_SERVER["DOCUMENT_ROOT"] . '/utils/connection.php';

$userProfile = $_SESSION['user'] ?? [
  'id'        => '',
  'full_name' => 'Tamu',
  'xp'        => 0
];
$levels = getLevelsFromDatabase();

$notifications ??= [];
$unreadNotifications = array_values(array_filter($notifications, function ($notification) {
  $isRead = $notification['is_read'] ?? false;

  if (is_string($isRead)) {
    return !in_array(strtolower(trim($isRead)), ['true', '1', 'yes'], true);
  }

  return !$isRead;
}));
$pathname = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$fullName = $userProfile['full_name'] ?? 'Tamu';
$firstName = explode(' ', trim($fullName))[0];
$userXp = (int)($userProfile['xp'] ?? 0);
$levelInfo = getCurrentLevel($userXp, $levels);
$progressInfo = getLevelProgress($userXp, $levels);
$progressPercent = $progressInfo['isMaxLevel'] ? 100 : min(100, max(0, (int) round(($userXp / max(1, $progressInfo['nextXp'])) * 100)));
$progressText = $progressInfo['isMaxLevel'] ? 'MAX' : (string) $progressPercent . '%';

$headerConfig = [
  '/dashboard' => [
    'title'       => "Halo, {$firstName}! 👋",
    'subtitle'    => 'Selamat datang kembali!',
    'description' => 'Teruslah beraksi, karena setiap langkah kecil berdampak besar bagi bumi kita. 🌱',
    'src'         => '/assets/dashboard/main.webp',
  ],
  '/dashboard/aktivitas' => [
    'title'       => 'Aktivitas 🌱',
    'subtitle'    => null,
    'description' => 'Catat dan lihat semua aksi hijau yang kamu lakukan.',
    'src'         => '/assets/aktivitas/m.webp',
  ],
  '/dashboard/ai-assistant' => [
    'title'       => 'AI Assistant ✨',
    'subtitle'    => null,
    'description' => 'Asisten cerdasmu untuk hidup lebih hijau setiap hari.',
    'src'         => null,
  ],
  '/dashboard/challenge' => [
    'title'       => 'Challenge 🌱',
    'subtitle'    => null,
    'description' => 'Ikuti challenge seru dan raih poin serta badge spesial!',
    'src'         => '/assets/challange/main.webp',
  ],
  '/dashboard/leaderboard' => [
    'title'       => 'Leaderboard 🏆',
    'subtitle'    => null,
    'description' => 'Lihat siapa yang paling aktif menjaga bumi berdasarkan Eco Score.',
    'src'         => '/assets/dashboard/main.webp',
  ],
  '/dashboard/komunitas' => [
    'title'       => 'Komunitas 🌱',
    'subtitle'    => null,
    'description' => 'Bersama komunitas, wujudkan bumi yang lebih hijau!',
    'src'         => '/assets/dashboard-komunitas/main.webp',
  ],
  '/dashboard/profil' => [
    'title'       => 'Profil Saya 🌿',
    'subtitle'    => null,
    'description' => 'Kelola informasi profil dan pengaturan akun Anda.',
    'src'         => null,
  ],
];

$currentConfig = $headerConfig[$pathname] ?? $headerConfig['/dashboard'];
?>

<header
  class="rounded-3xl bg-inherit lg:flex-row lg:items-center sm:p-6 lg:p-8 lg:z-999 sticky top-0 z-990 flex flex-col bg-none xl:bg-(image:--bg-url) bg-size-[50%] bg-no-repeat bg-center justify-between gap-4 p-4"
  <?php if (!empty($currentConfig['src'])): ?>
  style="--bg-url: url('<?php echo htmlspecialchars($currentConfig['src'], ENT_QUOTES); ?>');"
  <?php endif; ?>>

  <div class="lg:w-1/2 z-10 w-full hidden lg:block">
    <h1 class="sm:text-3xl mb-2 text-2xl font-bold"><?= htmlspecialchars($currentConfig['title']) ?></h1>

    <?php if (!empty($currentConfig['subtitle'])): ?>
      <h2 class="mb-2 text-xl font-bold"><?= htmlspecialchars($currentConfig['subtitle']) ?></h2>
    <?php endif; ?>

    <p class="text-base text-gray-600">
      <?= nl2br(str_replace('<br />', "\n", $currentConfig['description'])) ?>
    </p>

    <!-- <?php if (!empty($currentConfig['src'])): ?>
      <div class="lg:w-1/2 right-60 -z-10 lg:flex absolute justify-end hidden w-full h-full">
        <img loading="lazy"
          src="<?= htmlspecialchars($currentConfig['src']) ?>"
          alt="Nature landscape"
          class="object-contain w-full h-full" />
      </div>
    <?php endif; ?> -->
  </div>

  <div class="sm:w-auto lg:justify-start lg:place-self-start lg:gap-6 z-10 flex items-center justify-between w-full gap-3">
    <button
      id="mobileSidebarOpenBtn"
      type="button"
      class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-gray-200 bg-white text-[#11773D] lg:hidden"
      aria-label="Buka menu navigasi"
      aria-controls="dashboardSidebar"
      aria-expanded="false">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button>

    <div class="sm:gap-6 flex items-center gap-3">
      <!-- Notification -->
      <div class="relative" id="notificationDropdownContainer">
        <button
          id="notificationDropdownBtn"
          type="button"
          class="focus:outline-none relative cursor-pointer">
          <svg class="h-8 w-8 text-[#11773D]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
          </svg>
          <?php if (!empty($unreadNotifications)): ?>
            <span class="bg-[#11773D] absolute -top-1 -right-1 flex h-6 w-6 items-center justify-center rounded-full text-sm font-bold text-white">
              <?= count($unreadNotifications) ?>
            </span>
          <?php endif; ?>
        </button>

        <div
          id="notificationMenu"
          class="hidden absolute right-0 mt-3 w-[min(90vw,24rem)] overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-[0_12px_40px_rgba(17,119,61,0.12)] z-50 lg:w-97.5">
          <div class="sticky top-0">
            <div class="flex items-center justify-between border-b border-gray-100 bg-[#F3FAF5] px-4 py-3">
              <div class="text-[15px] font-bold text-gray-800">
                Notifikasi <?php echo !empty($unreadNotifications) ? count($unreadNotifications) . ' baru' : 'baru'; ?>
              </div>
              <button
                id="readAllNotificationsBtn"
                type="button"
                class="flex h-8 w-8 items-center justify-center rounded-full text-[#11773D] transition hover:bg-white hover:shadow-sm disabled:cursor-not-allowed disabled:opacity-50"
                aria-label="Baca semua notifikasi"
                <?php if (empty($unreadNotifications)): ?>disabled<?php endif; ?>>
                <i class="fa-solid fa-check-double text-sm"></i>
              </button>
            </div>

            <div class="max-h-[420px] overflow-y-auto">
              <?php if (empty($notifications)): ?>
                <div class="px-4 py-6 text-sm text-center text-gray-500">no notifications.</div>
              <?php else: ?>
                <?php foreach (array_slice($notifications, 0, 6) as $notification): ?>
                  <?php
                  $notificationTitle = trim((string) ($notification['title'] ?? 'Notifikasi'));
                  $notificationMessage = trim((string) ($notification['message'] ?? ''));
                  $notificationTime = $notification['created_at'] ?? null;
                  $formattedTime = $notificationTime ? date('d M Y', strtotime($notificationTime)) : 'Baru';
                  $notificationIsRead = $notification['is_read'] ?? false;
                  $notificationIsUnread = !(
                    $notificationIsRead === true ||
                    $notificationIsRead === 'true' ||
                    $notificationIsRead === 1 ||
                    $notificationIsRead === '1'
                  );
                  ?>
                  <div class="flex gap-3 border-b border-gray-100 px-4 py-3 last:border-b-0 <?= $notificationIsUnread ? 'bg-[#F7FBF8]' : '' ?>">
                    <div class="relative mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#EAF7F0] text-[#11773D]">
                      <i class="fa-solid fa-bell text-sm"></i>
                      <?php if ($notificationIsUnread): ?>
                        <span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full bg-[#11773D] ring-2 ring-white"></span>
                      <?php endif; ?>
                    </div>

                    <div class="flex-1 min-w-0">
                      <div class="flex items-center gap-2 text-[15px] <?= $notificationIsUnread ? 'font-bold text-gray-900' : 'font-semibold text-gray-600' ?>">
                        <span><?= htmlspecialchars($notificationTitle ?: 'Notifikasi') ?></span>
                        <?php if ($notificationIsUnread): ?>
                          <span class="h-2 w-2 rounded-full bg-[#11773D]"></span>
                        <?php endif; ?>
                      </div>
                      <?php if ($notificationMessage !== ''): ?>
                        <div class="mt-1 text-sm <?= $notificationIsUnread ? 'text-gray-700' : 'text-gray-500' ?>">
                          <?= htmlspecialchars($notificationMessage) ?>
                        </div>
                      <?php endif; ?>
                      <div class="mt-2 text-[11px] <?= $notificationIsUnread ? 'text-gray-500' : 'text-gray-400' ?>">
                        <?= htmlspecialchars($formattedTime) ?>
                      </div>
                    </div>

                    <button type="button" class="hover:text-gray-600 self-start text-gray-400">
                      <i class="fa-solid fa-ellipsis-vertical text-sm"></i>
                    </button>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Profile Dropdown -->
      <div class="relative" id="profileDropdownContainer">
        <button
          id="profileDropdownBtn"
          type="button"
          class="focus:outline-none flex items-center gap-3 cursor-pointer">
          <img loading="lazy"
            src="<?= htmlspecialchars($userProfile['avatar_url'] ?? '/assets/avatar.webp') ?>"
            alt="Profile"
            class="object-cover w-10 h-10 rounded-full" />

          <div class="sm:block hidden text-right">
            <div class="text-center text-[18px] font-bold">
              <?= htmlspecialchars($fullName) ?>
            </div>
            <div class="text-[#667085] ml-5 text-center text-[13px]">
              <?= htmlspecialchars($levelInfo['title']) ?>
            </div>
          </div>

          <svg id="chevronIcon" class="w-4 h-4 ml-2 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <div
          id="profileMenu"
          class="hidden absolute right-0 mt-3 w-72 rounded-2xl border border-gray-100 bg-white p-2 shadow-[0_12px_40px_rgba(17,119,61,0.12)] z-50">
          <div class="mb-3 rounded-2xl bg-[#F3FAF5] p-3 shadow-inner shadow-[#E0F2E7]">
            <div class="flex items-center justify-between gap-2 mb-2">
              <span class="inline-flex items-center rounded-full bg-[#11773D] px-2.5 py-1 text-[11px] font-bold tracking-wide text-white">
                LEVEL <?= htmlspecialchars((string) ($levelInfo['level'] ?? 1)) ?>
              </span>
              <span class="text-[12px] font-semibold text-[#11773D]">
                <?= htmlspecialchars((string) $progressText) ?>
              </span>
            </div>

            <div class="mb-2 h-2.5 w-full overflow-hidden rounded-full bg-[#DDEFE3]">
              <div class="h-full rounded-full bg-gradient-to-r from-[#11773D] to-[#45A66A]" style="width: <?= htmlspecialchars((string) $progressPercent) ?>%"></div>
            </div>

            <div class="text-[12px] font-medium text-gray-700">
              <?php if ($progressInfo['isMaxLevel']): ?>
                <?= number_format($userXp, 0, ',', '.') ?> XP
              <?php else: ?>
                <?= number_format($userXp, 0, ',', '.') ?> / <?= number_format($progressInfo['nextXp'], 0, ',', '.') ?> XP
              <?php endif; ?>
            </div>
          </div>

          <div class="space-y-1">
            <a href="/dashboard/profil" class="group rounded-xl hover:bg-green-50 flex items-center gap-3 px-3 py-3 transition-all duration-200">
              <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF7F0] text-[#11773D]">
                <i class="fa-solid fa-user text-sm"></i>
              </div>
              <div class="flex-1 text-left">
                <div class="text-[15px] font-semibold text-gray-800">Lihat Profil</div>
                <div class="text-[11px] text-gray-500">Informasi akun & bio aktif</div>
              </div>
              <i class="fa-solid fa-chevron-right text-xs text-gray-400 group-hover:text-[#11773D]"></i>
            </a>

            <a href="/dashboard/profil" class="group rounded-xl hover:bg-green-50 flex items-center gap-3 px-3 py-3 transition-all duration-200">
              <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF7F0] text-[#11773D]">
                <i class="fa-solid fa-award text-sm"></i>
              </div>
              <div class="flex-1 text-left">
                <div class="text-[15px] font-semibold text-gray-800">Riwayat Poin &amp; Aksi</div>
                <div class="text-[11px] text-gray-500">Koleksi lencana &amp; dampak hijau</div>
              </div>
              <i class="fa-solid fa-chevron-right text-xs text-gray-400 group-hover:text-[#11773D]"></i>
            </a>

            <a href="/dashboard/profil" class="group rounded-xl hover:bg-green-50 flex items-center gap-3 px-3 py-3 transition-all duration-200">
              <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF7F0] text-[#11773D]">
                <i class="fa-solid fa-gear text-sm"></i>
              </div>
              <div class="flex-1 text-left">
                <div class="text-[15px] font-semibold text-gray-800">Pengaturan Akun</div>
                <div class="text-[11px] text-gray-500">Preferensi, keamanan, &amp; notifikasi</div>
              </div>
              <i class="fa-solid fa-chevron-right text-xs text-gray-400 group-hover:text-[#11773D]"></i>
            </a>

            <div class="my-1 border-t border-gray-100"></div>

            <a
              href="/logout.php"
              class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-[15px] font-semibold text-red-600 transition-all duration-200 hover:bg-red-50">
              <div class="rounded-xl flex items-center justify-center w-10 h-10 bg-red-100">
                <i class="fa-solid fa-right-from-bracket text-sm"></i>
              </div>
              <div class="flex-1 text-left">
                <div>Logout</div>
                <div class="text-[11px] text-red-400">Keluar dari sesi ini</div>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>