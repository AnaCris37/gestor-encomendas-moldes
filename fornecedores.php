<?php
require 'ligacao.php';

// Vai buscar todos os fornecedores, por ordem alfabética
$sql = 'SELECT id, nome, contacto, email, tipo FROM fornecedores ORDER BY nome';
$fornecedores = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Mensagens enviadas pelas outras páginas (depois de gravar ou apagar)
$ok   = $_GET['ok']   ?? '';
$erro = $_GET['erro'] ?? '';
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
    <h1>Fornecedores</h1>

    <?php if ($ok): ?>
        <p class="msg ok"><?= htmlspecialchars($ok) ?></p>
    <?php endif; ?>
    <?php if ($erro): ?>
        <p class="msg erro"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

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
            <td><?= htmlspecialchars($f['nome']) ?></td>
            <td><?= htmlspecialchars($f['tipo'] ?? '') ?></td>
            <td><?= htmlspecialchars($f['contacto'] ?? '') ?></td>
            <td><?= htmlspecialchars($f['email'] ?? '') ?></td>
            <td>
                <!-- Editar: abre o formulário com o id do fornecedor no endereço -->
                <a class="botao" href="fornecedor_form.php?id=<?= $f['id'] ?>">Editar</a>

                <!-- Apagar: usa um formulário POST e pede confirmação antes -->
                <form action="fornecedor_apagar.php" method="post" style="display:inline"
                      onsubmit="return confirm('Apagar o fornecedor <?= htmlspecialchars($f['nome'], ENT_QUOTES) ?>?');">
                    <input type="hidden" name="id" value="<?= $f['id'] ?>">
                    <button type="submit" class="botao apagar">Apagar</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
