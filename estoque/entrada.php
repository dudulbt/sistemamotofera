<?php
require_once "../includes/verifica_login.php";
require_once "../config/conexao.php";
$pecas = $pdo->query("SELECT id, nome, codigo, quantidade FROM pecas WHERE status = 1 ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peca_id = $_POST['peca_id'];
    $quantidade = (int) $_POST['quantidade'];
    $motivo = $_POST['motivo'];
    $observacao = $_POST['observacao'];
    $usuario_id = $_SESSION['usuario'];
    if ($quantidade <= 0) {
        die("A quantidade precisa ser maior que zero.");
    }
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("UPDATE pecas SET quantidade = quantidade + ? WHERE id = ?");
        $stmt->execute([$quantidade, $peca_id]);
        $stmt = $pdo->prepare("
            INSERT INTO movimentacoes(peca_id, usuario_id, tipo, quantidade, motivo, observacao)
            VALUES (?, ?, 'ENTRADA', ?, ?, ?)
        ");
        $stmt->execute([
            $peca_id,
            $usuario_id,
            $quantidade,
            $motivo,
            $observacao
        ]);
        $pdo->commit();
        header("Location: historico.php");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Erro ao registrar entrada: " . $e->getMessage());
    }
}
require_once "../includes/header.php";
require_once "../includes/sidebar.php";
?>
<main class="content">
<div class="topbar">
    <strong>Entrada de Estoque</strong>
</div>
<form method="POST" class="card p-4 shadow-sm bg-white">
    <div class="mb-3">
        <label>Peça</label>
        <select name="peca_id" class="form-control" required>
            <option value="">Selecione uma peça</option>
            <?php foreach ($pecas as $p): ?>
                <option value="<?= $p['id'] ?>">
                    <?= htmlspecialchars($p['codigo']) ?> - <?= htmlspecialchars($p['nome']) ?>
                    | Estoque atual: <?= $p['quantidade'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Quantidade de Entrada</label>
        <input type="number" name="quantidade" class="form-control" min="1" required>
    </div>
    <div class="mb-3">
        <label>Motivo</label>
        <input type="text" name="motivo" class="form-control" value="Compra">
    </div>
    <div class="mb-3">
        <label>Observação</label>
        <textarea name="observacao" class="form-control"></textarea>
    </div>
    <button class="btn btn-success">Registrar Entrada</button>
    <a href="../pecas/listar.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php require_once "../includes/footer.php"; ?>