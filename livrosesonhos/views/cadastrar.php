
<?php
// Evita problemas ao exibir textos na página
function e($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastrar Produto - Livros & Sonhos</title>

    <link rel="stylesheet"
          href="/livros-sonhos/public/css/cadastrar-produto.css">
          <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>

<header class="topo">

    <div class="logo">
        <h2>📖 Livros & Sonhos</h2>
    </div>

    <div class="titulo">
        Produtos
    </div>

    <nav>
        <a href="index.php">Pagina inicial</a>
        <a href="entradas.php">Entradas</a>
        <a href="vendas.php">Vendas</a>
        <a href="relatorios.php">Relatórios</a>
    </nav>

    <div class="perfil">👤</div>

</header>

<main class="conteudo">

    <!-- FORMULÁRIO DE CADASTRO -->

    <section class="formulario-card">

        <h1>Cadastrar Produto</h1>

        <form action="/livros-sonhos/public/index.php?url=produto/salvar"
              method="POST"
              enctype="multipart/form-data">

            <label for="categoria">Categoria</label>

            <select name="categoria" id="categoria" required>

                <option value="">Selecionar...</option>

                <?php foreach (($categorias ?? []) as $categoria): ?>

                    <option value="<?= e($categoria['id_categoria']) ?>">
                        <?= e($categoria['descricao']) ?>
                    </option>

                <?php endforeach; ?>

            </select>


            <label for="nome">Nome</label>

            <input
                type="text"
                name="nome"
                id="nome"
                placeholder="Digitar..."
                required
            >


            <label for="preco">Preço</label>

            <input
                type="number"
                name="preco"
                id="preco"
                step="0.01"
                min="0"
                placeholder="Digitar..."
                required
            >


            <label for="estoque">Estoque</label>

            <input
                type="number"
                name="estoque"
                id="estoque"
                min="0"
                placeholder="Digitar..."
                required
            >


            <label for="descricao">Descrição (opcional)</label>

            <textarea
                name="descricao"
                id="descricao"
                rows="4"
            ></textarea>


            <label for="imagem">Imagem do produto (opcional)</label>

            <input
                type="file"
                name="imagem"
                id="imagem"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <p class="dica">
                Formatos: JPG, WEBP (até 2MB).
            </p>


            <div class="botoes">

                <button type="submit">
                    Salvar
                </button>

                <button type="reset">
                    Limpar
                </button>

            </div>

        </form>

    </section>


    <!-- LISTA DE PRODUTOS -->

    <section class="lista-card">

        <h2>Lista de Produtos</h2>

        <div class="tabela-area">

            <table>

                <thead>

                    <tr>
                        <th>Imagem</th>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (!empty($produtos)): ?>

                        <?php foreach ($produtos as $produto): ?>

                            <tr>

                                <td>
                                    <?php if (!empty($produto['imagem'])): ?>

                                        <img
                                            src="/livros-sonhos/public/imagens/<?= e($produto['imagem']) ?>"
                                            alt="<?= e($produto['nome']) ?>"
                                            width="50"
                                        >

                                    <?php else: ?>

                                        <div class="imagem-vazia"></div>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    #<?= e($produto['id_produto']) ?>
                                </td>

                                <td>
                                    <?= e($produto['nome']) ?>
                                </td>

                                <td>
                                    <?= e($produto['categoria_nome']) ?>
                                </td>

                                <td>
                                    <span class="status">
                                        <?= !empty($produto['ativo']) ? 'Ativo' : 'Inativo' ?>
                                    </span>
                                </td>

                                <td class="acoes">

                                    <a href="/livros-sonhos/public/index.php?url=produto/editar/<?= e($produto['id_produto']) ?>">
                                        <button type="button">Editar</button>
                                    </a>

                                    <form action="/livros-sonhos/public/index.php?url=produto/inativar"
                                          method="POST">

                                        <input type="hidden"
                                               name="id_produto"
                                               value="<?= e($produto['id_produto']) ?>">

                                        <button type="submit">
                                            Inativar
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6">
                                Nenhum produto cadastrado.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>
