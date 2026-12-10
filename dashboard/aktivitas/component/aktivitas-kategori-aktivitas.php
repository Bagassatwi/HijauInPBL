<div class="rounded-[24px] bg-white p-4 shadow-sm sm:p-7">
  <div class="mb-8 flex items-center justify-between gap-3">
    <h3 class="text-xl font-semibold text-[#101828] sm:text-[22px]">Kategori Aktivitas</h3>
    <button type="button" class="text-[17px] font-semibold text-[#11773D]" data-open-category-modal="true">Lihat Semua</button>
  </div>

  <div class="space-y-7">
    <?php foreach ($categoryStats as $catName => $stat): ?>
      <?php
      $count = $stat['count'];
      $percentage = $totalCategoryActions > 0 ? round(($count / $totalCategoryActions) * 100) : 0;
      ?>
      <div class="flex items-center gap-2 sm:gap-5">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#EEF8F0] sm:h-14 sm:w-14">
          <span><?= htmlspecialchars($stat['icon']) ?></span>
        </div>

        <div class="w-24 shrink-0 sm:w-[160px]">
          <p class="break-words text-sm font-semibold text-[#344054] sm:text-[18px]"><?= htmlspecialchars($catName) ?></p>
        </div>

        <div class="flex-1">
          <div class="h-[12px] overflow-hidden rounded-full bg-[#E4ECE5]">
            <div class="h-full rounded-full bg-[#11773D]" style="width: <?= $percentage ?>%;"></div>
          </div>
        </div>

        <span class="w-14 shrink-0 text-right text-xs font-semibold text-[#667085] sm:w-[70px] sm:text-[18px]">
          <?= $count ?> aksi
        </span>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const openCategoryModalButtons = document.querySelectorAll("[data-open-category-modal]");
    const categoryFilterModal = document.getElementById("categoryFilterModal");

    openCategoryModalButtons.forEach((button) => {
      button.addEventListener("click", function() {
        if (categoryFilterModal) {
          categoryFilterModal.classList.remove("hidden");
          categoryFilterModal.classList.add("flex");
        }
      });
    });
  });
</script>