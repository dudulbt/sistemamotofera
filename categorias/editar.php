<?php
require_once "../includes/verifica_login.php";
require_once "../config/conexao.php";
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM categorias WHERE id = ?");
$stmt->execute([$id]);
$categoria = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$categoria) {
    die("Categoria não encontrada.");
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $status = $_POST['status'];
    $sql = "UPDATE categorias SET nome = ?, descricao = ?, status = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $descricao, $status, $id]);
    header("Location: listar.php");
    exit;
}
require_once "../includes/header.php";
require_once "../includes/sidebar.php";
?>
<main class="content">
<div class="topbar">
    <strong>Editar Categoria</strong>
</div>
<form method="POST" class="card p-4 shadow-sm bg-white">
    <div class="mb-3">
        <label>Categoria da Produto</label>
        <input 
            type="text" 
            name="nome" 
            class="form-control" 
            value="<?= htmlspecialchars($categoria['nome']) ?>"
            required
        >
    </div>
    <div class="mb-3">
        <label>Descrição</label>
        <textarea name="descricao" class="form-control"><?= htmlspecialchars($categoria['descricao']) ?></textarea>
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="1" <?= $categoria['status'] == 1 ? 'selected' : '' ?>>Ativa</option>
            <option value="0" <?= $categoria['status'] == 0 ? 'selected' : '' ?>>Inativa</option>
        </select>
    </div>
    <button class="btn btn-success">Salvar Alterações</button>
    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php require_once "../includes/footer.php"; ?>