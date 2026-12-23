<?php
require 'ligacao.php';
require 'funcoes.php';

// Vai buscar todos os fornecedores, por ordem alfabética
$sql = 'SELECT id, nome, contacto, email, tipo FROM fornecedores ORDER BY nome';
$fornecedores = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Mensagens enviadas pelas outras páginas (depois de gravar ou apagar)
$ok   = $_GET['ok']   ?? '';
$erro = $_GET['erro'] ?? '';

$titulo = 'Fornecedores';
require 'cabecalho.php';
?>
    <h1>Fornecedores</h1>

    <?php if ($ok): ?><p class="msg ok"><?= h($ok) ?></p><?php endif; ?>
    <?php if ($erro): ?><p class="msg erro"><?= h($erro) ?></p><?php endif; ?>

    <p>
        <a class="botao" href="fornecedor_form.php">+ Novo fornecedor</a>
        &nbsp; Total: <?= count($fornecedores) ?> fornecedores
    </p>

    <table>
        <tr>
            <th>Nome</th>
            <th>Tipo</th>
            <th>Contacto</th>
            <th>Email</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($fornecedores as $f): ?>
        <tr>
            <td><?= h($f['nome']) ?></td>
            <td><?= h($f['tipo']) ?></td>
            <td><?= h($f['contacto']) ?></td>
            <td><?= h($f['email']) ?></td>
            <td>
                <a class="botao" href="fornecedor_form.php?id=<?= $f['id'] ?>">Editar</a>
                <form action="fornecedor_apagar.php" method="post" style="display:inline"
                      onsubmit="return confirm('Apagar o fornecedor <?= htmlspecialchars($f['nome'], ENT_QUOTES) ?>?');">
                    <input type="hidden" name="id" value="<?= $f['id'] ?>">
                    <button type="submit" class="botao apagar">Apagar</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php require 'rodape.php'; ?>
