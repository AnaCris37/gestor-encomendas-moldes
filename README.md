# Gestor de Encomendas a Fornecedores — Moldes

Aplicação web para uma empresa de moldes acompanhar cada peça da lista de materiais de um molde: da encomenda ao fornecedor até à montagem no molde.

> 🚧 Projeto em desenvolvimento (dezembro 2026)

## O problema

Trabalhei vários anos em compras na indústria de moldes, na Marinha Grande. Os sistemas de gestão usados no setor já tratam bem das encomendas a fornecedores e das listas de materiais. O que falta na maioria das empresas é seguir a peça física depois de chegar: em que armazém e prateleira está, e se já foi montada no molde.

Esta aplicação acrescenta essa parte, com etiquetas QR:

- à chegada, cada peça da lista de materiais recebe uma etiqueta com **QR code**;
- ao ler o QR com o telemóvel, regista-se onde a peça está guardada;
- quando a peça é montada, basta ler o QR outra vez e marcá-la como montada;
- em cada molde vê-se o que já está montado, o que está em armazém e o que ainda falta.

## Funcionalidades

- [x] Base de dados com fornecedores, moldes, encomendas e lista de materiais
- [x] Lista de fornecedores
- [x] Lista de moldes
- [x] Adicionar, editar e apagar fornecedores
- [x] Lista de materiais de cada molde, ligada às encomendas
- [x] Nova encomenda: escolher o fornecedor e as peças a encomendar
- [x] Encomendas atrasadas destacadas a vermelho, com os dias de atraso
- [ ] Etiquetas com QR code para imprimir
- [ ] Página da peça (aberta pelo QR): chegada, localização e montagem
- [ ] Composição do molde: percentagem montada e lista do que falta

## Tecnologias

- PHP 8 (PDO)
- MySQL
- HTML e CSS
- JavaScript (geração de QR codes)
- WampServer como servidor local

## Modelo de dados

![Modelo E-R](modelo_er_gestor_moldes.png)

| Tabela | Para que serve |
| --- | --- |
| `fornecedores` | Empresas a quem se encomenda (aços, normalizados, tratamentos térmicos…) |
| `moldes` | Moldes em produção, com cliente e prazo de entrega |
| `encomendas` | Encomendas a fornecedores, com datas prevista e real |
| `pecas` | Lista de materiais de cada molde: número de peça, estado e localização |

## Como instalar

1. Instalar o [WampServer](https://www.wampserver.com/) (ou outro servidor com PHP e MySQL).
2. Copiar os ficheiros para uma pasta dentro de `www`, por exemplo `www/gestor-encomendas`.
3. Importar o ficheiro `base_dados.sql` no phpMyAdmin ou no MySQL Workbench. O script cria a base de dados `gestor_moldes` com dados de exemplo.
4. Abrir `ligacao.php` e preencher a porta e a palavra-passe do MySQL local.
5. Abrir no navegador: `http://localhost/gestor-encomendas/fornecedores.php`

## Estrutura

```
gestor-encomendas/
├── base_dados.sql              # Criação das tabelas e dados de exemplo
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
- Chaves estrangeiras e regras de unicidade (o mesmo número de peça não se repete no mesmo molde)
- Ligar PHP a MySQL com PDO e mostrar dados numa página
- Manter palavras-passe fora do repositório
- Transações: gravar a encomenda e atualizar as peças de uma só vez
- Reaproveitar código com `require` (cabeçalho, rodapé e funções comuns)

## Autora

**Ana Marques** — formanda do curso EFA Técnico/a de Desenvolvimento de Software, com experiência em compras na indústria de moldes.

GitHub: [@AnaCris37](https://github.com/AnaCris37)

