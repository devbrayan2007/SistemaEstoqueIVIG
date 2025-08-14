<?php
session_start();
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/Connection.php';

// Impedir acesso direto sem estar logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$mensagem = "";
$db = new Connection();
$conn = $db->getConnection();

// Quando o formulário for enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senha_atual = trim($_POST['senha_atual'] ?? '');
    $nova_senha = trim($_POST['nova_senha'] ?? '');
    $confirmar_senha = trim($_POST['confirmar_senha'] ?? '');

    if (empty($senha_atual) || empty($nova_senha) || empty($confirmar_senha)) {
        $mensagem = "Preencha todos os campos.";
    } elseif ($nova_senha !== $confirmar_senha) {
        $mensagem = "A nova senha e a confirmação não coincidem.";
    } else {
        try {
            // Verificar a senha atual
            $stmt = $conn->prepare("SELECT senha FROM usuarios WHERE id = ?");
            $stmt->execute([$_SESSION['usuario_id']]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($senha_atual, $usuario['senha'])) {
                // Atualizar senha
                $nova_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
                $update = $conn->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
                $update->execute([$nova_hash, $_SESSION['usuario_id']]);

                $mensagem = "Senha alterada com sucesso!";
            } else {
                $mensagem = "Senha atual incorreta.";
            }
        } catch (PDOException $e) {
            $mensagem = "Erro ao redefinir senha: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Redefinir Senha</title>
    <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body>
<div class="container">
    <h2>Redefinir Senha</h2>
    
    <?php if (!empty($mensagem)): ?>
        <div class="mensagem"><?= htmlspecialchars($mensagem) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Senha Atual:</label>
        <input type="password" name="senha_atual" required>

        <label>Nova Senha:</label>
        <input type="password" name="nova_senha" required>

        <label>Confirmar Nova Senha:</label>
        <input type="password" name="confirmar_senha" required>

        <button type="submit">Alterar Senha</button>
        <a href="menu.php" class="btn-voltar">Voltar</a>
    </form>
</div>
</body>
</html>
