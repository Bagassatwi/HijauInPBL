<?php
require_once APP_DIR . '/utils/connection.php';
require_once __DIR__ . '/../data/directory.php';

$searchTerm = trim((string) ($_GET['q'] ?? ''));
$requestedPage = max(1, (int) ($_GET['page'] ?? 1));
$pageSize = 8;
$eventMonthNames = [1 => 'JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'];
$directoryData = loadCommunityEventDirectoryPage($pdo, $searchTerm, $requestedPage, $pageSize);
$events = $directoryData['items'];
$totalEvents = $directoryData['total'];
$currentPage = $directoryData['page'];
$eventLoadError = $directoryData['load_error'];
$totalPages = max(1, (int) ceil($totalEvents / $pageSize));
$paginationUrl = static function (int $page) use ($searchTerm): string {
    $query = ['page' => $page];
    if ($searchTerm !== '') {
        $query['q'] = $searchTerm;
    }
    return '?' . http_build_query($query);
};
$directoryPageTitle = 'Kegiatan Komunitas Hijau | HijauIn';
$directoryHeading = 'Kegiatan Hijau';
$directorySearchPlaceholder = 'Cari kegiatan...';
$directorySearchLabel = 'Cari kegiatan';
$paginationLabel = 'Pagination kegiatan';
$directoryCtaTitle = 'Punya Kegiatan Lingkungan Sendiri?';
$directoryCtaDescription = 'Daftarkan kegiatanmu sekarang secara gratis untuk menjangkau ribuan relawan aktif di seluruh Indonesia, publikasikan aksi nyata, dan pantau dampak EcoScore bersama.';
$directoryCtaButton = 'Buat Kegiatan';
$directoryCtaUrl = '#';
?>
<!DOCTYPE html>

<html class="light" lang="id">

<?php include __DIR__ . '/../components/directory-head.php'; ?>

<body
    class=" text-on-surface antialiased font-body-md selection:bg-secondary-container selection:text-on-secondary-fixed-variant">
    <!-- ==================== SHARED COMPONENT: TopNavBar ==================== -->
    <?php
    include '../../includes/header.php';
    include '../../includes/navbar.php';
    ?>
    <div class="flex flex-col w-full">
        <div class="w-full max-w-7xl mx-auto px-4 md:px-6 py-6 md:py-8 flex flex-col gap-5 md:gap-6">
            <!-- Top Navigation / Breadcrumb & Header Group -->
            <div>
                <a class="inline-flex items-center gap-2 text-sm font-semibold text-[#076635] hover:text-[#11773D] transition-colors"
                    href="/landpage/komunitas/">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                        <path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2.5"></path>
                    </svg>
                    Kembali ke Komunitas
                </a>
            </div>

            <?php include __DIR__ . '/../components/directory-toolbar.php'; ?>
            <!-- Filter & Search Bar Card (Synchronized with SCREEN_12 design) -->
            <!-- Active Filter Tags (Minimal & informative) -->
            <!-- 2 Rows x 4 Columns Clean Community Directory Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
                <?php if ($eventLoadError): ?>
                    <div class="sm:col-span-2 lg:col-span-4 rounded-2xl border border-red-200 bg-red-50 p-6 text-sm text-red-700">
                        Data kegiatan gagal dimuat. Silakan coba lagi nanti.
                    </div>
                <?php elseif (empty($events)): ?>
                    <div class="sm:col-span-2 lg:col-span-4 rounded-2xl border border-dashed border-gray-200 bg-white p-8 text-center text-sm text-gray-500">
                        <?= $searchTerm !== '' ? 'Kegiatan tidak ditemukan.' : 'Belum ada kegiatan mendatang.' ?>
                    </div>
                <?php else: ?>
                    <?php foreach ($events as $event): ?>
                        <?php include __DIR__ . '/../components/event-card.php'; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php include __DIR__ . '/../components/directory-pagination.php'; ?>
            <?php include __DIR__ . '/../components/directory-cta.php'; ?>
        </div>
    </div>
    </main>
    <!-- ==================== SHARED COMPONENT: Footer ==================== -->
    <?php
    include '../../includes/Footer.php';
    ?>

</body>

</html>