<?php
$connDb = new mysqli("127.0.0.1:3306","root","","bdKluxo");

if ($connDb->connect_error) {
    die("Falha na conexão: " . $connDb->connect_error);
}

$connDb->set_charset("utf8mb4");

$sql = "SELECT codigo, categoria, nome, preco, estoque, acabamento, descricao FROM produtos ORDER BY nome ASC";
$resultado = $connDb->query($sql);
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos - Kluxo Semijoias</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Kluxo Semijoias</h1>
        <nav>
            <a href="home.html">Home</a>
            <a>Produtos</a>
            <a href="cadastro.html">Cadastro de Produtos</a>
        </nav>
    </header>

    <main class="container">
        <div class="topo-lista">
            <h2>Catálogo de Semijoias</h2>
            <a href="cadastro.html" class="btn">+ Novo Produto</a>
        </div>

        <?php if (isset($_GET['sucesso'])): ?>
            <div class="alerta-sucesso">
                Semijoia cadastrada com sucesso!
            </div>
        <?php endif; ?>


        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nome</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Estoque</th>
                    <th>Acabamento</th>
                    <th>Descrição</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado && $resultado->num_rows > 0): ?>
                    <?php while ($produto = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($produto['codigo'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($produto['categoria'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?></td>
                        <td><?= (int) $produto['estoque'] ?></td>
                        <td><?= htmlspecialchars($produto['acabamento'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($produto['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                    <td colspan="7">Nenhum produto cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <form action="processo.php" method="POST" style="margin-top: 25px;">
            <div class="botoes-form">
                <button type="submit" name="testCon" class="btn-secundario">Testar conexão com Banco de dados</button>
            </div>
        </form>
    </main>

    <footer>
        <p>Kluxo Semijoias 2026 - Sistema de Gerenciamento</p>
    </footer>
</body>
</html>
<?php
$connDb->close();
?>
