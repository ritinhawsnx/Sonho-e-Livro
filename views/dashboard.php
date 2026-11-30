
<?php
$nome = $_SESSION['nome'] ?? 'Usuário';
$perfil = $_SESSION['perfil'] ?? 'vendedor';
$isAdmin = $perfil === 'admin';


?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Livros & Sonhos</title>

    <link rel="icon" type="image/png" href="public/assets/img/logo-simbolo-livros-sonhos.png">
    <link rel="stylesheet" href="public/assets/css/dashboard.css">
</head>

<body>

<div class="dashboard">

    <!-- MENU LATERAL -->
    <aside class="sidebar">

        <div class="logo">
            <span class="logo-icon">♧</span>
            <h2>Livros & Sonhos</h2>
        </div>

        <nav class="sidebar-nav">

            <a href="#" class="menu-link active">
                <span>⌂</span> Dashboard
            </a>

            <a href="index.php?controller=produto&action=index" class="menu-link">
                <span>▤</span> Livros
            </a>

            <?php if ($isAdmin): ?>
            <a href="index.php?controller=categoria&action=index" class="menu-link">
                <span>▧</span> Categorias
            </a>
            <?php endif; ?>

            <a href="index.php?controller=auth&amp;action=autores" class="menu-link">
                <span>✎</span> Autores
            </a>

            <a href="index.php?controller=auth&amp;action=clientes" class="menu-link">
                <span>♙</span> Clientes
            </a>

            <a href="index.php?controller=venda&action=index" class="menu-link">
                <span>▣</span> Pedidos
            </a>

            <a href="index.php?controller=entrada&action=index" class="menu-link">
                <span>▤</span> Estoques
            </a>

            <a href="index.php?controller=promocao&amp;action=index" class="menu-link">
                <span>◇</span> Promoções
            </a>

            <a href="index.php?controller=relatorio&action=index" class="menu-link">
                <span>▥</span> Relatórios
            </a>

            <?php if ($isAdmin): ?>
            <a href="index.php?controller=usuario&action=create" class="menu-link">
                <span>⚙</span> Cadastrar - Admin
            </a>
            <?php endif; ?>

        </nav>

        <a href="index.php?controller=auth&action=logout" class="logout">
            Sair
        </a>

    </aside>


    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <!-- CABEÇALHO -->
        <header class="header">

            <button class="menu-button" type="button" aria-label="Menu">
                ☰
            </button>

            <div class="search-box">
                <input type="search" placeholder="Pesquisar livros, autores, categorias...">
                <button type="button">⌕</button>
            </div>

            <div class="user-info">
                <div class="user-icon">♙</div>

                <div>
                    <strong><?= e($nome) ?></strong>
                    <small><?= e($isAdmin ? 'Administrador' : 'Vendedor') ?></small>
                </div>
            </div>

        </header>


        <!-- INDICADORES -->
        <section class="kpis">

            <div class="kpi-card">
                <div class="kpi-icon">▤</div>
                <div>
                    <span>Total de livros</span>
                    <strong><?= (int)$kpiTotalProdutos ?></strong>
                </div>
            </div>

            <div class="kpi-card">
                <div class="kpi-icon">♙</div>
                <div>
                    <span>Total de clientes</span>
                    <strong>0</strong>
                </div>
            </div>

            <div class="kpi-card">
                <div class="kpi-icon">🛒</div>
                <div>
                    <span>Pedidos realizados</span>
                    <strong><?= (int)$kpiVendasMes ?></strong>
                </div>
            </div>

            <div class="kpi-card">
                <div class="kpi-icon">＄</div>
                <div>
                    <span>Faturamento do mês</span>
                    <strong>R$ 0,00</strong>
                </div>
            </div>

        </section>


        <!-- RESUMO DO ESTOQUE E GRÁFICO -->
        <section class="dashboard-grid">

            <div class="panel stock-panel">

                <div class="panel-title">
                    <h3>♧ Resumo de estoque</h3>
                </div>

                <div class="stock-cards">

                    <div class="stock-item">
                        <span>▤</span>
                        <small>Em estoque</small>
                        <strong><?= (int)$kpiTotalEstoque ?></strong>
                    </div>

                    <div class="stock-item">
                        <span>⚠</span>
                        <small>Estoque baixo</small>
                        <strong><?= (int)$kpiEstoqueBaixo ?></strong>
                    </div>

                    <div class="stock-item">
                        <span>⊘</span>
                        <small>Esgotados</small>
                        <strong>0</strong>
                    </div>

                </div>

                <div class="stock-warning">
                    <span>♧ Livros com estoque muito baixo</span>
                    <a href="index.php?controller=entrada&action=index">Ver todos</a>
                </div>

            </div>


            <div class="panel sales-panel">

                <div class="panel-title">
                    <h3>▥ Vendas dos últimos meses</h3>
                    <span class="chart-tag">Este ano</span>
                </div>

                <div class="chart">

                    <div class="chart-labels">
                        <span>80</span>
                        <span>60</span>
                        <span>40</span>
                        <span>20</span>
                        <span>0</span>
                    </div>

                    <div class="chart-area">
                        <div class="chart-lines">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>

                        <svg viewBox="0 0 600 150" preserveAspectRatio="none"
                             class="chart-svg" aria-label="Gráfico ilustrativo de vendas">
                            <polyline
                                points="0,130 100,130 200,130 300,130 400,130 500,130 600,130"
                                fill="none"
                                stroke="#704b38"
                                stroke-width="2"
                            />
                        </svg>

                    </div>

                    <div class="chart-months">
                        <span>Jan</span>
                        <span>Fev</span>
                        <span>Mar</span>
                        <span>Abr</span>
                        <span>Mai</span>
                        <span>Jun</span>
                    </div>

                </div>

            </div>

        </section>


        <!-- INFORMAÇÕES INFERIORES -->
        <section class="bottom-grid">

            <div class="panel best-sellers">

                <div class="panel-title">
                    <h3>♜ Livros mais vendidos</h3>
                    <a href="index.php?controller=relatorio&action=index">Ver todos</a>
                </div>

                <div class="ranking">
                    <div><strong>1 -</strong><span>0 vendas</span></div>
                    <div><strong>2 -</strong><span>0 vendas</span></div>
                    <div><strong>3 -</strong><span>0 vendas</span></div>
                </div>

                <a href="index.php?controller=relatorio&action=index"
                   class="small-button">Ver relatório completo</a>

            </div>


            <div class="panel recent-orders">

                <div class="panel-title">
                    <h3>▤ Pedidos recentes</h3>
                    <a href="index.php?controller=venda&action=index">Ver todos</a>
                </div>

                <div class="orders-table">
                    <div class="table-heading">
                        <span>Pedido</span>
                        <span>Cliente</span>
                        <span>Data</span>
                        <span>Status</span>
                        <span>Total</span>
                    </div>

<?php if (!empty($pedidosRecentes)): ?>
    <?php foreach ($pedidosRecentes as $pedido): ?>
        <div class="table-row">
            <span>#<?= (int)$pedido['id'] ?></span>
            <span><?= htmlspecialchars($pedido['cliente_nome'] ?? 'Cliente') ?></span>
            <span><?= !empty($pedido['data']) ? date('d/m/Y', strtotime($pedido['data'])) : '-' ?></span>
            <span><?= htmlspecialchars($pedido['status'] ?? 'Pendente') ?></span>
            <span>R$ <?= number_format((float)$pedido['valor_total'], 2, ',', '.') ?></span>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="empty-orders">
        Nenhum pedido recente.
    </div>
<?php endif; ?>
                    
                   
                    </div>
                </div>

            </div>


            <div class="panel alerts-panel">

                <div class="panel-title">
                    <h3>♧ Avisos importantes</h3>
                </div>

                <div class="empty-alerts">
                    Nenhum aviso no momento.
                </div>

            </div>

        </section>


        <!-- AÇÕES RÁPIDAS -->
        <section class="quick-actions">

            <h3>ϟ Ações rápidas</h3>

            <div class="quick-grid">

                <a href="index.php?controller=produto&action=index" class="quick-card">
                    <span>⊕</span>
                    <div>
                        <strong>Adicionar livro</strong>
                        <small>Cadastrar novo livro</small>
                    </div>
                </a>

                <?php if ($isAdmin): ?>
                <a href="index.php?controller=categoria&action=index" class="quick-card">
                    <span>▦</span>
                    <div>
                        <strong>Gerenciar categorias</strong>
                        <small>Adicionar ou editar</small>
                    </div>
                </a>
                <?php endif; ?>

                <a href="index.php?controller=auth&amp;action=clientes" class="quick-card">
                    <span>♙</span>
                    <div>
                        <strong>Consultar clientes</strong>
                        <small>Ver clientes cadastrados</small>
                    </div>
                </a>

                <a href="index.php?controller=venda&action=index" class="quick-card">
                    <span>🛒</span>
                    <div>
                        <strong>Ver pedidos</strong>
                        <small>Cadastrar novo livro</small>
                    </div>
                </a>

                <a href="index.php?controller=promocao&amp;action=index" class="quick-card">
                    <span>◇</span>
                    <div>
                        <strong>Criar promoção</strong>
                        <small>Criar nova promoção</small>
                    </div>
                </a>

                <a href="index.php?controller=relatorio&action=index" class="quick-card">
                    <span>▥</span>
                    <div>
                        <strong>Ver relatórios</strong>
                        <small>Análises e relatórios</small>
                    </div>
                </a>

            </div>

        </section>

    </main>

</div>

</body>
</html>
