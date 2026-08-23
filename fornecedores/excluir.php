<?php
require_once "../includes/verifica_login.php";
require_once "../config/conexao.php";
$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM fornecedores WHERE id = ?");
$stmt->execute([$id]);
header("Location: listar.php");
exit;