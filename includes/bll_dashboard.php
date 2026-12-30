<?php
include_once 'dal_dashboard.php';

/* Devolve o total de eventos */
function countEventos(PDO $pdo): int {
    return db_countEventos($pdo);
}

/* Devolve o total de artistas */
function countArtistas(PDO $pdo): int {
    return db_countArtistas($pdo);
}

/* Devolve o total de faculdades */
function countFaculdades(PDO $pdo): int {
    return db_countFaculdades($pdo);
}

/* Devolve o total de utilizadores */
function countUtilizadores(PDO $pdo): int {
    return db_countUtilizadores($pdo);
}

/* Devolve o total de barracas */
function countBarracas(PDO $pdo): int {
    return db_countBarracas($pdo);
}

/* Devolve o total de avaliações */
function countAvaliacoes(PDO $pdo): int {
    return db_countAvaliacoes($pdo);
}
?>