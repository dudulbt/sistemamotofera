<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['sucesso'])) {
?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Sucesso!</strong>
    <?= htmlspecialchars($_SESSION['sucesso']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php
unset($_SESSION['sucesso']);
}
if (isset($_SESSION['erro'])) {
?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Erro!</strong>
    <?= htmlspecialchars($_SESSION['erro']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php
unset($_SESSION['erro']);
}
if (isset($_SESSION['aviso'])) {
?>
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <strong>Atenção!</strong>
    <?= htmlspecialchars($_SESSION['aviso']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php
unset($_SESSION['aviso']);
}
?>