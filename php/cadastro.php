<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../cadastro1.html');
    exit;
}

if (isset($_POST['salvar1'])) {

    $_SESSION['cadastro'] = [
        'nome'      => trim($_POST['nome_completo'] ?? ''),
        'cpf'       => trim($_POST['cpf'] ?? ''),
        'cep'       => trim($_POST['cep'] ?? ''),
        'endereco'  => trim($_POST['endereco'] ?? ''),
        'bairro'    => trim($_POST['bairro'] ?? ''),
        'cidade'    => trim($_POST['cidade'] ?? ''),
        'estado'    => trim($_POST['estado'] ?? '')
    ];

    header('Location: ../cadastro2.html');
    exit;
}

header('Location: ../cadastro1.html');
exit;

?>
