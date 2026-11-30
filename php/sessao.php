<?php

session_start();

header('Content-Type: application/json');

require_once "S.php";
require_once "banco.php";

if (!isset($_SESSION['usuario_email'])) {

    echo json_encode([
        'logado' => false,
        'email' => null,
        'nome' => null
    ]);

    exit;
}

$email = $_SESSION['usuario_email'];

try {
    $conexao = banco($server, $user, $password, $db);
    $stmt = $conexao->prepare('SELECT email, nome, cpf, cep, endereco, bairro, cidade, estado FROM usuarios WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $resultado = $stmt->get_result();
    if ($resultado->num_rows === 0) {
        $stmt->close();
        $conexao->close();
        echo json_encode(['logado' => false, 'email' => null, 'nome' => null]);
        exit;
    }
    $usuario = $resultado->fetch_assoc();
    $stmt->close();
    $conexao->close();
} catch (Throwable $erro) {
    error_log('Erro ao carregar sessão do cliente: ' . $erro->getMessage());
    http_response_code(500);
    echo json_encode(['logado' => false, 'erro' => 'Não foi possível carregar os dados do cliente.']);
    exit;
}

echo json_encode([
    'logado' => true,
    'email' => $usuario['email'],
    'nome' => $usuario['nome'],
    'cpf' => $usuario['cpf'],
    'cep' => $usuario['cep'],
    'endereco' => $usuario['endereco'],
    'bairro' => $usuario['bairro'],
    'cidade' => $usuario['cidade'],
    'estado' => $usuario['estado']
]);

exit;

?>