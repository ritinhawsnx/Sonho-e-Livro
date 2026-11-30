<!doctype html>
<html lang="pt-BR">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Promoções | Livros &amp; Sonhos</title>
<style>
body {margin:0;background:#f5ead7;color:#513427;font:1rem/1.5 Georgia,serif}
header {padding:1.2rem;color:#fff7ea;background:linear-gradient(#3c2319a8,#3c2319db),#573724 url("public/assets/img/madeira.png") center/cover}
main,header div {width:min(calc(100% - 2rem),980px);margin:auto}
header div {display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.65rem}
.voltar-painel {display:inline-flex;align-items:center;gap:.5rem;padding:.45rem .85rem;border:1px solid #dfc4a2;border-radius:999px;background:#f5ead7;color:#543524;text-decoration:none;font-weight:600}
.voltar-painel:hover {background:#e9d3b5}
.voltar-painel:focus-visible {outline:2px solid #fff7ea;outline-offset:3px}
main {padding:1.25rem 0 2rem}
section {padding:1rem;background:#fffaf1;border:1px solid #dbc5a7;border-radius:1rem;overflow-x:auto}
table {border-collapse:collapse;width:100%;min-width:490px;text-align:left}
th,td {padding:.65rem;border-bottom:1px solid #e5d4bd}
th {background:#f3e6d3}
form {display:flex;align-items:center;gap:.4rem}
input,button {font:inherit;border:1px solid #a07957;border-radius:.5rem;padding:.35rem .55rem}
input {width:4rem}
button {background:#623c29;color:#fffaf1;cursor:pointer}
</style>
<header><div><strong>Livros &amp; Sonhos</strong> <a class="voltar-painel" href="<?= e(url('auth', 'dashboard')) ?>"><span aria-hidden="true">&#8592;</span> Voltar ao painel</a></div></header>
<main>
  <h1>Promoções</h1>
  <p>Informe o desconto de cada variação. Use 0 para encerrar a promoção.</p>
  <?php foreach (pegarFlashes() as $aviso): ?>
    <p role="status"><?= e($aviso['msg']) ?></p>
  <?php endforeach; ?>
  <section aria-label="Descontos da loja">
    <table>
      <thead><tr><th>Livro e variação</th><th>Preço original</th><th>Desconto (%)</th></tr></thead>
      <tbody>
        <?php foreach ($variacoes as $variacao): ?>
          <tr>
            <td><?= e($variacao['nome']) ?><br><small><?= e(implode(' · ', array_filter([$variacao['formato'], $variacao['edicao']]))) ?></small></td>
            <td><?= e(moeda($variacao['preco_venda'])) ?></td>
            <td>
              <form method="post" action="<?= e(url('promocao', 'salvar')) ?>">
                <?= csrfCampo() ?>
                <input type="hidden" name="variacao_id" value="<?= (int) $variacao['id_variacao'] ?>">
                <input type="number" name="desconto" min="0" max="99" step="1" value="<?= (int) $variacao['desconto'] ?>" required aria-label="<?= e('Desconto para ' . $variacao['nome'] . ', variação ' . $variacao['id_variacao']) ?>">
                <button>Salvar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
</main>
</html>
