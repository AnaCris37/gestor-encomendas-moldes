-- =====================================================
-- Gestor de Encomendas a Fornecedores - Base de dados
-- Empresa de moldes fictícia
-- =====================================================

SET NAMES utf8mb4;   -- garante que os acentos ficam bem gravados

CREATE DATABASE IF NOT EXISTS gestor_moldes
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gestor_moldes;

-- Apaga as tabelas se já existirem (para poder correr o script de novo)
DROP TABLE IF EXISTS pecas;
DROP TABLE IF EXISTS encomendas;
DROP TABLE IF EXISTS moldes;
DROP TABLE IF EXISTS fornecedores;

-- -----------------------------------------------------
-- Fornecedores
-- -----------------------------------------------------
CREATE TABLE fornecedores (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  nome      VARCHAR(100) NOT NULL,
  contacto  VARCHAR(20),
  email     VARCHAR(100),
  tipo      VARCHAR(50)          -- ex.: Aços, Normalizados, Tratamentos
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Moldes
-- -----------------------------------------------------
CREATE TABLE moldes (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  referencia    VARCHAR(30) NOT NULL UNIQUE,   -- ex.: M2026-015
  cliente       VARCHAR(100),
  data_entrega  DATE                           -- data de entrega do molde ao cliente
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Encomendas a fornecedores
-- -----------------------------------------------------
CREATE TABLE encomendas (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  fornecedor_id  INT NOT NULL,
  data_pedido    DATE NOT NULL,
  data_prevista  DATE,
  data_entrega   DATE,                         -- fica vazia até chegar
  estado         ENUM('Pedida','Confirmada','Entregue','Cancelada') DEFAULT 'Pedida',
  FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- Peças / materiais (lista de materiais de cada molde)
-- -----------------------------------------------------
CREATE TABLE pecas (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  molde_id      INT NOT NULL,
  encomenda_id  INT NULL,                       -- vazio se ainda não foi encomendada
  npeca          VARCHAR(30) NOT NULL,  
  descricao     VARCHAR(150) NOT NULL,
  quantidade    INT NOT NULL DEFAULT 1,
  preco_unitario DECIMAL(10,2) NULL,             -- preço por unidade, em euros (NULL = ainda sem preço)
  estado        ENUM('Por encomendar','Encomendada','Recebida','Montada') DEFAULT 'Por encomendar',
  localizacao   VARCHAR(50),                    -- ex.: Armazém - Prateleira B3
  data_chegada  DATE,
  UNIQUE (molde_id, npeca),                     -- o mesmo número não se repete no mesmo molde
  FOREIGN KEY (molde_id)     REFERENCES moldes(id),
  FOREIGN KEY (encomenda_id) REFERENCES encomendas(id)
) ENGINE=InnoDB;

-- =====================================================
-- Dados de exemplo (nomes fictícios)
-- =====================================================

INSERT INTO fornecedores (nome, contacto, email, tipo) VALUES
  ('Aços do Pinhal, Lda',      '244 000 001', 'encomendas@acospinhal.pt',   'Aços'),
  ('Normalizados Leiria, SA',  '244 000 002', 'vendas@normleiria.pt',       'Normalizados'),
  ('Térmica da Marinha, Lda',  '244 000 003', 'geral@termicamarinha.pt',    'Tratamentos térmicos');

INSERT INTO moldes (referencia, cliente, data_entrega) VALUES
  ('M2026-015', 'Cliente Automóvel A', '2027-02-15'),
  ('M2026-016', 'Cliente Embalagem B', '2027-03-01');

INSERT INTO encomendas (fornecedor_id, data_pedido, data_prevista, data_entrega, estado) VALUES
  (1, '2026-11-20', '2026-12-05', '2026-12-04', 'Entregue'),
  (2, '2026-11-25', '2026-12-10', NULL,         'Confirmada'),
  (3, '2026-12-01', '2026-12-20', NULL,         'Pedida');

INSERT INTO pecas (molde_id, encomenda_id, npeca, descricao, quantidade, preco_unitario, estado, localizacao, data_chegada) VALUES
  (1, 1,  '100',  'Cavidade- bloco  aço 1.2311 ',      1, 2850.00, 'Montada',        'Montagem - Molde M2026-015', '2026-12-04'),
  (1, 1,  '200',  'Bucha - Bloco aço 1.2738 ',         1, 1950.00, 'Recebida',       'Armazém - Prateleira B3',    '2026-12-04'),
  (1, 2,   '16',    'Colunas guia Ø32',              4, 38.50, 'Encomendada',    NULL,                         NULL),
  (1, 2,   '25',   'Casquilhos guia Ø32',            4, 22.90, 'Encomendada',    NULL,                         NULL),
  (1, 2,    'e1',  'Extratores Ø6 x 200',           12, 4.60, 'Encomendada',    NULL,                         NULL),
  (1, 3,   'p100',  'parafuso M10x20',    1, 0.35, 'Encomendada',    NULL,                         NULL),
  (1, NULL, 'r001','record staubli',    2, 18.75, 'Por encomendar', NULL,                         NULL),
  (2, NULL, '101','Postiço Bloco aço 1.2311 - cavidade',   1, 1240.00, 'Por encomendar', NULL,                         NULL);
