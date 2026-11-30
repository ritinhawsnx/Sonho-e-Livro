<?php
require_once __DIR__ . '/../config/db.php';

class Relatorio
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function kpiVendasMes(): int
    {
        $sql = "
            SELECT COUNT(*) FROM venda
            WHERE MONTH(data) = MONTH(CURDATE()) AND YEAR(data) = YEAR(CURDATE())
        ";
        return (int) $this->conn->query($sql)->fetchColumn();
    }

        public function kpiEntradasMes(): int
    {
        $sql = "
            SELECT COUNT(*) FROM movimento_estoque
            WHERE tipo = 'entrada'
              AND MONTH(data) = MONTH(CURDATE())
              AND YEAR(data) = YEAR(CURDATE())
        ";
        return (int) $this->conn->query($sql)->fetchColumn();
    }

    public function kpiEstoqueBaixo(): int
    {
        $sql = "SELECT COUNT(*) FROM estoque WHERE quantidade <= minimo";
        return (int) $this->conn->query($sql)->fetchColumn();
    }

public function listarEstoqueBaixo(): array
{
    $sql = "
        SELECT
            p.nome AS produto_nome,
            v.isbn,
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

    return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

    public function kpiTotalProdutos(): int
    {
        $sql = "SELECT COUNT(*) FROM produto WHERE ativo = 1";
        return (int) $this->conn->query($sql)->fetchColumn();
    }

    public function kpiTotalEstoque(): int
    {
        $sql = "SELECT COALESCE(SUM(quantidade), 0) FROM estoque";
        return (int) $this->conn->query($sql)->fetchColumn();
    }

  public function topProdutosMaisVendidos(int $limite = 5): array
{
    $sql = "
        SELECT
            p.nome,
            SUM(vi.quantidade) AS total_vendido
        FROM venda_item vi
        INNER JOIN variacao v
            ON v.id_variacao = vi.variacao_id
        INNER JOIN produto p
            ON p.id = v.produto_id
        INNER JOIN venda ve
            ON ve.id_venda = vi.venda_id
        GROUP BY p.id, p.nome
        ORDER BY total_vendido DESC
        LIMIT :limite
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function fornecedoresComMaisEntregas(int $limite = 5): array
{
    $sql = "
        SELECT
            f.nome,
            COUNT(DISTINCT me.origem_id) AS total_entradas,
            COALESCE(
                SUM(me.quantidade * v.preco_custo),
                0
            ) AS valor_total
        FROM fornecedor f
        LEFT JOIN movimento_estoque me
            ON me.fornecedor_id = f.id
            AND me.tipo = 'entrada'
        LEFT JOIN variacao v
            ON v.id_variacao = me.variacao_id
        GROUP BY f.id, f.nome
        ORDER BY total_entradas DESC
        LIMIT :limite
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function entradasRecentes(int $limite = 5): array
{
    $sql = "
        SELECT
            me.id_movimento_estoque AS id,
            me.data,
            me.quantidade * COALESCE(v.preco_custo, 0) AS valor_total,
            f.nome AS fornecedor_nome
        FROM movimento_estoque me
        LEFT JOIN fornecedor f
            ON f.id = me.fornecedor_id
        LEFT JOIN variacao v
            ON v.id_variacao = me.variacao_id
        WHERE me.tipo = 'entrada'
        ORDER BY me.data DESC, me.id_movimento_estoque DESC
        LIMIT :limite
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}