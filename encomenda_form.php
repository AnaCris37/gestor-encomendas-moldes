<?php
// Nova encomenda a um fornecedor.
// Ao gravar, as peças escolhidas da lista de materiais ficam ligadas a esta
// encomenda e passam do estado "Por encomendar" para "Encomendada".
require 'ligacao.php';
require 'funcoes.php';

$erros = [];
$encomenda = [
    'fornecedor_id' => 0,
    'data_pedido'   => date('Y-m-d'),   // hoje, por defeito
    'data_prevista' => '',
];
$escolhidas = [];   // ids das peças assinaladas

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $encomenda = [
        'fornecedor_id' => (int) ($_POST['fornecedor_id'] ?? 0),
        'data_pedido'   => $_POST['data_pedido'] ?? '',
        'data_prevista' => $_POST['data_prevista'] ?? '',
    ];
    $escolhidas = array_map('intval', $_POST['pecas'] ?? []);

    if ($encomenda['fornecedor_id'] === 0) { $erros[] = 'Escolha o fornecedor.'; }
    if ($encomenda['data_pedido'] === '')  { $erros[] = 'A data do pedido é obrigatória.'; }
    if ($encomenda['data_prevista'] !== '' && $encomenda['data_prevista'] < $encomenda['data_pedido']) {
        $erros[] = 'A data prevista não pode ser anterior à data do pedido.';
    }
    if (!$escolhidas) { $erros[] = 'Escolha pelo menos uma peça.'; }

    if (!$erros) {
        // Transação: ou grava tudo (encomenda + peças), ou não grava nada
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO encomendas (fornecedor_id, data_pedido, data_prevista, estado)
                               VALUES (?, ?, ?, 'Pedida')");
        $stmt->execute([
            $encomenda['fornecedor_id'],
            $encomenda['data_pedido'],
            $encomenda['data_prevista'] ?: null,
        ]);
        $nova_id = $pdo->lastInsertId();   // número da encomenda acabada de criar

        $stmt = $pdo->prepare("UPDATE pecas SET encomenda_id = ?, estado = 'Encomendada'
                               WHERE id = ? AND estado = 'Por encomendar'");
        foreach ($escolhidas as $peca_id) {
            $stmt->execute([$nova_id, $peca_id]);
        }

        $pdo->commit();
        header('Location: encomendas.php?ok=' . urlencode("Encomenda nº $nova_id criada com " . count($escolhidas) . ' peça(s).'));
        exit;
    }
}

// Dados para o formulário
$fornecedores = $pdo->query('SELECT id, nome FROM fornecedores ORDER BY nome')->fetchAll(PDO::FETCH_ASSOC);
$por_encomendar = $pdo->query("
    SELECT p.id, p.npeca, p.descricao, p.quantidade, m.referencia
    FROM pecas p
    JOIN moldes m ON m.id = p.molde_id
    WHERE p.estado = 'Por encomendar'
    ORDER BY m.referencia, p.npeca
")->fetchAll(PDO::FETCH_ASSOC);

$titulo = 'Nova encomenda';
require 'cabecalho.php';
?>
    <h1>Nova encomenda</h1>

    <?php foreach ($erros as $e): ?><p class="msg erro"><?= h($e) ?></p><?php endforeach; ?>

    <form method="post" action="encomenda_form.php">
        <div class="ficha">
            <label for="fornecedor_id">Fornecedor *</label>
            <select id="fornecedor_id" name="fornecedor_id" required>
                <option value="">— escolher —</option>
                <?php foreach ($fornecedores as $f): ?>
                    <option value="<?= $f['id'] ?>" <?= $encomenda['fornecedor_id'] == $f['id'] ? 'selected' : '' ?>>
                        <?= h($f['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="data_pedido">Data do pedido *</label>
            <input type="date" id="data_pedido" name="data_pedido" required value="<?= h($encomenda['data_pedido']) ?>">

            <label for="data_prevista">Data prevista de entrega</label>
            <input type="date" id="data_prevista" name="data_prevista" value="<?= h($encomenda['data_prevista']) ?>">
        </div>

        <h2>Peças a encomendar</h2>
        <?php if (!$por_encomendar): ?>
            <p>Não há peças por encomendar. Adicione peças na lista de materiais de um molde.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th></th>
                    <th>Molde</th>
                    <th>Nº peça</th>
                    <th>Descrição</th>
                    <th>Qtd.</th>
                </tr>
                <?php foreach ($por_encomendar as $p): ?>
                <tr>
                    <td><input type="checkbox" name="pecas[]" value="<?= $p['id'] ?>"
                               <?= in_array($p['id'], $escolhidas) ? 'checked' : '' ?>></td>
                    <td><?= h($p['referencia']) ?></td>
                    <td><?= h($p['npeca']) ?></td>
                    <td><?= h($p['descricao']) ?></td>
                    <td><?= $p['quantidade'] ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <p class="acoes" style="margin-top:20px">
            <button type="submit" class="botao">Gravar encomenda</button>
            <a class="botao cinza" href="encomendas.php">Cancelar</a>
        </p>
    </form>
<?php require 'rodape.php'; ?>
