<?php
$titulo_lista = $filtros['busca'] !== ''
    ? 'Resultados para “' . $filtros['busca'] . '”'
    : ($categoriaNome ?? (!empty($filtros['promocoes']) ? 'Promoções' : 'Todos os produtos'));

// mantém categoria e busca ao trocar de página
$paramsPagina = array_filter([
    'promocoes' => !empty($filtros['promocoes']) ? 1 : null,
    'categoria_id' => $filtros['categoria_id'] ?: null,
    'q'            => $filtros['busca'] !== '' ? $filtros['busca'] : null,
]);
$vitrineCategoria = $categoriaNome !== null && in_array((int) $filtros['categoria_id'], [1, 2, 3, 4], true);
?>

<?php if ($vitrineCategoria): ?>
<style>
.estante-categoria {
  border: 1px solid #a27a48;
  border-radius: 24px;
  background: #52321f url("public/assets/img/madeira.png") center / cover;
  color: #fff4e4;
  overflow: hidden;
}
.estante-categoria__titulo {
  margin: 0;
  padding: .45rem 1rem;
  border-bottom: 1px solid #fff4e4;
  text-align: center;
  font: italic 600 1.75rem Georgia, serif;
}
.estante-categoria .grade {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  align-items: start;
  gap: 1.15rem 1rem;
  margin: 0 auto;
  padding: 1.75rem 1.25rem 2.25rem;
}
.estante-categoria .card {
  background: transparent;
  border: 0;
  box-shadow: none;
  text-align: center;
}
.estante-categoria .card:nth-child(even) { margin-top: 4rem; }
.estante-categoria .card__link { color: inherit; }
.estante-categoria .card__foto {
  aspect-ratio: 2 / 3;
  width: min(100%, 138px);
  height: auto;
  margin-inline: auto;
  padding: 0;
  background: transparent;
}
.estante-categoria .card__foto img { width: 100%; height: 100%; object-fit: contain; }
.estante-categoria .card__corpo { padding: .4rem 0; }
.estante-categoria .card__nome,
.estante-categoria .card__preco,
.estante-categoria .card__preco small { color: inherit; font-size: .9rem; }
@media (max-width: 760px) {
  .estante-categoria .grade {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    padding-inline: .85rem;
  }
  .estante-categoria .card:nth-child(even) { margin-top: 1rem; }
}
@media (max-width: 420px) {
  .estante-categoria .grade { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
</style>
<?php else: ?>
<style>
.vitrine-titulo {
  width: min(100% - 2rem, 1150px);
  margin: 2.25rem auto 1rem;
  padding-bottom: .65rem;
  border-bottom: 1px solid #bd9968;
  color: #583726;
  font: 600 clamp(1.65rem, 4vw, 2.4rem) Georgia, serif;
}
.grade-vitrine {
  gap: clamp(.6rem, 2vw, 1.4rem);
  padding: .25rem 1rem 2rem;
}
.grade-vitrine .card {
  border: 1px solid #e4d1b5;
  border-radius: 16px;
  background: #fffaf0;
  box-shadow: 0 4px 14px #59381e12;
}
.grade-vitrine .card__link:focus-visible {
  outline: 2px solid #805331;
  outline-offset: -3px;
  border-radius: inherit;
}
.grade-vitrine .card__foto {
  height: clamp(130px, 18vw, 220px);
  padding: .9rem;
  background: linear-gradient(145deg, #f7eddb, #e8d5b9);
  border-bottom: 1px solid #e4d1b5;
}
.grade-vitrine .card__foto img {
  padding: 0;
  filter: drop-shadow(3px 5px 4px #53301d33);
}
.grade-vitrine .card__corpo { padding: .85rem; }
.grade-vitrine .card__categoria { color: #78563f; }
.grade-vitrine .card__nome { font-weight: 600; overflow-wrap: anywhere; }
.grade-vitrine .card__preco { margin-bottom: 0; }
</style>
<?php endif; ?>

<style>
.banner-livraria.banner-destaques {
  box-sizing: border-box;
  width: min(calc(100% - 2rem), 1200px);
  height: auto;
  padding: clamp(.85rem, 3vw, 1.6rem);
  border: 1px solid #986e47;
  border-radius: 24px;
  color: #fff1d9;
  background: radial-gradient(ellipse at top, #75503a90, #382016de),
    #4e3021 url("public/assets/img/madeira.png") center / cover;
  box-shadow: 0 8px 24px #51351d35;
}
.banner-destaques__topo {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: .45rem 1rem;
  margin-bottom: .7rem;
}
.banner-destaques__topo h2 {
  margin: 0;
  color: inherit;
  font: 600 clamp(1.35rem, 4vw, 2rem) Georgia, serif;
}
.banner-destaques__pausa { display: inline-flex; gap: .35rem; align-items: center; font-size: .85rem; }
.banner-destaques__pausa input { accent-color: #a86e44; }
.banner-destaques .banner-livraria__faixa { animation-duration: 34s; }
.banner-destaques .banner-livraria__carrossel:hover .banner-livraria__faixa,
.banner-destaques:has(#pausar-carrossel:checked) .banner-livraria__faixa { animation-play-state: paused; }
.banner-destaques .banner-livraria__grupo {
  align-items: end;
  gap: clamp(.85rem, 3vw, 2rem);
  padding: .75rem clamp(.85rem, 3vw, 2rem) 1rem 0;
}
.banner-destaques .banner-livraria__grupo img {
  width: clamp(92px, 14vw, 152px);
  height: clamp(138px, 21vw, 218px);
  border: 0;
  border-radius: 4px;
  box-shadow: none;
  filter: drop-shadow(5px 7px 5px #241109b0);
}
.banner-destaques .banner-livraria__grupo img:nth-child(even) { transform: translateY(-.55rem); }
@media (prefers-reduced-motion: reduce) {
  .banner-destaques .banner-livraria__carrossel { overflow-x: auto; }
  .banner-destaques .banner-livraria__faixa { animation: none; }
  .banner-destaques .banner-livraria__grupo[aria-hidden],
  .banner-destaques__pausa { display: none; }
}
</style>
<section class="banner-livraria banner-destaques" aria-labelledby="titulo-carrossel">
    <div class="banner-destaques__topo">
        <h2 id="titulo-carrossel">Livros em destaque</h2>
        <label class="banner-destaques__pausa" for="pausar-carrossel">
            <input id="pausar-carrossel" type="checkbox"> Pausar
        </label>
    </div>
    <div class="banner-livraria__carrossel">
        <div class="banner-livraria__faixa">

            <div class="banner-livraria__grupo">
                <img src="public/assets/img/harry-potter.jpg" alt="Harry Potter">
                <img src="public/assets/img/o-hobbit.jpg" alt="O Hobbit">
                <img src="public/assets/img/verity.jpg" alt="Verity">
                <img src="public/assets/img/coraline.jpg" alt="Coraline">
                <img src="public/assets/img/percy-jackson.jpg" alt="Percy Jackson">
                <img src="public/assets/img/como-eu-era-antes-de-voce.jpg" alt="Como Eu Era Antes De Voce">
                 <img src="public/assets/img/a-culpa-e-das-estrelas.jpg" alt="A Culpa é Das Estrelas">
            </div>

            <div class="banner-livraria__grupo" aria-hidden="true">
                <img src="public/assets/img/harry-potter.jpg" alt="">
                <img src="public/assets/img/o-hobbit.jpg" alt="">
                <img src="public/assets/img/verity.jpg" alt="">
                <img src="public/assets/img/coraline.jpg" alt="">
                <img src="public/assets/img/percy-jackson.jpg" alt="">
                <img src="public/assets/img/como-eu-era-antes-de-voce.jpg" alt="">
                <img src="public/assets/img/a-culpa-e-das-estrelas.jpg" alt="">

            </div>

        </div>
    </div>
</section>
 
<?php if ($vitrineCategoria): ?>
  <section class="estante-categoria" aria-labelledby="titulo-categoria">
    <h1 class="estante-categoria__titulo" id="titulo-categoria"><?= e($categoriaNome) ?></h1>
<?php else: ?>
  <h1 class="vitrine-titulo"><?= e($titulo_lista) ?></h1>
<?php endif; ?>

<?php if (!$produtos): ?>
  <div class="vazio">
    <p>Nenhum produto encontrado.</p>
    <p>Tente outro termo de busca ou volte para a vitrine completa.</p>
    <a class="botao botao--secundario" href="<?= e(url('loja', 'index')) ?>">Ver todos os produtos</a>
  </div>
<?php else: ?>
  <ul class="<?= $vitrineCategoria ? 'grade' : 'grade grade-vitrine' ?>">
    <?php foreach ($produtos as $p): $esgotado = (int) $p['estoque_total'] <= 0; ?>
      <li class="card">
        <a class="card__link" href="<?= e(url('loja', 'produto', ['id' => $p['id']])) ?>">
          <div class="card__foto">
            <img src="<?= e($p['imagem']) ?>" alt="<?= e($p['nome']) ?>" loading="lazy" width="400" height="400">
            <?php if ($esgotado): ?><span class="selo">Esgotado</span><?php endif; ?>
          </div>
          <div class="card__corpo">
            <?php if (!$vitrineCategoria): ?>
              <span class="card__categoria"><?= e($p['categoria_nome']) ?></span>
            <?php endif; ?>
            <h2 class="card__nome"><?= e($p['nome']) ?></h2>
            <p class="card__preco"><small>a partir de</small> <?= e(moeda($p['preco_min'])) ?></p>
          </div>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>

  <?php if ($paginas > 1): ?>
    <nav class="paginacao" aria-label="Páginas de produtos">
      <?php if ($pagina > 1): ?>
        <a href="<?= e(url('loja', 'index', $paramsPagina + ['pagina' => $pagina - 1])) ?>">Anterior</a>
      <?php endif; ?>
      <?php for ($i = 1; $i <= $paginas; $i++): ?>
        <a href="<?= e(url('loja', 'index', $paramsPagina + ['pagina' => $i])) ?>"
           class="<?= $i === $pagina ? 'ativa' : '' ?>" <?= $i === $pagina ? 'aria-current="page"' : '' ?>><?= $i ?></a>
      <?php endfor; ?>
      <?php if ($pagina < $paginas): ?>
        <a href="<?= e(url('loja', 'index', $paramsPagina + ['pagina' => $pagina + 1])) ?>">Próxima</a>
      <?php endif; ?>
    </nav>
  <?php endif; ?>
<?php endif; ?>

<?php if ($vitrineCategoria): ?>
  </section>
<?php endif; ?>
