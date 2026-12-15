<?php
require_once APP_DIR . '/utils/landing_page.php';

// 1. Panggil Header & Navbar
$pageTitle = 'Tentang Kami - HijauIn';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<?php
// Data Values (Hero Bottom Cards)
$values = [
  [
    "icon" => "/assets/tentang-kami/target.webp",
    "title" => "Aksi Kecil Dampak Besar",
    "desc" => "Setiap aksi sederhana yang kamu lakukan, berkontribusi untuk perubahan besar bagi bumi.",
  ],
  [
    "icon" => "/assets/tentang-kami/person.webp",
    "title" => "Bersama Komunitas",
    "desc" => "Bergerak bersama komunitas peduli lingkungan untuk menginspirasi dan saling mendukung.",
  ],
  [
    "icon" => "/assets/tentang-kami/chart.webp",
    "title" => "Data & Teknologi untuk Perubahan",
    "desc" => "Menggunakan teknologi dan data untuk melacak, memahami, dan memaksimalkan dampak positif kita bersama.",
  ],
];
$values = fetchLandingPageContent('tentang', 'values', $values);

// Data Misi, Visi & Nilai Kami
$missions = [
  [
    "icon" => "/assets/tentang-kami/target.webp",
    "title" => "Misi",
    "desc" => "Memberdayakan setiap individu\nmelalui teknologi dan komunitas\nuntuk melakukan aksi positif bagi\nlingkungan setiap hari.",
  ],
  [
    "icon" => "/assets/tentang-kami/eye.webp",
    "title" => "Visi",
    "desc" => "Menjadi platform terdepan di Indonesia\nyang mendorong gaya hidup berkelanjutan\nmelalui teknologi, edukasi, dan\nkolaborasi komunitas.",
  ],
  [
    "icon" => "/assets/tentang-kami/lovr.webp",
    "title" => "Nilai Kami",
    "values" => [
      "Peduli Lingkungan",
      "Inovatif & Adaptif",
      "Kolaboratif",
      "Transparan & Terpercaya",
    ],
  ],
];
$missions = fetchLandingPageContent('tentang', 'missions', $missions);

// Data Perjalanan / Timeline
$journey = [
  [
    "icon" => "/assets/tentang-kami/tanaman.webp",
    "year" => "2022",
    "desc" => "Berawal dari ide kecil\nuntuk mendorong\nkebiasaan hijau di\nsekitar kita.",
  ],
  [
    "icon" => "/assets/tentang-kami/person2.webp",
    "year" => "2023",
    "desc" => "HijauIn mulai\ndikembangkan dan\nmembangun komunitas\npertama.",
  ],
  [
    "icon" => "/assets/tentang-kami/roket.webp",
    "year" => "2024",
    "desc" => "Platform resmi diluncurkan\ndan ribuan pengguna\nmulai bergabung.",
  ],
  [
    "icon" => "/assets/tentang-kami/bumi.webp",
    "year" => "2025",
    "desc" => "Ekspansi ke berbagai\nkota di Indonesia dan\nbekerja sama dengan\nberbagai organisasi.",
  ],
  [
    "icon" => "/assets/tentang-kami/pohon.webp",
    "year" => "Masa Depan",
    "desc" => "Terus berinovasi untuk\nmenciptakan dampak\npositif yang lebih besar\nbagi bumi.",
  ],
];
$journey = fetchLandingPageContent('tentang', 'journey', $journey);

// Data Statistik Dampak
$stats = [
  [
    "icon" => "/assets/tentang-kami/daun.webp",
    "value" => "125.430+",
    "label" => "Aksi Hijau Tercatat",
  ],
  [
    "icon" => "/assets/tentang-kami/person2.webp",
    "value" => "15.000+",
    "label" => "Komunitas Aktif",
  ],
  [
    "icon" => "/assets/tentang-kami/bumi.webp",
    "value" => "320+",
    "label" => "Kota di Indonesia",
  ],
  [
    "icon" => "/assets/tentang-kami/co2.webp",
    "value" => "82.340+ kg",
    "label" => "CO₂ Berhasil Dikurangi",
  ],
  [
    "icon" => "/assets/tentang-kami/pohon.webp",
    "value" => "5.243",
    "label" => "Pohon Ditanam",
  ],
];
$stats = fetchLandingPageContent('tentang', 'stats', $stats);

// Data Fitur / Mengapa HijauIn
$features = [
  [
    "icon" => "/assets/tentang-kami/hp2.webp",
    "title" => "Mudah Digunakan",
    "desc" => "Antarmuka yang sederhana membuat siapa saja\nbisa mulai hidup hijau dengan mudah.",
  ],
  [
    "icon" => "/assets/tentang-kami/bumi2.webp",
    "title" => "Dampak Nyata",
    "desc" => "Setiap aksimu tercatat dan memberikan dampak\npositif nyata untuk bumi.",
  ],
  [
    "icon" => "/assets/tentang-kami/person3.webp",
    "title" => "Komunitas Positif",
    "desc" => "Bergabung dengan ribuan orang yang memiliki\nvisi yang sama untuk bumi yang lebih baik.",
  ],
  [
    "icon" => "/assets/tentang-kami/keamanan.webp",
    "title" => "Aman & Terpercaya",
    "desc" => "Data kamu aman bersama kami dan hanya digunakan\nuntuk tujuan kebaikan.",
  ],
];
$features = fetchLandingPageContent('tentang', 'features', $features);
?>

<main class="flex flex-col items-center w-full overflow-x-hidden bg-white">
  <!-- Hero Section -->
  <section class="sm:px-8 lg:px-16 lg:pt-24 lg:pb-16 relative flex flex-col items-center justify-center w-full px-4 pt-12 pb-12 mx-auto overflow-hidden bg-white">
    <div class="lg:mb-16 lg:flex-row lg:gap-0 flex flex-col items-center justify-between w-full gap-10 mb-12">
      <!-- Left Text Content -->
      <div class="lg:w-1/2 lg:items-start lg:pr-12 lg:text-left z-10 flex flex-col items-center w-full text-center">
        <!-- Badge -->
        <div
          data-aos="fade-down"
          data-aos-duration="700"
          class="mb-4 inline-flex items-center gap-2 rounded-full bg-[#F2FAF3] px-4 py-2 text-sm font-semibold text-[#11773D] sm:mb-5 sm:text-base">
          <i class="fa-solid fa-leaf sm:text-base text-sm"></i>
          Tentang HijauIn
        </div>

        <!-- Heading -->
        <h1
          data-aos="fade-right"
          data-aos-delay="150"
          data-aos-duration="900"
          class="mb-4 text-3xl font-bold leading-[1.15] tracking-[-0.03em] text-[#0B0F1F] sm:mb-6 sm:text-5xl xl:text-[60px] xl:leading-[1.12]">
          Teknologi untuk
          <br />
          Hidup yang <span class="text-[#11773D]">Lebih Hijau</span>
        </h1>

        <!-- Description -->
        <p
          data-aos="fade-right"
          data-aos-delay="300"
          data-aos-duration="900"
          class="mb-6 max-w-130 text-base leading-7 text-[#667085] sm:mb-8 sm:text-[18px] sm:leading-9">
          HijauIn adalah platform digital yang menghubungkan teknologi, kebiasaan positif, dan komunitas untuk menciptakan dampak nyata bagi bumi dan generasi mendatang.
        </p>

        <!-- Button -->
        <button
          data-aos="fade-up"
          data-aos-delay="450"
          data-aos-duration="800"
          class="flex h-12.5 items-center gap-2 rounded-xl border border-[#11773D] bg-white px-6 text-[15px] font-semibold text-[#11773D] transition hover:bg-[#F4FAF5] cursor-pointer sm:h-13.5 sm:px-7 sm:text-[16px]">
          Misi Kami
          <i class="fa-solid fa-arrow-right text-[13px]"></i>
        </button>
      </div>

      <!-- Right Image Content -->
      <div
        data-aos="fade-left"
        data-aos-delay="200"
        data-aos-duration="1000"
        class="h-70 sm:h-100 lg:h-125 lg:block lg:w-1/2 relative z-10 hidden w-full">
        <!-- Decorative Background Blob -->
        <div class="absolute top-1/2 left-1/2 -z-10 h-80 w-[320px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#EAF7EF] blur-3xl sm:h-112.5 sm:w-112.5 lg:h-150 lg:w-150"></div>

        <img loading="lazy"
          src="/assets/tentang-kami/hero.webp"
          alt="Sustainable City"
          class="object-contain w-full h-full" />

        <i class="fa-solid fa-leaf absolute top-4 left-2 -rotate-12 transform text-3xl text-[#11773D] opacity-40 sm:top-10 sm:left-0 sm:text-5xl"></i>
        <i class="fa-solid fa-leaf absolute right-4 bottom-8 rotate-45 transform text-4xl text-[#11773D] opacity-30 sm:right-10 sm:bottom-20 sm:text-6xl"></i>
      </div>
    </div>

    <!-- Value Cards -->
    <div
      data-aos="fade-up"
      data-aos-duration="800"
      class="z-20 w-full overflow-hidden rounded-[22px] border border-[#EEF2F1] bg-white shadow-md">
      <div class="lg:grid-cols-3 grid grid-cols-1">
        <?php foreach ($values as $index => $item): ?>
          <?php
          $delay = $index * 150;
          $borderClass = ($index !== count($values) - 1) ? "border-b border-[#EEF2F1] lg:border-b-0 lg:border-r" : "";
          ?>
          <div
            data-aos="fade-up"
            data-aos-delay="<?php echo $delay; ?>"
            data-aos-duration="800"
            class="flex flex-col items-center gap-4 p-6 text-center sm:flex-row sm:items-start sm:gap-5 sm:p-8 sm:text-left <?php echo $borderClass; ?>">
            <!-- Icon -->
            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#F2FAF4] sm:h-18 sm:w-18">
              <img loading="lazy"
                src="<?php echo htmlspecialchars($item['icon']); ?>"
                alt="<?php echo htmlspecialchars($item['title']); ?>"
                width="40"
                height="40"
                class="object-contain" />
            </div>

            <!-- Text -->
            <div>
              <h3 class="mb-2 text-lg font-bold leading-snug text-[#0B0F1F] sm:text-[20px]">
                <?php echo htmlspecialchars($item['title']); ?>
              </h3>

              <p class="text-sm leading-relaxed text-[#667085] sm:text-[15px]">
                <?php echo htmlspecialchars($item['desc']); ?>
              </p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Misi, Visi & Nilai Kami -->
    <section class="relative mx-auto w-full overflow-hidden rounded-[22px] bg-white px-0 py-10 sm:px-4 lg:px-16 lg:py-12">
      <!-- Decoration -->
      <div class="absolute bottom-0 -left-12 h-28 w-28 rounded-full bg-[#EEF8F1] opacity-70 blur-2xl"></div>
      <div class="absolute -right-10 top-0 h-28 w-28 rounded-full bg-[#EEF8F1] opacity-70 blur-2xl"></div>

      <!-- Header -->
      <div
        data-aos="fade-right"
        data-aos-duration="800"
        class="sm:mb-8 lg:justify-start flex items-center justify-center gap-2 mb-6">
        <h2 class="text-2xl font-bold text-[#0B0F1F] sm:text-[30px]">
          Misi, Visi & Nilai Kami
        </h2>
        <i class="fa-solid fa-leaf text-base text-[#11773D] sm:text-lg"></i>
      </div>

      <!-- Cards Grid -->
      <div class="md:grid-cols-2 lg:grid-cols-3 grid items-stretch grid-cols-1 gap-6">
        <?php foreach ($missions as $index => $item): ?>
          <?php $delay = $index * 150; ?>
          <div
            data-aos="fade-up"
            data-aos-delay="<?php echo $delay; ?>"
            data-aos-duration="800"
            class="rounded-[22px] border border-[#E8ECEA] bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md flex flex-col justify-between sm:p-8">
            <div>
              <!-- Header (Icon & Title) -->
              <div class="sm:mb-6 flex items-center gap-4 mb-5">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#F2FAF4] sm:h-15.5 sm:w-15.5">
                  <img loading="lazy"
                    src="<?php echo htmlspecialchars($item['icon']); ?>"
                    alt="<?php echo htmlspecialchars($item['title']); ?>"
                    width="38"
                    height="38"
                    class="object-contain" />
                </div>

                <h3 class="text-2xl font-bold text-[#0B0F1F] sm:text-[28px]">
                  <?php echo htmlspecialchars($item['title']); ?>
                </h3>
              </div>

              <!-- Misi & Visi Desc -->
              <?php if (isset($item['desc'])): ?>
                <p class="text-sm leading-relaxed text-[#667085] sm:text-[15px]">
                  <?php echo htmlspecialchars($item['desc']); ?>
                </p>
              <?php endif; ?>

              <!-- Nilai Kami List -->
              <?php if (isset($item['values'])): ?>
                <ul class="space-y-3.5">
                  <?php foreach ($item['values'] as $value): ?>
                    <li class="flex items-center gap-3 text-sm font-medium text-[#667085] sm:text-[15px]">
                      <i class="fa-solid fa-circle-check text-[15px] text-[#6BC047]"></i>
                      <span><?php echo htmlspecialchars($value); ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Perjalanan HijauIn -->
    <section class="sm:px-4 lg:px-16 lg:py-24 w-full px-0 py-12 mx-auto bg-white">
      <!-- Header -->
      <div
        data-aos="fade-right"
        data-aos-duration="800"
        class="sm:mb-14 lg:justify-start flex items-center justify-center gap-2 mb-10">
        <h2 class="text-2xl font-bold text-[#0B0F1F] sm:text-[30px]">
          Perjalanan <span class="text-[#11773D]">HijauIn</span>
        </h2>
        <i class="fa-solid fa-leaf text-base text-[#11773D] sm:text-lg"></i>
      </div>

      <!-- Timeline -->
      <div class="relative">
        <!-- Green line -->
        <div class="absolute left-17.5 right-22.5 top-8.5 hidden h-0.5 bg-[#11773D] lg:block"></div>

        <!-- Dashed end -->
        <div class="absolute right-6 top-8.5 hidden h-0.5 w-16 border-t-2 border-dashed border-[#11773D] lg:block"></div>

        <!-- Arrow -->
        <i class="fa-solid fa-arrow-right absolute right-0 top-7 hidden text-[14px] text-[#11773D] lg:block"></i>

        <div class="gap-y-10 sm:grid-cols-2 sm:gap-x-6 lg:grid-cols-5 lg:gap-0 grid grid-cols-1">
          <?php foreach ($journey as $index => $item): ?>
            <?php $delay = $index * 180; ?>
            <div
              data-aos="fade-up"
              data-aos-delay="<?php echo $delay; ?>"
              data-aos-duration="800"
              class="flex flex-col items-center px-2 text-center">
              <!-- Circle -->
              <div class="relative z-10 mb-4 flex h-20 w-20 items-center justify-center rounded-full border border-[#EEF2F1] bg-white shadow-md sm:mb-5 sm:h-23.5 sm:w-23.5">
                <img loading="lazy"
                  src="<?php echo htmlspecialchars($item['icon']); ?>"
                  alt="<?php echo htmlspecialchars($item['year']); ?>"
                  width="60"
                  height="60"
                  class="sm:h-15 sm:w-15 object-contain w-12 h-12" />
              </div>

              <!-- Year -->
              <h3 class="mb-2 text-2xl font-bold text-[#11773D] sm:mb-4 sm:text-[28px]">
                <?php echo htmlspecialchars($item['year']); ?>
              </h3>

              <!-- Description -->
              <p class="max-w-xs text-sm leading-relaxed text-[#667085] sm:max-w-52.5 sm:text-[15px]">
                <?php echo htmlspecialchars($item['desc']); ?>
              </p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Dampak yang Telah Kami Ciptakan -->
    <section class="sm:px-4 lg:px-16 lg:py-20 w-full px-0 py-12 mx-auto">
      <!-- Header -->
      <div
        data-aos="fade-right"
        data-aos-duration="800"
        class="sm:mb-8 lg:justify-start flex items-center justify-center gap-2 mb-6">
        <h2 class="text-2xl font-bold text-[#0B0F1F] sm:text-[30px]">
          Dampak yang Telah Kami Ciptakan
        </h2>
        <i class="fa-solid fa-leaf text-base text-[#11773D] sm:text-lg"></i>
      </div>

      <!-- Card -->
      <div
        data-aos="fade-up"
        data-aos-duration="800"
        class="overflow-hidden rounded-[20px] border border-[#E8ECEA] bg-white shadow-sm">
        <div class="grid grid-cols-1 divide-y divide-[#EEF2F1] sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-3 xl:grid-cols-5">
          <?php foreach ($stats as $index => $item): ?>
            <?php
            $delay = $index * 150;
            $borderClass = ($index !== count($stats) - 1) ? "border-[#EEF2F1] sm:border-b sm:even:border-l lg:odd:border-r lg:even:border-l-0 xl:border-b-0 xl:border-r" : "";
            ?>
            <div
              data-aos="fade-up"
              data-aos-delay="<?php echo $delay; ?>"
              data-aos-duration="800"
              class="flex items-center gap-4 px-5 py-6 sm:px-6 sm:py-7 <?php echo $borderClass; ?>">
              <!-- Icon -->
              <img loading="lazy"
                src="<?php echo htmlspecialchars($item['icon']); ?>"
                alt="<?php echo htmlspecialchars($item['label']); ?>"
                width="75"
                height="75"
                class="h-14 w-14 shrink-0 object-contain sm:h-18.75 sm:w-18.75" />

              <!-- Text -->
              <div>
                <h3 class="text-xl font-bold leading-none text-[#11773D] sm:text-[25px]">
                  <?php echo htmlspecialchars($item['value']); ?>
                </h3>

                <p class="mt-2 text-xs font-medium text-[#667085] sm:text-[13px] xl:whitespace-nowrap">
                  <?php echo htmlspecialchars($item['label']); ?>
                </p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Mengapa HijauIn Section -->
    <section class="sm:px-4 lg:flex-row lg:gap-12 lg:px-16 lg:py-12 flex flex-col items-center justify-between w-full gap-8 px-0 py-10 mx-auto bg-white">
      <!-- Left Image (Mockup HP) -->
      <div
        data-aos="fade-right"
        data-aos-duration="1000"
        class="relative h-80 w-full shrink-0 sm:h-105 lg:h-137.5 lg:w-1/2">
        <img loading="lazy"
          src="/assets/tentang-kami/hp.webp"
          alt="App Preview"
          class="object-contain w-full h-full" />
      </div>

      <!-- Right Content (List Fitur) -->
      <div class="lg:w-1/2 flex flex-col w-full">
        <!-- Header -->
        <div
          data-aos="fade-left"
          data-aos-duration="800"
          class="lg:justify-start flex items-center justify-center gap-2 mb-6">
          <h2 class="text-2xl font-semibold text-[#0B0F1F] sm:text-[35px]">
            Mengapa <span class="text-[#11773D]">HijauIn?</span>
          </h2>
          <i class="fa-solid fa-leaf text-base text-[#11773D] sm:text-lg"></i>
        </div>

        <!-- List Cards -->
        <div class="space-y-4">
          <?php foreach ($features as $index => $item): ?>
            <?php $delay = $index * 150; ?>
            <div
              data-aos="fade-left"
              data-aos-delay="<?php echo $delay; ?>"
              data-aos-duration="800"
              class="flex items-center rounded-[18px] border border-[#E8ECEA] bg-white px-4 py-4 shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md sm:px-6">
              <!-- Icon -->
              <div class="mr-4 flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#F2FAF4] sm:mr-5 sm:h-13.5 sm:w-13.5">
                <img loading="lazy"
                  src="<?php echo htmlspecialchars($item['icon']); ?>"
                  alt="<?php echo htmlspecialchars($item['title']); ?>"
                  width="38"
                  height="38"
                  class="h-7 w-7 object-contain sm:h-9.5 sm:w-9.5" />
              </div>

              <!-- Text -->
              <div class="flex-1">
                <h3 class="mb-1 text-base font-bold text-[#0B0F1F] sm:text-[18px]">
                  <?php echo htmlspecialchars($item['title']); ?>
                </h3>

                <p class="text-xs leading-relaxed text-[#667085] sm:text-[14px]">
                  <?php echo htmlspecialchars($item['desc']); ?>
                </p>
              </div>

              <!-- Check Icon -->
              <div class="ml-3 flex h-6 w-6 shrink-0 items-center justify-center rounded-full border-2 border-[#11773D] sm:ml-5 sm:h-7 sm:w-7">
                <i class="fa-solid fa-check text-[11px] text-[#11773D] sm:text-[12px]"></i>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Bottom CTA -->
    <section class="sm:px-4 lg:px-16 lg:pt-12 lg:pb-24 w-full px-0 pt-10 pb-12 mx-auto">
      <div class="relative flex flex-col items-center justify-between gap-6 overflow-hidden rounded-[22px] border border-[#E8ECEA] bg-[#F5FBF6] px-6 py-8 shadow-sm sm:px-10 lg:h-55 lg:flex-row lg:gap-4 lg:py-0">
        <!-- Left Illustration -->
        <div
          data-aos="fade-right"
          data-aos-duration="1000"
          class="relative z-10 hidden h-65 w-55 shrink-0 lg:block xl:absolute xl:bottom-0 xl:left-8 xl:h-87.5 xl:w-70">
          <img loading="lazy"
            src="/assets/tentang-kami/cta.webp"
            alt="CTA"
            class="object-contain object-bottom w-full h-full" />
        </div>

        <!-- Content -->
        <div
          data-aos="fade-up"
          data-aos-delay="200"
          data-aos-duration="900"
          class="z-10 flex w-full flex-col justify-center text-center lg:w-[45%] lg:text-left xl:ml-75 xl:w-[42%]">
          <h2 class="mb-3 text-xl font-bold leading-[1.35] text-[#0B0F1F] sm:mb-4 sm:text-[24px]">
            Yuk, wujudkan masa depan
            <br class="sm:inline hidden" />
            yang lebih hijau bersama <span class="text-[#11773D]">HijauIn!</span>
          </h2>

          <p class="text-sm leading-7 text-[#667085] sm:text-[16px] sm:leading-8">
            Satu langkah kecil dari kita, bisa menjadi perubahan besar
            <br class="sm:inline hidden" />
            untuk bumi yang kita cintai.
          </p>
        </div>

        <!-- Buttons -->
        <div
          data-aos="fade-left"
          data-aos-delay="350"
          data-aos-duration="900"
          class="z-10 flex w-full flex-col justify-center gap-3 sm:w-auto sm:flex-row lg:w-[24%] lg:flex-col lg:gap-4 xl:w-[20%]">
          <button class="group flex h-12 items-center justify-center gap-3 rounded-xl bg-[#11773D] px-6 text-sm font-semibold text-white transition hover:bg-[#0E6534] cursor-pointer sm:text-[16px] whitespace-nowrap">
            Daftar Gratis Sekarang
            <span class="h-7 w-7 shrink-0 bg-white/15 flex items-center justify-center rounded-full">
              <i class="fa-solid fa-arrow-right text-[12px]"></i>
            </span>
          </button>

          <a href="https://drive.google.com/file/d/1znR53t3KfY0CFqTbBeKTPTe7gCRkp0-4/view?usp=sharing" target="_blank" class="group flex h-12 items-center justify-center gap-3 rounded-xl border border-[#11773D] bg-white px-6 text-sm font-semibold text-[#11773D] transition hover:bg-[#F2FAF4] cursor-pointer sm:text-[16px] whitespace-nowrap">
            Lihat Cara Kerja
            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#11773D] text-white">
              <i class="fa-solid fa-arrow-right text-[12px]"></i>
            </span>
          </a>
        </div>

        <!-- Right Leaves -->
        <img loading="lazy"
          data-aos="fade-left"
          data-aos-delay="500"
          data-aos-duration="900"
          src="/assets/tentang-kami/duan.webp"
          alt="Leaves"
          width="120"
          height="180"
          class="top-10 lg:block absolute bottom-0 right-0 hidden object-contain" />
      </div>
    </section>
</main>

<!-- AOS Script Initialization -->
<?php
include '../includes/Footer.php';
?>