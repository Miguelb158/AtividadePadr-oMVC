<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Lista de Produtos</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <header>
        <h1> Gerenciador de Produtos</h1>
    </header>

    <div class="container">
        <a href="index.php?acao=criar" class="btn">+ Novo Produto</a>
        <table>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>Categoria</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($produtos as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['nome']) ?></td>
                    <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                    <td><?= htmlspecialchars($p['categoria']) ?></td>
                    <td>
                        <a href="index.php?acao=editar&id=<?= $p['id'] ?>" class="btn btn-secondary">Editar</a>
                        <a href="index.php?acao=excluir&id=<?= $p['id'] ?>" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>4

    <script src="assets/js/alertas.js"></script>

    <?php if (isset($_GET['msg'])): ?>
        <script>
            mostrarAlerta("sucesso", "<?= $_GET['msg'] ?>");
        </script>
    <?php endif; ?>

</body>

</html>