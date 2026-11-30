
<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/venda.php';
require_once __DIR__ . '/../models/cliente.php';
require_once __DIR__ . '/../models/NotaFiscal.php';

class VendaController
{
    public function check(): void
{
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: index.php?controller=auth&action=form");
        exit;
    }
}
    // Listar vendas e carregar produtos para a venda
    public function index(): void
    {
        $this->check();

        $vendaModel = new Venda();
        $vendas = $vendaModel->listarRecentes();

        $conn = Database::getConnection();

        $clientes = $conn->query("
            SELECT id, nome
            FROM cliente
            ORDER BY nome
        ")->fetchAll(PDO::FETCH_ASSOC);

        $variacoes = $conn->query("
            SELECT
                v.id_variacao,
                v.produto_id,
                p.nome AS produto_nome,
                v.isbn,
                v.formato,
                v.edicao,
                v.preco_venda,
                COALESCE(e.quantidade, 0) AS estoque
            FROM variacao v
            INNER JOIN produto p
                ON p.id = v.produto_id
            LEFT JOIN estoque e
                ON e.variacao_id = v.id_variacao
            WHERE v.ativo = 1
            ORDER BY p.nome, v.formato
        ")->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../views/vendas.php';
    }


public function salvar(): void
{
    $this->check();
    csrfExigir();

    $clienteId = (int) ($_POST['cliente_id'] ?? 0);
    $variacoes = $_POST['variacao_id'] ?? [];
    $quantidades = $_POST['quantidade'] ?? [];
    $precos = $_POST['preco_unitario'] ?? [];

    if ($clienteId <= 0) {
        $_SESSION['erro'] = 'Selecione um cliente.';
        header("Location: index.php?controller=venda&action=index");
        exit;
    }

    $itens = [];

    foreach ($variacoes as $i => $variacaoId) {
        $variacaoId = (int) $variacaoId;
        $quantidade = (int) ($quantidades[$i] ?? 0);
        $precoTexto = trim((string) ($precos[$i] ?? '0'));

        if ($variacaoId <= 0 || $quantidade <= 0) {
            continue;
        }

        // Converte valores no formato brasileiro, como 25,90
        if (strpos($precoTexto, ',') !== false) {
            $precoTexto = str_replace('.', '', $precoTexto);
            $precoTexto = str_replace(',', '.', $precoTexto);
        }

        $preco = (float) $precoTexto;

        if ($preco <= 0) {
            $_SESSION['erro'] = 'Existe um produto com preço inválido.';
            header("Location: index.php?controller=venda&action=index");
            exit;
        }

        $itens[] = [
            'variacao_id' => $variacaoId,
            'quantidade' => $quantidade,
            'preco_unitario' => $preco
        ];
    }

    if (empty($itens)) {
        $_SESSION['erro'] = 'Adicione pelo menos um produto à venda.';
        header("Location: index.php?controller=venda&action=index");
        exit;
    }

    try {
        $vendaModel = new Venda();

        $vendaId = $vendaModel->registrar(
            (int) $_SESSION['usuario_id'],
            $clienteId,
            $itens
        );

        $_SESSION['sucesso'] =
            "Venda #{$vendaId} registrada com sucesso!";

    } catch (Throwable $e) {
        error_log('[venda] ' . $e->getMessage());

        $_SESSION['erro'] =
            'Não foi possível registrar a venda. Verifique o estoque e os dados.';
    }

    header("Location: index.php?controller=venda&action=index");
    exit;
}


    // Emitir nota fiscal
    public function emitirNota(): void
    {
        $this->check();
        csrfExigir();

        $vendaId = (int) ($_POST['venda_id'] ?? 0);

        if ($vendaId <= 0) {
            $_SESSION['erro'] = "Venda inválida.";
            header("Location: index.php?controller=venda&action=index");
            exit;
        }

        $notaModel = new NotaFiscal();

        try {
            $notaModel->emitirParaVenda($vendaId);

            $_SESSION['sucesso'] =
                "Nota Fiscal emitida com sucesso para a venda #{$vendaId}!";

        } catch (PDOException $e) {
            error_log('[nota] ' . $e->getMessage());
            $_SESSION['erro'] =
                "Não foi possível emitir a nota fiscal. Tente novamente.";

        } catch (RuntimeException | InvalidArgumentException $e) {
            $_SESSION['erro'] =
                "Não foi possível emitir a nota fiscal: " . $e->getMessage();

        } catch (Throwable $e) {
            error_log('[nota] ' . $e->getMessage());
            $_SESSION['erro'] =
                "Não foi possível emitir a nota fiscal. Tente novamente.";
        }

        header("Location: index.php?controller=venda&action=index");
        exit;
    }

    // Visualizar nota fiscal
    public function verNota(): void
    {
        $this->check();

        $vendaId = (int) ($_GET['venda_id'] ?? 0);

        if ($vendaId <= 0) {
            die("Venda inválida.");
        }

        $notaModel = new NotaFiscal();
        $nota = $notaModel->buscarPorVenda($vendaId);

        if (!$nota) {
            $_SESSION['erro'] =
                'Esta venda ainda não possui nota fiscal emitida. Clique em "Emitir NF" primeiro.';

            header("Location: index.php?controller=venda&action=index");
            exit;
        }

        $vendaModel = new Venda();
        $venda = $vendaModel->buscarPorId($vendaId);

        if (!$venda) {
            die("Venda não encontrada.");
        }

        require_once __DIR__ . '/../views/nota_fiscal_venda.php';
    }
}
