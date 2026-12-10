<div id="tab-selesai" class="tab-content hidden flex-col h-full gap-6">
  <div>
    <h3 class="mb-1 text-xl font-bold text-[#0B0F1F]">Challenge yang Telah Selesai</h3>
    <p class="mb-6 text-base text-gray-600">Terus konsisten! Setiap langkah kecil membawa perubahan besar.</p>
  </div>

  <div class="flex flex-col flex-1 gap-4">
    <?php foreach ($completedChallenges as $item): ?>
      <div class="group flex flex-col items-stretch justify-between gap-4 rounded-[20px] border border-[#EAECF0] px-4 py-5 transition hover:shadow-sm sm:flex-row sm:items-center sm:px-6">
        <div class="flex min-w-0 flex-1 items-center gap-4 sm:gap-6">
          <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#EEF4EC] sm:h-[82px] sm:w-[82px]">
            <img loading="lazy" src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="w-[70px] h-[70px] object-contain" />
          </div>
          <div>
            <h3 class="break-words text-lg font-semibold text-[#101828] sm:text-[20px]"><?= htmlspecialchars($item['title']) ?></h3>
            <p class="mt-2 text-[15px] text-[#667085]"><?= htmlspecialchars($item['desc']) ?></p>
            <div class="mt-3 flex items-center gap-2 text-[14px] text-[#667085]">
              📅 <?= htmlspecialchars($item['date']) ?>
            </div>
          </div>
        </div>
        <div class="flex flex-row flex-wrap items-center justify-between gap-3 sm:mr-4 sm:flex-col sm:items-end sm:gap-4 lg:mr-8">
          <p class="text-xl font-semibold text-[#11773D] sm:text-[26px]">+<?= htmlspecialchars($item['point']) ?> Poin</p>
          <div class="flex items-center gap-2 rounded-full bg-[#F8FAF8] px-4 py-2">
            <img loading="lazy" src="<?= htmlspecialchars($item['badgeImage']) ?>" alt="" class="w-[22px] h-[22px]" />
            <span class="break-words text-[15px] font-medium text-[#475467] sm:whitespace-nowrap"><?= htmlspecialchars($item['badge']) ?></span>
          </div>
        </div>
        <button class="hidden text-[#98A2B3] sm:block">➔</button>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="relative mt-8 overflow-hidden rounded-[28px] bg-[#F8FBF8] px-4 py-6 sm:px-8 sm:py-7">
    <img loading="lazy" src="/assets/challange/point.webp" alt="" class="absolute right-5 top-0 w-[35px] h-[35px]" />
    <h3 class="mb-6 text-[20px] font-semibold text-[#11773D]">Pencapaian Totalmu</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="flex items-center gap-3 rounded-[20px] bg-white px-4 py-5 sm:gap-5 sm:px-7 sm:py-7">
        <img loading="lazy" src="/assets/challange/point.webp" alt="" class="w-[52px] h-[52px]" />
        <div>
          <h4 class="text-[38px] font-semibold leading-none text-[#101828]"><?= number_format($completedChallengeTotalPoints, 0, ',', '.') ?></h4>
          <p class="mt-3 text-[16px] leading-7 text-[#475467]">Total Poin<br />Diperoleh</p>
        </div>
      </div>

      <div class="flex items-center gap-3 rounded-[20px] bg-white px-4 py-5 sm:gap-5 sm:px-7 sm:py-7">
        <img loading="lazy" src="/assets/challange/t.webp" alt="" class="w-[52px] h-[52px]" />
        <div>
          <h4 class="text-[38px] font-semibold leading-none text-[#101828]"><?= htmlspecialchars((string) $completedChallengeCount) ?></h4>
          <p class="mt-3 text-[16px] leading-7 text-[#475467]">Challenge<br />Selesai</p>
        </div>
      </div>

      <div class="flex items-center gap-3 rounded-[20px] bg-white px-4 py-5 sm:gap-5 sm:px-7 sm:py-7">
        <img loading="lazy" src="/assets/challange/g.webp" alt="" class="w-[52px] h-[52px]" />
        <div>
          <h4 class="text-[38px] font-semibold leading-none text-[#101828]"><?= htmlspecialchars((string) $userBadgeCount) ?></h4>
          <p class="mt-3 text-[16px] leading-7 text-[#475467]">Badge<br />Diperoleh</p>
        </div>
      </div>

      <div class="flex items-center gap-3 rounded-[20px] bg-white px-4 py-5 sm:gap-5 sm:px-7 sm:py-7">
        <div class="flex h-[52px] w-[52px] items-center justify-center text-3xl">📅</div>
        <div>
          <h4 class="text-[38px] font-semibold leading-none text-[#101828]"><?= htmlspecialchars((string) count($activeChallenges)) ?></h4>
          <p class="mt-3 text-[16px] leading-7 text-[#475467]">Challenge<br />Aktif</p>
        </div>
      </div>
    </div>
  </div>
</div>