
<?php
require_once __DIR__ . '/../models/usuario.php';

class AuthController
{
    public function form()
    {
        require_once __DIR__ . '/../views/login.php';
    }

    public function login()
    {

        csrfExigir();

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        $usuarioModel = new Usuario();
        $user = $usuarioModel->buscarPorEmail($email);

        $hash = $user['senha'] ?? '$2y$10$abcdefghijklmnopqrstuuAbCdEfGhIjKlMnOpStUuVwXyZ123456';

        $ok = password_verify($senha, $hash);

        if (!$user || (int)$user['ativo'] !== 1 || !$ok) {
            if (!$user || (int) $user['ativo'] !== 1 || !$ok) {
    $erro = 'E-mail ou senha inválidos.';
    require __DIR__ . '/../views/login.php';
    return;
}
        }

        session_regenerate_id(true);

        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['perfil'] = $user['perfil'];
        $_SESSION['nome'] = $user['nome'];

        // Administrador vai para o Dashboard
        if ($user['perfil'] === 'admin') {
            header("Location: index.php?controller=auth&action=dashboard");
        } else {
            header("Location: index.php?controller=loja&action=index");
        }

        exit;
    }

    public function dashboard()
    {
        // Somente administrador
        $this->onlyAdmin();

        require_once __DIR__ . '/../models/Relatorio.php';

        $relatorioModel = new Relatorio();
        $conn = Database::getConnection();

        $pedidosRecentes = $conn->query("
    SELECT
        p.id,
        c.nome AS cliente_nome,
        p.data,
        p.status,
        p.valor_total
    FROM pedido p
    LEFT JOIN cliente c ON c.cpf_cnpj = p.cliente_cpf
    ORDER BY p.data DESC, p.id DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

        $kpiVendasMes     = $relatorioModel->kpiVendasMes();
        $kpiEntradasMes   = $relatorioModel->kpiEntradasMes();
        $kpiEstoqueBaixo  = $relatorioModel->kpiEstoqueBaixo();
        $kpiTotalProdutos = $relatorioModel->kpiTotalProdutos();
        $kpiTotalEstoque  = $relatorioModel->kpiTotalEstoque();

        require_once __DIR__ . '/../views/dashboard.php';
    }

    public function clientes(): void
    {
        $this->onlyAdmin();
        $clientes = Database::getConnection()->query(
            'SELECT id, nome, email, telefone FROM cliente ORDER BY nome, id'
        )->fetchAll(PDO::FETCH_ASSOC);
        require __DIR__ . '/../views/clientes-painel.php';
    }

    public function autores(): void
    {
        $this->onlyAdmin();
        $db = Database::getConnection();
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            csrfExigir();
            $id = filter_input(INPUT_POST, 'produto_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $autor = $_POST['autor'] ?? '';
            if (!$id || !is_string($autor) || mb_strlen(trim($autor)) > 180) {
                flash('erro', 'Selecione um livro e informe a autoria com até 180 caracteres.');
            } else {
                $stmt = $db->prepare('UPDATE produto SET autor = :autor WHERE id = :id');
                $stmt->execute(['autor' => trim($autor) ?: null, 'id' => $id]);
                flash('ok', $stmt->rowCount() ? 'Autoria atualizada.' : 'Nenhuma alteração foi necessária.');
            }
            redirecionar(url('auth', 'autores'));
        }
        $livros = $db->query('SELECT id, nome, autor FROM produto ORDER BY nome, id')->fetchAll(PDO::FETCH_ASSOC);
        require __DIR__ . '/../views/autores-painel.php';
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();

        header("Location: index.php?controller=auth&action=form");
        exit;
    }

    public function check()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: index.php?controller=auth&action=form");
            exit;
        }
    }

    public function onlyAdmin()
    {
        $this->check();

        if (($_SESSION['perfil'] ?? '') !== 'admin') {
            http_response_code(403);
            die("Acesso negado. Somente administradores podem acessar o Dashboard.");
        }
    }
}
