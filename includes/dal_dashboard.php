<?php
/* Conta o número de eventos */
function db_countEventos(PDO $pdo): int {
    $stmt = $pdo->query("SELECT COUNT(*) FROM `event`");
    return (int) $stmt->fetchColumn();
}

/* Conta o número de artistas */
function db_countArtistas(PDO $pdo): int {
    $stmt = $pdo->query("SELECT COUNT(*) FROM `artist`");
    return (int) $stmt->fetchColumn();
}

/* Conta o número de faculdades */
function db_countFaculdades(PDO $pdo): int {
    $stmt = $pdo->query("SELECT COUNT(*) FROM `faculty`");
    return (int) $stmt->fetchColumn();
}

/* Conta o número de utilizadores */
function db_countUtilizadores(PDO $pdo): int {
    $stmt = $pdo->query("SELECT COUNT(*) FROM `user`");
    return (int) $stmt->fetchColumn();
}

/* Conta o número de barracas */
function db_countBarracas(PDO $pdo): int {
    $stmt = $pdo->query("SELECT COUNT(*) FROM `tent`");
    return (int) $stmt->fetchColumn();
}

/* Conta o número total de avaliações */
function db_countAvaliacoes(PDO $pdo): int {
    $stmt = $pdo->query("
        SELECT (
            (SELECT COUNT(*) FROM `rating_events`) +
            (SELECT COUNT(*) FROM `rating_tent`)
        ) AS total
    ");
    return (int) $stmt->fetchColumn();
}
?>