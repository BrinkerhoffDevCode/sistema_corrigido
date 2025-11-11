<?php
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    die('ID não informado');
}

$id = (int)$_GET['id'];

if ($id <= 0) {
    die('ID inválido');
}

$stmt = mysqli_prepare($conn, "DELETE FROM clientes WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: index.php');
exit;
?>