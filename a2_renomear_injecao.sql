-- =====================================================
-- Mudar "câmara quente" para "sistema de injeção" nos dados que já tem
-- (não apaga nada: só altera os nomes)
-- =====================================================

SET NAMES utf8mb4;
USE gestor_moldes;

-- Tipo de fornecedor
UPDATE fornecedores
SET tipo = 'Sistemas de injeção'
WHERE tipo = 'Câmaras quentes';

-- Descrições das peças
UPDATE pecas SET descricao = 'Sistema de injeção 2 bicos'
WHERE descricao = 'Sistema de câmara quente 2 bicos';

UPDATE pecas SET descricao = 'Sistema de injeção 4 bicos'
WHERE descricao = 'Sistema de câmara quente 4 bicos';

UPDATE pecas SET descricao = 'Resistências do sistema de injeção'
WHERE descricao = 'Resistências de câmara quente';

-- Números de peça: CQ-01 passa a SI-01, etc.
UPDATE pecas
SET npeca = CONCAT('SI-', SUBSTRING(npeca, 4))
WHERE npeca LIKE 'CQ-%';

-- Confirmar: deve aparecer "Sistemas de injeção" e nenhuma "câmara quente"
SELECT tipo, COUNT(*) FROM fornecedores GROUP BY tipo;
SELECT npeca, descricao FROM pecas WHERE descricao LIKE '%injeção%';
SELECT COUNT(*) AS ainda_com_camara_quente FROM pecas WHERE descricao LIKE '%câmara quente%';
