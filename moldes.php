<?php
require 'ligacao.php';
require 'funcoes.php';

// Moldes, com a contagem das peças da lista de materiais e quantas já estão montadas
$sql = "
    SELECT m.id, m.referencia, m.cliente, m.data_entrega,
           COUNT(p.id)                        AS total_pecas,
           SUM(p.estado = 'Montada')          AS montadas
    FROM moldes m
    LEFT JOIN pecas p ON p.molde_id = m.id
    GROUP BY m.id, m.referencia, m.cliente, m.data_entrega
    ORDER BY m.referencia
";
$moldes = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$titulo = 'Moldes';
require 'cabecalho.php';
?>
    <h1>Moldes</h1>
    <p>Total: <?= count($moldes) ?> moldes</p>

    <table>
        <tr>
            <th>Molde</th>
            <th>Cliente</th>
            <th>Prazo</th>
            <th>Peças montadas</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($moldes as $m): ?>
        <tr>
            <td><?= h($m['referencia']) ?></td>
            <td><?= h($m['cliente']) ?></td>
            <td><?= data_pt($m['data_entrega']) ?></td>
            <td><?= (int) $m['montadas'] ?> de <?= $m['total_pecas'] ?></td>
            <td><a class="botao" href="molde_pecas.php?id=<?= $m['id'] ?>">Lista de materiais</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php require 'rodape.php'; ?>
