-- =====================================================
-- Sessão A1 — Acrescentar preço unitário às peças
-- Correr no MySQL Workbench, uma parte de cada vez
-- (selecionar as linhas e carregar no raio com cursor: "Execute selected")
-- =====================================================

USE gestor_moldes;

-- -----------------------------------------------------
-- PARTE 1 — Acrescentar a coluna à tabela que já existe
-- -----------------------------------------------------
-- DECIMAL(10,2) = até 10 algarismos, 2 deles depois da vírgula (ex.: 12345678.90)
-- Para dinheiro usa-se sempre DECIMAL, nunca FLOAT: o FLOAT arredonda
-- e 0.10 + 0.20 pode dar 0.30000000000000004.
-- NULL = o preço pode ainda não ser conhecido (peça por cotar).

ALTER TABLE pecas
  ADD COLUMN preco_unitario DECIMAL(10,2) NULL AFTER quantidade;

-- Confirmar que a coluna apareceu
DESCRIBE pecas;


-- -----------------------------------------------------
-- PARTE 2 — Preencher os preços (valores fictícios)
-- -----------------------------------------------------
-- O UPDATE precisa SEMPRE de um WHERE; sem ele, muda TODAS as linhas.
-- Identificamos cada peça pelo molde + número de peça (a regra UNIQUE garante que é só uma).

UPDATE pecas SET preco_unitario = 2850.00 WHERE molde_id = 1 AND npeca = '100';
UPDATE pecas SET preco_unitario = 1950.00 WHERE molde_id = 1 AND npeca = '200';
UPDATE pecas SET preco_unitario =   38.50 WHERE molde_id = 1 AND npeca = '16';
UPDATE pecas SET preco_unitario =   22.90 WHERE molde_id = 1 AND npeca = '25';
UPDATE pecas SET preco_unitario =    4.60 WHERE molde_id = 1 AND npeca = 'e1';
UPDATE pecas SET preco_unitario =    0.35 WHERE molde_id = 1 AND npeca = 'p100';
UPDATE pecas SET preco_unitario =   18.75 WHERE molde_id = 1 AND npeca = 'r001';
UPDATE pecas SET preco_unitario = 1240.00 WHERE molde_id = 2 AND npeca = '101';


-- -----------------------------------------------------
-- PARTE 3 — Primeiras contas com os preços
-- -----------------------------------------------------

-- 3.1 Valor de cada linha da lista de materiais (quantidade × preço)
SELECT npeca,
       descricao,
       quantidade,
       preco_unitario,
       quantidade * preco_unitario AS valor_linha
FROM pecas
ORDER BY valor_linha DESC;

-- 3.2 Valor total de cada molde
SELECT m.referencia,
       SUM(p.quantidade * p.preco_unitario) AS valor_materiais
FROM moldes m
JOIN pecas p ON p.molde_id = m.id
GROUP BY m.referencia;

-- 3.3 Valor de cada encomenda, com o nome do fornecedor
SELECT e.id                                  AS encomenda,
       f.nome                                AS fornecedor,
       SUM(p.quantidade * p.preco_unitario)  AS valor
FROM encomendas e
JOIN fornecedores f ON f.id = e.fornecedor_id
JOIN pecas p        ON p.encomenda_id = e.id
GROUP BY e.id, f.nome
ORDER BY valor DESC;


-- -----------------------------------------------------
-- EXERCÍCIOS (tente sozinha antes de ver a resposta)
-- -----------------------------------------------------
-- E1. Qual é o valor das peças que ainda estão "Por encomendar"?
-- E2. Qual é o valor das peças já montadas no molde M2026-015?
-- E3. Arredonde o valor_linha da consulta 3.1 a 2 casas decimais com ROUND(...).
--     (Dica: aqui não muda nada porque já são 2 casas, mas experimente
--      multiplicar por 1.23 para incluir o IVA e veja a diferença.)
