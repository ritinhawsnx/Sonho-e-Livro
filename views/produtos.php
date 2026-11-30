<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produtos</title>
    <link rel="icon" type="image/png" href="public/assets/img/logo-simbolo-livros-sonhos.png">
    <link rel="stylesheet" href="public/assets/css/style.css">
    <style>
        body.painel-livraria {
            margin: 0; min-height: 100vh; background: #f5ead7; color: #513427;
            font: 1rem/1.45 Georgia, serif;
        }
        .painel-livraria .container { width: min(calc(100% - 2rem), 1170px); max-width: none; margin-inline: auto; }
        .painel-livraria .header {
            padding: .8rem 0; color: #fff6e6; border: 0;
            background: linear-gradient(#3c2319ab, #3c2319e0), #573724 url("public/assets/img/madeira.png") center / cover;
        }
        .painel-livraria .header-inner, .painel-livraria .user, .painel-livraria .marca-produtos {
            display: flex; align-items: center; flex-wrap: wrap; gap: .6rem;
        }
        .painel-livraria .header-inner { justify-content: space-between; }
        .painel-livraria .marca-produtos strong { font-size: 1.2rem; }
        .painel-livraria .grid {
            display: grid; grid-template-columns: minmax(260px, 1fr) minmax(0, 2fr);
            align-items: start; gap: 1rem; margin-block: 1.5rem 2.5rem; padding: 0;
        }
        .painel-livraria .card {
            min-width: 0; padding: clamp(1rem, 3vw, 1.4rem); background: #fffaf1;
            border: 1px solid #dbc5a7; border-radius: 1.15rem; box-shadow: 0 6px 20px #51342714;
        }
        .painel-livraria .card h2 { margin: 0 0 .9rem; color: inherit; font-size: 1.45rem; }
        .painel-livraria label, .painel-livraria .muted { color: #694832; }
        .painel-livraria .input, .painel-livraria textarea.input {
            box-sizing: border-box; width: 100%; min-width: 0; color: #513427; background: #fff;
            border: 1px solid #cbb395; border-radius: .55rem; font: inherit;
        }
        .painel-livraria textarea.input { resize: vertical; }
        .painel-livraria .btn {
            display: inline-block; padding: .45rem .7rem; background: #f3e6d3; color: #513427;
            border: 1px solid #c8a783; border-radius: .6rem; box-shadow: none; font: inherit; text-decoration: none;
        }
        .painel-livraria .btn:hover { background: #ead5b7; }
        .painel-livraria .btn-primary { background: #623c29; color: #fffaf1; border-color: #623c29; }
        .painel-livraria .btn-primary:hover { background: #482b1d; }
        .painel-livraria .btn-danger { background: #fff4ea; color: #8a3428; border-color: #d3a498; }
        .painel-livraria :focus-visible { outline: 2px solid #8d623c; outline-offset: 2px; }
        .painel-livraria .tabela-produtos { overflow-x: auto; }
        .painel-livraria .table { min-width: 560px; }
        .painel-livraria .table th { background: #f3e6d3; text-align: left; }
        .painel-livraria .table th, .painel-livraria .table td { border-color: #e5d4bd; color: #513427; }
        .painel-livraria .table td:last-child .btn { margin: .1rem; font-size: .88rem; }
        .painel-livraria .tag.ok { color: #34583b; background: #e7efe1; border-color: #aec4a6; }
        .painel-livraria .tag.off { color: #78463a; background: #f4e3db; border-color: #d3a498; }
        @media (max-width: 800px) { .painel-livraria .grid { grid-template-columns: 1fr; } }
    </style>
</head>

<body class="painel-livraria">
    <div class="header">
        <div class="container header-inner">
            <div class="marca-produtos">
                <strong>Livros &amp; Sonhos</strong>
            </div>
            <div class="user">
                Olá, <strong><?= htmlspecialchars($_SESSION['nome'] ?? 'Usuário') ?></strong>
                <!-- BOTÃO DE VOLTAR ADICIONADO AQUI -->
                <a class="btn" href="index.php?controller=auth&action=dashboard">Voltar ao Dashboard</a>
                <a class="btn btn-ghost" href="index.php?controller=auth&action=logout">Sair</a>
            </div>
        </div>
    </div>

    <div class="container grid">
        <div class="card">
            <h2><?= $editar ? "Editar Produto #" . (int)$editar['id'] : "Cadastrar Produto" ?></h2>
        <form method="POST"
      action="index.php?controller=produto&action=salvar"
      enctype="multipart/form-data">

    <?= csrfCampo() ?>

    <input type="hidden" name="id"
           value="<?= $editar ? (int)$editar['id'] : 0 ?>">
<?= csrfCampo() ?>
                <input type="hidden" name="id" value="<?= $editar ? (int)$editar['id'] : 0 ?>">

                <div class="form-group">
                    <label>Categoria</label>
                    <select class="input" name="categoria_id" required>
                        <option value="">Selecione...</option>
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?= (int)$c['id'] ?>"
                                <?= $editar && (int)$editar['categoria_id'] === (int)$c['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nome</label>
                    <input class="input" type="text" name="nome" required
                        value="<?= $editar ? htmlspecialchars($editar['nome']) : '' ?>">
                </div>

                <div class="form-group">
                    <label>Descrição (opcional)</label>
                    <textarea class="input" name="descricao" rows="3"><?= $editar ? htmlspecialchars($editar['descricao'] ?? '') : '' ?></textarea>
                </div>

                <div class="form-group">
                    <label>Imagem do produto (opcional)</label>
                    <input class="input" type="file" name="imagem" accept="image/png, image/jpeg, image/webp">
                    <small class="muted">Formatos: JPG, PNG, WEBP (até 2MB). Salva como ID do produto.</small>
                </div>

                <div class="actions">
                    <button class="btn btn-primary" type="submit">Salvar</button>
                    <a class="btn" href="index.php?controller=produto&action=index">Limpar</a>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Lista de Produtos</h2>
            <div class="tabela-produtos" tabindex="0" role="region" aria-label="Lista de produtos">
            <table class="table">
                <thead>
                    <tr>
                        <th>Imagem</th>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Status</th>
                        <th style="width:220px;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produtos as $p): ?>
                        <tr>
                            <td>
                                <img class="thumb" src="<?= imagemProduto((int)$p['id']) ?>" alt="produto">
                            </td>
                            <td>#<?= (int)$p['id'] ?></td>
                            <td><?= htmlspecialchars($p['nome']) ?></td>
                            <td><?= htmlspecialchars($p['categoria_nome']) ?></td>
                            <td>
                                <?= ((int)$p['ativo'] === 1) ? '<span class="tag ok">Ativo</span>' : '<span class="tag off">Inativo</span>' ?>
                            </td>
                            <td>
                                <a class="btn" href="index.php?controller=produto&action=index&id=<?= (int)$p['id'] ?>">Editar</a>

                                <a class="btn" href="index.php?controller=variacao&action=index&produto_id=<?= (int)$p['id'] ?>">Variações</a>

                                <?php if ((int)$p['ativo'] === 1): ?>
                                    <form method="post" action="index.php?controller=produto&action=toggle" class="form-inline" onsubmit="return confirm('Inativar este produto?')"><?= csrfCampo() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="ativo" value="0"><button class="btn btn-danger" type="submit">Inativar</button></form>
                                <?php else: ?>
                                    <form method="post" action="index.php?controller=produto&action=toggle" class="form-inline"><?= csrfCampo() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="ativo" value="1"><button class="btn btn-success" type="submit">Ativar</button></form>
                                <?php endif; ?>

                                <!-- BOTÃO DE EXCLUIR CHAMANDO A ACTION "deletar" -->
                               
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</body>

</html>
