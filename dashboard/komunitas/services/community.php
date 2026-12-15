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

function fetchCommunitySupabaseRows(string $endpoint, array $params): array {
  $rows = [];
  $limit = 1000;

  for ($offset = 0; ; $offset += $limit) {
    $page = supabaseRequest($endpoint, HttpMethod::Get, array_merge([
      'order' => 'id.asc',
    ], $params, [
      'limit' => $limit,
      'offset' => $offset,
    ]));
    if (!is_array($page) || ($page !== [] && !array_is_list($page))) {
      throw new RuntimeException('Invalid response from Supabase while reading ' . $endpoint . '.');
    }

    foreach ($page as $row) {
      $rows[] = $row;
    }
    if (count($page) < $limit) {
      return $rows;
    }
  }
}

function fetchPopularCommunities(int $limit = 5): array {
  try {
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
  $summary = [
    'joined_count' => 0,
    'total_members' => 0,
  ];

  try {
    $members = fetchCommunitySupabaseRows('community_members', [
      'select' => 'user_id',
    ]);
    $summary['total_members'] = count($members);
    if ($userId !== '') {
      foreach ($members as $member) {
        if ((string) ($member['user_id'] ?? '') === $userId) {
          $summary['joined_count']++;
        }
      }
    }
  } catch (Throwable $e) {
    return $summary;
  }

  return $summary;
}

function fetchCommunityWeeklyActivity(): array {
  $dayMap = ['Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab', 'Sun' => 'Min'];
  $result = [];

  try {
    $rows = fetchCommunitySupabaseRows('community_posts', [
      'select' => 'created_at',
      'created_at' => 'gte.' . gmdate('Y-m-d\TH:i:s\Z', time() - 7 * 86400),
    ]);
    $dataByDay = [];

    foreach ($rows as $row) {
      $createdAt = (string) ($row['created_at'] ?? '');
      if ($createdAt === '') {
        continue;
      }
      $timestamp = strtotime($createdAt);
      if ($timestamp === false) {
        continue;
      }
      $label = gmdate('D', $timestamp);
      $dataByDay[$label] = ($dataByDay[$label] ?? 0) + 1;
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

  try {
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
    $membership = supabaseRequest('community_members', HttpMethod::Get, [
      'select' => 'id',
      'user_id' => EQUALS($userId),
      'community_id' => EQUALS($communityId),
      'limit' => 1,
    ])[0];

    if ($membership) {
      return ['success' => true, 'message' => 'Anda sudah tergabung di komunitas ini.'];
    }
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

function isCommunityOwner(string $userId, array $community): bool {
  return !empty($userId) && (string) ($community['owner_id'] ?? '') === (string) $userId;
}

function isCommunityMember(string $userId, string $communityId): bool {
  if (empty($userId) || empty($communityId)) return false;
  try {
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
  if (empty($userId) || empty($postId)) {
    return ['success' => false, 'message' => 'Data postingan tidak valid.'];
  }

  try {
    $communityId = (string) (supabaseRequest('community_posts', HttpMethod::Get, [
      'select' => 'community_id',
      'id' => EQUALS($postId),
      'limit' => 1,
    ])[0]['community_id'] ?? '');

    if ($communityId === '' || !isCommunityMember($userId, $communityId)) {
      return ['success' => false, 'message' => 'Gabung ke komunitas untuk menyukai postingan.'];
    }
    $existingLike = supabaseRequest('community_post_likes', HttpMethod::Get, [
      'select' => 'id',
      'post_id' => EQUALS($postId),
      'user_id' => EQUALS($userId),
      'limit' => 1,
    ])[0];

    if ($existingLike) {
      $mutationResponse = supabaseRequest('community_post_likes', HttpMethod::Delete, [
        'post_id' => EQUALS($postId),
        'user_id' => EQUALS($userId),
      ]);
      $liked = false;
    } else {
      $mutationResponse = supabaseRequest('community_post_likes', HttpMethod::Post, [], [
        'post_id' => $postId,
        'user_id' => $userId,
      ]);
      $liked = true;
    }
    if (!is_array($mutationResponse) || $mutationResponse === [] || !array_is_list($mutationResponse)) {
      throw new RuntimeException('Failed to update post like in Supabase.');
    }

    $likeRows = fetchCommunitySupabaseRows('community_post_likes', [
      'select' => 'id',
      'post_id' => EQUALS($postId),
    ]);
    $likeCount = count($likeRows);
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
  $content = trim($content);

  if (empty($userId) || empty($postId) || $content === '') {
    return ['success' => false, 'message' => 'Komentar tidak boleh kosong.'];
  }

  try {
    $communityId = (string) (supabaseRequest('community_posts', HttpMethod::Get, [
      'select' => 'community_id',
      'id' => EQUALS($postId),
      'limit' => 1,
    ])[0]['community_id'] ?? '');

    if ($communityId === '' || !isCommunityMember($userId, $communityId)) {
      return ['success' => false, 'message' => 'Gabung ke komunitas untuk membalas postingan.'];
    }
    $commentResponse = supabaseRequest('community_post_comments', HttpMethod::Post, [], [
      'post_id' => $postId,
      'user_id' => $userId,
      'content' => $content,
    ])[0];
    if (!$commentResponse) {
      throw new RuntimeException('Failed to create comment in Supabase.');
    }

    $commentRows = fetchCommunitySupabaseRows('community_post_comments', [
      'select' => 'id',
      'post_id' => EQUALS($postId),
    ]);
    $commentCount = count($commentRows);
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
    $eventDate = trim((string) ($payload['event_date'] ?? '')) ?: null;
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
  if (empty($userId) || empty($eventId)) return ['success' => false, 'message' => 'Data event tidak valid.'];
  try {
    $communityId = supabaseRequest('community_events', HttpMethod::Get, [
      'select' => 'community_id',
      'id' => EQUALS($eventId),
      'limit' => 1,
    ])[0]['community_id'];
    if (!$communityId || !isCommunityMember($userId, (string)$communityId)) return ['success' => false, 'message' => 'Gabung ke komunitas sebelum mengikuti event.'];
    $participants = supabaseRequest('community_event_participants', HttpMethod::Post, [
      'on_conflict' => 'event_id,user_id',
    ], [
      'event_id' => $eventId,
      'user_id' => $userId,
    ], Prefers::upsertRepresent);
    if (!is_array($participants) || $participants === [] || !array_is_list($participants)) {
      throw new RuntimeException('Failed to register for community event in Supabase.');
    }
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
  if (empty($communityId)) return false;

  try {
    $members = fetchCommunitySupabaseRows('community_members', [
      'select' => 'user_id',
      'community_id' => EQUALS($communityId),
    ]);

    $notifications = [];
    foreach ($members as $member) {
      $memberId = (string) ($member['user_id'] ?? '');
      if ($memberId !== '') {
        $notifications[] = [
          'user_id' => $memberId,
          'title' => $title,
          'message' => $message,
          'is_read' => false,
        ];
      }
    }

    foreach (array_chunk($notifications, 500) as $batch) {
      $inserted = supabaseRequest('notifications', HttpMethod::Post, [], $batch);
      if (!is_array($inserted) || !array_is_list($inserted) || count($inserted) !== count($batch)) {
        throw new RuntimeException('Failed to notify community members through Supabase.');
      }
    }

    return true;
  } catch (Throwable $e) {
    return false;
  }
}
