<!-- Anggota Tab -->
<div data-detail-tab-content="members" class="detail-tab-content hidden">
  <div class="flex flex-col gap-4">
    <?php if (empty($communityMembersDetailed)): ?>
      <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-6 text-center text-gray-500">Belum ada anggota yang tergabung.</div>
    <?php else: ?>
      <?php foreach ($communityMembersDetailed as $index => $member): ?>
        <div class="flex items-center gap-4 p-4 rounded-2xl border border-gray-100">
          <img loading="lazy" src="<?= htmlspecialchars($member['avatar_url'] ?: '/assets/ava1.webp') ?>" alt="" class="h-12 w-12 rounded-full object-cover" />
          <div class="flex-1 min-w-0">
            <div class="text-sm font-bold text-gray-800"><?= htmlspecialchars($member['full_name'] ?: 'Anggota') ?></div>
            <div class="text-xs text-gray-500">Eco Score: <?= (int)($member['eco_score'] ?? 0) ?> • <?= $member['role'] === 'owner' ? 'Pemilik' : 'Anggota' ?></div>
          </div>
          <?php if ($isCommunityOwner): ?>
            <button type="button" class="remove-member-btn rounded-xl border border-red-200 px-3 py-2 text-xs font-bold text-red-600" data-member-id="<?= htmlspecialchars($member['id']) ?>" data-community-id="<?= htmlspecialchars((string) ($community['id'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">Hapus</button>
          <?php else: ?>
            <span class="text-xs font-bold text-[#11773D]">#<?= $index + 1 ?></span>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>


<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Remove Member Button
    document.querySelectorAll('.remove-member-btn').forEach(function(button) {
      button.addEventListener('click', async function() {
        const memberId = this.dataset.memberId;
        const communityId = button.dataset.communityId;

        if (!memberId || !communityId) {
          alert('Terjadi kesalahan. Silakan coba lagi.');
          return;
        }

        if (!confirm('Anda yakin ingin menghapus anggota ini dari komunitas?')) {
          return;
        }

        const response = await fetch('/dashboard/komunitas/services/remove_member.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: new URLSearchParams({
            member_id: memberId,
            community_id: communityId
          }).toString(),
          credentials: 'same-origin'
        });

        const result = await response.json();
        alert(result.message || 'Proses penghapusan selesai.');

        if (result.success) {
          window.location.reload();
        }
      });
    });
  });
</script>