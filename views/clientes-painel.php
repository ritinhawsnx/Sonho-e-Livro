<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Clientes | Livros &amp; Sonhos</title>
<style>
body {margin:0;background:#f5ead7;color:#513427;font:1rem/1.5 Georgia,serif}
header {padding:1rem;background:linear-gradient(#3c2319ab,#3c2319e0),#573724 url("public/assets/img/madeira.png") center/cover;color:#fff7ea}
header div,main {width:min(calc(100% - 2rem),980px);margin:auto}
header div {display:flex;flex-wrap:wrap;gap:.75rem;align-items:center;justify-content:space-between}
header a {padding:.42rem .8rem;background:#f5ead7;color:#513427;border-radius:999px;text-decoration:none}
main {padding:1rem 0 2rem}
section {padding:1rem;background:#fffaf1;border:1px solid #dbc5a7;border-radius:1rem;overflow-x:auto}
table {width:100%;border-collapse:collapse;text-align:left}
td,th {padding:.6rem;border-bottom:1px solid #e5d4bd;overflow-wrap:anywhere}
th {background:#f3e6d3}
</style>
</head>
<body>
<header><div><strong>Livros &amp; Sonhos</strong><a href="<?= e(url('auth', 'dashboard')) ?>">← Voltar ao painel</a></div></header>
<main>
<h1>Clientes</h1>
<section aria-label="Clientes cadastrados">
<?php if (!$clientes): ?>
<p>Nenhum cliente cadastrado.</p>
<?php else: ?>
<table>
<thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th></tr></thead>
<tbody>
<?php foreach ($clientes as $cliente): ?>
<tr>
<td><?= (int) $cliente['id'] ?></td>
<td><?= e($cliente['nome']) ?></td>
<td><?= e($cliente['email'] ?? '—') ?></td>
<td><?= e($cliente['telefone'] ?? '—') ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</section>
</main>
</body>
</html>