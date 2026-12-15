<div class="rounded-3xl flex flex-col flex-1 p-6 bg-white shadow-sm">
  <div class="lg:flex-row lg:items-center flex flex-col items-start justify-between gap-4 mb-6">
    <h3 class="text-xl font-bold text-[#0B0F1F]">Riwayat Aktivitas</h3>
    <div class="lg:w-auto flex items-center w-full gap-3">
      <button id="categoryFilterBtn" type="button" class="lg:flex-none rounded-xl flex items-center justify-between flex-1 gap-2 px-4 py-2 text-base font-semibold text-gray-700 bg-white border border-gray-200 hover:border-[#11773D] hover:bg-[#F2FAF4]">
        <span class="flex items-center gap-2">🔍 <span id="selectedCategoryLabel">Semua Kategori</span></span>
        <span>▼</span>
      </button>
      <div class="relative flex-1 lg:flex-none">
        <button id="dateFilterBtn" type="button" class="lg:flex-none rounded-xl flex items-center justify-between w-full gap-2 px-4 py-2 text-base font-semibold text-gray-700 bg-white border border-gray-200 hover:border-[#11773D] hover:bg-[#F2FAF4]">
          <span class="flex items-center gap-2">📅 <span id="selectedDateLabel">Semua Tanggal</span></span>
          <span>▼</span>
        </button>
        <input id="dateFilterInput" type="date" class="pointer-events-none absolute inset-0 h-full w-full opacity-0" />
      </div>
    </div>
  </div>

  <div class="flex items-center gap-6 mb-6 overflow-x-auto border-b border-gray-100">
    <button class="tab-btn active pb-3 text-base font-bold border-b-2 text-[#11773D] border-[#11773D]" data-tab="semua">Semua</button>
    <button class="tab-btn pb-3 text-base font-bold border-b-2 text-gray-500 border-transparent" data-tab="hari">Hari Ini</button>
    <button class="tab-btn pb-3 text-base font-bold border-b-2 text-gray-500 border-transparent" data-tab="minggu">Minggu Ini</button>
    <button class="tab-btn pb-3 text-base font-bold border-b-2 text-gray-500 border-transparent" data-tab="bulan">Bulan Ini</button>
  </div>

  <div class="space-y-8">
    <?php if (empty($groupedActivities)): ?>
      <div class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-gray-200 py-20">
        <div class="flex h-20 w-20 items-center justify-center rounded-full bg-[#EEF8F0]">
          🍃
        </div>
        <h3 class="mt-6 text-xl font-bold">Belum Ada Aktivitas</h3>
        <p class="mt-3 max-w-md text-center text-[#667085] leading-7">
          Belum ada aktivitas yang tercatat. Yuk mulai aksi hijau pertamamu!
        </p>
      </div>
    <?php else: ?>
      <?php foreach ($groupedActivities as $dateStr => $list): ?>
        <?php $totalPoint = array_sum(array_column($list, 'point')); ?>
        <div class="activity-group" data-date="<?= date('Y-m-d', strtotime($dateStr)) ?>">
          <div class="flex justify-between mb-4">
            <span class="font-bold text-gray-700"><?= htmlspecialchars($dateStr) ?></span>
            <span class="flex items-center gap-1 font-bold">
              Total: <?= $totalPoint ?> XP 🍃
            </span>
          </div>

          <div class="space-y-4">
            <?php foreach ($list as $act): ?>
              <?php
              $catName = $act['category_name'] ?? 'Kebiasaan';
              $badge = $badgeColorMap[$catName] ?? ['bg' => 'bg-[#EEF8F0]', 'text' => 'text-[#11773D]'];
              $imgSrc = $activityImageMap[$act['title']] ?? '/assets/tumbler.webp';
              $activityJson = json_encode($act, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
              ?>
              <button
                type="button"
                class="activity-item w-full rounded-2xl border border-gray-100 p-3 text-left transition-shadow hover:shadow-md sm:p-4"
                data-activity='<?= htmlspecialchars($activityJson, ENT_QUOTES, 'UTF-8') ?>'
                data-category="<?= htmlspecialchars($catName) ?>"
                data-date="<?= date('Y-m-d', strtotime($act['activity_date'])) ?>">
                <div class="flex w-full items-center justify-between gap-3 py-2">
                  <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full <?= $badge['bg'] ?> sm:h-14 sm:w-14">
                      <img loading="lazy" src="<?= htmlspecialchars($imgSrc) ?>" alt="" class="w-7 h-7 object-contain" />
                    </div>
                    <div class="flex min-w-0 flex-col gap-2 md:flex-row md:items-center md:gap-3">
                      <div>
                        <h4 class="break-words text-base font-semibold text-[#344054] sm:text-[18px]"><?= htmlspecialchars($act['title']) ?></h4>
                        <p class="mt-1 text-[15px] font-medium text-[#667085]">
                          <?= date('H:i', strtotime($act['activity_date'])) ?> WIB
                        </p>
                      </div>
                      <span class="rounded-full px-3 py-1 text-[13px] font-semibold <?= $badge['bg'] ?> <?= $badge['text'] ?>">
                        <?= htmlspecialchars($catName) ?>
                      </span>
                    </div>
                  </div>

                  <div class="flex shrink-0 items-center gap-3 sm:gap-8">
                    <div class="text-right">
                      <p class="text-[20px] font-semibold text-[#11773D]">+<?= (int)$act['point'] ?></p>
                      <p class="text-[14px] font-medium text-[#667085]">XP</p>
                    </div>
                    <span class="text-[#98A2B3]">➔</span>
                  </div>
                </div>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <div id="activityFilterEmpty" class="hidden flex-col items-center justify-center rounded-3xl border border-dashed border-gray-200 py-16">
      <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#EEF8F0] text-2xl">🍃</div>
      <h3 class="mt-5 text-xl font-bold text-[#101828]">Belum Ada Aktivitas di Filter Ini</h3>
      <p class="mt-2 text-center text-[#667085]">Coba pilih filter lain untuk melihat riwayat aktivitasmu.</p>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const activityTabs = document.querySelectorAll(".tab-btn[data-tab]");
    const activityGroups = document.querySelectorAll(".activity-group");
    const activityFilterEmpty = document.getElementById("activityFilterEmpty");
    const categoryFilterButton = document.getElementById("categoryFilterBtn");
    const categoryFilterText = document.getElementById("selectedCategoryLabel");
    const dateFilterButton = document.getElementById("dateFilterBtn");
    const dateFilterText = document.getElementById("selectedDateLabel");
    const dateFilterInput = document.getElementById("dateFilterInput");
    const categoryFilterModal = document.getElementById("categoryFilterModal");
    const activityDetailModal = document.getElementById("activityDetailModal");

    document.querySelectorAll("[data-close-dialog]").forEach(button => {
      button.addEventListener("click", function() {
        this.closest("dialog")?.close();
      });
    });

    let activeTab = "semua";
    let selectedCategory = "semua";
    let selectedDate = "";

    function matchesTabFilter(dateValue, filterType) {
      if (!dateValue || filterType === "semua") {
        return filterType === "semua";
      }

      const groupDate = new Date(dateValue + "T00:00:00");
      const today = new Date();
      today.setHours(0, 0, 0, 0);

      if (filterType === "hari") {
        return groupDate.getTime() === today.getTime();
      }

      if (filterType === "minggu") {
        const weekAgo = new Date(today);
        weekAgo.setDate(today.getDate() - 6);
        return groupDate >= weekAgo && groupDate <= today;
      }

      if (filterType === "bulan") {
        const monthStart = new Date(today.getFullYear(), today.getMonth(), 1);
        const monthEnd = new Date(today.getFullYear(), today.getMonth() + 1, 0);
        return groupDate >= monthStart && groupDate <= monthEnd;
      }

      return true;
    }

    function matchesCategoryFilter(categoryValue, filterValue) {
      if (!filterValue || filterValue === "semua") {
        return true;
      }

      return (categoryValue || "").toLowerCase() === filterValue.toLowerCase();
    }

    function matchesDateFilter(dateValue, filterValue) {
      if (!filterValue) {
        return true;
      }

      return dateValue === filterValue;
    }

    function formatDateLabel(value) {
      if (!value) {
        return "Semua Tanggal";
      }

      const parsed = new Date(value + "T00:00:00");
      if (Number.isNaN(parsed.getTime())) {
        return "Semua Tanggal";
      }

      return parsed.toLocaleDateString("id-ID", {
        day: "2-digit",
        month: "short",
        year: "numeric"
      });
    }

    function applyActivityFilters() {
      let visibleCount = 0;

      activityGroups.forEach(group => {
        let groupVisibleCount = 0;

        group.querySelectorAll(".activity-item").forEach(item => {
          const matches = matchesTabFilter(item.dataset.date, activeTab) &&
            matchesCategoryFilter(item.dataset.category, selectedCategory) &&
            matchesDateFilter(item.dataset.date, selectedDate);

          item.style.display = matches ? "" : "none";
          if (matches) groupVisibleCount++;
        });

        group.style.display = groupVisibleCount > 0 ? "" : "none";
        visibleCount += groupVisibleCount;
      });

      if (categoryFilterText) {
        categoryFilterText.textContent = selectedCategory === "semua" ? "Semua Kategori" : selectedCategory;
      }

      if (dateFilterText) {
        dateFilterText.textContent = formatDateLabel(selectedDate);
      }

      if (activityFilterEmpty) {
        activityFilterEmpty.classList.toggle("hidden", visibleCount > 0);
        activityFilterEmpty.classList.toggle("flex", visibleCount === 0);
      }
    }

    activityTabs.forEach(tab => {
      tab.addEventListener("click", function() {
        const selectedTab = this.dataset.tab;
        activeTab = selectedTab;

        activityTabs.forEach(btn => {
          btn.classList.remove("active", "border-[#11773D]", "text-[#11773D]");
          btn.classList.add("border-transparent", "text-gray-500");
        });

        this.classList.add("active", "border-[#11773D]", "text-[#11773D]");
        this.classList.remove("border-transparent", "text-gray-500");

        applyActivityFilters();
      });
    });

    if (categoryFilterButton) {
      categoryFilterButton.addEventListener("click", function() {
        if (categoryFilterModal && typeof categoryFilterModal.showModal === "function") {
          categoryFilterModal.showModal();
        }
      });
    }

    if (dateFilterButton && dateFilterInput) {
      dateFilterButton.addEventListener("click", function() {
        dateFilterInput.showPicker ? dateFilterInput.showPicker() : dateFilterInput.click();
      });

      dateFilterInput.addEventListener("change", function() {
        selectedDate = this.value;
        applyActivityFilters();
      });
    }

    document.querySelectorAll(".category-filter-option").forEach(button => {
      button.addEventListener("click", function() {
        selectedCategory = this.dataset.category || "semua";
        if (categoryFilterModal && typeof categoryFilterModal.close === "function") {
          categoryFilterModal.close();
        }
        applyActivityFilters();
      });
    });

    document.querySelectorAll(".activity-item").forEach(item => {
      item.addEventListener("click", function() {
        const activity = JSON.parse(this.dataset.activity || "{}");

        const detailTitle = document.getElementById("activityDetailTitle");
        const detailCategory = document.getElementById("activityDetailCategory");
        const detailDate = document.getElementById("activityDetailDate");
        const detailTime = document.getElementById("activityDetailTime");
        const detailPoint = document.getElementById("activityDetailPoint");
        const detailDescription = document.getElementById("activityDetailDescription");
        const detailLocation = document.getElementById("activityDetailLocation");
        const detailMeta = document.getElementById("activityDetailMeta");
        const detailImpact = document.getElementById("activityDetailImpact");
        const detailProofWrapper = document.getElementById("activityDetailProofWrapper");
        const detailProof = document.getElementById("activityDetailProof");
        const detailProofPlaceholder = document.getElementById("activityDetailProofPlaceholder");

        detailTitle.textContent = activity.title || "Aktivitas";
        detailCategory.textContent = activity.category_name || activity.category?.name || "Umum";
        detailPoint.textContent = "+" + (activity.point || 0) + " XP";
        detailImpact.textContent = [
          activity.co2_saved ? `${activity.co2_saved} kg CO₂` : null,
          activity.water_saved ? `${activity.water_saved} L air` : null,
          activity.energy_saved ? `${activity.energy_saved} kWh` : null
        ].filter(Boolean).join(" • ") || "Tidak ada dampak tercatat.";
        detailDescription.textContent = activity.description || "Tidak ada deskripsi tambahan untuk aktivitas ini.";
        detailLocation.textContent = activity.location || "Lokasi tidak dicatat";

        if (activity.activity_date) {
          const dateObj = new Date(activity.activity_date);
          detailDate.textContent = dateObj.toLocaleDateString("id-ID", {
            day: "2-digit",
            month: "short",
            year: "numeric"
          });
          detailTime.textContent = dateObj.toLocaleTimeString("id-ID", {
            hour: "2-digit",
            minute: "2-digit"
          }) + " WIB";
        } else {
          detailDate.textContent = "-";
          detailTime.textContent = "-";
        }

        detailMeta.textContent = "Status: " + (activity.status || "verified") + " • Verifikasi: " + (activity.verification_type || "manual");

        if (activity.photo_url || activity.image_url) {
          detailProof.src = activity.photo_url || activity.image_url;
          detailProof.classList.remove("hidden");
          detailProofPlaceholder.classList.add("hidden");
          detailProofWrapper.classList.remove("hidden", "flex");
          detailProofWrapper.classList.add("block");
        } else {
          detailProof.removeAttribute("src");
          detailProof.classList.add("hidden");
          detailProofPlaceholder.classList.remove("hidden");
          detailProofWrapper.classList.remove("hidden", "block");
          detailProofWrapper.classList.add("flex");
        }

        if (activityDetailModal && typeof activityDetailModal.showModal === "function") {
          activityDetailModal.showModal();
        }
      });
    });

    applyActivityFilters();
});
</script>
