<?php
require_once APP_DIR . '/utils/connection.php';
require_once __DIR__ . '/data.php';

$eventId = trim((string) ($_GET['slug'] ?? $_GET['id'] ?? ''));
$event = loadCommunityEventDetail($pdo, $eventId);
$eventNotFound = !$event;
$eventTitle = $event['title'] ?? 'Kegiatan tidak ditemukan';
$eventDescription = ($event['description'] ?? '') ?: 'Deskripsi kegiatan belum tersedia.';
$eventLocation = ($event['location'] ?? '') ?: 'Lokasi belum tersedia';
$communityName = $event['community_name'] ?? 'Komunitas';
$communityCity = $event['community_city'] ?? '';
$eventImage = ($event['image'] ?? '') ?: '/assets/komunitas/aksi.webp';
$participantCount = (int) ($event['participant_count'] ?? 0);
$eventDate = $event && !empty($event['event_date']) ? new DateTime($event['event_date']) : null;
if ($eventDate) {
    $eventDate->setTimezone(new DateTimeZone('Asia/Jakarta'));
}
$eventDayNames = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
$eventMonthNames = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$formattedEventDate = $eventDate
    ? $eventDayNames[$eventDate->format('l')] . ', ' . $eventDate->format('j') . ' ' . $eventMonthNames[(int) $eventDate->format('n')] . ' ' . $eventDate->format('Y')
    : 'Tanggal belum ditentukan';
$formattedEventTime = $eventDate ? $eventDate->format('H.i') . ' WIB' : 'Waktu belum ditentukan';
$quickStats = [
    [
        'icon' => 'fa-solid fa-tree text-lg',
        'value' => number_format($participantCount, 0, ',', '.'),
        'label' => 'Relawan Terdaftar',
        'value_container_class' => '',
        'value_class' => 'text-base sm:text-lg font-bold text-gray-900 leading-tight',
    ],
    [
        'icon' => 'fa-solid fa-award text-lg',
        'value' => $communityName,
        'label' => 'Komunitas Penyelenggara',
        'value_container_class' => 'w-full',
        'value_class' => 'text-base sm:text-lg font-bold text-gray-900 leading-tight wrap-break-word',
    ],
    [
        'icon' => 'fa-solid fa-earth-asia text-lg',
        'value' => $formattedEventDate,
        'label' => 'Tanggal Kegiatan',
        'value_container_class' => '',
        'value_class' => 'text-base sm:text-lg font-bold text-gray-900 leading-tight',
    ],
    [
        'icon' => 'fa-solid fa-users-line text-lg',
        'value' => $formattedEventTime,
        'label' => 'Waktu Kegiatan',
        'value_container_class' => '',
        'value_class' => 'text-base sm:text-lg font-bold text-gray-900 leading-tight',
    ],
];
$eventMetaItems = [
    ['icon' => 'fa-regular fa-calendar', 'label' => 'Tanggal', 'value' => $formattedEventDate, 'value_class' => 'text-gray-900'],
    ['icon' => 'fa-regular fa-clock', 'label' => 'Waktu', 'value' => $formattedEventTime, 'value_class' => 'text-gray-900'],
    ['icon' => 'fa-solid fa-location-dot', 'label' => 'Titik Kumpul', 'value' => $eventLocation, 'value_class' => 'text-gray-900'],
    ['icon' => 'fa-solid fa-ticket', 'label' => 'Komunitas', 'value' => $communityName, 'value_class' => 'text-emerald-700'],
];

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title><?= htmlspecialchars($eventTitle) ?> - HijauIn</title>
    <!-- Tailwind CSS CDN with plugins -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Font Awesome CDN for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"> </script>
    <!-- Tailwind Configuration for HijauIn Brand Colors -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        hijau: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                            950: '#022c22',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style data-purpose="base-styling">
        body {
            background-color: #f8fafc;
            color: #1e293b;
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-[#f8fafc] text-slate-800 antialiased">
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <?php if ($eventNotFound): ?>
            <section class="rounded-3xl border border-dashed border-gray-200 bg-white p-10 text-center shadow-sm">
                <h1 class="text-xl font-bold text-gray-900">Kegiatan tidak ditemukan</h1>
                <p class="mt-2 text-sm text-gray-500">Tautan kegiatan tidak valid atau kegiatan sudah tidak tersedia.</p>
                <a class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-hijau-800" href="/landpage/komunitas/">
                    <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke komunitas
                </a>
            </section>
        <?php else: ?>
            <!-- BEGIN: BackButton -->
            <div>
                <a class="inline-flex items-center gap-2 text-sm font-semibold text-hijau-800 hover:text-hijau-900 transition-colors group"
                    href="/landpage/komunitas/">
                    <i class="fa-solid fa-arrow-left text-xs transition-transform group-hover:-translate-x-1"></i>
                    <span>Kembali ke Kegiatan</span>
                </a>
            </div>
            <!-- END: BackButton -->
            <!-- BEGIN: MainHeroCard -->
            <section class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-sm" data-purpose="event-hero">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 flex flex-col justify-between h-full">
                        <div>
                            <!-- Icon Avatar Badge -->
                            <div
                                class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-hijau-700 mb-6 shadow-inner">
                                <i class="fa-solid fa-seedling text-3xl text-hijau-600"></i>
                            </div>
                            <!-- Event Title & Leaf Indicator -->
                            <div class="flex items-center gap-2 mb-2">
                                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                                    <?= htmlspecialchars($eventTitle) ?>
                                </h1>
                                <i class="fa-solid fa-leaf text-hijau-600 text-2xl"></i>
                            </div>
                            <!-- Event Location -->
                            <div class="flex items-center gap-2 text-gray-500 text-sm font-medium mb-4">
                                <i class="fa-solid fa-location-dot text-hijau-600"></i>
                                <span><?= htmlspecialchars($eventLocation) ?><?= $communityCity ? ' - ' . htmlspecialchars($communityCity) : '' ?></span>
                            </div>
                            <!-- Description -->
                            <p class="text-gray-600 text-sm md:text-base leading-relaxed mb-6">
                                <?= nl2br(htmlspecialchars($eventDescription)) ?>
                            </p>
                            <div class="flex flex-wrap gap-2.5 mb-8">
                                <span class="px-3.5 py-1 text-xs font-medium text-emerald-800 bg-emerald-50 border border-emerald-200/80 rounded-full"><?= htmlspecialchars($communityName) ?></span>
                            </div>
                        </div>
                        <!-- Action Row: Buttons & Participant Avatars -->
                        <div
                            class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 pt-4 border-t border-gray-50">
                            <div class="flex flex-wrap items-center gap-3">
                                <?php
                                $registrationButtonClass = 'event-register-btn px-6 py-2.5 bg-hijau-900 hover:bg-hijau-800 text-white font-medium text-sm rounded-xl inline-flex items-center gap-2 shadow-sm transition-all';
                                $registrationButtonText = 'Daftar Jadi Relawan';
                                $registrationButtonIcon = 'fa-solid fa-user-plus text-xs';
                                include __DIR__ . '/components/register-button.php';
                                ?>
                                <button
                                    class="px-5 py-2.5 bg-white hover:bg-gray-50 text-gray-700 font-medium text-sm rounded-xl border border-gray-200 inline-flex items-center gap-2 transition-all">
                                    <span>Bagikan</span>
                                    <i class="fa-solid fa-share-nodes text-xs text-gray-500"></i>
                                </button>
                            </div>
                            <!-- Enrolled Relawan Counter with Avatar -->
                            <div class="flex items-center gap-3">

                                <div>
                                    <span class="block text-sm font-bold text-gray-900 leading-tight"><?= number_format($participantCount, 0, ',', '.') ?></span>
                                    <span class="block text-[11px] text-gray-500 leading-tight">Relawan Terdaftar</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Right side image -->
                    <div class="lg:col-span-5 h-full flex items-center justify-center">
                        <img loading="lazy" src="<?= htmlspecialchars($eventImage) ?>"
                            alt="<?= htmlspecialchars($eventTitle) ?>"
                            class="w-full h-72 md:h-80 lg:h-full object-cover rounded-2xl shadow-sm border border-gray-100">
                    </div>
                </div>
            </section>
            <!-- BEGIN: QuickStatsBar -->
            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 md:p-6" data-purpose="quick-metrics">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:divide-x md:divide-gray-100">
                    <?php foreach ($quickStats as $quickStat): ?>
                        <?php include __DIR__ . '/components/quick-stat.php'; ?>
                    <?php endforeach; ?>
                </div>
            </section>
            <!-- END: QuickStatsBar -->
            <!-- BEGIN: MainContentGrid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                <!-- LEFT COLUMN (2/3 width on desktop) -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Card: Tentang Kegiatan -->
                    <section class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-sm"
                        data-purpose="about-event">
                        <div class="flex items-center gap-2 mb-4">
                            <h2 class="text-xl font-bold text-gray-900">Tentang Kegiatan</h2>
                            <i class="fa-solid fa-leaf text-hijau-600"></i>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6"><?= nl2br(htmlspecialchars($eventDescription)) ?></p>
                        <!-- 4 Meta Boxes Grid -->
                        <div
                            class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-gray-50/70 p-4 rounded-2xl border border-gray-100">
                            <?php foreach ($eventMetaItems as $eventMeta): ?>
                                <?php include __DIR__ . '/components/event-meta.php'; ?>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <section class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-sm">
                        <h2 class="text-xl font-bold text-gray-900">Rundown &amp; Jadwal Aksi</h2>
                        <p class="mt-3 text-sm text-gray-500">Rundown kegiatan belum tersedia.</p>
                    </section>
                    <!-- Jadwal terperinci belum tersedia pada skema community_events. -->

                </div>
                <!-- END: Left Column -->
                <!-- RIGHT COLUMN (Sidebar 1/3 width) -->
                <aside class="space-y-6">
                    <!-- Sidebar Card 1: Informasi Kontak -->
                    <section class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm" data-purpose="contact-info">
                        <h2 class="text-base font-bold text-gray-900 mb-4">Penyelenggara Kegiatan</h2>
                        <ul class="space-y-3.5 text-xs sm:text-sm">
                            <li class="flex items-center gap-3 text-gray-600">
                                <i class="fa-solid fa-users text-emerald-700 w-4 text-center"></i>
                                <span class="truncate"><?= htmlspecialchars($communityName) ?></span>
                            </li>
                            <li class="flex items-center gap-3 text-gray-600">
                                <i class="fa-solid fa-map-location-dot text-emerald-700 w-4 text-center"></i>
                                <span class="truncate"><?= htmlspecialchars($eventLocation) ?></span>
                            </li>
                        </ul>
                    </section>
                    <!-- Sidebar Card 2: Koordinator Lapangan -->
                    <section class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm"
                        data-purpose="event-coordinator">
                        <h2 class="text-base font-bold text-gray-900 mb-4">Koordinator Kegiatan</h2>
                        <div class="flex items-center gap-3 mb-5">
                            <img loading="lazy" alt="<?= htmlspecialchars($event['coordinator_name'] ?? 'Panitia Komunitas') ?>" class="w-12 h-12 rounded-full object-cover ring-2 ring-emerald-100"
                                src="<?= htmlspecialchars(($event['coordinator_avatar'] ?? '') ?: '/assets/avatar.webp') ?>" />
                            <div>
                                <div class="text-sm font-bold text-gray-900"><?= htmlspecialchars($event['coordinator_name'] ?? 'Panitia Komunitas') ?></div>
                                <div class="text-xs text-gray-500"><?= htmlspecialchars($communityName) ?></div>
                            </div>
                        </div>
                        <button
                            class="w-full py-2.5 px-4 text-xs font-semibold text-emerald-800 border border-emerald-300 rounded-xl hover:bg-emerald-50 transition-colors flex items-center justify-center gap-2">
                            <i class="fa-regular fa-comment-dots text-emerald-700"></i>
                            <span>Kirim Pesan</span>
                        </button>
                    </section>
                    <!-- Sidebar Card 3: Perlengkapan yang Perlu Dibawa -->
                    <section class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm">
                        <h2 class="text-base font-bold text-gray-900 mb-4">Perlengkapan Relawan</h2>
                        <p class="text-xs sm:text-sm text-gray-500">Informasi perlengkapan belum tersedia.</p>
                    </section>

                </aside>
                <!-- END: Right Column -->
            </div>
            <!-- END: MainContentGrid -->
            <!-- BEGIN: GallerySection -->
            <section class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-sm" data-purpose="event-gallery">
                <div class="flex items-center gap-2 mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Galeri Kegiatan</h2>
                    <i class="fa-solid fa-leaf text-hijau-600"></i>
                </div>
                <div class="max-w-xl aspect-[4/3] rounded-2xl overflow-hidden shadow-sm">
                    <img loading="lazy" alt="<?= htmlspecialchars($eventTitle) ?>" class="w-full h-full object-cover" src="<?= htmlspecialchars($eventImage) ?>">
                </div>
            </section>

            <!-- END: GallerySection -->
            <!-- BEGIN: BottomCTA -->
            <section
                class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row items-center justify-between gap-6"
                data-purpose="bottom-cta">
                <div class="flex items-center gap-4">
                    <!-- Sprout Icon Graphic -->
                    <div
                        class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-3xl shrink-0">
                        <i class="fa-solid fa-seedling"></i>
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-gray-900 leading-snug">
                            Ayo ikut berkontribusi dalam <span class="text-hijau-700"><?= htmlspecialchars($eventTitle) ?>!</span>
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                            Bersama kita wujudkan bumi yang lebih hijau, bersih, dan berkelanjutan.
                        </p>
                    </div>
                </div>
                <?php
                $registrationButtonClass = 'event-register-btn w-full md:w-auto px-6 py-3 bg-hijau-900 hover:bg-hijau-800 text-white font-semibold text-sm rounded-xl inline-flex items-center justify-center gap-2 shrink-0 shadow-sm transition-all';
                $registrationButtonText = 'Daftar Jadi Relawan';
                $registrationButtonIcon = 'fa-solid fa-users text-xs';
                include __DIR__ . '/components/register-button.php';
                ?>
            </section>
            <!-- END: BottomCTA -->
        <?php endif; ?>
    </main>
    <!-- BEGIN: MainFooter -->
    <?php
    include '../../includes/Footer.php';
    ?>
    <script src="/landpage/komunitas/event/components/register.js" defer></script>
</body>

</html>