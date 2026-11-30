<?php
require_once __DIR__ . '/config/db.php';

$senha = 'bella1412@rita';

$conn = Database::getConnection();
$stmt = $conn->prepare("SELECT id, email, perfil, ativo, senha FROM usuario WHERE email = :e");
$stmt->execute([':e' => 'luiza123@gmail.com']);
$u = $stmt->fetch();

echo '<pre>';
echo 'Usuario encontrado: ' . ($u ? 'sim' : 'NAO') . "\n";
if ($u) {
    echo 'Perfil: ' . $u['perfil'] . "\n";
    echo 'Ativo: ' . $u['ativo'] . "\n";
    echo 'Tamanho do hash salvo: ' . strlen($u['senha']) . " (o certo é 60)\n";
    echo 'Senha confere: ' . (password_verify($senha, $u['senha']) ? 'SIM' : 'NAO') . "\n";
}
echo '</pre>';