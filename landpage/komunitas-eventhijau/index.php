<!DOCTYPE html>
<?php
$pageContent = require __DIR__ . '/data/content.php';
$eventCards = $pageContent['events'];
$metrics = $pageContent['metrics'];
$locations = $pageContent['locations'];
$testimonials = $pageContent['testimonials'];

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/Subnavigationcommunity.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>HijauIn - Solusi Langkah Hijau Setiap Hari</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet" />

    <!-- PENTING: CSS Google Material Symbols agar ikon muncul -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

    <style>
        @layer base {

            html,
            body {
                margin: 0;
                padding: 0;
            }

            body {
                overscroll-behavior: none;
            }

            main>:first-child {
                margin-top: 0 !important;
            }

            main>:last-child {
                margin-bottom: 0 !important;
            }
        }

        ::-webkit-scrollbar {
            display: none;
        }
    </style>

    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-container": "#e6eeff",
                        "on-error-container": "#93000a",
                        "on-tertiary-fixed-variant": "#3b4a44",
                        "primary": "#006c49",
                        "secondary-container": "#adedd3",
                        "on-tertiary-container": "#2d3c37",
                        "secondary": "#2b6954",
                        "on-primary-fixed": "#002113",
                        "outline-variant": "#bbcabf",
                        "surface-bright": "#f8f9ff",
                        "on-secondary-fixed": "#002117",
                        "on-tertiary-fixed": "#101e1a",
                        "surface": "#f8f9ff",
                        "on-primary-fixed-variant": "#005236",
                        "error-container": "#ffdad6",
                        "inverse-primary": "#4edea3",
                        "on-surface": "#121c2a",
                        "primary-fixed-dim": "#4edea3",
                        "surface-tint": "#006c49",
                        "on-error": "#ffffff",
                        "tertiary-fixed-dim": "#bacac3",
                        "inverse-surface": "#27313f",
                        "primary-container": "#10b981",
                        "inverse-on-surface": "#eaf1ff",
                        "on-surface-variant": "#3c4a42",
                        "secondary-fixed-dim": "#95d3ba",
                        "on-secondary-container": "#306d58",
                        "on-tertiary": "#ffffff",
                        "surface-dim": "#d0dbed",
                        "on-background": "#121c2a",
                        "surface-container-low": "#eff4ff",
                        "primary-fixed": "#6ffbbe",
                        "surface-container-highest": "#d9e3f6",
                        "tertiary-fixed": "#d5e6df",
                        "tertiary": "#52625c",
                        "surface-container-high": "#dee9fc",
                        "background": "#f8f9ff",
                        "on-secondary": "#ffffff",
                        "tertiary-container": "#96a69f",
                        "surface-container-lowest": "#ffffff",
                        "error": "#ba1a1a",
                        "on-secondary-fixed-variant": "#0b513d",
                        "outline": "#6c7a71",
                        "on-primary-container": "#00422b",
                        "secondary-fixed": "#b0f0d6",
                        "surface-variant": "#d9e3f6",
                        "on-primary": "#ffffff"
                    },
                    borderRadius: {
                        DEFAULT: "1rem",
                        lg: "2rem",
                        xl: "3rem",
                        full: "9999px"
                    },
                    spacing: {
                        gutter: "1.5rem",
                        "space-xl": "2rem",
                        "margin-mobile": "1.25rem",
                        "gutter-mobile": "1rem",
                        "space-sm": "0.5rem",
                        "space-3xl": "4.5rem",
                        "space-lg": "1.5rem",
                        "space-xs": "0.25rem",
                        "space-2xl": "3rem",
                        "space-md": "1rem",
                        margin: "2.5rem"
                    },
                    fontFamily: {
                        "label-lg": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "display-hero-mobile": ["Plus Jakarta Sans"],
                        "metric-num": ["Plus Jakarta Sans"],
                        "body-sm": ["Inter"],
                        "body-md": ["Inter"],
                        "display-hero": ["Plus Jakarta Sans"],
                        "headline-xl": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "label-md": ["Plus Jakarta Sans"],
                        "headline-sm": ["Plus Jakarta Sans"],
                        "body-lg": ["Inter"]
                    },
                    fontSize: {
                        "label-lg": ["14px", {
                            lineHeight: "20px",
                            letterSpacing: "0.01em",
                            fontWeight: "700"
                        }],
                        "headline-md": ["22px", {
                            lineHeight: "30px",
                            fontWeight: "700"
                        }],
                        "display-hero-mobile": ["36px", {
                            lineHeight: "44px",
                            letterSpacing: "-0.02em",
                            fontWeight: "800"
                        }],
                        "metric-num": ["24px", {
                            lineHeight: "28px",
                            fontWeight: "800"
                        }],
                        "body-sm": ["14px", {
                            lineHeight: "20px",
                            fontWeight: "400"
                        }],
                        "body-md": ["16px", {
                            lineHeight: "24px",
                            fontWeight: "400"
                        }],
                        "display-hero": ["56px", {
                            lineHeight: "68px",
                            letterSpacing: "-0.02em",
                            fontWeight: "800"
                        }],
                        "headline-xl": ["40px", {
                            lineHeight: "48px",
                            letterSpacing: "-0.015em",
                            fontWeight: "700"
                        }],
                        "headline-lg": ["30px", {
                            lineHeight: "38px",
                            letterSpacing: "-0.01em",
                            fontWeight: "700"
                        }],
                        "label-md": ["12px", {
                            lineHeight: "16px",
                            letterSpacing: "0.02em",
                            fontWeight: "600"
                        }],
                        "headline-sm": ["18px", {
                            lineHeight: "26px",
                            fontWeight: "600"
                        }],
                        "body-lg": ["18px", {
                            lineHeight: "28px",
                            fontWeight: "400"
                        }]
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-background font-body-md text-on-surface antialiased selection:bg-secondary-container selection:text-on-secondary-container">

    <!-- Hero Header Section -->
    <section class="w-full relative overflow-hidden bg-gradient-to-b from-secondary-container/40 via-surface-container-low to-background py-space-2xl md:py-space-3xl">
        <div class="max-w-[1280px] mx-auto px-gutter relative z-10 flex flex-col items-center text-center">

            <!-- Tag Pill Badge -->
            <div class="inline-flex items-center gap-2 bg-surface-container-lowest text-primary px-space-md py-space-xs rounded-full shadow-sm mb-space-md">
                <span class="material-symbols-outlined text-primary text-[18px]" style="font-variation-settings: 'FILL' 1;">eco</span>
                <span class="font-label-md text-label-md text-primary tracking-wide uppercase">Komunitas &amp; Event Berkelanjutan</span>
            </div>

            <!-- Main Heading -->
            <h1 class="font-display-hero text-headline-xl md:text-display-hero text-on-surface max-w-4xl tracking-tight leading-tight">
                Ikuti Aksi Nyata Bersama <span class="text-primary-container inline-block">Komunitas HijauIn</span>
            </h1>

            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mt-space-md">
                Temukan kegiatan ramah lingkungan terdekat: bersih pantai, tanam mangrove, lokakarya daur ulang kreatif, hingga webinar lingkungan bersama ribuan pegiat hijau.
            </p>

            <!-- Search & Multi-Filter Bar -->
            <div class="w-full max-w-4xl mt-space-xl bg-surface-container-lowest rounded-2xl md:rounded-full p-space-xs md:p-space-sm shadow-xl flex flex-col md:flex-row items-center gap-space-xs">

                <!-- Search Keyword -->
                <div class="w-full md:flex-1 flex items-center gap-2 px-space-md py-space-xs">
                    <span class="material-symbols-outlined text-primary text-[22px]">search</span>
                    <input class="w-full bg-transparent font-body-sm text-body-sm text-on-surface placeholder:text-outline outline-none" placeholder="Cari nama event atau topik..." type="text" />
                </div>

                <!-- Filter Lokasi -->
                <div class="w-full md:w-48 flex items-center gap-2 px-space-md py-space-xs bg-surface-container-low md:bg-transparent rounded-full">
                    <span class="material-symbols-outlined text-secondary text-[20px]">location_on</span>
                    <select class="w-full bg-transparent font-body-sm text-body-sm text-on-surface outline-none cursor-pointer">
                        <option value="">Semua Lokasi</option>
                        <option value="jakarta">DKI Jakarta</option>
                        <option value="bekasi">Bekasi &amp; Pesisir</option>
                        <option value="bandung">Bandung Raya</option>
                        <option value="surabaya">Surabaya</option>
                        <option value="bogor">Bogor &amp; Depok</option>
                    </select>
                </div>

                <!-- Filter Kategori -->
                <div class="w-full md:w-52 flex items-center gap-2 px-space-md py-space-xs bg-surface-container-low md:bg-transparent rounded-full">
                    <span class="material-symbols-outlined text-secondary text-[20px]">category</span>
                    <select class="w-full bg-transparent font-body-sm text-body-sm text-on-surface outline-none cursor-pointer">
                        <option value="">Semua Kategori</option>
                        <option value="pantai">Bersih Pantai</option>
                        <option value="tanam">Tanam Pohon</option>
                        <option value="daur-ulang">Workshop Daur Ulang</option>
                        <option value="mobilitas">Mobilitas Hijau</option>
                        <option value="zero-waste">Zero Waste</option>
                    </select>
                </div>

                <!-- Search Action CTA -->
                <button class="w-full md:w-auto inline-flex items-center justify-center gap-2 bg-primary-container hover:bg-primary text-on-primary font-label-lg text-label-lg px-space-xl py-space-md rounded-full shadow-md transition-all shrink-0" type="button">
                    <span>Temukan</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>

            </div>

            <!-- Quick category badges row -->
            <div class="flex flex-wrap items-center justify-center gap-space-xs mt-space-md text-body-sm">
                <span class="font-label-md text-label-md text-tertiary">Pilihan Populer:</span>
                <button class="px-space-md py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-md text-label-md hover:bg-primary hover:text-on-primary transition-colors" type="button">#BersihPantai</button>
                <button class="px-space-md py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-md text-label-md hover:bg-primary hover:text-on-primary transition-colors" type="button">#TanamMangrove</button>
                <button class="px-space-md py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-md text-label-md hover:bg-primary hover:text-on-primary transition-colors" type="button">#DaurUlangPlastik</button>
                <button class="px-space-md py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-md text-label-md hover:bg-primary hover:text-on-primary transition-colors" type="button">#ZeroWasteHome</button>
            </div>

        </div>
    </section>

    <!-- Metric Strip Banner (Matches wireframe metric cards) -->
    <section class="w-full -mt-space-lg relative z-20">
        <div class="max-w-[1280px] mx-auto px-gutter">
            <div class="bg-surface-container-lowest rounded-2xl shadow-lg p-space-lg grid grid-cols-2 md:grid-cols-4 gap-space-md items-center">

                <?php foreach ($metrics as $metric): ?>
                    <?php include __DIR__ . '/components/metric-card.php'; ?>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <!-- Main Event Grid Section -->
    <section class="w-full py-space-3xl">
        <div class="max-w-[1280px] mx-auto px-gutter flex flex-col gap-space-xl">

            <!-- Section Header with Toggle -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
                <div class="flex flex-col">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="material-symbols-outlined text-primary text-[20px]">calendar_today</span>
                        <span class="font-label-md text-label-md text-primary uppercase font-bold tracking-wider">Aksi Mendatang</span>
                    </div>
                    <h2 class="font-headline-xl text-headline-xl text-on-surface">Pilih Aksi Nyata Paling Cocok Buatmu</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-1">Daftar sekarang untuk amankan slot partisipasi serta klaim poin Eco Score HijauIn.</p>
                </div>

                <!-- Filter Pill Chips -->
                <div class="flex items-center gap-space-xs bg-surface-container-high p-1 rounded-full shrink-0">
                    <button class="px-space-md py-1.5 rounded-full bg-surface-container-lowest text-primary font-label-md text-label-md shadow-sm" type="button">Mendatang</button>
                    <button class="px-space-md py-1.5 rounded-full text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-colors" type="button">Paling Populer</button>
                    <button class="px-space-md py-1.5 rounded-full text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-colors" type="button">Gratis</button>
                </div>
            </div>

            <!-- 6-Card Event Bento Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">

                <?php foreach ($eventCards as $eventCard): ?>
                    <?php include __DIR__ . '/components/event-card.php'; ?>
                <?php endforeach; ?>

            </div> <!-- Tutup grid-cols -->

            <!-- Load more button -->
            <div class="flex justify-center mt-space-md">
                <button class="inline-flex items-center gap-2 bg-surface-container-lowest hover:bg-surface-container-high text-primary font-label-lg text-label-lg px-space-xl py-space-sm rounded-full shadow-sm transition-all" type="button">
                    <span class="material-symbols-outlined text-[20px]">expand_circle_down</span>
                    <span>Muat Lebih Banyak Kegiatan</span>
                </button>
            </div>

        </div>
    </section>

    <!-- Interactive Map & Calendar Section -->
    <section class="w-full bg-surface-container-low py-space-3xl">
        <div class="max-w-[1280px] mx-auto px-gutter">
            <div class="bg-surface-container-lowest rounded-2xl shadow-md p-space-xl grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">

                <!-- Text & Filters -->
                <div class="lg:col-span-5 flex flex-col gap-space-md">
                    <div class="inline-flex items-center gap-2 bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full w-fit">
                        <span class="material-symbols-outlined text-[16px]">map</span>
                        <span class="font-label-md text-label-md">Peta Aksi HijauIn</span>
                    </div>
                    <h2 class="font-headline-xl text-headline-xl text-on-surface">
                        Temukan Titik Kumpul Relawan di Sekitarmu
                    </h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Lihat sebaran aksi lingkungan langsung di peta interaktif. Hubungi koordinator lapangan dan bergabunglah dengan posko terdekat.
                    </p>
                    <div class="space-y-space-sm pt-space-xs">
                        <?php foreach ($locations as $location): ?>
                            <?php include __DIR__ . '/components/location-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                    <div class="pt-space-xs">
                        <a class="inline-flex items-center gap-2 text-primary font-label-lg text-label-lg hover:underline" href="#">
                            <span>Buka tampilan peta layar penuh</span>
                            <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                        </a>
                    </div>
                </div>

                <!-- Map Container -->
                <div class="lg:col-span-7 flex flex-col gap-space-sm">
                    <div class="relative w-full h-[400px] rounded-2xl overflow-hidden shadow-sm" data-location="Jakarta, Indonesia" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD9Am0YkBlbrjJFWNGN-fINpEYFqKicCF6k-B3Sl8L01G115Ij2h8eXikwg2x9my9UcX1TVafSZFRINJkRW8Zli5VTXPyP5_f-IDGcQIaxrqPa-fN-nhQVguZ68IaVI8MQ64JFw88zAx_NcBYw3oUH1kYeqWueGSSQoxuawsrSUhN-qGilrcpwwVd13cOi86dIJfQ_TX94vNoKtQmFLOMD9SNgYeRHSU5K8BAELBBZHehhDBIZHtdc4')">
                        <div class="absolute inset-0 bg-primary/10 pointer-events-none"></div>
                        <div class="absolute top-1/4 left-1/3 bg-surface-container-lowest text-on-surface px-3 py-1.5 rounded-full shadow-lg flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-primary animate-ping"></span>
                            <span class="font-label-md text-label-md text-primary font-bold">Ancol (125 Peserta)</span>
                        </div>
                        <div class="absolute bottom-1/3 left-1/2 bg-surface-container-lowest text-on-surface px-3 py-1.5 rounded-full shadow-lg flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-primary-container"></span>
                            <span class="font-label-md text-label-md text-on-surface font-bold">Sudirman CFD</span>
                        </div>
                        <div class="absolute top-1/2 right-1/4 bg-surface-container-lowest text-on-surface px-3 py-1.5 rounded-full shadow-lg flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-primary-container"></span>
                            <span class="font-label-md text-label-md text-on-surface font-bold">Muara Gembong</span>
                        </div>
                    </div>
                    <span class="font-body-sm text-body-sm text-outline text-right">Data lokasi diperbarui secara realtime dari koordinator lapangan.</span>
                </div>

            </div>
        </div>
    </section>

    <!-- Community Testimonials Section -->
    <section class="w-full py-space-3xl">
        <div class="max-w-[1280px] mx-auto px-gutter">
            <div class="flex flex-col items-center text-center mb-space-2xl">
                <span class="font-label-md text-label-md text-primary font-bold uppercase tracking-wider">Cerita Dari Lapangan</span>
                <h2 class="font-headline-xl text-headline-xl text-on-surface mt-1">Kata Mereka Tentang Aksi HijauIn</h2>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-xl mt-1">Pengalaman berkesan para pejuang lingkungan yang telah berpartisipasi langsung dalam aksi kami.</p>
            </div>

            <!-- Grid 3 Kolom yang Rapi -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">

                <?php foreach ($testimonials as $testimonial): ?>
                    <?php include __DIR__ . '/components/testimonial-card.php'; ?>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <!-- Community CTA Banner -->
    <section class="w-full pb-space-3xl">
        <div class="max-w-[1280px] mx-auto px-gutter">
            <div class="bg-gradient-to-r from-secondary-container/80 via-surface-container-low to-secondary-container/40 rounded-2xl p-space-xl md:p-space-2xl flex flex-col md:flex-row items-center justify-between gap-space-xl">
                <div class="flex items-center gap-space-lg">
                    <div class="hidden sm:block shrink-0">
                        <div class="w-24 h-24 rounded-full overflow-hidden shadow-md">
                            <img loading="lazy" class="w-full h-full object-cover" data-alt="Group of passionate youth environmental activists..." src="https://lh3.googleusercontent.com/aida-public/AB6AXuApUHZLyuFsRjsICRhx3TmW91_Ul1O2rhaWZwvIKIVkyv2fsfgjVVWGp4LwhhRy5x8RHh8CKaP8X_esA4SVwdrrG68fWNj5SGbZCSYht-EdInEqqESVWgTq36-ZZK8GC9beyAU8OvcFPCizLii8UQbmTkk8XBh0Ye7JgEH79wrwMY2UzUuuXncmAsycgfVOHXzXlA9-1y6cx2PAfnWnHulRoPPADmZm9FuQs9g8ejtltvBJBSLf57Yt" />
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <h3 class="font-headline-xl text-headline-xl text-on-surface leading-tight">
                            Yuk, adakan event hijau di kotamu!
                        </h3>
                        <p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-xl">
                            Punya komunitas atau inisiatif lingkungan? Gandeng HijauIn untuk publikasi, manajemen pendaftaran peserta, dan integrasi poin Eco Score.
                        </p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row items-center gap-space-sm w-full md:w-auto shrink-0">
                    <button class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-primary-container hover:bg-primary text-on-primary font-label-lg text-label-lg px-space-xl py-space-md rounded-full shadow-lg transition-all" type="button">
                        <span>Ajukan Event Komunitas</span>
                        <span class="material-symbols-outlined text-[18px]">add_circle</span>
                    </button>
                    <button class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-surface-container-lowest hover:bg-surface-container-high text-primary font-label-lg text-label-lg px-space-xl py-space-md rounded-full transition-all shadow-sm" type="button">
                        <span class="material-symbols-outlined text-[18px]">description</span>
                        <span>Panduan Penyelenggara</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <?php
    include '../includes/Footer.php';
    ?>