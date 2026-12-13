<?php

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (!($_SESSION['user']['is_super_admin'] ?? false)) {
  header('Location: /dashboard');
  exit;
}

require_once APP_DIR . '/dashboard/layout/layoutopen.php';
require_once APP_DIR . '/utils/connection.php';
require_once APP_DIR . '/utils/supabaseHelper.php';

$message = '';
$messageClass = 'border-emerald-200 bg-emerald-50 text-emerald-700';
$formValues = [
  'title' => '',
  'description' => '',
  'image' => '',
  'duration' => '30',
  'reward_point' => '100',
  'reward_badge' => '',
  'tag' => 'Kebiasaan',
];

try {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formValues as $field => $defaultValue) {
      $formValues[$field] = trim((string) ($_POST[$field] ?? $defaultValue));
    }

    $duration = filter_var($formValues['duration'], FILTER_VALIDATE_INT);
    $rewardPoint = filter_var($formValues['reward_point'], FILTER_VALIDATE_INT);

    if ($formValues['title'] === '' || $formValues['description'] === '' || $formValues['tag'] === '') {
      throw new InvalidArgumentException('Judul, deskripsi, dan kategori challenge wajib diisi.');
    }

    if ($duration === false || $duration < 1) {
      throw new InvalidArgumentException('Durasi challenge harus berupa angka minimal 1 hari.');
    }

    if ($rewardPoint === false || $rewardPoint < 0) {
      throw new InvalidArgumentException('Reward point harus berupa angka 0 atau lebih.');
    }

    if ($formValues['image'] !== '' && !filter_var($formValues['image'], FILTER_VALIDATE_URL)) {
      throw new InvalidArgumentException('URL gambar challenge tidak valid.');
    }

    if ($formValues['reward_badge'] !== '') {
      /*
      $badgeStmt = $pdo->prepare('SELECT 1 FROM public.badges WHERE id = :id LIMIT 1');
      $badgeStmt->execute([':id' => $formValues['reward_badge']]);
      $badgeExists = (bool) $badgeStmt->fetchColumn();
      */
      $badge = supabaseRequest('badges', HttpMethod::Get, [
        'select' => 'id',
        'id' => EQUALS($formValues['reward_badge']),
        'limit' => 1,
      ])[0];
      if (!$badge) {
        throw new InvalidArgumentException('Badge reward tidak ditemukan.');
      }
    }

    /*
    $insertStmt = $pdo->prepare('
      INSERT INTO public.challenges
        (title, description, image, duration, reward_point, reward_badge, tag)
      VALUES
        (:title, :description, :image, :duration, :reward_point, :reward_badge, :tag)
    ');
    $insertStmt->execute([
      ':title' => $formValues['title'],
      ':description' => $formValues['description'],
      ':image' => $formValues['image'] !== '' ? $formValues['image'] : null,
      ':duration' => $duration,
      ':reward_point' => $rewardPoint,
      ':reward_badge' => $formValues['reward_badge'] !== '' ? $formValues['reward_badge'] : null,
      ':tag' => $formValues['tag'],
    ]);
    */
    $createdChallenge = supabaseRequest('challenges', HttpMethod::Post, [], [
      'title' => $formValues['title'],
      'description' => $formValues['description'],
      'image' => $formValues['image'] !== '' ? $formValues['image'] : null,
      'duration' => $duration,
      'reward_point' => $rewardPoint,
      'reward_badge' => $formValues['reward_badge'] !== '' ? $formValues['reward_badge'] : null,
      'tag' => $formValues['tag'],
    ])[0];
    if (!$createdChallenge) {
      throw new RuntimeException('Failed to create challenge in Supabase.');
    }

    $message = 'Challenge berhasil dibuat dan sudah tersedia untuk pengguna.';
    $formValues = [
      'title' => '',
      'description' => '',
      'image' => '',
      'duration' => '30',
      'reward_point' => '100',
      'reward_badge' => '',
      'tag' => 'Kebiasaan',
    ];
  }

  /*
  $badgesStmt = $pdo->query('SELECT id, name FROM public.badges ORDER BY name ASC');
  $badges = $badgesStmt->fetchAll(PDO::FETCH_ASSOC);
  */
  $badges = supabaseRequest('badges', HttpMethod::Get, [
    'select' => 'id,name',
    'order' => 'name.asc',
  ]);

  // $challengesStmt = $pdo->query('
  //   SELECT ch.title, ch.description, ch.duration, ch.reward_point, ch.tag,
  //          b.name AS badge_name, ch.created_at
  //   FROM public.challenges ch
  //   LEFT JOIN public.badges b ON b.id = ch.reward_badge
  //   ORDER BY ch.created_at DESC
  // ');
  $challengeRows = supabaseRequestRPC('f_get_admin_challenges_with_badges', HttpMethod::Get, []);
  $challenges = $challengeRows;
} catch (InvalidArgumentException $e) {
  $message = $e->getMessage();
  $messageClass = 'border-red-200 bg-red-50 text-red-700';
} catch (Throwable $e) {
  $message = 'Challenge gagal dibuat. Silakan coba lagi.';
  $messageClass = 'border-red-200 bg-red-50 text-red-700';
}

if (!isset($badges, $challenges)) {
  /*
  $badgesStmt = $pdo->query('SELECT id, name FROM public.badges ORDER BY name ASC');
  $badges = $badgesStmt->fetchAll(PDO::FETCH_ASSOC);
  */
  $badges = supabaseRequest('badges', HttpMethod::Get, [
    'select' => 'id,name',
    'order' => 'name.asc',
  ]);

  // $challengesStmt = $pdo->query('
  //   SELECT ch.title, ch.description, ch.duration, ch.reward_point, ch.tag,
  //          b.name AS badge_name, ch.created_at
  //   FROM public.challenges ch
  //   LEFT JOIN public.badges b ON b.id = ch.reward_badge
  //   ORDER BY ch.created_at DESC
  // ');
  $challengeRows = supabaseRequestRPC('f_get_admin_challenges_with_badges', HttpMethod::Get, []);
  $challenges = $challengeRows;
}
?>

<div class="mx-auto flex w-full max-w-6xl flex-col gap-6">
  <div>
    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#11773D]">Super Admin</p>
    <h1 class="text-3xl font-bold text-[#101828]">Kelola Challenges</h1>
    <p class="mt-2 text-sm text-[#667085]">Buat tantangan hijau baru yang dapat diikuti oleh pengguna.</p>
  </div>

  <?php if ($message !== ''): ?>
    <div class="rounded-2xl border px-4 py-3 text-sm font-medium <?= htmlspecialchars($messageClass) ?>">
      <?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
    <div class="mb-6">
      <h2 class="text-2xl font-bold text-[#101828]">Buat Challenge Baru</h2>
      <p class="text-sm text-[#667085]">Isi target, kategori, dan reward untuk challenge ini.</p>
    </div>

    <form method="POST" class="space-y-5">
      <div>
        <label for="challenge-title" class="mb-2 block text-sm font-semibold text-[#344054]">Judul Challenge</label>
        <input id="challenge-title" name="title" type="text" required value="<?= htmlspecialchars($formValues['title']) ?>" class="w-full rounded-2xl border border-[#D0D5DD] px-4 py-3 outline-none focus:border-[#11773D] focus:ring-2 focus:ring-[#DDEFE3]" placeholder="Contoh: 30 Hari Bebas Plastik">
      </div>

      <div>
        <label for="challenge-description" class="mb-2 block text-sm font-semibold text-[#344054]">Deskripsi</label>
        <textarea id="challenge-description" name="description" rows="4" required class="w-full rounded-2xl border border-[#D0D5DD] px-4 py-3 outline-none focus:border-[#11773D] focus:ring-2 focus:ring-[#DDEFE3]" placeholder="Jelaskan aksi yang perlu dilakukan pengguna..."><?= htmlspecialchars($formValues['description']) ?></textarea>
      </div>

      <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
          <label for="challenge-image" class="mb-2 block text-sm font-semibold text-[#344054]">URL Gambar</label>
          <input id="challenge-image" name="image" type="url" value="<?= htmlspecialchars($formValues['image']) ?>" class="w-full rounded-2xl border border-[#D0D5DD] px-4 py-3 outline-none focus:border-[#11773D] focus:ring-2 focus:ring-[#DDEFE3]" placeholder="https://example.com/challenge.webp">
        </div>

        <div>
          <label for="challenge-tag" class="mb-2 block text-sm font-semibold text-[#344054]">Kategori</label>
          <select id="challenge-tag" name="tag" required class="w-full rounded-2xl border border-[#D0D5DD] bg-white px-4 py-3 outline-none focus:border-[#11773D] focus:ring-2 focus:ring-[#DDEFE3]">
            <?php foreach (['Kebiasaan', 'Penghematan', 'Transportasi', 'Lingkungan'] as $tag): ?>
              <option value="<?= htmlspecialchars($tag) ?>" <?= $formValues['tag'] === $tag ? 'selected' : '' ?>><?= htmlspecialchars($tag) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label for="challenge-duration" class="mb-2 block text-sm font-semibold text-[#344054]">Durasi (hari)</label>
          <input id="challenge-duration" name="duration" type="number" min="1" required value="<?= htmlspecialchars($formValues['duration']) ?>" class="w-full rounded-2xl border border-[#D0D5DD] px-4 py-3 outline-none focus:border-[#11773D] focus:ring-2 focus:ring-[#DDEFE3]">
        </div>

        <div>
          <label for="challenge-reward-point" class="mb-2 block text-sm font-semibold text-[#344054]">Reward Point</label>
          <input id="challenge-reward-point" name="reward_point" type="number" min="0" required value="<?= htmlspecialchars($formValues['reward_point']) ?>" class="w-full rounded-2xl border border-[#D0D5DD] px-4 py-3 outline-none focus:border-[#11773D] focus:ring-2 focus:ring-[#DDEFE3]">
        </div>

        <div class="md:col-span-2">
          <label for="challenge-reward-badge" class="mb-2 block text-sm font-semibold text-[#344054]">Reward Badge <span class="font-normal text-[#667085]">(opsional)</span></label>
          <select id="challenge-reward-badge" name="reward_badge" class="w-full rounded-2xl border border-[#D0D5DD] bg-white px-4 py-3 outline-none focus:border-[#11773D] focus:ring-2 focus:ring-[#DDEFE3]">
            <option value="">Tanpa badge</option>
            <?php foreach ($badges as $badge): ?>
              <option value="<?= htmlspecialchars((string) $badge['id']) ?>" <?= $formValues['reward_badge'] === (string) $badge['id'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $badge['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="flex justify-end pt-2">
        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-[#11773D] px-6 py-3 font-semibold text-white shadow-sm transition hover:bg-[#0d632f]">
          Simpan Challenge
        </button>
      </div>
    </form>
  </section>

  <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
    <h2 class="mb-5 text-2xl font-bold text-[#101828]">Challenge Terdaftar</h2>
    <?php if (empty($challenges)): ?>
      <p class="rounded-2xl border border-dashed border-[#D0D5DD] bg-[#F9FAFB] p-4 text-sm text-[#667085]">Belum ada challenge yang dibuat.</p>
    <?php else: ?>
      <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <?php foreach ($challenges as $challenge): ?>
          <article class="rounded-2xl border border-[#E4E7EC] bg-[#F9FAFB] p-5">
            <div class="mb-2 flex flex-wrap items-center gap-2">
              <span class="rounded-full bg-[#E8F5E9] px-3 py-1 text-xs font-semibold text-[#11773D]"><?= htmlspecialchars((string) $challenge['tag']) ?></span>
              <span class="text-xs text-[#667085]"><?= (int) $challenge['duration'] ?> hari</span>
            </div>
            <h3 class="text-lg font-bold text-[#101828]"><?= htmlspecialchars((string) $challenge['title']) ?></h3>
            <p class="mt-2 line-clamp-3 text-sm leading-6 text-[#475467]"><?= htmlspecialchars((string) $challenge['description']) ?></p>
            <div class="mt-4 flex flex-wrap gap-3 text-xs font-semibold text-[#667085]">
              <span><?= (int) $challenge['reward_point'] ?> XP</span>
              <span><?= htmlspecialchars((string) ($challenge['badge_name'] ?: 'Tanpa badge')) ?></span>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</div>

<?php require_once APP_DIR . '/dashboard/layout/layoutclose.php'; ?>