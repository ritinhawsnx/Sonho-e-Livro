<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Autores | Livros &amp; Sonhos</title>
<style>
body { margin: 0; background: #f5ead7; color: #513427; font: 1rem/1.5 Georgia, serif; }
header { padding: 1rem; color: #fff7ea; background: linear-gradient(#3c2319ab, #3c2319e0), #573724 url("public/assets/img/madeira.png") center / cover; }
header div, main { width: min(calc(100% - 2rem), 980px); margin: auto; }
header div { display: flex; flex-wrap: wrap; gap: .75rem; justify-content: space-between; align-items: center; }
header a, button { padding: .4rem .8rem; border-radius: .6rem; text-decoration: none; }
header a { color: #513427; background: #f5ead7; }
main { padding-bottom: 2rem; }
ul { margin: 0; padding: .65rem 1rem; list-style: none; background: #fffaf1; border: 1px solid #dbc5a7; border-radius: 1rem; }
li + li { border-top: 1px solid #e5d4bd; }
form { display: grid; grid-template-columns: 1fr minmax(10rem, 1fr) auto; gap: .6rem; align-items: center; padding: .65rem 0; }
input, button { font: inherit; }
input { min-width: 0; padding: .45rem .65rem; border: 1px solid #b58f70; border-radius: .5rem; }
button { border: 1px solid #623c29; color: #fffaf1; background: #623c29; cursor: pointer; }
@media (max-width: 590px) { form { grid-template-columns: minmax(0, 1fr) auto; } label { grid-column: 1 / -1; } }
</style>
</head>
<body>
<header><div><strong>Livros &amp; Sonhos</strong><a href="<?= e(url('auth', 'dashboard')) ?>">← Voltar ao painel</a></div></header>
<main>
  <h1>Autores</h1>
  <p>Informe a autoria de cada livro e clique em Salvar.</p>
  <?php foreach (pegarFlashes() as $aviso): ?>
    <p role="status"><?= e($aviso['msg']) ?></p>
  <?php endforeach; ?>
  <?php if (!$livros): ?><p>Nenhum livro cadastrado.</p><?php else: ?>
  <ul>
    <?php foreach ($livros as $livro): $id = (int) $livro['id']; ?>
      <li>
        <form method="post" action="<?= e(url('auth', 'autores')) ?>">
          <?= csrfCampo() ?>
          <input name="produto_id" type="hidden" value="<?= $id ?>">
          <label for="autor-<?= $id ?>"><?= e($livro['nome']) ?></label>
          <input id="autor-<?= $id ?>" name="autor" value="<?= e($livro['autor'] ?? '') ?>" placeholder="Nome do autor" maxlength="180">
          <button type="submit">Salvar</button>
        </form>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>
</main>
</body>
</html>
