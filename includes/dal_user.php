<?php
/* Vai buscar um utilizador pelo email */
function db_getUserByEmail(PDO $pdo, string $email): array|false {
    $stmt = $pdo->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Insere um novo utilizador na base de dados */
function db_createUser(PDO $pdo, string $name, string $email, string $password): void {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO user (name, email, password, role_id) VALUES (?, ?, ?, 2)");
    $stmt->execute([$name, $email, $hash]);
}

/* Vai buscar todos os utilizadores com o seu role */
function db_getAllUsers(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT
            u.id,
            u.name,
            u.email,
            u.profile_pic,
            u.state,
            r.name AS role_name,
            r.id   AS role_id
        FROM user u
        JOIN role r ON r.id = u.role_id
        ORDER BY u.name ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Atualiza o estado de um utilizador */
function db_setUserState(PDO $pdo, int $id, int $state): void {
    $stmt = $pdo->prepare("UPDATE user SET state = :state WHERE id = :id");
    $stmt->execute([':state' => $state, ':id' => $id]);
}

/* Atualiza o role de um utilizador */
function db_setUserRole(PDO $pdo, int $id, int $roleId): void {
    $stmt = $pdo->prepare("UPDATE user SET role_id = :role_id WHERE id = :id");
    $stmt->execute([':role_id' => $roleId, ':id' => $id]);
}

/* Vai buscar um utilizador pelo id com role e faculdade (para detalhe) */
function db_getUserById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("
        SELECT u.*, r.name AS role_name, f.name AS faculty_name, f.acronym AS faculty_acronym
        FROM user u
        JOIN role r ON r.id = u.role_id
        LEFT JOIN faculty f ON f.id = u.faculty_id
        WHERE u.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* Vai buscar a agenda de um utilizador (para user_detail) */
function db_getUserAgendaForDetail(PDO $pdo, int $uid): array {
    $stmt = $pdo->prepare("
        SELECT e.id, e.name, e.date_time, e.location, et.name AS type_name
        FROM personal_agenda pa
        JOIN event e       ON e.id  = pa.event_id
        JOIN event_type et ON et.id = e.event_type_id
        WHERE pa.user_id = ?
        ORDER BY e.date_time ASC
    ");
    $stmt->execute([$uid]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Vai buscar todas as avaliações de um utilizador (eventos + barracas) */
function db_getUserRatings(PDO $pdo, int $uid): array {
    $stmt = $pdo->prepare("
        SELECT re.score, re.comment, re.created_at, e.name AS event_name, e.id AS event_id, 'evento' AS type
        FROM rating_events re
        JOIN event e ON e.id = re.event_id
        WHERE re.user_id = ?
        UNION ALL
        SELECT rt.score, rt.comment, rt.created_at, t.name AS event_name, t.id AS event_id, 'barraca' AS type
        FROM rating_tent rt
        JOIN tent t ON t.id = rt.tent_id
        WHERE rt.user_id = ?
        ORDER BY created_at DESC
    ");
    $stmt->execute([$uid, $uid]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>