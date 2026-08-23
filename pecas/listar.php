<?php
require_once "../includes/verifica_login.php";
require_once "../config/conexao.php";
require_once "../includes/header.php";
require_once "../includes/sidebar.php";
$sql = "SELECT 
            p.*,
            c.nome AS categoria,
            f.nome AS fornecedor
        FROM pecas p
        LEFT JOIN categorias c ON p.categoria_id = c.id
        LEFT JOIN fornecedores f ON p.fornecedor_id = f.id
        ORDER BY p.id DESC";
$pecas = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="content">
<div class="topbar">
    <strong>Peças</strong>
</div>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Lista de Peças</h2>
    <a href="cadastrar.php" class="btn btn-primary">+ Nova Peça</a>
</div>
<table class="table table-bordered table-striped bg-white align-middle">
<thead>
<tr>
    <th>Código</th>
    <th>Nome</th>
    <th>Categoria</th>
    <th>Estoque</th>
    <th>Situação</th>
    <th>Venda</th>
    <th>Localização</th>
    <th width="230">Ações</th>
</tr>
</thead>
<tbody>
<?php foreach ($pecas as $p): ?>
<tr>
    <td><?= htmlspecialchars($p['codigo']) ?></td>
    <td>
        <strong><?= htmlspecialchars($p['nome']) ?></strong><br>
        <small><?= htmlspecialchars($p['marca']) ?></small>
    </td>
    <td><?= htmlspecialchars($p['categoria'] ?? '') ?></td>
    <td><?= $p['quantidade'] ?></td>
    <td>
        <?php if ($p['quantidade'] <= 0): ?>
            <span class="badge bg-danger">Sem estoque</span>
        <?php elseif ($p['quantidade'] <= $p['estoque_minimo']): ?>
            <span class="badge bg-warning text-dark">Estoque baixo</span>
        <?php else: ?>
            <span class="badge bg-success">Disponível</span>
        <?php endif; ?>
    </td>
    <td>R$ <?= number_format($p['valor_venda'], 2, ',', '.') ?></td>
    <td>
        📍 <?= htmlspecialchars($p['corredor']) ?> -
        <?= htmlspecialchars($p['prateleira']) ?> -
        <?= htmlspecialchars($p['gaveta']) ?>
    </td>
    <td>
        <a href="visualizar.php?id=<?= $p['id'] ?>" class="btn btn-info btn-sm">Ver</a>
        <a href="editar.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
        <a href="excluir.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Excluir esta peça?')">Excluir</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php require_once "../includes/footer.php"; ?>