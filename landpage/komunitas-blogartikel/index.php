<?php
require_once dirname(__DIR__, 2) . '/utils/landing_page.php';

$pageTitle = 'HijauIn - Solusi Langkah Hijau Setiap Hari';
$pageBodyClass = '';
$newsletterMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['community_newsletter'])) {
  $newsletterEmail = trim((string) ($_POST['newsletter_email'] ?? ''));
  $newsletterMessage = filter_var($newsletterEmail, FILTER_VALIDATE_EMAIL)
    ? (saveLandingFormSubmission('community_newsletter', ['email' => $newsletterEmail])
      ? 'Berhasil berlangganan.'
      : 'Pendaftaran belum dapat diproses. Silakan coba kembali.')
    : 'Masukkan alamat email yang valid.';
}

// 1. Panggil header dan navbar
include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/Subnavigationcommunity.php';
?>

<!-- Hero Header & Filter Section -->
<section class="pt-space-2xl pb-space-xl bg-background font-body-md text-on-surface selection:bg-secondary-container selection:text-on-secondary-container w-full antialiased">
  <div class="max-w-[1280px] mx-auto px-gutter flex flex-col gap-space-lg">
    <div class="md:flex-row md:items-end gap-space-md flex flex-col justify-between">
      <div class="gap-space-xs flex flex-col max-w-2xl">
        <div class="bg-secondary-container/60 text-primary font-label-md text-label-md px-space-md w-fit inline-flex items-center gap-2 py-1 rounded-full">
          <span class="material-symbols-outlined text-[16px]">public</span>
          Edukasi &amp; Jurnalisme Komunitas
        </div>
        <h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">
          Inspirasi, Cerita Dampak, dan Tips <span class="text-primary-container">Gaya Hidup Hijau</span>
        </h1>
        <p class="font-body-md text-body-md text-on-surface-variant">
          Jelajahi wawasan sains iklim, tips hidup minim sampah, serta kabar inspiratif dari ribuan relawan di penjuru tanah air.
        </p>
      </div>
      <!-- Search Bar with Pill Contour -->
      <div class="md:w-80 shrink-0 w-full">
        <div class="bg-surface-container-lowest px-space-md py-space-xs relative flex items-center rounded-full shadow-sm">
          <span class="material-symbols-outlined text-outline text-[20px] mr-2">search</span>
          <input class="font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none w-full bg-transparent" placeholder="Cari topik atau cerita..." type="text" />
        </div>
      </div>
    </div>
    <!-- Category Filter Pills -->
    <div class="gap-space-xs no-scrollbar flex items-center pt-1 pb-2 overflow-x-auto">
      <button class="bg-primary text-on-primary font-label-md text-label-md px-space-md py-2 rounded-full shadow-sm shrink-0 flex items-center gap-1.5 transition-transform hover:scale-105">
        <span class="material-symbols-outlined text-[16px]">apps</span>
        Semua Artikel
      </button>
      <button class="bg-surface-container-lowest hover:bg-secondary-container hover:text-on-secondary-container text-on-surface-variant font-label-md text-label-md px-space-md shrink-0 py-2 transition-all rounded-full shadow-sm">
        Cerita Aksi Lapangan
      </button>
      <button class="bg-surface-container-lowest hover:bg-secondary-container hover:text-on-secondary-container text-on-surface-variant font-label-md text-label-md px-space-md shrink-0 py-2 transition-all rounded-full shadow-sm">
        Tips Hidup Minim Sampah
      </button>
      <button class="bg-surface-container-lowest hover:bg-secondary-container hover:text-on-secondary-container text-on-surface-variant font-label-md text-label-md px-space-md shrink-0 py-2 transition-all rounded-full shadow-sm">
        Wawasan Iklim &amp; Sains
      </button>
      <button class="bg-surface-container-lowest hover:bg-secondary-container hover:text-on-secondary-container text-on-surface-variant font-label-md text-label-md px-space-md shrink-0 py-2 transition-all rounded-full shadow-sm">
        Inovasi Daur Ulang
      </button>
      <button class="bg-surface-container-lowest hover:bg-secondary-container hover:text-on-secondary-container text-on-surface-variant font-label-md text-label-md px-space-md shrink-0 py-2 transition-all rounded-full shadow-sm">
        Profil Tokoh Hijau
      </button>
    </div>
  </div>
</section>
<!-- Featured Spotlight Hero Card -->
<section class="pb-space-2xl w-full">
  <div class="max-w-[1280px] mx-auto px-gutter">
    <div class="bg-surface-container-lowest lg:grid-cols-12 group grid grid-cols-1 gap-0 overflow-hidden rounded-lg shadow-xl">
      <!-- Visual Column -->
      <div class="lg:col-span-7 relative min-h-[340px] lg:min-h-[460px] overflow-hidden">
        <img loading="lazy" class="group-hover:scale-105 object-cover w-full h-full transition-transform duration-700" data-alt="A massive sunny community coastal beach cleanup in Ancol Jakarta with five hundred enthusiastic volunteers wearing emerald green shirts and gloves collecting plastic trash along the coast with bright sunlight, natural sand, blue sea background, modern documentary style editorial photography" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDVrOY1WxynkTU1m0NCc5qR4q4PiDQkdd9rk4_1YH6aBXlcQCj-bGhka1eQ4Dxr47E6KyBGaC9-NpzLarccVDbPwgCw8t8-R3_TJ-R_4YvYJttt8PN3z01zHqNf8jHyM1ZRxbHCb3DRjNXCMtAKH0ACUC17zIMU9LtwsIBFhwQGbpr6xnDyZbL30Q2qg8N7WrnWHurP5dzNw0rdKDT3qOWxDc-uMUYCjyPP0cu-3ivGrAxARbsqAGn8" />
        <div class="bg-gradient-to-t from-black/70 via-black/20 to-transparent absolute inset-0"></div>
        <div class="top-space-md left-space-md absolute flex flex-wrap gap-2">
          <span class="bg-primary text-on-primary font-label-md text-label-md px-space-md flex items-center gap-1 py-1 rounded-full shadow-md">
            <span class="material-symbols-outlined text-[14px]">star</span>
            Cerita Utama
          </span>
          <span class="bg-surface-container-lowest/90 backdrop-blur-md text-primary font-label-md text-label-md px-space-md py-1 rounded-full shadow-sm">
            5 Menit Baca
          </span>
        </div>
        <div class="bottom-space-md left-space-md right-space-md font-label-md text-label-md absolute flex items-center justify-between text-white">
          <span class="bg-black/40 backdrop-blur-sm flex items-center gap-1 px-3 py-1 rounded-full">
            <span class="material-symbols-outlined text-[16px] text-secondary-fixed">pin_drop</span>
            Pantai Karnaval Ancol, Jakarta
          </span>
          <span class="bg-black/40 backdrop-blur-sm flex items-center gap-1 px-3 py-1 rounded-full">
            <span class="material-symbols-outlined text-[16px] text-secondary-container">recycling</span>
            3.200 Kg Plastik Tersaring
          </span>
        </div>
      </div>
      <!-- Content Column -->
      <div class="lg:col-span-5 p-space-xl bg-surface-container-lowest flex flex-col justify-between">
        <div class="gap-space-md flex flex-col">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary-container text-[20px]">verified</span>
            <span class="font-label-md text-label-md text-primary tracking-wider uppercase">Aksi Komunitas Terverifikasi</span>
          </div>
          <h2 class="font-headline-lg text-headline-lg text-on-surface hover:text-primary leading-snug transition-colors cursor-pointer">
            Kisah dari Pesisir Ancol: Bagaimana 500 Relawan Menyelamatkan 3,2 Ton Sampah Plastik dalam 1 Hari
          </h2>
          <p class="font-body-md text-body-md text-on-surface-variant line-clamp-4">
            Melalui kolaborasi komunitas dan teknologi pelacak dampak HijauIn, aksi kolektif berhasil mencegah limbah mikroplastik mencemari laut Jawa. Temukan bagaimana sistem penimbangan cerdas dan pemilahan digital mengoptimalkan laju daur ulang secara instan di lapangan.
          </p>
        </div>
        <div class="pt-space-lg gap-space-md flex flex-col">
          <!-- Author & Badges Strip -->
          <div class="bg-surface-container-low rounded-DEFAULT p-space-sm flex items-center justify-between">
            <div class="gap-space-sm flex items-center min-w-0">
              <img loading="lazy" class="w-11 h-11 shrink-0 object-cover rounded-full" data-alt="Close up warm outdoor portrait of young Indonesian female environmental activist Dina Putri smiling confident wearing green linen shirt with nature garden background warm morning sun" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDa4w1ry6LdXT21gJ-Je5CrivGgM3IxMD4fxm2WjM1RxuXPRcWpgs1YQln6Wm-EdeuEl987kCTGrogdSZS6_F1zoGewdkmVjg5gj3u7SgUoSpOIqzO1zUHED-8M2gfMX7OTm7vH8T987OiytB4-Y0dXzGduZVWqrw-5EIA0SaWv8bcdMe-r5uzMHSFYQJ8LsPmhmxWEQLAfuPriOdFsh_uCReQsdWwux_so3v1ylAPmedr6v9Ag1OCo" />
              <div class="flex flex-col min-w-0">
                <span class="font-headline-sm text-label-lg text-on-surface truncate">Dina Putri</span>
                <span class="font-body-sm text-label-md text-tertiary truncate">Pegiat Lingkungan • 18 Mei 2026</span>
              </div>
            </div>
            <div class="shrink-0 bg-secondary-container text-on-secondary-container font-label-md text-label-md px-space-sm flex items-center gap-1 py-1 rounded-full">
              <span class="material-symbols-outlined text-[14px]">volunteer_activism</span>
              <span>+250 Poin</span>
            </div>
          </div>
          <!-- Read Button CTA -->
          <a class="bg-primary hover:bg-secondary text-on-primary font-label-lg text-label-lg py-space-sm px-space-lg group inline-flex items-center justify-center gap-2 transition-all rounded-full shadow-md" href="#">
            <span>Baca Cerita Selengkapnya</span>
            <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-1">arrow_forward</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Metric Strip: Ruang Literasi & Partisipasi -->
<section class="pb-space-2xl w-full">
  <div class="max-w-[1280px] mx-auto px-gutter">
    <div class="bg-surface-container-lowest rounded-DEFAULT p-space-lg lg:grid-cols-4 gap-space-md grid grid-cols-2 shadow-sm">
      <div class="gap-space-md p-space-xs flex items-center">
        <div class="bg-secondary-container text-primary shrink-0 flex items-center justify-center w-12 h-12 rounded-full">
          <span class="material-symbols-outlined text-[24px]">auto_stories</span>
        </div>
        <div class="flex flex-col">
          <span class="font-metric-num text-metric-num text-on-surface">148+</span>
          <span class="font-body-sm text-body-sm text-tertiary">Artikel Panduan Edukasi</span>
        </div>
      </div>
      <div class="gap-space-md p-space-xs flex items-center">
        <div class="bg-secondary-container text-primary shrink-0 flex items-center justify-center w-12 h-12 rounded-full">
          <span class="material-symbols-outlined text-[24px]">co2</span>
        </div>
        <div class="flex flex-col">
          <span class="font-metric-num text-metric-num text-on-surface">32.4k</span>
          <span class="font-body-sm text-tertiary">Kg Emisi Diulas Solusinya</span>
        </div>
      </div>
      <div class="gap-space-md p-space-xs flex items-center">
        <div class="bg-secondary-container text-primary shrink-0 flex items-center justify-center w-12 h-12 rounded-full">
          <span class="material-symbols-outlined text-[24px]">groups</span>
        </div>
        <div class="flex flex-col">
          <span class="font-metric-num text-metric-num text-on-surface">420+</span>
          <span class="font-body-sm text-tertiary">Penulis Kontributor Komunitas</span>
        </div>
      </div>
      <div class="gap-space-md p-space-xs flex items-center">
        <div class="bg-secondary-container text-primary shrink-0 flex items-center justify-center w-12 h-12 rounded-full">
          <span class="material-symbols-outlined text-[24px]">award_star</span>
        </div>
        <div class="flex flex-col">
          <span class="font-metric-num text-metric-num text-on-surface">98.5%</span>
          <span class="font-body-sm text-tertiary">Tingkat Aksi Praktik Positif</span>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Grid of Recent Blog Posts (3-Column Wireframe Pattern) -->
<section class="pb-space-3xl w-full">
  <div class="max-w-[1280px] mx-auto px-gutter flex flex-col gap-space-xl">
    <div class="md:flex-row md:items-center gap-space-sm flex flex-col justify-between">
      <div>
        <h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Koleksi Artikel Terbaru</h2>
        <p class="font-body-md text-body-md text-on-surface-variant">Belajar dari praktik nyata dan terapkan langsung dalam kehidupan sehari-hari</p>
      </div>
      <div class="flex items-center gap-2">
        <span class="font-label-md text-label-md text-tertiary">Urutkan:</span>
        <button class="bg-surface-container-lowest text-on-surface font-label-md text-label-md px-space-md py-1.5 rounded-full shadow-sm flex items-center gap-1">
          <span>Terbaru</span>
          <span class="material-symbols-outlined text-[16px]">expand_more</span>
        </button>
      </div>
    </div>
    <!-- 3-Column Responsive Grid -->
    <div class="md:grid-cols-2 lg:grid-cols-3 gap-space-xl grid grid-cols-1">
      <!-- Post 1 -->
      <article class="bg-surface-container-lowest rounded-DEFAULT hover:shadow-xl group flex flex-col overflow-hidden transition-all duration-300 shadow-sm">
        <div class="h-52 relative overflow-hidden">
          <img loading="lazy" class="group-hover:scale-105 object-cover w-full h-full transition-transform duration-500" data-alt="A clean modern indoor home composting bin with organic kitchen fruit peelings rich dark organic soil and small green sprout clean Scandinavian aesthetic warm daylight" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCp0MM83p3wgpxu3g2fhIqoP0H1LzcBs5Sl_rorkULrH0BFZlV_oNGypKXbNKi3ERCzZXAn7yNiBwfdlTJz5quOOTPb-q1VkiWpbZyccKYfcqnEen8Nn_G-kCHoRqGFwW0dpSDJeJtMFKZMDznURuOM-sY4VZgeK7vhXSJuNQhGiGfoaqA8R6UJiqOrMPuM7TZS9kcisnkb0CPUbPHS-rkK9faCbBCs8G8vVfN8rKZN7e46kKzF745l" />
          <span class="top-3 left-3 bg-secondary-container text-on-secondary-container font-label-md text-label-md absolute px-3 py-1 rounded-full shadow-sm">
            Tips Praktis
          </span>
        </div>
        <div class="p-space-lg gap-space-md flex flex-col justify-between flex-1">
          <div class="gap-space-xs flex flex-col">
            <span class="font-label-md text-label-md text-tertiary flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">schedule</span> 4 Menit Baca
            </span>
            <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary line-clamp-2 transition-colors">
              5 Cara Sederhana Memulai Kompos Rumahan Tanpa Bau
            </h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
              Memulai pengolahan sisa makanan tidak sesulit yang dibayangkan. Pelajari metode aerobik botol dan ember bertingkat yang bebas lalat dan praktis untuk rumah minimalis.
            </p>
          </div>
          <div class="pt-space-sm flex items-center justify-between">
            <div class="gap-space-xs flex items-center min-w-0">
              <div class="bg-secondary-container text-primary font-label-md text-label-md flex items-center justify-center w-8 h-8 font-bold rounded-full">
                BS
              </div>
              <div class="flex flex-col min-w-0">
                <span class="font-label-md text-label-md text-on-surface truncate">Budi Santoso</span>
                <span class="font-body-sm text-[11px] text-tertiary truncate">14 Mei 2026</span>
              </div>
            </div>
            <a class="w-9 h-9 bg-surface-container hover:bg-primary hover:text-on-primary text-primary flex items-center justify-center transition-colors rounded-full" href="#">
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
          </div>
        </div>
      </article>
      <!-- Post 2 -->
      <article class="bg-surface-container-lowest rounded-DEFAULT hover:shadow-xl group flex flex-col overflow-hidden transition-all duration-300 shadow-sm">
        <div class="h-52 relative overflow-hidden">
          <img loading="lazy" class="group-hover:scale-105 object-cover w-full h-full transition-transform duration-500" data-alt="A smartphone screen displaying a sleek green carbon footprint tracker app interface with graphs eco-score badge next to a reusable coffee tumbler on a bright minimalist wooden desk" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDqdUCldJUyLxuJXSdW-3SepdJJ1wr3QfhfS654Lj71mVjI44tt-kYx4OlgqqBOCnqRw-myEQWewINyvxDDsd55796CTY1TkPkp1hABuQxrN2gjA8lRRVxQitf0uTcjgFhUpj8q9Mt7drQ1L9s_ggiUi4lQV_WTCr-Ut0Y9IAaaF2ZwlSR88BonUOyUP1EKa3D9j40sDK-S2fHTsKe_NkGw9Z0HEcMxxlwvsEdnHVLgrLbin-W-26RO" />
          <span class="top-3 left-3 bg-secondary-container text-on-secondary-container font-label-md text-label-md absolute px-3 py-1 rounded-full shadow-sm">
            Edukasi Hijau
          </span>
        </div>
        <div class="p-space-lg gap-space-md flex flex-col justify-between flex-1">
          <div class="gap-space-xs flex flex-col">
            <span class="font-label-md text-label-md text-tertiary flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">schedule</span> 6 Menit Baca
            </span>
            <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary line-clamp-2 transition-colors">
              Panduan Menghitung Jejak Karbon Harianmu Menggunakan Fitur Eco-Score
            </h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
              Memahami metrik emisi dari mobilitas harian, konsumsi listrik, hingga pilihan makan siang untuk merumuskan aksi mitigasi pribadi yang paling berdampak.
            </p>
          </div>
          <div class="pt-space-sm flex items-center justify-between">
            <div class="gap-space-xs flex items-center min-w-0">
              <div class="bg-primary-container text-on-primary font-label-md text-label-md flex items-center justify-center w-8 h-8 font-bold rounded-full">
                LH
              </div>
              <div class="flex flex-col min-w-0">
                <span class="font-label-md text-label-md text-on-surface truncate">Tim Litbang HijauIn</span>
                <span class="font-body-sm text-[11px] text-tertiary truncate">10 Mei 2026</span>
              </div>
            </div>
            <a class="w-9 h-9 bg-surface-container hover:bg-primary hover:text-on-primary text-primary flex items-center justify-center transition-colors rounded-full" href="#">
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
          </div>
        </div>
      </article>
      <!-- Post 3 -->
      <article class="bg-surface-container-lowest rounded-DEFAULT hover:shadow-xl group flex flex-col overflow-hidden transition-all duration-300 shadow-sm">
        <div class="h-52 relative overflow-hidden">
          <img loading="lazy" class="group-hover:scale-105 object-cover w-full h-full transition-transform duration-500" data-alt="Dense lush green mangrove forest along an Indonesian tidal estuary with clear water reflection intertwined roots and blue sky aerial drone photography" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDyttOMMGXiOLFkaW-91fB6bhlSvd2DXNIrXlgjvPJ3p424-Z9YZHPedxceVlPAood5hzGXYcWkyjLQdHltGynF6UKxQ7pURf1Hxm4BbJ-uHgTScqvj05Nb0yAPCZaUd24617JwAHrafg3IWKWI2s9RzKPS8kr1m4tm0jlKK7lhdwrvYIW9hsDrfu_Xx695Rb6ef1mpb61KDxexJ0W9gwMi_FKRteHv6nmJwk3MKIrWjm4-1G5ea3D-" />
          <span class="top-3 left-3 bg-secondary-container text-on-secondary-container font-label-md text-label-md absolute px-3 py-1 rounded-full shadow-sm">
            Konservasi
          </span>
        </div>
        <div class="p-space-lg gap-space-md flex flex-col justify-between flex-1">
          <div class="gap-space-xs flex flex-col">
            <span class="font-label-md text-label-md text-tertiary flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">schedule</span> 8 Menit Baca
            </span>
            <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary line-clamp-2 transition-colors">
              Mengenal Hutan Mangrove: Benteng Alami Pesisir Indonesia Melawan Abrasi
            </h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
              Ekosistem bakau bukan hanya pelindung garis pantai dari abrasi gelombang, tapi juga penyimpan karbon biru (blue carbon) hingga 5 kali lebih tinggi dibanding hutan darat.
            </p>
          </div>
          <div class="pt-space-sm flex items-center justify-between">
            <div class="gap-space-xs flex items-center min-w-0">
              <div class="bg-secondary-container text-primary font-label-md text-label-md flex items-center justify-center w-8 h-8 font-bold rounded-full">
                SM
              </div>
              <div class="flex flex-col min-w-0">
                <span class="font-label-md text-label-md text-on-surface truncate">Sarah Melati</span>
                <span class="font-body-sm text-[11px] text-tertiary truncate">04 Mei 2026</span>
              </div>
            </div>
            <a class="w-9 h-9 bg-surface-container hover:bg-primary hover:text-on-primary text-primary flex items-center justify-center transition-colors rounded-full" href="#">
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
          </div>
        </div>
      </article>
      <!-- Post 4 -->
      <article class="bg-surface-container-lowest rounded-DEFAULT hover:shadow-xl group flex flex-col overflow-hidden transition-all duration-300 shadow-sm">
        <div class="h-52 relative overflow-hidden">
          <img loading="lazy" class="group-hover:scale-105 object-cover w-full h-full transition-transform duration-500" data-alt="A stylish young professional carrying a canvas tote bag stainless steel water bottle and reusable glass lunch box in a sunlit modern eco-friendly co-working space" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCFCCcZ8xbooUOApQ3yZ-zxuuqQlS_MlpwsDRLOgYIxkbLPuleIKLCJ-q5x-wOu2KTiPPEmfF7QAQHQClYcKSd6CFhiR0XJObIi86ibedpWpEre3K6jLWDOar7baam-2pY_22dXEz0JzHHzYzaTot-6vlRKtfzKFBD3ONPKHG9ZsTf3WMS0_9HD36akC1DvmmcWF21ewGYXup9rDK5Kv7xF6DxmEKmIPkTwh12M6Eej_dLmZRQZwLrr" />
          <span class="top-3 left-3 bg-secondary-container text-on-secondary-container font-label-md text-label-md absolute px-3 py-1 rounded-full shadow-sm">
            Gaya Hidup
          </span>
        </div>
        <div class="p-space-lg gap-space-md flex flex-col justify-between flex-1">
          <div class="gap-space-xs flex flex-col">
            <span class="font-label-md text-label-md text-tertiary flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">schedule</span> 5 Menit Baca
            </span>
            <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary line-clamp-2 transition-colors">
              Transformasi Gaya Hidup Zero-Waste untuk Mahasiswa dan Pekerja Kantoran
            </h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
              Membawa bekal, menolak sedotan plastik, dan belanja curah. Panduan taktis memulai kebiasaan tanpa beban finansial maupun rasa canggung sosial.
            </p>
          </div>
          <div class="pt-space-sm flex items-center justify-between">
            <div class="gap-space-xs flex items-center min-w-0">
              <div class="bg-secondary-container text-primary font-label-md text-label-md flex items-center justify-center w-8 h-8 font-bold rounded-full">
                AP
              </div>
              <div class="flex flex-col min-w-0">
                <span class="font-label-md text-label-md text-on-surface truncate">Andi Pratama</span>
                <span class="font-body-sm text-[11px] text-tertiary truncate">29 Apr 2026</span>
              </div>
            </div>
            <a class="w-9 h-9 bg-surface-container hover:bg-primary hover:text-on-primary text-primary flex items-center justify-center transition-colors rounded-full" href="#">
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
          </div>
        </div>
      </article>
      <!-- Post 5 -->
      <article class="bg-surface-container-lowest rounded-DEFAULT hover:shadow-xl group flex flex-col overflow-hidden transition-all duration-300 shadow-sm">
        <div class="h-52 relative overflow-hidden">
          <img loading="lazy" class="group-hover:scale-105 object-cover w-full h-full transition-transform duration-500" data-alt="Indonesian youth volunteer group operating digital weighing scale sorting plastic bottles and cardboard boxes in a lively community waste bank center in Yogyakarta" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCJz24SGm2S2CWfTSBHf5Bn23rlRi9Z1BlFoxpe9lC8cfDU8_SSiYafohb9e2dWuBiJF0e1GK5h0Jtb1anKW5TD_uEtfbzkqZMWrgs-aGUREbfdJA4na_913bxIce9yDFpylS3FZpdgXtOHkiPNjqXJ-RLx_uoqgFaApxuKe19Fhy7x1486QvZU46qUOYzCv6CGjduuoIbIP6-UY_M6fdPZPQWi9V9-IkhQqAfjcYadcuev3dB7QBsG" />
          <span class="top-3 left-3 bg-secondary-container text-on-secondary-container font-label-md text-label-md absolute px-3 py-1 rounded-full shadow-sm">
            Cerita Komunitas
          </span>
        </div>
        <div class="p-space-lg gap-space-md flex flex-col justify-between flex-1">
          <div class="gap-space-xs flex flex-col">
            <span class="font-label-md text-label-md text-tertiary flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">schedule</span> 7 Menit Baca
            </span>
            <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary line-clamp-2 transition-colors">
              Wawancara Eksklusif: Komunitas Pemuda Penggerak Bank Sampah Digital di Yogyakarta
            </h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
              Bagaimana inovasi tabungan sampah berbasis QR code mampu mengubah 12 ton sampah non-organik per bulan menjadi beasiswa pendidikan bagi anak-anak desa.
            </p>
          </div>
          <div class="pt-space-sm flex items-center justify-between">
            <div class="gap-space-xs flex items-center min-w-0">
              <div class="bg-secondary-container text-primary font-label-md text-label-md flex items-center justify-center w-8 h-8 font-bold rounded-full">
                SR
              </div>
              <div class="flex flex-col min-w-0">
                <span class="font-label-md text-label-md text-on-surface truncate">Siti Rahma</span>
                <span class="font-body-sm text-[11px] text-tertiary truncate">25 Apr 2026</span>
              </div>
            </div>
            <a class="w-9 h-9 bg-surface-container hover:bg-primary hover:text-on-primary text-primary flex items-center justify-center transition-colors rounded-full" href="#">
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
          </div>
        </div>
      </article>
      <!-- Post 6 -->
      <article class="bg-surface-container-lowest rounded-DEFAULT hover:shadow-xl group flex flex-col overflow-hidden transition-all duration-300 shadow-sm">
        <div class="h-52 relative overflow-hidden">
          <img loading="lazy" class="group-hover:scale-105 object-cover w-full h-full transition-transform duration-500" data-alt="Conceptual artistic image of circular economy symbol surrounded by clean repurposed glass jars cloth bags and bamboo utensils minimal clean green studio lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBhxqunXDnvO84XCN-Cm_aGueiVuJViquuguwJiZrNrDshg1wRtOCXTC-_Zjcnemp1d1lmuKui8_fWj1Z3voVhUC6sV-3YCr-RHj265Ir1Vv2HxqoxJEKaO_B6PaiIgnS1JBfK8d8bDiYPza72MS-Sl2QESVlwzPWVuFf4dx-hgcOlty9AyMxn8iyeln3mNKtyCdwDCeqQepDgaGtEW-uujOi7jM3E-DqKFFjG8Bk692qaoBLQdUWVP" />
          <span class="top-3 left-3 bg-secondary-container text-on-secondary-container font-label-md text-label-md absolute px-3 py-1 rounded-full shadow-sm">
            Wawasan
          </span>
        </div>
        <div class="p-space-lg gap-space-md flex flex-col justify-between flex-1">
          <div class="gap-space-xs flex flex-col">
            <span class="font-label-md text-label-md text-tertiary flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">schedule</span> 6 Menit Baca
            </span>
            <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary line-clamp-2 transition-colors">
              Mengapa Daur Ulang Saja Tidak Cukup: Prinsip Refuse dan Reduce yang Sering Terlupakan
            </h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
              Membongkar mitos daur ulang plastik tak terbatas serta alasan mengapa penghentian konsumsi plastik sekali pakai adalah jalan keluar paling fundamental bagi krisis sampah.
            </p>
          </div>
          <div class="pt-space-sm flex items-center justify-between">
            <div class="gap-space-xs flex items-center min-w-0">
              <div class="bg-secondary-container text-primary font-label-md text-label-md flex items-center justify-center w-8 h-8 font-bold rounded-full">
                KG
              </div>
              <div class="flex flex-col min-w-0">
                <span class="font-label-md text-label-md text-on-surface truncate">Kevin Gunawan</span>
                <span class="font-body-sm text-[11px] text-tertiary truncate">20 Apr 2026</span>
              </div>
            </div>
            <a class="w-9 h-9 bg-surface-container hover:bg-primary hover:text-on-primary text-primary flex items-center justify-center transition-colors rounded-full" href="#">
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
          </div>
        </div>
      </article>
    </div>
    <!-- Pagination / Load More Pill -->
    <div class="pt-space-md flex items-center justify-center">
      <button class="bg-surface-container-lowest hover:bg-secondary-container text-primary font-label-lg text-label-lg px-space-xl py-space-sm flex items-center gap-2 transition-all rounded-full shadow-sm">
        <span>Muat Artikel Lainnya</span>
        <span class="material-symbols-outlined text-[18px]">expand_more</span>
      </button>
    </div>
  </div>
</section>
<!-- Author Community Submission Banner -->
<section class="pb-space-2xl w-full">
  <div class="max-w-[1280px] mx-auto px-gutter">
    <div class="bg-surface-container-high p-space-xl md:flex-row gap-space-lg flex flex-col items-center justify-between rounded-lg shadow-sm">
      <div class="gap-space-lg flex items-center">
        <div class="bg-secondary-container text-primary shrink-0 flex items-center justify-center w-16 h-16 rounded-full">
          <span class="material-symbols-outlined text-[32px]">edit_note</span>
        </div>
        <div class="flex flex-col gap-1">
          <div class="inline-flex items-center gap-1.5 text-primary font-label-md text-label-md">
            <span class="material-symbols-outlined text-[16px]">stars</span>
            Kontributor Hijau
          </div>
          <h3 class="font-headline-md text-headline-md text-on-surface">Punya Cerita atau Tips Inspiratif?</h3>
          <p class="font-body-md text-body-md text-on-surface-variant max-w-xl">
            Kirimkan tulisan, panduan praktis, atau dokumentasi aksi komunitasmu. Dapatkan Eco Score dan publikasikan ceritamu ke lebih dari 15.000 pembaca!
          </p>
        </div>
      </div>
      <div class="shrink-0 gap-space-sm md:w-auto flex items-center w-full">
        <a class="md:w-auto bg-primary hover:bg-secondary text-on-primary font-label-lg text-label-lg px-space-xl py-space-sm w-full text-center transition-all rounded-full shadow-md" href="#">
          Tulis Artikel Sekarang
        </a>
      </div>
    </div>
  </div>
</section>
<!-- Newsletter & Community Digest CTA Box (Mint-Green Background) -->
<section class="pb-space-3xl w-full">
  <div class="max-w-[1280px] mx-auto px-gutter">
    <div class="bg-secondary-container/50 p-space-xl lg:p-space-2xl lg:flex-row gap-space-xl flex flex-col items-center justify-between rounded-lg shadow-sm">
      <div class="gap-space-sm lg:text-left flex flex-col max-w-xl text-center">
        <div class="lg:justify-start text-primary font-label-md text-label-md inline-flex items-center justify-center gap-2">
          <span class="material-symbols-outlined text-[18px]">mark_email_read</span>
          <span>Warta Mingguan HijauIn</span>
        </div>
        <h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
          Dapatkan Rangkuman Aksi Hijau Mingguan Langsung di Emailmu
        </h2>
        <p class="font-body-md text-body-md text-on-surface-variant">
          Setiap hari Jumat kami merangkum tips zero-waste teruji, peluang volunteer terbaru, serta kabar baik pemulihan lingkungan tanpa spam.
        </p>
        <div class="lg:justify-start gap-space-md text-tertiary font-body-sm text-label-md flex items-center justify-center pt-1">
          <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">check_circle</span> 100% Gratis</span>
          <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">check_circle</span> Berhenti kapan saja</span>
        </div>
      </div>
      <!-- Subscription Form Pill -->
      <div class="lg:w-auto flex-1 w-full max-w-md">
        <form method="POST" class="flex flex-col sm:flex-row items-stretch bg-surface-container-lowest p-1.5 rounded-full shadow-md gap-2">
          <input type="hidden" name="community_newsletter" value="1" />
          <div class="pl-space-md flex items-center flex-1">
            <span class="material-symbols-outlined text-outline text-[20px] mr-2">mail</span>
            <input class="font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none w-full py-2 bg-transparent" name="newsletter_email" placeholder="Masukkan alamat emailmu..." required="" type="email" />
          </div>
          <button class="bg-primary hover:bg-secondary text-on-primary font-label-lg text-label-lg px-space-xl shrink-0 py-3 transition-all rounded-full" type="submit">
            Berlangganan
          </button>
        </form>
        <?php if ($newsletterMessage !== ''): ?>
          <p role="status" class="font-body-sm text-[12px] text-tertiary mt-2"><?= htmlspecialchars($newsletterMessage, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <p class="font-body-sm text-[12px] text-tertiary text-center lg:text-left mt-2 pl-space-sm">
          Privasi terlindungi. Kami menghargai kotak masuk Anda.
        </p>
      </div>
    </div>
  </div>
</section>
</div>
</main>
<?php
include '../includes/Footer.php';
?>