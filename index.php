<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);



session_start();
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/Connection.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $senha = trim($_POST['senha']);

    $db = new Connection();
    $conn = $db->getConnection();

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = :usuario");
    $stmt->bindParam(':usuario', $usuario);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

   if ($user && password_verify($senha, $user['senha'])) {
    // Verifica se a senha está expirada (mais de 90 dias)
    if (!empty($user['ultima_alteracao_senha'])) {
        $dias = (new DateTime($user['ultima_alteracao_senha']))->diff(new DateTime())->days;
        
        if ($dias >= 90) {
            // Redireciona para redefinir senha
            $_SESSION['usuario_id'] = $user['id'];
            header("Location: redefinir_senha.php?expirada=1");
            exit;
        }
    }

    // Continua login normalmente
    $_SESSION['usuario'] = $user['usuario'];
    $_SESSION['tipo'] = $user['tipo']; // admin, operador, etc.
    header("Location: menu.php");
    exit;
} else {
    $mensagem = "Usuário ou senha incorretos!";
}

}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Estoque</title>
    <link rel="icon" type="image/png" href="ivig.png">
    <style>
        footer {
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        color: white;
        text-align: center;
        padding: 15px 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        position: relative;
        bottom: 0;
        width: 100%;
        box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.2);
    }

    .footer-container {
        max-width: 1200px;
        margin: auto;
        padding: 0 15px;
    }

    footer p {
        font-size: 14px;
        letter-spacing: 1px;
        margin: 0;
        opacity: 0.85;
        transition: opacity 0.3s ease;
    }

    footer p:hover {
        opacity: 1;
    }

     body {
            background: linear-gradient(135deg, #121213ff, #2b863fff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            border: none;
            border-radius: 15px;
            background: white;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 15px;
        }

        .logo-container img {
            max-width: 120px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.15);
            transition: transform 0.3s ease;
        }

        .logo-container img:hover {
            transform: scale(1.05);
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card p-4 shadow" style="width: 350px;">

         <div class="logo-container">
            <img src="ivig.png" alt="Logo IVIG">
        </div>


        <h3 class="text-center mb-3">📦 Sistema de Estoque</h3>
        <?php if($mensagem): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($mensagem) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label for="usuario" class="form-label">Usuário</label>
                <input type="text" class="form-control" id="usuario" name="usuario" required>
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>
                <input type="password" class="form-control" id="senha" name="senha" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>
    </div>
</div>
<footer>
    <div class="footer-container">
        <p>IVIG&copy; - 2025. Todos os direitos reservados</p>
    </div>
</footer>
</body>
</html>

