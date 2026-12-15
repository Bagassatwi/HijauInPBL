<?php
require_once dirname(__DIR__, 2) . '/utils/landing_page.php';

// 1. Panggil Header (Layout Atas: <head>, Navbar, Tailwind, FontAwesome)
$pageTitle = 'HijauIn - Selamatkan Bumi!';
$pageBodyClass = 'bg-white text-gray-800';
include '../includes/header.php';
include '../includes/navbar.php';

// --- DATA ARRAY HALAMAN CARA KERJA ---
$steps = [
    [
        "num" => "01",
        "icon" => "/assets/beranda/catataksi3.webp",
        "title" => "Catat Aksi",
        "desc" => "Catat aksi ramah lingkunganmu setiap hari dengan mudah.",
    ],
    [
        "num" => "02",
        "icon" => "/assets/beranda/ai-rekomendasi.webp",
        "title" => "AI Menganalisis",
        "desc" => "AI menganalisis aksimu dan memberi insight personal yang cerdas.",
    ],
    [
        "num" => "03",
        "icon" => "/assets/cara-kerja/poin.webp",
        "title" => "Dapatkan Poin",
        "desc" => "Setiap aksi positif akan memberikan Eco Score yang bisa kamu lihat.",
    ],
    [
        "num" => "04",
        "icon" => "/assets/beranda/ikutchallange.webp",
        "title" => "Ikut Challenge",
        "desc" => "Ikuti tantangan seru dan selesaikan misi untuk meraih hadiah menarik.",
    ],
    [
        "num" => "05",
        "icon" => "/assets/cara-kerja/bumi.webp",
        "title" => "Berdampak Nyata",
        "desc" => "Lihat laporan dampakmu dan kontribusimu untuk bumi yang lebih baik.",
    ],
];
$steps = fetchLandingPageContent('cara-kerja', 'steps', $steps);

$flows = [
    [
        "icon" => "/assets/beranda/person.webp",
        "title" => "Pengguna",
        "desc" => "",
    ],
    [
        "icon" => "/assets/beranda/catataksi.webp",
        "title" => "Catat Aksi",
        "desc" => "Data aksi harian dikirim ke sistem",
    ],
    [
        "icon" => "/assets/beranda/ai-rekomendasi.webp",
        "title" => "AI Green Coach",
        "desc" => "AI memverifikasi dan memberi insight",
    ],
    [
        "icon" => "/assets/beranda/eco-score.webp",
        "title" => "Eco Score",
        "desc" => "Poin dihitung dan ditambahkan",
    ],
    [
        "icon" => "/assets/beranda/pantaudampak.webp",
        "title" => "Dashboard",
        "desc" => "Data ditampilkan secara real-time",
    ],
    [
        "icon" => "/assets/cara-kerja/laporan.webp",
        "title" => "Laporan Dampak",
        "desc" => "Dampak positifmu tercatat dan terukur",
    ],
];
$flows = fetchLandingPageContent('cara-kerja', 'flows', $flows);

$journeys = [
    [
        "day" => "Senin",
        "icon" => "/assets/cara-kerja/sepeda.webp",
        "title" => "Naik sepeda<br />ke kampus",
        "point" => "+30 poin",
        "desc" => "Mengurangi emisi<br />CO₂",
    ],
    [
        "day" => "Selasa",
        "icon" => "/assets/cara-kerja/botol.webp",
        "title" => "Bawa tumbler<br />sendiri",
        "point" => "+20 poin",
        "desc" => "Mengurangi sampah<br />plastik",
    ],
    [
        "day" => "Rabu",
        "icon" => "/assets/air.webp",
        "title" => "Hemat air saat<br />mandi",
        "point" => "+15 poin",
        "desc" => "Menghemat<br />penggunaan air",
    ],
    [
        "day" => "Kamis",
        "icon" => "/assets/cara-kerja/pot.webp",
        "title" => "Menanam<br />tanaman",
        "point" => "+40 poin",
        "desc" => "Meningkatkan<br />kualitas udara",
    ],
    [
        "day" => "Jumat",
        "icon" => "/assets/cara-kerja/bus.webp",
        "title" => "Naik transportasi<br />umum",
        "point" => "+25 poin",
        "desc" => "Mengurangi polusi<br />udara",
    ],
    [
        "day" => "Sabtu",
        "icon" => "/assets/cara-kerja/tas.webp",
        "title" => "Pilah sampah<br />rumah",
        "point" => "+20 poin",
        "desc" => "Mendukung daur<br />ulang",
    ],
    [
        "day" => "Minggu",
        "icon" => "/assets/cara-kerja/trophy.webp",
        "title" => "Selesaikan<br />challenge",
        "point" => "+50 poin",
        "desc" => "Dapat badge baru<br />dan reward",
    ],
];
$journeys = fetchLandingPageContent('cara-kerja', 'journeys', $journeys);

$features = [
    [
        "icon" => '<i class="fa-solid fa-circle-check text-[#11773D] text-2xl"></i>',
        "title" => "Mudah Dilakukan",
        "desc" => "Langkah sederhana yang bisa kamu lakukan kapan saja dan di mana saja.",
        "is_html" => true
    ],
    [
        "icon" => "/assets/beranda/ai-rekomendasi.webp",
        "title" => "Insight Personal",
        "desc" => "AI memberikan rekomendasi yang sesuai dengan kebiasaan dan gaya hidupmu.",
        "is_html" => false
    ],
    [
        "icon" => "/assets/beranda/ikutchallange.webp",
        "title" => "Motivasi Konsisten",
        "desc" => "Challenge, poin, dan badge membuatmu lebih semangat untuk terus beraksi.",
        "is_html" => false
    ],
    [
        "icon" => "/assets/cara-kerja/bumi.webp",
        "title" => "Dampak Nyata",
        "desc" => "Setiap aksi tercatat dan memberikan dampak positif nyata untuk bumi.",
        "is_html" => false
    ],
];
$features = fetchLandingPageContent('cara-kerja', 'features', $features);
?>
    <div class="flex flex-col bg-white items-center w-full overflow-hidden">

        <!-- Header Section -->
        <section class="relative flex w-full px-8 pt-24 overflow-hidden text-left">
            <div class="w-full lg:w-1/2" data-aos="fade-right">
                <div class="text-[#11773D] inline-flex items-center gap-2 px-4 py-2 mb-8 text-base font-semibold bg-[#F2FAF3] rounded-full">
                    <i class="fa-solid fa-circle-check"></i> Cara Kerja HijauIn
                </div>
                <h1 class="mb-8 text-6xl font-bold leading-tight text-gray-900">
                    5 Langkah Mudah <br /> Menuju Bumi yang <br />
                    <span class="text-[#11773D]">Lebih Hijau</span>
                </h1>
                <p class="mb-12 text-xl text-gray-600">
                    HijauIn membantumu mencatat aksi ramah lingkungan, mendapatkan <br />
                    insight dari AI, dan melihat dampak nyatanya. <br /> Semua dalam satu platform.
                </p>
                <button class="group inline-flex h-12.5 items-center gap-4 rounded-2xl border border-[#9FD4AF] bg-white px-7 text-[18px] font-semibold text-[#076635] transition-all duration-300 hover:bg-[#F4FAF5]">
                    <span>Lihat Fitur Lengkap</span>
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#076635] text-white transition-transform duration-300 group-hover:translate-x-1">
                        <i class="fa-solid fa-arrow-right text-[12px]"></i>
                    </span>
                </button>
            </div>
            <div class="h-150 relative hidden lg:block w-1/2 mx-auto overflow-hidden" data-aos="fade-left" data-aos-delay="200">
                <img loading="lazy" src="/assets/cara-kerja/her.webp" alt="App Mockup" class="absolute inset-0 h-full w-full object-cover" />
            </div>
        </section>

        <!-- 5 Steps Diagram -->
        <section class="w-full px-4 py-16 sm:px-8 lg:py-24">
            <div class="mx-auto max-w-7xl">
                <div class="mb-12 text-center lg:mb-16" data-aos="fade-up">
                    <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">
                        Bagaimana <span class="text-[#11773D]">HijauIn</span> Bekerja?
                    </h2>
                    <p class="mt-3 text-base text-gray-500 sm:text-lg">
                        <span class="font-semibold text-[#11773D]">HijauIn</span> bekerja dalam 5 langkah sederhana yang saling terhubung.
                    </p>
                </div>

                <div class="relative grid grid-cols-1 gap-y-12 sm:grid-cols-2 sm:gap-x-8 lg:grid-cols-5 lg:gap-x-6 lg:gap-y-0">
                    <!-- Horizontal dashed line visible only on desktop (5-column layout) -->
                    <div class="absolute top-4.25 left-[10%] right-[10%] hidden border-t-2 border-dashed border-gray-300 lg:block"></div>

                    <?php foreach ($steps as $index => $step):
                        $delay = $index * 150;
                    ?>
                        <div class="relative z-10 flex flex-col items-center text-center" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                            <div class="mb-6 flex h-9 w-9 items-center justify-center rounded-full bg-[#11773D] text-sm font-bold text-white shadow lg:mb-10">
                                <?= $step['num'] ?>
                            </div>

                            <div class="mb-5 flex h-24 w-24 items-center justify-center rounded-full bg-[#F1F8F2] shadow-sm transition-transform duration-300 hover:scale-110 sm:h-28 sm:w-28 lg:mb-6">
                                <img loading="lazy" src="<?= $step['icon'] ?>" alt="<?= $step['title'] ?>" width="68" height="68" class="h-14 w-14 object-contain sm:size-17" />
                            </div>

                            <h3 class="mb-2 text-lg font-bold text-gray-900 sm:mb-3 sm:text-xl">
                                <?= $step['title'] ?>
                            </h3>

                            <p class="max-w-xs text-sm leading-relaxed text-gray-500 sm:max-w-50 sm:text-base sm:leading-7">
                                <?= $step['desc'] ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>


        <!-- Section 1: Alur Sistem HijauIn -->
        <section class="w-full px-4 py-16 sm:px-8 lg:py-24">
            <div class="mx-auto max-w-7xl">
                <div class="text-center" data-aos="fade-up">
                    <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">
                        Alur Sistem <span class="text-[#11773D]">HijauIn</span>
                    </h2>
                    <p class="mt-3 text-base text-gray-500 sm:text-lg">
                        Data dan informasi mengalir untuk memberikan pengalaman terbaik.
                    </p>
                </div>

                <div class="mt-12 flex flex-col items-center justify-between gap-y-6 lg:mt-16 lg:flex-row lg:items-start lg:gap-y-0">
                    <?php foreach ($flows as $index => $item):
                        $delay = $index * 200;
                    ?>
                        <div class="flex flex-col items-center lg:flex-row lg:items-start">
                            <div class="flex w-full max-w-[220px] flex-col items-center text-center lg:w-40" data-aos="zoom-in" data-aos-delay="<?= $delay ?>">
                                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-[#F2F8F2] sm:h-24 sm:w-24">
                                    <img loading="lazy" src="<?= $item['icon'] ?>" alt="<?= $item['title'] ?>" width="56" height="56" class="h-12 w-12 object-contain sm:h-14 sm:w-14" />
                                </div>

                                <h3 class="mt-4 text-lg font-bold text-gray-900 sm:mt-5 sm:text-xl">
                                    <?= $item['title'] ?>
                                </h3>

                                <?php if (!empty($item['desc'])): ?>
                                    <p class="mt-2 text-sm leading-6 text-gray-500 sm:mt-3 sm:text-base sm:leading-7">
                                        <?= $item['desc'] ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <?php if ($index < count($flows) - 1):
                                $arrowDelay = $delay + 100;
                            ?>
                                <div class="my-2 lg:mx-3 lg:my-0 lg:mt-10 xl:mx-5" data-aos="fade-left" data-aos-delay="<?= $arrowDelay ?>">
                                    <i class="fa-solid fa-arrow-down text-lg text-[#11773D] lg:hidden"></i>
                                    <i class="fa-solid fa-arrow-right hidden text-lg text-[#11773D] lg:inline-block"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Section 2: Perjalanan Aksi Pengguna & Banner -->
        <section class="w-full overflow-hidden px-4 pt-16 sm:px-8 lg:pt-24">
            <div class="mx-auto max-w-7xl">
                <div class="text-center" data-aos="fade-up">
                    <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">Perjalanan Aksi Pengguna</h2>
                    <p class="mt-3 text-base text-gray-500 sm:mt-4 sm:text-xl">
                        Contoh perjalanan aksi hijau dalam 1 minggu.
                    </p>
                </div>

                <div class="relative mt-12 sm:mt-14">
                    <!-- Bottom timeline line visible on desktop -->
                    <div class="absolute bottom-[-22px] left-0 right-0 hidden border-t-2 border-dashed border-gray-200 xl:block"></div>

                    <div class="grid grid-cols-1 gap-x-4 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7 xl:gap-y-0">
                        <?php foreach ($journeys as $index => $item):
                            $delay = $index * 100;
                            $dotDelay = $delay + 150;
                        ?>
                            <div class="flex w-full flex-col items-center" data-aos="fade-left" data-aos-delay="<?= $delay ?>">
                                <div class="relative flex h-full w-full flex-col rounded-2xl border border-gray-100 bg-white px-4 pb-8 pt-10 shadow-sm transition-shadow hover:shadow-md">
                                    <div class="absolute left-1/2 top-0 -translate-x-1/2 -translate-y-1/2 whitespace-nowrap rounded-md bg-[#11773D] px-5 py-1 text-sm font-bold text-white">
                                        <?= $item['day'] ?>
                                    </div>

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#F3F8F2] sm:h-20 sm:w-20">
                                        <img loading="lazy" src="<?= $item['icon'] ?>" alt="<?= $item['day'] ?>" width="52" height="52" class="h-11 w-11 object-contain sm:h-[52px] sm:w-[52px]" />
                                    </div>

                                    <h3 class="mt-5 text-center text-base font-bold leading-7 text-gray-900 sm:text-lg">
                                        <?= $item['title'] ?>
                                    </h3>

                                    <p class="mt-3 text-center text-lg font-bold text-[#11773D] sm:mt-4 sm:text-xl">
                                        <?= $item['point'] ?>
                                    </p>

                                    <p class="mt-3 text-center text-sm leading-6 text-gray-500 sm:mt-4 sm:leading-7">
                                        <?= $item['desc'] ?>
                                    </p>
                                </div>

                                <div class="relative z-10 mt-8 hidden h-3 w-3 rounded-full bg-[#11773D] xl:block" data-aos="zoom-in" data-aos-delay="<?= $dotDelay ?>"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Banner -->
                <div class="relative mx-auto mt-12 flex max-w-6xl flex-col items-center justify-between gap-6 overflow-hidden rounded-3xl bg-[#EEF8EE] px-6 py-8 sm:mt-16 sm:rounded-[40px] sm:px-10 lg:flex-row lg:bg-white" data-aos="flip-up" data-aos-delay="300">
                    <div class="absolute left-0 top-1/2 hidden h-56 w-[90%] max-w-[1020px] -translate-y-1/2 rounded-full bg-[#EEF8EE] lg:block"></div>

                    <div class="relative z-10 flex flex-col items-center gap-4 text-center sm:flex-row sm:gap-6 sm:text-left">
                        <img loading="lazy" src="/assets/cara-kerja/daun.webp" alt="" width="120" height="120" class="h-20 w-20 object-contain sm:h-[120px] sm:w-[120px] lg:-ml-5" />

                        <div class="shrink-0">
                            <p class="text-base text-gray-500 sm:text-lg lg:-mt-4">Total Mingguan</p>
                            <p class="mt-1 text-3xl font-bold text-[#11773D] sm:mt-2 sm:text-4xl">+200 poin</p>
                        </div>

                        <div class="hidden h-20 w-px bg-green-200 md:block md:mx-4 lg:mx-6"></div>

                        <p class="max-w-md text-base font-medium leading-7 text-gray-700 sm:text-lg sm:leading-8 lg:text-xl lg:leading-9">
                            Terus konsisten dan tingkatkan dampak positifmu untuk bumi setiap hari!
                        </p>
                    </div>

                    <img loading="lazy" src="/assets/cara-kerja/bumi2.webp" alt="" width="200" height="200" class="relative z-10 h-32 w-32 object-contain sm:h-40 sm:w-40 lg:h-[200px] lg:w-[200px]" />
                </div>
            </div>
        </section>

        <!-- Section 3: Mengapa Cara Ini Efektif? -->
        <section class="w-full bg-white px-4 pt-16 sm:px-8 lg:pt-24">
            <div class="mx-auto max-w-7xl">
                <div class="mb-10 text-center sm:mb-16" data-aos="fade-up">
                    <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">Mengapa Cara Ini Efektif?</h2>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:gap-8 xl:grid-cols-4">
                    <?php foreach ($features as $index => $item):
                        $delay = $index * 100;
                    ?>
                        <div class="rounded-3xl border border-gray-200 bg-white px-6 py-5 shadow-[0_2px_10px_rgba(0,0,0,0.04)] transition-all duration-300 hover:-translate-y-1 hover:shadow-lg" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                            <div class="flex items-center gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#F2F8F2]">
                                    <?php if ($item['is_html']): ?>
                                        <?= $item['icon'] ?>
                                    <?php else: ?>
                                        <img loading="lazy" src="<?= $item['icon'] ?>" alt="<?= $item['title'] ?>" width="28" height="28" class="object-contain" />
                                    <?php endif; ?>
                                </div>

                                <h3 class="text-lg font-bold text-gray-900 sm:text-xl">
                                    <?= $item['title'] ?>
                                </h3>
                            </div>

                            <p class="mt-3 text-sm leading-7 text-gray-500 sm:mt-4 sm:pl-16 sm:text-base sm:leading-8">
                                <?= $item['desc'] ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Section 4: CTA Banner -->
        <section class="w-full bg-white px-4 py-16 sm:px-8 lg:py-24">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-8 overflow-hidden rounded-3xl border border-green-100 px-6 py-8 sm:rounded-[32px] sm:px-8 lg:flex-row lg:gap-4 lg:py-6" style="background: linear-gradient(90deg, #F8FCF8 0%, #FFFFFF 45%, #F8FCF8 100%);" data-aos="zoom-in" data-aos-duration="1000">

                <div class="relative hidden shrink-0 lg:block lg:w-[300px] xl:w-[360px]" data-aos="fade-right" data-aos-delay="200">
                    <img loading="lazy" src="/assets/cara-kerja/siapmulai.webp" alt="" width="360" height="260" class="h-[220px] w-auto object-contain xl:h-[240px]" />
                </div>

                <div class="flex-1 text-center lg:mx-6 lg:text-left xl:mx-8" data-aos="fade-up" data-aos-delay="400">
                    <h2 class="mx-auto max-w-lg text-2xl font-bold leading-tight text-gray-900 sm:text-3xl lg:mx-0 xl:text-[38px]">
                        Siap memulai perjalanan <span class="text-[#11773D]">hijau</span>mu hari ini?
                    </h2>
                    <p class="mx-auto mt-3 max-w-lg text-base leading-7 text-gray-600 sm:mt-4 sm:text-lg sm:leading-8 lg:mx-0 xl:text-xl xl:leading-9">
                        Bersama HijauIn, setiap langkah kecilmu membawa perubahan besar untuk bumi.
                    </p>
                </div>

                <!-- Bagian Tombol Aksi di Sebelah Kanan -->
                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row lg:shrink-0 lg:flex-col">
                    <!-- Tombol 1: Daftar Gratis Sekarang -->
                    <a href="/register.php" class="flex items-center justify-between gap-4 rounded-2xl bg-[#11773D] px-6 py-3.5 text-sm font-semibold text-white shadow-md transition hover:bg-green-800 sm:gap-6 sm:px-7">
                        <span>Daftar Gratis Sekarang</span>
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-xs font-bold text-[#11773D] shadow-sm">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </span>
                    </a>

                    <!-- Tombol 2: Lihat Cara Kerja -->
                    <a href="https://drive.google.com/file/d/1znR53t3KfY0CFqTbBeKTPTe7gCRkp0-4/view?usp=sharing" target="_blank" class="flex items-center justify-center gap-3 rounded-2xl border border-green-200 bg-white px-6 py-3.5 text-sm font-semibold text-[#11773D] shadow-sm transition hover:border-[#11773D] sm:px-7">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#11773D] text-xs text-[#11773D]">
                            <svg class="ml-0.5 h-5 w-5 fill-current" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                        </span>
                        <span>Lihat Cara Kerja</span>
                    </a>
                </div>
            </div>
        </section>

    </div>

<?php
include '../includes/Footer.php';
?>