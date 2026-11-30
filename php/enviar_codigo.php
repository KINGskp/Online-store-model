<?php

session_start();

require_once __DIR__ . '/S.php';
require_once __DIR__ . '/banco.php';
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['cadastro'])) {
    header('Location: ../cadastro1.html');
    exit;
}

$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$senha = $_POST['senha'] ?? '';

if (!$email || strlen($senha) < 6) {
    header('Location: ../cadastro2.html?erro=dados');
    exit;
}
$conexao = banco($server, $user, $password, $db);
$stmt = $conexao->prepare('SELECT id FROM usuarios WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $stmt->close();
    $conexao->close();
    header('Location: ../cadastro2.html?erro=2');
    exit;
}

$stmt->close();
$conexao->close();
$codigo = (string) random_int(100000, 999999);
$_SESSION['verificacao_email'] = [
    'email' => $email,
    'senha' => password_hash($senha, PASSWORD_DEFAULT),
    'codigo_hash' => password_hash($codigo, PASSWORD_DEFAULT),
    'expiracao' => time() + 600,
    'tentativas' => 0
];

$mail = new PHPMailer(true);

try {
    $caminhoConfig = 'C:/xampp/config/smtp.php';
    if (!is_file($caminhoConfig)) {
        throw new RuntimeException('Arquivo de configuração SMTP não encontrado.');
    }
    $config = require $caminhoConfig;
    if (empty($config['usuario']) || empty($config['senha'])) {
        throw new RuntimeException('Configuração SMTP incompleta.');
    }

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = $config['usuario'];
    $mail->Password = $config['senha'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->Timeout = 15;
    $mail->SMTPKeepAlive = false;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($config['usuario'], 'Lírios K.H');
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = 'Código de verificação - Lírios K.H';
    $mail->Body = '
        <div style="font-family: Arial, sans-serif; color: #444;">
            <h2 style="color: #ff4fa3;">Verificação de e-mail</h2>
            <p>Olá!</p>
            <p>Use o código abaixo para confirmar seu endereço de e-mail:</p>
            <div style="font-size: 32px; font-weight: bold; letter-spacing: 8px; color: #ff4fa3;">' . htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8') . '</div>
            <p>Este código expira em 10 minutos.</p>
            <p>Lírios K.H</p>
        </div>
    ';
    $mail->AltBody = 'Seu código de verificação é: ' . $codigo . '. Ele expira em 10 minutos.';
    $mail->send();

    header('Location: ../verificar_email.php');
    exit;
} catch (\Throwable $erro) {
    unset($_SESSION['verificacao_email']);
    error_log('Falha no envio do código de verificação: ' . $erro->getMessage());
    exit('Não foi possível enviar o código. Verifique a conexão SMTP da loja e tente novamente.');
}

?>
