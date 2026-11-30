<?php
/** Mostra a mensagem de erro de um campo, se houver. */
$erroCampo = fn(string $c) => isset($erros[$c])
    ? '<span class="campo__erro" id="erro-' . $c . '">' . e($erros[$c]) . '</span>' : '';
$descrito = fn(string $c) => isset($erros[$c]) ? ' aria-invalid="true" aria-describedby="erro-' . $c . '"' : '';
?>
<style>
  .cadastro-madeira {
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 1.25rem;
    background: #583923 url("public/assets/img/madeira.png") center / cover;
    color: #573528;
    font-family: Georgia, serif;
  }
  .cadastro-madeira .formulario {
    box-sizing: border-box;
    width: min(100%, 390px);
    margin: 0;
    padding: 1.1rem clamp(1rem, 5vw, 2rem);
    border-radius: 2.4rem;
    background: #f5ead7;
    color: inherit;
  }
  .cadastro-madeira__marca {
    display: block;
    width: 54px;
    height: auto;
    margin: 0 auto;
  }
  .cadastro-madeira .formulario h1 {
    margin: 0;
    color: #652f24;
    font-size: clamp(1.4rem, 6vw, 2rem);
    text-align: center;
  }
  .cadastro-madeira__titulo { margin: .4rem 0 .65rem; font-size: 1.1rem; }
  .cadastro-madeira .campo { margin-bottom: .55rem; }
  .cadastro-madeira .campo input,
  .cadastro-madeira .campo textarea {
    box-sizing: border-box;
    width: 100%;
    padding: .45rem .85rem;
    border: 1px solid transparent;
    border-radius: 1rem;
    background: #fff;
    color: #573528;
    font: inherit;
  }
  .cadastro-madeira .campo input:focus,
  .cadastro-madeira .campo textarea:focus { outline: 2px solid #84513b; }
  .cadastro-madeira .campo textarea { resize: vertical; }
  .cadastro-madeira__acoes { display: flex; justify-content: center; align-items: center; gap: .75rem; }
  .cadastro-madeira__acoes .botao { border-radius: 999px; background: #643f2d; color: #fff; }
  .cadastro-madeira__inicio { display: inline-flex; padding: .4rem; color: #643f2d; }
</style>
<div class="cadastro-madeira">
<section class="formulario" aria-labelledby="cadastro-titulo">
  <img class="cadastro-madeira__marca" src="public/assets/img/logo-simbolo-livros-sonhos.png" alt="">
  <h1 id="cadastro-titulo">Livros &amp; Sonhos</h1>
  <h2 class="cadastro-madeira__titulo">Criar conta</h2>

  <?php if (isset($erros['geral'])): ?><div class="aviso aviso--erro" role="alert"><?= e($erros['geral']) ?></div><?php endif; ?>

  <form action="<?= e(url('cliente', 'cadastro')) ?>" method="post" novalidate>
    <?= csrfCampo() ?>

    <div class="campo">
      <label for="nome">Nome completo</label>
      <input id="nome" type="text" name="nome" value="<?= e($old['nome']) ?>" maxlength="100" autocomplete="name" required<?= $descrito('nome') ?>>
      <?= $erroCampo('nome') ?>
    </div>

    <div class="campo">
      <label for="email">E-mail</label>
      <input id="email" type="email" name="email" value="<?= e($old['email']) ?>" maxlength="100" autocomplete="email" required<?= $descrito('email') ?>>
      <?= $erroCampo('email') ?>
    </div>

    <div class="campo">
      <label for="cpf">CPF</label>
      <input id="cpf" type="text" name="cpf" value="<?= e(formatarCpf($old['cpf'])) ?>" inputmode="numeric" maxlength="14" placeholder="000.000.000-00" data-mascara="cpf" required<?= $descrito('cpf') ?>>
      <?= $erroCampo('cpf') ?>
    </div>

    <div class="campo">
      <label for="telefone">Telefone <span class="campo__opcional">(opcional)</span></label>
      <input id="telefone" type="text" name="telefone" value="<?= e(formatarTelefone($old['telefone'])) ?>" inputmode="tel" maxlength="15" placeholder="(21) 99999-9999" data-mascara="telefone" autocomplete="tel"<?= $descrito('telefone') ?>>
      <?= $erroCampo('telefone') ?>
    </div>

    <div class="campo">
      <label for="endereco">Endereço</label>
      <textarea id="endereco" name="endereco" rows="3" maxlength="255" autocomplete="street-address" placeholder="Rua, número, bairro, cidade/UF e CEP" required<?= $descrito('endereco') ?>><?= e($old['endereco']) ?></textarea>
      <?= $erroCampo('endereco') ?>
    </div>

    <div class="campo">
      <label for="senha">Senha</label>
      <input id="senha" type="password" name="senha" minlength="8" maxlength="72" autocomplete="new-password" required<?= $descrito('senha') ?>>
      <span class="campo__ajuda">Mínimo de 8 caracteres.</span>
      <?= $erroCampo('senha') ?>
    </div>

    <div class="campo">
      <label for="senha_confirmacao">Confirmar senha</label>
      <input id="senha_confirmacao" type="password" name="senha_confirmacao" maxlength="72" autocomplete="new-password" required<?= $descrito('senha_confirmacao') ?>>
      <?= $erroCampo('senha_confirmacao') ?>
    </div>

    <div class="cadastro-madeira__acoes">
      <button type="submit" class="botao botao--primario">Cadastrar</button>
      <a class="cadastro-madeira__inicio" href="<?= e(url('loja', 'index')) ?>" aria-label="Página inicial">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true">
          <path d="M12 3 2 12h3v8h5v-6h4v6h5v-8h3z"/>
        </svg>
      </a>
    </div>
  </form>

  <p class="formulario__rodape">Já tem conta? <a href="<?= e(url('cliente', 'login')) ?>">Entrar</a></p>
</section>
</div>
