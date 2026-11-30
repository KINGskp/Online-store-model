<?php
session_start();
if (!isset($_SESSION['verificacao_email'])) {
    header('Location: cadastro2.html');
    exit;
}
$erro = $_GET['erro'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar e-mail - Lírios K.H</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
<header>
    <div class="logo">
        <a href="index.html"><img src="imgs/logo.jpeg" alt="Logo"></a>
        <h3>K.H</h3>
    </div>
    <nav>
        <a href="index.html">Home</a>
        <a href="login.html">Login</a>
    </nav>
</header>

<div class="form-container">
    <div class="form-card">
        <h1><i class="ri-mail-check-line"></i> Verificar e-mail</h1>
        <p class="form-sub">Enviamos um código de 6 dígitos para <?php echo htmlspecialchars($_SESSION['verificacao_email']['email'], ENT_QUOTES, 'UTF-8'); ?>. O código é válido por 10 minutos.</p>

        <?php if ($erro === 'codigo'): ?>
            <p class="erro">Código incorreto. Confira e tente novamente.</p>
        <?php elseif ($erro === 'expirado'): ?>
            <p class="erro">O código expirou. Volte ao cadastro e solicite outro.</p>
        <?php endif; ?>

        <form action="php/verificar_codigo.php" method="POST">
            <div class="campo">
                <label for="codigo">Código de verificação</label>
                <input type="text" id="codigo" name="codigo" placeholder="000000" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" autocomplete="one-time-code" required>
            </div>
            <button type="submit" class="btn-submit">
                <i class="ri-shield-check-line"></i> Verificar e finalizar cadastro
            </button>
        </form>
        <div class="form-links">
            <p><a href="cadastro2.html">Voltar e solicitar um novo código</a></p>
        </div>
    </div>
</div>
</body>
</html>
