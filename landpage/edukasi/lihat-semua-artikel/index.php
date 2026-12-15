<?php
require_once dirname(__DIR__, 3) . '/utils/articles.php';

$search = trim((string) ($_GET['search'] ?? ''));
$articles = fetchArticles();
$filteredArticles = array_values(array_filter($articles, static function (array $article) use ($search): bool {
  if ($search === '') {
    return true;
  }

  $searchableText = implode(' ', [
    (string) ($article['title'] ?? ''),
    (string) ($article['summary'] ?? ''),
    (string) ($article['category_name'] ?? ''),
  ]);

  return stripos($searchableText, $search) !== false;
}));
$pageSize = 8;
$totalPages = max(1, (int) ceil(count($filteredArticles) / $pageSize));
$currentPage = min($totalPages, max(1, (int) ($_GET['page'] ?? 1)));
$pageArticles = array_slice($filteredArticles, ($currentPage - 1) * $pageSize, $pageSize);

$pageUrl = static function (int $page) use ($search): string {
  $query = http_build_query(['search' => $search, 'page' => $page]);
  return '?' . $query;
};
$pageTitle = 'Edukasi & Artikel Hijau | HijauIn';
include '../../includes/header.php';
include '../../includes/navbar.php';
?>
<style>
  .material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    display: inline-block;
    vertical-align: middle;
    line-height: 1;
  }

  .custom-shadow-card {
    box-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.04), 0 4px 16px -2px rgba(6, 78, 59, 0.05);
  }

  .custom-shadow-hover:hover {
    box-shadow: 0 10px 25px -4px rgba(6, 78, 59, 0.08), 0 4px 10px -2px rgba(15, 23, 42, 0.03);
  }
</style>
<div class="text-on-surface font-body-md selection:bg-secondary-container selection:text-on-secondary-fixed-variant flex flex-col w-full antialiased">
  <div class="md:px-6 md:py-8 md:gap-6 flex flex-col w-full gap-5 px-4 py-6 mx-auto">
    <!-- Top Navigation / Breadcrumb & Header Group -->
    <div
      class="md:flex-row md:items-end border-outline-variant/30 flex flex-col justify-between gap-6 pt-4 pb-2 border-b">
      <div class="space-y-1">
        <h1 class="text-headline-lg font-headline-lg text-on-surface font-extrabold tracking-tight">
          Edukasi & Artikel Hijau</h1>
        <p class="text-body-sm font-body-sm text-on-surface-variant">Temukan artikel dan edukasi tentang
          keberlanjutan
          di sekitarmu.</p>
      </div>
      <div class="md:w-80 relative flex items-center w-full">
        <span
          class="material-symbols-outlined absolute left-3.5 text-outline text-lg pointer-events-none">search</span>
        <form method="get" class="w-full">
          <input
            class="w-full h-10 pl-10 pr-4 rounded-xl bg-surface-container-low text-body-sm font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_rgba(0,105,72,0.3)] transition-all"
            name="search" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Cari artikel..." type="search" />
        </form>
      </div>
    </div>
    <!-- Filter & Search Bar Card (Synchronized with SCREEN_12 design) -->
    <!-- Active Filter Tags (Minimal & informative) -->
    <!-- 4. Article Catalog Grid (4 cols x 2 rows = 8 cards) -->
    <section class="sm:grid-cols-2 lg:grid-cols-4 grid grid-cols-1 gap-4">
      <?php if ($pageArticles === []): ?>
        <p class="col-span-full rounded-2xl bg-surface-container-low text-on-surface-variant p-8 text-center">
          <?= $search !== '' ? 'Tidak ada artikel yang cocok dengan pencarian Anda.' : 'Belum ada artikel yang tersedia.' ?>
        </p>
      <?php else: ?>
        <?php foreach ($pageArticles as $article): ?>
          <?php
          $thumbnail = trim((string) ($article['thumbnail'] ?? ''));
          $createdAt = strtotime((string) ($article['created_at'] ?? ''));
          ?>
          <article class="bg-surface-container-lowest rounded-2xl hover:shadow-md group flex flex-col p-4 overflow-hidden transition-all duration-300 shadow-sm">
            <a class="focus-visible:outline-2 focus-visible:outline-primary flex flex-col flex-1 gap-4"
              href="/landpage/edukasi/detail?detail=<?= rawurlencode((string) $article['slug']) ?>"
              aria-label="Baca <?= htmlspecialchars((string) $article['title'], ENT_QUOTES, 'UTF-8') ?>">
              <div class="bg-surface-container relative w-full h-48 overflow-hidden">
                <img loading="lazy" class="group-hover:scale-105 rounded-t-2xl object-cover w-full h-full transition-transform duration-500"
                  src="<?= htmlspecialchars($thumbnail !== '' ? $thumbnail : '/assets/daun.webp', ENT_QUOTES, 'UTF-8') ?>"
                  alt="<?= htmlspecialchars((string) $article['title'], ENT_QUOTES, 'UTF-8') ?>" />
                <span class="top-3 left-3 bg-secondary-container text-on-secondary-fixed-variant text-label-sm font-label-sm absolute px-3 py-1 font-bold rounded-full shadow-sm">
                  <?= htmlspecialchars((string) ($article['category_name'] ?? 'Edukasi'), ENT_QUOTES, 'UTF-8') ?>
                </span>
              </div>
              <div class="p-space-md gap-space-sm flex flex-col justify-between flex-1">
                <div class="space-y-2">
                  <div class="flex items-center gap-1.5 text-label-sm font-label-sm text-outline">
                    <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                    <span><?= $createdAt !== false ? htmlspecialchars(date('d M Y', $createdAt), ENT_QUOTES, 'UTF-8') : 'Tanggal tidak tersedia' ?></span>
                    <span>&bull;</span>
                    <span class="material-symbols-outlined text-[14px]">schedule</span>
                    <span><?= max(1, (int) ($article['read_time'] ?? 1)) ?> mnt baca</span>
                  </div>
                  <h2 class="text-headline-sm font-headline-sm text-on-surface group-hover:text-primary line-clamp-2 leading-snug transition-colors">
                    <?= htmlspecialchars((string) $article['title'], ENT_QUOTES, 'UTF-8') ?>
                  </h2>
                  <p class="text-body-sm font-body-sm text-on-surface-variant line-clamp-2 leading-relaxed">
                    <?= htmlspecialchars((string) $article['summary'], ENT_QUOTES, 'UTF-8') ?>
                  </p>
                </div>
                <div class="flex items-center justify-between pt-3 mt-auto">
                  <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-full bg-secondary-container flex items-center justify-center text-primary text-[12px] font-bold">H</div>
                    <span class="text-label-sm font-label-sm text-on-surface-variant"><?= htmlspecialchars((string) ($article['author'] ?? 'Tim HijauIn'), ENT_QUOTES, 'UTF-8') ?></span>
                  </div>
                  <span class="text-primary text-label-sm font-label-sm font-semibold flex items-center gap-1 group-hover:translate-x-0.5 transition-transform">
                    <span>Baca</span>
                    <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                  </span>
                </div>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
    <?php if ($totalPages > 1): ?>
      <nav aria-label="Pagination" class="flex flex-wrap items-center justify-center gap-2 py-4">
        <?php if ($currentPage > 1): ?>
          <a class="rounded-xl bg-surface-container hover:bg-secondary-container/50 text-on-surface flex items-center justify-center w-10 h-10 transition-colors"
            href="<?= htmlspecialchars($pageUrl($currentPage - 1), ENT_QUOTES, 'UTF-8') ?>" aria-label="Halaman Sebelumnya">
            <span class="material-symbols-outlined text-[20px]">chevron_left</span>
          </a>
        <?php endif; ?>
        <?php for ($page = 1; $page <= $totalPages; $page++): ?>
          <a class="w-10 h-10 rounded-xl <?= $page === $currentPage ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container hover:bg-secondary-container/50 text-on-surface' ?> font-semibold text-label-md font-label-md flex items-center justify-center transition-colors"
            href="<?= htmlspecialchars($pageUrl($page), ENT_QUOTES, 'UTF-8') ?>" <?= $page === $currentPage ? 'aria-current="page"' : '' ?>>
            <?= $page ?>
          </a>
        <?php endfor; ?>
        <?php if ($currentPage < $totalPages): ?>
          <a class="rounded-xl bg-surface-container hover:bg-secondary-container/50 text-on-surface flex items-center justify-center w-10 h-10 transition-colors"
            href="<?= htmlspecialchars($pageUrl($currentPage + 1), ENT_QUOTES, 'UTF-8') ?>" aria-label="Halaman Berikutnya">
            <span class="material-symbols-outlined text-[20px]">chevron_right</span>
          </a>
        <?php endif; ?>
      </nav>
    <?php endif; ?>
    <!-- 6. Bottom Collaboration Call-to-Action Banner -->
    <section
      class="rounded-3xl bg-primary text-on-primary p-space-lg md:p-space-xl relative overflow-hidden shadow-md">
      <!-- Decorative Biophilic Shapes Inside Container -->
      <div
        class="-right-12 -bottom-16 bg-primary-container/40 blur-2xl absolute w-64 h-64 rounded-full pointer-events-none">
      </div>
      <div
        class="right-24 -top-12 bg-secondary-fixed/10 blur-xl absolute w-48 h-48 rounded-full pointer-events-none">
      </div>
      <div
        class="lg:flex-row lg:items-center gap-space-lg relative z-10 flex flex-col items-start justify-between">
        <div class="max-w-2xl space-y-3">
          <div
            class="bg-primary-container text-on-primary-container text-label-sm font-label-sm inline-flex items-center gap-2 px-3 py-1 rounded-full">
            <span class="material-symbols-outlined text-[16px] text-primary-fixed"
              style="font-variation-settings: 'FILL' 1;">handshake</span>
            <span>Kolaborasi Warga &amp; Komunitas</span>
          </div>
          <h2
            class="text-headline-md md:text-headline-lg font-headline-md md:font-headline-lg text-on-primary font-bold tracking-tight">
            Punya Tulisan atau Pengalaman Aksi Lingkungan?
          </h2>
          <p class="text-body-md font-body-md text-on-primary-container/90 leading-relaxed">
            Bagikan tulisan, riset komunitas, atau cerita inspiratif gerakan bumimu kepada puluhan ribu
            pembaca HijauIn di seluruh Indonesia.
          </p>
        </div>
        <div class="shrink-0 flex items-center gap-3">
          <button
            class="rounded-xl bg-surface-container-lowest hover:bg-secondary-container text-primary text-label-lg font-label-lg active:scale-95 flex items-center h-12 gap-2 px-6 font-bold transition-all shadow-sm">
            <span class="material-symbols-outlined text-[20px]">add_circle</span>
            <span> Kirim Artikel</span>
          </button>
        </div>
      </div>
    </section>
  </div>
</div>
</main>
<!-- ==================== SHARED COMPONENT: Footer ==================== -->
<?php
include '../../includes/Footer.php';
?>