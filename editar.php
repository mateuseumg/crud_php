<?php
include 'conexao.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM usuarios WHERE id = $id");
$usuario = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Editar Usuário</h2>

    <form action="atualizar.php" method="POST">
        <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

        Nome:
        <input type="text" name="nome" value="<?= $usuario['nome'] ?>" required>

        Email:
        <input type="email" name="email" value="<?= $usuario['email'] ?>" required>

        <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>

    <a href="index.php" class="voltar">Voltar</a>
</div>

</body>
</html>
