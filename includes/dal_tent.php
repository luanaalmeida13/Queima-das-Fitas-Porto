<?php
/* Vai buscar todas as barracas para a tabela */
function db_getAllTents(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            t.id,
            t.name,
            t.location,
            t.opening_time,
            t.closing_time,
            t.image,
            t.state,
            f.name    AS faculty_name,
            f.acronym AS faculty_acronym,
            f.color   AS faculty_color,
            COALESCE(ROUND(AVG(rt.score), 1), 0) AS avg_rating
        FROM tent t
        JOIN faculty f ON f.id = t.faculty_id
        LEFT JOIN rating_tent rt ON rt.tent_id = t.id AND rt.state = 1
        GROUP BY t.id, t.name, t.location, t.opening_time, t.closing_time, t.image, t.state,
                 f.name, f.acronym, f.color
        ORDER BY f.acronym ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar uma barraca pelo id */
function db_getTentById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("
        SELECT t.*, f.name AS faculty_name, f.acronym AS faculty_acronym
        FROM tent t
        JOIN faculty f ON f.id = t.faculty_id
        WHERE t.id = :id
    ");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Vai buscar os eventos associados a uma barraca */
function db_getTentEvents(PDO $pdo, int $tentId): array {
    $stmt = $pdo->prepare("
        SELECT e.*, et.name AS tipo_nome
        FROM event e
        JOIN event_type et ON et.id = e.event_type_id
        WHERE e.tent_id = ?
        ORDER BY e.date_time ASC
    ");
    $stmt->execute([$tentId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar o rating de uma barraca */
function db_getTentRating(PDO $pdo, int $tentId): array {
    $stmt = $pdo->prepare("
        SELECT AVG(score) AS media, COUNT(*) AS total
        FROM rating_tent WHERE tent_id = ? AND state = 1
    ");
    $stmt->execute([$tentId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Atualiza o estado de uma barraca */
function db_setTentState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE tent SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}

/* Atualiza os dados de uma barraca */
function db_updateTent(PDO $pdo, int $id, array $data): void {
    $stmt = $pdo->prepare("
        UPDATE tent
        SET name         = :name,
            faculty_id   = :faculty_id,
            location     = :location,
            opening_time = :opening_time,
            closing_time = :closing_time,
            description  = :description,
            image        = :image
        WHERE id = :id
    ");
    $stmt->execute([
        ':name'         => $data['name'],
        ':faculty_id'   => $data['faculty_id'],
        ':location'     => $data['location'],
        ':opening_time' => $data['opening_time'],
        ':closing_time' => $data['closing_time'],
        ':description'  => $data['description'],
        ':image'        => $data['image'],
        ':id'           => $id,
    ]);
}

/* Insere uma nova barraca */
function db_createTent(PDO $pdo, array $data): int {
    $stmt = $pdo->prepare("
        INSERT INTO tent (name, faculty_id, location, opening_time, closing_time, description, image, state)
        VALUES (:name, :faculty_id, :location, :opening_time, :closing_time, :description, :image, 1)
    ");
    $stmt->execute([
        ':name'         => $data['name'],
        ':faculty_id'   => $data['faculty_id'],
        ':location'     => $data['location'],
        ':opening_time' => $data['opening_time'],
        ':closing_time' => $data['closing_time'],
        ':description'  => $data['description'],
        ':image'        => $data['image'],
    ]);
    return (int) $pdo->lastInsertId();
}

/* Vai buscar todas as faculdades */
function db_getAllFaculties(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id, name, acronym FROM faculty ORDER BY acronym ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function db_getBarracasPublic(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            t.id,
            t.name,
            t.location,
            t.opening_time,
            t.closing_time,
            t.image,
            t.state,
            f.name    AS fac_name,
            f.acronym AS acronym,
            f.color   AS color,
            COALESCE(ROUND(AVG(rt.score), 1), 0) AS avg_rating
        FROM tent t
        JOIN faculty f ON f.id = t.faculty_id
        LEFT JOIN rating_tent rt ON rt.tent_id = t.id AND rt.state = 1
        WHERE t.state = 1
        GROUP BY t.id, t.name, t.location, t.opening_time, t.closing_time, t.image, t.state,
                 f.name, f.acronym, f.color
        ORDER BY f.acronym ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function db_getMediaGlobalBarracas(PDO $pdo): float {
    $stmt = $pdo->query("
        SELECT ROUND(AVG(rt.score), 1) AS media
        FROM rating_tent rt
        JOIN tent t ON t.id = rt.tent_id
        WHERE t.state = 1 AND rt.state = 1
    ");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return (float) ($row['media'] ?? 0);
}

function db_getBarracasStats(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            (SELECT COUNT(*) FROM tent WHERE state = 1) AS total_barracas,
            (SELECT COUNT(DISTINCT DATE(date_time)) FROM event WHERE state = 1) AS total_noites,
            (SELECT MIN(opening_time) FROM tent WHERE state = 1) AS abertura_mais_cedo,
            (SELECT MAX(closing_time) FROM tent WHERE state = 1) AS encerramento_mais_tarde,
            ROUND((
                SELECT AVG(rt.score) FROM rating_tent rt
                JOIN tent t ON t.id = rt.tent_id
                WHERE t.state = 1 AND rt.state = 1
            ), 1) AS media_global
    ");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

?>