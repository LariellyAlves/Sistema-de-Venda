<?php
include("../public_html/php_backend/conexao.php");

// Buscar todos os produtos
$sql = "SELECT id, descricao, valor, imagem, nome_imagem, tipo_imagem FROM produtos_labios ORDER BY id";
$result = $conn->query($sql);
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gerenciar Produtos</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #b8b8b8ff 0%, #555455ff 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
        }
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .produto-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        .btn-black {
            background-color: #b8b8b8ff;
            border-color: #b8b8b8ff;
            color: white;
        }
        .btn-black:hover {
            background-color: #6d6c6dff;
            border-color: #6d6c6dff;
            color: white;
        }
        .alert {
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gerenciar Produtos</h1>
        
        <?php
        if (isset($_GET['msg'])) {
            if ($_GET['msg'] == 'excluido') {
                echo "<div class='alert alert-success'>Produto excluído com sucesso!</div>";
            } elseif ($_GET['msg'] == 'erro_excluir') {
                echo "<div class='alert alert-danger'>Erro ao excluir produto.</div>";
            }
        }
        ?>

        <div class="table-container">
            <div class="d-flex justify-content-between mb-3">
                <a href="carousel.php" class="btn btn-black">
                    <i class="bi bi-arrow-left me-2"></i>Home
                </a>
                <a href="cad_prod_labios.php" class="btn btn-black">
                    <i class="bi bi-plus-circle me-2"></i>Novo Produto
                </a>
                <a href="labios.php" class="btn btn-secondary">
                    <i class="bi bi-eye me-2"></i>Ver Vitrine
                </a>
            </div>

            <?php if ($result && $result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Imagem</th>
                            <th>Descrição</th>
                            <th>Valor</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($produto = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $produto['id']; ?></td>
                            <td>
                                <?php if (!empty($produto['imagem']) && !empty($produto['tipo_imagem'])): ?>
                                    <img src="data:<?php echo $produto['tipo_imagem']; ?>;base64,<?php echo $produto['imagem']; ?>" 
                                         class="produto-img" 
                                         alt="<?php echo htmlspecialchars($produto['descricao']); ?>">
                                <?php else: ?>
                                    <div class="produto-img bg-secondary d-flex align-items-center justify-content-center text-white">
                                        Sem imagem
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($produto['descricao']); ?></td>
                            <td>R$ <?php echo number_format($produto['valor'], 2, ',', '.'); ?></td>
                            <td>
                                <a href="editar_prod_labios.php?id=<?php echo $produto['id']; ?>" 
                                   class="btn btn-sm btn-primary" 
                                   title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="excluir_prod_labios.php?id=<?php echo $produto['id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Tem certeza que deseja excluir este produto?')"
                                   title="Excluir">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                <h3 class="mt-3">Nenhum produto cadastrado</h3>
                <p class="text-muted">Adicione seu primeiro produto para começar.</p>
                <a href="cad_prod_labios.php" class="btn btn-black mt-3">
                    <i class="bi bi-plus-circle me-2"></i>Cadastrar Produto
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
$conn->close();
?>