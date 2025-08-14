<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start();
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/Connection.php';

// Verifica login
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

$db = new Connection();
$conn = $db->getConnection();

// Excluir produto
if (isset($_GET['excluir'])) {
    $id = intval($_GET['excluir']);
    $conn->prepare("DELETE FROM produtos WHERE id = :id")->execute([':id'=>$id]);
    header("Location: consultar.php");
    exit;
}

// Atualizar produto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar'])) {
    $id = intval($_POST['id']);
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $quantidade = intval($_POST['quantidade']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE produtos SET nome=:nome, descricao=:descricao, quantidade=:quantidade, status=:status WHERE id=:id");
    $stmt->execute([
        ':nome'=>$nome,
        ':descricao'=>$descricao,
        ':quantidade'=>$quantidade,
        ':status'=>$status,
        ':id'=>$id
    ]);
    header("Location: consultar.php");
    exit;
}

// Busca produtos
$filtro = isset($_GET['filtro']) ? trim($_GET['filtro']) : '';
if ($filtro) {
    $stmt = $conn->prepare("SELECT * FROM produtos WHERE nome LIKE :filtro OR descricao LIKE :filtro ORDER BY nome");
    $stmt->execute([':filtro'=>"%$filtro%"]);
} else {
    $stmt = $conn->query("SELECT * FROM produtos ORDER BY nome");
}
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="ivig.png">

    <title>Consultar Produtos - Estoque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h3 class="mb-4">Consultar Produtos</h3>

    <form method="GET" class="mb-3 d-flex">
        <input type="text" name="filtro" class="form-control me-2" placeholder="Filtrar por nome ou descrição" value="<?= htmlspecialchars($filtro) ?>">
        <button class="btn btn-primary">Filtrar</button>
        <a href="consultar.php" class="btn btn-secondary ms-2">Limpar</a>
    </form>

    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Quantidade</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($produtos as $p): ?>
                <tr>
                    <form method="POST">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <td><input type="text" name="nome" value="<?= htmlspecialchars($p['nome']) ?>" class="form-control"></td>
                        <td><input type="text" name="descricao" value="<?= htmlspecialchars($p['descricao']) ?>" class="form-control"></td>
                        <td><input type="number" name="quantidade" value="<?= $p['quantidade'] ?>" class="form-control"></td>
                        <td>
                            <select name="status" class="form-select">
                                <option value="ativo" <?= $p['status']=='ativo'?'selected':'' ?>>Ativo</option>
                                <option value="inativo" <?= $p['status']=='inativo'?'selected':'' ?>>Inativo</option>
                            </select>
                        </td>
                        <td class="d-flex gap-2">
                            <button type="submit" name="editar" class="btn btn-success btn-sm">Salvar</button>
                            <a href="?excluir=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Deseja realmente excluir?')">Excluir</a>
                        </td>
                    </form>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="menu.php" class="btn btn-secondary">Voltar ao Menu</a>
</div>
</body>
</html>
