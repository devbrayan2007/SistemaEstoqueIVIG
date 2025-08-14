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

// Buscar produtos disponíveis
$stmt = $conn->query("SELECT id, nome, quantidade FROM produtos ORDER BY nome");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Processar formulário de saída
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
    $produto_id = intval($_POST['produto_id']);
    $responsavel = trim($_POST['responsavel']);
    $quantidade = intval($_POST['quantidade']);
    $usuario_nome = $_SESSION['usuario'];

    $stmt = $conn->prepare("SELECT quantidade FROM produtos WHERE id = :id");
    $stmt->execute([':id' => $produto_id]);
    $estoque = $stmt->fetchColumn();

    if ($quantidade <= 0) {
        $erro = "A quantidade deve ser maior que zero.";
    } elseif ($quantidade > $estoque) {
        $erro = "Quantidade solicitada maior que o estoque disponível ($estoque).";
    } else {
        try {
            $conn->beginTransaction();

            $stmt = $conn->prepare("
                INSERT INTO movimentacoes (produto_id, tipo, responsavel, quantidade, usuario_nome, criado_em) 
                VALUES (:produto_id, 'saída', :responsavel, :quantidade, :usuario_nome, NOW())
            ");
            $stmt->execute([
                ':produto_id' => $produto_id,
                ':responsavel' => $responsavel,
                ':quantidade' => $quantidade,
                ':usuario_nome' => $usuario_nome
            ]);

            $stmt = $conn->prepare("UPDATE produtos SET quantidade = quantidade - :qtd WHERE id = :id");
            $stmt->execute([
                ':qtd' => $quantidade,
                ':id' => $produto_id
            ]);

            $conn->commit();
            $sucesso = "Saída registrada e estoque atualizado com sucesso!";
        } catch (Exception $e) {
            $conn->rollBack();
            $erro = "Erro ao registrar saída: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Registrar Saída - Estoque</title>
    <link rel="icon" type="image/png" href="ivig.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card {
            max-width: 600px;
            margin: auto;
        }
        .btn-group {
            display: flex;
            justify-content: flex-end;
            gap: 0.5rem;
        }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <h3 class="mb-4 text-center">Registrar Saída de Produto</h3>

    <?php if (!empty($erro)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php elseif (!empty($sucesso)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Produto</label>
            <select name="produto_id" class="form-select" required>
                <option value="">Selecione...</option>
                <?php foreach ($produtos as $p): ?>
                    <option value="<?= $p['id'] ?>">
                        <?= htmlspecialchars($p['nome']) ?> (<?= $p['quantidade'] ?> em estoque)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Responsável pela Retirada</label>
            <input type="text" name="responsavel" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Quantidade</label>
            <input type="number" name="quantidade" class="form-control" min="1" required>
        </div>

        <div class="btn-group mt-3">
            <button type="submit" name="registrar" class="btn btn-primary btn-sm">Registrar Saída</button>
            <a href="menu.php" class="btn btn-secondary btn-sm">Cancelar</a>
        </div>
    </form>
</div>
</body>
</html>
