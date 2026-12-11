<?php
// Ligação à base de dados (usada por todas as páginas)
// No WampServer o utilizador é "root" e a palavra-passe vem vazia.
// Se der erro de ligação, experimente mudar a porta para 3308 (ver nota no guia).

$host    = 'localhost';
$porta   = 3306;
$basedados = 'gestor_moldes';
$utilizador = 'root';
$password   = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$porta;dbname=$basedados;charset=utf8mb4",
        $utilizador,
        $password
    );
    // Mostra os erros de SQL em vez de falhar em silêncio
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erro na ligação à base de dados: ' . $e->getMessage());
}
