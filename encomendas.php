<?php
require 'ligacao.php';

// Lista de encomendas com o nome do fornecedor (JOIN) e os moldes a que se destinam.
// As encomendas ligam-se aos moldes através da tabela pecas, por isso usamos LEFT JOIN
// e GROUP_CONCAT para juntar as referências dos moldes numa só coluna.
$sql = "
    SELECT e.id,
           f.nome                                   AS fornecedor,
           GROUP_CONCAT(DISTINCT m.referencia
                        ORDER BY m.referencia
                        SEPARATOR ', ')              AS moldes,
           COUNT(p.id)                              AS num_pecas,
           e.data_pedido,
           e.data_prevista,
           e.data_entrega,
           e.estado
    FROM encomendas e
    JOIN fornecedores f ON f.id = e.fornecedor_id
    LEFT JOIN pecas  p  ON p.encomenda_id = e.id
    LEFT JOIN moldes m  ON m.id = p.molde_id
    GROUP BY e.id, f.nome, e.data_pedido, e.data_prevista, e.data_entrega, e.estado
    ORDER BY e.data_prevista
";
$encomendas = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Mostra uma data no formato português, ou um traço se estiver vazia
function data_pt($data) {
    return $data ? date('d/m/Y', strtotime($data)) : '—';
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fornecedores - Gestor de Encomendas</title>
    <link rel="stylesheet" href="estilo.css">
    <nav>
        <a href="fornecedores.php">Fornecedores</a>
        <a href="moldes.php">Moldes</a>
        <a href="encomendas.php">Encomendas</a>
    </nav>
</head>
<body>
    <h1>Encomendas a fornecedores</h1>
    <p>Total: <?= count($encomendas) ?> encomendas</p>

    <table>
        <tr>
            <th>Nº</th>
            <th>Fornecedor</th>
            <th>Molde(s)</th>
            <th>Peças</th>
            <th>Pedido</th>
            <th>Prevista</th>
            <th>Entregue</th>
            <th>Estado</th>
        </tr>
        <?php foreach ($encomendas as $e): ?>
        <tr>
            <td><?= $e['id'] ?></td>
            <td><?= htmlspecialchars($e['fornecedor']) ?></td>
            <td><?= htmlspecialchars($e['moldes'] ?? '—') ?></td>
            <td><?= $e['num_pecas'] ?></td>
            <td><?= data_pt($e['data_pedido']) ?></td>
            <td><?= data_pt($e['data_prevista']) ?></td>
            <td><?= data_pt($e['data_entrega']) ?></td>
            <td><?= htmlspecialchars($e['estado']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
