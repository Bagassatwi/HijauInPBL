<?php
$isCommunityOwner = isCommunityOwner($userId, $community);
$isCommunityMember = isCommunityMember($userId, (string) ($community['id'] ?? ''));
$communityMembersDetailed = fetchCommunityMembersDetailed((string) ($community['id'] ?? ''));
?>

<!-- Left Column -->
<div class="lg:col-span-2 flex flex-col gap-6">
  <div class="rounded-3xl flex flex-col bg-white shadow-sm">
    <!-- Primary Tabs -->
    <div class="flex items-center gap-8 px-8 pt-6 overflow-x-auto border-b border-gray-100">
      <button type="button" data-detail-tab="posting" class="active-tab detail-tab text-[#11773D] border-[#11773D] whitespace-nowrap pb-4 text-base font-bold border-b-2">Postingan</button>
      <button type="button" data-detail-tab="about" class="detail-tab whitespace-nowrap pb-4 text-base font-bold text-gray-500 border-b-2 border-transparent">Tentang</button>
      <button type="button" data-detail-tab="events" class="detail-tab whitespace-nowrap pb-4 text-base font-bold text-gray-500 border-b-2 border-transparent">Event</button>
      <button type="button" data-detail-tab="members" class="detail-tab whitespace-nowrap pb-4 text-base font-bold text-gray-500 border-b-2 border-transparent">Anggota</button>
      <button type="button" data-detail-tab="leaderboard" class="detail-tab whitespace-nowrap pb-4 text-base font-bold text-gray-500 border-b-2 border-transparent">Leaderboard</button>
      <?php if ($isCommunityOwner): ?>
        <button type="button" data-detail-tab="settings" class="detail-tab whitespace-nowrap pb-4 text-base font-bold text-gray-500 border-b-2 border-transparent">⚙️ Pengaturan</button>
      <?php endif; ?>
    </div>

    <div class="flex min-w-0 flex-col gap-8 p-4 sm:p-8" id="community-detail-tabs">
      <?php require __DIR__ . '/community-detail-posts.php'; ?>
      <?php require __DIR__ . '/community-detail-about.php'; ?>
      <?php require __DIR__ . '/community-detail-events.php'; ?>
      <?php require __DIR__ . '/community-detail-members.php'; ?>
      <?php require __DIR__ . '/community-detail-leaderboard.php'; ?>
      <?php require __DIR__ . '/community-detail-settings.php'; ?>

    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Detail Tabs Navigation
    document.querySelectorAll('.detail-tab').forEach(function(tab) {
      tab.addEventListener('click', function() {

        const activeTab = document.querySelector('.active-tab');
        if (activeTab) {
          activeTab.classList.remove('text-[#11773D]', 'border-[#11773D]', 'active-tab');
          activeTab.classList.add('text-gray-500', 'border-transparent');
        }

        this.classList.remove('text-gray-500', 'border-transparent');
        this.classList.add('text-[#11773D]', 'border-[#11773D]', 'active-tab');

        const targetContent = this.dataset.detailTab;
        document.querySelectorAll('.detail-tab-content').forEach(function(content) {
          content.classList.add('hidden');
        });
        document.querySelector(`[data-detail-tab-content="${targetContent}"]`).classList.remove('hidden');
      });
    });
  });
</script>