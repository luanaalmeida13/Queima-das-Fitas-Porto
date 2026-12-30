<?php
/* Vai buscar um evento pelo id com tipo e barraca */
function db_getEventById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("
        SELECT e.*, et.name AS tipo_nome, t.name AS barraca_nome
        FROM event e
        JOIN event_type et ON et.id = e.event_type_id
        LEFT JOIN tent t ON t.id = e.tent_id
        WHERE e.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Vai buscar um evento pelo id com o nome do tipo (para edição) */
function db_getEventByIdForEdit(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("
        SELECT e.*, et.name AS type_name
        FROM event e
        JOIN event_type et ON et.id = e.event_type_id
        WHERE e.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Vai buscar todos os eventos com tipo e rating médio */
function db_getAllEvents(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT e.id, e.name, e.date_time, e.location, e.event_type_id, e.state,
               et.name AS type_name,
               COALESCE(ROUND(AVG(re.score), 1), 0) AS avg_rating
        FROM event e
        JOIN event_type et ON et.id = e.event_type_id
        LEFT JOIN rating_events re ON re.event_id = e.id AND re.state = 1
        WHERE e.state = 1
        GROUP BY e.id, e.name, e.date_time, e.location, e.event_type_id, e.state, et.name
        ORDER BY e.date_time ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar todos os eventos com o tipo ordenados por data */
function db_getEventos(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT e.*, et.name AS tipo,
               COALESCE(ROUND(AVG(re.score), 1), 0) AS avg_rating
        FROM event e
        JOIN event_type et ON et.id = e.event_type_id
        LEFT JOIN rating_events re ON re.event_id = e.id AND re.state = 1
        WHERE e.state = 1
        GROUP BY e.id
        ORDER BY e.date_time
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar todos os tipos de evento */
function db_getEventTypes(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id, name FROM event_type ORDER BY name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar os dias distintos com eventos */
function db_getEventDays(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT DISTINCT DATE(date_time) AS day
        FROM event ORDER BY day ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar todas as barracas */
function db_getAllTentsSelect(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id, name FROM tent ORDER BY name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar os artistas de um evento */
function db_getEventArtists(PDO $pdo, int $eventId): array {
    $stmt = $pdo->prepare("
        SELECT a.* FROM artist a
        JOIN event_artist ea ON ea.artist_id = a.id
        WHERE ea.event_id = ?
    ");
    $stmt->execute([$eventId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar o rating de um evento */
function db_getEventRating(PDO $pdo, int $eventId): array {
    $stmt = $pdo->prepare("
        SELECT AVG(score) AS media, COUNT(*) AS total
        FROM rating_events WHERE event_id = ? AND state = 1
    ");
    $stmt->execute([$eventId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Atualiza um evento */
function db_updateEvent(PDO $pdo, int $id, array $data): void {
    $stmt = $pdo->prepare("
        UPDATE event
        SET name          = :name,
            description   = :description,
            date_time     = :date_time,
            location      = :location,
            event_type_id = :event_type_id,
            tent_id       = :tent_id,
            image         = :image
        WHERE id = :id
    ");
    $stmt->execute([
        ':name'          => $data['name'],
        ':description'   => $data['description'],
        ':date_time'     => $data['date_time'],
        ':location'      => $data['location'],
        ':event_type_id' => $data['event_type_id'],
        ':tent_id'       => $data['tent_id'] ?: null,
        ':image'         => $data['image'],
        ':id'            => $id,
    ]);
}

/* Atualiza o estado de um evento */
function db_setEventState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE event SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}

/* Insere um novo evento */
function db_createEvent(PDO $pdo, array $data): int {
    $stmt = $pdo->prepare("
        INSERT INTO event (name, description, date_time, location, event_type_id, tent_id, image, state)
        VALUES (:name, :description, :date_time, :location, :event_type_id, :tent_id, :image, 1)
    ");
    $stmt->execute([
        ':name'          => $data['name'],
        ':description'   => $data['description'],
        ':date_time'     => $data['date_time'],
        ':location'      => $data['location'],
        ':event_type_id' => $data['event_type_id'],
        ':tent_id'       => $data['tent_id'] ?: null,
        ':image'         => $data['image'],
    ]);
    return (int) $pdo->lastInsertId();
}

function db_getEvents(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT e.*, et.name AS tipo,
               COALESCE(ROUND(AVG(re.score), 1), 0) AS avg_rating
        FROM event e
        JOIN event_type et ON et.id = e.event_type_id
        LEFT JOIN rating_events re ON re.event_id = e.id AND re.state = 1
        WHERE e.state = 1
        GROUP BY e.id
        ORDER BY e.date_time
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar a média global de ratings apenas de eventos activos */
function db_getGlobalAvgRating(PDO $pdo): string {
    $stmt = $pdo->query("
        SELECT ROUND(AVG(re.score), 1) AS media
        FROM rating_events re
        JOIN event e ON e.id = re.event_id
        WHERE e.state = 1 AND re.state = 1
    ");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['media'] !== null ? number_format((float)$row['media'], 1) : '—';
}
/* Vai buscar todos os eventos para a tabela de gestão (inclui inativos) */
function db_getAllEventsForAdmin(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT e.id, e.name, e.date_time, e.location, e.event_type_id, e.state,
               et.name AS type_name,
               COALESCE(ROUND(AVG(re.score), 1), 0) AS avg_rating
        FROM event e
        JOIN event_type et ON et.id = e.event_type_id
        LEFT JOIN rating_events re ON re.event_id = e.id AND re.state = 1
        GROUP BY e.id, e.name, e.date_time, e.location, e.event_type_id, e.state, et.name
        ORDER BY e.date_time ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>