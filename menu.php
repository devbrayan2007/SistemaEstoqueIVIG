<?php
session_start();
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/Connection.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

// Configurações do modo escuro
$modoEscuro = isset($_GET['dark']) && $_GET['dark'] == 1;

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Menu Principal</title>
    <link rel="icon" type="image/png" href="ivig.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: <?= $modoEscuro ? 'linear-gradient(135deg, #0f2027, #203a43, #2c5364)' : 'linear-gradient(135deg, #e3f2fd, #bbdefb)' ?>;
            color: <?= $modoEscuro ? '#f8f9fa' : '#212529' ?>;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .navbar-custom {
            background: <?= $modoEscuro ? 'rgba(0,0,0,0.6)' : 'rgba(255,255,255,0.9)' ?>;
            backdrop-filter: blur(6px);
            border-radius: 12px;
            padding: 15px 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            margin-bottom: 30px;
        }

        .menu-card {
            border: none;
            border-radius: 15px;
            background: <?= $modoEscuro ? 'linear-gradient(135deg, #1e1e1e, #2a2a2a)' : 'linear-gradient(135deg, #ffffff, #f7f9fc)' ?>;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            cursor: pointer;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.25);
        }

        .menu-card h5 {
            font-weight: 600;
            color: <?= $modoEscuro ? '#fff' : '#0d47a1' ?>;
        }

        footer {
            background: <?= $modoEscuro ? 'linear-gradient(135deg, #0f2027, #203a43, #2c5364)' : 'linear-gradient(135deg, #1e3c72, #2a5298)' ?>;
            color: white;
            text-align: center;
            padding: 15px 0;
            font-size: 14px;
            letter-spacing: 1px;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.2);
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
<div class="container py-4">

    <!-- Barra de topo -->
    <div class="navbar-custom d-flex justify-content-between align-items-center">
        <h3 class="mb-0">📦 Menu Principal</h3>
        <div>
            <span class="me-3 fw-bold">👤 <?= htmlspecialchars($_SESSION['usuario']) ?></span>
            <a href="menu.php?dark=<?= $modoEscuro ? '0' : '1' ?>" class="btn btn-sm btn-outline-light me-2">
                <?= $modoEscuro ? '☀️ Modo Claro' : '🌙 Modo Escuro' ?>
            </a>
            <a href="index.php" class="btn btn-sm btn-danger">🚪 Sair</a>
        </div>
    </div>

    <!-- Cards do menu -->
    <div class="row g-4 mt-3">
        <div class="col-md-3">
            <a href="cadastrar_produto.php" class="text-decoration-none">
                <div class="card menu-card p-4 text-center shadow h-100">
                    <h5>➕ Cadastrar Produto</h5>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="consultar.php" class="text-decoration-none">
                <div class="card menu-card p-4 text-center shadow h-100">
                    <h5>🔍 Consultar Produto</h5>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="relatorio.php" class="text-decoration-none">
                <div class="card menu-card p-4 text-center shadow h-100">
                    <h5>📄 Área de Relatórios de Saídas</h5>
                </div>
            </a>
        </div>
        <!-- Mais opções podem ser adicionadas aqui -->
    </div>
</div>

<!-- Footer -->
<footer>
    IVIG&copy; - 2025. Todos os direitos reservados
</footer>
</body>
</html>
