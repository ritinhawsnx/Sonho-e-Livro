<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastrar - Admin | Livros &amp; Sonhos</title>
  <style>
    * { box-sizing: border-box; }
    body {
      min-height: 100vh;
      margin: 0;
      padding: 1rem;
      display: grid;
      place-items: center;
      background: #5a3827 url("public/assets/img/madeira.png") center / cover;
      color: #572f24;
      font: 1rem Georgia, serif;
    }
    main {
      width: min(100%, 365px);
      padding: 1rem clamp(1rem, 6vw, 2rem);
      background: #f5ead7;
      border-radius: 2.25rem;
    }
    img { display: block; width: 54px; margin: 0 auto .25rem; }
    h1 { margin: 0; text-align: center; font-size: clamp(1.4rem, 6vw, 1.95rem); }
    h2 { margin: .5rem 0; font-size: 1.1rem; font-weight: normal; }
    label { display: block; margin: .55rem 0 .2rem; font-size: .9rem; }
    input {
      width: 100%;
      border: 0;
      border-radius: 999px;
      color: inherit;
      background: #fff;
      padding: .55rem .7rem;
      font: inherit;
    }
    .senha { position: relative; }
    .senha input { padding-right: 2.7rem; }
    .senha button { position: absolute; right: .3rem; inset-block: 0; border: 0; background: transparent; color: inherit; }
    .acoes { display: flex; justify-content: center; align-items: center; gap: .75rem; margin-top: .9rem; }
    button { cursor: pointer; }
    .cadastrar { border: 0; border-radius: 999px; background: #653f2d; color: #fff; padding: .45rem 1.15rem; font: inherit; }
    .voltar { display: inline-flex; padding: .3rem; color: inherit; }
  </style>
</head>
<body>
  <main>
    <img src="public/assets/img/logo-simbolo-livros-sonhos.png" alt="">
    <h1>Livros &amp; Sonhos</h1>
    <h2>Cadastrar - Admin</h2>
    <?php if (isset($erroCadastro)): ?>
      <p role="alert"><?= e($erroCadastro) ?></p>
    <?php endif; ?>
    <form action="<?= e(url('usuario', 'store')) ?>" method="post">
      <?= csrfCampo() ?>
      <label for="nome">Nome completo</label>
      <input id="nome" name="nome" autocomplete="name" placeholder="Digite seu nome completo" value="<?= e($nome ?? '') ?>" required>
      <label for="email">E-mail</label>
      <input id="email" name="email" type="email" autocomplete="email" placeholder="Digite seu e-mail" value="<?= e($email ?? '') ?>" required>
      <label for="senha">Senha</label>
      <div class="senha">
        <input id="senha" name="senha" type="password" autocomplete="new-password" placeholder="Crie uma senha" required>
        <button id="mostrar-senha" type="button" aria-label="Mostrar senha" aria-controls="senha" hidden>
          <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
            <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z"/><circle cx="12" cy="12" r="2.5"/>
          </svg>
        </button>
      </div>
      <label for="perfil">Nível de acesso</label>
      <input id="perfil" value="Vendedor" readonly>
      <div class="acoes">
        <button class="cadastrar" type="submit">Cadastrar</button>
        <a class="voltar" href="<?= e(url('auth', 'dashboard')) ?>" aria-label="Voltar ao painel">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true">
            <path d="M12 3 2 12h3v8h5v-6h4v6h5v-8h3z"/>
          </svg>
        </a>
      </div>
    </form>
  </main>
  <script>
    const senha = document.getElementById('senha');
    const mostrar = document.getElementById('mostrar-senha');
    mostrar.hidden = false;
    mostrar.addEventListener('click', () => {
      const visivel = senha.type === 'password';
      senha.type = visivel ? 'text' : 'password';
      mostrar.setAttribute('aria-label', visivel ? 'Ocultar senha' : 'Mostrar senha');
    });
  </script>
</body>
</html>
