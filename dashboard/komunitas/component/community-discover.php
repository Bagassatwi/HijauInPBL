<?php
$categories = [
  ['image' => '/assets/dashboard-komunitas/leaf.webp', 'title' => 'Lingkungan', 'count' => '1.245 komunitas'],
  ['image' => '/assets/dashboard-komunitas/sampah2.webp', 'title' => 'Sampah & Daur Ulang', 'count' => '987 komunitas'],
  ['image' => '/assets/dashboard-komunitas/energi.webp', 'title' => 'Energi & Iklim', 'count' => '876 komunitas'],
  ['image' => '/assets/dashboard-komunitas/edukasi.webp', 'title' => 'Edukasi', 'count' => '654 komunitas'],
  ['image' => '/assets/dashboard-komunitas/gayahidup.webp', 'title' => 'Gaya Hidup Hijau', 'count' => '1.032 komunitas']
];
$discoverCommunities = fetchDiscoverCommunities();
?>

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