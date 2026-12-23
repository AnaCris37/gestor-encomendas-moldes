<?php
// Lista de materiais de um molde: ver as peças e adicionar novas.
// Abre-se a partir da página Moldes:  molde_pecas.php?id=1
require 'ligacao.php';
require 'funcoes.php';

$molde_id = (int) ($_GET['id'] ?? $_POST['molde_id'] ?? 0);

// Dados do molde
$stmt = $pdo->prepare('SELECT id, referencia, cliente, data_entrega FROM moldes WHERE id = ?');
$stmt->execute([$molde_id]);
$molde = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$molde) {
    header('Location: moldes.php');
    exit;
}

$erros = [];
$nova  = ['npeca' => '', 'descricao' => '', 'quantidade' => 1];

// Adicionar uma peça nova à lista de materiais
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nova = [
        'npeca'      => trim($_POST['npeca'] ?? ''),
        'descricao'  => trim($_POST['descricao'] ?? ''),
        'quantidade' => (int) ($_POST['quantidade'] ?? 1),
    ];

    if ($nova['npeca'] === '')     { $erros[] = 'O número da peça é obrigatório.'; }
    if ($nova['descricao'] === '') { $erros[] = 'A descrição é obrigatória.'; }
    if ($nova['quantidade'] < 1)   { $erros[] = 'A quantidade tem de ser pelo menos 1.'; }

    if (!$erros) {
        try {
            $stmt = $pdo->prepare('INSERT INTO pecas (molde_id, npeca, descricao, quantidade) VALUES (?, ?, ?, ?)');
            $stmt->execute([$molde_id, $nova['npeca'], $nova['descricao'], $nova['quantidade']]);
            header("Location: molde_pecas.php?id=$molde_id&ok=" . urlencode('Peça ' . $nova['npeca'] . ' adicionada.'));
            exit;
        } catch (PDOException $e) {
            // Código 23000 = regra UNIQUE (molde_id, npeca) violada
            if ($e->getCode() == 23000) {
                $erros[] = 'Já existe a peça ' . $nova['npeca'] . ' neste molde.';
            } else {
                throw $e;
            }
        }
    }
}

// Peças do molde, com a encomenda e o fornecedor (se já estiverem encomendadas)
$stmt = $pdo->prepare("
    SELECT p.id, p.npeca, p.descricao, p.quantidade, p.estado, p.localizacao,
           p.encomenda_id, f.nome AS fornecedor
    FROM pecas p
    LEFT JOIN encomendas   e ON e.id = p.encomenda_id
    LEFT JOIN fornecedores f ON f.id = e.fornecedor_id
    WHERE p.molde_id = ?
    ORDER BY p.npeca
");
$stmt->execute([$molde_id]);
$pecas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$ok = $_GET['ok'] ?? '';
$erro_get = $_GET['erro'] ?? '';

$titulo = 'Lista de materiais ' . $molde['referencia'];
require 'cabecalho.php';
?>
    <h1>Lista de materiais — <?= h($molde['referencia']) ?></h1>
    <p>
        Cliente: <?= h($molde['cliente']) ?> &nbsp;·&nbsp;
        Prazo: <?= data_pt($molde['data_entrega']) ?> &nbsp;·&nbsp;
        <a href="moldes.php">← Voltar aos moldes</a>
    </p>

    <?php if ($ok): ?><p class="msg ok"><?= h($ok) ?></p><?php endif; ?>
    <?php if ($erro_get): ?><p class="msg erro"><?= h($erro_get) ?></p><?php endif; ?>
    <?php foreach ($erros as $e): ?><p class="msg erro"><?= h($e) ?></p><?php endforeach; ?>

    <table>
        <tr>
            <th>Nº peça</th>
            <th>Descrição</th>
            <th>Qtd.</th>
            <th>Estado</th>
            <th>Encomenda</th>
            <th>Localização</th>
            <th></th>
        </tr>
        <?php foreach ($pecas as $p): ?>
        <tr>
            <td><?= h($p['npeca']) ?></td>
            <td><?= h($p['descricao']) ?></td>
            <td><?= $p['quantidade'] ?></td>
            <td><?= estado_peca($p['estado']) ?></td>
            <td><?= $p['encomenda_id'] ? 'Nº ' . $p['encomenda_id'] . ' — ' . h($p['fornecedor']) : '—' ?></td>
            <td><?= h($p['localizacao']) ?: '—' ?></td>
            <td>
                <?php if ($p['estado'] === 'Por encomendar'): ?>
                    <!-- Só se podem apagar peças que ainda não foram encomendadas -->
                    <form action="peca_apagar.php" method="post" style="display:inline"
                          onsubmit="return confirm('Apagar a peça <?= htmlspecialchars($p['npeca'], ENT_QUOTES) ?>?');">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <input type="hidden" name="molde_id" value="<?= $molde_id ?>">
                        <button type="submit" class="botao apagar">Apagar</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$pecas): ?>
        <tr><td colspan="7">Este molde ainda não tem peças na lista de materiais.</td></tr>
        <?php endif; ?>
    </table>

    <div class="caixa">
        <h2>Adicionar peça</h2>
        <form method="post" action="molde_pecas.php" class="linha-campos">
            <input type="hidden" name="molde_id" value="<?= $molde_id ?>">
            <label>Nº peça *
                <input type="text" name="npeca" maxlength="30" size="10" required value="<?= h($nova['npeca']) ?>">
            </label>
            <label>Descrição *
                <input type="text" name="descricao" maxlength="150" size="40" required value="<?= h($nova['descricao']) ?>">
            </label>
            <label>Qtd.
                <input type="number" name="quantidade" min="1" style="width:70px" value="<?= $nova['quantidade'] ?>">
            </label>
            <button type="submit" class="botao">Adicionar</button>
        </form>
    </div>
<?php require 'rodape.php'; ?>
