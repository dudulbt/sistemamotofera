<?php
require_once "../includes/verifica_login.php";
require_once "../config/conexao.php";
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM fornecedores WHERE id = ?");
$stmt->execute([$id]);
$fornecedor = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$fornecedor) {
    die("Fornecedor não encontrado.");
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $whatsapp = $_POST['whatsapp'];
    $email = $_POST['email'];
    $endereco = $_POST['endereco'];
    $observacao = $_POST['observacao'];
    $status = $_POST['status'];
    $sql = "UPDATE fornecedores 
            SET nome=?, telefone=?, whatsapp=?, email=?, endereco=?, observacao=?, status=?
            WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $telefone, $whatsapp, $email, $endereco, $observacao, $status, $id]);
    header("Location: listar.php");
    exit;
}
require_once "../includes/header.php";
require_once "../includes/sidebar.php";
?>
<main class="content">
<div class="topbar">
    <strong>Editar Fornecedor</strong>
</div>
<form method="POST" class="card p-4 shadow-sm bg-white">
    <div class="mb-3">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($fornecedor['nome']) ?>" required>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Telefone</label>
            <input type="text" name="telefone" class="form-control" value="<?= htmlspecialchars($fornecedor['telefone']) ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label>WhatsApp</label>
            <input type="text" name="whatsapp" class="form-control" value="<?= htmlspecialchars($fornecedor['whatsapp']) ?>">
        </div>
    </div>
    <div class="mb-3">
        <label>E-mail</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($fornecedor['email']) ?>">
    </div>
    <div class="mb-3">
        <label>Endereço</label>
        <input type="text" name="endereco" class="form-control" value="<?= htmlspecialchars($fornecedor['endereco']) ?>">
    </div>
    <div class="mb-3">
        <label>Observação</label>
        <textarea name="observacao" class="form-control"><?= htmlspecialchars($fornecedor['observacao']) ?></textarea>
    </div
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="1" <?= $fornecedor['status'] == 1 ? 'selected' : '' ?>>Ativo</option>
            <option value="0" <?= $fornecedor['status'] == 0 ? 'selected' : '' ?>>Inativo</option>
        </select>
    </div>
    <button class="btn btn-success">Salva   r Alterações</button>
    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php require_once "../includes/footer.php"; ?>