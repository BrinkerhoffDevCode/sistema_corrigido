<?php
include 'conexao.php';

session_start();

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['register'])) {
    $nome = trim($_POST['nome'] ?? "");
    $cpf = trim($_POST['cpf'] ?? "");

    if ($nome === '' || $cpf === '') {
        echo '<p style="color:red">Preencha todos os campos.</p>';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO clientes (nome, cpf) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, 'ss', $nome, $cpf);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cadastro</title>
</head>
<body>
  <h1>Cadastrar Cliente</h1>
  <form method="post">
    <label>Nome:<br><input type="text" name="nome" value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome'], ENT_QUOTES, 'UTF-8') : ''; ?>"></label><br><br>
    <label>CPF:<br><input type="text" name="cpf" value="<?php echo isset($_POST['cpf']) ? htmlspecialchars($_POST['cpf'], ENT_QUOTES, 'UTF-8') : ''; ?>"></label><br><br>
    <button type="submit" name="register">Salvar</button>
  </form>

  <p><a href="index.php">Voltar</a></p>
</body>
</html>
