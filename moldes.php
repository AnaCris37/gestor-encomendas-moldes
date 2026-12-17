<?php
require 'ligacao.php';

// Vai buscar todos os fornecedores, por ordem alfabética
$sql = 'SELECT referencia, cliente, data_entrega FROM moldes ORDER BY referencia';
$moldes = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fornecedores - Gestor de Encomendas</title>
<link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h1>Moldes</h1>
    <p>Total: <?= count($moldes) ?> moldes</p>

    <table>
        <tr>
            <th>Molde</th>
            <th>Cliente</th>
            <th>Prazo</th>
         
        </tr>
        <?php foreach ($moldes as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['referencia']) ?></td>
            <td><?= htmlspecialchars($m['cliente']) ?></td>
            <td><?= date('d/m/Y', strtotime($m['data_entrega'])) ?></td>
           
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
