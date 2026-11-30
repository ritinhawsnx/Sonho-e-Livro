<?php
$nomeUser = $_SESSION['nome'] ?? 'Usuário';
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Relatórios</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Cache busting mantido -->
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
    .painel-livraria .topbar {
  flex-wrap: wrap; gap: .75rem; margin: 1rem 0; padding: 1rem 1.25rem;
  border-radius: 1rem; color: #fff6e6;
  background: linear-gradient(#3c2319ab, #3c2319e0), #573724 url("public/assets/img/madeira.png") center / cover;
}
.painel-livraria .topbar h1, .painel-livraria .topbar small { color: #fff6e6; }
.painel-livraria .topbar .pill { color: #513427; background: #f3e6d3; border-color: #c8a783; }
.painel-livraria .topbar .pill strong, .painel-livraria .topbar .pill a { color: inherit; }
.painel-livraria .grade-relatorios { grid-template-columns: repeat(2, minmax(0, 1fr)); margin-block: 1rem; }
.painel-livraria .grade-relatorios .table { min-width: 0; width: 100%; }
.painel-livraria .grade-relatorios th, .painel-livraria .grade-relatorios td { padding: .6rem .5rem; }
@media (max-width: 780px) { .painel-livraria .grade-relatorios { grid-template-columns: minmax(0, 1fr); } }
@media (max-width: 480px) { .painel-livraria .grade-relatorios .table { min-width: 310px; } }
</style>
</head>
<body class="painel-livraria">
<div class="container">
  <div class="topbar">
    <div class="brand">
      <div>
        <h1>Relatórios</h1>
        <small>Indicadores da loja</small>
      </div>
    </div>
    <div class="pill">
      Olá, <strong><?= htmlspecialchars($nomeUser) ?></strong>
      • <a href="index.php?controller=auth&action=logout">Sair</a>
    </div>
  </div>
 <div class="actions" style="margin: 14px 0;">
  <a class="btn" href="index.php?controller=relatorio&action=exportarExcel">
    📊 Exportar para Excel
  </a>
  <a class="btn" href="index.php?controller=relatorio&action=exportarPdf">
    📄 Exportar para PDF
  </a>
</div>

  <!-- Grid principal -->
  <div class="grid grade-relatorios">
    <div class="card">
      <h2>Produtos mais vendidos</h2>
      <div style="overflow-x: auto;">
        <div class="tabela-produtos"><table class="table">
          <thead><tr><th>Produto</th><th>Qtde. vendida</th></tr></thead>
          <tbody>
            <?php foreach ($topProdutos as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['nome']) ?></td>
              <td><?= (int)$p['total_vendido'] ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($topProdutos)): ?>
            <tr><td colspan="2" class="muted">Nenhuma venda registrada ainda.</td></tr>
            <?php endif; ?>
          </tbody>
        </table></div>
      </div>
    </div>
 
    <div class="card">
      <h2>Fornecedores</h2>
      <div style="overflow-x: auto;">
        <div class="tabela-produtos"><table class="table">
          <thead><tr><th>Fornecedor</th><th>Entradas</th><th>Valor total</th></tr></thead>
          <tbody>
            <?php foreach ($fornecedores as $f): ?>
            <tr>
              <td><?= htmlspecialchars($f['nome']) ?></td>
              <td><?= (int)$f['total_entradas'] ?></td>
              <td>R$ <?= number_format((float)$f['valor_total'], 2, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table></div>
      </div>
    </div>
  </div>
 
  <!-- Grid secundário -->
  <div class="grid grade-relatorios">
    <div class="card">
      <h2>Entradas recentes</h2>
      <div style="overflow-x: auto;">
        <div class="tabela-produtos"><table class="table">
          <thead><tr><th>ID</th><th>Fornecedor</th><th>Data</th><th>Valor</th></tr></thead>
          <tbody>
            <?php foreach ($entradas as $e): ?>
            <tr>
              <td>#<?= (int)$e['id'] ?></td>
              <td><?= htmlspecialchars($e['fornecedor_nome']) ?></td>
              <td><?= htmlspecialchars($e['data']) ?></td>
              <td>R$ <?= number_format((float)$e['valor_total'], 2, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table></div>
      </div>
    </div>
 
    <div class="card">
      <h2>Estoque baixo (⚠ atenção)</h2>
      <div style="overflow-x: auto;">
        <div class="tabela-produtos"><table class="table">
          <thead><tr><th>Produto</th><th>ISBNT</th><th>Qtde.</th><th>Mínimo</th></tr></thead>
          <tbody>
            <?php foreach ($baixoEstoque as $b): ?>
            <tr>
              <td><?= htmlspecialchars($b['produto_nome']) ?></td>
             <td><?= htmlspecialchars($b['isbn'] ?? 'Não informado') ?></td>
              <td><?= (int)$b['quantidade'] ?></td>
              <td><?= (int)$b['minimo'] ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($baixoEstoque)): ?>
            <tr><td colspan="4" class="muted">Nenhum item abaixo do estoque mínimo. 🎉</td></tr>
            <?php endif; ?>
          </tbody>
        </table></div>
      </div>
    </div>
  </div>
 
  <div style="margin-top:14px;">
    <a class="btn" href="index.php?controller=auth&action=dashboard">Voltar ao Dashboard</a>
  </div>
</div>
</body>
</html>