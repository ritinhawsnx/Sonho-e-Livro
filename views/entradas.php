
<?php
$nomeUser = $_SESSION['nome'] ?? 'Usuário';
?>

<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <title>Entradas de Mercadoria - Livros & Sonhos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/png" href="public/assets/img/logo-simbolo-livros-sonhos.png">
    <link rel="stylesheet" href="public/assets/css/style.css?v=<?= time() ?>">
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
    .painel-livraria .topbar { margin-bottom: 1rem; padding: 1rem; border-radius: 1rem; color: #fff6e6; background: linear-gradient(#3c2319ab, #3c2319e0), #573724 url("public/assets/img/madeira.png") center / cover; }
.painel-livraria .topbar small { color: #f6e3c9; }
.painel-livraria .topbar .pill { color: #513427; background: #f3e6d3; border-color: #c8a783; }
.painel-livraria .topbar .pill strong, .painel-livraria .topbar a { color: inherit; }
</style>
</head>

<body class="painel-livraria">

<div class="container">

    <div class="topbar">
        <div class="brand">

            <div>
                <h1>Entradas de Mercadoria</h1>
                <small>Compra e reposição de estoque</small>
            </div>
        </div>

        <div class="pill">
            Olá,
            <strong><?= htmlspecialchars($nomeUser) ?></strong>
            •
            <a href="index.php?controller=auth&action=logout">Sair</a>
        </div>
    </div>

    <!-- FORMULÁRIO DE ENTRADA -->
    <div class="card">

        <h2>Registrar Nova Entrada</h2>
        <?php foreach (pegarFlashes() as $aviso): ?>
            <p role="status" style="padding:.65rem .85rem;background:#e7efe1;color:#34583b;border-radius:.55rem;">
                <?= e($aviso['msg']) ?>
            </p>
        <?php endforeach; ?>

        <form method="post" action="index.php?controller=entrada&action=salvar">

            <?= csrfCampo() ?>

            <label>Fornecedor</label>

            <select class="input" name="fornecedor_id" required>
                <option value="">Selecione...</option>

                <?php foreach ($fornecedores as $f): ?>
                    <option value="<?= (int)$f['id'] ?>">
                        <?= htmlspecialchars($f['nome']) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <h3 style="margin-top:18px;">Itens da entrada</h3>

            <p class="muted" style="font-size:13px;">
                Selecione a variação, informe a quantidade recebida
                e o custo unitário.
            </p>

            <div class="tabela-produtos"><table class="table" id="tabela-itens">

                <thead>
                    <tr>
                        <th>Produto / Variação</th>
                        <th>Quantidade</th>
                        <th>Custo Unitário (R$)</th>
                    </tr>
                </thead>

                <tbody>

                    <?php for ($linha = 0; $linha < 5; $linha++): ?>

                        <tr>
                            <td>

                                <select class="input" name="variacao_id[]">

                                    <option value="">
                                        -- Não usar esta linha --
                                    </option>

                                    <?php foreach ($variacoes as $v): ?>

                                        <option value="<?= (int)$v['id_variacao'] ?>">

                                            <?= htmlspecialchars($v['produto_nome']) ?>

                                            —

                                            <?= htmlspecialchars($v['isbn'] ?? 'Sem ISBN') ?>

                                            (<?= htmlspecialchars($v['formato'] ?? '') ?>
                                            / <?= htmlspecialchars($v['edicao'] ?? '') ?>)

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </td>

                            <td>
                                <input
                                    class="input"
                                    type="number"
                                    min="0"
                                    name="quantidade[]"
                                    value="0">
                            </td>

                            <td>
                                <input
                                    class="input"
                                    type="text"
                                    name="custo_unitario[]"
                                    value="0,00">
                            </td>
                        </tr>

                    <?php endfor; ?>

                </tbody>

            </table></div>

            <div class="actions" style="margin-top:14px;">

                <button class="btn btn-primary" type="submit">
                    Confirmar Entrada
                </button>

            </div>

        </form>

    </div>

    <br><br>

    <!-- HISTÓRICO DE ENTRADAS -->
    <div class="card">

        <h2>Últimas Entradas</h2>

        <div class="tabela-produtos"><table class="table">

            <thead>
                <tr>
                    <th>Código</th>
                    <th>Fornecedor</th>
                    <th>Data</th>
                    <th>Quantidade total</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($entradas)): ?>

                    <?php foreach ($entradas as $e): ?>

                        <tr>

                            <td>
                                #<?= (int)$e['id'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($e['fornecedor'] ?? 'Não informado') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($e['data']) ?>
                            </td>

                            <td>
                                <?= (int)$e['quantidade_total'] ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4">
                            Nenhuma entrada registrada.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table></div>

        <div style="margin-top:14px;">

            <a class="btn" href="index.php?controller=auth&action=dashboard">
                Voltar ao Dashboard
            </a>

        </div>

    </div>

</div>

</body>
</html>
