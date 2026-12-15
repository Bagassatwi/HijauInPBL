<div id="createCommunityModal" class="fixed inset-0 z-999 hidden items-center justify-center bg-black/40 p-6 backdrop-blur-sm">
  <div class="max-h-[90dvh] w-full max-w-2xl overflow-y-auto rounded-[28px] bg-white p-5 shadow-2xl sm:p-8">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-900">Buat Komunitas Baru</h2>
        <p class="mt-1 text-sm text-gray-500">Mulai komunitas hijau yang siap membawa dampak positif.</p>
      </div>
      <button id="closeCreateCommunityModalBtn" type="button" class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-xl text-gray-600 hover:bg-gray-100">×</button>
    </div>

    <form id="createCommunityForm" enctype="multipart/form-data" class="space-y-5">
      <div>
        <label class="mb-2 block text-sm font-semibold text-gray-700">Nama Komunitas</label>
        <input name="name" type="text" required class="h-12 w-full rounded-xl border border-gray-200 px-4 outline-none focus:border-[#11773D]" placeholder="Contoh: Hijau Kota Baru" />
      </div>

      <div>
        <label class="mb-2 block text-sm font-semibold text-gray-700">Deskripsi</label>
        <textarea name="description" rows="3" class="w-full rounded-xl border border-gray-200 px-4 py-3 outline-none focus:border-[#11773D]" placeholder="Jelaskan visi komunitasmu"></textarea>
      </div>

      <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
          <label class="mb-2 block text-sm font-semibold text-gray-700">Kota</label>
          <input name="city" type="text" class="h-12 w-full rounded-xl border border-gray-200 px-4 outline-none focus:border-[#11773D]" placeholder="Contoh: Malang" />
        </div>

        <div>
          <label for="community-image" class="mb-2 block text-sm font-semibold text-gray-700">Gambar Komunitas</label>
          <input id="community-image" name="image" type="file" accept="image/*" data-image-preview data-image-preview-alt="Preview gambar komunitas" class="h-12 w-full rounded-xl border border-gray-200 px-4 outline-none focus:border-[#11773D]" />
        </div>
      </div>

      <div>
        <label class="mb-2 block text-sm font-semibold text-gray-700">Tag (opsional)</label>
        <input name="tags" type="text" class="h-12 w-full rounded-xl border border-gray-200 px-4 outline-none focus:border-[#11773D]" placeholder="Lingkungan, Daur Ulang, Kota" />
      </div>

      <div class="flex items-center justify-end gap-3 pt-2">
        <button id="cancelCreateCommunityBtn" type="button" class="rounded-xl border border-gray-200 px-5 py-3 font-semibold text-gray-600 hover:bg-gray-100">Batal</button>
        <button type="submit" class="rounded-xl bg-[#11773D] px-6 py-3 font-semibold text-white hover:bg-[#0E6634]">Simpan Komunitas</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const createModal = document.getElementById("createCommunityModal");
    const openCreateBtn = document.getElementById("openCreateCommunityModalBtn");
    const openCreateBtnSecondary = document.getElementById("openCreateCommunityModalBtnSecondary");
    const closeCreateBtn = document.getElementById("closeCreateCommunityModalBtn");
    const cancelCreateBtn = document.getElementById("cancelCreateCommunityBtn");

    const openCreateModal = () => {
      if (createModal) {
        createModal.classList.remove("hidden")
        createModal.classList.add("flex")
      };
    };

    const closeCreateModal = () => {
      if (createModal) {
        createModal.classList.add("hidden");
        createModal.classList.remove("flex");
      }
    };

    if (openCreateBtn) openCreateBtn.addEventListener("click", openCreateModal);
    if (openCreateBtnSecondary) openCreateBtnSecondary.addEventListener("click", openCreateModal);
    if (closeCreateBtn) closeCreateBtn.addEventListener("click", closeCreateModal);
    if (cancelCreateBtn) cancelCreateBtn.addEventListener("click", closeCreateModal);

    createModal?.addEventListener("click", function(event) {
      if (event.target === createModal) closeCreateModal();
    });

    const createForm = document.getElementById("createCommunityForm");
    if (createForm) {
      createForm.addEventListener("submit", async function(event) {
        event.preventDefault();

        const formData = new FormData(this);

        const response = await fetch("/dashboard/komunitas/services/create_community.php", {
          method: "POST",
          body: formData,
          credentials: "same-origin"
        });

        const result = await response.json();

        if (result.success) {
          alert(result.message || "Komunitas berhasil dibuat.");
          window.location.reload();
          return;
        }

        alert(result.message || "Gagal membuat komunitas.");
      });
    }
  });
</script>