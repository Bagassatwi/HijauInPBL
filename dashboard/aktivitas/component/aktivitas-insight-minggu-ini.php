<div class="rounded-[24px] bg-white p-4 shadow-sm sm:p-7">
  <div class="mb-7 flex flex-wrap items-center justify-between gap-3">
    <h3 class="text-xl font-semibold text-[#101828] sm:text-[22px]">Estimasi Dampak Minggu Ini</h3>
    <button class="text-[16px] font-semibold text-[#11773D]">Lihat Detail</button>
  </div>

  <div class="mb-8 flex items-center justify-between gap-3 sm:gap-6">
    <div class="min-w-0 flex-1">
      <p class="text-[18px] font-semibold leading-8 text-[#344054]">Kamu telah menghemat</p>
      <h2 class="mt-2 text-3xl font-bold leading-tight text-[#11773D] sm:text-[42px] sm:leading-none">
        <?= number_format((float)($weeklyInsight['co2_saved'] ?? 0), 1, ',', '.') ?> kg CO₂
      </h2>
      <p class="mt-5 text-[15px] leading-8 text-[#667085]">
        Pertahankan konsistensimu<br />untuk bumi yang lebih baik.
      </p>
    </div>
    <img loading="lazy" src="/assets/aktivitas/bumi.webp" alt="Earth" class="h-20 w-20 shrink-0 object-contain sm:h-[135px] sm:w-[135px]" />
  </div>

  <div class="rounded-[20px] bg-[#F7FBF8] px-3 py-5 sm:px-5 sm:py-6">
    <div class="grid grid-cols-2 gap-4">
      <div class="flex flex-col items-center">
        <p class="text-[14px] font-medium text-[#667085]">CO₂ Dihindari</p>
        <p class="mt-1 text-[18px] font-bold text-[#11773D]">
          <?= number_format((float)($weeklyInsight['co2_saved'] ?? 0), 1, ',', '.') ?> kg
        </p>
      </div>
      <div class="flex flex-col items-center">
        <p class="text-[14px] font-medium text-[#667085]">Air Dihemat</p>
        <p class="mt-1 text-[18px] font-bold text-[#11773D]">
          <?= number_format((float)($weeklyInsight['water_saved'] ?? 0), 0, ',', '.') ?> L
        </p>
      </div>
      <div class="flex flex-col items-center">
        <p class="text-[14px] font-medium text-[#667085]">Energi Dihemat</p>
        <p class="mt-1 text-[18px] font-bold text-[#11773D]">
          <?= number_format((float)($weeklyInsight['energy_saved'] ?? 0), 0, ',', '.') ?> kWh
        </p>
      </div>
      <div class="flex flex-col items-center">
        <p class="text-[14px] font-medium text-[#667085]">Pohon Ditanam</p>
        <p class="mt-1 text-[18px] font-bold text-[#11773D]">
          <?= (int)($weeklyInsight['trees_planted'] ?? 0) ?> Pohon
        </p>
      </div>
    </div>
  </div>
</div>