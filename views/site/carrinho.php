
<style>
/* =====================================================
   CARRINHO - Livros & Sonhos (layout do Figma)
   Cole no FINAL do public/assets/css/style.css
   (o caminho ../img/madeira.png é relativo a esse CSS)
   ===================================================== */

.titulo-pagina {
  max-width: 1200px;
  margin: 24px auto 16px;
  padding: 0 24px;
  color: #5a3320;
}

/* ---------- carrinho vazio ---------- */
.vazio {
  max-width: 1200px;
  margin: 0 auto;
  padding: 40px 24px;
  color: #5a3320;
}

/* ---------- layout geral: lista à esquerda, resumo à direita ---------- */
.carrinho {
  display: grid;
  grid-template-columns: 1.9fr 1fr;
  gap: 16px;
  align-items: start;
  max-width: 1200px;
  margin: 0 auto 40px;
  padding: 0 24px;
}

/* ---------- quadro de madeira com borda azul ---------- */
.carrinho__itens {
  grid-column: 1;
  grid-row: 1;
  list-style: none;
  margin: 0;
  padding: 20px 0;
  min-height: 450px;
  overflow: hidden;
  color: #fff;
  background: url("/livrosesonhos/public/assets/img/madeira.png") center / cover, #5a3320;
  border: 3px solid #2d9cf0;
  border-radius: 40px;
}

/* linhas (cabeçalho + itens) usam as mesmas colunas */
.carrinho__cabecalho,
.item {
  display: grid;
  grid-template-columns: 72px minmax(0, 1fr) 110px 150px 120px;
  column-gap: 12px;
  align-items: center;
  padding: 0 28px;
  text-align: center;
}

.carrinho__cabecalho {
  padding-bottom: 12px;
  font-size: 17px;
  border-bottom: 2px solid #fff;
}

.carrinho__cabecalho span:first-child {
  grid-column: 1 / 3;
  text-align: left;
}

/* ---------- cada livro ---------- */
.item {
  grid-template-areas:
    "foto nome     preco qtd     total"
    "foto variacao preco remover total";
  row-gap: 4px;
  min-height: 116px;
  padding-top: 12px;
  padding-bottom: 12px;
  border-bottom: 2px solid #fff;
}

/* some com as "caixas" para os itens entrarem direto na grade */
.item__dados,
.item__acoes {
  display: contents;
}

.item__foto {
  grid-area: foto;
}

.item__foto img {
  display: block;
  width: 64px;
  height: 92px;
  object-fit: cover;
  border-radius: 6px;
  background: #3b2113;
}

.item__nome {
  grid-area: nome;
  align-self: end;
  text-align: left;
  color: #fff;
  font-size: 16px;
  text-decoration: none;
}

.item__nome:hover {
  text-decoration: underline;
}

.item__variacao {
  grid-area: variacao;
  align-self: start;
  margin: 0;
  text-align: left;
  font-size: 12px;
  opacity: 0.8;
}

.item__unitario {
  grid-area: preco;
  margin: 0;
  font-size: 14px;
}

.item__subtotal {
  grid-area: total;
  margin: 0;
  font-size: 16px;
}

/* quantidade */
.item__qtd {
  grid-area: qtd;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  margin: 0;
}

.item__qtd label {
  font-size: 12px;
}

.item__qtd input[type="number"] {
  width: 56px;
  padding: 4px;
  border: none;
  border-radius: 8px;
  text-align: center;
  font-family: inherit;
}

/* botão Remover (o formulário que não é o da quantidade) */
.item__acoes > form:not(.item__qtd) {
  grid-area: remover;
  margin: 0;
}

/* botões de texto: Atualizar / Remover */
.carrinho .link {
  padding: 0;
  border: none;
  background: transparent;
  color: #fff;
  font-family: inherit;
  font-size: 12px;
  text-decoration: underline;
  cursor: pointer;
  opacity: 0.85;
}

.carrinho .link:hover {
  opacity: 1;
}

.carrinho .link--perigo {
  color: #ffc2b8;
}

/* ---------- quadro "Resumo" ---------- */
.resumo {
  grid-column: 2;
  grid-row: 1;
  display: flex;
  flex-direction: column;
  min-height: 450px;
  padding: 20px 0 28px;
  text-align: center;
  color: #fff;
  background: url("/livrosesonhos/public/assets/img/madeira.png") center / cover, #5a3320;
  border-radius: 40px;
}

.resumo h2 {
  margin: 0;
  padding: 0 28px 12px;
  font-size: 17px;
  font-weight: normal;
  color: #fff;
  border-bottom: 2px solid #fff;
}

.resumo dl {
  flex: 1;
  margin: 0;
  padding: 16px 28px;
  text-align: left;
}

.resumo dl > div {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  padding: 8px 0;
  font-size: 16px;
}

.resumo dt,
.resumo dd {
  margin: 0;
}

.resumo .resumo__total {
  margin-top: 10px;
  padding-top: 14px;
  font-size: 19px;
  font-weight: bold;
  border-top: 2px solid #fff;
}

/* botão branco "Finalizar compra" */
.resumo .botao {
  display: block;
  width: 70%;
  margin: 0 auto;
  padding: 12px;
  border: none;
  border-radius: 14px;
  text-align: center;
  text-decoration: none;
  font-family: inherit;
  font-size: 17px;
  cursor: pointer;
}

.resumo .botao--primario {
  background: #fff;
  color: #5a3320;
}

.resumo .botao--primario:hover {
  background: #f5ead8;
}

/* "Continuar comprando" discreto */
.resumo .botao--secundario {
  margin-top: 10px;
  padding: 6px;
  background: transparent;
  color: #fff;
  font-size: 14px;
  text-decoration: underline;
}

/* ---------- botão "Esvaziar carrinho" ---------- */
.carrinho__esvaziar {
  grid-column: 1;
  grid-row: 2;
  margin: 0 0 0 20px;
}

.carrinho__esvaziar button {
  padding: 8px 20px;
  border: none;
  border-radius: 8px;
  background: #5a3320;
  color: #fff;
  font-family: inherit;
  font-size: 14px;
  cursor: pointer;
}

.carrinho__esvaziar button:hover {
  background: #7a4a30;
}

/* ---------- celular ---------- */
@media (max-width: 800px) {
  .carrinho {
    grid-template-columns: 1fr;
  }

  .carrinho__itens,
  .resumo,
  .carrinho__esvaziar {
    grid-column: 1;
    grid-row: auto;
  }

  .carrinho__cabecalho {
    display: none;
  }

  .item {
    grid-template-columns: 72px 1fr;
    grid-template-areas:
      "foto nome"
      "foto variacao"
      "foto preco"
      "foto qtd"
      "foto remover"
      "foto total";
    padding: 14px 16px;
    text-align: left;
  }

  .item__qtd {
    justify-content: flex-start;
  }
}
</style>

<h1 class="titulo-pagina">Meu carrinho</h1>

<?php if ($carrinho->vazio()): ?>
  <div class="vazio">
    <p>Seu carrinho está vazio.</p>
    <p>Escolha um produto na vitrine e ele aparece aqui.</p>
    <a class="botao botao--primario" href="<?= e(url('loja', 'index')) ?>">Ver produtos</a>
  </div>
<?php else: ?>
  <div class="carrinho">
    <ul class="carrinho__itens">
      <li class="carrinho__cabecalho">
  <span>Produtos</span>
  <span>preço</span>
  <span>quantidade</span>
  <span>total</span>
</li>
      <?php foreach ($carrinho->itens() as $item): ?>
        <li class="item">
          <a class="item__foto" href="<?= e(url('loja', 'produto', ['id' => $item['produto_id']])) ?>">
            <img src="<?= e($item['imagem']) ?>" alt="" width="96" height="96" loading="lazy">
          </a>

          <div class="item__dados">
            <a class="item__nome" href="<?= e(url('loja', 'produto', ['id' => $item['produto_id']])) ?>"><?= e($item['produto_nome']) ?></a>
            <p class="item__variacao">Tamanho <?= e($item['tamanho']) ?>, cor <?= e($item['cor']) ?></p>
            <p class="item__unitario"><?= e(moeda($item['preco_unitario'])) ?> cada</p>

            <div class="item__acoes">
              <form action="<?= e(url('carrinho', 'atualizar')) ?>" method="post" class="item__qtd">
                <?= csrfCampo() ?>
                <input type="hidden" name="variacao_id" value="<?= (int) $item['variacao_id'] ?>">
                <label for="qtd-<?= (int) $item['variacao_id'] ?>">Qtd.</label>
                <input id="qtd-<?= (int) $item['variacao_id'] ?>" type="number" name="quantidade"
                       value="<?= (int) $item['quantidade'] ?>" min="1" inputmode="numeric" data-autoenviar>
                <button type="submit" class="link">Atualizar</button>
              </form>
              <form action="<?= e(url('carrinho', 'remover')) ?>" method="post">
                <?= csrfCampo() ?>
                <input type="hidden" name="variacao_id" value="<?= (int) $item['variacao_id'] ?>">
                <button type="submit" class="link link--perigo">Remover</button>
              </form>
            </div>
          </div>

          <p class="item__subtotal"><?= e(moeda($carrinho->subtotal($item))) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
    <form action="<?= e(url('carrinho', 'limpar')) ?>" method="post" class="carrinho__esvaziar">
  <?= csrfCampo() ?>
  <button type="submit">Esvaziar carrinho</button>
</form>

    <aside class="resumo" aria-label="Resumo do pedido">
     <h2>Resumo total</h2>
      <dl>
        <div><dt>Produtos (<?= (int) $carrinho->contar() ?>)</dt><dd><?= e(moeda($carrinho->total())) ?></dd></div>
        <div class="resumo__total"><dt>Total</dt><dd><?= e(moeda($carrinho->total())) ?></dd></div>
      </dl>
      <a class="botao botao--primario botao--cheio" href="<?= e(url('pedido', 'checkout')) ?>">Finalizar compra</a>
      <a class="botao botao--secundario botao--cheio" href="<?= e(url('loja', 'index')) ?>">Continuar comprando</a>
    </aside>
  </div>
<?php endif; ?>
