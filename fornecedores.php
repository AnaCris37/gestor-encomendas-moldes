<?php
require 'ligacao.php';

// Vai buscar todos os fornecedores, por ordem alfabética
$sql = 'SELECT id, nome, contacto, email, tipo FROM fornecedores ORDER BY nome';
$fornecedores = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fornecedores - Gestor de Encomendas</title>
    <style>
        body  { font-family: Arial, sans-serif; margin: 30px; color: #222; }
        h1    { color: #1f4e79; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th    { background: #1f4e79; color: white; }
        tr:nth-child(even) { background: #f2f6fa; }
    </style>
</head>
<body>
    <h1>Fornecedores</h1>
    <p>Total: <?= count($fornecedores) ?> fornecedores</p>

    <table>
        <tr>
            <th>Nome</th>
            <th>Tipo</th>
            <th>Contacto</th>
            <th>Email</th>
        </tr>
        <?php foreach ($fornecedores as $f): ?>
        <tr>
            <td><?= htmlspecialchars($f['nome']) ?></td>
            <td><?= htmlspecialchars($f['tipo']) ?></td>
            <td><?= htmlspecialchars($f['contacto']) ?></td>
            <td><?= htmlspecialchars($f['email']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
