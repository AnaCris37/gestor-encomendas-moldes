<?php
// Página de ANÁLISES: mostra os resultados das consultas SQL da análise de compras.
//
// Como acrescentar uma análise nova:
//   1. Resolva a pergunta no MySQL Workbench até o resultado estar certo.
//   2. Copie a consulta para a lista $analises, abaixo, com um título e uma conclusão.
//   3. Atualize esta página no navegador. A tabela aparece sozinha.
require 'ligacao.php';
require 'funcoes.php';

$analises = [

    [
        'titulo'    => 'Exemplo: quantos fornecedores há de cada tipo?',
        'conclusao' => 'Aços e Normalizados são os tipos com mais fornecedores.',
        'sql'       => "
            SELECT f.tipo AS 'Tipo', COUNT(*) AS 'Fornecedores'
            FROM fornecedores f
            GROUP BY f.tipo
            ORDER BY COUNT(*) DESC
        ",
    ],

    

    [
        'titulo'    => 'P1. Quantas encomendas há no total?',
        'conclusao' => 'Em 2026 foram feitas 194 encomendas a fornecedores',
        'sql'       => "SELECT COUNT(*) AS total_encomendas FROM encomendas;",
    ],

    [
        'titulo'    => 'P2. Qual é a data do primeiro e do último pedido?',
        'conclusao' => '',
        'sql'       => "SELECT MIN(data_pedido) AS primeiro_pedido,
	   MAX(data_pedido) AS ultimo_pedido FROM encomendas;",
    ],

    [
        'titulo'    => 'P3. Quantos tipos de fornecedor diferentes existem? E quais são?',
        'conclusao' => '',
        'sql'       => "SELECT tipo, COUNT(*) AS num_fornecedores
                        FROM fornecedores
                        GROUP BY tipo
                        ORDER BY num_fornecedores DESC;",
    ],

    [
        'titulo'    => 'P4. Quais são as 10 peças com o preço unitário mais alto?',
        'conclusao' => '',
        'sql'       => "SELECT npeca, descricao, preco_unitario FROM pecas
                        ORDER BY preco_unitario DESC
                        LIMIT 10;",
    ],

    [
        'titulo'    => 'P5. Quantas encomendas foram pedidas em junho de 2026?',
        'conclusao' => 'Junho teve 22 encomendas, um dos meses com mais compras',
        'sql'       => "SELECT COUNT(*)  AS encomendas_junho 
                        FROM encomendas
                        WHERE data_pedido BETWEEN '2026-06-01' AND '2026-06-30';",
    ],

    [
        'titulo'    => 'P6. Quantas peças têm "aço" na descrição?',
        'conclusao' => '',
        'sql'       => "SELECT COUNT(*) AS pecas_aco
                        FROM pecas
                        WHERE descricao LIKE '%aço%';",
    ],
 [
        'titulo'    => 'P7. Quantas encomendas estão atrasadas?',
        'conclusao' => '',
        'sql'       => "SELECT COUNT(*) AS atrasadas
                        FROM encomendas
                        WHERE data_entrega IS NULL
                        AND data_prevista < CURDATE();",
    ],

[ 
     'titulo'    => 'P8. Que peças estão "Por encomendar" e de que molde são?',
        'conclusao' => '',
        'sql'       => "SELECT m.referencia, p.npeca, p.descricao, p.quantidade
                        FROM pecas p
                        JOIN moldes m ON m.id = p.molde_id
                        WHERE p.estado = 'Por encomendar'
                        ORDER BY m.referencia, p.npeca;",
 ],
       
[
        'titulo'    => 'P9. Que fornecedores ainda têm encomendas por entregar?',
        'conclusao' => '',
        'sql'       => "SELECT f.nome, e.id AS encomenda, e.data_prevista
                        FROM encomendas e
                        JOIN fornecedores f ON f.id = e.fornecedor_id
                        WHERE e.data_entrega IS NULL
                        ORDER BY e.data_prevista;",
    ],


    // ================= Sessão A3 — Compras por fornecedor =================

    [
        'titulo'    => 'P10. Quantas encomendas foram feitas a cada fornecedor?',
        'conclusao' => 'A Aços do Pinhal é o fornecedor com mais encomendas (26), seguida da TransMoldes Logística (18) e da AçoNorte (17).',
        'sql'       => "
            SELECT f.nome AS 'Fornecedor', COUNT(*) AS 'Encomendas'
            FROM encomendas e
            JOIN fornecedores f ON f.id = e.fornecedor_id
            GROUP BY f.nome
            ORDER BY COUNT(*) DESC
        ",
    ],

    [
        'titulo'    => 'P11. Quanto se comprou, em euros, a cada fornecedor?',
        'conclusao' => 'A HotFlow Sistemas é o fornecedor com mais valor comprado (82 504,78 €), apesar de ter só 14 encomendas: os sistemas de injeção são muito caros.',
        'sql'       => "
            SELECT f.nome AS 'Fornecedor',
                   ROUND(SUM(p.quantidade * p.preco_unitario), 2) AS 'Valor (€)'
            FROM encomendas e
            JOIN fornecedores f ON f.id = e.fornecedor_id
            JOIN pecas p        ON p.encomenda_id = e.id
            GROUP BY f.nome
            ORDER BY SUM(p.quantidade * p.preco_unitario) DESC
        ",
    ],

    [
        'titulo'    => 'P12. Número de encomendas e valor comprado por fornecedor, numa só tabela',
        'conclusao' => 'Depois do JOIN com as peças, cada linha é uma peça e não uma encomenda; por isso conta-se com COUNT(DISTINCT e.id). Com COUNT(*) a Aços do Pinhal apareceria com 40 encomendas em vez de 26.',
        'sql'       => "
            SELECT f.nome AS 'Fornecedor',
                   COUNT(DISTINCT e.id) AS 'Encomendas',
                   ROUND(SUM(p.quantidade * p.preco_unitario), 2) AS 'Valor (€)'
            FROM encomendas e
            JOIN fornecedores f ON f.id = e.fornecedor_id
            JOIN pecas p        ON p.encomenda_id = e.id
            GROUP BY f.nome
            ORDER BY SUM(p.quantidade * p.preco_unitario) DESC
        ",
    ],

    [
        'titulo'    => 'P13. Qual é o valor médio de cada encomenda, por fornecedor?',
        'conclusao' => 'Uma encomenda à HotFlow vale em média 5 893,20 €; aos fornecedores de normalizados vale menos de 170 €. São compras muito diferentes, que pedem um acompanhamento diferente.',
        'sql'       => "
            SELECT f.nome AS 'Fornecedor',
                   ROUND(SUM(p.quantidade * p.preco_unitario) / COUNT(DISTINCT e.id), 2) AS 'Valor médio por encomenda (€)'
            FROM encomendas e
            JOIN fornecedores f ON f.id = e.fornecedor_id
            JOIN pecas p        ON p.encomenda_id = e.id
            GROUP BY f.nome
            ORDER BY SUM(p.quantidade * p.preco_unitario) / COUNT(DISTINCT e.id) DESC
        ",
    ],

    [
        'titulo'    => 'P14. Quanto se comprou por tipo de fornecedor?',
        'conclusao' => 'Os aços (106 746,96 €) e os sistemas de injeção (82 504,78 €) são de longe os maiores gastos. Os normalizados, apesar de muitas encomendas, valem menos de 6 000 €.',
        'sql'       => "
            SELECT f.tipo AS 'Tipo de fornecedor',
                   ROUND(SUM(p.quantidade * p.preco_unitario), 2) AS 'Valor (€)'
            FROM encomendas e
            JOIN fornecedores f ON f.id = e.fornecedor_id
            JOIN pecas p        ON p.encomenda_id = e.id
            GROUP BY f.tipo
            ORDER BY SUM(p.quantidade * p.preco_unitario) DESC
        ",
    ],

    [
        'titulo'    => 'P15. Que fornecedores têm mais de 10 000 € de compras?',
        'conclusao' => 'Só 6 dos 15 fornecedores passam os 10 000 €. O WHERE filtra linhas antes de agrupar; o HAVING filtra os grupos depois de somar.',
        'sql'       => "
            SELECT f.nome AS 'Fornecedor',
                   ROUND(SUM(p.quantidade * p.preco_unitario), 2) AS 'Valor (€)'
            FROM encomendas e
            JOIN fornecedores f ON f.id = e.fornecedor_id
            JOIN pecas p        ON p.encomenda_id = e.id
            GROUP BY f.nome
            HAVING SUM(p.quantidade * p.preco_unitario) > 10000
            ORDER BY SUM(p.quantidade * p.preco_unitario) DESC
        ",
    ],

    [
        'titulo'    => 'P16. Que percentagem do valor total representa cada fornecedor?',
        'conclusao' => 'Do total de 274 747,41 €, a HotFlow representa 30%. Os 3 maiores fornecedores juntos valem cerca de 65% das compras: é aqui que uma negociação tem mais impacto (base da classificação ABC, sessão A7).',
        'sql'       => "
            SELECT f.nome AS 'Fornecedor',
                   ROUND(SUM(p.quantidade * p.preco_unitario), 2) AS 'Valor (€)',
                   ROUND(100 * SUM(p.quantidade * p.preco_unitario)
                         / (SELECT SUM(quantidade * preco_unitario) FROM pecas WHERE encomenda_id IS NOT NULL), 1) AS '% do total'
            FROM encomendas e
            JOIN fornecedores f ON f.id = e.fornecedor_id
            JOIN pecas p        ON p.encomenda_id = e.id
            GROUP BY f.nome
            ORDER BY SUM(p.quantidade * p.preco_unitario) DESC
        ",
    ],

];
// Mostra o resultado de uma consulta como tabela HTML (serve para qualquer consulta)
function mostrar_tabela(PDO $pdo, string $sql): void {
    try {
        $linhas = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo '<p class="msg erro">Erro no SQL: ' . h($e->getMessage()) . '</p>';
        return;
    }
    if (!$linhas) {
        echo '<p>Sem resultados.</p>';
        return;
    }
    echo '<table><tr>';
    foreach (array_keys($linhas[0]) as $coluna) {
        echo '<th>' . h($coluna) . '</th>';
    }
    echo '</tr>';
    foreach ($linhas as $linha) {
        echo '<tr>';
        foreach ($linha as $valor) {
            // Números alinhados à direita e com formato português (1 234,56)
            if (is_numeric($valor) && str_contains((string) $valor, '.')) {
                echo '<td style="text-align:right">' . number_format((float) $valor, 2, ',', ' ') . '</td>';
            } elseif (is_numeric($valor)) {
                echo '<td style="text-align:right">' . h($valor) . '</td>';
            } else {
                echo '<td>' . h($valor) . '</td>';
            }
        }
        echo '</tr>';
    }
    echo '</table>';
}

$titulo = 'Análises';
require 'cabecalho.php';
?>
    <h1>Análise de compras</h1>
    <p>Indicadores calculados em SQL a partir das encomendas e das peças.</p>

    <?php foreach ($analises as $a): ?>
        <section class="caixa">
            <h2><?= h($a['titulo']) ?></h2>
            <?php if (trim($a['sql']) === ''): ?>
                <p class="por-resolver">Por resolver — escreva o SQL no ficheiro analises.php.</p>
                </section>
                <?php continue; ?>
            <?php endif; ?>
            <?php mostrar_tabela($pdo, $a['sql']); ?>
            <?php if (!empty($a['conclusao'])): ?>
                <p><strong>Conclusão:</strong> <?= h($a['conclusao']) ?></p>
            <?php endif; ?>
            <details>
                <summary>Ver o SQL</summary>
                <pre><?= h(trim($a['sql'])) ?></pre>
            </details>
        </section>
    <?php endforeach; ?>
<?php require 'rodape.php'; ?>
