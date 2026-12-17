<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once dirname(__DIR__, 2) . '/utils/landing_page.php';
$isLoggedIn = !empty($_SESSION['user']);

// Mendapatkan path URL saat ini untuk mendeteksi menu aktif
$current_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$active_path = ($current_path == "" || $current_path == "index.php") ? "" : explode('/', $current_path)[0];

$navItems = [
  ["href" => "", "name" => "Beranda"],
  ["href" => "fitur", "name" => "Fitur"],
  ["href" => "cara-kerja", "name" => "Cara Kerja"],
  ["href" => "edukasi", "name" => "Edukasi"],
  ["href" => "komunitas", "name" => "Komunitas"],
  ["href" => "tentang", "name" => "Tentang Kami"],
];
$navItems = fetchLandingPageContent('global', 'navigation', $navItems);
?>

<nav class="sticky top-0 z-50 w-full mb-4 bg-white border-b border-gray-100">
  <div class="flex items-center justify-between px-8 py-6 mx-auto">

    <!-- Logo Desktop (Gunakan path absolut /assets/...) -->
    <a href="/landpage/index.php" class="lg:flex items-center hidden gap-2">
      <img loading="lazy"
        src="/assets/icon.webp"
        alt="HijauIn"
        width="60"
        height="60"
        class="priority" />
      <div class="leading-none">
        <h1 class="text-[36px] font-semibold">
          <span class="text-[#0B0F1F]">Hijau<span class="text-[#1F8148]">In</span></span>
        </h1>
        <p class="mt-1 text-[14px] font-medium text-gray-500">
          Satu Langkah Hijau Setiap Hari
        </p>
      </div>
    </a>

    <!-- Logo Mobile -->
    <a href="/index.php" class="lg:hidden flex items-center gap-2">
      <img loading="lazy"
        src="/assets/icon.webp"
        alt="HijauIn"
        width="42"
        height="42" />
      <h1 class="text-[28px] font-semibold leading-none">
        <span class="text-[#0B0F1F]">Hijau<span class="text-[#1F8148]">In</span></span>

      </h1>
    </a>

    <!-- Desktop Navigation -->
    <div class="lg:flex items-center hidden gap-10">
      <?php foreach ($navItems as $item): ?>
        <?php
        $isActive = ($active_path === $item['href']);
        $linkTarget = "/landpage/" . $item['href'];
        ?>
        <a
          href="<?= $linkTarget; ?>"
          class="relative pb-2 text-[17px] font-semibold transition-colors <?= $isActive ? 'text-[#076635]' : 'text-[#0B0F1F] hover:text-[#076635]'; ?>">
          <?= $item['name']; ?>

          <?php if ($isActive): ?>
            <span class="absolute bottom-0 left-0 h-[3px] w-full rounded-full bg-[#076635]"></span>
          <?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Desktop Buttons -->
    <div class="lg:flex items-center hidden gap-4">
      <?php if ($isLoggedIn): ?>
        <a
          href="/dashboard"
          class="rounded-xl bg-[#076635] px-7 py-3 font-semibold text-white shadow-md transition hover:bg-green-700">
          Go to Dashboard
        </a>
      <?php else: ?>
        <a
          href="/login.php"
          class="rounded-xl border border-green-600 bg-white px-7 py-3 font-semibold text-[#076635] transition hover:bg-green-50">
          Masuk
        </a>

        <a
          href="/register.php"
          class="rounded-xl bg-[#076635] px-7 py-3 font-semibold text-white shadow-md transition hover:bg-green-700">
          Daftar Gratis
        </a>
      <?php endif; ?>
    </div>

    <!-- Mobile Hamburger Button -->
    <button
      id="menu-btn"
      onclick="toggleMenu()"
      class="h-11 w-11 rounded-xl lg:hidden focus:outline-none flex items-center justify-center border border-gray-200">
      <i id="menu-icon" class="fa-solid fa-bars text-2xl text-[#076635]" aria-hidden="true"></i>
    </button>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="lg:hidden hidden bg-white border-t border-gray-100 shadow-lg">
    <div class="flex flex-col px-6 py-6">
      <?php foreach ($navItems as $item): ?>
        <?php
        $isActive = ($active_path === $item['href']);
        $linkTarget = $item['href'] === "" ? "/landpage/index.php" : "/landpage/" . $item['href'];
        ?>
        <a
          href="<?= $linkTarget; ?>"
          class="rounded-xl px-4 py-3 text-[16px] font-semibold transition <?= $isActive ? 'bg-green-50 text-[#076635]' : 'text-[#0B0F1F] hover:bg-gray-100'; ?>">
          <?= $item['name']; ?>
        </a>
      <?php endforeach; ?>

      <div class="flex flex-col gap-3 mt-6">
        <?php if ($isLoggedIn): ?>
          <a
            href="/dashboard"
            class="rounded-xl bg-[#076635] px-4 py-3 text-center font-semibold text-white">
            Go to Dashboard
          </a>
        <?php else: ?>
          <a
            href="/login.php"
            class="rounded-xl border border-green-600 px-4 py-3 text-center font-semibold text-[#076635]">
            Masuk
          </a>

          <a
            href="/register.php"
            class="rounded-xl bg-[#076635] px-4 py-3 text-center font-semibold text-white">
            Daftar Gratis
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- Script untuk Toggle Menu Mobile -->
<script>
  function toggleMenu() {
    const menu = document.getElementById('mobile-menu');
    const icon = document.getElementById('menu-icon');

    menu.classList.toggle('hidden');

    icon.classList.toggle('fa-bars', menu.classList.contains('hidden'));
    icon.classList.toggle('fa-xmark', !menu.classList.contains('hidden'));
  }
</script>