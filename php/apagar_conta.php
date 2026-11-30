<?php

session_start();

require_once "S.php";
require_once "banco.php";


if (!isset($_SESSION['usuario_email'])) {

    header("Location: ../login.html");

    exit;
}


$email = $_SESSION['usuario_email'];



/* Apaga os itens das compras do cliente */

$consulta = "
DELETE FROM itens_venda
WHERE id_venda IN (
    SELECT id
    FROM vendas
    WHERE email_cliente = '$email'
)
";


banco(
    $server,
    $user,
    $password,
    $db,
    $consulta
);



/* Apaga as compras do cliente */

$consulta = "
DELETE FROM vendas
WHERE email_cliente = '$email'
";


banco(
    $server,
    $user,
    $password,
    $db,
    $consulta
);



/* Apaga o cadastro */

$consulta = "
DELETE FROM usuarios
WHERE email = '$email'
";


banco(
    $server,
    $user,
    $password,
    $db,
    $consulta
);



/* Encerra a sessão */

session_destroy();



/* Volta para o site */

header("Location: ../index.html");

exit;

?>