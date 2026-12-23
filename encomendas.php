<?php
require 'ligacao.php';
require 'funcoes.php';

// Lista de encomendas com o nome do fornecedor (JOIN) e os moldes a que se destinam.
// Uma encomenda está ATRASADA quando já passou a data prevista e ainda não foi entregue.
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
           e.estado,
           (e.data_entrega IS NULL
            AND e.estado NOT IN ('Entregue', 'Cancelada')
            AND e.data_prevista < CURDATE())        AS atrasada,
           DATEDIFF(CURDATE(), e.data_prevista)     AS dias_atraso
    FROM encomendas e
    JOIN fornecedores f ON f.id = e.fornecedor_id
    LEFT JOIN pecas  p  ON p.encomenda_id = e.id
    LEFT JOIN moldes m  ON m.id = p.molde_id
    GROUP BY e.id, f.nome, e.data_pedido, e.data_prevista, e.data_entrega, e.estado
    ORDER BY atrasada DESC, e.data_prevista
";
$encomendas = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$total_atrasadas = array_sum(array_column($encomendas, 'atrasada'));
$ok = $_GET['ok'] ?? '';

$titulo = 'Encomendas';
require 'cabecalho.php';
?>
    <h1>Encomendas a fornecedores</h1>

    <?php if ($ok): ?><p class="msg ok"><?= h($ok) ?></p><?php endif; ?>

    <p>
        <a class="botao" href="encomenda_form.php">+ Nova encomenda</a>
        &nbsp; Total: <?= count($encomendas) ?> encomendas
        <?php if ($total_atrasadas): ?>
            &nbsp;·&nbsp; <span class="etiqueta-atraso"><?= $total_atrasadas ?> atrasada(s)</span>
        <?php endif; ?>
    </p>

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
        <tr class="<?= $e['atrasada'] ? 'atrasada' : '' ?>">
            <td><?= $e['id'] ?></td>
            <td><?= h($e['fornecedor']) ?></td>
            <td><?= h($e['moldes']) ?: '—' ?></td>
            <td><?= $e['num_pecas'] ?></td>
            <td><?= data_pt($e['data_pedido']) ?></td>
            <td>
                <?= data_pt($e['data_prevista']) ?>
                <?php if ($e['atrasada']): ?>
                    <br><strong><?= $e['dias_atraso'] ?> dia(s) de atraso</strong>
                <?php endif; ?>
            </td>
            <td><?= data_pt($e['data_entrega']) ?></td>
            <td><?= h($e['estado']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php require 'rodape.php'; ?>
