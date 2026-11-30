<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Variações (SKU) - <?= htmlspecialchars($produto['nome']) ?></title>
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
            <div>
                <strong>Livros e Sonhos</strong>
            </div>
            <div class="user">
                Olá, <strong><?= htmlspecialchars($_SESSION['nome'] ?? 'Usuário') ?></strong>
                <a class="btn" href="index.php?controller=produto&action=index">Voltar aos Produtos</a>
                <a class="btn btn-ghost" href="index.php?controller=auth&action=logout">Sair</a>
            </div>
        </div>
    </div>

    <div class="container grid">
        <div class="card">
            <h2><?= $editar ? "Editar Variação #" . (int)$editar['id'] : "Cadastrar SKU / Variação" ?></h2>
            <form method="post" action="index.php?controller=variacao&action=salvar">
<?= csrfCampo() ?>
                <input type="hidden" name="id" value="<?= $editar ? (int)$editar['id'] : 0 ?>">
                <input type="hidden" name="produto_id" value="<?= (int)$produto['id'] ?>">

                <div class="form-group">
                    <label>Produto Pai</label>
                    <input class="input" type="text" value="<?= htmlspecialchars($produto['nome']) ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Código SKU (Único)</label>
                    <input class="input" type="text" name="sku" placeholder="Ex: COS-NARUTO-M-PR" required
                        value="<?= $editar ? htmlspecialchars($editar['sku']) : '' ?>">
                </div>

                <div class="form-group">
                    <label>Tamanho (opcional)</label>
                    <input class="input" type="text" name="tamanho" placeholder="Ex: P, M, G, Único"
                        value="<?= $editar ? htmlspecialchars($editar['tamanho'] ?? '') : '' ?>">
                </div>

                <div class="form-group">
                    <label>Cor (opcional)</label>
                    <input class="input" type="text" name="cor" placeholder="Ex: Preto, Vermelho"
                        value="<?= $editar ? htmlspecialchars($editar['cor'] ?? '') : '' ?>">
                </div>

                <div class="form-group">
                    <label>Preço de Venda (R$)</label>
                    <input class="input" type="text" name="preco" required placeholder="0,00"
                        value="<?= $editar ? number_format($editar['preco'], 2, ',', '.') : '' ?>">
                </div>

                <div class="actions">
                    <button class="btn btn-primary" type="submit">Salvar Variação</button>
                    <a class="btn" href="index.php?controller=variacao&action=index&produto_id=<?= (int)$produto['id'] ?>">Limpar</a>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>SKUs de "<?= htmlspecialchars($produto['nome']) ?>"</h2>
            <div class="tabela-produtos" tabindex="0" role="region" aria-label="Lista de variações"><table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>SKU</th>
                        <th>Tamanho</th>
                        <th>Cor</th>
                        <th>Preço</th>
                        <th style="width:180px;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($variacoes)): ?>
                        <tr>
                            <td colspan="6" class="muted">Nenhum SKU cadastrado para este produto.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($variacoes as $v): ?>
                            <tr>
                                <td>#<?= (int)$v['id'] ?></td>
                                <td><strong><?= htmlspecialchars($v['sku']) ?></strong></td>
                                <td><?= htmlspecialchars($v['tamanho'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($v['cor'] ?? '-') ?></td>
                                <td>R$ <?= number_format($v['preco'], 2, ',', '.') ?></td>
                                <td>
                                    <a class="btn" href="index.php?controller=variacao&action=index&produto_id=<?= (int)$produto['id'] ?>&id=<?= (int)$v['id'] ?>">Editar</a>
                                    <form method="post" action="index.php?controller=variacao&action=deletar" class="form-inline" onsubmit="return confirm('Excluir este SKU?')"><?= csrfCampo() ?><input type="hidden" name="produto_id" value="<?= (int)$produto['id'] ?>"><input type="hidden" name="id" value="<?= (int)$v['id'] ?>"><button class="btn btn-danger" type="submit">Excluir</button></form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table></div>
        </div>
    </div>
</body>

</html>