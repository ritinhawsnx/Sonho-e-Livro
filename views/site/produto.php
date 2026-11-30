<style>
  .pagina-compra { width: min(100% - 2rem, 1060px); margin: 1.25rem auto 2.75rem; color: #513427; }
  .pagina-compra .migalhas { display:flex; align-items:center; flex-wrap:wrap; gap:.5rem; margin-bottom:1rem; padding:.6rem .75rem; background:#fffaf2; border:1px solid #ddc6a5; border-radius:.85rem; font-size:.9rem; }
  .pagina-compra .migalhas a { padding:.3rem .65rem; border-radius:999px; background:#f2e2cc; color:#60402b; text-decoration:none; }
  .pagina-compra .migalhas a:hover { background:#e8d1b3; text-decoration:underline; }
  .pagina-compra .migalhas a:focus-visible { outline:2px solid #8e6241; outline-offset:2px; }
  .pagina-compra .migalhas [aria-current="page"] { font-weight:bold; overflow-wrap:anywhere; }
  .pagina-compra .migalhas__seta { color:#876649; }
  .pagina-compra .produto {
    display: grid;
    grid-template-columns: minmax(0, 2fr) minmax(0, 3fr);
    overflow: hidden;
    background: #fffaf2;
    border: 1px solid #ddc6a5;
    border-radius: 1.4rem;
    box-shadow: 0 8px 28px #5134271a;
  }
  .pagina-compra .produto__foto {
    display: grid;
    place-items: center;
    padding: clamp(1.25rem, 4vw, 2.5rem);
    background: radial-gradient(ellipse at top, #91674868, #362118c9), #5d3827 url("public/assets/img/madeira.png") center / cover;
  }
  .pagina-compra .produto__foto img {
    display: block;
    width: 100%;
    height: auto;
    max-width: 255px;
    max-height: 360px;
    object-fit: contain;
    filter: drop-shadow(5px 10px 9px #251308a0);
  }
  .pagina-compra .produto__info,
  .pagina-compra .produto__descricao { padding: clamp(1.15rem, 4vw, 2.25rem); }
  .pagina-compra .produto__categoria { margin: 0 0 .65rem; color: #795943; font-size: .92rem; }
  .pagina-compra h1 { margin: 0; font-size: clamp(1.65rem, 4vw, 2.45rem); line-height: 1.13; }
  .pagina-compra .produto__preco { margin: .85rem 0 1rem; font-size: 1.65rem; font-weight: 700; }
  .pagina-compra .produto__preco small { font-size: .85rem; font-weight: 400; }
  .pagina-compra .opcoes { min-width: 0; margin: 0 0 .75rem; padding: 0; border: 0; }
  .pagina-compra .opcoes__lista { display: flex; flex-wrap: wrap; gap: .4rem; margin-top: .35rem; }
  .pagina-compra .opcoes__lista button {
    border: 1px solid #c5a789;
    border-radius: 999px;
    padding: .35rem .65rem;
    background: #fffaf2;
    color: #513427;
    font: inherit;
  }
  .pagina-compra .opcoes__lista button[aria-pressed="true"] { background: #efdfc8; border-color: #765033; }
  .pagina-compra .quantidade { display: flex; align-items: center; gap: .65rem; margin: .8rem 0 1rem; }
  .pagina-compra .quantidade input { width: 4.5rem; padding: .4rem; border: 1px solid #c5a789; border-radius: .4rem; font: inherit; }
  .pagina-compra .compra__botoes { display: flex; flex-wrap: wrap; gap: .6rem; }
  .pagina-compra .compra__botoes .botao {
    flex: 1 1 10rem;
    padding: .7rem .9rem;
    border: 1px solid #603b29;
    border-radius: .65rem;
    font: inherit;
    font-weight: 700;
  }
  .pagina-compra .compra__botoes .botao--primario { background: #603b29; color: #fffaf2; }
  .pagina-compra .compra__botoes .botao--secundario { background: #fffaf2; color: #603b29; }
  .pagina-compra .compra__botoes .botao:disabled { opacity: .55; cursor: not-allowed; }
  .pagina-compra .produto__descricao { grid-column: 1 / -1; border-top: 1px solid #ddc6a5; }
  .pagina-compra .produto__descricao h2 { margin: 0 0 .45rem; font-size: 1.3rem; }
  .pagina-compra .produto__descricao p { margin: 0; line-height: 1.6; }
  @media (max-width: 680px) {
    .pagina-compra .produto { grid-template-columns: 1fr; }
    .pagina-compra .produto__foto img { max-width: 190px; max-height: 255px; }
  }
</style>
<div class="pagina-compra">
<nav class="migalhas" aria-label="Você está em">
  <a href="<?= e(url('loja', 'index')) ?>">Início</a>
  <span class="migalhas__seta" aria-hidden="true">&#8250;</span>
  <a href="<?= e(url('loja', 'index', ['categoria_id' => $produto['categoria_id']])) ?>"><?= e($produto['categoria_nome']) ?></a>
  <span class="migalhas__seta" aria-hidden="true">&#8250;</span>
  <span aria-current="page"><?= e($produto['nome']) ?></span>
</nav>

<article class="produto" data-produto>
  <div class="produto__foto">
    <img src="<?= e($imagem) ?>" alt="<?= e($produto['nome']) ?>" width="640" height="640">
  </div>

  <div class="produto__info">
    <p class="produto__categoria"><?= e($produto['categoria_nome']) ?></p>
    <h1><?= e($produto['nome']) ?></h1>

    <p class="produto__preco" data-preco>
      <small>a partir de</small> <?= e(moeda($precoMin)) ?>
    </p>

    <form class="compra" action="<?= e(url('carrinho', 'adicionar')) ?>" method="post" data-form-compra>
      <?= csrfCampo() ?>
      <input type="hidden" name="variacao_id" value="" data-variacao-id>

      <fieldset class="opcoes" data-grupo="tamanho">
        <legend>Tamanho: <strong data-rotulo-tamanho></strong></legend>
        <div class="opcoes__lista" data-lista-tamanho></div>
      </fieldset>

      <fieldset class="opcoes" data-grupo="cor">
        <legend>Cor: <strong data-rotulo-cor></strong></legend>
        <div class="opcoes__lista" data-lista-cor></div>
      </fieldset>

      <p class="disponibilidade" data-disponibilidade aria-live="polite"></p>

      <div class="quantidade">
        <label for="quantidade">Quantidade</label>
        <input id="quantidade" name="quantidade" type="number" value="1" min="1" max="1" inputmode="numeric" data-quantidade>
      </div>

      <div class="compra__botoes">
        <button type="submit" name="comprar_agora" value="1" class="botao botao--primario" data-botao-compra>Comprar agora</button>
        <button type="submit" class="botao botao--secundario" data-botao-compra>Adicionar ao carrinho</button>
      </div>

      <noscript><p class="aviso aviso--erro">Ative o JavaScript do navegador para escolher tamanho e cor.</p></noscript>
    </form>
  </div>

  <?php if (trim((string) $produto['descricao']) !== ''): ?>
    <section class="produto__descricao">
      <h2>Descrição</h2>
      <p><?= nl2br(e($produto['descricao'])) ?></p>
    </section>
  <?php endif; ?>
</article>
</div>

<script type="application/json" id="variacoes-data"><?= json_encode($variacoes, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
