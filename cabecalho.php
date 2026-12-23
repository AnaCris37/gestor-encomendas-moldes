<?php
// Início comum a todas as páginas: <head> e menu.
// Antes de incluir este ficheiro, cada página define $titulo.
// Uso:   $titulo = 'Moldes';   require 'cabecalho.php';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo) ?> - Gestor de Encomendas</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <nav>
        <a href="fornecedores.php">Fornecedores</a>
        <a href="moldes.php">Moldes</a>
        <a href="encomendas.php">Encomendas</a>
        <a href="analises.php">Análises</a>
    </nav>
