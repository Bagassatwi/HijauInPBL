<div class="rounded-[24px] border border-[#EAECF0] bg-white p-4 shadow-sm sm:p-7">
  <h3 class="mb-10 text-[22px] font-semibold text-[#101828]">Ringkasan Challenge</h3>
  <div class="flex flex-col items-stretch gap-4 sm:flex-row sm:items-center">
    <div class="flex-1">
      <p class="mb-4 text-[16px] font-medium text-[#667085]">Total Poin</p>
      <div class="flex items-center gap-2">
        <span class="text-2xl font-semibold leading-none text-[#11773D] sm:text-[54px]"><?= number_format($completedChallengeTotalPoints, 0, ',', '.') ?></span>
        <img loading="lazy" src="/assets/challange/point.webp" alt="Leaf" class="w-[26px] h-[26px] object-contain" />
      </div>
    </div>

    <div class="hidden h-20 w-px bg-[#EAECF0] sm:block"></div>

    <div class="flex-1">
      <p class="mb-4 text-[16px] font-medium text-[#667085]">Challenge Selesai</p>
      <div class="flex items-center gap-3">
        <span class="text-3xl font-semibold leading-none text-[#11773D] sm:text-[54px]"><?= htmlspecialchars((string) $completedChallengeCount) ?></span>
        <img loading="lazy" src="/assets/challange/t.webp" alt="Trophy" class="w-[28px] h-[28px] object-contain" />
      </div>
    </div>
  </div>
</div>