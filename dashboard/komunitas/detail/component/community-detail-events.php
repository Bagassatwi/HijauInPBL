<?php $communityEvents = fetchCommunityEvents((string) ($community['id'] ?? '')); ?>

<!-- Event Tab -->
<div data-detail-tab-content="events" class="detail-tab-content hidden">
  <?php if ($isCommunityOwner): ?>
    <form id="communityEventForm" enctype="multipart/form-data" class="mb-5 grid grid-cols-1 md:grid-cols-2 gap-3 rounded-2xl border border-gray-100 p-5">
      <input type="hidden" name="community_id" value="<?= htmlspecialchars((string)$community['id']) ?>" />
      <input name="title" required placeholder="Nama event" class="h-11 rounded-xl border border-gray-200 px-4" />
      <input name="location" placeholder="Lokasi" class="h-11 rounded-xl border border-gray-200 px-4" />
      <input name="event_date" type="datetime-local" class="h-11 rounded-xl border border-gray-200 px-4" />
      <label class="text-sm font-semibold text-gray-700">Foto event (opsional)</label>
      <input name="image" type="file" accept="image/*" data-image-preview data-image-preview-alt="Preview foto event" class="h-11 rounded-xl border border-gray-200 px-4" />
      <textarea name="description" placeholder="Deskripsi event" class="md:col-span-2 rounded-xl border border-gray-200 p-4"></textarea>
      <button type="submit" class="md:col-span-2 justify-self-end rounded-xl bg-[#11773D] px-5 py-2.5 font-bold text-white">Buat Event</button>
    </form>
  <?php endif; ?>
  <div class="flex flex-col gap-4">
    <?php if (empty($communityEvents)): ?>
      <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-6 text-center text-gray-500">Belum ada event yang dijadwalkan.</div>
    <?php else: ?>
      <?php foreach ($communityEvents as $event): ?>
        <div class="rounded-2xl p-4 border border-gray-100">
          <div class="flex flex-wrap items-center gap-3 sm:flex-nowrap sm:gap-4">
            <img loading="lazy" src="<?= htmlspecialchars($event['image'] ?: '/assets/dashboard-komunitas/plant.webp') ?>" alt="" class="w-16 h-16 rounded-xl object-cover" />
            <div class="flex-1">
              <p class="text-lg font-bold text-gray-800"><?= htmlspecialchars($event['title']) ?></p>
              <p class="text-sm text-gray-500">📅 <?= $event['event_date'] ? htmlspecialchars(date('d M Y H:i', strtotime($event['event_date']))) : 'Tanggal belum ditentukan' ?></p>
              <p class="text-sm text-gray-500">📍 <?= htmlspecialchars($event['location'] ?: 'Lokasi belum ditentukan') ?></p>
              <p class="text-xs text-gray-500 mt-1"><?= (int)$event['participant_count'] ?> peserta</p>
            </div>
            <?php if ($isCommunityMember): ?>
              <button type="button" class="join-event-btn rounded-xl border border-[#11773D] px-4 py-2 text-sm font-bold text-[#11773D]" data-event-id="<?= htmlspecialchars($event['id']) ?>">Ikut Event</button>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>


<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Community Event Form Submission
    document.getElementById('communityEventForm')?.addEventListener('submit', async function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      const response = await fetch('/dashboard/komunitas/services/create_event.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      });

      const result = await response.json();
      alert(result.message || 'Event berhasil dibuat.');

      if (result.success) {
        window.location.reload();
      }
    });


    document.querySelectorAll('.join-event-btn').forEach(function(button) {
      button.addEventListener('click', async function() {
        const response = await fetch('/dashboard/komunitas/services/join_event.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
          },
          body: new URLSearchParams({
            event_id: this.dataset.eventId
          }).toString(),
          credentials: 'same-origin'
        });
        const result = await response.json();
        alert(result.message || 'Pendaftaran event selesai.');
        if (result.success) window.location.reload();
      });
    });
  });
</script>