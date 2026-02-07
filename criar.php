<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Criar Usuário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Novo Usuário</h2>

    <form action="salvar.php" method="POST">
        Nome:
        <input type="text" name="nome" required>

        Email:
        <input type="email" name="email" required>

        <button type="submit" class="btn btn-primary">Salvar</button>
    </form>

    <a href="index.php" class="voltar">Voltar</a>
</div>

</body>
</html>
