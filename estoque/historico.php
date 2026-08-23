<?php
require_once "../includes/verifica_login.php";
require_once "../config/conexao.php";
require_once "../includes/header.php";
require_once "../includes/sidebar.php";
$sql = "SELECT 
            m.*,
            p.nome AS peca,
            p.codigo,
            u.nome AS usuario
        FROM movimentacoes m
        INNER JOIN pecas p ON m.peca_id = p.id
        INNER JOIN usuarios u ON m.usuario_id = u.id
        ORDER BY m.criado_em DESC";
$movimentacoes = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="content">
<div class="topbar">
    <strong>Histórico de Movimentações</strong>
</div>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Movimentações do Estoque</h2>
    <div>
        <a href="entrada.php" class="btn btn-success">+ Entrada</a>
        <a href="saida.php" class="btn btn-danger">- Saída</a>
    </div>
</div>
<table class="table table-bordered table-striped bg-white align-middle">
    <thead>
        <tr>
            <th>Data</th>
            <th>Peça</th>
            <th>Tipo</th>
            <th>Quantidade</th>
            <th>Usuário</th>
            <th>Motivo</th>
            <th>Observação</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($movimentacoes as $m): ?>
            <tr>
                <td><?= date('d/m/Y H:i', strtotime($m['criado_em'])) ?></td>
                <td>
                    <strong><?= htmlspecialchars($m['peca']) ?></strong><br>
                    <small>Código: <?= htmlspecialchars($m['codigo']) ?></small>
                </td>
                <td>
                    <?php if ($m['tipo'] === 'ENTRADA'): ?>
                        <span class="badge bg-success">Entrada</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Saída</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($m['tipo'] === 'ENTRADA'): ?>
                        <strong class="text-success">+<?= $m['quantidade'] ?></strong>
                    <?php else: ?>
                        <strong class="text-danger">-<?= $m['quantidade'] ?></strong>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($m['usuario']) ?></td>
                <td><?= htmlspecialchars($m['motivo']) ?></td>
                <td><?= nl2br(htmlspecialchars($m['observacao'])) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>    
</table>
<?php require_once "../includes/footer.php"; ?>