<?php
require_once APP_DIR . '/utils/connection.php';
require_once APP_DIR . '/utils/supabaseHelper.php';

function syncChallengeProgress(PDO $pdo, string $userId): array {
  $synced = [];

  $activeStmt = $pdo->prepare("
    SELECT
      uc.id,
      uc.challenge_id,
      uc.target,
      uc.reward_claimed,
      uc.joined_at,
      c.title,
      c.duration,
      c.reward_point,
      c.reward_badge,
      c.category_id,
      c.tag
    FROM public.user_challenges uc
    JOIN public.challenges c ON c.id = uc.challenge_id
    WHERE uc.user_id = :user_id
      AND uc.status = 'active'
  ");
  $activeStmt->execute([':user_id' => $userId]);
  $active = $activeStmt->fetchAll(PDO::FETCH_ASSOC);

  foreach ($active as $challenge) {
    $target = max(1, (int)($challenge['target'] ?? $challenge['duration'] ?? 30));
    $activityRows = [];
    if (!empty($challenge['joined_at'])) {
      $categoryId = trim((string)($challenge['category_id'] ?? ''));
      $tag = trim((string)($challenge['tag'] ?? ''));
      $categoryFilter = '';
      $filterParams = [];

      if ($categoryId !== '') {
        $categoryFilter = 'AND ea.category_id = :category_id';
        $filterParams[':category_id'] = $categoryId;
      } elseif ($tag !== '') {
        $categoryFilter = 'AND LOWER(BTRIM(cat.name)) = LOWER(BTRIM(:tag))';
        $filterParams[':tag'] = $tag;
      }

      $activityStmt = $pdo->prepare("
        SELECT ea.activity_date
        FROM public.eco_actions ea
        LEFT JOIN public.categories cat ON cat.id = ea.category_id
        WHERE ea.user_id = :user_id
          AND ea.status = 'verified'
          AND ea.activity_date >= :joined_at
          AND ea.activity_date IS NOT NULL
          $categoryFilter
      ");
      $activityStmt->execute([
        ':user_id' => $userId,
        ':joined_at' => $challenge['joined_at'],
      ] + $filterParams);
      $activityRows = $activityStmt->fetchAll(PDO::FETCH_ASSOC);
    }

    $progressDays = [];
    foreach ($activityRows as $activity) {
      $activityDate = $activity['activity_date'] ?? null;

      if ($activityDate) {
        $progressDays[date('Y-m-d', strtotime((string) $activityDate))] = true;
      }
    }
    $progress = min($target, count($progressDays));

    $completed = $progress >= $target;

    $update = $pdo->prepare("
      UPDATE public.user_challenges
      SET progress = :progress,
          status = :status,
          completed_at = CASE WHEN :completed = 'true' THEN COALESCE(completed_at, NOW()) ELSE NULL END
      WHERE id = :id
    ");
    $update->execute([
      ':progress' => $progress,
      ':status' => $completed ? 'completed' : 'active',
      ':completed' => $completed,
      ':id' => $challenge['id'],
    ]);

    if ($completed && !(bool)$challenge['reward_claimed']) {
      $rewardPoint = max(0, (int)$challenge['reward_point']);

      if ($rewardPoint > 0) {
        $xpStmt = $pdo->prepare("UPDATE public.profiles SET xp = COALESCE(xp, 0) + :points WHERE id = :user_id");
        $xpStmt->execute([':points' => $rewardPoint, ':user_id' => $userId]);
      }

      $badgeId = trim((string)$challenge['reward_badge']);
      if ($badgeId !== '') {
        $badgeExistsStmt = $pdo->prepare("SELECT 1 FROM public.badges WHERE id = :badge_id LIMIT 1");
        $badgeExistsStmt->execute([':badge_id' => $badgeId]);

        if ($badgeExistsStmt->fetchColumn()) {
          $existsStmt = $pdo->prepare("SELECT 1 FROM public.user_badges WHERE user_id = :user_id AND badge_id = :badge_id LIMIT 1");
          $existsStmt->execute([':user_id' => $userId, ':badge_id' => $badgeId]);
          if (!$existsStmt->fetchColumn()) {
            $insertBadge = $pdo->prepare("INSERT INTO public.user_badges (user_id, badge_id) VALUES (:user_id, :badge_id)");
            $insertBadge->execute([':user_id' => $userId, ':badge_id' => $badgeId]);
          }
        }
      }

      $claimStmt = $pdo->prepare("UPDATE public.user_challenges SET reward_claimed = true WHERE id = :id");
      $claimStmt->execute([':id' => $challenge['id']]);
    }

    $synced[] = [
      'challenge_id' => $challenge['challenge_id'],
      'progress' => $progress,
      'target' => $target,
      'completed' => $completed,
    ];
  }

  return $synced;
}
