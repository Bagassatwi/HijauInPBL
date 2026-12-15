document.addEventListener("DOMContentLoaded", function() {
    const modal = document.getElementById("createModal");
    const openBtn = document.getElementById("openModalBtn");
    const closeBtn = document.getElementById("closeModalBtn");
    const cancelBtn = document.getElementById("cancelModalBtn");
    const form = document.getElementById("activityForm");
    const impactEstimates = JSON.parse(form?.dataset.impactEstimates || "{}");
    const submitBtn = document.getElementById("submitBtn");
    const proofInput = document.getElementById("proofPhotoInput");
    const proofFileName = document.getElementById("proofFileName");
    const proofUploadLabel = document.getElementById("proofUploadLabel");
    const proofPreviewWrapper = document.getElementById("proofPreviewWrapper");
    const proofPreview = document.getElementById("proofPreview");
    let currentProofUrl = null;

    const defaultTitles = {
      'Kebiasaan': 'Membawa Tumbler',
      'Penghematan': 'Hemat Air 20 Liter',
      'Transportasi': 'Naik Transportasi Umum',
      'Lingkungan': 'Menanam Pohon'
    };

    function updateImpactDisplay() {
      const selectedTitle = document.getElementById("titleInput")?.value.trim();
      const selectedCategory = document.querySelector(".category-option.border-green-500");
      const normalizedTitle = (selectedTitle || "").toLowerCase();
      const titleEstimate = normalizedTitle ? Object.keys(impactEstimates).find(title => {
        const key = title.toLowerCase();
        return normalizedTitle.includes(key) || key.includes(normalizedTitle);
      }) : null;
      let impact = titleEstimate ? impactEstimates[titleEstimate] : null;

      if (!impact && (normalizedTitle.includes("lampu") || normalizedTitle.includes("listrik"))) {
        impact = impactEstimates["Matikan Lampu 1 Jam"];
      } else if (!impact && normalizedTitle.includes("air")) {
        impact = impactEstimates["Hemat Air 20 Liter"];
      } else if (!impact && normalizedTitle.includes("transport")) {
        impact = impactEstimates["Naik Transportasi Umum"];
      } else if (!impact && normalizedTitle.includes("tumbler")) {
        impact = impactEstimates["Membawa Tumbler"];
      } else if (!impact && (normalizedTitle.includes("pohon") || normalizedTitle.includes("tanam"))) {
        impact = impactEstimates["Menanam Pohon"];
      } else if (!impact && (normalizedTitle.includes("sampah") || normalizedTitle.includes("pilah"))) {
        impact = impactEstimates["Pilah Sampah"];
      }

      if (!impact && selectedCategory) {
        impact = {
          co2_saved: Number(selectedCategory.dataset.impactCo2 || 0),
          water_saved: Number(selectedCategory.dataset.impactWater || 0),
          energy_saved: Number(selectedCategory.dataset.impactEnergy || 0),
        };
      }
      impact = impact || {
        co2_saved: 0,
        water_saved: 0,
        energy_saved: 0
      };
      const parts = [];

      if (impact.co2_saved) parts.push(`${impact.co2_saved} kg CO₂`);
      if (impact.water_saved) parts.push(`${impact.water_saved} L air`);
      if (impact.energy_saved) parts.push(`${impact.energy_saved} kWh`);

      const display = document.getElementById("impactDisplay");
      if (display) {
        display.textContent = parts.length ? `Estimasi: ${parts.join(" • ")}` : "Tidak ada estimasi dampak untuk judul ini.";
      }
    }

    document.getElementById("titleInput")?.addEventListener("input", updateImpactDisplay);
    updateImpactDisplay();

    if (proofInput) {
      proofInput.addEventListener("change", function() {
        const file = this.files && this.files[0];

        if (file) {
          if (currentProofUrl) {
            URL.revokeObjectURL(currentProofUrl);
          }

          currentProofUrl = URL.createObjectURL(file);
          proofPreview.src = currentProofUrl;
          proofPreviewWrapper.classList.remove("hidden");
          proofFileName.textContent = file.name;
          proofFileName.classList.remove("hidden");
          proofUploadLabel.classList.add("border-[#11773D]", "bg-[#F2FAF4]");
        } else {
          if (currentProofUrl) {
            URL.revokeObjectURL(currentProofUrl);
            currentProofUrl = null;
          }

          proofPreview.removeAttribute("src");
          proofPreviewWrapper.classList.add("hidden");
          proofFileName.textContent = "";
          proofFileName.classList.add("hidden");
          proofUploadLabel.classList.remove("border-[#11773D]", "bg-[#F2FAF4]");
        }
      });
    }

    if (openBtn) {
      openBtn.addEventListener("click", () => {
        if (modal && typeof modal.showModal === "function") {
          modal.showModal();
        }
      });
    }

    if (closeBtn) closeBtn.addEventListener("click", () => {
      if (modal && typeof modal.close === "function") {
        modal.close();
      }
    });

    if (cancelBtn) cancelBtn.addEventListener("click", () => {
      if (modal && typeof modal.close === "function") {
        modal.close();
      }
    });

    document.querySelectorAll("[data-close-dialog]").forEach(button => {
      button.addEventListener("click", function() {
        this.closest("dialog")?.close();
      });
    });

    document.querySelectorAll(".category-option").forEach(btn => {
      btn.addEventListener("click", function() {
        document.querySelectorAll(".category-option").forEach(b => b.classList.remove("border-green-500", "bg-green-50", "border-2"));
        this.classList.add("border-green-500", "bg-green-50", "border-2");

        const catId = this.dataset.id;
        const catName = this.dataset.name;
        const catPoint = this.dataset.point;
        const catDesc = this.dataset.desc;

        document.getElementById("selectedCategoryTitle").textContent = catName;
        document.getElementById("selectedCategoryDesc").textContent = catDesc;
        document.getElementById("categoryIdInput").value = catId;
        document.getElementById("pointInput").value = catPoint;
        document.getElementById("pointDisplay").textContent = "+" + catPoint;
        document.getElementById("titleInput").value = defaultTitles[catName] || "";
        updateImpactDisplay();
      });
    });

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

    if (form) {
      form.addEventListener("submit", async function(e) {
        e.preventDefault();
        submitBtn.disabled = true;
        submitBtn.textContent = "Menyimpan...";

        const pointValue = Number(document.getElementById("pointInput")?.value || 0);
        const proofFile = proofInput && proofInput.files ? proofInput.files[0] : null;

        if (proofFile && proofFile.size > 2 * 1024 * 1024) {
          alert("Ukuran foto bukti maksimal 2MB.");
          submitBtn.disabled = false;
          submitBtn.textContent = "Simpan Aktivitas";
          return;
        }

        const formData = new FormData(this);
        formData.set("point", String(pointValue));

        try {
          const res = await fetch("/dashboard/aktivitas/services/create_activity.php", {
            method: "POST",
            body: formData,
          });

          const data = await res.json();

          if (data.status === "success") {
            alert("Aktivitas berhasil ditambahkan");
            window.location.reload();
          } else {
            alert(data.message || "Gagal menyimpan aktivitas.");
          }
        } catch (err) {
          console.error(err);
          alert("Terjadi kesalahan sistem.");
        } finally {
          submitBtn.disabled = false;
          submitBtn.textContent = "Simpan Aktivitas";
        }
      });
    }

    applyActivityFilters();
  });
