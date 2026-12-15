<?php
$allMyCommunities = fetchJoinedCommunitiesByUser($userId);
$myCommunitiesOwned = fetchOwnedCommunitiesByUser($userId);
$ownedCommunityIds = array_fill_keys(array_map(fn($item) => (string) ($item['id'] ?? ''), $myCommunitiesOwned), true);
$myCommunitiesJoined = array_values(array_filter($allMyCommunities, function ($item) use ($ownedCommunityIds, $userId) {
  $isOwned = isset($ownedCommunityIds[(string) ($item['id'] ?? '')]);
  $isOwnerByField = (string) ($item['owner_id'] ?? '') === (string) $userId;
  $isOwnerByRole = ($item['role'] ?? '') === 'owner';
  return !$isOwned && !$isOwnerByField && !$isOwnerByRole;
}));
?>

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

