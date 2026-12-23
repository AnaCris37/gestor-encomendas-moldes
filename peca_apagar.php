<?php
// Apaga uma peça da lista de materiais (só se ainda estiver "Por encomendar")
require 'ligacao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: moldes.php');
    exit;
}

$id       = (int) ($_POST['id'] ?? 0);
$molde_id = (int) ($_POST['molde_id'] ?? 0);

$stmt = $pdo->prepare("DELETE FROM pecas WHERE id = ? AND estado = 'Por encomendar'");
$stmt->execute([$id]);

if ($stmt->rowCount() === 1) {
    $volta = 'ok=' . urlencode('Peça apagada.');
} else {
    $volta = 'erro=' . urlencode('Só se podem apagar peças que ainda não foram encomendadas.');
}
header("Location: molde_pecas.php?id=$molde_id&$volta");
exit;
