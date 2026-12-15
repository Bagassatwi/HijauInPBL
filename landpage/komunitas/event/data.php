<?php

function loadCommunityEventDetail(PDO $pdo, string $eventId): ?array {
    if ($eventId === '') {
        return null;
    }

    try {
        $eventStmt = $pdo->prepare("
            SELECT ce.id, ce.title, ce.description, ce.location, ce.event_date, ce.image,
                   c.id AS community_id, c.name AS community_name, c.city AS community_city,
                   owner.full_name AS coordinator_name, owner.avatar_url AS coordinator_avatar,
                   (SELECT COUNT(*) FROM public.community_event_participants cep WHERE cep.event_id = ce.id) AS participant_count
            FROM public.community_events ce
            JOIN public.communities c ON c.id = ce.community_id
            LEFT JOIN public.profiles owner ON owner.id = ce.created_by
            WHERE ce.id = :event_id
            LIMIT 1
        ");
        $eventStmt->execute([':event_id' => $eventId]);

        return $eventStmt->fetch(PDO::FETCH_ASSOC) ?: null;
    } catch (Throwable $error) {
        error_log('Failed to load community event: ' . $error->getMessage());
        return null;
    }
}
