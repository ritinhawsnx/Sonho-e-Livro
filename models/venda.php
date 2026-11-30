<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/estoque.php';

   class Venda
{
    private PDO $conn;
    private Estoque $estoqueModel;

    public function __construct()
    {
        $this->conn = Database::getConnection();
        $this->estoqueModel = new Estoque();
    }

    public function listarRecentes(int $limite = 20): array
{
    $sql = "
        SELECT
            v.id_venda AS id_venda,
            v.data,
            v.valor_total,
            c.nome AS cliente_nome,
            u.nome AS vendedor_nome
        FROM venda v
        INNER JOIN cliente c ON c.id = v.cliente_id
        INNER JOIN usuario u ON u.id = v.usuario_id
        ORDER BY v.id_venda DESC
        LIMIT :limite
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    // Os outros métodos continuam aqui dentro.
   


public function buscarPorId(int $id): ?array
{
    $stmt = $this->conn->prepare("
        SELECT
            v.*,
            c.nome AS cliente_nome,
            u.nome AS vendedor_nome
        FROM venda v
        INNER JOIN cliente c ON c.id = v.cliente_id
        LEFT JOIN usuario u ON u.id = v.usuario_id
        WHERE v.id_venda = :id
    ");

    $stmt->execute([':id' => $id]);

    $venda = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$venda) {
        return null;
    }

    $stmtItens = $this->conn->prepare("
        SELECT
            vi.variacao_id,
            p.nome AS produto_nome,
            v.isbn,
            v.formato,
            v.edicao,
            vi.quantidade,
            vi.preco_unitario,
            (vi.quantidade * vi.preco_unitario) AS subtotal
        FROM venda_item vi
        INNER JOIN variacao v
            ON v.id_variacao = vi.variacao_id
        INNER JOIN produto p
            ON p.id = v.produto_id
        WHERE vi.venda_id = :venda_id
    ");

    $stmtItens->execute([':venda_id' => $id]);

    $venda['itens'] = $stmtItens->fetchAll(PDO::FETCH_ASSOC);

    return $venda;
}



    /**
     * Registra uma venda completa, deduzindo o estoque de cada variação vendida.
     * Impede a operação caso qualquer item não tenha estoque suficiente.
     *
     * @param array $itens Cada item: ['variacao_id' => int, 'quantidade' => int, 'preco_unitario' => float]
     */
    public function registrar(int $usuarioId, int $clienteId, array $itens): int
    {
        if (empty($itens)) {
            throw new InvalidArgumentException("A venda precisa ter ao menos um item.");
        }

        $valorTotal = 0.0;
        foreach ($itens as $item) {
            $valorTotal += $item['quantidade'] * $item['preco_unitario'];
        }

        $this->conn->beginTransaction();

        try {
            // Utiliza NOW() para capturar data e horário exatos da transação
            $stmt = $this->conn->prepare("
               INSERT INTO venda (usuario_id, cliente_id, data, valor_total)
VALUES (:usuario_id, :cliente_id, NOW(), :valor_total)
            ");
            $stmt->execute([
                ':usuario_id'  => $usuarioId,
                ':cliente_id'  => $clienteId,
                ':valor_total' => $valorTotal,
            ]);
            $vendaId = (int) $this->conn->lastInsertId();

            $stmtItem = $this->conn->prepare("
                INSERT INTO venda_item (venda_id, variacao_id, quantidade, preco_unitario)
                VALUES (:venda_id, :variacao_id, :quantidade, :preco_unitario)
            ");
$stmtMov = $this->conn->prepare("
    INSERT INTO movimento_estoque (variacao_id, tipo, quantidade, origem, origem_id, data)
    VALUES (:variacao_id, 'saida', :quantidade, 'saida', :origem_id, NOW())
");

            foreach ($itens as $item) {
                // Deduz o estoque ANTES de gravar o item — se não houver estoque,
                // ajustar() lança exceção e a transação inteira é desfeita.
                $this->estoqueModel->ajustar((int) $item['variacao_id'], -(int) $item['quantidade']);

                $stmtItem->execute([
                    ':venda_id'       => $vendaId,
                    ':variacao_id'    => $item['variacao_id'],
                    ':quantidade'     => $item['quantidade'],
                    ':preco_unitario' => $item['preco_unitario'],
                ]);

                $stmtMov->execute([
                    ':variacao_id' => $item['variacao_id'],
                    ':quantidade'  => $item['quantidade'],
                    ':origem_id'   => $vendaId,
                ]);
            }

            $this->conn->commit();
            return $vendaId;

        } catch (Throwable $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }
}