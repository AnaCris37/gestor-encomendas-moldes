<?php
// Apaga um fornecedor. Só aceita pedidos POST (vindos do botão Apagar).
require 'ligacao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: fornecedores.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

// Um fornecedor com encomendas não pode ser apagado
// (a base de dados também o impede, por causa da chave estrangeira)
$stmt = $pdo->prepare('SELECT COUNT(*) FROM encomendas WHERE fornecedor_id = ?');
$stmt->execute([$id]);
$totalEncomendas = (int) $stmt->fetchColumn();

if ($totalEncomendas > 0) {
    $erro = "Não é possível apagar: este fornecedor tem $totalEncomendas encomenda(s).";
    header('Location: fornecedores.php?erro=' . urlencode($erro));
    exit;
}

$stmt = $pdo->prepare('DELETE FROM fornecedores WHERE id = ?');
$stmt->execute([$id]);

header('Location: fornecedores.php?ok=' . urlencode('Fornecedor apagado.'));
exit;
