<?php
require_once "../includes/verifica_login.php";
require_once "../config/conexao.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $sql = "INSERT INTO categorias(nome, descricao) VALUES(?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $descricao]);
    header("Location: listar.php");
    exit;
}
require_once "../includes/header.php";
require_once "../includes/sidebar.php";
?>
<main class="content">
<div class="topbar">
    <strong>Nova Categoria</strong>
</div>
<form method="POST" class="card p-4 shadow-sm bg-white">
    <div class="mb-3">
        <label>Categoria</label>
        <input type="text" name="nome" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Descrição</label>
        <textarea name="descricao" class="form-control"></textarea>
    </div>
    <button class="btn btn-success">Salvar</button>
</form>
<?php require_once "../includes/footer.php"; ?>