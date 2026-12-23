# Gestor de Encomendas e Análise de Compras — Moldes

Base de dados e aplicação web para as compras de uma empresa de moldes (fictícia): fornecedores, moldes, listas de materiais e encomendas. Sobre esses dados, uma **análise de compras em SQL** responde às perguntas que um responsável de compras faz no dia a dia.

> 🚧 Projeto em desenvolvimento (dezembro 2026)

## Porquê este projeto

Trabalhei vários anos em compras na indústria de moldes, na Marinha Grande. Conheço as perguntas que se fazem todos os dias: *a quem compramos mais? quem entrega a tempo? que encomendas estão atrasadas? que moldes estão em risco por falta de peças?*

Este projeto junta essa experiência ao que aprendi em programação e bases de dados: modelar os dados de compras, registá-los numa aplicação e analisá-los em SQL.

## Análise de compras — principais resultados

Dados de exemplo de 2026: **15 fornecedores, 20 moldes, 194 encomendas, 274 747,41 € comprados.**

| Pergunta | Resultado |
| --- | --- |
| A quem compramos mais? | **3 fornecedores concentram 65% do valor comprado.** Só a HotFlow Sistemas representa 30%. |
| Mais encomendas = mais valor? | **Não.** A Aços do Pinhal tem mais encomendas (26), mas a HotFlow tem mais valor com apenas 14: os sistemas de injeção são muito caros. |
| Onde está o dinheiro? | **Aços e sistemas de injeção valem 69% das compras.** Os normalizados, apesar de muitas encomendas, valem menos de 6 000 €. |
| Quanto vale uma encomenda? | De **5 893 €** em média (sistemas de injeção) a **menos de 170 €** (normalizados): compras muito diferentes, que pedem acompanhamento diferente. |
| Há encomendas atrasadas? | Sim: a aplicação calcula-as automaticamente e destaca-as a vermelho, com os dias de atraso. |

Todas as consultas, os resultados e as conclusões podem ser vistos na página **Análises** da aplicação (`analises.php`) e nos ficheiros `a1` a `a3`.

> Os nomes de empresas, clientes e os valores são fictícios, gerados para reproduzir padrões realistas do setor.

## Funcionalidades

**Aplicação (PHP)**

- [x] Base de dados com fornecedores, moldes, encomendas e lista de materiais
- [x] Adicionar, editar e apagar fornecedores
- [x] Lista de materiais de cada molde, ligada às encomendas
- [x] Nova encomenda: escolher o fornecedor e as peças a encomendar
- [x] Encomendas atrasadas destacadas a vermelho, com os dias de atraso
- [x] Página de análises com os resultados das consultas SQL

**Análise de compras (SQL)**

- [x] Preços e valor das peças, das encomendas e dos moldes
- [x] Exploração dos dados (contagens, datas, filtros)
- [x] Encomendas e valor comprado por fornecedor e por tipo de fornecedor
- [ ] Pontualidade de cada fornecedor (% de entregas a tempo)
- [ ] Prazo médio de entrega e atraso médio por fornecedor
- [ ] Valor comprado por mês
- [ ] Classificação ABC dos fornecedores
- [ ] Moldes em risco de atraso por falta de peças

## Tecnologias

- MySQL 8 — consultas com `JOIN`, `GROUP BY`, `HAVING`, subconsultas
- PHP 8 (PDO)
- HTML e CSS
- WampServer e MySQL Workbench

## Modelo de dados

![Modelo E-R](modelo_er_gestor_moldes.png)

| Tabela | Para que serve |
| --- | --- |
| `fornecedores` | Empresas a quem se compra, por tipo (aços, normalizados, sistemas de injeção…) |
| `moldes` | Moldes em produção, com cliente e prazo de entrega |
| `encomendas` | Encomendas a fornecedores, com data prevista e data real de entrega |
| `pecas` | Lista de materiais de cada molde: número de peça, quantidade, preço, estado e localização |

## Como instalar

1. Instalar o [WampServer](https://www.wampserver.com/) (ou outro servidor com PHP e MySQL 8).
2. Copiar os ficheiros para uma pasta dentro de `www`, por exemplo `www/gestor-encomendas`.
3. No MySQL Workbench ou no phpMyAdmin, correr por esta ordem:
   1. `base_dados.sql` — cria a base de dados `gestor_moldes` e as tabelas;
   2. `a2_dados_ficticios.sql` — carrega um ano de dados de exemplo.
4. Abrir `ligacao.php` e preencher a porta e a palavra-passe do MySQL local.
5. Abrir no navegador: `http://localhost/gestor-encomendas/analises.php`

## Estrutura

```
gestor-encomendas/
├── base_dados.sql              # Criação das tabelas e dados iniciais
├── a1_precos.sql               # A1: preços das peças e primeiros cálculos de valor
├── a2_dados_ficticios.sql      # A2: um ano de dados de exemplo
├── a2_explorar.sql             # A2: exploração dos dados
├── a2_renomear_injecao.sql     # Correção de nomes (câmara quente -> sistema de injeção)
├── a3_por_fornecedor.sql       # A3: encomendas e valor por fornecedor
├── analises.php                # Página com as análises: SQL, resultado e conclusão
├── ligacao.php                 # Ligação à base de dados (PDO)
├── funcoes.php                 # Funções comuns (datas, estados)
├── cabecalho.php / rodape.php  # Início e fim comuns a todas as páginas (menu)
├── estilo.css                  # Aspeto comum a todas as páginas
├── fornecedores.php            # Lista de fornecedores
├── fornecedor_form.php         # Adicionar e editar fornecedores
├── fornecedor_apagar.php       # Apagar fornecedores (só sem encomendas)
├── moldes.php                  # Lista de moldes, com peças montadas
├── molde_pecas.php             # Lista de materiais de um molde
├── peca_apagar.php             # Apagar peças ainda por encomendar
├── encomendas.php              # Encomendas, com as atrasadas a vermelho
├── encomenda_form.php          # Nova encomenda com as peças escolhidas
└── modelo_er_gestor_moldes.png # Modelo entidade-relação
```

## O que aprendi

- Modelar uma base de dados a partir de um processo real de compras
- Agregar dados com `GROUP BY`, `SUM`, `COUNT` e filtrar grupos com `HAVING`
- Evitar contagens duplicadas depois de um `JOIN` com `COUNT(DISTINCT ...)`
- Calcular percentagens do total com subconsultas
- Usar `DECIMAL` (e não `FLOAT`) para valores em euros
- Manter os dados consistentes: o mesmo tipo escrito de duas maneiras parte os totais em dois
- Chaves estrangeiras, regras de unicidade e transações
- Ligar PHP a MySQL com PDO e manter palavras-passe fora do repositório

## Próximos passos

- Pontualidade, prazos e atrasos por fornecedor; classificação ABC (SQL)
- Dashboard de compras em **Power BI**, ligado a esta base de dados
- O mesmo circuito de compras num ERP (**Odoo**), comparado com esta análise
- Etiquetas com QR code para seguir cada peça no armazém e na montagem

## Autora

**Ana Marques** — formanda do curso EFA Técnico/a de Desenvolvimento de Software, com experiência em compras na indústria de moldes. Interesse em ERP e análise de dados.

GitHub: [@AnaCris37](https://github.com/AnaCris37)
