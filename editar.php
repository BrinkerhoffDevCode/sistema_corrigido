<?php
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    die('ID não informado');
}

$id = (int)$_GET['id'];

if ($id <= 0) {
    die('ID inválido');
}

$stmt = mysqli_prepare($conn, "SELECT * FROM clientes WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];

    $stmt_update = mysqli_prepare($conn, "UPDATE clientes SET nome = ?, cpf = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt_update, 'ssi', $nome, $cpf, $id);
    mysqli_stmt_execute($stmt_update);
    mysqli_stmt_close($stmt_update);

    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Editar Cliente</title>
</head>
<body>
  <h1>Editar</h1>
  <form method="post">
    <label>Nome:<br><input type="text" name="nome" value="<?php echo htmlspecialchars($row['nome'], ENT_QUOTES, 'UTF-8'); ?>"></label><br><br>
    <label>CPF:<br><input type="text" name="cpf" value="<?php echo htmlspecialchars($row['cpf'], ENT_QUOTES, 'UTF-8'); ?>"></label><br><br>
    <button type="submit">Atualizar</button>
  </form>
  <p><a href="index.php">Voltar</a></p>
</body>
</html>
