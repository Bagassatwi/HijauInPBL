<?php
$popularCommunities = fetchPopularCommunities(5);
$posts = fetchCommunityPosts($userId);
?>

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