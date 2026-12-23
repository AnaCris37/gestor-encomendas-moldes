-- =====================================================
-- Sessão A3 (perguntas P10 a P16) — Encomendas e valor comprado por fornecedor
-- Pergunta de negócio: "A quem é que compramos mais?"
-- Escreva cada consulta por baixo da pergunta. Respostas no fim.
-- =====================================================

USE gestor_moldes;

-- -----------------------------------------------------
-- Como funciona o GROUP BY (exemplo resolvido)
-- -----------------------------------------------------
-- Sem GROUP BY, o COUNT(*) conta a tabela toda e dá um só número.
-- Com GROUP BY, o MySQL faz "montinhos" de linhas com o mesmo valor
-- e aplica o COUNT / SUM / AVG a cada montinho.

SELECT f.tipo, COUNT(*) AS num_fornecedores
FROM fornecedores f
GROUP BY f.tipo
ORDER BY num_fornecedores DESC;

-- Regra de ouro: tudo o que está no SELECT e não é COUNT/SUM/AVG/MIN/MAX
-- tem de estar também no GROUP BY.


-- P10. Quantas encomendas fez a cada fornecedor?
--     Mostre o nome do fornecedor e o número de encomendas,
--     do fornecedor com mais encomendas para o com menos.
--     Tabelas: encomendas + fornecedores
            SELECT f.nome AS 'Fornecedor', COUNT(*) AS 'Encomendas'
            FROM encomendas e
            JOIN fornecedores f ON f.id = e.fornecedor_id
            GROUP BY f.nome
            ORDER BY COUNT(*) DESC;

-- P11. Quanto se comprou, em euros, a cada fornecedor?
--     O valor está nas peças: quantidade * preco_unitario
--     Tabelas: encomendas + fornecedores + pecas (dois JOIN seguidos)
--     Dica: SUM(p.quantidade * p.preco_unitario) e ROUND(..., 2)
            SELECT f.nome AS 'Fornecedor',
                   ROUND(SUM(p.quantidade * p.preco_unitario), 2) AS 'Valor (€)'
            FROM encomendas e
            JOIN fornecedores f ON f.id = e.fornecedor_id
            JOIN pecas p        ON p.encomenda_id = e.id
            GROUP BY f.nome
            ORDER BY SUM(p.quantidade * p.preco_unitario) DESC;

-- P12. ⚠️ Junte as duas numa só consulta: nome, número de encomendas e valor.
--     Use COUNT(*) para as encomendas e compare com a P10.
--     Os números são iguais? Porquê?
--     (Pense: depois do JOIN com as peças, cada linha é uma encomenda ou uma peça?)
--     Depois corrija com COUNT(DISTINCT e.id).
            SELECT f.nome AS 'Fornecedor',
                   COUNT(DISTINCT e.id) AS 'Encomendas',
                   ROUND(SUM(p.quantidade * p.preco_unitario), 2) AS 'Valor (€)'
            FROM encomendas e
            JOIN fornecedores f ON f.id = e.fornecedor_id
            JOIN pecas p        ON p.encomenda_id = e.id
            GROUP BY f.nome
            ORDER BY SUM(p.quantidade * p.preco_unitario) DESC;

-- P13. Qual é o valor médio de cada encomenda, por fornecedor?
--     Dica: valor total / número de encomendas (com o COUNT(DISTINCT ...))
            SELECT f.nome AS 'Fornecedor',
                   ROUND(SUM(p.quantidade * p.preco_unitario) / COUNT(DISTINCT e.id), 2) AS 'Valor médio por encomenda (€)'
            FROM encomendas e
            JOIN fornecedores f ON f.id = e.fornecedor_id
            JOIN pecas p        ON p.encomenda_id = e.id
            GROUP BY f.nome
            ORDER BY SUM(p.quantidade * p.preco_unitario) / COUNT(DISTINCT e.id) DESC;

-- P14. Quanto se comprou por tipo de fornecedor (Aços, Normalizados...)?
            SELECT f.tipo AS 'Tipo de fornecedor',
                   ROUND(SUM(p.quantidade * p.preco_unitario), 2) AS 'Valor (€)'
            FROM encomendas e
            JOIN fornecedores f ON f.id = e.fornecedor_id
            JOIN pecas p        ON p.encomenda_id = e.id
            GROUP BY f.tipo
            ORDER BY SUM(p.quantidade * p.preco_unitario) DESC;

-- P15. Que fornecedores têm mais de 10 000 € de compras?
--     Dica: o WHERE filtra LINHAS antes de agrupar;
--           para filtrar GRUPOS depois de somar, usa-se HAVING:
--           ... GROUP BY f.nome HAVING SUM(...) > 10000
            SELECT f.nome AS 'Fornecedor',
                   ROUND(SUM(p.quantidade * p.preco_unitario), 2) AS 'Valor (€)'
            FROM encomendas e
            JOIN fornecedores f ON f.id = e.fornecedor_id
            JOIN pecas p        ON p.encomenda_id = e.id
            GROUP BY f.nome
            HAVING SUM(p.quantidade * p.preco_unitario) > 10000
            ORDER BY SUM(p.quantidade * p.preco_unitario) DESC;

-- P16 (DESAFIO). Que percentagem do valor total representa cada fornecedor?
--     Dica: o total de todas as compras pode ser uma subconsulta:
--           (SELECT SUM(quantidade * preco_unitario) FROM pecas WHERE encomenda_id IS NOT NULL)
--     Ordene do maior para o menor. O que nota nos primeiros 3?
            SELECT f.nome AS 'Fornecedor',
                   ROUND(SUM(p.quantidade * p.preco_unitario), 2) AS 'Valor (€)',
                   ROUND(100 * SUM(p.quantidade * p.preco_unitario)
                         / (SELECT SUM(quantidade * preco_unitario) FROM pecas WHERE encomenda_id IS NOT NULL), 1) AS '% do total'
            FROM encomendas e
            JOIN fornecedores f ON f.id = e.fornecedor_id
            JOIN pecas p        ON p.encomenda_id = e.id
            GROUP BY f.nome
            ORDER BY SUM(p.quantidade * p.preco_unitario) DESC;



-- =====================================================
-- RESPOSTAS ESPERADAS
-- =====================================================
-- P10: Aços do Pinhal 26, TransMoldes Logística 18, AçoNorte 17, ...
-- P11: HotFlow Sistemas 82 504,78 €; Aços do Pinhal 59 767,72 €; AçoNorte 36 989,73 € ...
-- P12: com COUNT(*) a Aços do Pinhal aparece com 40 e não 26:
--     o JOIN com as peças cria uma linha por PEÇA, e uma encomenda pode ter várias peças.
--     Com COUNT(DISTINCT e.id) volta a 26. (Este erro é muito comum em análises reais!)
-- P13: HotFlow 5 893,20 € por encomenda; TransMoldes 262,25 €; Normalizados Leiria 155,56 €
-- P14: Aços 106 746,96 €; Sistemas de injeção 82 504,78 €; Texturização 19 398,74 € ...
-- P15: 6 fornecedores (HotFlow, Aços do Pinhal, AçoNorte, Texturas & Acabamentos,
--     Erosão Fina, Polimentos Brilho)
-- P16: total = 274 747,41 €; só a HotFlow vale 30%. Os 3 primeiros juntos
--     valem cerca de 65% — é a ideia da classificação ABC (sessão A7).
