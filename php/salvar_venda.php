<?php

session_start();

header('Content-Type: application/json');

require_once "S.php";
require_once "banco.php";

if (!isset($_SESSION['usuario_email'])) {

    echo json_encode([
        'sucesso' => false,
        'erro' => 'Usuário não autenticado'
    ]);

    exit;
}


$body = file_get_contents('php://input');
$dados = json_decode($body, true);

if (
    !$dados ||
    !isset($dados['itens'], $dados['total'], $dados['pagamento']) ||
    count($dados['itens']) === 0
) {
    echo json_encode([
        'sucesso' => false,
        'erro' => 'Dados inválidos'
    ]);

    exit;
}


extract($dados);

$email = $_SESSION['usuario_email'];

$numeroVenda = strtoupper(
    substr(md5(uniqid((string) rand(), true)), 0, 8)
);

$dataVenda = date('d/m/Y H:i:s');

$pagamento = $dados['pagamento'];
$total = floatval($dados['total']);


$consulta = "INSERT INTO vendas
(numero_venda, email_cliente, pagamento, total, data_venda)
VALUES
(
    '$numeroVenda',
    '$email',
    '$pagamento',
    $total,
    '$dataVenda'
)";

banco(
    $server,
    $user,
    $password,
    $db,
    $consulta
);


$consulta = "SELECT * FROM vendas
WHERE numero_venda = '$numeroVenda'";

$resultado = banco(
    $server,
    $user,
    $password,
    $db,
    $consulta
);

$venda = $resultado->fetch_assoc();

$idVenda = $venda['id'];


foreach ($itens as $item) {

    extract($item);

    $produto = $nome ?? 'Produto';
    $quantidade = intval($quantidade ?? 1);
    $preco = floatval($preco ?? 0);
    $subtotal = floatval($subtotal ?? 0);

    $consulta = "INSERT INTO itens_venda
    (id_venda, produto, quantidade, preco, subtotal)
    VALUES
    (
        $idVenda,
        '$produto',
        $quantidade,
        $preco,
        $subtotal
    )";

    banco(
        $server,
        $user,
        $password,
        $db,
        $consulta
    );
}

echo json_encode([
    'sucesso' => true,
    'numero_venda' => $numeroVenda
]);

exit;

?>