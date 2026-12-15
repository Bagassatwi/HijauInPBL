<!-- Tentang Tab -->
<div data-detail-tab-content="about" class="detail-tab-content hidden">
  <div class="rounded-2xl p-5 border border-gray-100">
    <h4 class="mb-4 text-lg font-bold text-gray-800">Tentang Komunitas Ini</h4>
    <p class="text-base font-medium leading-relaxed text-gray-800"><?= nl2br(htmlspecialchars($community['description'] ?? '')) ?></p>
  </div>
</div>