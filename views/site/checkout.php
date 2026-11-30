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
</style>
<section class="finalizar" aria-labelledby="titulo-finalizar">
<h1 class="titulo-pagina" id="titulo-finalizar">Finalizar compra</h1>

<div class="carrinho">
  <form class="formulario checkout__form" action="<?= e(url('pedido', 'pagamento')) ?>" method="post" novalidate>
    <?= csrfCampo() ?>
    <h2>Endereço de entrega</h2>

    <?php if ($erro): ?><div class="aviso aviso--erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

    <?php if (!empty($cliente['endereco'])): ?>
    <div class="opcoes-endereco">
      <label class="opcoes-endereco__item"><input type="radio" name="endereco_opcao" value="cadastrado" checked> Usar endereço cadastrado</label>
      <label class="opcoes-endereco__item"><input type="radio" name="endereco_opcao" value="novo"<?= ($old['endereco_opcao'] ?? '') === 'novo' ? ' checked' : '' ?>> Usar outro endereço para este pedido</label>
    </div>
    <p id="endereco-cadastrado-resumo" class="checkout__cliente"><?= nl2br(e($cliente['endereco'])) ?></p>
    <?php endif; ?>

    <div id="bloco-endereco-novo">
      <p class="formulario__intro">Informe o CEP para preencher o endereço automaticamente (ViaCEP).</p>

      <div class="campo">
        <label for="cep">CEP</label>
        <input id="cep" type="text" name="cep" value="<?= e($old['cep'] ?? '') ?>" inputmode="numeric" maxlength="9" placeholder="00000-000">
        <span class="campo__ajuda" id="cep-status"></span>
      </div>

      <div class="campo">
        <label for="rua">Rua / Logradouro</label>
        <input id="rua" type="text" name="rua" value="<?= e($old['rua'] ?? '') ?>" maxlength="150" autocomplete="address-line1">
      </div>

      <div class="campo">
        <label for="numero">Número</label>
        <input id="numero" type="text" name="numero" value="<?= e($old['numero'] ?? '') ?>" maxlength="10">
      </div>

      <div class="campo">
        <label for="complemento">Complemento <span class="campo__opcional">(opcional)</span></label>
        <input id="complemento" type="text" name="complemento" value="<?= e($old['complemento'] ?? '') ?>" maxlength="100" autocomplete="address-line2">
      </div>

      <div class="campo">
        <label for="bairro">Bairro</label>
        <input id="bairro" type="text" name="bairro" value="<?= e($old['bairro'] ?? '') ?>" maxlength="100">
      </div>

      <div class="campo">
        <label for="cidade">Cidade</label>
        <input id="cidade" type="text" name="cidade" value="<?= e($old['cidade'] ?? '') ?>" maxlength="100">
      </div>

      <div class="campo">
        <label for="uf">Estado (UF)</label>
        <input id="uf" type="text" name="uf" value="<?= e($old['uf'] ?? '') ?>" maxlength="2">
      </div>
    </div>

    <p class="checkout__cliente">Pedido em nome de <strong><?= e($cliente['nome']) ?></strong> (CPF <?= e(formatarCpf($cliente['cpf'])) ?>).</p>

    <button type="submit" class="botao botao--primario botao--cheio">Ir para pagamento</button>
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
    <dl>
      <div class="resumo__total"><dt>Total</dt><dd><?= e(moeda($carrinho->total())) ?></dd></div>
    </dl>
    <a class="link" href="<?= e(url('carrinho', 'index')) ?>">Voltar ao carrinho</a>
  </aside>
</div>
</section>

<script>
(function () {
  var radios = document.querySelectorAll('input[name="endereco_opcao"]');
  var blocoNovo = document.getElementById('bloco-endereco-novo');
  var resumo = document.getElementById('endereco-cadastrado-resumo');

  function atualizar() {
    var opcao = document.querySelector('input[name="endereco_opcao"]:checked');
    var usarNovo = !opcao || opcao.value === 'novo';
    blocoNovo.style.display = usarNovo ? '' : 'none';
    if (resumo) resumo.style.display = usarNovo ? 'none' : '';
  }
  if (radios.length) {
    radios.forEach(function (r) { r.addEventListener('change', atualizar); });
    atualizar();
  }

  var cep = document.getElementById('cep');
  var status = document.getElementById('cep-status');
  var mapa = { rua: 'logradouro', bairro: 'bairro', cidade: 'cidade', uf: 'estado' };

  cep.addEventListener('input', function () {
    cep.value = cep.value.replace(/\D/g, '').slice(0, 8).replace(/^(\d{5})(\d)/, '$1-$2');
  });

  cep.addEventListener('blur', function () {
    var digitos = cep.value.replace(/\D/g, '');
    if (digitos.length !== 8) return;
    status.textContent = 'Buscando endereço...';
    fetch('index.php?controller=cep&action=buscar&cep=' + digitos)
      .then(function (r) { return r.json(); })
      .then(function (d) {
        if (d.erro) { status.textContent = d.erro; return; }
        Object.keys(mapa).forEach(function (campo) {
          var el = document.getElementById(campo);
          if (el && d[mapa[campo]]) el.value = d[mapa[campo]];
        });
        status.textContent = '';
        document.getElementById('numero').focus();
      })
      .catch(function () { status.textContent = 'Não foi possível consultar o CEP agora.'; });
  });
})();
</script>
