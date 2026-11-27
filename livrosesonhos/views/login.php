<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&display=swap">
<style>
.lp, .lp * { box-sizing: border-box; }

.lp {
  position: fixed;
  inset: 0;
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px;
  font-family: 'Cormorant Garamond', Georgia, serif;
    background:
    url('/livrosesonhos/public/assets/img/madeira.png') center / cover no-repeat,
    linear-gradient(135deg, #6b4430, #3e2518);
}

.lp-card {
  width: 100%;
  max-width: 380px;
  padding: 28px 28px 22px;
  border-radius: 36px;
  background: #f7ecdc;
  text-align: center;
  box-shadow: 0 18px 40px rgba(0, 0, 0, .35);
}

.lp-logo {
  display: block;
  width: 90px;
  margin: 0 auto 4px;
}

.lp-titulo {
  margin: 0 0 20px;
  font-size: 2.3rem;
  font-weight: 600;
  letter-spacing: .5px;
  color: #5a3a28;
}

.lp-erro {
  margin-bottom: 12px;
  padding: 8px 14px;
  border-radius: 14px;
  background: #f8d7d0;
  color: #7a1f12;
  font-size: 1rem;
}

.lp-sr {
  position: absolute;
  width: 1px;
  height: 1px;
  overflow: hidden;
  clip: rect(0 0 0 0);
}

.lp-input {
  display: block;
  width: 100%;
  height: 46px;
  margin-bottom: 12px;
  padding: 0 20px;
  border: 2px solid transparent;
  border-radius: 999px;
  background: #fff;
  color: #4a2e1f;
  font-family: inherit;
  font-size: 1.15rem;
}

.lp-input::placeholder { color: #6b4a38; }

.lp-input:focus {
  outline: none;
  border-color: #5a3420;
}

.lp-botao {
  margin: 6px auto 20px;
  padding: 10px 40px;
  border: 0;
  border-radius: 999px;
  background: #5a3420;
  color: #f7ecdc;
  font-family: inherit;
  font-size: 1.15rem;
  cursor: pointer;
}

.lp-botao:hover { background: #432514; }

.lp-links {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  font-size: .95rem;
  color: #4a2e1f;
}

.lp-links a {
  color: inherit;
  text-decoration: none;
}

.lp-links a:hover { text-decoration: underline; }

.lp-home {
  display: inline-flex;
  color: #5a3420;
}
</style>

<main class="lp">
  <section class="lp-card">
   <img class="lp-logo" src="/livrosesonhos/public/assets/img/logo-simbolo-livros-sonhos.png" alt="" onerror="this.style.display='none'">
    <h1 class="lp-titulo">Livros &amp; Sonhos</h1>

    <?php if (!empty($erro)): ?>
      <div class="lp-erro" role="alert"><?= e($erro) ?></div>
    <?php endif; ?>

    <form action="<?= e(url('cliente', 'login')) ?>" method="post" novalidate>
      <?= csrfCampo() ?>

      <label class="lp-sr" for="email">E-mail</label>
      <input class="lp-input" id="email" type="email" name="email"
             value="<?= e($email ?? '') ?>" placeholder="E-mail"
             autocomplete="email" required autofocus>

      <label class="lp-sr" for="senha">Senha</label>
      <input class="lp-input" id="senha" type="password" name="senha"
             placeholder="Senha" autocomplete="current-password" required>

      <button class="lp-botao" type="submit">Entrar</button>
    </form>

    <nav class="lp-links">
      <a href="#">Esqueci minha senha</a>
      <span>&bull;</span>
      <a href="<?= e(url('cliente', 'cadastro')) ?>">Criar conta</a>
      <a class="lp-home" href="<?= e(url('loja', 'index')) ?>" aria-label="Página inicial">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true">
          <path d="M12 3 2 12h3v8h5v-6h4v6h5v-8h3z"/>
        </svg>
      </a>
    </nav>
  </section>
</main>