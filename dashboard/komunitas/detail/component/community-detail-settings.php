<!-- Pengaturan Tab (Owner Only) -->
<?php if ($isCommunityOwner) : ?>
  <div data-detail-tab-content="settings" class="detail-tab-content hidden">
    <form id="communitySettingsForm" enctype="multipart/form-data"
      class="rounded-2xl p-5 border border-gray-100 flex flex-col gap-4">
      <input type="hidden" name="community_id" value="<?= htmlspecialchars((string) $community['id']) ?>" />
      <div>
        <label class="mb-2 block text-sm font-semibold">Nama Komunitas</label>
        <input name="name" required
          value="<?= htmlspecialchars($community['name'] ?? '') ?>"
          class="h-12 w-full rounded-xl border border-gray-200 px-4" />
      </div>
      <div>
        <label class="mb-2 block text-sm font-semibold">Deskripsi</label>
        <textarea name="description" rows="4"
          class="w-full rounded-xl border border-gray-200 p-4">
          <?= htmlspecialchars($community['description'] ?? '') ?>
        </textarea>
      </div>
      <div class="grid md:grid-cols-2 gap-4">
        <div>
          <label class="mb-2 block text-sm font-semibold">Kota</label>
          <input name="city"
            value="<?= htmlspecialchars($community['city'] ?? 'Indonesia') ?>"
            class="h-12 w-full rounded-xl border border-gray-200 px-4" />
        </div>
        <div>
          <label class="mb-2 block text-sm font-semibold">
            Gambar Komunitas
          </label>
          <input type="hidden" name="image" value="<?= htmlspecialchars($community['image'] ?? '') ?>" />
          <input name="image_file" type="file" accept="image/*" data-image-preview
            data-image-preview-alt="Preview gambar komunitas"
            class="h-12 w-full rounded-xl border border-gray-200 px-4" />
        </div>
      </div>
      <div>
        <label class="mb-2 block text-sm font-semibold">
          Tag
        </label>
        <input name="tags"
          value="<?= htmlspecialchars(implode(', ', is_array($community['tags'] ?? NULL) ? $community['tags'] : [])) ?>"
          class="h-12 w-full rounded-xl border border-gray-200 px-4" />
      </div>
      <button type="submit" class="self-end rounded-xl bg-[#11773D] px-6 py-3 font-bold text-white">
        Simpan Pengaturan
      </button>
    </form>
  </div>
<?php endif; ?>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Community Settings Form Submission
    document.getElementById('communitySettingsForm')?.addEventListener('submit', async function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      const response = await fetch('/dashboard/komunitas/services/update_community.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      });

      const result = await response.json();
      alert(result.message || 'Pengaturan komunitas berhasil diperbarui.');

      if (result.success) {
        window.location.reload();
      }
    });
  });
</script>