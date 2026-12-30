<?php
/* Vai buscar todas as faculdades para a tabela */
function db_getAllFaculties(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            f.id, f.name, f.acronym, f.color, f.state,
            COUNT(t.id) AS tent_count
        FROM faculty f
        LEFT JOIN tent t ON t.faculty_id = f.id
        GROUP BY f.id, f.name, f.acronym, f.color, f.state
        ORDER BY f.acronym ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar todas as faculdades com horário da barraca */
function db_getFaculdades(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT f.*, t.opening_time, t.closing_time
        FROM faculty f
        LEFT JOIN tent t ON t.faculty_id = f.id
        WHERE f.state = 1
        ORDER BY f.name
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar uma faculdade pelo id */
function db_getFacultyById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("SELECT * FROM faculty WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Atualiza o estado de uma faculdade */
function db_setFacultyState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE faculty SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}

/* Atualiza os dados de uma faculdade */
function db_updateFaculty(PDO $pdo, int $id, array $data): void {
    $stmt = $pdo->prepare("
        UPDATE faculty
        SET name        = :name,
            acronym     = :acronym,
            description = :description,
            color       = :color
        WHERE id = :id
    ");
    $stmt->execute([
        ':name'        => $data['name'],
        ':acronym'     => $data['acronym'],
        ':description' => $data['description'],
        ':color'       => $data['color'],
        ':id'          => $id,
    ]);
}

/* Insere uma nova faculdade */
function db_createFaculty(PDO $pdo, array $data): int {
    $stmt = $pdo->prepare("
        INSERT INTO faculty (name, acronym, description, color, state)
        VALUES (:name, :acronym, :description, :color, 1)
    ");
    $stmt->execute([
        ':name'        => $data['name'],
        ':acronym'     => $data['acronym'],
        ':description' => $data['description'],
        ':color'       => $data['color'],
    ]);
    return (int) $pdo->lastInsertId();
}
?>