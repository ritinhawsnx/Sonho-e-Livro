<style>
.historico-pedidos { width: min(calc(100% - 2rem), 780px); margin: 2rem auto 3rem; color: #503326; }
.historico-pedidos .titulo-pagina { width: auto; padding: 0; margin: 0 0 1rem; font-size: clamp(1.65rem, 5vw, 2.4rem); }
.historico-pedidos .pedidos { display: grid; gap: 1.25rem; }
.historico-pedidos .pedidos, .historico-pedidos .lista-itens { margin: 0; padding: 0; list-style: none; }
.historico-pedidos .pedido, .historico-pedidos .vazio {
  margin: 0; padding: 0; background: #fffaf1; border: 1px solid #dbc5a7;
  border-radius: 1.25rem; overflow: hidden; box-shadow: 0 6px 20px #5134271a;
}
.historico-pedidos .vazio { padding: 1.25rem; }
.historico-pedidos .pedido__topo {
  display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .65rem;
  padding: 1rem clamp(1rem, 4vw, 1.5rem); color: #fff7ea;
  background: linear-gradient(#3c2319bb, #3c2319e0), #573724 url("public/assets/img/madeira.png") center / cover;
}
.historico-pedidos .pedido__topo h2 { margin: 0; color: inherit; font-size: 1.3rem; }
.historico-pedidos .pedido__topo p { margin: .2rem 0 0; color: #f1dfc8; font-size: .9rem; }
.historico-pedidos .status { padding: .3rem .65rem; border-radius: 999px; background: #f5e4cd; color: #503326; font-size: .9rem; }
.historico-pedidos .pedido__corpo { padding: .85rem clamp(1rem, 4vw, 1.5rem) 1.2rem; }
.historico-pedidos .lista-itens li { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: .65rem; padding: .65rem 0; border-bottom: 1px solid #e4d2ba; }
.historico-pedidos .lista-itens a { color: #68412c; }
.historico-pedidos .lista-itens small { display: block; margin-top: .2rem; color: #72513b; }
.historico-pedidos .lista-itens li > span:last-child { white-space: nowrap; }
.historico-pedidos .pedido__rodape { display: flex; flex-wrap: wrap; justify-content: space-between; gap: .5rem 1rem; margin: .9rem 0; padding: .8rem; background: #f3e7d5; border-radius: .65rem; }
.historico-pedidos .pedido__rodape p { margin: 0; overflow-wrap: anywhere; }
.historico-pedidos .pedido__total { font-weight: bold; }
.historico-pedidos .pedido__corpo > .link { display: inline-block; padding: .55rem .85rem; color: #fffaf1; background: #69432e; border-radius: .6rem; text-decoration: none; }
</style>
<section class="historico-pedidos" aria-labelledby="titulo-pedidos">
<h1 class="titulo-pagina" id="titulo-pedidos">Meus pedidos</h1>

<?php if (!$pedidos): ?>
  <div class="vazio">
    <p>Você ainda não fez nenhum pedido.</p>
    <a class="botao botao--primario" href="<?= e(url('loja', 'index')) ?>">Ver produtos</a>
  </div>
<?php else: ?>
  <ul class="pedidos">
    <?php foreach ($pedidos as $p): ?>
      <li class="pedido">
        <header class="pedido__topo">
          <div>
            <h2>Pedido #<?= (int) $p['id'] ?></h2>
            <p><?= e(date('d/m/Y H:i', strtotime($p['data']))) ?></p>
          </div>
          <span class="status status--<?= e($p['status']) ?>"><?= e($p['status']) ?></span>
        </header>

        <div class="pedido__corpo">
        <ul class="lista-itens">
          <?php foreach ($p['itens'] as $i): ?>
            <li>
              <span><?= (int) $i['quantidade'] ?> × <a href="<?= e(url('loja', 'produto', ['id' => $i['produto_id']])) ?>"><?= e($i['produto_nome']) ?></a>
                <small>(<?= e($i['tamanho']) ?>, <?= e($i['cor']) ?>)</small></span>
              <span><?= e(moeda($i['preco_unitario'] * $i['quantidade'])) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>

        <footer class="pedido__rodape">
          <p>Entrega em: <?= e($p['endereco_entrega']) ?></p>
          <p class="pedido__total">Total <?= e(moeda($p['valor_total'])) ?></p>
        </footer>
        <a class="link" href="<?= e(url('pedido', 'verNota', ['id' => $p['id']])) ?>">Ver Nota Fiscal</a>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
</section>
