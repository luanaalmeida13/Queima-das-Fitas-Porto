<?php
session_start();

/* apaga todos os dados da sessão */
session_destroy();

/* redireciona para a página inicial */
header("Location: ../index.php");
exit;
?>