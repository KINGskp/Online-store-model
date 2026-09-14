<?php

function banco($server, $user, $password, $db, $consulta = "") {

    $conexao = new mysqli($server, $user, $password);

    if ($conexao->connect_error) {
        die("Erro na conexão com o MySQL: " . $conexao->connect_error);
    }

    $conexao->set_charset("utf8mb4");

    $sqlBanco = "CREATE DATABASE IF NOT EXISTS $db";

    if (!$conexao->query($sqlBanco)) {
        die("Erro ao criar o banco: " . $conexao->error);
    }

    if (!$conexao->select_db($db)) {
        die("Erro ao selecionar o banco: " . $conexao->error);
    }

    $sqlUsuarios = "CREATE TABLE IF NOT EXISTS usuarios (
        id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
        nome CHAR(100) NOT NULL,
        cpf CHAR(15) UNIQUE,
        cep CHAR(10),
        endereco CHAR(150),
        bairro CHAR(60),
        cidade CHAR(60),
        estado CHAR(30),
        email CHAR(100) NOT NULL UNIQUE,
        senha CHAR(255) NOT NULL
    )";

    if (!$conexao->query($sqlUsuarios)) {
        die("Erro ao criar a tabela usuarios: " . $conexao->error);
    }

    $sqlVendas = "CREATE TABLE IF NOT EXISTS vendas (
        id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
        numero_venda CHAR(20) UNIQUE,
        email_cliente CHAR(100),
        pagamento CHAR(50),
        total FLOAT,
        data_venda CHAR(30)
    )";

    if (!$conexao->query($sqlVendas)) {
        die("Erro ao criar a tabela vendas: " . $conexao->error);
    }

    $sqlItens = "CREATE TABLE IF NOT EXISTS itens_venda (
        id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
        id_venda INTEGER,
        produto CHAR(100),
        quantidade INTEGER,
        preco FLOAT,
        subtotal FLOAT,
        FOREIGN KEY (id_venda) REFERENCES vendas(id)
    )";

    if (!$conexao->query($sqlItens)) {
        die("Erro ao criar a tabela itens_venda: " . $conexao->error);
    }

    if ($consulta !== "") {

        $resultado = $conexao->query($consulta);

        if (!$resultado) {
            die("Erro na consulta SQL: " . $conexao->error);
        }

        return $resultado;
    }

    return $conexao;
}

?>