Livros & Sonhos
Projeto acadêmico de uma livraria virtual. Clientes consultam o catálogo e fazem pedidos pela loja. A equipe usa um painel administrativo e um terminal de caixa (PDV) para as vendas de balcão.
Funcionalidades
- Loja online com catálogo adaptado ao computador e ao celular, busca, categorias, promoções e páginas de produto.
- Área do cliente com login, carrinho, endereço de entrega, finalização do pedido e histórico de compras.
- Painel administrativo com produtos e variações, categorias, autores, consulta de clientes, fornecedores, entradas de mercadoria, estoque e promoções.
- Caixa (PDV) para registrar vendas de balcão. Os relatórios incluem vendas, fornecedores, entradas e estoque baixo, com exportação para Excel (CSV) e opção de salvar em PDF.
Como as partes se conectam
Etapa	Como funciona
Cadastro de produto	O produto representa o livro. A categoria ajuda a organizar a vitrine, e a aba Autores permite registrar a autoria por título.
Variação	Cada variação representa uma opção comercial do livro, como formato ou edição. Ela tem seu próprio preço de venda e pode ter um código de identificação (SKU).
Entrada de mercadoria	A administradora escolhe o fornecedor, a variação e a quantidade recebida. A entrada soma as unidades ao estoque e registra a movimentação.
Promoção	A administradora define um percentual por variação. O preço com desconto aparece na loja e é usado no carrinho e no pedido. Salvar 0% encerra a oferta.
Saída de estoque	Uma venda de balcão ou um pedido online registrado dá baixa nas unidades da variação vendida.
Relatórios	O painel reúne indicadores de produtos vendidos, fornecedores, entradas recentes e estoque baixo.


Perfis de acesso
Perfil	Acesso
Administradora	Dashboard e gestão da loja. Luiza é a administradora cadastrada no ambiente de demonstração.
Vendedora	Login de equipe e operação do caixa. Brenda e Flor são os perfis de demonstração.
Cliente	Conta da loja para finalizar compras e consultar os próprios pedidos.


O acesso da equipe e o acesso do cliente são separados. Para concluir uma compra online, use uma conta de cliente habilitada com e-mail e senha.
Tecnologias
- PHP e MVC para organizar as regras do sistema, o acesso aos dados e as telas.
- PDO e MySQL/MariaDB para conectar o PHP ao banco e executar consultas.
- HTML, CSS e JavaScript para a interface, o layout responsivo e as interações da loja.
- XAMPP para rodar o projeto localmente com Apache e MySQL.

📂 Estrutura do projeto
livrosesonhos/
├── config/
│   ├── db.php
│   └── helpers.php
├── controllers/
│   ├── AuthController.php
│   ├── LojaController.php
│   ├── ProdutoController.php
│   ├── PedidoController.php
│   ├── PromocaoController.php
│   └── VendaController.php
├── models/
│   ├── ClienteSite.php
│   ├── Pedido.php
│   ├── Promocao.php
│   ├── produto.php
│   └── Vitrine.php
├── public/
│   └── assets/
├── views/
│   ├── dashboard.php
│   ├── produtos.php
│   ├── vendas.php
│   └── site/
├── index.php
├── livros.sql
└── README.md
A árvore mostra os arquivos principais. Os controllers conduzem os fluxos, os models consultam e atualizam o banco, e as views exibem as telas.
Exemplo de fluxo no código
Ao abrir um livro na loja, o index.php encaminha a requisição para a ação produto() do LojaController. O controller consulta o model Vitrine para carregar o livro e suas variações. A view views/site/produto.php monta a tela com esses dados. Esse fluxo mostra a divisão do MVC na prática: controller conduz a operação, model acessa os dados e view apresenta a página.


🚀 Como executar no XAMPP
1. Coloque a pasta do projeto em C:\xampp\htdocs\livrosesonhos.
2. Inicie Apache e MySQL no XAMPP. O projeto usa PHP com PDO MySQL, banco MySQL/MariaDB, HTML, CSS e JavaScript. O ambiente local foi conferido com PHP 8.5.13.
3. No phpMyAdmin, importe uma cópia atualizada e sem dados pessoais reais do banco livros para reproduzir a demonstração em outra máquina. Se o projeto já está configurado e funcionando nesse computador, use o banco existente.
4. Confira a conexão em config/db.php e ajuste os dados conforme a instalação local.
5. Abra a loja ou o login da equipe. A área de compra usa o login de cliente.
Sobre livros.sql. O arquivo do projeto é um dump inicial. Para demonstrar todas as funções com uma instalação nova, use a estrutura atualizada do banco local. Ela inclui, por exemplo, cliente_site, pedido, pedido_item, produto.autor e variacao.desconto_percentual.
Se o projeto não abrir
- Se o navegador não acessar a loja, confira se o Apache está iniciado e se o nome da pasta é livrosesonhos.
- Se aparecer erro de conexão, confira se o MySQL está iniciado e se o banco configurado em config/db.php existe.
- Se aparecer erro de tabela ou coluna ausente, confira se você importou a estrutura atualizada do banco.
- Se o checkout voltar ao login, entre pela tela de cliente. A sessão do painel usa o login da equipe.
Demonstração


1. Loja e pedido. Escolha um livro com estoque, selecione a variação e adicione ao carrinho. Clique em Finalizar compra, entre com uma conta de cliente de teste, confirme o endereço e avance até a confirmação. Abra Meus pedidos para mostrar onde o cliente acompanha a compra.

2. Painel administrativo. Entre como Luiza. Em Produtos, abra Variações para explicar a diferença entre o título e a edição vendida. Em Entradas de Mercadoria, mostre como a reposição é registrada por fornecedor. Abra Promoções para explicar como um desconto chega ao preço da loja.

3. Caixa. Entre com Brenda ou Flor, abra Vendas, selecione um cliente de balcão e inclua uma variação com estoque. Confira a quantidade, o preço e o total antes de registrar a venda de teste.

4. Relatórios. Volte ao painel administrativo e mostre Produtos mais vendidos, Fornecedores, Entradas recentes e Estoque baixo. Abra a exportação de relatório para demonstrar o resultado.
Pagamentos. O checkout apresenta Cartão e Pix como opções de demonstração. O código atual registra pedidos e deve ser usado com dados de teste. Ele não integra um serviço de pagamento real.

PDF. Se a Dompdf estiver instalada, o relatório é baixado em PDF. Caso contrário, escolha Imprimir ou salvar como PDF na versão imprimível e use Salvar como PDF no navegador.



👥 Equipe
Integrante	Função
Rita De Cássia	Designer Chefe de Banco de Dados/Back-End
Mariana Crelier	Responsável pela Identidade Visual/Front-End


📄 Licença
Projeto desenvolvido para fins acadêmicos.
