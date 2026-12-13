<?php

// ;
require_once APP_DIR . '/utils/connection.php';
require_once APP_DIR . '/utils/supabaseHelper.php';

function formatCommunityRow(array $community): array {
  return [
    'id' => $community['id'] ?? null,
    'image' => $community['image'] ?: '/assets/dashboard-komunitas/bumi.webp',
    'title' => $community['name'] ?: 'Komunitas',
    'members' => number_format((int) ($community['member_count'] ?? $community['joined_members'] ?? 0), 0, ',', '.'),
    'desc' => $community['description'] ?: ($community['caption'] ?: 'Komunitas ramah lingkungan.'),
    'city' => $community['city'] ?? 'Indonesia',
    'loc' => $community['city'] ?? 'Indonesia',
    'tag' => !empty($community['tags']) && is_array($community['tags']) ? $community['tags'][0] : 'Lingkungan',
    'tagColor' => 'bg-[#E8F5E9] text-[#11773D]',
    'date' => $community['created_at'] ? date('d M Y', strtotime($community['created_at'])) : 'Baru dibuat',
    'created_at' => $community['created_at'] ?? null,
    'caption' => $community['caption'] ?? '',
    'member_count' => (int) ($community['member_count'] ?? $community['joined_members'] ?? 0),
    'posts' => 0,
    'owner_id' => $community['owner_id'] ?? null,
    'role' => $community['role'] ?? null,
  ];
}

function fetchPopularCommunities(int $limit = 5): array {
  try {
    // $sql = "
    //   SELECT
    //     c.id,
    //     c.name,
    //     c.description,
    //     c.city,
    //     c.image,
    //     c.caption,
    //     c.tags,
    //     c.created_at,
    //     GREATEST(COALESCE(c.member_count, 0), COUNT(cm.id)) AS member_count
    //   FROM public.communities c
    //   LEFT JOIN public.community_members cm ON cm.community_id = c.id
    //   GROUP BY c.id, c.name, c.description, c.city, c.image, c.caption, c.tags, c.created_at, c.member_count
    //   ORDER BY member_count DESC, c.created_at DESC
    //   LIMIT :limit
    // ";
    $communities = supabaseRequest('communities', HttpMethod::Get, [
      'select' => 'id,name,description,city,image,caption,tags,created_at,member_count',
    ]);
    $members = supabaseRequest('community_members', HttpMethod::Get, [
      'select' => 'community_id',
    ]);
    $memberCounts = [];
    foreach ($members as $member) {
      $communityId = (string) ($member['community_id'] ?? '');
      if ($communityId !== '') {
        $memberCounts[$communityId] = ($memberCounts[$communityId] ?? 0) + 1;
      }
    }

    foreach ($communities as &$community) {
      $community['member_count'] = max(
        (int) ($community['member_count'] ?? 0),
        $memberCounts[(string) ($community['id'] ?? '')] ?? 0
      );
    }
    unset($community);

    usort($communities, function (array $a, array $b): int {
      $countOrder = (int) ($b['member_count'] ?? 0) <=> (int) ($a['member_count'] ?? 0);
      return $countOrder !== 0
        ? $countOrder
        : strcmp((string) ($b['created_at'] ?? ''), (string) ($a['created_at'] ?? ''));
    });

    return array_map('formatCommunityRow', array_slice($communities, 0, max(0, $limit)));
  } catch (Throwable $e) {
    return [];
  }
}

function fetchDiscoverCommunities(): array {
  try {
    /*
    $stmt = $pdo->query("
      SELECT c.id, c.name, c.description, c.city, c.image, c.caption,
             c.tags, c.created_at, COALESCE(c.member_count, 0) AS member_count
      FROM public.communities c
      ORDER BY c.created_at DESC
    ");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    */
    $rows = supabaseRequest('communities', HttpMethod::Get, [
      'select' => 'id,name,description,city,image,caption,tags,created_at,member_count',
      'order' => 'created_at.desc',
    ]);
    return array_map('formatCommunityRow', $rows);
  } catch (Throwable $e) {
    return [];
  }
}

function fetchJoinedCommunitiesByUser(string $userId): array {
  if (empty($userId)) {
    return [];
  }

  try {
    // $stmt = $pdo->prepare("
    //     SELECT
    //       c.id,
    //       c.name,
    //       c.description,
    //       c.city,
    //       c.image,
    //       c.caption,
    //       c.tags,
    //       c.created_at,
    //       c.owner_id,
    //       cm.role,
    //       COALESCE(c.member_count, 0) AS member_count,
    //       cm.joined_at
    //     FROM public.community_members cm
    //     JOIN public.communities c ON c.id = cm.community_id
    //     WHERE cm.user_id = :user_id
    //     ORDER BY cm.joined_at DESC
    //   ");  
    $rows = supabaseRequestRPC('f_get_user_communities', HttpMethod::Get, [
      'p_user_id' => $userId,
    ]);
    return array_map('formatCommunityRow', $rows);
  } catch (Throwable $e) {
    return [];
  }
}

function fetchCommunityPosts(string $userId = ''): array {
  try {
    ensureCommunityFeatureSchema();
    //  $stmt = $pdo->prepare("
    //     SELECT
    //       cp.id,
    //       cp.community_id,
    //       cp.caption,
    //       cp.image,
    //       (SELECT COUNT(*) FROM public.community_post_likes cpl_count WHERE cpl_count.post_id = cp.id) AS like_count,
    //       (SELECT COUNT(*) FROM public.community_post_comments cpc_count WHERE cpc_count.post_id = cp.id) AS comment_count,
    //       cp.created_at,
    //       c.name AS community_name,
    //       p.full_name AS user_name,
    //       p.avatar_url AS user_avatar,
    //       EXISTS (
    //         SELECT 1
    //         FROM public.community_post_likes cpl
    //         WHERE cpl.post_id = cp.id AND cpl.user_id = :current_user
    //       ) AS user_liked
    //     FROM public.community_posts cp
    //     LEFT JOIN public.communities c ON c.id = cp.community_id
    //     LEFT JOIN public.profiles p ON p.id = cp.user_id
    //     ORDER BY cp.created_at DESC
    //     LIMIT 5
    //   ");
    //   $stmt->execute([':current_user' => $userId ?: null]);
    $rows = supabaseRequestRPC('f_get_community_post_feed', HttpMethod::Get, [
      'p_user_id' => $userId !== '' ? $userId : null,
    ]);
    if ($rows !== []) {
      $postIds = array_map('strval', array_column($rows, 'id'));
      $postIdFilter = 'in.(' . implode(',', $postIds) . ')';
      $likeRows = supabaseRequest('community_post_likes', HttpMethod::Get, [
        'select' => 'post_id',
        'post_id' => $postIdFilter,
      ]);
      $commentRows = supabaseRequest('community_post_comments', HttpMethod::Get, [
        'select' => 'post_id',
        'post_id' => $postIdFilter,
      ]);
      $likeCounts = [];
      foreach ($likeRows as $like) {
        $postId = (string) ($like['post_id'] ?? '');
        $likeCounts[$postId] = ($likeCounts[$postId] ?? 0) + 1;
      }
      $commentCounts = [];
      foreach ($commentRows as $comment) {
        $postId = (string) ($comment['post_id'] ?? '');
        $commentCounts[$postId] = ($commentCounts[$postId] ?? 0) + 1;
      }
      foreach ($rows as &$row) {
        $postId = (string) ($row['id'] ?? '');
        $row['like_count'] = $likeCounts[$postId] ?? 0;
        $row['comment_count'] = $commentCounts[$postId] ?? 0;
      }
      unset($row);
    }

    return array_map(function (array $row): array {
      return [
        'id' => $row['id'] ?? null,
        'community_id' => $row['community_id'] ?? null,
        'avatar' => $row['user_avatar'] ?: '/assets/ava1.webp',
        'image' => $row['image'] ?: '/assets/dashboard-komunitas/post1.webp',
        'name' => $row['user_name'] ?: 'Anggota Komunitas',
        'badge' => 'Eco Contributor',
        'community' => $row['community_name'] ?: 'Komunitas',
        'time' => $row['created_at'] ? date('d M Y', strtotime($row['created_at'])) : 'Baru',
        'likes' => (string) ($row['like_count'] ?? 0),
        'comments' => (string) ($row['comment_count'] ?? 0),
        'liked' => !empty($row['user_liked']),
        'text' => $row['caption'] ?: 'Aksi hijau baru dari komunitas ini.'
      ];
    }, $rows);
  } catch (Throwable $e) {
    return [];
  }
}

function fetchJoinedCommunityIdsByUser(string $userId): array {
  if (empty($userId)) {
    return [];
  }

  try {
    /*
    $stmt = $pdo->prepare("SELECT community_id FROM public.community_members WHERE user_id = :user_id");
    $stmt->execute([':user_id' => $userId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    */
    $rows = supabaseRequest('community_members', HttpMethod::Get, [
      'select' => 'community_id',
      'user_id' => EQUALS($userId),
    ]);
    return array_map(function ($row) {
      return (string) ($row['community_id'] ?? '');
    }, $rows);
  } catch (Throwable $e) {
    return [];
  }
}

function fetchCommunitySummaryForUser(string $userId): array {
  global $pdo;

  $summary = [
    'joined_count' => 0,
    'total_members' => 0,
  ];

  try {
    if (!empty($userId)) {
      $joinedStmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM public.community_members
        WHERE user_id = :user_id
      ");
      $joinedStmt->execute([':user_id' => $userId]);
      $summary['joined_count'] = (int) $joinedStmt->fetchColumn();
    }

    $membersStmt = $pdo->query("
      SELECT COALESCE(COUNT(*), 0)
      FROM public.community_members
    ");
    $summary['total_members'] = (int) $membersStmt->fetchColumn();
  } catch (Throwable $e) {
    return $summary;
  }

  return $summary;
}

function fetchCommunityWeeklyActivity(): array {
  global $pdo;

  $dayMap = ['Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab', 'Sun' => 'Min'];
  $result = [];

  try {
    $stmt = $pdo->query("
      SELECT TO_CHAR(created_at, 'Dy') AS day_name, COUNT(*) AS total
      FROM public.community_posts
      WHERE created_at >= NOW() - INTERVAL '7 days'
      GROUP BY TO_CHAR(created_at, 'Dy')
    ");

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $dataByDay = [];

    foreach ($rows as $row) {
      $label = (string) ($row['day_name'] ?? '');
      $dataByDay[$label] = (int) ($row['total'] ?? 0);
    }

    $orderedDays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    foreach ($orderedDays as $day) {
      $result[] = [
        'day' => $dayMap[$day] ?? $day,
        'value' => $dataByDay[$day] ?? 0,
      ];
    }
  } catch (Throwable $e) {
    foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $day) {
      $result[] = ['day' => $day, 'value' => 0];
    }
  }

  return $result;
}

function fetchTopCommunityContributors(int $limit = 5): array {
  try {
    /*
  $stmt = $pdo->query("
      SELECT
        p.full_name,
        p.avatar_url,
        p.eco_score,
        COUNT(cm.id) AS joined_communities
      FROM public.profiles p
      LEFT JOIN public.community_members cm ON cm.user_id = p.id
      GROUP BY p.id, p.full_name, p.avatar_url, p.eco_score
      ORDER BY p.eco_score DESC, joined_communities DESC, p.full_name ASC
      LIMIT $limit
    ");
  */
    $rows = supabaseRequestRPC('f_get_top_community_contributors', HttpMethod::Get, [
      'p_limit' => max(0, $limit),
    ]);
    usort($rows, function (array $a, array $b): int {
      $aScore = $a['eco_score'] ?? null;
      $bScore = $b['eco_score'] ?? null;
      if (($aScore === null) !== ($bScore === null)) {
        return $aScore === null ? -1 : 1;
      }
      $scoreOrder = (int) $bScore <=> (int) $aScore;
      if ($scoreOrder !== 0) {
        return $scoreOrder;
      }
      $membershipOrder = (int) ($b['joined_communities'] ?? 0) <=> (int) ($a['joined_communities'] ?? 0);
      return $membershipOrder !== 0
        ? $membershipOrder
        : strcmp((string) ($a['full_name'] ?? ''), (string) ($b['full_name'] ?? ''));
    });

    return array_map(function (array $row): array {
      return [
        'rank' => 0,
        'avatar' => $row['avatar_url'] ?: '/assets/ava1.webp',
        'name' => $row['full_name'] ?: 'Kontributor',
        'badge' => 'Eco Contributor',
        'score' => (string) ($row['eco_score'] ?? 0),
      ];
    }, array_slice($rows, 0, max(0, $limit)));
  } catch (Throwable $e) {
    return [];
  }
}

function fetchCommunityById(string $communityId): ?array {
  if (empty($communityId)) {
    return null;
  }

  try {
    /*
    $stmt = $pdo->prepare("
      SELECT c.id, c.name, c.description, c.city, c.image, c.caption,
             c.tags, c.created_at, c.owner_id,
             COALESCE(c.member_count, 0) AS member_count
      FROM public.communities c WHERE c.id = :community_id
    ");
    $stmt->execute([':community_id' => $communityId]);
    $community = $stmt->fetch(PDO::FETCH_ASSOC);
    */
    return supabaseRequest('communities', HttpMethod::Get, [
      'select' => 'id,name,description,city,image,caption,tags,created_at,owner_id,member_count',
      'id' => EQUALS($communityId),
      'limit' => 1,
    ])[0];
  } catch (Throwable $e) {
    return null;
  }
}

function createCommunity(string $userId, array $payload): array {
  if (empty($userId)) {
    return ['success' => false, 'message' => 'User tidak valid.'];
  }

  $name = trim((string) ($payload['name'] ?? ''));
  if ($name === '') {
    return ['success' => false, 'message' => 'Nama komunitas wajib diisi.'];
  }

  $description = trim((string) ($payload['description'] ?? ''));
  $city = trim((string) ($payload['city'] ?? '')) ?: 'Indonesia';
  $image = trim((string) ($payload['image'] ?? '')) ?: '/assets/dashboard-komunitas/bumi.webp';
  $tagsRaw = trim((string) ($payload['tags'] ?? ''));
  $tags = array_values(array_filter(array_map('trim', preg_split('/[,;]/', $tagsRaw) ?: []), fn($tag) => $tag !== ''));

  ensureCommunityFeatureSchema();
  try {
    /*
    $stmt = $pdo->prepare("
      INSERT INTO public.communities (name, description, city, image, member_count, caption, tags, owner_id)
      VALUES (:name, :description, :city, :image, 1, :caption, :tags, :owner_id)
      RETURNING *
    ");
    $stmt->execute([
      ':name' => $name,
      ':description' => $description !== '' ? $description : null,
      ':city' => $city,
      ':image' => $image,
      ':caption' => $description !== '' ? $description : $name,
      ':tags' => $tags !== [] ? $tags : null,
      ':owner_id' => $userId,
    ]);
    $community = $stmt->fetch(PDO::FETCH_ASSOC);
    */
    $community = supabaseRequest('communities', HttpMethod::Post, [], [
      'name' => $name,
      'description' => $description !== '' ? $description : null,
      'city' => $city,
      'image' => $image,
      'member_count' => 1,
      'caption' => $description !== '' ? $description : $name,
      'tags' => $tags !== [] ? $tags : null,
      'owner_id' => $userId,
    ])[0];

    /*
    $memberStmt = $pdo->prepare("
      INSERT INTO public.community_members (community_id, user_id, role)
      VALUES (:community_id, :user_id, 'owner')
    ");
    $memberStmt->execute([':community_id' => $community['id'], ':user_id' => $userId]);
    $pdo->prepare("UPDATE public.community_members SET role='owner' WHERE community_id=:community_id AND user_id=:user_id")
      ->execute([':community_id' => $community['id'], ':user_id' => $userId]);
    */
    $memberResponse = supabaseRequest('community_members', HttpMethod::Post, [], [
      'community_id' => $community['id'],
      'user_id' => $userId,
      'role' => 'owner',
    ])[0];
    if (!$memberResponse) {
      throw new RuntimeException('Failed to create community owner membership.');
    }

    return ['success' => true, 'message' => 'Komunitas berhasil dibuat.', 'community' => $community];
  } catch (Throwable $e) {
    return ['success' => false, 'message' => 'Gagal membuat komunitas: ' . $e->getMessage()];
  }
}

function joinCommunity(string $userId, string $communityId): array {
  global $pdo;

  if (empty($userId) || empty($communityId)) {
    return ['success' => false, 'message' => 'Data komunitas tidak valid.'];
  }

  try {
    /*
    $check = $pdo->prepare("
      SELECT id FROM public.community_members
      WHERE user_id = :user_id AND community_id = :community_id LIMIT 1
    ");
    $check->execute([':user_id' => $userId, ':community_id' => $communityId]);
    $alreadyJoined = (bool) $check->fetch();
    */
    $membership = supabaseRequest('community_members', HttpMethod::Get, [
      'select' => 'id',
      'user_id' => EQUALS($userId),
      'community_id' => EQUALS($communityId),
      'limit' => 1,
    ])[0];

    if ($membership) {
      return ['success' => true, 'message' => 'Anda sudah tergabung di komunitas ini.'];
    }

    /*
    $insert = $pdo->prepare("
      INSERT INTO public.community_members (community_id, user_id)
      VALUES (:community_id, :user_id)
    ");
    $insert->execute([':community_id' => $communityId, ':user_id' => $userId]);
    */
    $insertResponse = supabaseRequest('community_members', HttpMethod::Post, [], [
      'community_id' => $communityId,
      'user_id' => $userId,
    ]);
    if ($insertResponse === []) {
      throw new RuntimeException('Failed to join community in Supabase.');
    }

    $update = $pdo->prepare("
      UPDATE public.communities
      SET member_count = COALESCE(member_count, 0) + 1
      WHERE id = :community_id
    ");
    $update->execute([':community_id' => $communityId]);

    return ['success' => true, 'message' => 'Berhasil bergabung ke komunitas.'];
  } catch (Throwable $e) {
    return ['success' => false, 'message' => 'Gagal bergabung ke komunitas: ' . $e->getMessage()];
  }
}

function ensureCommunityFeatureSchema(): void {
  global $pdo;

  try {
    $pdo->exec("ALTER TABLE public.communities ADD COLUMN IF NOT EXISTS owner_id uuid");
    $pdo->exec("ALTER TABLE public.community_members ADD COLUMN IF NOT EXISTS role text DEFAULT 'member'");
    $pdo->exec("
      CREATE TABLE IF NOT EXISTS public.community_events (
        id uuid NOT NULL DEFAULT gen_random_uuid(),
        community_id uuid NOT NULL REFERENCES public.communities(id) ON DELETE CASCADE,
        title text NOT NULL,
        description text,
        location text,
        event_date timestamp with time zone,
        image text,
        created_by uuid,
        created_at timestamp with time zone DEFAULT now(),
        PRIMARY KEY (id)
      )
    ");
    $pdo->exec("
      CREATE TABLE IF NOT EXISTS public.community_event_participants (
        id uuid NOT NULL DEFAULT gen_random_uuid(),
        event_id uuid NOT NULL REFERENCES public.community_events(id) ON DELETE CASCADE,
        user_id uuid NOT NULL REFERENCES public.profiles(id) ON DELETE CASCADE,
        joined_at timestamp with time zone DEFAULT now(),
        PRIMARY KEY (id),
        UNIQUE (event_id, user_id)
      )
    ");
    $pdo->exec("
      CREATE TABLE IF NOT EXISTS public.community_post_likes (
        id uuid NOT NULL DEFAULT gen_random_uuid(),
        post_id uuid NOT NULL REFERENCES public.community_posts(id) ON DELETE CASCADE,
        user_id uuid NOT NULL REFERENCES public.profiles(id) ON DELETE CASCADE,
        created_at timestamp with time zone DEFAULT now(),
        PRIMARY KEY (id),
        UNIQUE (post_id, user_id)
      )
    ");
    $pdo->exec("
      CREATE TABLE IF NOT EXISTS public.community_post_comments (
        id uuid NOT NULL DEFAULT gen_random_uuid(),
        post_id uuid NOT NULL REFERENCES public.community_posts(id) ON DELETE CASCADE,
        user_id uuid NOT NULL REFERENCES public.profiles(id) ON DELETE CASCADE,
        content text NOT NULL,
        created_at timestamp with time zone DEFAULT now(),
        PRIMARY KEY (id)
      )
    ");
  } catch (Throwable $e) {
  }
}

function isCommunityOwner(string $userId, array $community): bool {
  return !empty($userId) && (string) ($community['owner_id'] ?? '') === (string) $userId;
}

function isCommunityMember(string $userId, string $communityId): bool {
  if (empty($userId) || empty($communityId)) return false;
  try {
    /*
    $stmt = $pdo->prepare("SELECT id FROM public.community_members WHERE user_id = :user_id AND community_id = :community_id LIMIT 1");
    $stmt->execute([':user_id' => $userId, ':community_id' => $communityId]);
    $isMember = (bool) $stmt->fetchColumn();
    */
    $membership = supabaseRequest('community_members', HttpMethod::Get, [
      'select' => 'id',
      'user_id' => EQUALS($userId),
      'community_id' => EQUALS($communityId),
      'limit' => 1,
    ])[0];
    return $membership !== null;
  } catch (Throwable $e) {
    return false;
  }
}

function updateCommunity(string $userId, string $communityId, array $payload): array {
  $community = fetchCommunityById($communityId);
  if (!$community) return ['success' => false, 'message' => 'Komunitas tidak ditemukan.'];
  if (!isCommunityOwner($userId, $community)) return ['success' => false, 'message' => 'Hanya pemilik komunitas yang dapat mengubah pengaturan.'];

  $name = trim((string) ($payload['name'] ?? ''));
  if ($name === '') return ['success' => false, 'message' => 'Nama komunitas wajib diisi.'];
  $description = trim((string) ($payload['description'] ?? ''));
  $city = trim((string) ($payload['city'] ?? '')) ?: 'Indonesia';
  $image = trim((string) ($payload['image'] ?? '')) ?: '/assets/dashboard-komunitas/bumi.webp';
  $tags = array_values(array_filter(array_map('trim', preg_split('/[,;]/', (string) ($payload['tags'] ?? '')) ?: [])));

  try {
    /*
    $stmt = $pdo->prepare("UPDATE public.communities SET name=:name, description=:description, city=:city, image=:image, caption=:caption, tags=:tags WHERE id=:id");
    $stmt->execute([':name' => $name, ':description' => $description ?: null, ':city' => $city, ':image' => $image, ':caption' => $description ?: $name, ':tags' => $tags !== [] ? $tags : null, ':id' => $communityId]);
    */
    $updatedCommunity = supabaseRequest('communities', HttpMethod::Patch, [
      'id' => EQUALS($communityId),
    ], [
      'name' => $name,
      'description' => $description ?: null,
      'city' => $city,
      'image' => $image,
      'caption' => $description ?: $name,
      'tags' => $tags !== [] ? $tags : null,
    ])[0];
    if (!$updatedCommunity) {
      throw new RuntimeException('Invalid update response from Supabase.');
    }
    return ['success' => true, 'message' => 'Pengaturan komunitas berhasil disimpan.'];
  } catch (Throwable $e) {
    return ['success' => false, 'message' => 'Gagal menyimpan pengaturan: ' . $e->getMessage()];
  }
}

function createCommunityPost(string $userId, string $communityId, array $payload): array {
  if (!isCommunityMember($userId, $communityId)) return ['success' => false, 'message' => 'Gabung ke komunitas sebelum membuat postingan.'];
  $caption = trim((string) ($payload['caption'] ?? ''));
  $image = trim((string) ($payload['image'] ?? ''));
  if ($caption === '' && $image === '') return ['success' => false, 'message' => 'Tuliskan postingan atau lampirkan gambar.'];
  try {
    ensureCommunityFeatureSchema();
    /*
    $stmt = $pdo->prepare("INSERT INTO public.community_posts (community_id, user_id, caption, image) VALUES (:community_id, :user_id, :caption, :image)");
    $stmt->execute([':community_id' => $communityId, ':user_id' => $userId, ':caption' => $caption ?: null, ':image' => $image ?: null]);
    */
    $createdPost = supabaseRequest('community_posts', HttpMethod::Post, [], [
      'community_id' => $communityId,
      'user_id' => $userId,
      'caption' => $caption ?: null,
      'image' => $image ?: null,
    ])[0];
    if (!$createdPost) {
      throw new RuntimeException('Failed to create community post in Supabase.');
    }

    $community = fetchCommunityById($communityId);
    $communityName = trim((string) ($community['name'] ?? 'Komunitas')) ?: 'Komunitas';
    $authorName = 'Seorang anggota';
    try {
      /*
      $profileStmt = $pdo->prepare("SELECT full_name FROM public.profiles WHERE id = :user_id LIMIT 1");
      $profileStmt->execute([':user_id' => $userId]);
      $profileName = trim((string) ($profileStmt->fetchColumn() ?: ''));
      */
      $profileName = trim((string) (supabaseRequest('profiles', HttpMethod::Get, [
        'select' => 'full_name',
        'id' => EQUALS($userId),
        'limit' => 1,
      ])[0]['full_name'] ?? ''));
      if ($profileName !== '') $authorName = $profileName;
    } catch (Throwable $e) {
    }

    notifyCommunityMembers(
      $communityId,
      'Postingan baru di ' . $communityName,
      $authorName . ' membagikan postingan baru di komunitas ' . $communityName . '.'
    );

    return ['success' => true, 'message' => 'Postingan berhasil dipublikasikan.'];
  } catch (Throwable $e) {
    return ['success' => false, 'message' => 'Gagal memposting: ' . $e->getMessage()];
  }
}

function toggleCommunityPostLike(string $userId, string $postId): array {
  global $pdo;

  if (empty($userId) || empty($postId)) {
    return ['success' => false, 'message' => 'Data postingan tidak valid.'];
  }

  try {
    ensureCommunityFeatureSchema();
    /*
    $postStmt = $pdo->prepare("SELECT community_id FROM public.community_posts WHERE id = :post_id");
    $postStmt->execute([':post_id' => $postId]);
    $communityId = (string) ($postStmt->fetchColumn() ?: '');
    */
    $communityId = (string) (supabaseRequest('community_posts', HttpMethod::Get, [
      'select' => 'community_id',
      'id' => EQUALS($postId),
      'limit' => 1,
    ])[0]['community_id'] ?? '');

    if ($communityId === '' || !isCommunityMember($userId, $communityId)) {
      return ['success' => false, 'message' => 'Gabung ke komunitas untuk menyukai postingan.'];
    }

    /*
    $existingStmt = $pdo->prepare("SELECT id FROM public.community_post_likes WHERE post_id = :post_id AND user_id = :user_id LIMIT 1");
    $existingStmt->execute([':post_id' => $postId, ':user_id' => $userId]);
    $existingLike = (bool) $existingStmt->fetchColumn();
    */
    $existingLike = supabaseRequest('community_post_likes', HttpMethod::Get, [
      'select' => 'id',
      'post_id' => EQUALS($postId),
      'user_id' => EQUALS($userId),
      'limit' => 1,
    ])[0];

    if ($existingLike) {
      /*
      $stmt = $pdo->prepare("DELETE FROM public.community_post_likes WHERE post_id = :post_id AND user_id = :user_id");
      $stmt->execute([':post_id' => $postId, ':user_id' => $userId]);
      */
      $mutationResponse = supabaseRequest('community_post_likes', HttpMethod::Delete, [
        'post_id' => EQUALS($postId),
        'user_id' => EQUALS($userId),
      ]);
      $liked = false;
    } else {
      /*
      $stmt = $pdo->prepare("INSERT INTO public.community_post_likes (post_id, user_id) VALUES (:post_id, :user_id)");
      $stmt->execute([':post_id' => $postId, ':user_id' => $userId]);
      */
      $mutationResponse = supabaseRequest('community_post_likes', HttpMethod::Post, [], [
        'post_id' => $postId,
        'user_id' => $userId,
      ]);
      $liked = true;
    }
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM public.community_post_likes WHERE post_id = :post_id");
    $countStmt->execute([':post_id' => $postId]);
    $likeCount = (int) $countStmt->fetchColumn();
    /*
    $updateStmt = $pdo->prepare("UPDATE public.community_posts SET like_count = :like_count WHERE id = :post_id");
    $updateStmt->execute([':like_count' => $likeCount, ':post_id' => $postId]);
    */
    $countUpdateResponse = supabaseRequest('community_posts', HttpMethod::Patch, [
      'id' => EQUALS($postId),
    ], [
      'like_count' => $likeCount,
    ])[0];
    if (!$countUpdateResponse) {
      throw new RuntimeException('Failed to update post like count.');
    }

    return ['success' => true, 'liked' => $liked, 'like_count' => $likeCount];
  } catch (Throwable $e) {
    return ['success' => false, 'message' => 'Gagal memperbarui suka: ' . $e->getMessage()];
  }
}

function addCommunityPostComment(string $userId, string $postId, string $content): array {
  global $pdo;

  $content = trim($content);

  if (empty($userId) || empty($postId) || $content === '') {
    return ['success' => false, 'message' => 'Komentar tidak boleh kosong.'];
  }

  try {
    ensureCommunityFeatureSchema();
    /*
    $postStmt = $pdo->prepare("SELECT community_id FROM public.community_posts WHERE id = :post_id");
    $postStmt->execute([':post_id' => $postId]);
    $communityId = (string) ($postStmt->fetchColumn() ?: '');
    */
    $communityId = (string) (supabaseRequest('community_posts', HttpMethod::Get, [
      'select' => 'community_id',
      'id' => EQUALS($postId),
      'limit' => 1,
    ])[0]['community_id'] ?? '');

    if ($communityId === '' || !isCommunityMember($userId, $communityId)) {
      return ['success' => false, 'message' => 'Gabung ke komunitas untuk membalas postingan.'];
    }

    /*
    $insertStmt = $pdo->prepare("
      INSERT INTO public.community_post_comments (post_id, user_id, content)
      VALUES (:post_id, :user_id, :content)
    ");
    $insertStmt->execute([':post_id' => $postId, ':user_id' => $userId, ':content' => $content]);
    */
    $commentResponse = supabaseRequest('community_post_comments', HttpMethod::Post, [], [
      'post_id' => $postId,
      'user_id' => $userId,
      'content' => $content,
    ])[0];
    if (!$commentResponse) {
      throw new RuntimeException('Failed to create comment in Supabase.');
    }

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM public.community_post_comments WHERE post_id = :post_id");
    $countStmt->execute([':post_id' => $postId]);
    $commentCount = (int) $countStmt->fetchColumn();
    /*
    $updateStmt = $pdo->prepare("UPDATE public.community_posts SET comment_count = :comment_count WHERE id = :post_id");
    $updateStmt->execute([':comment_count' => $commentCount, ':post_id' => $postId]);
    */
    $countUpdateResponse = supabaseRequest('community_posts', HttpMethod::Patch, [
      'id' => EQUALS($postId),
    ], [
      'comment_count' => $commentCount,
    ])[0];
    if (!$countUpdateResponse) {
      throw new RuntimeException('Failed to update post comment count.');
    }

    return ['success' => true, 'comment_count' => $commentCount];
  } catch (Throwable $e) {
    return ['success' => false, 'message' => 'Gagal menambahkan komentar: ' . $e->getMessage()];
  }
}

function fetchCommunityMembersDetailed(string $communityId): array {
  try {

    /*
  $stmt = $pdo->prepare("SELECT p.id, p.full_name, p.avatar_url, p.eco_score, cm.joined_at, COALESCE(cm.role, 'member') AS role FROM public.community_members cm JOIN public.profiles p ON p.id=cm.user_id WHERE cm.community_id=:community_id ORDER BY CASE WHEN cm.role='owner' THEN 0 ELSE 1 END, p.eco_score DESC NULLS LAST, cm.joined_at ASC");
  */
    $rows = supabaseRequestRPC('f_get_community_members_with_profiles', HttpMethod::Get, [
      'p_community_id' => $communityId,
    ]);
    $members = array_map(function (array $row): array {
      return [
        'id' => $row['profile_id'] ?? $row['user_id'] ?? null,
        'full_name' => $row['full_name'] ?? null,
        'avatar_url' => $row['avatar_url'] ?? null,
        'eco_score' => $row['eco_score'] ?? null,
        'joined_at' => $row['joined_at'] ?? null,
        'role' => $row['role'] ?? 'member',
      ];
    }, $rows);

    usort($members, function (array $a, array $b): int {
      $ownerOrder = ($a['role'] === 'owner' ? 0 : 1) <=> ($b['role'] === 'owner' ? 0 : 1);
      if ($ownerOrder !== 0) {
        return $ownerOrder;
      }

      $aScore = $a['eco_score'] ?? null;
      $bScore = $b['eco_score'] ?? null;
      if (($aScore === null) !== ($bScore === null)) {
        return $aScore === null ? 1 : -1;
      }
      $scoreOrder = (int) $bScore <=> (int) $aScore;
      return $scoreOrder !== 0
        ? $scoreOrder
        : strcmp((string) ($a['joined_at'] ?? ''), (string) ($b['joined_at'] ?? ''));
    });

    return $members;
  } catch (Throwable $e) {
    return [];
  }
}

function fetchCommunityEvents(string $communityId): array {
  ensureCommunityFeatureSchema();
  try {
    $events = supabaseRequestRPC('f_get_community_events_with_counts', HttpMethod::Get, [
      'p_community_id' => $communityId,
    ]);
    return $events;
  } catch (Throwable $e) {
    return [];
  }
}

function createCommunityEvent(string $userId, string $communityId, array $payload): array {
  $community = fetchCommunityById($communityId);
  if (!$community || !isCommunityOwner($userId, $community)) return ['success' => false, 'message' => 'Hanya pemilik yang dapat membuat event.'];
  $title = trim((string) ($payload['title'] ?? ''));
  if ($title === '') return ['success' => false, 'message' => 'Nama event wajib diisi.'];
  try {
    ensureCommunityFeatureSchema();
    $eventDate = trim((string) ($payload['event_date'] ?? '')) ?: null;
    /*
    $stmt = $pdo->prepare("INSERT INTO public.community_events (community_id,title,description,location,event_date,image,created_by) VALUES (:community_id,:title,:description,:location,:event_date,:image,:created_by)");
    $stmt->execute([':community_id' => $communityId, ':title' => $title, ':description' => trim((string)($payload['description'] ?? '')) ?: null, ':location' => trim((string)($payload['location'] ?? '')) ?: null, ':event_date' => $eventDate, ':image' => trim((string)($payload['image'] ?? '')) ?: null, ':created_by' => $userId]);
    */
    $createdEvent = supabaseRequest('community_events', HttpMethod::Post, [], [
      'community_id' => $communityId,
      'title' => $title,
      'description' => trim((string) ($payload['description'] ?? '')) ?: null,
      'location' => trim((string) ($payload['location'] ?? '')) ?: null,
      'event_date' => $eventDate,
      'image' => trim((string) ($payload['image'] ?? '')) ?: null,
      'created_by' => $userId,
    ])[0];
    if (!$createdEvent) {
      throw new RuntimeException('Failed to create community event in Supabase.');
    }

    $communityName = trim((string) ($community['name'] ?? 'Komunitas')) ?: 'Komunitas';
    $eventMessage = 'Event baru "' . $title . '" telah dibuat di komunitas ' . $communityName . '.';
    if ($eventDate) {
      $eventMessage .= ' Jadwal: ' . date('d M Y H:i', strtotime($eventDate)) . '.';
    }

    notifyCommunityMembers($communityId, 'Event baru: ' . $title, $eventMessage);

    return ['success' => true, 'message' => 'Event berhasil dibuat.'];
  } catch (Throwable $e) {
    return ['success' => false, 'message' => 'Gagal membuat event: ' . $e->getMessage()];
  }
}

function joinCommunityEvent(string $userId, string $eventId): array {
  global $pdo;
  if (empty($userId) || empty($eventId)) return ['success' => false, 'message' => 'Data event tidak valid.'];
  try {
    ensureCommunityFeatureSchema();
    /*
    $stmt = $pdo->prepare("SELECT community_id FROM public.community_events WHERE id=:event_id");
    $stmt->execute([':event_id' => $eventId]);
    $communityId = $stmt->fetchColumn();
    */
    $communityId = supabaseRequest('community_events', HttpMethod::Get, [
      'select' => 'community_id',
      'id' => EQUALS($eventId),
      'limit' => 1,
    ])[0]['community_id'];
    if (!$communityId || !isCommunityMember($userId, (string)$communityId)) return ['success' => false, 'message' => 'Gabung ke komunitas sebelum mengikuti event.'];
    $insert = $pdo->prepare("INSERT INTO public.community_event_participants (event_id,user_id) VALUES (:event_id,:user_id) ON CONFLICT (event_id,user_id) DO NOTHING");
    $insert->execute([':event_id' => $eventId, ':user_id' => $userId]);
    return ['success' => true, 'message' => 'Anda terdaftar sebagai peserta event.'];
  } catch (Throwable $e) {
    return ['success' => false, 'message' => 'Gagal mendaftar event: ' . $e->getMessage()];
  }
}

function removeCommunityMember(string $ownerId, string $communityId, string $memberId): array {
  global $pdo;

  $community = fetchCommunityById($communityId);
  if (!$community || !isCommunityOwner($ownerId, $community)) return ['success' => false, 'message' => 'Hanya pemilik yang dapat mengelola anggota.'];
  if ($memberId === $ownerId) return ['success' => false, 'message' => 'Pemilik tidak dapat menghapus dirinya sendiri.'];
  try {
    /*
    $stmt = $pdo->prepare("DELETE FROM public.community_members WHERE community_id=:community_id AND user_id=:member_id");
    $stmt->execute([':community_id' => $communityId, ':member_id' => $memberId]);
    */
    $deletedMembership = supabaseRequest('community_members', HttpMethod::Delete, [
      'community_id' => EQUALS($communityId),
      'user_id' => EQUALS($memberId),
    ])[0];
    if (!$deletedMembership) {
      throw new RuntimeException('Failed to remove community member.');
    }
    $pdo->prepare("UPDATE public.communities SET member_count=GREATEST(COALESCE(member_count,0)-1,0) WHERE id=:community_id")->execute([':community_id' => $communityId]);
    return ['success' => true, 'message' => 'Anggota berhasil dihapus dari komunitas.'];
  } catch (Throwable $e) {
    return ['success' => false, 'message' => 'Gagal menghapus anggota: ' . $e->getMessage()];
  }
}

function fetchOwnedCommunitiesByUser(string $userId): array {
  if (empty($userId)) return [];

  try {
    /*
    $stmt = $pdo->prepare("
      SELECT c.id, c.name, c.description, c.city, c.image, c.caption,
             c.tags, c.created_at, c.owner_id, 'owner' AS role,
             COALESCE(c.member_count, 0) AS member_count
      FROM public.communities c WHERE c.owner_id = :user_id
      ORDER BY c.created_at DESC
    ");
    $stmt->execute([':user_id' => $userId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    */
    $rows = supabaseRequest('communities', HttpMethod::Get, [
      'select' => 'id,name,description,city,image,caption,tags,created_at,owner_id,member_count',
      'owner_id' => EQUALS($userId),
      'order' => 'created_at.desc',
    ]);
    foreach ($rows as &$row) {
      $row['role'] = 'owner';
    }
    unset($row);
    return array_map('formatCommunityRow', $rows);
  } catch (Throwable $e) {
    return [];
  }
}

function notifyCommunityMembers(string $communityId, string $title, string $message): bool {
  global $pdo;

  if (empty($communityId)) return false;

  try {
    ensureCommunityFeatureSchema();
    $stmt = $pdo->prepare("
      INSERT INTO public.notifications (user_id, title, message, is_read)
      SELECT cm.user_id, :title, :message, false
      FROM public.community_members cm
      WHERE cm.community_id = :community_id
        AND cm.user_id IS NOT NULL
    ");
    $stmt->execute([
      ':community_id' => $communityId,
      ':title' => $title,
      ':message' => $message,
    ]);
    return true;
  } catch (Throwable $e) {
    return false;
  }
}
