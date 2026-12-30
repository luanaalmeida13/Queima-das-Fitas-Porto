<?php
/* Vai buscar todas as avaliações de eventos e barracas para a tabela */
function db_getAllRatings(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            re.id, re.score, re.comment, re.created_at, re.state,
            u.name AS user_name, u.profile_pic,
            e.name AS target_name,
            'evento' AS type,
            re.event_id AS target_id
        FROM rating_events re
        JOIN user u  ON u.id = re.user_id
        JOIN event e ON e.id = re.event_id
        UNION ALL
        SELECT
            rt.id, rt.score, rt.comment, rt.created_at, rt.state,
            u.name AS user_name, u.profile_pic,
            t.name AS target_name,
            'barraca' AS type,
            rt.tent_id AS target_id
        FROM rating_tent rt
        JOIN user u  ON u.id = rt.user_id
        JOIN tent t  ON t.id = rt.tent_id
        ORDER BY created_at DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar as estatísticas gerais das avaliações */
function db_getRatingsStats(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            (SELECT COUNT(*) FROM rating_events WHERE state = 1) +
            (SELECT COUNT(*) FROM rating_tent   WHERE state = 1) AS total,
            (SELECT COUNT(*) FROM rating_events WHERE state = 1) AS total_eventos,
            (SELECT COUNT(*) FROM rating_tent   WHERE state = 1) AS total_barracas,
            ROUND((
                SELECT (SUM(re.score) + SUM(rt.score)) /
                       (COUNT(re.id)  + COUNT(rt.id))
                FROM rating_events re, rating_tent rt
                WHERE re.state = 1 AND rt.state = 1
            ), 1) AS media_geral
    ");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Atualiza o estado de uma avaliação de evento */
function db_setRatingEventState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE rating_events SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}

/* Atualiza o estado de uma avaliação de barraca */
function db_setRatingTentState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE rating_tent SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}
/* Vai buscar uma avaliação de evento pelo id com dados completos */
function db_getRatingEventById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("
        SELECT re.id, re.score, re.comment, re.created_at, re.state,
               u.id AS user_id, u.name AS user_name, u.email, u.profile_pic,
               e.id AS target_id, e.name AS target_name, e.date_time, e.location,
               et.name AS type_name, 'evento' AS type
        FROM rating_events re
        JOIN user u         ON u.id  = re.user_id
        JOIN event e        ON e.id  = re.event_id
        JOIN event_type et  ON et.id = e.event_type_id
        WHERE re.id = :id
    ");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Vai buscar uma avaliação de barraca pelo id com dados completos */
function db_getRatingTentById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("
        SELECT rt.id, rt.score, rt.comment, rt.created_at, rt.state,
               u.id AS user_id, u.name AS user_name, u.email, u.profile_pic,
               t.id AS target_id, t.name AS target_name, NULL AS date_time, t.location,
               'Barraca' AS type_name, 'barraca' AS type
        FROM rating_tent rt
        JOIN user u ON u.id = rt.user_id
        JOIN tent t ON t.id = rt.tent_id
        WHERE rt.id = :id
    ");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Vai buscar todos os ids de avaliações de eventos ordenados por data */
function db_getRatingEventIds(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id FROM rating_events ORDER BY created_at DESC");
    return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'id');
}

/* Vai buscar todos os ids de avaliações de barracas ordenados por data */
function db_getRatingTentIds(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id FROM rating_tent ORDER BY created_at DESC");
    return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'id');
}
?>