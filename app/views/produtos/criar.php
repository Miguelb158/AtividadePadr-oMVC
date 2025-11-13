<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Novo Produto</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
    <h1>Adicionar Produto</h1>
</header>

<div class="container">
    <form method="post">
        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>Preço:</label>
        <input type="number" step="0.01" name="preco" required>

        <label>Categoria:</label>
        <input type="text" name="categoria" required>

        <button type="submit">Salvar</button>
        <a href="index.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>
</body>
</html>
