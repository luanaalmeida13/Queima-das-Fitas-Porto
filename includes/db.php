<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
/* Dados de ligação à base de dados */
$host     = 'localhost';
$dbname   = 'queima_das_fitas';
$username = 'root';
$password = '';

try {
    /* Cria a ligação PDO à base de dados MySQL */
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    /* Configura o PDO para lançar erros como excepções */
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    /* Faz com que os resultados venham como arrays associativos por defeito */
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    /* Se a ligação falhar, mostra a mensagem de erro e para a execução */
    die("Erro ao ligar à base de dados: " . $e->getMessage());
}
?>