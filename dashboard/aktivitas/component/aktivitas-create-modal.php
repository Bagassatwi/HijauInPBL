<dialog id="createModal" class="m-auto w-[min(90vw,72rem)] max-w-[90vw] rounded-[32px] border-0 bg-transparent p-0 backdrop:bg-black/40">
  <div class="flex h-[90dvh] w-full max-w-6xl flex-col overflow-hidden rounded-[24px] bg-white shadow-2xl sm:rounded-[32px] lg:h-[90vh]">
    <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-4 py-4 sm:px-8 sm:py-6">
      <div>
        <h2 class="text-2xl font-bold text-gray-900">Catat Aktivitas Baru</h2>
        <p class="mt-1 text-gray-500">Tambahkan aktivitas ramah lingkungan yang telah kamu lakukan.</p>
      </div>
      <button id="closeModalBtn" type="button" class="flex h-11 w-11 items-center justify-center rounded-xl border border-gray-200 hover:bg-gray-100">✕</button>
    </div>

    <div class="grid min-h-0 flex-1 grid-cols-1 overflow-hidden sm:grid-cols-12">
      <!-- Left Category Selector -->
      <div class="max-h-36 space-y-3 overflow-x-auto bg-[#F8FBF8] p-4 sm:col-span-4 sm:max-h-none sm:overflow-y-auto sm:p-6">
        <h3 class="mb-5 text-lg font-bold">Pilih Kategori Aktivitas</h3>
        <?php foreach ($categories as $index => $cat): ?>
          <?php
          $defaultImpactTitles = [
            'Kebiasaan' => 'Membawa Tumbler',
            'Penghematan' => 'Hemat Air 20 Liter',
            'Transportasi' => 'Naik Transportasi Umum',
            'Lingkungan' => 'Menanam Pohon',
          ];
          $impactTitle = $defaultImpactTitles[$cat['name']] ?? 'Membawa Tumbler';
          $categoryImpact = estimateActivityImpact((string)$cat['name'], $impactTitle);
          ?>
          <button type="button"
            class="category-option flex w-full items-center gap-4 rounded-2xl p-4 border border-gray-200 transition text-left <?= $index === 0 ? 'border-green-500 bg-green-50 border-2' : '' ?>"
            data-id="<?= htmlspecialchars($cat['id']) ?>"
            data-name="<?= htmlspecialchars($cat['name']) ?>"
            data-point="<?= (int)($cat['point'] ?? 20) ?>"
            data-impact-co2="<?= htmlspecialchars((string)$categoryImpact['co2_saved']) ?>"
            data-impact-water="<?= htmlspecialchars((string)$categoryImpact['water_saved']) ?>"
            data-impact-energy="<?= htmlspecialchars((string)$categoryImpact['energy_saved']) ?>"
            data-desc="<?= htmlspecialchars($cat['description'] ?? '') ?>">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-green-600 text-white font-bold">
              <?= htmlspecialchars($cat['icon']) ?>
            </div>
            <div>
              <h4 class="font-semibold text-gray-900"><?= htmlspecialchars($cat['name']) ?></h4>
              <p class="text-sm text-gray-500">+<?= (int)($cat['point'] ?? 20) ?> XP</p>
            </div>
          </button>
        <?php endforeach; ?>
      </div>

      <!-- Right Form -->
      <form id="activityForm"
        data-impact-estimates="<?= htmlspecialchars(json_encode($impactEstimateByTitle), ENT_QUOTES, 'UTF-8') ?>"
        class="min-h-0 space-y-6 overflow-y-auto p-4 sm:col-span-8 sm:p-8">
        <div>
          <h3 id="selectedCategoryTitle" class="text-2xl font-bold"><?= htmlspecialchars($categories[0]['name'] ?? 'Kategori') ?></h3>
          <p id="selectedCategoryDesc" class="mt-2 leading-7 text-gray-500"><?= htmlspecialchars($categories[0]['description'] ?? '') ?></p>
        </div>

        <input type="hidden" name="category_id" id="categoryIdInput" value="<?= htmlspecialchars($categories[0]['id'] ?? '') ?>" />
        <input type="hidden" name="point" id="pointInput" value="<?= (int)($categories[0]['point'] ?? 20) ?>" />

        <div>
          <label class="mb-2 block text-sm font-semibold text-gray-700">Judul Aktivitas</label>
          <input type="text" name="title" id="titleInput" value="Membawa Tumbler" placeholder="Contoh: Membawa Tumbler" class="h-[56px] w-full rounded-2xl border border-gray-200 px-5 outline-none focus:border-[#11773D]" required />
        </div>

        <div>
          <label class="mb-2 block text-sm font-semibold text-gray-700">Ceritakan Aktivitasmu</label>
          <textarea name="description" rows="4" placeholder="Contoh: Hari ini saya menanam 3 bibit mangga..." class="w-full rounded-2xl border border-gray-200 p-5 outline-none focus:border-[#11773D]" required></textarea>
        </div>

        <div>
          <label class="mb-2 block text-sm font-semibold text-gray-700">
            Upload Bukti Aktivitas (Opsional)
          </label>

          <label id="proofUploadLabel" class="flex h-[180px] cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#D7E8DC] bg-[#F8FBF8] transition hover:border-[#11773D] hover:bg-[#F2FAF4]">
            <svg xmlns="http://www.w3.org/2000/svg" class="mb-4 h-12 w-12 text-[#11773D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5V18a2 2 0 002 2h14a2 2 0 002-2v-1.5M16 8l-4-4m0 0L8 8m4-4v12" />
            </svg>

            <h4 class="font-semibold text-gray-800">Upload Foto</h4>

            <p class="mt-1 text-sm text-gray-500">
              Drag & Drop atau klik untuk memilih gambar
            </p>

            <span class="mt-3 rounded-full bg-green-100 px-4 py-2 text-sm font-medium text-[#11773D]">
              JPG, PNG • Maks 2MB
            </span>

            <input id="proofPhotoInput" name="proof_photo" type="file" accept="image/*" class="hidden" />
          </label>
          <p id="proofFileName" class="mt-2 hidden text-sm font-medium text-[#11773D]"></p>

          <div id="proofPreviewWrapper" class="mt-4 hidden">
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-3 shadow-sm">
              <img loading="lazy" id="proofPreview" alt="Preview bukti aktivitas" class="h-48 w-full rounded-xl object-cover" />
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
          <div>
            <label class="mb-2 block text-sm font-semibold text-gray-700">Tanggal Aktivitas</label>
            <input type="date" name="activity_date" value="<?= date('Y-m-d') ?>" class="h-[56px] w-full rounded-2xl border border-gray-200 px-4 outline-none focus:border-[#11773D]" required />
          </div>
          <div>
            <label class="mb-2 block text-sm font-semibold text-gray-700">Waktu Aktivitas</label>
            <input type="time" name="activity_time" value="<?= date('H:i') ?>" class="h-[56px] w-full rounded-2xl border border-gray-200 px-4 outline-none focus:border-[#11773D]" required />
          </div>
        </div>

        <div>
          <label class="mb-2 block text-sm font-semibold text-gray-700">Lokasi (Opsional)</label>
          <input type="text" name="location" placeholder="Contoh: Kota Malang" class="h-[56px] w-full rounded-2xl border border-gray-200 px-5 outline-none focus:border-[#11773D]" />
        </div>

        <div class="rounded-3xl bg-[#F3FAF5] p-6">
          <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <h4 class="text-lg font-bold text-[#11773D]">Reward & Estimasi Dampak</h4>
              <p class="mt-1 text-sm text-gray-500">Aktivitas terverifikasi menambah XP dan Eco Score sebesar poin kategori. XP menaikkan level.</p>
            </div>
            <div class="text-right">
              <h2 id="pointDisplay" class="text-4xl font-extrabold text-[#11773D]">+<?= (int)($categories[0]['point'] ?? 20) ?></h2>
              <p class="font-medium text-gray-500">XP + Eco Score</p>
            </div>
          </div>
          <p id="impactDisplay" class="mt-4 text-sm font-medium text-gray-600" aria-live="polite"></p>
          <p class="mt-2 text-xs text-gray-500">Nilai dampak adalah estimasi hard-coded per aktivitas, bukan pengukuran langsung.</p>
        </div>

        <div class="flex flex-col-reverse items-stretch justify-end gap-3 pt-2 sm:flex-row sm:items-center sm:gap-4">
          <button id="cancelModalBtn" type="button" class="h-[56px] rounded-2xl border border-gray-200 px-8 font-semibold text-gray-600 hover:bg-gray-100">Batal</button>
          <button type="submit" id="submitBtn" class="flex h-[56px] min-w-0 items-center justify-center rounded-2xl bg-[#11773D] px-8 font-semibold text-white hover:bg-[#0E6634] sm:min-w-[210px]">
            Simpan Aktivitas
          </button>
        </div>
      </form>
    </div>
  </div>
</dialog>

<script>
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
});
</script>
