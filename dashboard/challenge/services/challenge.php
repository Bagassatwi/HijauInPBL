<?php
require_once APP_DIR . '/utils/connection.php';
require_once APP_DIR . '/utils/supabaseHelper.php';

function syncChallengeProgress(PDO $pdo, string $userId): array {
  $synced = [];

  $activeRows = supabaseRequestRPC('f_get_active_challenges_with_badges', HttpMethod::Get, [
    'p_user_id' => $userId,
  ]);
  $active = $activeRows;

  foreach ($active as $challenge) {
    $target = max(1, (int)($challenge['target'] ?? $challenge['duration'] ?? 30));
    $tag = strtolower(trim((string)($challenge['tag'] ?? '')));
    $title = strtolower(trim((string)($challenge['title'] ?? '')));

    $activityRows = [];
    if (!empty($challenge['joined_at'])) {
      $activityRows = supabaseRequestRPC('f_get_challenge_progress_activities', HttpMethod::Get, [
        'p_user_id' => $userId,
        'p_since' => (string) $challenge['joined_at'],
        'p_status' => 'verified',
      ]);
    }

    $progressDays = [];
    foreach ($activityRows as $activity) {
      $categoryName = strtolower((string) ($activity['category_name'] ?? ''));
      $activityTitle = strtolower((string) ($activity['title'] ?? ''));
      $activityDescription = strtolower((string) ($activity['description'] ?? ''));
      $matchesChallenge = $tag === ''
        || $categoryName === $tag
        || $title === ''
        || str_contains($activityTitle, $title)
        || str_contains($activityDescription, $tag);
      $activityDate = $activity['activity_date'] ?? null;

      if ($matchesChallenge && $activityDate) {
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
