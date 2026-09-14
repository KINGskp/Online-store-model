<?php

session_start();

require_once "S.php";
require_once "banco.php";

extract($_POST);


if (isset($salvar1)) {

    $_SESSION['cadastro'] = [
        'nome'      => $nome_completo,
        'cpf'       => $cpf,
        'cep'       => $cep,
        'endereco'  => $endereco,
        'bairro'    => $bairro,
        'cidade'    => $cidade,
        'estado'    => $estado
    ];

    header('Location: ../cadastro2.html');
    exit;
}



if (isset($salvar2)) {

    $dados = $_SESSION['cadastro'];

    $hash = password_hash($senha, PASSWORD_DEFAULT);

    

    $consulta = "SELECT * FROM usuarios WHERE email = '$email'";

    $resultado = banco(
        $server,
        $user,
        $password,
        $db,
        $consulta
    );

    if ($resultado->num_rows > 0) {
        echo "Este e-mail já está cadastrado.";
        exit;
    }

    

    $consulta = "INSERT INTO usuarios
    (nome, cpf, cep, endereco, bairro, cidade, estado, email, senha)
    VALUES
    (
        '{$dados['nome']}',
        '{$dados['cpf']}',
        '{$dados['cep']}',
        '{$dados['endereco']}',
        '{$dados['bairro']}',
        '{$dados['cidade']}',
        '{$dados['estado']}',
        '$email',
        '$hash'
    )";

    banco(
        $server,
        $user,
        $password,
        $db,
        $consulta
    );

    unset($_SESSION['cadastro']);

    $_SESSION['logado'] = true;
    $_SESSION['usuario_email'] = $email;

    header('Location: ../confirmar.php');
    exit;
}

?>