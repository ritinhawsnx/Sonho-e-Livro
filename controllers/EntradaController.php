<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/entrada.php';
require_once __DIR__ . '/../models/fornecedor.php';

class EntradaController
{
    public function index(): void
    {
        $this->check();

        $entradaModel = new Entrada();
        $fornecedorModel = new Fornecedor();

        $entradas = $entradaModel->listarComFornecedor();
        $fornecedores = $fornecedorModel->listarAtivos();

        // Buscar variações cadastradas
        $conn = Database::getConnection();

        $sql = "SELECT
                    v.id_variacao,
                    v.isbn,
                    v.formato,
                    v.edicao,
                    p.nome AS produto_nome
                FROM variacao v
                INNER JOIN produto p
                    ON p.id = v.produto_id
                WHERE v.ativo = 1
                  AND p.ativo = 1
                ORDER BY p.nome";

        $variacoes = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../views/entradas.php';
    }

    public function salvar(): void
    {
        $this->check();
        csrfExigir();
        $this->onlyAdmin();

        $fornecedorId = (int) ($_POST['fornecedor_id'] ?? 0);
        $variacaoIds = $_POST['variacao_id'] ?? [];
        $quantidades = $_POST['quantidade'] ?? [];
        $custos = $_POST['custo_unitario'] ?? [];

        if ($fornecedorId <= 0) {
            die("Selecione um fornecedor.");
        }

        $itens = [];

        foreach ($variacaoIds as $i => $variacaoId) {
            $variacaoId = (int) $variacaoId;
            $quantidade = (int) ($quantidades[$i] ?? 0);
            $custo = (float) str_replace(
                ',',
                '.',
                $custos[$i] ?? '0'
            );

            if ($variacaoId > 0 && $quantidade > 0) {
                $itens[] = [
                    'variacao_id' => $variacaoId,
                    'quantidade' => $quantidade,
                    'custo_unitario' => $custo
                ];
            }
        }

        if (empty($itens)) {
            die("Informe ao menos um item válido para a entrada.");
        }

        $entradaModel = new Entrada();

        try {
            $entradaModel->registrar($fornecedorId, $itens);

        } catch (PDOException $e) {
            error_log('[entrada] ' . $e->getMessage());
            die("Erro ao registrar a entrada. Verifique os dados.");

        } catch (Throwable $e) {
            die(
                "Erro ao registrar entrada: " .
                htmlspecialchars($e->getMessage())
            );
        }

        flash('ok', 'Entrada registrada com sucesso. O estoque foi atualizado.');
        header("Location: index.php?controller=entrada&action=index");
        exit;
    }

    private function check(): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php?controller=auth&action=form");
            exit;
        }
    }

    private function onlyAdmin(): void
    {
        if (($_SESSION['perfil'] ?? '') !== 'admin') {
            die("Acesso negado.");
        }
    }
}
