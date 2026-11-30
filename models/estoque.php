
<?php

require_once __DIR__ . '/../config/db.php';

class Estoque
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    // Garante que exista um registro para cada variação
    public function garantirRegistro(int $variacaoId, int $minimo = 0): void
    {
        $stmt = $this->conn->prepare("
            SELECT id_estoque
            FROM estoque
            WHERE variacao_id = :vid
        ");

        $stmt->execute([':vid' => $variacaoId]);

        if (!$stmt->fetch()) {
            $ins = $this->conn->prepare("
                INSERT INTO estoque
                    (variacao_id, quantidade, minimo)
                VALUES (:vid, 0, :minimo)
            ");

            $ins->execute([
                ':vid' => $variacaoId,
                ':minimo' => $minimo
            ]);
        }
    }

    // Atualiza a quantidade do estoque
    public function ajustar(int $variacaoId, int $delta): void
    {
        $this->garantirRegistro($variacaoId);

        $stmt = $this->conn->prepare("
            SELECT quantidade
            FROM estoque
            WHERE variacao_id = :vid
            FOR UPDATE
        ");

        $stmt->execute([':vid' => $variacaoId]);

        $atual = $stmt->fetchColumn();

        if ($atual === false) {
            throw new RuntimeException("Registro de estoque não encontrado.");
        }

        $novaQuantidade = (int) $atual + $delta;

        if ($novaQuantidade < 0) {
            throw new RuntimeException(
                "Estoque insuficiente para esta operação."
            );
        }

        $up = $this->conn->prepare("
            UPDATE estoque
            SET quantidade = :q
            WHERE variacao_id = :vid
        ");

        $up->execute([
            ':q' => $novaQuantidade,
            ':vid' => $variacaoId
        ]);
    }

    // Lista produtos com estoque baixo
    
public function listarBaixoEstoque(): array
{
    $sql = "
        SELECT
            p.nome AS produto_nome,
            v.isbn,
            v.formato,
            v.edicao,
            e.quantidade,
            e.minimo
        FROM estoque e
        INNER JOIN variacao v
            ON v.id_variacao = e.variacao_id
        INNER JOIN produto p
            ON p.id = v.produto_id
        WHERE e.quantidade <= e.minimo
        ORDER BY e.quantidade ASC
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
