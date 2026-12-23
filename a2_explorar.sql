-- =====================================================
-- Sessão A2 — Explorar os dados
-- Antes de analisar, um analista conhece os dados: quantos são,
-- de quando a quando, que valores aparecem, onde há buracos.
-- Escreva cada consulta por baixo da pergunta e corra-a no Workbench.
-- As respostas esperadas estão no fim do ficheiro.
-- =====================================================

USE gestor_moldes;

-- Exemplo resolvido: quantos fornecedores há?
SELECT COUNT(*) AS total_fornecedores FROM fornecedores;

-- P1. Quantas encomendas há no total?
--     Dica: COUNT(*)
SELECT COUNT(*) AS total_encomendas FROM encomendas;



-- P2. Qual é a data do primeiro e do último pedido?
--     Dica: MIN(...) e MAX(...) na mesma consulta
SELECT MIN(data_pedido) AS primeiro_pedido,
	   MAX(data_pedido) AS ultimo_pedido FROM encomendas;


-- P3. Quantos tipos de fornecedor diferentes existem? E quais são?
--     Dica: COUNT(DISTINCT tipo) e depois SELECT DISTINCT tipo
SELECT tipo, COUNT(*) AS num_fornecedores
FROM fornecedores
GROUP BY tipo
ORDER BY num_fornecedores DESC;

-- P4. Quais são as 10 peças com o preço unitário mais alto?
--     Mostre npeca, descricao e preco_unitario.
--     Dica: ORDER BY ... DESC  e  LIMIT 10
SELECT npeca, descricao, preco_unitario FROM pecas
ORDER BY preco_unitario DESC
LIMIT 10;


-- P5. Quantas encomendas foram pedidas em junho de 2026?
--     Dica: WHERE data_pedido BETWEEN '2026-06-01' AND '2026-06-30'
SELECT COUNT(*)  AS encomendas_junho 
FROM encomendas
WHERE data_pedido BETWEEN '2026-06-01' AND '2026-06-30';

-- P6. Quantas peças têm "aço" na descrição?
--     Dica: WHERE descricao LIKE '%aço%'
--     (com este tipo de texto o MySQL ignora maiúsculas e acentos)
SELECT COUNT(*) AS pecas_aco
FROM pecas
WHERE descricao LIKE '%aço%';

-- P7. Quantas encomendas ainda não foram entregues?
--     Dica: o campo data_entrega está vazio -> IS NULL (nunca "= NULL")
SELECT COUNT(*) AS atrasadas
FROM encomendas
WHERE data_entrega IS NULL
AND data_prevista < CURDATE();

-- P8. Que peças estão "Por encomendar" e de que molde são?
--     Mostre a referência do molde, npeca, descricao e quantidade.
--     Dica: JOIN entre pecas e moldes
SELECT m.referencia, p.npeca, p.descricao, p.quantidade
FROM pecas p
JOIN moldes m ON m.id = p.molde_id
WHERE p.estado='por encomendar'
ORDER BY m.referencia, p.npeca;

-- DESAFIO. Que fornecedores ainda têm encomendas por entregar?
--     Mostre o nome do fornecedor e a data prevista, das mais antigas para as mais recentes.
SELECT f.nome, e.id AS encomenda, e.data_prevista
FROM encomendas e
JOIN fornecedores f ON f.id = e.fornecedor_id
WHERE e.data_entrega IS NULL
ORDER BY e.data_prevista;



-- =====================================================
-- RESPOSTAS ESPERADAS (só para confirmar)
-- =====================================================
-- P1: 194 encomendas
-- P2: de 11/01/2026 a 23/12/2026
-- P3: 9 tipos (Aços, Normalizados, Tratamentos térmicos, Eletroerosão,
--     Sistemas de injeção, Maquinação externa, Polimento, Texturização, Transportes)
-- P4: as mais caras são sistemas de injeção de 4 bicos (cerca de 8 800 €)
-- P5: 22 encomendas
-- P6: 93 peças
-- P7: 13 encomendas
-- P8: 11 peças, todas de moldes com prazo depois de hoje
