<?php
/* Vai buscar um artista pelo id */
function db_getArtistById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("SELECT * FROM artist WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Vai buscar os concertos de um artista */
function db_getArtistConcerts(PDO $pdo, int $artistId): array {
    $stmt = $pdo->prepare("
        SELECT e.*
        FROM event e
        JOIN event_artist ea ON ea.event_id = e.id
        WHERE ea.artist_id = ?
        ORDER BY e.date_time ASC
    ");
    $stmt->execute([$artistId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar todos os artistas para a tabela */
function db_getAllArtists(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            a.id, a.name, a.genre, a.country, a.image, a.state,
            COUNT(ea.event_id) AS event_count
        FROM artist a
        LEFT JOIN event_artist ea ON ea.artist_id = a.id
        GROUP BY a.id, a.name, a.genre, a.country, a.image, a.state
        ORDER BY a.name ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Atualiza o estado de um artista */
function db_setArtistState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE artist SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}

/* Vai buscar os ids dos eventos associados a um artista */
function db_getArtistEventIds(PDO $pdo, int $artistId): array {
    $stmt = $pdo->prepare("SELECT event_id FROM event_artist WHERE artist_id = ?");
    $stmt->execute([$artistId]);
    return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'event_id');
}

/* Vai buscar todos os concertos */
function db_getAllConcerts(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT id, name FROM event
        WHERE event_type_id = 2 AND state = 1
        ORDER BY date_time ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Atualiza os dados de um artista */
function db_updateArtist(PDO $pdo, int $id, array $data): void {
    $stmt = $pdo->prepare("
        UPDATE artist
        SET name      = :name,
            genre     = :genre,
            country   = :country,
            biography = :biography,
            image     = :image
        WHERE id = :id
    ");
    $stmt->execute([
        ':name'      => $data['name'],
        ':genre'     => $data['genre'],
        ':country'   => $data['country'],
        ':biography' => $data['biography'],
        ':image'     => $data['image'],
        ':id'        => $id,
    ]);
}

/* Apaga todas as associações de eventos de um artista */
function db_deleteArtistEvents(PDO $pdo, int $artistId): void {
    $pdo->prepare("DELETE FROM event_artist WHERE artist_id = ?")
        ->execute([$artistId]);
}

/* Associa um evento a um artista */
function db_insertArtistEvent(PDO $pdo, int $eventId, int $artistId): void {
    $pdo->prepare("INSERT INTO event_artist (event_id, artist_id) VALUES (?, ?)")
        ->execute([$eventId, $artistId]);
}

function db_getTotalConcertos(PDO $pdo): int {
    $stmt = $pdo->query("
        SELECT COUNT(*) AS total FROM event
        WHERE event_type_id = 2 AND state = 1
    ");
    return (int) $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

/* Insere um novo artista */
function db_createArtist(PDO $pdo, array $data): int {
    $stmt = $pdo->prepare("
        INSERT INTO artist (name, genre, country, biography, image, state)
        VALUES (:name, :genre, :country, :biography, :image, 1)
    ");
    $stmt->execute([
        ':name'      => $data['name'],
        ':genre'     => $data['genre'],
        ':country'   => $data['country'],
        ':biography' => $data['biography'],
        ':image'     => $data['image'],
    ]);
    return (int) $pdo->lastInsertId();
}
/* Vai buscar todos os artistas com data e palco do primeiro concerto */
function db_getArtistas(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT a.*, MIN(e.date_time) AS primeiro_concerto, MIN(e.location) AS palco,
               COUNT(ea.event_id) AS concert_count
        FROM artist a
        LEFT JOIN event_artist ea ON ea.artist_id = a.id
        LEFT JOIN event e ON e.id = ea.event_id
        WHERE a.state = 1
        GROUP BY a.id
        ORDER BY a.name
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>