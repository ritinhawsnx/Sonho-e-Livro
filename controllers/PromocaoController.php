<?php
require_once __DIR__ . '/../config/db.php';

class PromocaoController
{
    public function index(): void
    {
        (new AuthController())->onlyAdmin();
        $variacoes = Database::getConnection()->query(
            'SELECT v.id_variacao, p.nome, v.formato, v.edicao, v.preco_venda,
                    COALESCE(v.desconto_percentual, 0) AS desconto
             FROM variacao v JOIN produto p ON p.id = v.produto_id
             JOIN categoria c ON c.id = p.categoria_id
             WHERE v.ativo = 1 AND p.ativo = 1 AND c.ativo = 1
             ORDER BY p.nome, v.id_variacao'
        )->fetchAll();
        require __DIR__ . '/../views/promocoes.php';
    }

    public function salvar(): void
    {
        (new AuthController())->onlyAdmin();
        csrfExigir();
        $id = filter_input(INPUT_POST, 'variacao_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $desconto = filter_input(INPUT_POST, 'desconto', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 99]]);
        if (!$id || $desconto === false || $desconto === null) {
            flash('erro', 'Escolha uma variação e informe um desconto inteiro de 0 a 99%.');
        } else {
            $stmt = Database::getConnection()->prepare(
                'UPDATE variacao v JOIN produto p ON p.id = v.produto_id
                 JOIN categoria c ON c.id = p.categoria_id
                 SET v.desconto_percentual = :desconto
                 WHERE v.id_variacao = :id AND v.ativo = 1 AND p.ativo = 1 AND c.ativo = 1'
            );
            $stmt->execute(['desconto' => $desconto, 'id' => $id]);
            flash('ok', $stmt->rowCount() ? 'Promoção atualizada.' : 'Nenhuma alteração foi necessária ou a variação ficou indisponível.');
        }
        redirecionar(url('promocao', 'index'));
    }
}
