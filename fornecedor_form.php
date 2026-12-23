<?php
// Formulário para ADICIONAR um fornecedor novo ou EDITAR um que já existe.
// - Sem id no endereço  -> fornecedor novo  (INSERT)
// - Com ?id=3           -> editar o nº 3    (UPDATE)
require 'ligacao.php';
require 'funcoes.php';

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
        header('Location: fornecedores.php?ok=' . urlencode($mensagem));
        exit;
    }
}

$tipos  = ['Aços', 'Normalizados', 'Tratamentos térmicos', 'Eletroerosão', 'Sistemas de injeção',
           'Maquinação externa', 'Polimento', 'Texturização', 'Transportes', 'Outro'];
// Se o fornecedor tiver um tipo que não está na lista, junta-o, para não se perder ao gravar
if ($fornecedor['tipo'] !== '' && !in_array($fornecedor['tipo'], $tipos)) {
    $tipos[] = $fornecedor['tipo'];
}
$titulo = $id > 0 ? 'Editar fornecedor' : 'Novo fornecedor';
require 'cabecalho.php';
?>
    <h1><?= $titulo ?></h1>

    <?php foreach ($erros as $e): ?>
        <p class="msg erro"><?= h($e) ?></p>
    <?php endforeach; ?>

    <form class="ficha" method="post" action="fornecedor_form.php">
        <!-- Campo escondido: guarda o id quando é uma edição -->
        <input type="hidden" name="id" value="<?= $id ?>">

        <label for="nome">Nome *</label>
        <input type="text" id="nome" name="nome" maxlength="100" required value="<?= h($fornecedor['nome']) ?>">

        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo">
            <option value="">— escolher —</option>
            <?php foreach ($tipos as $t): ?>
                <option <?= $fornecedor['tipo'] === $t ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>

        <label for="contacto">Contacto</label>
        <input type="text" id="contacto" name="contacto" maxlength="20" value="<?= h($fornecedor['contacto']) ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100" value="<?= h($fornecedor['email']) ?>">

        <div class="acoes">
            <button type="submit" class="botao">Gravar</button>
            <a class="botao cinza" href="fornecedores.php">Cancelar</a>
        </div>
    </form>
<?php require 'rodape.php'; ?>
