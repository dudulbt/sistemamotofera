<?php
require_once "../includes/verifica_login.php";
require_once "../config/conexao.php";
require_once "../includes/header.php";
require_once "../includes/sidebar.php";
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="content">
<div class="topbar">
    <strong>Categorias</strong>
</div>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Lista de Categorias</h2>
    <a href="cadastrar.php" class="btn btn-primary">+ Nova Categoria</a>
</div>
<table class="table table-bordered table-striped bg-white">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Status</th>
            <th width="180">Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categorias as $cat): ?>
            <tr>
                <td><?= $cat['id'] ?></td>
                <td><?= htmlspecialchars($cat['nome']) ?></td>
                <td><?= htmlspecialchars($cat['descricao']) ?></td>
                <td>
                    <?= $cat['status'] ? 'Ativa' : 'Inativa' ?>
                </td>
                <td>
                    <a href="editar.php?id=<?= $cat['id'] ?>" class="btn btn-warning btn-sm">
                        Editar
                    </a>
                    <a href="excluir.php?id=<?= $cat['id'] ?>" class="btn btn-danger btn-sm"onclick="return confirm('Tem certeza que deseja excluir esta categoria?')">
                        Excluir
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>