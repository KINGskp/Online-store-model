<?php

session_start();

require_once "S.php";
require_once "banco.php";

extract($_POST);

$consulta = "SELECT * FROM usuarios WHERE email = '$email'";

$resultado = banco(
    $server,
    $user,
    $password,
    $db,
    $consulta
);

if ($resultado->num_rows == 0) {
    header("Location: ../login.html?erro=nao_cadastrado");
    exit;
}

$usuario = $resultado->fetch_assoc();

if (!password_verify($senha, $usuario['senha'])) {
    echo "Senha incorreta.";
    exit;
}

$_SESSION['logado'] = true;
$_SESSION['usuario_email'] = $usuario['email'];

header('Location: ../confirmar.php');
exit;

?>