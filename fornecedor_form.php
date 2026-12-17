<?php
// Formulário para ADICIONAR um fornecedor novo ou EDITAR um que já existe.
// - Sem id no endereço  -> fornecedor novo  (INSERT)
// - Com ?id=3           -> editar o nº 3    (UPDATE)
require 'ligacao.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$erros = [];

// Valores do formulário (vazios por defeito)
$fornecedor = ['nome' => '', 'tipo' => '', 'contacto' => '', 'email' => ''];

// 1) Se for edição, vai buscar os dados atuais à base de dados
if ($id > 0 && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare('SELECT nome, tipo, contacto, email FROM fornecedores WHERE id = ?');
    $stmt->execute([$id]);
    $fornecedor = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$fornecedor) {
        header('Location: fornecedores.php?erro=' . urlencode('Fornecedor não encontrado.'));
        exit;
    }
}

// 2) Quando o formulário é enviado (botão Gravar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $fornecedor = [
        'nome'     => trim($_POST['nome'] ?? ''),
        'tipo'     => trim($_POST['tipo'] ?? ''),
        'contacto' => trim($_POST['contacto'] ?? ''),
        'email'    => trim($_POST['email'] ?? ''),
    ];

    // Validação
    if ($fornecedor['nome'] === '') {
        $erros[] = 'O nome é obrigatório.';
    }
    if ($fornecedor['email'] !== '' && !filter_var($fornecedor['email'], FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'O email não é válido.';
    }

    // Sem erros: grava na base de dados
    if (!$erros) {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE fornecedores SET nome = ?, tipo = ?, contacto = ?, email = ? WHERE id = ?');
            $stmt->execute([$fornecedor['nome'], $fornecedor['tipo'], $fornecedor['contacto'], $fornecedor['email'], $id]);
            $mensagem = 'Fornecedor atualizado.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO fornecedores (nome, tipo, contacto, email) VALUES (?, ?, ?, ?)');
            $stmt->execute([$fornecedor['nome'], $fornecedor['tipo'], $fornecedor['contacto'], $fornecedor['email']]);
            $mensagem = 'Fornecedor adicionado.';
        }
        // Volta à lista com uma mensagem de sucesso
        header('Location: fornecedores.php?ok=' . urlencode($mensagem));
        exit;
    }
}

$titulo = $id > 0 ? 'Editar fornecedor' : 'Novo fornecedor';
$tipos  = ['Aços', 'Normalizados', 'Tratamentos térmicos', 'Eletroerosão', 'Transportes', 'Outro'];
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

    <h1><?= $titulo ?></h1>

    <?php foreach ($erros as $e): ?>
        <p class="msg erro"><?= htmlspecialchars($e) ?></p>
    <?php endforeach; ?>

    <form class="ficha" method="post" action="fornecedor_form.php">
        <!-- Campo escondido: guarda o id quando é uma edição -->
        <input type="hidden" name="id" value="<?= $id ?>">

        <label for="nome">Nome *</label>
        <input type="text" id="nome" name="nome" maxlength="100" required
               value="<?= htmlspecialchars($fornecedor['nome']) ?>">

        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo">
            <option value="">— escolher —</option>
            <?php foreach ($tipos as $t): ?>
                <option <?= $fornecedor['tipo'] === $t ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>

        <label for="contacto">Contacto</label>
        <input type="text" id="contacto" name="contacto" maxlength="20"
               value="<?= htmlspecialchars($fornecedor['contacto'] ?? '') ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100"
               value="<?= htmlspecialchars($fornecedor['email'] ?? '') ?>">

        <div class="acoes">
            <button type="submit" class="botao">Gravar</button>
            <a class="botao cinza" href="fornecedores.php">Cancelar</a>
        </div>
    </form>
</body>
</html>
