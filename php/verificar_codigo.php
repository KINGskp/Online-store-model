<?php

session_start();

require_once 'S.php';
require_once 'banco.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['verificacao_email'])) {
    header('Location: ../cadastro2.html');
    exit;
}

$dados = $_SESSION['verificacao_email'];
$codigo = trim($_POST['codigo'] ?? '');

if (time() > $dados['expiracao']) {
    header('Location: ../verificar_email.php?erro=expirado');
    exit;
}

if ($dados['tentativas'] >= 5) {
    unset($_SESSION['verificacao_email']);
    header('Location: ../cadastro2.html?erro=tentativas');
    exit;
}

$_SESSION['verificacao_email']['tentativas']++;

if (!preg_match('/^[0-9]{6}$/', $codigo) || !password_verify($codigo, $dados['codigo_hash'])) {
    header('Location: ../verificar_email.php?erro=codigo');
    exit;
}

if (!isset($_SESSION['cadastro'])) {
    unset($_SESSION['verificacao_email']);
    header('Location: ../cadastro1.html');
    exit;
}

$p = $_SESSION['cadastro'];
$conexao = banco($server, $user, $password, $db);
$stmt = $conexao->prepare('SELECT id FROM usuarios WHERE email = ?');
$stmt->bind_param('s', $dados['email']);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $stmt->close();
    $conexao->close();
    unset($_SESSION['verificacao_email']);
    header('Location: ../cadastro2.html?erro=2');
    exit;
}
$stmt->close();

$stmt = $conexao->prepare(
    'INSERT INTO usuarios (nome, cpf, cep, endereco, bairro, cidade, estado, email, senha)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmt->bind_param(
    'sssssssss',
    $p['nome'],
    $p['cpf'],
    $p['cep'],
    $p['endereco'],
    $p['bairro'],
    $p['cidade'],
    $p['estado'],
    $dados['email'],
    $dados['senha']
);

if (!$stmt->execute()) {
    $stmt->close();
    $conexao->close();
    exit('Não foi possível concluir o cadastro. Tente novamente.');
}

$stmt->close();
$conexao->close();

unset($_SESSION['cadastro'], $_SESSION['verificacao_email']);
session_regenerate_id(true);
$_SESSION['logado'] = true;
$_SESSION['usuario_email'] = $dados['email'];

header('Location: ../index.html');
exit;

?>
