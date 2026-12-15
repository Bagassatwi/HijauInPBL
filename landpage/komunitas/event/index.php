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

$pageTitle = $eventTitle . ' - HijauIn';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<!-- Tailwind CSS CDN with plugins -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
<main class="sm:px-6 lg:px-8 max-w-6xl px-4 py-8 mx-auto space-y-6">
    <?php if ($eventNotFound): ?>
        <section class="rounded-3xl p-10 text-center bg-white border border-gray-200 border-dashed shadow-sm">
            <h1 class="text-xl font-bold text-gray-900">Kegiatan tidak ditemukan</h1>
            <p class="mt-2 text-sm text-gray-500">Tautan kegiatan tidak valid atau kegiatan sudah tidak tersedia.</p>
            <a class="text-hijau-800 inline-flex items-center gap-2 mt-5 text-sm font-semibold" href="/landpage/komunitas/">
                <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke komunitas
            </a>
        </section>
    <?php else: ?>
        <!-- BEGIN: BackButton -->
        <div>
            <a class="text-hijau-800 hover:text-hijau-900 group inline-flex items-center gap-2 text-sm font-semibold transition-colors"
                href="/landpage/komunitas/">
                <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 text-xs transition-transform"></i>
                <span>Kembali ke Kegiatan</span>
            </a>
        </div>
        <!-- END: BackButton -->
        <!-- BEGIN: MainHeroCard -->
        <section class="rounded-3xl md:p-8 p-6 bg-white border border-gray-100 shadow-sm" data-purpose="event-hero">
            <div class="lg:grid-cols-12 grid items-center grid-cols-1 gap-8">
                <div class="lg:col-span-7 flex flex-col justify-between h-full">
                    <div>
                        <!-- Icon Avatar Badge -->
                        <div
                            class="rounded-2xl bg-emerald-50 border-emerald-100 text-hijau-700 flex items-center justify-center w-16 h-16 mb-6 border shadow-inner">
                            <i class="fa-solid fa-seedling text-hijau-600 text-3xl"></i>
                        </div>
                        <!-- Event Title & Leaf Indicator -->
                        <div class="flex items-center gap-2 mb-2">
                            <h1 class="sm:text-3xl text-2xl font-extrabold tracking-tight text-gray-900">
                                <?= htmlspecialchars($eventTitle) ?>
                            </h1>
                            <i class="fa-solid fa-leaf text-hijau-600 text-2xl"></i>
                        </div>
                        <!-- Event Location -->
                        <div class="flex items-center gap-2 mb-4 text-sm font-medium text-gray-500">
                            <i class="fa-solid fa-location-dot text-hijau-600"></i>
                            <span><?= htmlspecialchars($eventLocation) ?><?= $communityCity ? ' - ' . htmlspecialchars($communityCity) : '' ?></span>
                        </div>
                        <!-- Description -->
                        <p class="md:text-base mb-6 text-sm leading-relaxed text-gray-600">
                            <?= nl2br(htmlspecialchars($eventDescription)) ?>
                        </p>
                        <div class="flex flex-wrap gap-2.5 mb-8">
                            <span class="px-3.5 py-1 text-xs font-medium text-emerald-800 bg-emerald-50 border border-emerald-200/80 rounded-full"><?= htmlspecialchars($communityName) ?></span>
                        </div>
                    </div>
                    <!-- Action Row: Buttons & Participant Avatars -->
                    <div
                        class="sm:flex-row sm:items-center border-gray-50 flex flex-col justify-between gap-6 pt-4 border-t">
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
                                <span class="block text-sm font-bold leading-tight text-gray-900"><?= number_format($participantCount, 0, ',', '.') ?></span>
                                <span class="block text-[11px] text-gray-500 leading-tight">Relawan Terdaftar</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right side image -->
                <div class="lg:col-span-5 flex items-center justify-center h-full">
                    <img loading="lazy" src="<?= htmlspecialchars($eventImage) ?>"
                        alt="<?= htmlspecialchars($eventTitle) ?>"
                        class="h-72 md:h-80 lg:h-full rounded-2xl object-cover w-full border border-gray-100 shadow-sm">
                </div>
            </div>
        </section>
        <!-- BEGIN: QuickStatsBar -->
        <section class="rounded-2xl md:p-6 p-4 bg-white border border-gray-100 shadow-sm" data-purpose="quick-metrics">
            <div class="md:grid-cols-4 md:divide-x md:divide-gray-100 grid grid-cols-2 gap-4">
                <?php foreach ($quickStats as $quickStat): ?>
                    <?php include __DIR__ . '/components/quick-stat.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
        <!-- END: QuickStatsBar -->
        <!-- BEGIN: MainContentGrid -->
        <div class="lg:grid-cols-3 grid items-start grid-cols-1 gap-6">
            <!-- LEFT COLUMN (2/3 width on desktop) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Card: Tentang Kegiatan -->
                <section class="rounded-3xl md:p-8 p-6 bg-white border border-gray-100 shadow-sm"
                    data-purpose="about-event">
                    <div class="flex items-center gap-2 mb-4">
                        <h2 class="text-xl font-bold text-gray-900">Tentang Kegiatan</h2>
                        <i class="fa-solid fa-leaf text-hijau-600"></i>
                    </div>
                    <p class="mb-6 text-sm leading-relaxed text-gray-600"><?= nl2br(htmlspecialchars($eventDescription)) ?></p>
                    <!-- 4 Meta Boxes Grid -->
                    <div
                        class="sm:grid-cols-4 bg-gray-50/70 rounded-2xl grid grid-cols-2 gap-3 p-4 border border-gray-100">
                        <?php foreach ($eventMetaItems as $eventMeta): ?>
                            <?php include __DIR__ . '/components/event-meta.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </section>
                <section class="rounded-3xl md:p-8 p-6 bg-white border border-gray-100 shadow-sm">
                    <h2 class="text-xl font-bold text-gray-900">Rundown &amp; Jadwal Aksi</h2>
                    <p class="mt-3 text-sm text-gray-500">Rundown kegiatan belum tersedia.</p>
                </section>
                <!-- Jadwal terperinci belum tersedia pada skema community_events. -->

            </div>
            <!-- END: Left Column -->
            <!-- RIGHT COLUMN (Sidebar 1/3 width) -->
            <aside class="space-y-6">
                <!-- Sidebar Card 1: Informasi Kontak -->
                <section class="rounded-3xl p-6 bg-white border border-gray-100 shadow-sm" data-purpose="contact-info">
                    <h2 class="mb-4 text-base font-bold text-gray-900">Penyelenggara Kegiatan</h2>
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
                <section class="rounded-3xl p-6 bg-white border border-gray-100 shadow-sm"
                    data-purpose="event-coordinator">
                    <h2 class="mb-4 text-base font-bold text-gray-900">Koordinator Kegiatan</h2>
                    <div class="flex items-center gap-3 mb-5">
                        <img loading="lazy" alt="<?= htmlspecialchars($event['coordinator_name'] ?? 'Panitia Komunitas') ?>" class="ring-2 ring-emerald-100 object-cover w-12 h-12 rounded-full"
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
                <section class="rounded-3xl p-6 bg-white border border-gray-100 shadow-sm">
                    <h2 class="mb-4 text-base font-bold text-gray-900">Perlengkapan Relawan</h2>
                    <p class="sm:text-sm text-xs text-gray-500">Informasi perlengkapan belum tersedia.</p>
                </section>

            </aside>
            <!-- END: Right Column -->
        </div>
        <!-- END: MainContentGrid -->
        <!-- BEGIN: GallerySection -->
        <section class="rounded-3xl md:p-8 p-6 bg-white border border-gray-100 shadow-sm" data-purpose="event-gallery">
            <div class="flex items-center gap-2 mb-6">
                <h2 class="text-xl font-bold text-gray-900">Galeri Kegiatan</h2>
                <i class="fa-solid fa-leaf text-hijau-600"></i>
            </div>
            <div class="max-w-xl aspect-[4/3] rounded-2xl overflow-hidden shadow-sm">
                <img loading="lazy" alt="<?= htmlspecialchars($eventTitle) ?>" class="object-cover w-full h-full" src="<?= htmlspecialchars($eventImage) ?>">
            </div>
        </section>

        <!-- END: GallerySection -->
        <!-- BEGIN: BottomCTA -->
        <section
            class="rounded-3xl md:p-8 md:flex-row flex flex-col items-center justify-between gap-6 p-6 bg-white border border-gray-100 shadow-sm"
            data-purpose="bottom-cta">
            <div class="flex items-center gap-4">
                <!-- Sprout Icon Graphic -->
                <div
                    class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-700 shrink-0 flex items-center justify-center text-3xl">
                    <i class="fa-solid fa-seedling"></i>
                </div>
                <div>
                    <h3 class="sm:text-lg text-base font-bold leading-snug text-gray-900">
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
<script src="/landpage/komunitas/event/components/register.js" defer></script>
<?php include '../../includes/Footer.php'; ?>