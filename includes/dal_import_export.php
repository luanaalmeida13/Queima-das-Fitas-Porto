<?php
/* Vai buscar todos os artistas para exportar */
function db_exportArtists(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id, name, genre, country, biography FROM artist ORDER BY name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar todos os eventos para exportar */
function db_exportEvents(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT e.id, e.name, et.name AS type, e.date_time, e.location, e.description
        FROM event e
        JOIN event_type et ON et.id = e.event_type_id
        ORDER BY e.date_time ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar todas as barracas para exportar */
function db_exportTents(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT t.id, t.name, f.acronym AS faculty, t.location, t.opening_time, t.closing_time, t.description
        FROM tent t
        JOIN faculty f ON f.id = t.faculty_id
        ORDER BY f.acronym ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Insere um artista importado do CSV */
function db_importArtist(PDO $pdo, array $row): void {
    $pdo->prepare("
        INSERT INTO artist (name, genre, country, biography, state)
        VALUES (:name, :genre, :country, :biography, 1)
    ")->execute([
        ':name'      => trim($row[1] ?? $row[0]),
        ':genre'     => trim($row[2] ?? ''),
        ':country'   => trim($row[3] ?? ''),
        ':biography' => trim($row[4] ?? ''),
    ]);
}

/* Vai buscar o id do tipo de evento pelo nome */
function db_getEventTypeIdByName(PDO $pdo, string $name): int {
    $stmt = $pdo->prepare("SELECT id FROM event_type WHERE name = :name LIMIT 1");
    $stmt->execute([':name' => $name]);
    return (int)($stmt->fetchColumn() ?: 1);
}

/* Insere um evento importado do CSV */
function db_importEvent(PDO $pdo, array $row, int $typeId): void {
    $pdo->prepare("
        INSERT INTO event (name, event_type_id, date_time, location, description, state)
        VALUES (:name, :type_id, :date_time, :location, :description, 1)
    ")->execute([
        ':name'        => trim($row[1] ?? $row[0]),
        ':type_id'     => $typeId,
        ':date_time'   => trim($row[3] ?? ''),
        ':location'    => trim($row[4] ?? ''),
        ':description' => trim($row[5] ?? ''),
    ]);
}

/* Vai buscar o id da faculdade pela sigla */
function db_getFacultyIdByAcronym(PDO $pdo, string $acronym): int|false {
    $stmt = $pdo->prepare("SELECT id FROM faculty WHERE acronym = :acronym LIMIT 1");
    $stmt->execute([':acronym' => $acronym]);
    return $stmt->fetchColumn();
}

/* Insere uma barraca importada do CSV */
function db_importTent(PDO $pdo, array $row, int $facultyId): void {
    $pdo->prepare("
        INSERT INTO tent (name, faculty_id, location, opening_time, closing_time, description, state)
        VALUES (:name, :faculty_id, :location, :opening_time, :closing_time, :description, 1)
    ")->execute([
        ':name'         => trim($row[1] ?? $row[0]),
        ':faculty_id'   => $facultyId,
        ':location'     => trim($row[3] ?? ''),
        ':opening_time' => trim($row[4] ?? '00:00'),
        ':closing_time' => trim($row[5] ?? '00:00'),
        ':description'  => trim($row[6] ?? ''),
    ]);
}
?>