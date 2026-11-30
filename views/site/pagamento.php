<style>
  .finalizar { width: min(calc(100% - 2rem), 1080px); margin: 1.75rem auto 3rem; color: #4f3022; }
  .finalizar .titulo-pagina { width: auto; margin: 0 0 1rem; padding: 0; font-size: clamp(1.8rem, 5vw, 2.55rem); }
  .finalizar .carrinho {
    display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr);
    align-items: start; gap: 1.25rem; width: auto; margin: 0; padding: 0;
  }
  .finalizar .checkout__form, .finalizar .resumo {
    box-sizing: border-box; min-width: 0; width: 100%; max-width: none;
    height: auto; min-height: 0; margin: 0; padding: clamp(1rem, 3vw, 1.65rem);
    border: 1px solid #dbc5a7; border-radius: 1.25rem; box-shadow: 0 5px 18px #51342715;
  }
  .finalizar .checkout__form { background: #fffaf1; }
  .finalizar h2 { margin: 0 0 .85rem; font-size: 1.35rem; }
  .finalizar .opcoes-endereco { display: grid; gap: .5rem; }
  .finalizar .opcoes-endereco__item {
    display: flex; align-items: center; gap: .6rem; padding: .65rem .8rem;
    border: 1px solid #e2cfb5; border-radius: .7rem; cursor: pointer;
  }
  .finalizar .opcoes-endereco__item:has(input:checked) { background: #f3e7d6; border-color: #9b7452; }
  .finalizar input[type="radio"] { accent-color: #653d29; }
  .finalizar .checkout__cliente { margin: .85rem 0; line-height: 1.5; }
  .finalizar #endereco-cadastrado-resumo { border-left: 3px solid #bc946e; padding: .45rem .75rem; }
  .finalizar .campo { margin-bottom: .7rem; }
  .finalizar .campo label { display: block; margin-bottom: .25rem; }
  .finalizar .campo input {
    box-sizing: border-box; width: 100%; padding: .55rem .7rem;
    background: #fff; border: 1px solid #cbb395; border-radius: .5rem; color: inherit; font: inherit;
  }
  .finalizar .checkout__form .botao--primario {
    display: block; width: 100%; padding: .75rem 1rem; background: #623c29;
    border: 1px solid #623c29; border-radius: .65rem; color: #fffaf1; font: inherit; font-weight: bold; cursor: pointer;
  }
  .finalizar .checkout__form .botao--primario:hover { background: #4c2d1f; }
  .finalizar .resumo {
    display: block; color: #fff7ea;
    background: linear-gradient(#3c2319b8, #3c2319de), #573724 url("public/assets/img/madeira.png") center / cover;
  }
  .finalizar .resumo h2 { padding: 0; border: 0; color: inherit; text-align: left; }
  .finalizar .resumo__itens { display: grid; gap: .75rem; margin: 0; padding: 0; list-style: none; }
  .finalizar .resumo__itens li { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: .65rem; text-align: left; }
  .finalizar .resumo__itens small { display: block; margin-top: .2rem; color: #f0d9bd; }
  .finalizar .resumo__itens li > span:last-child { white-space: nowrap; }
  .finalizar .resumo dl { width: auto; margin: 1rem 0 .85rem; }
  .finalizar .resumo .resumo__total { margin: 0; padding: .75rem 0 0; border-top: 1px solid #d8bc96; color: inherit; }
  .finalizar .resumo .link { position: static; display: inline-block; margin: 0; color: inherit; }
  @media (max-width: 680px) { .finalizar .carrinho { grid-template-columns: 1fr; } }
  .finalizar .pgto-metodos, .finalizar .pgto-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .65rem; }
  .finalizar .pgto-metodo {
    display: flex; align-items: center; gap: .5rem; padding: .65rem;
    border: 1px solid #e2cfb5; border-radius: .7rem; cursor: pointer;
  }
  .finalizar .pgto-metodo:has(input:checked) { background: #f3e7d6; border-color: #9b7452; }
  .finalizar .pgto-metodo__card { display: flex; gap: .5rem; align-items: center; }
  .finalizar .pgto-metodo__titulo, .finalizar .pgto-metodo__sub { display: block; }
  .finalizar .pgto-metodo__titulo { font-weight: bold; }
  .finalizar .pgto-metodo__sub { font-size: .85rem; }
  .finalizar .pgto-painel { margin-top: 1rem; padding: .9rem; background: #f8efdf; border-radius: .7rem; }
  .finalizar .pgto-painel h3 { margin: 0 0 .65rem; }
  .finalizar .pgto-grid .campo { margin: 0; }
  .finalizar .pgto-grid .campo--full { grid-column: 1 / -1; }
  .finalizar .pgto-pix img { max-width: 100%; height: auto; }
  .finalizar .pgto-total-fixo { display: flex; justify-content: space-between; gap: .65rem; border-top: 1px solid #d8bc96; margin: 1rem 0 .85rem; padding-top: .75rem; }
  @media (max-width: 420px) { .finalizar .pgto-metodos { grid-template-columns: 1fr; } }
</style>
<section class="finalizar" aria-labelledby="titulo-pagamento">
<h1 class="titulo-pagina" id="titulo-pagamento">Forma de pagamento</h1>

<div class="carrinho">
  <form class="formulario checkout__form" action="<?= e(url('pedido', 'finalizar')) ?>" method="post" novalidate>
    <?= csrfCampo() ?>
    <h2>Selecione o método de pagamento</h2>

    <?php if ($erro): ?><div class="aviso aviso--erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

    <div class="pgto-metodos">
      <label class="pgto-metodo">
        <input type="radio" name="metodo" value="cartao" checked>
        <span class="pgto-metodo__card">
          <span class="pgto-metodo__icone">💳</span>
          <span>
            <span class="pgto-metodo__titulo">Cartão de crédito</span>
            <span class="pgto-metodo__sub">Visa, Master, Elo...</span>
          </span>
        </span>
      </label>
      <label class="pgto-metodo">
        <input type="radio" name="metodo" value="pix">
        <span class="pgto-metodo__card">
          <span class="pgto-metodo__icone">⚡</span>
          <span>
            <span class="pgto-metodo__titulo">Pix</span>
            <span class="pgto-metodo__sub">Aprovação imediata</span>
          </span>
        </span>
      </label>
    </div>

    <div id="bloco-cartao" class="pgto-painel">
      <h3>Dados do cartão</h3>
      <div class="pgto-grid">
        <div class="campo campo--full">
          <label for="numero_cartao">Número do cartão</label>
          <input id="numero_cartao" type="text" name="numero_cartao" inputmode="numeric" maxlength="19" placeholder="0000 0000 0000 0000">
        </div>
        <div class="campo campo--full">
          <label for="nome_cartao">Nome impresso no cartão</label>
          <input id="nome_cartao" type="text" name="nome_cartao" maxlength="100" placeholder="Como está no cartão">
        </div>
        <div class="campo">
          <label for="validade_cartao">Validade</label>
          <input id="validade_cartao" type="text" name="validade_cartao" maxlength="5" placeholder="MM/AA">
        </div>
        <div class="campo">
          <label for="cvv_cartao">CVV</label>
          <input id="cvv_cartao" type="text" name="cvv_cartao" inputmode="numeric" maxlength="4" placeholder="000">
        </div>
      </div>
      <p class="pgto-selo-seguranca">🔒 Ambiente seguro — seus dados de pagamento são protegidos.</p>
    </div>

    <div id="bloco-pix" class="pgto-painel pgto-pix" style="display:none">
      <h3>Pague com Pix</h3>
      <img src="public/assets/img/qrcode-pix.svg" alt="QR Code Pix" width="200" height="200">
      <p>Abra o app do seu banco, escolha pagar com Pix e escaneie o código acima. A confirmação é automática.</p>
    </div>

    <button type="submit" class="botao botao--primario botao--cheio" style="margin-top:1.3rem">Finalizar compra</button>
  </form>

  <aside class="resumo" aria-label="Itens do pedido">
    <h2>Seu pedido</h2>
    <ul class="resumo__itens">
      <?php foreach ($carrinho->itens() as $item): ?>
        <li>
          <span><?= (int) $item['quantidade'] ?> × <?= e($item['produto_nome']) ?>
            <small><?= e($item['tamanho']) ?>, <?= e($item['cor']) ?></small></span>
          <span><?= e(moeda($carrinho->subtotal($item))) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="pgto-total-fixo">
      <span>Total</span>
      <strong><?= e(moeda($carrinho->total())) ?></strong>
    </div>
    <a class="link" href="<?= e(url('pedido', 'checkout')) ?>">Voltar ao endereço</a>
  </aside>
</div>

</section>
<script>
(function () {
  var radios = document.querySelectorAll('input[name="metodo"]');
  var cartao = document.getElementById('bloco-cartao');
  var pix = document.getElementById('bloco-pix');
  function atualizar() {
    var escolhido = document.querySelector('input[name="metodo"]:checked').value;
    cartao.style.display = escolhido === 'cartao' ? '' : 'none';
    pix.style.display = escolhido === 'pix' ? '' : 'none';
  }
  radios.forEach(function (r) { r.addEventListener('change', atualizar); });
  atualizar();
})();
</script>