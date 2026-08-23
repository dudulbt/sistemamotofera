<!-- metodos de cadastro de peças modelos, tipos, categoria e ano de fabricação
 isso inclui a criação de novos fornecedores, clientes e produtos -->
<?php
require_once "../includes/verifica_login.php";
require_once "../config/conexao.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $whatsapp = $_POST['whatsapp'];
    $email = $_POST['email'];
    $endereco = $_POST['endereco'];
    $observacao = $_POST['observacao'];
    $sql = "INSERT INTO fornecedores(nome, telefone, whatsapp, email, endereco, observacao)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $telefone, $whatsapp, $email, $endereco, $observacao]);
    header("Location: listar.php");
    exit;
}
require_once "../includes/header.php";
require_once "../includes/sidebar.php";
?>
<main class="content">
<div class="topbar">
    <strong>Novo Fornecedor</strong>
</div>
<form method="POST" class="card p-4 shadow-sm bg-white">
    <div class="mb-3">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control" required>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Telefone</label>
            <input type="text" name="telefone" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label>WhatsApp</label>
            <input type="text" name="whatsapp" class="form-control">
        </div>
    </div>
    <div class="mb-3">
        <label>E-mail</label>
        <input type="email" name="email" class="form-control">
    </div>
    <div class="mb-3">
        <label>Endereço</label>
        <input type="text" name="endereco" class="form-control">
    </div>
    <div class="mb-3">
        <label>Observação</label>
        <textarea name="observacao" class="form-control"></textarea>
    </div>
    <button class="btn btn-success">Salvar</button>
    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php require_once "../includes/footer.php"; ?>