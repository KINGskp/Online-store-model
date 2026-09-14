<?php

require_once "S.php";
require_once "banco.php";

extract($_POST);

$hash = password_hash($senha, PASSWORD_DEFAULT);


$consulta = "UPDATE usuarios
SET senha = '$hash'
WHERE email = '$email'";

banco(
    $server,
    $user,
    $password,
    $db,
    $consulta
);

echo "Senha alterada com sucesso.";

?>