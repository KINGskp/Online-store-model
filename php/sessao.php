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


$consulta = "SELECT * FROM usuarios WHERE email = '$email'";

$resultado = banco(
    $server,
    $user,
    $password,
    $db,
    $consulta
);

if ($resultado->num_rows == 0) {

    echo json_encode([
        'logado' => false,
        'email' => null,
        'nome' => null
    ]);

    exit;
}

$usuario = $resultado->fetch_assoc();

echo json_encode([
    'logado' => true,
    'email' => $usuario['email'],
    'nome' => $usuario['nome']
]);

exit;

?>