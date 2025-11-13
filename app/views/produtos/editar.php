<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>
<header>
    <h1> Editar Produto</h1>
</header>

<div class="container">
    <form method="post">
        <label>Nome:</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>

        <label>Preço:</label>
        <input type="number" step="0.01" name="preco" value="<?= $produto['preco'] ?>" required>

        <label>Categoria:</label>
        <input type="text" name="categoria" value="<?= htmlspecialchars($produto['categoria']) ?>" required>

        <button type="submit">Atualizar</button>
        <a href="index.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>
</body>
</html>
