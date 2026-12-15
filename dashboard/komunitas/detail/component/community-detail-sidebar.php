<?php
$upcomingEvents = [
  ['img' => '/assets/dashboard-komunitas/plant.webp', 'title' => 'Aksi Tanam Pohon', 'date' => '25 Mei 2025', 'loc' => 'Bogor, Jawa Barat', 'participants' => '125 peserta'],
  ['img' => '/assets/dashboard-komunitas/clean.webp', 'title' => 'Bersih Pantai Bersama', 'date' => '8 Juni 2025', 'loc' => 'Bali', 'participants' => '210 peserta'],
  ['img' => '/assets/dashboard-komunitas/energy.webp', 'title' => 'Workshop Zero Waste', 'date' => '15 Juni 2025', 'loc' => 'Online (Zoom)', 'participants' => '150 peserta'],
];
?>

<!-- Right Column -->
<div class="flex min-w-0 flex-col gap-6 lg:col-span-1">
  <div class="rounded-3xl bg-white p-4 shadow-sm sm:p-6">
    <h3 class="text-lg font-bold text-gray-800 mb-6">Ringkasan Komunitas</h3>
    <div class="grid grid-cols-2 gap-4 mb-6">
      <div>
        <div class="mb-2 text-base font-bold text-gray-500">Komunitas Bergabung</div>
        <div class="text-[#11773D] text-3xl font-black"><?= number_format((int) ($community['member_count'] ?? 0), 0, ',', '.') ?></div>
      </div>
      <div>
        <div class="mb-2 text-base font-bold text-gray-500">Total Anggota</div>
        <div class="text-3xl font-black text-gray-800"><?= number_format((int) count($communityMembers), 0, ',', '.') ?></div>
      </div>
    </div>
    <div class="mb-6">
      <div class="mb-2 text-base font-bold text-gray-800">Deskripsi</div>
      <p class="text-base font-medium leading-relaxed text-gray-600"><?= htmlspecialchars($communityDescription) ?></p>
    </div>
  </div>

  <div class="rounded-3xl p-6 bg-white shadow-sm">
    <h3 class="text-lg font-bold text-gray-800 mb-6">Anggota Aktif</h3>
    <div class="flex flex-col gap-5">
      <?php if (empty($communityMembers)): ?>
        <div class="text-sm text-gray-500">Belum ada anggota yang tergabung.</div>
      <?php else: ?>
        <?php foreach ($communityMembers as $index => $member): ?>
          <div class="flex items-center gap-4">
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

  <div class="rounded-3xl p-6 bg-white shadow-sm">
    <h3 class="text-lg font-bold text-gray-800 mb-6">Event Mendatang</h3>
    <div class="flex flex-col gap-5">
      <?php foreach ($upcomingEvents as $ev): ?>
        <div class="flex items-center gap-4">
          <img loading="lazy" src="<?= htmlspecialchars($ev['img']) ?>" alt="" class="w-20 h-20 rounded-xl object-cover shrink-0" />
          <div>
            <div class="text-base font-bold text-gray-800"><?= htmlspecialchars($ev['title']) ?></div>
            <div class="text-sm text-gray-500 font-medium">📅 <?= htmlspecialchars($ev['date']) ?></div>
            <div class="text-sm text-gray-500 font-medium">📍 <?= htmlspecialchars($ev['loc']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>