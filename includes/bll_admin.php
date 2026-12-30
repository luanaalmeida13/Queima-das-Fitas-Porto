<?php
/* Verifica se o utilizador tem sessão e é administrador, redireciona se não for */
function requireAdmin(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['user_id']) || (int)($_SESSION['user_role'] ?? 0) !== 1) {
        header('Location: /SINF1/SINF1_queima_das_fitas/pages/login.php');
        exit;
    }
}

?>