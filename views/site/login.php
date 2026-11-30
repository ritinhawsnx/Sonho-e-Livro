<style>
  .login-madeira {
    display: grid;
    place-items: center;
    min-height: 70vh;
    padding: 1.5rem 1rem;
    background: #583923 url("public/assets/img/madeira.png") center / cover;
    font-family: Georgia, serif;
    color: #583423;
  }
  .login-madeira .login-cartao {
    box-sizing: border-box;
    width: min(100%, 330px);
    margin: 0;
    padding: 1.4rem 1.5rem .9rem;
    border-radius: 2rem;
    background: #f5ead7;
    color: inherit;
    text-align: center;
  }
  .login-cartao__marca { display: block; width: 64px; margin: 0 auto .4rem; }
  .login-madeira .login-cartao h1 { margin: 0 0 1rem; font-size: clamp(1.4rem, 6vw, 2rem); color: inherit; }
  .login-cartao__rotulo {
    position: absolute;
    width: 1px;
    height: 1px;
    overflow: hidden;
    clip-path: inset(50%);
  }
  .login-madeira .login-cartao input {
    box-sizing: border-box;
    display: block;
    width: 100%;
    margin: 0 0 .6rem;
    padding: .55rem .85rem;
    border: 1px solid transparent;
    border-radius: 999px;
    background: #fff;
    color: inherit;
    font: inherit;
  }
  .login-cartao input::placeholder { color: #765544; }
  .login-cartao input:focus-visible { outline: 2px solid #84513b; }
  .login-cartao .botao { border-radius: 999px; background: #583423; color: #fff; }
  .login-cartao__acoes { display: flex; justify-content: center; flex-wrap: wrap; align-items: center; gap: .65rem; margin-top: 2rem; }
  .login-cartao__acoes a { color: inherit; }
  .login-cartao__inicio { display: inline-flex; padding: .25rem; }
</style>

<div class="login-madeira">
  <section class="formulario login-cartao" aria-labelledby="login-titulo">
    <img class="login-cartao__marca" src="public/assets/img/logo-simbolo-livros-sonhos.png" alt="">
    <h1 id="login-titulo">Livros &amp; Sonhos</h1>

    <?php if ($erro): ?><div class="aviso aviso--erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

    <form action="<?= e(url('cliente', 'login')) ?>" method="post" novalidate>
      <?= csrfCampo() ?>
      <label class="login-cartao__rotulo" for="email">E-mail</label>
      <input id="email" type="email" name="email" value="<?= e($email) ?>" placeholder="E-mail" autocomplete="email" required>

      <label class="login-cartao__rotulo" for="senha">Senha</label>
      <input id="senha" type="password" name="senha" placeholder="Senha" autocomplete="current-password" required>

      <button type="submit" class="botao botao--primario">Entrar como cliente</button>
    </form>

    <nav class="login-cartao__acoes" aria-label="Atalhos da conta">
      <a class="login-cartao__inicio" href="<?= e(url('loja', 'index')) ?>" aria-label="Página inicial">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true">
          <path d="M12 3 2 12h3v8h5v-6h4v6h5v-8h3z"/>
        </svg>
      </a>
    </nav>
  </section>
</div>
