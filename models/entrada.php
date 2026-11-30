
<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/estoque.php';

class Entrada
{
    private PDO $conn;
    private Estoque $estoque;

    public function __construct()
    {
        $this->conn = Database::getConnection();
        $this->estoque = new Estoque();
    }

    public function listarComFornecedor(): array
    {
        $sql = "SELECT
                    me.origem_id AS id,
                    me.data,
                    f.nome AS fornecedor,
                    SUM(me.quantidade) AS quantidade_total
                FROM movimento_estoque me
                LEFT JOIN fornecedor f
                    ON f.id = me.fornecedor_id
                WHERE me.tipo = 'entrada'
                  AND me.origem = 'entrada'
                GROUP BY me.origem_id, me.data, f.nome
                ORDER BY me.data DESC, me.origem_id DESC";

        return $this->conn
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    
public function registrar(int $fornecedorId, array $itens): void
{
    if (empty($itens)) {
        throw new Exception('Adicione pelo menos um produto.');
    }

    try {
        $this->conn->beginTransaction();

        $entradaId = null;

        foreach ($itens as $item) {

            $variacaoId = (int) $item['variacao_id'];
            $quantidade = (int) $item['quantidade'];
            $custo = (float) ($item['custo_unitario'] ?? 0);

            if ($variacaoId <= 0 || $quantidade <= 0 || $custo < 0) {
                throw new Exception('Dados do produto inválidos.');
            }

            // Na primeira movimentação, usamos 0 temporariamente.
            $origemId = $entradaId ?? 0;

            $sql = "INSERT INTO movimento_estoque
                    (variacao_id, tipo, quantidade, origem,
                     origem_id, data, fornecedor_id)
                    VALUES (?, 'entrada', ?, 'entrada', ?, CURDATE(), ?)";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                $variacaoId,
                $quantidade,
                $origemId,
                $fornecedorId
            ]);

            // O ID do primeiro movimento será o código da entrada.
            if ($entradaId === null) {
                $entradaId = (int) $this->conn->lastInsertId();

                $update = $this->conn->prepare(
                    "UPDATE movimento_estoque
                     SET origem_id = ?
                     WHERE id_movimento_estoque = ?"
                );

                $update->execute([
                    $entradaId,
                    $entradaId
                ]);
            }

            // Atualizar o custo da variação, quando informado.
            if ($custo > 0) {
                $sql = "UPDATE variacao
                        SET preco_custo = ?
                        WHERE id_variacao = ?";

                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$custo, $variacaoId]);
            }

            // Somar a quantidade recebida ao estoque.
            $this->estoque->ajustar($variacaoId, $quantidade);
        }

        $this->conn->commit();

    } catch (Throwable $e) {

        if ($this->conn->inTransaction()) {
            $this->conn->rollBack();
        }

        throw $e;
    }
}

}
