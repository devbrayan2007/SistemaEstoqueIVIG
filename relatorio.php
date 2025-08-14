<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/Connection.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

$db = new Connection();
$conn = $db->getConnection();

// Definir a data selecionada pelo usuário ou usar a data atual
$dataSelecionada = $_POST['data'] ?? date('Y-m-d');
$produtoSelecionado = $_POST['produto_id'] ?? '';

// Buscar produtos com saída na data selecionada
$stmtProdutos = $conn->prepare("
    SELECT DISTINCT p.id, p.nome
    FROM movimentacoes m
    JOIN produtos p ON p.id = m.produto_id
    WHERE m.tipo = 'saída'
      AND DATE(m.criado_em) = :data
    ORDER BY p.nome
");
$stmtProdutos->bindParam(':data', $dataSelecionada);
$stmtProdutos->execute();
$produtosDisponiveis = $stmtProdutos->fetchAll(PDO::FETCH_ASSOC);

// Buscar saídas filtradas por data e produto (se selecionado)
$query = "
    SELECT m.*, p.nome AS produto
    FROM movimentacoes m
    JOIN produtos p ON p.id = m.produto_id
    WHERE m.tipo = 'saída'
      AND DATE(m.criado_em) = :data
";
if ($produtoSelecionado) {
    $query .= " AND p.id = :produto_id";
}
$query .= " ORDER BY p.nome, m.criado_em ASC";

$stmt = $conn->prepare($query);
$stmt->bindParam(':data', $dataSelecionada);
if ($produtoSelecionado) {
    $stmt->bindParam(':produto_id', $produtoSelecionado);
}
$stmt->execute();
$saidas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Agrupar saídas por produto
$produtos = [];
foreach ($saidas as $s) {
    $produtos[$s['produto']][] = $s;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<link rel="icon" type="image/png" href="ivig.png">
<title>Relatório Profissional de Saídas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 12px; background-color: #f8f9fa; }
    .header, .titulo { text-align: center; }
    .table th, .table td { font-size: 12px; padding: 4px; }
    .total { font-weight: bold; }
    .assinatura { margin-top: 20px; }
    .linha-assinatura { border-top: 1px solid #000; width: 200px; margin-top: 40px; }
    .btn { margin-right: 5px; }

    @media print {
        .btn, form, footer, input, select { display: none !important; }
    }
</style>
</head>
<body>
<div class="container py-3">

    <!-- Cabeçalho da empresa -->
    <img src="ivig.png" alt="IVIG Logo" style="max-height: 80px; margin-bottom: 10px;">
    <div class="header mb-3">
        <div>INSTITUTO VIRTUAL INTERNACIONAL DE MUDANÇAS GLOBAIS - IVIG</div>
        <div>Av. Pedro Calmon, S/N
Anexo ao Centro de Tecnologia da Coppe Cidade Universitária - Ilha do Fundão
Rio de Janeiro / RJ</div>
    </div>

    <!-- Título do relatório -->
    <h4 class="titulo mb-4">RELATÓRIO DE SAÍDA DE PRODUTOS</h4>

    <!-- Filtro de data e produto -->
    <form method="post" class="mb-3 d-flex gap-2 align-items-center flex-wrap">
        <label for="data">Selecionar Data:</label>
        <input type="date" name="data" id="data" class="form-control form-control-sm" value="<?= $dataSelecionada ?>">

        <label for="produto">Selecionar Produto:</label>
        <select name="produto_id" id="produto" class="form-select form-select-sm">
            <option value="">Todos os produtos</option>
            <?php foreach ($produtosDisponiveis as $p): ?>
                <option value="<?= $p['id'] ?>" <?= $produtoSelecionado == $p['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
        <button type="button" onclick="window.print()" class="btn btn-success btn-sm">Imprimir Relatório</button>
        <a href="emitir_saida.php" class="btn btn-warning btn-sm">Nova Saída</a>
        <a href="menu.php" class="btn btn-secondary btn-sm">Voltar ao Menu</a>
    </form>

    <?php if (empty($produtos)): ?>
        <div class="alert alert-warning">Nenhuma saída registrada nesta data.</div>
    <?php else: ?>
        <?php foreach ($produtos as $nomeProduto => $movs): ?>
            <div class="mb-5">
                <h6>Produto: <?= htmlspecialchars($nomeProduto) ?></h6>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Data</th>
                            <th>Documento</th>
                            <th>Responsável</th>
                            <th>Quantidade</th>
                            <th>Saldo</th>
                            <th>Observações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $saldo = 0;
                        foreach ($movs as $m): 
                            $saldo -= $m['quantidade']; // saídas
                        ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($m['criado_em'])) ?></td>
                                <td><?= $m['id'] ?></td>
                                <td><?= htmlspecialchars($m['responsavel']) ?></td>
                                <td><?= $m['quantidade'] ?></td>
                                <td><?= $saldo ?></td>
                                <td>Saída de estoque</td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="total">
                            <td colspan="3" class="text-end">Total do Produto</td>
                            <td><?= $saldo ?></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>

                <!-- Espaço para assinatura -->
                <div class="assinatura d-flex justify-content-between">
                    <div>
                        <span>Responsável pela retirada:</span>
                        <div class="linha-assinatura"></div>
                    </div>

                    <br>
                    <br>
                    <div>
                        <span>Responsável pelo estoque:</span>
                        <div class="linha-assinatura"></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>
</body>
</html>
