<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: dashboard/");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - OFIX Community (versão 1.0)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">
<div class="container">
<div class="row justify-content-center align-items-center vh-100">
<div class="col-md-4">
<div class="card shadow">
<div class="card-body">
<h2 class="text-center mb-4">
 OFIX Community
</h2>
<form action="api/login.php" method="POST">
<div class="mb-3">
<label>Email</label>
<input
type="email"
name="email"
class="form-control"
required>
</div>
<div class="mb-3">
<label>Senha</label>
<input
type="password"
name="senha"
class="form-control"
required>
</div>
<button class="btn btn-primary w-100">
Entrar
</button>
</form>
</div>
</div>
</div>
</div>
</div>
</body>
</html>