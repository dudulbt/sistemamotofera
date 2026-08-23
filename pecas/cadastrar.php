    <?php
require_once "../includes/verifica_login.php";
require_once "../config/conexao.php";
$categorias = $pdo->query("SELECT * FROM categorias WHERE status = 1 ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
$fornecedores = $pdo->query("SELECT * FROM fornecedores WHERE status = 1 ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "INSERT INTO pecas (
        codigo, codigo_barras, nome, categoria_id, fornecedor_id,
        marca, modelo, corredor, prateleira, gaveta,
        quantidade, estoque_minimo, valor_compra, valor_venda, observacao
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['codigo'],
        $_POST['codigo_barras'],
        $_POST['nome'],
        !empty($_POST['categoria_id']) ? $_POST['categoria_id'] : null,
        !empty($_POST['fornecedor_id']) ? $_POST['fornecedor_id'] : null,
        $_POST['marca'],
        $_POST['modelo'],
        $_POST['corredor'],
        $_POST['prateleira'],
        $_POST['gaveta'],
        $_POST['quantidade'],
        $_POST['estoque_minimo'],
        $_POST['valor_compra'],
        $_POST['valor_venda'],
        $_POST['observacao']
    ]);
    header("Location: listar.php");
    exit;
}
require_once "../includes/header.php";
require_once "../includes/sidebar.php";
?>
<main class="content">
<div class="topbar">
    <strong>Nova Peça</strong>
</div>
<form method="POST" class="card p-4 shadow-sm bg-white">
    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Código</label>
            <input type="text" name="codigo" class="form-control" required>
        </div>
        <div class="col-md-4 mb-3">
            <label>Código de Barras</label>
            <input type="text" name="codigo_barras" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
            <label>Marca</label>
            <input type="text" name="marca" class="form-control">
        </div>
    </div>
    <div class="mb-3">
        <label>Nome da Peça</label>
        <input type="text" name="nome" class="form-control" required>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Categoria</label>
            <select name="categoria_id" class="form-control">
                <option value="">Selecione</option>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Fornecedor</label>
            <select name="fornecedor_id" class="form-control">
                <option value="">Selecione</option>
                <?php foreach ($fornecedores as $f): ?>
                    <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="mb-3">
        <label>Compatível com</label>
        <input type="text" name="modelo" class="form-control" placeholder="Ex: CG 160, Fan 160, Titan 150">
    </div>
    <div class="row">
        <div class="col-md-3 mb-3">
            <label>Quantidade</label>
            <input type="number" name="quantidade" class="form-control" value="0">
        </div>
        <div class="col-md-3 mb-3">
            <label>Estoque Mínimo</label>
            <input type="number" name="estoque_minimo" class="form-control" value="0">
        </div>
        <div class="col-md-3 mb-3">
            <label>Valor Compra</label>
            <input type="number" step="0.01" name="valor_compra" class="form-control" value="0.00">
        </div>
        <div class="col-md-3 mb-3">
            <label>Valor Venda</label>
            <input type="number" step="0.01" name="valor_venda" class="form-control" value="0.00">
        </div>
    </div>
    <h5 class="mt-3">Localização</h5>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Corredor</label>
            <input type="text" name="corredor" class="form-control" placeholder="A">
        </div>
        <div class="col-md-4 mb-3">
            <label>Prateleira</label>
            <input type="text" name="prateleira" class="form-control" placeholder="03">
        </div>
        <div class="col-md-4 mb-3">
            <label>Gaveta</label>
            <input type="text" name="gaveta" class="form-control" placeholder="05">
        </div>
    </div>
    <div class="mb-3">
        <label>Observação</label>
        <textarea name="observacao" class="form-control"></textarea>
    </div>
    <button class="btn btn-success">Salvar Peça</button>
    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php require_once "../includes/footer.php"; ?>