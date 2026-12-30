<?php
/* Vai buscar o utilizador com faculdade e role para o perfil */
function db_getUserProfile(PDO $pdo, int $uid): array|false {
    $stmt = $pdo->prepare("
        SELECT u.*, f.name AS fac_name, f.acronym, r.name AS role_name
        FROM user u
        LEFT JOIN faculty f ON f.id = u.faculty_id
        LEFT JOIN role r    ON r.id = u.role_id
        WHERE u.id = ?
    ");
    $stmt->execute([$uid]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function db_addToAgenda(PDO $pdo, int $uid, int $eventId): void {
    $stmt = $pdo->prepare("
        INSERT IGNORE INTO personal_agenda (user_id, event_id) VALUES (?, ?)
    ");
    $stmt->execute([$uid, $eventId]);
}

/* Verifica se um evento já está na agenda */
function db_isInAgenda(PDO $pdo, int $uid, int $eventId): bool {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM personal_agenda WHERE user_id = ? AND event_id = ?
    ");
    $stmt->execute([$uid, $eventId]);
    return (bool) $stmt->fetchColumn();
}

/* Atualiza as informações pessoais do utilizador */
function db_updateUserProfile(PDO $pdo, int $uid, string $nome, string $email, string $bio, ?int $facultyId, ?string $profilePic = null): void {
    if ($profilePic !== null) {
        $stmt = $pdo->prepare("UPDATE user SET name=?, email=?, bio=?, faculty_id=?, profile_pic=? WHERE id=?");
        $stmt->execute([$nome, $email, $bio, $facultyId, $profilePic, $uid]);
    } else {
        $stmt = $pdo->prepare("UPDATE user SET name=?, email=?, bio=?, faculty_id=? WHERE id=?");
        $stmt->execute([$nome, $email, $bio, $facultyId, $uid]);
    }
}

/* Vai buscar a password de um utilizador */
function db_getUserPassword(PDO $pdo, int $uid): string|false {
    $stmt = $pdo->prepare("SELECT password FROM user WHERE id=?");
    $stmt->execute([$uid]);
    return $stmt->fetchColumn();
}

/* Actualiza a password de um utilizador */
function db_updateUserPassword(PDO $pdo, int $uid, string $hash): void {
    $stmt = $pdo->prepare("UPDATE user SET password=? WHERE id=?");
    $stmt->execute([$hash, $uid]);
}

/* Vai buscar a agenda pessoal de um utilizador */
function db_getUserAgenda(PDO $pdo, int $uid): array {
    $stmt = $pdo->prepare("
        SELECT e.id, e.name, e.date_time, e.location, et.name AS tipo
        FROM personal_agenda pa
        JOIN event e       ON e.id  = pa.event_id
        JOIN event_type et ON et.id = e.event_type_id
        WHERE pa.user_id = ?
        ORDER BY e.date_time
    ");
    $stmt->execute([$uid]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Remove um evento da agenda do utilizador */
function db_removeFromAgenda(PDO $pdo, int $uid, int $eventId): void {
    $stmt = $pdo->prepare("DELETE FROM personal_agenda WHERE user_id=? AND event_id=?");
    $stmt->execute([$uid, $eventId]);
}

/* Vai buscar as avaliações de eventos do utilizador */
function db_getUserEventRatings(PDO $pdo, int $uid): array {
    $stmt = $pdo->prepare("
        SELECT re.*, e.name AS ev_name, e.date_time, et.name AS tipo
        FROM rating_events re
        JOIN event e       ON e.id  = re.event_id
        JOIN event_type et ON et.id = e.event_type_id
        WHERE re.user_id = ? AND re.state = 1
        ORDER BY re.created_at DESC
    ");
    $stmt->execute([$uid]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Apaga uma avaliação de evento */
function db_deleteUserEventRating(PDO $pdo, int $uid, int $eventId): void {
    $stmt = $pdo->prepare("UPDATE rating_events SET state = 0 WHERE user_id = ? AND event_id = ?");
    $stmt->execute([$uid, $eventId]);
}

/* Vai buscar as avaliações de barracas do utilizador */
function db_getUserTentRatings(PDO $pdo, int $uid): array {
    $stmt = $pdo->prepare("
        SELECT rt.*, t.name AS tent_name, f.name AS fac_name
        FROM rating_tent rt
        JOIN tent t    ON t.id = rt.tent_id
        JOIN faculty f ON f.id = t.faculty_id
        WHERE rt.user_id = ? AND rt.state = 1
        ORDER BY rt.created_at DESC
    ");
    $stmt->execute([$uid]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Apaga uma avaliação de barraca */
function db_deleteUserTentRating(PDO $pdo, int $uid, int $tentId): void {
    $stmt = $pdo->prepare("UPDATE rating_tent SET state = 0 WHERE user_id = ? AND tent_id = ?");
    $stmt->execute([$uid, $tentId]);
}

/* Insere ou atualiza uma avaliação de evento */
function db_upsertEventRating(PDO $pdo, int $uid, int $eventId, int $score, ?string $comment): void {
    $stmt = $pdo->prepare("
        INSERT INTO rating_events (user_id, event_id, score, comment) VALUES (?,?,?,?)
        ON DUPLICATE KEY UPDATE score=VALUES(score), comment=VALUES(comment)
    ");
    $stmt->execute([$uid, $eventId, $score, $comment]);
}

/* Insere ou atualiza uma avaliação de barraca */
function db_upsertTentRating(PDO $pdo, int $uid, int $tentId, int $score, ?string $comment): void {
    $stmt = $pdo->prepare("
        INSERT INTO rating_tent (user_id, tent_id, score, comment) VALUES (?,?,?,?)
        ON DUPLICATE KEY UPDATE score=VALUES(score), comment=VALUES(comment)
    ");
    $stmt->execute([$uid, $tentId, $score, $comment]);
}

/* Vai buscar a lista de faculdades para o select do perfil */
function db_getProfileFaculties(PDO $pdo): array {
    return $pdo->query("SELECT id, name, acronym FROM faculty ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar a lista de eventos para o form de avaliação */
function db_getProfileEventList(PDO $pdo): array {
    return $pdo->query("SELECT id, name FROM event ORDER BY date_time")->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar a lista de barracas para o form de avaliação */
function db_getProfileTentList(PDO $pdo): array {
    return $pdo->query("SELECT id, name FROM tent ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
}
?>