<?php
$communityLeaderboard = array_values(array_filter(
  $communityMembersDetailed,
  fn($member) => !empty($member['eco_score']) || !empty($member['full_name'])
));
usort($communityLeaderboard, fn($a, $b) => (int) ($b['eco_score'] ?? 0) <=> (int) ($a['eco_score'] ?? 0));
?>

<!-- Leaderboard Tab -->
<div data-detail-tab-content="leaderboard" class="detail-tab-content hidden">
  <div class="flex flex-col gap-4">
    <?php if (empty($communityLeaderboard)): ?>
      <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-6 text-center text-gray-500">
        Belum ada data leaderboard.
      </div>
    <?php else: ?>
      <?php foreach ($communityLeaderboard as $index => $member): ?>
        <div class="flex items-center gap-4 p-4 rounded-2xl border border-gray-100">
          <img loading="lazy" src="<?= htmlspecialchars($member['avatar_url'] ?: '/assets/ava1.webp') ?>" alt="" class="h-12 w-12 rounded-full object-cover" />
          <div class="flex-1 min-w-0">
            <div class="text-sm font-bold text-gray-800"><?= htmlspecialchars($member['full_name'] ?: 'Anggota') ?></div>
            <div class="text-xs text-gray-500">Eco Score: <?= (int) ($member['eco_score'] ?? 0) ?></div>
          </div>
          <span class="text-xs font-bold text-[#11773D]">#<?= $index + 1 ?></span>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>