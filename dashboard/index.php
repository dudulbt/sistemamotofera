<?php
require_once "../includes/verifica_login.php";
require_once "../includes/header.php";
require_once "../includes/sidebar.php";
?>
<main class="content">
<div class="topbar">
    <strong>status: <?php echo $_SESSION['nome']; ?> </strong>
</div>
<h2>Dashboard</h2>
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <p>Total de Peças</p>
                <h3>0</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <p>Valor em Estoque</p>
                <h3>R$ 0,00</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <p>Estoque Baixo</p>
                <h3>0</h3>
            </div>
        </div>
    </div>
</div>
<?php require_once "../includes/footer.php"; ?>