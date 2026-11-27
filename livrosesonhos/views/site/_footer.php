
<footer class="rodape">

    <div class="rodape__conteudo">

        <div class="rodape__marca">
            <h2>Livros &amp; Sonhos</h2>
            <p>Ler sempre, sonhar sem limites.</p>
        </div>

        <div class="rodape__colunas">

            <div class="rodape__coluna">
                <h3>Navegação</h3>
                <a href="<?= e(url('loja', 'index')) ?>">Página inicial</a>
                <a href="<?= e(url('carrinho', 'index')) ?>">Meu carrinho</a>
                <a href="<?= e(url('pedido', 'meusPedidos')) ?>">Meus pedidos</a>
            </div>

            <div class="rodape__coluna">
                <h3>Minha conta</h3>
                <a href="<?= e(url('cliente', 'login')) ?>">Entrar</a>
                <a href="<?= e(url('cliente', 'cadastro')) ?>">Criar conta</a>
            </div>

            <div class="rodape__coluna">
                <h3>Sobre nós</h3>
                <p>Um espaço para quem ama histórias e descobertas através da leitura.</p>
            </div>

        </div>

        <div class="rodape__direitos">
            <p>© 2026 Livros &amp; Sonhos — Todos os direitos reservados.</p>
        </div>

    </div>

</footer>
<script src="/livrosesonhos/public/assets/js/loja.js"></script>
</body>
</html>

