<?php
require_once "../includes/verifica_login.php";
require_once "../config/conexao.php";
require_once "../includes/header.php";
require_once "../includes/sidebar.php";
$id = $_GET['id'];
$sql = "SELECT 
            p.*,
            c.nome AS categoria,
            f.nome AS fornecedor
        FROM pecas p
        LEFT JOIN categorias c ON p.categoria_id = c.id
        LEFT JOIN fornecedores f ON p.fornecedor_id = f.id
        WHERE p.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$p) {
    die("Peça não encontrada.");}
?>
<main class="content">
<div class="topbar">
    <strong>Visualizar Peça</strong>
</div>
<div class="card shadow-sm bg-white p-4">
    <h2><?= htmlspecialchars($p['nome']) ?></h2>
    <p class="text-muted"><?= htmlspecialchars($p['marca']) ?></p>
    <hr>
    <div class="row">
        <div class="col-md-6">
            <p><strong>Código:</strong> <?= htmlspecialchars($p['codigo']) ?></p>
            <p><strong>Código de Barras:</strong> <?= htmlspecialchars($p['codigo_barras']) ?></p>
            <p><strong>Categoria:</strong> <?= htmlspecialchars($p['categoria'] ?? '') ?></p>
            <p><strong>Fornecedor:</strong> <?= htmlspecialchars($p['fornecedor'] ?? '') ?></p>
            <p><strong>Compatível:</strong> <?= htmlspecialchars($p['modelo']) ?></p>
        </div>
        <div class="col-md-6">
            <p><strong>Quantidade:</strong> <?= $p['quantidade'] ?></p>
            <p><strong>Estoque Mínimo:</strong> <?= $p['estoque_minimo'] ?></p>
            <p><strong>Valor Compra:</strong> R$ <?= number_format($p['valor_compra'], 2, ',', '.') ?></p>
            <p><strong>Valor Venda:</strong> R$ <?= number_format($p['valor_venda'], 2, ',', '.') ?></p>
            <p><strong>Localização:</strong> 
                Corredor <?= htmlspecialchars($p['corredor']) ?>,
                Prateleira <?= htmlspecialchars($p['prateleira']) ?>,
                Gaveta <?= htmlspecialchars($p['gaveta']) ?>
            </p>
        </div>
    </div>
    <hr>
    <p><strong>Observação:</strong></p>
    <p><?= nl2br(htmlspecialchars($p['observacao'])) ?></p>
    <a href="listar.php" class="btn btn-secondary">Voltar</a>
</div>
<?php require_once "../includes/footer.php"; ?>