<?php
include("../public_html/php_backend/conexao.php");

// Pegar ID do produto
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id == 0) {
    header("Location: gerenciar_prod_labios.php");
    exit;
}

// Buscar produto
$sql = "SELECT id, descricao, valor, imagem, nome_imagem, tipo_imagem FROM produtos_labios WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    header("Location: gerenciar_prod_labios.php");
    exit;
}

$produto = $result->fetch_assoc();
?>
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Produto</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #b8b8b8ff 0%, #555455ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .form-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
        }

        h2 {
            color: #333;
            margin-bottom: 30px;
        }

        .preview-container {
            text-align: center;
            margin: 20px 0;
        }

        #preview-imagem,
        #imagem-atual {
            max-width: 100%;
            max-height: 300px;
            margin: 15px auto 30px auto;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        #preview-imagem {
            display: none;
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
    </style>
</head>

<body>
    <div class="form-container">
        <h2 class="text-center">Editar Produto</h2>

        <?php
        if (isset($_GET['msg'])) {
            if ($_GET['msg'] == 'sucesso') {
                echo "<div class='alert alert-success'>Produto atualizado com sucesso!</div>";
            } elseif ($_GET['msg'] == 'erro') {
                echo "<div class='alert alert-danger'>Erro ao atualizar produto.</div>";
            }
        }
        ?>

        <form action="atualizar_prod_labios.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <input type="text" class="form-control" name="descricao" id="descricao"
                    value="<?php echo htmlspecialchars($produto['descricao']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="valor" class="form-label">Valor (R$)</label>
                <input type="number" class="form-control" name="valor" id="valor"
                    value="<?php echo $produto['valor']; ?>" step="0.01" min="0" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Imagem Atual</label>
                <div class="preview-container">
                    <?php if (!empty($produto['imagem']) && !empty($produto['tipo_imagem'])): ?>
                        <img id="imagem-atual"
                            src="data:<?php echo $produto['tipo_imagem']; ?>;base64,<?php echo $produto['imagem']; ?>"
                            alt="Imagem atual">
                    <?php else: ?>
                        <p class="text-muted">Sem imagem</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-3">
                <label for="imagem" class="form-label">Nova Imagem (opcional)</label>
                <input type="file" class="form-control" name="imagem" id="imagem"
                    accept="image/jpeg,image/jpg,image/png">
                <small class="text-muted">Deixe em branco para manter a imagem atual</small>
            </div>

            <div class="preview-container">
                <img id="preview-imagem" alt="Preview da nova imagem">
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-black btn-lg">
                    Salvar Alterações
                </button>
                <a href="gerenciar_prod_labios.php" class="btn btn-secondary btn-lg">
                    Cancelar
                </a>

                <hr class="my-4">

                <a href="carousel.php" class="btn btn-secondary btn-lg">
                    Home
                </a>
            </div>
        </form>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('imagem').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('preview-imagem');
                    const imagemAtual = document.getElementById('imagem-atual');

                    preview.src = e.target.result;
                    preview.style.display = 'block';

                    if (imagemAtual) {
                        imagemAtual.style.display = 'none';
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>

</html>
<?php
$conn->close();
?>