<?php

session_start();

require_once "S.php";
require_once "banco.php";


if (!isset($_SESSION['usuario_email'])) {

    header("Location: ../login.html");

    exit;
}


$email = $_SESSION['usuario_email'];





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





session_destroy();





header("Location: ../index.html");

exit;

?>