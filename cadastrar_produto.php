<?php
session_start();
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/Connection.php';

// Verifica login
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$db = new Connection();
$conn = $db->getConnection();

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $quantidade = intval($_POST['quantidade']);
    $status = $_POST['status'];

    if ($nome == '' || $quantidade < 0) {
        $mensagem = 'Preencha todos os campos corretamente.';
    } else {
        $stmt = $conn->prepare("INSERT INTO produtos (nome, descricao, quantidade, status) 
                                VALUES (:nome, :descricao, :quantidade, :status)");
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':descricao', $descricao);
        $stmt->bindParam(':quantidade', $quantidade);
        $stmt->bindParam(':status', $status);
        if ($stmt->execute()) {
            $mensagem = 'Produto cadastrado com sucesso!';
        } else {
            $mensagem = 'Erro ao cadastrar o produto.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto - Sistema de Estoque</title>
    <link rel="icon" type="image/png" href="ivig.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h3 class="mb-4">Cadastrar Produto</h3>

    <?php if($mensagem): ?>
        <div class="alert alert-info"><?= htmlspecialchars($mensagem) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descrição</label>
            <textarea name="descricao" class="form-control" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Quantidade</label>
            <input type="number" name="quantidade" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="ativo" selected>Ativo</option>
                <option value="inativo">Inativo</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Cadastrar</button>
        <a href="menu.php" class="btn btn-secondary">Voltar</a>
    </form>
</div>
</body>
</html>
