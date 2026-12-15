<?php
$communityId = $_GET['id'] ?? $_GET['community_id'] ?? null;
$community = fetchCommunityById((string) ($communityId ?? ''));

if (!$community) {
  $community = [
    'id' => null,
    'name' => 'Komunitas Tidak Ditemukan',
    'description' => 'Komunitas yang Anda cari tidak tersedia atau belum dibuat.',
    'city' => 'Indonesia',
    'image' => '/assets/dashboard-komunitas/bumi.webp',
    'member_count' => 0,
    'created_at' => date('Y-m-d H:i:s'),
    'caption' => 'Komunitas tidak tersedia.',
  ];
}

$communityMembers = [];
try {
  $memberRows = supabaseRequestRPC('f_get_community_member_profiles', HttpMethod::Get, [
    'p_community_id' => (string) $community['id'],
    'p_limit' => 8,
  ]);
  $communityMembers = array_map(function (array $row): array {
    return [
      'full_name' => $row['full_name'] ?? null,
      'avatar_url' => $row['avatar_url'] ?? null,
      'eco_score' => $row['eco_score'] ?? null,
      'joined_at' => $row['joined_at'] ?? null,
    ];
  }, $memberRows);
} catch (Throwable $e) {
  $communityMembers = [];
}

$memberCount = (int) ($community['member_count'] ?? count($communityMembers));
$websiteBanner = $community['image'] ?: '/assets/dashboard-komunitas/bumi.webp';
$communityJoinedAt = $community['created_at'] ? date('d M Y', strtotime($community['created_at'])) : 'Baru dibuat';
$communityDescription = $community['description'] ?: ($community['caption'] ?: 'Komunitas ramah lingkungan.');
$joinedCommunityIds = fetchJoinedCommunityIdsByUser($userId);
$isUserJoinedCommunity = !empty($community['id']) && in_array((string) $community['id'], $joinedCommunityIds, true);
?>

<!-- Community Header Card -->
<div class="rounded-3xl overflow-hidden bg-white shadow-sm">
  <div class="h-75 relative w-full">
    <img loading="lazy" src="<?= htmlspecialchars($websiteBanner) ?>" alt="Banner" class="w-full h-64 object-cover" />
  </div>

  <div class="relative px-4 pb-6 pt-4 sm:px-8 sm:pb-8">
    <div class="lg:flex-row lg:items-end flex flex-col items-start justify-between gap-6">
      <div class="relative -mt-24 flex min-w-0 flex-col items-start gap-5 lg:-mt-20 lg:flex-row lg:items-center lg:gap-6">
        <div class="shrink-0 relative z-10 w-40 h-40 overflow-hidden bg-white border-4 border-white rounded-full shadow-sm">
          <img loading="lazy" src="<?= htmlspecialchars($websiteBanner) ?>" alt="Avatar" class="object-cover w-full h-full" />
        </div>
        <div class="mt-4 flex min-w-0 flex-col gap-2 lg:mt-16">
          <h1 class="break-words text-2xl font-extrabold text-gray-800 sm:text-3xl">
            <?= htmlspecialchars($community['name'] ?? 'Komunitas') ?> <span class="text-[#11773D]">✓</span>
          </h1>
          <div class="flex flex-wrap items-center gap-3 text-sm font-semibold text-gray-600 sm:gap-6 sm:text-base">
            <span>👥 <?= number_format($memberCount, 0, ',', '.') ?> Anggota</span>
            <span>📅 Bergabung sejak <?= htmlspecialchars($communityJoinedAt) ?></span>
          </div>
          <p class="text-base font-medium text-gray-800"><?= htmlspecialchars($communityDescription) ?></p>
        </div>
      </div>

      <div class="flex w-full flex-wrap items-center gap-2 lg:w-auto lg:flex-nowrap lg:gap-3">
        <button
          type="button"
          class="join-community-btn flex min-w-0 flex-1 items-center justify-center gap-2 rounded-xl bg-[#11773D] px-3 py-3 text-sm font-bold text-white disabled:cursor-not-allowed disabled:opacity-60 sm:px-6 sm:text-base"
          data-community-id="<?= htmlspecialchars((string) ($community['id'] ?? '')) ?>"
          data-joined="<?= $isUserJoinedCommunity ? '1' : '0' ?>"
          <?= empty($community['id'] ?? '') ? 'disabled' : '' ?>>
          <?= $isUserJoinedCommunity ? 'Lihat Komunitas' : '+ Gabung ✓' ?>
        </button>
        <button id="inviteCommunityBtn" type="button" class="flex min-w-0 flex-1 items-center justify-center gap-2 rounded-xl border border-[#11773D] px-3 py-3 text-sm font-bold text-[#11773D] sm:px-6 sm:text-base">Undang Teman</button>
        <button id="shareCommunityBtn" type="button" class="rounded-xl border border-gray-200 p-3 text-gray-600" title="Salin tautan komunitas">🔗</button>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.join-community-btn').forEach(function(button) {
      button.addEventListener('click', async function() {
        const communityId = this.dataset.communityId;
        if (!communityId) {
          alert('Komunitas belum tersedia untuk bergabung.');
          return;
        }

        if (this.dataset.joined === '1') {
          window.location.href = '/dashboard/komunitas/detail?id=' + encodeURIComponent(communityId);
          return;
        }

        const response = await fetch('/dashboard/komunitas/services/join_community.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: new URLSearchParams({
            community_id: communityId
          }).toString(),
          credentials: 'same-origin'
        });

        const result = await response.json();
        alert(result.message || 'Proses bergabung selesai.');

        if (result.success) {
          window.location.reload();
        }
      });
    });


    async function copyCommunityLink() {
      const link = window.location.href;
      try {
        await navigator.clipboard.writeText(link);
        alert('Tautan komunitas berhasil disalin.');
      } catch (e) {
        prompt('Salin tautan komunitas:', link);
      }
    }
    document.getElementById('inviteCommunityBtn')?.addEventListener('click', copyCommunityLink);
    document.getElementById('shareCommunityBtn')?.addEventListener('click', copyCommunityLink);
  });
</script>