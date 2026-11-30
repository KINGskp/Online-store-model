<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/S.php';
require_once __DIR__ . '/banco.php';
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

function responder($sucesso, $dados = []) {
    echo json_encode(array_merge(['sucesso' => $sucesso], $dados), JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['usuario_email'])) {
    http_response_code(401);
    responder(false, ['erro' => 'Usuário não autenticado.']);
}

$dados = json_decode(file_get_contents('php://input'), true);
if (!is_array($dados) || empty($dados['itens']) || !is_array($dados['itens'])) {
    http_response_code(400);
    responder(false, ['erro' => 'Os itens do pedido são inválidos.']);
}

$email = filter_var($_SESSION['usuario_email'], FILTER_VALIDATE_EMAIL);
if (!$email) {
    http_response_code(400);
    responder(false, ['erro' => 'E-mail da conta inválido.']);
}

$itens = [];
$subtotal = 0;
foreach ($dados['itens'] as $item) {
    $nome = trim((string)($item['nome'] ?? ''));
    $quantidade = filter_var($item['quantidade'] ?? null, FILTER_VALIDATE_INT);
    $preco = filter_var($item['preco'] ?? null, FILTER_VALIDATE_FLOAT);

    if ($nome === '' || $quantidade === false || $quantidade < 1 || $preco === false || $preco < 0) {
        http_response_code(400);
        responder(false, ['erro' => 'Um dos produtos possui dados inválidos.']);
    }

    $valorItem = $quantidade * $preco;
    $subtotal += $valorItem;
    $itens[] = [
        'nome' => $nome,
        'quantidade' => $quantidade,
        'preco' => $preco,
        'subtotal' => $valorItem
    ];
}

$frete = $subtotal >= 150 ? 0 : 15;
$total = $subtotal + $frete;
$pagamento = 'PIX';
$numeroVenda = strtoupper(substr(bin2hex(random_bytes(6)), 0, 10));
$dataVenda = date('d/m/Y H:i:s');

try {
    $conexao = banco($server, $user, $password, $db);

    $stmtUsuario = $conexao->prepare('SELECT nome FROM usuarios WHERE email = ? LIMIT 1');
    $stmtUsuario->bind_param('s', $email);
    $stmtUsuario->execute();
    $usuario = $stmtUsuario->get_result()->fetch_assoc();
    $stmtUsuario->close();
    $nomeCliente = $usuario['nome'] ?? 'Cliente';

    $stmtVenda = $conexao->prepare('INSERT INTO vendas (numero_venda, email_cliente, pagamento, total, data_venda) VALUES (?, ?, ?, ?, ?)');
    $stmtVenda->bind_param('sssds', $numeroVenda, $email, $pagamento, $total, $dataVenda);
    $stmtVenda->execute();
    $idVenda = $conexao->insert_id;
    $stmtVenda->close();

    $stmtItem = $conexao->prepare('INSERT INTO itens_venda (id_venda, produto, quantidade, preco, subtotal) VALUES (?, ?, ?, ?, ?)');
    foreach ($itens as $item) {
        $stmtItem->bind_param('isidd', $idVenda, $item['nome'], $item['quantidade'], $item['preco'], $item['subtotal']);
        $stmtItem->execute();
    }
    $stmtItem->close();
    $conexao->close();
} catch (Throwable $erro) {
    error_log('Erro ao registrar compra: ' . $erro->getMessage());
    http_response_code(500);
    responder(false, ['erro' => 'Não foi possível registrar a compra. Tente novamente.']);
}

$emailEnviado = false;
try {
    $caminhoConfig = 'C:/xampp/config/smtp.php';
    if (!is_file($caminhoConfig)) {
        throw new RuntimeException('Arquivo de configuração SMTP não encontrado.');
    }
    $config = require $caminhoConfig;
    if (empty($config['usuario']) || empty($config['senha'])) {
        throw new RuntimeException('Configuração SMTP incompleta.');
    }

    $linhasItens = '';
    $textoItens = '';
    foreach ($itens as $item) {
        $nomeSeguro = htmlspecialchars($item['nome'], ENT_QUOTES, 'UTF-8');
        $qtd = (int)$item['quantidade'];
        $precoFormatado = 'R$ ' . number_format($item['preco'], 2, ',', '.');
        $subtotalFormatado = 'R$ ' . number_format($item['subtotal'], 2, ',', '.');
        $linhasItens .= "<tr><td style=\"padding:10px;border-bottom:1px solid #eee;\">{$nomeSeguro}</td><td style=\"padding:10px;text-align:center;border-bottom:1px solid #eee;\">{$qtd}</td><td style=\"padding:10px;text-align:right;border-bottom:1px solid #eee;\">{$precoFormatado}</td><td style=\"padding:10px;text-align:right;border-bottom:1px solid #eee;\">{$subtotalFormatado}</td></tr>";
        $textoItens .= "- {$item['nome']} | Quantidade: {$qtd} | Unitário: {$precoFormatado} | Subtotal: {$subtotalFormatado}\n";
    }

    $nomeSeguro = htmlspecialchars($nomeCliente, ENT_QUOTES, 'UTF-8');
    $totalFormatado = 'R$ ' . number_format($total, 2, ',', '.');
    $freteFormatado = $frete === 0 ? 'Grátis' : 'R$ ' . number_format($frete, 2, ',', '.');

    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = $config['usuario'];
    $mail->Password = $config['senha'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->Timeout = 12;
    $mail->SMTPKeepAlive = false;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($config['usuario'], 'Lírios K.H');
    $mail->addAddress($email, $nomeCliente);
    $mail->isHTML(true);
    $mail->Subject = 'Compra realizada com sucesso - Lírios K.H';
    $mail->Body = "<!DOCTYPE html><html lang=\"pt-br\"><body style=\"margin:0;padding:24px;background:#fff7fb;font-family:Arial,sans-serif;color:#444;\"><div style=\"max-width:650px;margin:auto;background:#fff;padding:28px;border-radius:12px;\"><h1 style=\"color:#d94f91;\">Compra realizada com sucesso!</h1><p>Olá, {$nomeSeguro}!</p><p>Recebemos seu pedido na <strong>Lírios K.H</strong>. Obrigado pela preferência!</p><p><strong>Número do pedido:</strong> {$numeroVenda}<br><strong>Data:</strong> {$dataVenda}<br><strong>Pagamento:</strong> {$pagamento}</p><h2 style=\"color:#d94f91;\">Resumo da compra</h2><table style=\"width:100%;border-collapse:collapse;\"><thead><tr><th style=\"text-align:left;padding:10px;border-bottom:2px solid #eee;\">Produto</th><th style=\"padding:10px;border-bottom:2px solid #eee;\">Qtd.</th><th style=\"text-align:right;padding:10px;border-bottom:2px solid #eee;\">Unitário</th><th style=\"text-align:right;padding:10px;border-bottom:2px solid #eee;\">Subtotal</th></tr></thead><tbody>{$linhasItens}</tbody></table><p style=\"text-align:right;\">Frete: <strong>{$freteFormatado}</strong></p><h2 style=\"text-align:right;color:#d94f91;\">Total: {$totalFormatado}</h2><p>Este e-mail confirma o registro do pedido. A confirmação do pagamento PIX deve ser verificada separadamente.</p><p>Com carinho,<br><strong>Equipe Lírios K.H</strong></p></div></body></html>";
    $mail->AltBody = "Olá, {$nomeCliente}! Sua compra na Lírios K.H foi registrada.\nPedido: {$numeroVenda}\nData: {$dataVenda}\nPagamento: {$pagamento}\n{$textoItens}Frete: {$freteFormatado}\nTotal: {$totalFormatado}\nEste e-mail confirma o registro do pedido, não a confirmação do pagamento PIX.";
    $mail->send();
    $emailEnviado = true;
} catch (Throwable $erro) {
    error_log('Compra registrada, mas o e-mail de confirmação não foi enviado: ' . $erro->getMessage());
}

responder(true, [
    'numero_venda' => $numeroVenda,
    'email_enviado' => $emailEnviado,
    'mensagem_email' => $emailEnviado
        ? 'Enviamos a confirmação para seu e-mail.'
        : 'A compra foi registrada, mas não foi possível enviar o e-mail de confirmação.'
]);
