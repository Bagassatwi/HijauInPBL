<?php
$communitySummary = fetchCommunitySummaryForUser($userId);
$weeklyChartData = fetchCommunityWeeklyActivity();
if (empty($weeklyChartData)) {
    $weeklyChartData = [
        ['day' => 'Sen', 'value' => 160],
        ['day' => 'Sel', 'value' => 270],
        ['day' => 'Rab', 'value' => 200],
        ['day' => 'Kam', 'value' => 200],
        ['day' => 'Jum', 'value' => 390],
        ['day' => 'Sab', 'value' => 320],
        ['day' => 'Min', 'value' => 200],
    ];
}

$contributors = fetchTopCommunityContributors(5);
if (!empty($contributors)) {
    foreach ($contributors as $index => $contributor) {
        $contributors[$index]['rank'] = $index + 1;
        $contributors[$index]['badge'] ??= 'Eco Contributor';
    }
}
?>

    <!-- Right Column (Span 1) -->
    <div class="lg:col-span-1 flex flex-col gap-6">
      <div class="rounded-[28px] bg-white p-4 shadow-sm sm:p-8">
        <div class="mb-8 flex items-center justify-between">
          <h3 class="text-[24px] font-semibold text-[#101828]">Ringkasan Komunitas</h3>
        </div>
        <div class="grid grid-cols-2">
          <div class="min-w-0 pr-3 sm:pr-10">
            <p class="text-[16px] font-medium text-[#475467]">Komunitas Bergabung</p>
            <div class="mt-6 flex items-center gap-3">
              <span class="text-3xl font-semibold leading-none text-[#11773D] sm:text-[42px]">
                <?= number_format((int) ($communitySummary['joined_count'] ?? 0), 0, ',', '.') ?>
              </span>
            </div>
          </div>
          <div class="relative min-w-0 pl-3 sm:pl-10">
            <p class="text-[16px] font-medium text-[#475467]">Total Anggota</p>
            <div class="mt-6 flex items-center gap-3">
              <span class="text-3xl font-semibold leading-none text-[#11773D] sm:text-[42px]">
                <?= number_format((int) ($communitySummary['total_members'] ?? 0), 0, ',', '.') ?>
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Aktivitas Komunitas SVG Chart -->
      <div class="rounded-3xl border border-[#EAECF0] bg-white p-7 shadow-sm">
        <h3 class="text-[22px] font-semibold text-[#101828] mb-4">Aktivitas Komunitas</h3>
        <?php $weeklyTotal = array_sum(array_column($weeklyChartData, 'value')); ?>
        <div class="mb-1 flex items-center gap-2">
          <span class="text-[54px] font-semibold leading-none text-[#11773D]"><?= number_format((int) $weeklyTotal, 0, ',', '.') ?></span>
          <span class="text-[24px] text-[#11773D]">🍃</span>
        </div>
        <p class="mb-8 text-[18px] font-medium text-[#667085]">Aktivitas Minggu Ini</p>

        <div class="h-62.5 w-full">
          <svg class="w-full h-full overflow-visible" viewBox="0 0 320 200">
            <defs>
              <linearGradient id="greenBar" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#8BCB5E" />
                <stop offset="100%" stop-color="#11773D" />
              </linearGradient>
            </defs>
            <line x1="30" y1="0" x2="320" y2="0" stroke="#EAECF0" />
            <line x1="30" y1="40" x2="320" y2="40" stroke="#EAECF0" />
            <line x1="30" y1="80" x2="320" y2="80" stroke="#EAECF0" />
            <line x1="30" y1="120" x2="320" y2="120" stroke="#EAECF0" />
            <line x1="30" y1="160" x2="320" y2="160" stroke="#EAECF0" />

            <text x="0" y="5" fill="#667085" font-size="11">400</text>
            <text x="0" y="45" fill="#667085" font-size="11">300</text>
            <text x="0" y="85" fill="#667085" font-size="11">200</text>
            <text x="0" y="125" fill="#667085" font-size="11">100</text>
            <text x="15" y="165" fill="#667085" font-size="11">0</text>

            <?php
            $xStart = 45;
            $spacing = 38;
            foreach ($weeklyChartData as $i => $d):
              $barHeight = ($d['value'] / 400) * 160;
              $yPos = 160 - $barHeight;
              $xPos = $xStart + $i * $spacing;
            ?>
              <rect x="<?= $xPos ?>" y="<?= $yPos ?>" width="12" height="<?= $barHeight ?>" rx="4" fill="url(#greenBar)" />
              <text x="<?= $xPos - 2 ?>" y="180" fill="#667085" font-size="12" font-weight="500"><?= $d['day'] ?></text>
            <?php endforeach; ?>
          </svg>
        </div>
      </div>

      <!-- Top Kontributor -->
      <div class="rounded-3xl p-6 bg-white shadow-sm">
        <h3 class="text-[24px] font-semibold text-[#101828] mb-5">Top Kontributor</h3>
        <?php if (empty($contributors)): ?>
          <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-6 text-center text-gray-500">
            Belum ada kontributor untuk ditampilkan.
          </div>
        <?php else: ?>
          <div class="flex flex-col gap-5">
            <?php foreach ($contributors as $con): ?>
              <div class="flex items-center justify-between py-2">
                <div class="flex items-center gap-5">
                  <span class="font-bold text-[#16A34A]"><?= (int) ($con['rank'] ?? 0) ?></span>
                  <img loading="lazy" src="<?= htmlspecialchars($con['avatar'] ?? '/assets/ava1.webp') ?>" alt="" class="w-13 h-13 rounded-full object-cover" />
                  <div>
                    <h4 class="text-[18px] font-semibold text-[#101828]"><?= htmlspecialchars($con['name'] ?? 'Kontributor') ?></h4>
                    <p class="text-[14px] text-[#667085]"><?= htmlspecialchars($con['badge'] ?? 'Eco Contributor') ?></p>
                  </div>
                </div>
                <span class="text-[20px] font-semibold text-[#16A34A]"><?= htmlspecialchars((string) ($con['score'] ?? 0)) ?> 🍃</span>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
