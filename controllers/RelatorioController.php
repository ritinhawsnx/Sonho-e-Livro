<?php
require_once __DIR__ . '/../models/Relatorio.php';
require_once __DIR__ . '/../models/estoque.php';
 
class RelatorioController
{
    public function index(): void
    {
        $this->check();
 
        $relatorioModel = new Relatorio();
        $estoqueModel   = new Estoque();
 
        $topProdutos    = $relatorioModel->topProdutosMaisVendidos();
        $fornecedores   = $relatorioModel->fornecedoresComMaisEntregas();
        $entradas       = $relatorioModel->entradasRecentes();
        $baixoEstoque   = $estoqueModel->listarBaixoEstoque();
        $baixoEstoque = $relatorioModel->listarEstoqueBaixo();
        require_once __DIR__ . '/../views/relatorios.php';
    }
 
    private function check(): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php?controller=auth&action=form");
            exit;
        }
    }

    public function exportarExcel(): void
{
    $this->check();
 
    $relatorioModel = new Relatorio();
    $topProdutos = $relatorioModel->topProdutosMaisVendidos(50);
 
    // Cabeçalhos HTTP que forçam o download como planilha
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="produtos_mais_vendidos.csv"');
 
    // BOM (Byte Order Mark) — evita que o Excel exiba acentos quebrados
    echo "\xEF\xBB\xBF";
 
    $saida = fopen('php://output', 'w');
 
    // Cabeçalho da planilha
    fputcsv($saida, ['Produto', 'Quantidade Vendida'], ';');
 
    foreach ($topProdutos as $linha) {
        fputcsv($saida, [$linha['nome'], $linha['total_vendido']], ';');
    }
 
    fclose($saida);
    exit;
}
public function exportarPdf(): void
{
    $this->check();
 
    $autoload = __DIR__ . '/../vendor/autoload.php';
    if (is_file($autoload)) {
        require_once $autoload;
    }
 
    $relatorioModel = new Relatorio();
    $topProdutos  = $relatorioModel->topProdutosMaisVendidos(10);
    $fornecedores = $relatorioModel->fornecedoresComMaisEntregas(10);
 
    // Monta o HTML do relatório (a mesma lógica de uma view comum)
    ob_start();
    require_once __DIR__ . '/../views/relatorio_pdf.php';
    $html = ob_get_clean();
 
    if (!class_exists(\Dompdf\Dompdf::class)) {
        header('Content-Type: text/html; charset=UTF-8');
        $acoes = '<div class="acoes-impressao"><button type="button" onclick="window.print()">Imprimir ou salvar como PDF</button> '
            . '<a href="index.php?controller=relatorio&amp;action=index">Voltar aos relatórios</a></div>'
            . '<style>@media print { .acoes-impressao { display: none; } }</style>';
        echo str_replace('<body>', '<body>' . $acoes, $html);
        exit;
    }

    $dompdf = new \Dompdf\Dompdf();
    $dompdf->loadHtml($html, 'UTF-8');
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
 
    $dompdf->stream('relatorio_livros_e_sonhos.pdf', ['Attachment' => true]);
    exit;
}

}
