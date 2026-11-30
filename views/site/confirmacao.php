<style>
  .confirmacao.pedido-recebido { width: min(calc(100% - 2rem), 780px); margin: 2rem auto 3rem; background: #fffaf1; color: #503326; border: 1px solid #dbc5a7; border-radius: 1.4rem; overflow: hidden; box-shadow: 0 8px 26px #51342720; }
  .pedido-recebido__topo { padding: clamp(1.25rem, 5vw, 2.5rem); text-align: center; color: #fff7ea; background: linear-gradient(#3c2319bb, #3c2319e0), #573724 url("public/assets/img/madeira.png") center / cover; }
  .pedido-recebido__topo h1 { margin: .5rem 0; font-size: clamp(1.5rem, 5vw, 2.4rem); color: inherit; }
  .pedido-recebido__topo p { margin: 0; line-height: 1.5; }
  .pedido-recebido__icone { display: inline-grid; place-items: center; width: 2.4rem; height: 2.4rem; border-radius: 50%; background: #f2e3cb; color: #573724; font-weight: bold; }
  .pedido-recebido__corpo { padding: clamp(1rem, 4vw, 1.8rem); }
  .pedido-recebido .confirmacao__dados { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: .75rem 1.25rem; margin: 0 0 1.35rem; padding: .85rem 1rem; background: #f3e7d5; border-radius: .75rem; }
  .pedido-recebido dt { font-size: .9rem; color: #72513b; }
  .pedido-recebido dd { margin: .2rem 0 0; font-weight: bold; overflow-wrap: anywhere; }
  .pedido-recebido__corpo h2 { margin: 0 0 .35rem; font-size: 1.2rem; }
  .pedido-recebido .lista-itens { margin: 0; padding: 0; list-style: none; }
  .pedido-recebido .lista-itens li { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: .65rem; padding: .65rem 0; border-bottom: 1px solid #e4d2ba; }
  .pedido-recebido .lista-itens small { display: block; color: #72513b; }
  .pedido-recebido .lista-itens li span:last-child { white-space: nowrap; }
  .pedido-recebido .confirmacao__botoes { display: flex; flex-wrap: wrap; gap: .55rem; margin-top: 1.25rem; }
  .pedido-recebido .confirmacao__botoes .botao { display: inline-block; padding: .6rem .85rem; border: 1px solid #69432e; border-radius: .65rem; background: #fffaf1; color: #69432e; text-decoration: none; }
  .pedido-recebido .confirmacao__botoes .botao--primario { background: #69432e; color: #fffaf1; }
  @media (max-width: 440px) { .pedido-recebido .confirmacao__dados { grid-template-columns: 1fr; } }
</style>
<section class="confirmacao pedido-recebido">
  <header class="pedido-recebido__topo">
  <span class="pedido-recebido__icone" aria-hidden="true">✓</span>
  <h1>Pedido realizado com sucesso</h1>
  <p>Recebemos o pedido <strong>#<?= (int) $pedido['id'] ?></strong>. Ele está com status <strong><?= e($pedido['status']) ?></strong> e será atualizado pela loja conforme o pagamento e o envio.</p>

  </header>
  <div class="pedido-recebido__corpo">
  <dl class="confirmacao__dados">
    <div><dt>Entrega em</dt><dd><?= e($pedido['endereco_entrega']) ?></dd></div>
    <div><dt>Total</dt><dd><?= e(moeda($pedido['valor_total'])) ?></dd></div>
  </dl>

  <h2>Itens do pedido</h2>
  <ul class="lista-itens">
    <?php foreach ($pedido['itens'] as $i): ?>
      <li>
        <span><?= (int) $i['quantidade'] ?> × <?= e($i['produto_nome']) ?> <small>(<?= e($i['tamanho']) ?>, <?= e($i['cor']) ?>)</small></span>
        <span><?= e(moeda($i['preco_unitario'] * $i['quantidade'])) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>

  <div class="confirmacao__botoes">
    <a class="botao botao--primario" href="<?= e(url('pedido', 'meusPedidos')) ?>">Ver meus pedidos</a>
    <a class="botao botao--secundario" href="<?= e(url('loja', 'index')) ?>">Continuar comprando</a>
    <a class="botao botao--secundario" href="<?= e(url('pedido', 'verNota', ['id' => $pedido['id']])) ?>">Ver Nota Fiscal</a>
  </div>
  </div>
</section>
