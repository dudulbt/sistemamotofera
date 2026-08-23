<?php
require_once "../includes/verifica_login.php";
require_once "../config/conexao.php";
require_once "../includes/header.php";
require_once "../includes/sidebar.php";
$fornecedores = $pdo->query("SELECT * FROM fornecedores ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="content">
<div class="topbar">
    <strong>Fornecedores</strong>
</div>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Lista de Fornecedores</h2>
    <a href="cadastrar.php" class="btn btn-primary">+ Novo Fornecedor</a>
</div>
<table class="table table-bordered table-striped bg-white">
<thead>
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Telefone</th>
    <th>WhatsApp</th>
    <th>Email</th>
    <th>Status</th>
    <th width="180">Ações</th>
</tr>
</thead>
<tbody>
<?php foreach ($fornecedores as $f): ?>
<tr>
    <td><?= $f['id'] ?></td>
    <td><?= htmlspecialchars($f['nome']) ?></td>
    <td><?= htmlspecialchars($f['telefone']) ?></td>
    <td><?= htmlspecialchars($f['whatsapp']) ?></td>
    <td><?= htmlspecialchars($f['email']) ?></td>
    <td><?= $f['status'] ? 'Ativo' : 'Inativo' ?></td>
    <td>
        <a href="editar.php?id=<?= $f['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
        <a 
            href="excluir.php?id=<?= $f['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir este fornecedor?')">
            Excluir
        </a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php require_once "../includes/footer.php"; ?>