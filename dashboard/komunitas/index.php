<?php

require_once APP_DIR . '/dashboard/layout/layoutopen.php';
require_once APP_DIR . '/utils/connection.php';
require_once __DIR__ . '/services/community.php';

$userId = $_SESSION['user']['id'] ?? '';
$joinedCommunityIds = fetchJoinedCommunityIdsByUser($userId);
$joinedCommunityLookup = array_flip($joinedCommunityIds);
$communitySummary = fetchCommunitySummaryForUser($userId);

$weeklyChartData = fetchCommunityWeeklyActivity();
if (empty($weeklyChartData)) {
  $weeklyChartData = [
    ['day' => 'Sen', 'value' => 160],
    ['day' => 'Sel', 'value' => 270],
    ['day' => 'Rab', 'value' => 200],
    ['day' => 'Kam', 'value' => 200],
    ['day' => 'Jum', 'value' => 390],
    ['day' => 'Sab', 'value' => 320],
    ['day' => 'Min', 'value' => 200],
  ];
}

$popularCommunities = fetchPopularCommunities(5);
$posts = fetchCommunityPosts($userId);
$allMyCommunities = fetchJoinedCommunitiesByUser($userId);
$myCommunitiesOwned = fetchOwnedCommunitiesByUser($userId);
$ownedCommunityIds = array_fill_keys(array_map(fn($item) => (string) ($item['id'] ?? ''), $myCommunitiesOwned), true);
$myCommunitiesJoined = array_values(array_filter($allMyCommunities, function ($item) use ($ownedCommunityIds, $userId) {
  $isOwned = isset($ownedCommunityIds[(string) ($item['id'] ?? '')]);
  $isOwnerByField = (string) ($item['owner_id'] ?? '') === (string) $userId;
  $isOwnerByRole = ($item['role'] ?? '') === 'owner';
  return !$isOwned && !$isOwnerByField && !$isOwnerByRole;
}));

$categories = [
  ['image' => '/assets/dashboard-komunitas/leaf.webp', 'title' => 'Lingkungan', 'count' => '1.245 komunitas'],
  ['image' => '/assets/dashboard-komunitas/sampah2.webp', 'title' => 'Sampah & Daur Ulang', 'count' => '987 komunitas'],
  ['image' => '/assets/dashboard-komunitas/energi.webp', 'title' => 'Energi & Iklim', 'count' => '876 komunitas'],
  ['image' => '/assets/dashboard-komunitas/edukasi.webp', 'title' => 'Edukasi', 'count' => '654 komunitas'],
  ['image' => '/assets/dashboard-komunitas/gayahidup.webp', 'title' => 'Gaya Hidup Hijau', 'count' => '1.032 komunitas']
];

$discoverCommunities = fetchDiscoverCommunities();
$contributors = fetchTopCommunityContributors(5);
if (!empty($contributors)) {
  foreach ($contributors as $index => $contributor) {
    $contributors[$index]['rank'] = $index + 1;
    $contributors[$index]['badge'] = $contributors[$index]['badge'] ?? 'Eco Contributor';
  }
}

$suggestions = [
  ['image' => '/assets/dashboard-komunitas/green.webp', 'title' => 'Green Lifestyle ID', 'members' => '3.210 anggota'],
  ['image' => '/assets/dashboard-komunitas/aqua.webp', 'title' => 'Clean Up Indonesia', 'members' => '2.890 anggota'],
  ['image' => '/assets/dashboard-komunitas/energy.webp', 'title' => 'Energy Saving', 'members' => '2.250 anggota']
];
?>

<div class="mx-auto flex w-full min-w-0 flex-col gap-6">
  <div class="lg:grid-cols-3 grid grid-cols-1 gap-6">
    <!-- Left Column (Span 2) -->
    <div class="flex min-w-0 flex-col gap-6 lg:col-span-2">
      <div class="rounded-3xl flex flex-col flex-1 p-6 bg-white shadow-sm">
        <!-- Navigation Tabs -->
        <div class="flex items-center gap-8 mb-6 overflow-x-auto border-b border-gray-100">
          <button type="button" class="tab-btn active text-base font-bold pb-4 whitespace-nowrap border-b-2 text-[#11773D] border-[#11773D]" data-tab="beranda">
            Beranda
          </button>
          <button type="button" class="tab-btn text-base font-bold pb-4 whitespace-nowrap border-b-2 text-gray-500 border-transparent hover:text-gray-800" data-tab="saya">
            Komunitas Saya
          </button>
          <button type="button" class="tab-btn text-base font-bold pb-4 whitespace-nowrap border-b-2 text-gray-500 border-transparent hover:text-gray-800" data-tab="temukan">
            Temukan Komunitas
          </button>
        </div>

        <!-- TAB CONTENT: BERANDA -->
        <div id="tab-beranda" class="tab-content flex flex-col gap-8">
          <div class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:gap-4">
            <div class="relative flex-1">
              <input id="berandaSearchInput" type="text" placeholder="Cari komunitas atau topik..." class="rounded-xl focus:border-[#11773D] w-full py-3 pl-10 pr-4 text-base font-semibold border border-gray-200 outline-none" />
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">🔍</span>
            </div>
            <button
              id="openCreateCommunityModalBtn"
              type="button"
              class="flex h-13 w-full shrink-0 items-center justify-center gap-2 rounded-xl border border-[#11773D] bg-white px-4 text-[15px] font-semibold text-[#11773D] sm:w-auto sm:px-6">
              ➕ Buat Komunitas
            </button>
          </div>

          <div>
            <div class="mb-6 flex items-center justify-between">
              <h3 class="text-[24px] font-semibold text-[#101828]">Komunitas Populer</h3>
              <button type="button" class="flex items-center gap-2 text-[18px] font-semibold text-[#11773D]">
                Lihat Semua ➔
              </button>
            </div>

            <?php if (empty($popularCommunities)): ?>
              <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-6 text-center text-gray-500">
                Belum ada komunitas yang tersedia.
              </div>
            <?php else: ?>
              <div class="flex items-center gap-5 overflow-x-auto pb-2">
                <?php foreach ($popularCommunities as $pop): ?>
                  <?php $isJoined = !empty($pop['id']) && isset($joinedCommunityLookup[(string) $pop['id']]); ?>
                  <div
                    class="community-card max-w-56 w-full wrap-break-word shrink-0 rounded-[20px] grid grid-rows-[1fr_0.75fr_auto_auto] border border-[#EAECF0] bg-white px-5 py-6 text-center shadow-[0_2px_10px_rgba(16,24,40,0.04)] transition hover:shadow-md"
                    data-title="<?= htmlspecialchars(strtolower((string) ($pop['title'] ?? ''))) ?>"
                    data-tag="<?= htmlspecialchars(strtolower((string) ($pop['tag'] ?? 'lingkungan'))) ?>"
                    data-location="<?= htmlspecialchars(strtolower((string) ($pop['city'] ?? 'indonesia'))) ?>"
                    data-search="<?= htmlspecialchars(strtolower((string) ($pop['title'] ?? '') . ' ' . ($pop['desc'] ?? '') . ' ' . ($pop['city'] ?? ''))) ?>">
                    <div class="mx-auto mb-5 flex h-24 w-24 items-center justify-center rounded-full bg-[#EEF4EC]">
                      <img loading="lazy" src="<?= htmlspecialchars($pop['image']) ?>" alt="<?= htmlspecialchars($pop['title']) ?>" class="w-20.5 h-20.5 object-contain" />
                    </div>
                    <h4 class="text-[20px] font-semibold text-[#101828]"><?= htmlspecialchars($pop['title']) ?></h4>
                    <p class="mt-5 text-[15px] text-[#667085]"><?= htmlspecialchars($pop['members']) ?> anggota</p>
                    <button
                      type="button"
                      class="join-community-btn mt-7 flex h-11.5 w-full items-center justify-center rounded-xl border border-[#11773D] text-[18px] font-semibold text-[#11773D] transition hover:bg-[#11773D] hover:text-white disabled:cursor-not-allowed disabled:opacity-50"
                      data-community-id="<?= htmlspecialchars((string) ($pop['id'] ?? '')) ?>"
                      data-joined="<?= $isJoined ? '1' : '0' ?>"
                      <?= empty($pop['id'] ?? '') ? 'disabled' : '' ?>>
                      <?= $isJoined ? 'Lihat Komunitas' : 'Bergabung' ?>
                    </button>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <div>
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-lg font-bold text-gray-800">Postingan Terbaru</h3>
              <p class="text-red-500 text-sm font-semibold">Fitur filter postingan sedang dalam tahap pengembangan (Coming Soon)</p>
            </div>
            <?php if (empty($posts)): ?>
              <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-6 text-center text-gray-500">
                Belum ada postingan di komunitas ini.
              </div>
            <?php else: ?>
              <div class="flex flex-col gap-6">
                <?php foreach ($posts as $post): ?>
                  <div class="flex flex-col items-start justify-between gap-4 border-b border-[#EAECF0] py-7 last:border-b-0 sm:flex-row">
                    <div class="flex min-w-0 flex-1 gap-4">
                      <div class="relative h-13 w-13 shrink-0 overflow-hidden rounded-full">
                        <img loading="lazy" src="<?= htmlspecialchars($post['avatar']) ?>" alt="<?= htmlspecialchars($post['name']) ?>" class="w-full h-full object-cover" />
                      </div>
                      <div class="flex-1">
                        <div class="flex items-center gap-3">
                          <h4 class="text-[20px] font-semibold text-[#101828]"><?= htmlspecialchars($post['name']) ?></h4>
                          <span class="rounded-full bg-[#E8F5E9] px-3 py-1 text-[13px] font-semibold text-[#11773D]">
                            <?= htmlspecialchars($post['badge']) ?>
                          </span>
                        </div>
                        <p class="mt-1 text-[15px] text-[#667085]">
                          di <span class="font-semibold text-[#475467]"><?= htmlspecialchars($post['community']) ?></span> • <?= htmlspecialchars($post['time']) ?>
                        </p>
                        <div class="mt-4 max-w-full text-base leading-7 text-[#344054] sm:max-w-175 sm:text-[17px] sm:leading-8">
                          <?= $post['text'] ?>
                        </div>
                        <div class="mt-6 flex items-center gap-8">
                          <button type="button" class="post-like-btn flex items-center gap-2 <?= !empty($post['liked']) ? 'text-red-500' : 'text-[#667085]' ?>" data-post-id="<?= htmlspecialchars((string) ($post['id'] ?? '')) ?>">
                            ❤️ <span id="like-count" class="text-[15px]"><?= htmlspecialchars($post['likes']) ?></span>
                          </button>
                          <button type="button" class="community-post-link flex items-center gap-2 text-[#667085]" data-community-id="<?= htmlspecialchars((string) ($post['community_id'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                            💬 <span class="text-[15px]"><?= htmlspecialchars($post['comments']) ?></span>
                          </button>
                          <button type="button" class="text-[#667085]">🔗 Share</button>
                        </div>
                      </div>
                    </div>
                    <div class="w-full sm:ml-4 sm:w-auto sm:shrink-0 lg:ml-8">
                      <img loading="lazy" src="<?= htmlspecialchars($post['image']) ?>" alt="" class="h-auto max-h-60 w-full rounded-xl object-cover sm:h-30 sm:w-47.5" />
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- TAB CONTENT: KOMUNITAS SAYA -->
        <div id="tab-saya" class="tab-content hidden flex-col gap-8">
          <div class="flex flex-col items-stretch justify-between gap-3 sm:flex-row sm:items-center sm:gap-6">
            <div class="relative flex-1">
              <input id="myCommunitySearchInput" placeholder="Cari komunitas saya..." class="h-13 w-full rounded-xl border border-[#D0D5DD] pl-10 pr-10 text-[15px] outline-none" />
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">🔍</span>
            </div>
            <button
              id="openCreateCommunityModalBtnSecondary"
              type="button"
              class="flex h-13 w-full shrink-0 items-center justify-center gap-2 rounded-xl border border-[#11773D] bg-white px-4 text-[15px] font-semibold text-[#11773D] sm:w-auto sm:px-6">
              ➕ Buat Komunitas
            </button>
          </div>

          <div>
            <h2 class="text-[28px] font-semibold text-[#101828]">Komunitas Saya</h2>
            <p class="mt-1 text-[15px] text-[#667085]">Kelola dan pantau komunitas yang kamu ikuti atau buat.</p>
          </div>

          <div>
            <h3 class="mb-4 text-lg font-bold text-gray-800">Komunitas yang Saya Ikuti</h3>
            <?php if (empty($myCommunitiesJoined)): ?>
              <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-6 text-center text-gray-500">
                Anda belum mengikuti komunitas apapun.
              </div>
            <?php else: ?>
              <div class="flex flex-col gap-4">
                <?php foreach ($myCommunitiesJoined as $item): ?>
                  <div
                    class="community-card flex flex-col items-stretch justify-between gap-4 border-b border-[#EAECF0] py-5 sm:flex-row sm:items-center"
                    data-search="<?= htmlspecialchars(strtolower((string) ($item['title'] ?? '') . ' ' . ($item['desc'] ?? '') . ' ' . ($item['city'] ?? ''))) ?>"
                    data-title="<?= htmlspecialchars(strtolower((string) ($item['title'] ?? ''))) ?>"
                    data-location="<?= htmlspecialchars(strtolower((string) ($item['city'] ?? 'indonesia'))) ?>">
                    <div class="flex min-w-0 flex-1 items-center gap-4 sm:gap-5">
                      <div class="flex h-18.5 w-18.5 items-center justify-center rounded-full bg-[#EEF4EC]">
                        <img loading="lazy" src="<?= htmlspecialchars($item['image']) ?>" alt="" class="w-17 h-17 object-contain" />
                      </div>
                      <div>
                        <h3 class="break-words text-xl font-semibold text-[#101828] sm:text-[24px]"><?= htmlspecialchars($item['title']) ?></h3>
                        <p class="mt-1 max-w-90 text-[15px] leading-7 text-[#667085]"><?= htmlspecialchars($item['desc']) ?></p>
                        <div class="mt-2 flex items-center gap-2 text-[14px] text-[#667085]">
                          📅 <?= htmlspecialchars($item['date']) ?>
                        </div>
                      </div>
                    </div>
                    <div class="flex justify-around gap-6 sm:mr-4 sm:justify-start sm:gap-8 lg:mr-12 lg:gap-14">
                      <div class="text-center">
                        <h4 class="text-[30px] font-semibold leading-none text-[#11773D]"><?= htmlspecialchars($item['members']) ?></h4>
                        <p class="mt-2 text-[15px] text-[#667085]">Anggota</p>
                      </div>
                      <div class="text-center">
                        <h4 class="text-[30px] font-semibold leading-none text-[#11773D]"><?= htmlspecialchars($item['posts']) ?></h4>
                        <p class="mt-2 text-[15px] text-[#667085]">Postingan</p>
                      </div>
                    </div>
                    <div class="flex items-center gap-6 sm:shrink-0">
                      <a href="/dashboard/komunitas/detail?id=<?= urlencode((string) ($item['id'] ?? '')) ?>" class="flex h-11.5 items-center gap-2 rounded-xl border border-[#11773D] bg-white px-5 text-[15px] font-semibold text-[#11773D] transition hover:bg-[#11773D] hover:text-white">
                        👀 Lihat
                      </a>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="border-t border-[#EAECF0] pt-8">
            <div class="mb-4">
              <h3 class="text-lg font-bold text-gray-800">Komunitas Saya</h3>
              <p class="mt-1 text-[14px] text-[#667085]">Komunitas yang Anda buat dan kelola sebagai pemilik.</p>
            </div>
            <?php if (empty($myCommunitiesOwned)): ?>
              <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-6 text-center text-gray-500">
                Anda belum memiliki komunitas.
              </div>
            <?php else: ?>
              <div class="flex flex-col gap-4">
                <?php foreach ($myCommunitiesOwned as $item): ?>
                  <div
                    class="community-card flex flex-col items-stretch justify-between gap-4 border-b border-[#EAECF0] py-5 sm:flex-row sm:items-center"
                    data-search="<?= htmlspecialchars(strtolower((string) ($item['title'] ?? '') . ' ' . ($item['desc'] ?? '') . ' ' . ($item['city'] ?? ''))) ?>"
                    data-title="<?= htmlspecialchars(strtolower((string) ($item['title'] ?? ''))) ?>"
                    data-location="<?= htmlspecialchars(strtolower((string) ($item['city'] ?? 'indonesia'))) ?>">
                    <div class="flex min-w-0 flex-1 items-center gap-4 sm:gap-5">
                      <div class="flex h-18.5 w-18.5 items-center justify-center rounded-full bg-[#EEF4EC]">
                        <img loading="lazy" src="<?= htmlspecialchars($item['image']) ?>" alt="" class="w-17 h-17 object-contain" />
                      </div>
                      <div>
                        <div class="flex items-center gap-2">
                          <h3 class="break-words text-xl font-semibold text-[#101828] sm:text-[24px]"><?= htmlspecialchars($item['title']) ?></h3>
                          <span class="rounded-full bg-[#E8F5E9] px-3 py-1 text-xs font-bold text-[#11773D]">Pemilik</span>
                        </div>
                        <p class="mt-1 max-w-90 text-[15px] leading-7 text-[#667085]"><?= htmlspecialchars($item['desc']) ?></p>
                        <div class="mt-2 flex items-center gap-2 text-[14px] text-[#667085]">📅 <?= htmlspecialchars($item['date']) ?></div>
                      </div>
                    </div>
                    <div class="flex justify-around gap-6 sm:mr-4 sm:justify-start sm:gap-8 lg:mr-12 lg:gap-14">
                      <div class="text-center">
                        <h4 class="text-[30px] font-semibold leading-none text-[#11773D]"><?= htmlspecialchars($item['members']) ?></h4>
                        <p class="mt-2 text-[15px] text-[#667085]">Anggota</p>
                      </div>
                      <div class="text-center">
                        <h4 class="text-[30px] font-semibold leading-none text-[#11773D]"><?= htmlspecialchars($item['posts']) ?></h4>
                        <p class="mt-2 text-[15px] text-[#667085]">Postingan</p>
                      </div>
                    </div>
                    <div class="flex items-center gap-6 sm:shrink-0">
                      <a href="/dashboard/komunitas/detail?id=<?= urlencode((string) ($item['id'] ?? '')) ?>" class="flex h-11.5 items-center gap-2 rounded-xl border border-[#11773D] bg-[#11773D] px-5 text-[15px] font-semibold text-white transition hover:bg-[#0E6634]">
                        ⚙️ Kelola
                      </a>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- TAB CONTENT: TEMUKAN KOMUNITAS -->
        <div id="tab-temukan" class="tab-content hidden flex-col gap-8">
          <div class="md:flex-row flex flex-col items-center gap-4">
            <input id="discoverSearchInput" type="text" placeholder="Cari komunitas..." class="rounded-xl w-full py-3 pl-4 pr-4 text-base font-semibold border border-gray-200 bg-white text-gray-700 outline-none focus:border-[#11773D]" />
            <select id="discoverCategoryFilter" class="md:w-auto rounded-xl flex items-center justify-between w-full gap-2 px-4 py-3 text-base font-semibold text-gray-700 bg-white border border-gray-200 focus:border-[#11773D] outline-none">
              <option value="all">Semua Kategori</option>
              <option value="lingkungan">Lingkungan</option>
              <option value="sampah & daur ulang">Sampah & Daur Ulang</option>
              <option value="energi & iklim">Energi & Iklim</option>
              <option value="edukasi">Edukasi</option>
              <option value="gaya hidup hijau">Gaya Hidup Hijau</option>
            </select>
            <select id="discoverLocationFilter" class="md:w-auto rounded-xl flex items-center justify-between w-full gap-2 px-4 py-3 text-base font-semibold text-gray-700 bg-white border border-gray-200 focus:border-[#11773D] outline-none">
              <option value="all">Semua Lokasi</option>
              <option value="malang">Malang</option>
              <option value="surabaya">Surabaya</option>
              <option value="bandung">Bandung</option>
              <option value="jakarta">Jakarta</option>
              <option value="indonesia">Indonesia</option>
            </select>
          </div>

          <div>
            <h3 class="mb-5 text-[24px] font-semibold text-[#101828]">Kategori Populer</h3>
            <div class="flex items-center gap-4 overflow-x-auto pb-2">
              <?php foreach ($categories as $cat): ?>
                <div class="flex h-50.5 min-w-35 flex-col items-center justify-center rounded-[18px] border border-[#EAECF0] bg-white px-4 transition hover:shadow-sm">
                  <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-[#EEF4EC]">
                    <img loading="lazy" src="<?= htmlspecialchars($cat['image']) ?>" alt="" class="w-10 h-10 object-contain" />
                  </div>
                  <h4 class="text-center text-[16px] font-semibold leading-6 text-[#101828]"><?= htmlspecialchars($cat['title']) ?></h4>
                  <p class="mt-2 text-center text-[15px] text-[#667085]"><?= htmlspecialchars($cat['count']) ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div>
            <h3 class="mb-4 text-lg font-bold text-gray-800">Semua Komunitas</h3>
            <?php if (empty($discoverCommunities)): ?>
              <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-6 text-center text-gray-500">
                Belum ada komunitas yang tersedia.
              </div>
            <?php else: ?>
              <div class="flex flex-col gap-4">
                <?php foreach ($discoverCommunities as $disc): ?>
                  <?php $isJoined = !empty($disc['id']) && isset($joinedCommunityLookup[(string) $disc['id']]); ?>
                  <div
                    class="community-card flex flex-col items-stretch justify-between gap-4 rounded-[20px] border border-[#EAECF0] px-4 py-5 sm:flex-row sm:items-center sm:px-6 sm:py-6"
                    data-search="<?= htmlspecialchars(strtolower((string) ($disc['title'] ?? '') . ' ' . ($disc['desc'] ?? '') . ' ' . ($disc['loc'] ?? '') . ' ' . ($disc['tag'] ?? ''))) ?>"
                    data-title="<?= htmlspecialchars(strtolower((string) ($disc['title'] ?? ''))) ?>"
                    data-tag="<?= htmlspecialchars(strtolower((string) ($disc['tag'] ?? 'lingkungan'))) ?>"
                    data-location="<?= htmlspecialchars(strtolower((string) ($disc['loc'] ?? 'indonesia'))) ?>">
                    <div class="flex min-w-0 flex-1 items-center gap-4 sm:gap-6">
                      <div class="flex h-20.5 w-20.5 items-center justify-center rounded-full bg-[#EEF4EC]">
                        <img loading="lazy" src="<?= htmlspecialchars($disc['image']) ?>" alt="" class="w-18.5 h-18.5 object-contain" />
                      </div>
                      <div class="min-w-0 max-w-107.5">
                        <div class="flex items-center gap-2">
                          <h3 class="text-[20px] font-semibold text-[#101828]"><?= htmlspecialchars($disc['title']) ?></h3>
                          <span class="text-[#16B364]">✓</span>
                        </div>
                        <span class="mt-2 inline-flex rounded-full px-3 py-1 text-[13px] font-semibold <?= $disc['tagColor'] ?>">
                          <?= htmlspecialchars($disc['tag']) ?>
                        </span>
                        <p class="mt-3 text-[13px] leading-8 text-[#475467]"><?= htmlspecialchars($disc['desc']) ?></p>
                        <div class="mt-4 flex items-center gap-6 text-[14px] text-[#667085]">
                          <div>📍 <?= htmlspecialchars($disc['loc']) ?></div>
                          <span>•</span>
                          <div>📅 <?= htmlspecialchars($disc['date']) ?></div>
                        </div>
                      </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-around gap-5 sm:mr-4 sm:justify-start sm:gap-8 lg:mr-8 lg:gap-12">
                      <div class="text-center">
                        <span class="text-[25px] font-semibold text-[#101828]"><?= htmlspecialchars($disc['members']) ?></span>
                        <p class="mt-2 text-[15px] text-[#667085]">Anggota</p>
                      </div>
                      <div class="text-center">
                        <span class="text-[25px] font-semibold text-[#101828]"><?= htmlspecialchars($disc['posts']) ?></span>
                        <p class="mt-2 text-[15px] text-[#667085]">Postingan</p>
                      </div>
                      <button
                        type="button"
                        class="join-community-btn flex h-12 items-center justify-center rounded-xl border border-[#11773D] px-5 text-[15px] font-semibold text-[#11773D] transition hover:bg-[#11773D] hover:text-white disabled:cursor-not-allowed disabled:opacity-50 sm:px-7"
                        data-community-id="<?= htmlspecialchars((string) ($disc['id'] ?? '')) ?>"
                        data-joined="<?= $isJoined ? '1' : '0' ?>"
                        <?= empty($disc['id'] ?? '') ? 'disabled' : '' ?>>
                        <?= $isJoined ? 'Lihat Komunitas' : 'Bergabung' ?>
                      </button>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column (Span 1) -->
    <div class="lg:col-span-1 flex flex-col gap-6">
      <div class="rounded-[28px] bg-white p-4 shadow-sm sm:p-8">
        <div class="mb-8 flex items-center justify-between">
          <h3 class="text-[24px] font-semibold text-[#101828]">Ringkasan Komunitas</h3>
        </div>
        <div class="grid grid-cols-2">
          <div class="min-w-0 pr-3 sm:pr-10">
            <p class="text-[16px] font-medium text-[#475467]">Komunitas Bergabung</p>
            <div class="mt-6 flex items-center gap-3">
              <span class="text-3xl font-semibold leading-none text-[#11773D] sm:text-[42px]">
                <?= number_format((int) ($communitySummary['joined_count'] ?? 0), 0, ',', '.') ?>
              </span>
            </div>
          </div>
          <div class="relative min-w-0 pl-3 sm:pl-10">
            <p class="text-[16px] font-medium text-[#475467]">Total Anggota</p>
            <div class="mt-6 flex items-center gap-3">
              <span class="text-3xl font-semibold leading-none text-[#11773D] sm:text-[42px]">
                <?= number_format((int) ($communitySummary['total_members'] ?? 0), 0, ',', '.') ?>
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Aktivitas Komunitas SVG Chart -->
      <div class="rounded-3xl border border-[#EAECF0] bg-white p-7 shadow-sm">
        <h3 class="text-[22px] font-semibold text-[#101828] mb-4">Aktivitas Komunitas</h3>
        <?php $weeklyTotal = array_sum(array_column($weeklyChartData, 'value')); ?>
        <div class="mb-1 flex items-center gap-2">
          <span class="text-[54px] font-semibold leading-none text-[#11773D]"><?= number_format((int) $weeklyTotal, 0, ',', '.') ?></span>
          <span class="text-[24px] text-[#11773D]">🍃</span>
        </div>
        <p class="mb-8 text-[18px] font-medium text-[#667085]">Aktivitas Minggu Ini</p>

        <div class="h-62.5 w-full">
          <svg class="w-full h-full overflow-visible" viewBox="0 0 320 200">
            <defs>
              <linearGradient id="greenBar" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#8BCB5E" />
                <stop offset="100%" stop-color="#11773D" />
              </linearGradient>
            </defs>
            <line x1="30" y1="0" x2="320" y2="0" stroke="#EAECF0" />
            <line x1="30" y1="40" x2="320" y2="40" stroke="#EAECF0" />
            <line x1="30" y1="80" x2="320" y2="80" stroke="#EAECF0" />
            <line x1="30" y1="120" x2="320" y2="120" stroke="#EAECF0" />
            <line x1="30" y1="160" x2="320" y2="160" stroke="#EAECF0" />

            <text x="0" y="5" fill="#667085" font-size="11">400</text>
            <text x="0" y="45" fill="#667085" font-size="11">300</text>
            <text x="0" y="85" fill="#667085" font-size="11">200</text>
            <text x="0" y="125" fill="#667085" font-size="11">100</text>
            <text x="15" y="165" fill="#667085" font-size="11">0</text>

            <?php
            $xStart = 45;
            $spacing = 38;
            foreach ($weeklyChartData as $i => $d):
              $barHeight = ($d['value'] / 400) * 160;
              $yPos = 160 - $barHeight;
              $xPos = $xStart + $i * $spacing;
            ?>
              <rect x="<?= $xPos ?>" y="<?= $yPos ?>" width="12" height="<?= $barHeight ?>" rx="4" fill="url(#greenBar)" />
              <text x="<?= $xPos - 2 ?>" y="180" fill="#667085" font-size="12" font-weight="500"><?= $d['day'] ?></text>
            <?php endforeach; ?>
          </svg>
        </div>
      </div>

      <!-- Top Kontributor -->
      <div class="rounded-3xl p-6 bg-white shadow-sm">
        <h3 class="text-[24px] font-semibold text-[#101828] mb-5">Top Kontributor</h3>
        <?php if (empty($contributors)): ?>
          <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-6 text-center text-gray-500">
            Belum ada kontributor untuk ditampilkan.
          </div>
        <?php else: ?>
          <div class="flex flex-col gap-5">
            <?php foreach ($contributors as $con): ?>
              <div class="flex items-center justify-between py-2">
                <div class="flex items-center gap-5">
                  <span class="font-bold text-[#16A34A]"><?= (int) ($con['rank'] ?? 0) ?></span>
                  <img loading="lazy" src="<?= htmlspecialchars($con['avatar'] ?? '/assets/ava1.webp') ?>" alt="" class="w-13 h-13 rounded-full object-cover" />
                  <div>
                    <h4 class="text-[18px] font-semibold text-[#101828]"><?= htmlspecialchars($con['name'] ?? 'Kontributor') ?></h4>
                    <p class="text-[14px] text-[#667085]"><?= htmlspecialchars($con['badge'] ?? 'Eco Contributor') ?></p>
                  </div>
                </div>
                <span class="text-[20px] font-semibold text-[#16A34A]"><?= htmlspecialchars((string) ($con['score'] ?? 0)) ?> 🍃</span>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div id="createCommunityModal" class="fixed inset-0 z-999 hidden items-center justify-center bg-black/40 p-6 backdrop-blur-sm">
  <div class="max-h-[90dvh] w-full max-w-2xl overflow-y-auto rounded-[28px] bg-white p-5 shadow-2xl sm:p-8">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-900">Buat Komunitas Baru</h2>
        <p class="mt-1 text-sm text-gray-500">Mulai komunitas hijau yang siap membawa dampak positif.</p>
      </div>
      <button id="closeCreateCommunityModalBtn" type="button" class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-xl text-gray-600 hover:bg-gray-100">×</button>
    </div>

    <form id="createCommunityForm" enctype="multipart/form-data" class="space-y-5">
      <div>
        <label class="mb-2 block text-sm font-semibold text-gray-700">Nama Komunitas</label>
        <input name="name" type="text" required class="h-12 w-full rounded-xl border border-gray-200 px-4 outline-none focus:border-[#11773D]" placeholder="Contoh: Hijau Kota Baru" />
      </div>

      <div>
        <label class="mb-2 block text-sm font-semibold text-gray-700">Deskripsi</label>
        <textarea name="description" rows="3" class="w-full rounded-xl border border-gray-200 px-4 py-3 outline-none focus:border-[#11773D]" placeholder="Jelaskan visi komunitasmu"></textarea>
      </div>

      <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
          <label class="mb-2 block text-sm font-semibold text-gray-700">Kota</label>
          <input name="city" type="text" class="h-12 w-full rounded-xl border border-gray-200 px-4 outline-none focus:border-[#11773D]" placeholder="Contoh: Malang" />
        </div>

        <div>
          <label for="community-image" class="mb-2 block text-sm font-semibold text-gray-700">Gambar Komunitas</label>
          <input id="community-image" name="image" type="file" accept="image/*" data-image-preview data-image-preview-alt="Preview gambar komunitas" class="h-12 w-full rounded-xl border border-gray-200 px-4 outline-none focus:border-[#11773D]" />
        </div>
      </div>

      <div>
        <label class="mb-2 block text-sm font-semibold text-gray-700">Tag (opsional)</label>
        <input name="tags" type="text" class="h-12 w-full rounded-xl border border-gray-200 px-4 outline-none focus:border-[#11773D]" placeholder="Lingkungan, Daur Ulang, Kota" />
      </div>

      <div class="flex items-center justify-end gap-3 pt-2">
        <button id="cancelCreateCommunityBtn" type="button" class="rounded-xl border border-gray-200 px-5 py-3 font-semibold text-gray-600 hover:bg-gray-100">Batal</button>
        <button type="submit" class="rounded-xl bg-[#11773D] px-6 py-3 font-semibold text-white hover:bg-[#0E6634]">Simpan Komunitas</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const tabBtns = document.querySelectorAll(".tab-btn");
    const tabContents = document.querySelectorAll(".tab-content");

    document.querySelectorAll(".community-post-link").forEach(function(button) {
      button.addEventListener("click", function() {
        const communityId = this.dataset.communityId;
        if (communityId) {
          window.location.href = "/dashboard/komunitas/detail?id=" + encodeURIComponent(communityId);
        }
      });
    });

    tabBtns.forEach(btn => {
      btn.addEventListener("click", function() {
        const targetTab = this.dataset.tab;

        tabBtns.forEach(b => {
          b.classList.remove("text-[#11773D]", "border-[#11773D]", "active");
          b.classList.add("text-gray-500", "border-transparent");
        });

        this.classList.remove("text-gray-500", "border-transparent");
        this.classList.add("text-[#11773D]", "border-[#11773D]", "active");

        tabContents.forEach(content => {
          if (content.id === `tab-${targetTab}`) {
            content.classList.remove("hidden");
            content.classList.add("flex");
          } else {
            content.classList.add("hidden");
            content.classList.remove("flex");
          }
        });
      });
    });

    function applyCommunitySearchFilter(searchInput, selector, categoryFilter = null, locationFilter = null) {
      const searchValue = (searchInput?.value || "").trim().toLowerCase();
      const selectedCategory = (categoryFilter?.value || "all").toLowerCase();
      const selectedLocation = (locationFilter?.value || "all").toLowerCase();

      document.querySelectorAll(selector).forEach(card => {
        const cardSearch = (card.dataset.search || "").toLowerCase();
        const cardTag = (card.dataset.tag || "").toLowerCase();
        const cardLocation = (card.dataset.location || "").toLowerCase();

        const matchesSearch = !searchValue || cardSearch.includes(searchValue);
        const matchesCategory = selectedCategory === "all" || cardTag === selectedCategory;
        const matchesLocation = selectedLocation === "all" || cardLocation === selectedLocation;

        card.style.display = matchesSearch && matchesCategory && matchesLocation ? "" : "none";
      });
    }

    const berandaSearchInput = document.getElementById("berandaSearchInput");
    const myCommunitySearchInput = document.getElementById("myCommunitySearchInput");
    const discoverSearchInput = document.getElementById("discoverSearchInput");
    const discoverCategoryFilter = document.getElementById("discoverCategoryFilter");
    const discoverLocationFilter = document.getElementById("discoverLocationFilter");

    if (berandaSearchInput) {
      berandaSearchInput.addEventListener("input", () => applyCommunitySearchFilter(berandaSearchInput, ".community-card"));
    }

    if (myCommunitySearchInput) {
      myCommunitySearchInput.addEventListener("input", () => applyCommunitySearchFilter(myCommunitySearchInput, ".community-card"));
    }

    if (discoverSearchInput) {
      const discoverFilterHandler = () => applyCommunitySearchFilter(discoverSearchInput, ".community-card", discoverCategoryFilter, discoverLocationFilter);
      discoverSearchInput.addEventListener("input", discoverFilterHandler);
      discoverCategoryFilter?.addEventListener("change", discoverFilterHandler);
      discoverLocationFilter?.addEventListener("change", discoverFilterHandler);
    }

    const createModal = document.getElementById("createCommunityModal");
    const openCreateBtn = document.getElementById("openCreateCommunityModalBtn");
    const openCreateBtnSecondary = document.getElementById("openCreateCommunityModalBtnSecondary");
    const closeCreateBtn = document.getElementById("closeCreateCommunityModalBtn");
    const cancelCreateBtn = document.getElementById("cancelCreateCommunityBtn");

    const openCreateModal = () => {
      if (createModal) {
        createModal.classList.remove("hidden")
        createModal.classList.add("flex")
      };
    };

    const closeCreateModal = () => {
      if (createModal) {
        createModal.classList.add("hidden");
        createModal.classList.remove("flex");
      }
    };

    if (openCreateBtn) openCreateBtn.addEventListener("click", openCreateModal);
    if (openCreateBtnSecondary) openCreateBtnSecondary.addEventListener("click", openCreateModal);
    if (closeCreateBtn) closeCreateBtn.addEventListener("click", closeCreateModal);
    if (cancelCreateBtn) cancelCreateBtn.addEventListener("click", closeCreateModal);

    createModal?.addEventListener("click", function(event) {
      if (event.target === createModal) closeCreateModal();
    });

    const createForm = document.getElementById("createCommunityForm");
    if (createForm) {
      createForm.addEventListener("submit", async function(event) {
        event.preventDefault();

        const formData = new FormData(this);

        const response = await fetch("/dashboard/komunitas/services/create_community.php", {
          method: "POST",
          body: formData,
          credentials: "same-origin"
        });

        const result = await response.json();

        if (result.success) {
          alert(result.message || "Komunitas berhasil dibuat.");
          window.location.reload();
          return;
        }

        alert(result.message || "Gagal membuat komunitas.");
      });
    }

    document.querySelectorAll(".join-community-btn").forEach(function(button) {
      button.addEventListener("click", async function() {
        const communityId = this.dataset.communityId;
        if (!communityId) {
          alert("Komunitas belum tersedia untuk bergabung.");
          return;
        }

        if (this.dataset.joined === "1") {
          window.location.href = "/dashboard/komunitas/detail?id=" + communityId;
          return;
        }

        const response = await fetch("/dashboard/komunitas/services/join_community.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8",
            "X-Requested-With": "XMLHttpRequest"
          },
          body: new URLSearchParams({
            community_id: communityId
          }).toString(),
          credentials: "same-origin"
        });

        const result = await response.json();
        alert(result.message || "Proses bergabung selesai.");

        if (result.success) {
          window.location.reload();
        }
      });
    });

    document.querySelectorAll(".post-like-btn").forEach(function(button) {
      button.addEventListener("click", async function() {
        const response = await fetch("/dashboard/komunitas/services/toggle_like.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8"
          },
          body: new URLSearchParams({
            post_id: this.dataset.postId
          }).toString(),
          credentials: "same-origin"
        });
        const result = await response.json();
        if (!result.success) {
          alert(result.message || "Gagal menyukai postingan.");
          return;
        }
        this.classList.toggle("text-red-500", result.liked);
        this.classList.toggle("text-[#667085]", !result.liked);
        const likebtn = document.querySelector('#like-count');
        likebtn.textContent = result.like_count;
        this.querySelector("span").textContent = result.like_count;
        console.log(this.querySelector("span"));

      });
    });
  });
</script>

<?php include_once APP_DIR . '/dashboard/layout/layoutclose.php'; ?>