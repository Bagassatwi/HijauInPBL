<?php

function loadCommunityDirectoryPage(PDO $pdo, string $searchTerm, int $page, int $pageSize): array {
  $searchSql = '';
  $searchParams = [];
  $currentPage = max(1, $page);
  $totalCommunities = 0;
  $communities = [];
  $loadError = false;

  if ($searchTerm !== '') {
    $searchSql = "
      WHERE c.name ILIKE :search_name
         OR COALESCE(c.city, '') ILIKE :search_city
         OR COALESCE(c.description, '') ILIKE :search_description
         OR COALESCE(c.caption, '') ILIKE :search_caption
    ";
    $searchPattern = '%' . $searchTerm . '%';
    $searchParams = [
      ':search_name' => $searchPattern,
      ':search_city' => $searchPattern,
      ':search_description' => $searchPattern,
      ':search_caption' => $searchPattern,
    ];
  }

  try {
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM public.communities c $searchSql");
    $countStmt->execute($searchParams);
    $totalCommunities = (int) $countStmt->fetchColumn();
    $totalPages = max(1, (int) ceil($totalCommunities / $pageSize));
    $currentPage = min($currentPage, $totalPages);

    $communityStmt = $pdo->prepare("
      SELECT
        c.id, c.name, c.description, c.city, c.image, c.tags,
        GREATEST(
          COALESCE(c.member_count, 0),
          (SELECT COUNT(*) FROM public.community_members cm WHERE cm.community_id = c.id)
        ) AS member_count,
        (
          SELECT COUNT(*)
          FROM public.eco_actions ea
          WHERE ea.status = 'verified'
            AND EXISTS (
              SELECT 1
              FROM public.community_members cm
              WHERE cm.community_id = c.id AND cm.user_id = ea.user_id
            )
        ) AS action_count
      FROM public.communities c
      $searchSql
      ORDER BY c.created_at DESC NULLS LAST, c.name ASC
      LIMIT :limit OFFSET :offset
    ");
    foreach ($searchParams as $key => $value) {
      $communityStmt->bindValue($key, $value, PDO::PARAM_STR);
    }
    $communityStmt->bindValue(':limit', $pageSize, PDO::PARAM_INT);
    $communityStmt->bindValue(':offset', ($currentPage - 1) * $pageSize, PDO::PARAM_INT);
    $communityStmt->execute();
    $communities = $communityStmt->fetchAll(PDO::FETCH_ASSOC);
  } catch (Throwable $error) {
    error_log('Failed to load all communities: ' . $error->getMessage());
    $loadError = true;
  }

  return [
    'items' => $communities,
    'total' => $totalCommunities,
    'page' => $currentPage,
    'load_error' => $loadError,
  ];
}

function loadCommunityEventDirectoryPage(PDO $pdo, string $searchTerm, int $page, int $pageSize): array {
  $searchSql = '';
  $searchParams = [];
  $currentPage = max(1, $page);
  $totalEvents = 0;
  $events = [];
  $loadError = false;

  if ($searchTerm !== '') {
    $searchSql = "
      AND (
        ce.title ILIKE :search_title
        OR COALESCE(ce.description, '') ILIKE :search_description
        OR COALESCE(ce.location, '') ILIKE :search_location
        OR c.name ILIKE :search_community
        OR COALESCE(c.city, '') ILIKE :search_city
      )
    ";
    $searchPattern = '%' . $searchTerm . '%';
    $searchParams = [
      ':search_title' => $searchPattern,
      ':search_description' => $searchPattern,
      ':search_location' => $searchPattern,
      ':search_community' => $searchPattern,
      ':search_city' => $searchPattern,
    ];
  }

  try {
    $countStmt = $pdo->prepare("
      SELECT COUNT(*)
      FROM public.community_events ce
      JOIN public.communities c ON c.id = ce.community_id
      WHERE ce.event_date >= NOW()
      $searchSql
    ");
    $countStmt->execute($searchParams);
    $totalEvents = (int) $countStmt->fetchColumn();
    $totalPages = max(1, (int) ceil($totalEvents / $pageSize));
    $currentPage = min($currentPage, $totalPages);

    $eventStmt = $pdo->prepare("
      SELECT ce.id, ce.title, ce.description, ce.location, ce.event_date, ce.image,
             c.name AS community_name, c.city AS community_city,
             (
               SELECT COUNT(*)
               FROM public.community_event_participants cep
               WHERE cep.event_id = ce.id
             ) AS participant_count
      FROM public.community_events ce
      JOIN public.communities c ON c.id = ce.community_id
      WHERE ce.event_date >= NOW()
      $searchSql
      ORDER BY ce.event_date ASC, ce.created_at DESC
      LIMIT :limit OFFSET :offset
    ");
    foreach ($searchParams as $key => $value) {
      $eventStmt->bindValue($key, $value, PDO::PARAM_STR);
    }
    $eventStmt->bindValue(':limit', $pageSize, PDO::PARAM_INT);
    $eventStmt->bindValue(':offset', ($currentPage - 1) * $pageSize, PDO::PARAM_INT);
    $eventStmt->execute();
    $events = $eventStmt->fetchAll(PDO::FETCH_ASSOC);
  } catch (Throwable $error) {
    error_log('Failed to load upcoming community events: ' . $error->getMessage());
    $loadError = true;
  }

  return [
    'items' => $events,
    'total' => $totalEvents,
    'page' => $currentPage,
    'load_error' => $loadError,
  ];
}
