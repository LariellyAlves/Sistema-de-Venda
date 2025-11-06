<?php
include("../public_html/php_backend/conexao.php");

// Buscar todos os produtos do banco
$sql = "SELECT id, descricao, valor, imagem, nome_imagem, tipo_imagem FROM produtos_labios ORDER BY id";
$result = $conn->query($sql);
?>
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.88.1">
    <title>Produtos para Lábios</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.1/examples/product/">

    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <style>
        .bd-placeholder-img {
            font-size: 1.125rem;
            text-anchor: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
        }

        @media (min-width: 768px) {
            .bd-placeholder-img-lg {
                font-size: 3.5rem;
            }
        }

        .produto-imagem {
            width: 100%;
            max-width: 550px;
            height: 620px;
            object-fit: cover;
            border-radius: 20px 20px 0 0;
        }

        .btn-black {
            background-color: #b8b8b8ff;
            border-color: #b8b8b8ff;
            color: white;
            padding: 12px 30px;
            font-size: 1.1rem;
        }

        .btn-black:hover {
            background-color: #6d6c6dff;
            border-color: #6d6c6dff;
            color: white;
        }

        .btn-black:focus,
        .btn-black:active {
            background-color: #555455ff;
            border-color: #555455ff;
            color: white;
            box-shadow: 0 0 0 0.25rem rgba(155, 89, 182, 0.5);
        }
    </style>

    <!-- Custom styles for this template -->
    <link href="css/product.css" rel="stylesheet">
</head>

<body>

    <header class="site-header sticky-top py-2 bg-light border-bottom">
        <nav class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
            <a class="py-2" href="#" aria-label="Product">
                <img src="imagens/logo.svg" alt="Logo" class="d-block mx-auto" width="120" height="100">
            </a>

            <div class="d-flex gap-3">
                <a class="py-2 text-dark text-decoration-none d-none d-md-inline-block" href="carousel.php">Home</a>
            </div>
        </nav>
    </header>

    <main>
        <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center" style="background-color: #b8b8b8ff; color: white;">
            <div class="col-md-5 p-lg-5 mx-auto my-5">
                <h1 class="display-4 fw-normal">Produtos Labiais</h1>
                <p class="lead fw-normal">Escolha os que lhe agradar e adicione ao carrinho.</p>
                <a class="btn btn-outline-light" href="check-out.html">Finalizar</a>
            </div>
        </div>


        <?php if ($result && $result->num_rows > 0): ?>
            <?php
            $contador = 0;
            while ($produto = $result->fetch_assoc()):
                // Alternar entre bg-dark e bg-light
                $bgClass = ($contador % 2 == 0) ? 'bg-dark text-white' : 'bg-light';
                $bgClassInverso = ($contador % 2 == 0) ? 'bg-light' : 'bg-dark';

                // Formatar valor
                $valor_formatado = 'R$ ' . number_format($produto['valor'], 2, ',', '.');

                // Gerar data URI da imagem
                if (!empty($produto['imagem']) && !empty($produto['tipo_imagem'])) {
                    $imagem_src = "data:" . $produto['tipo_imagem'] . ";base64," . $produto['imagem'];
                } else {
                    $imagem_src = "imagens/sem-imagem.jpg"; // Imagem padrão caso não tenha
                }

                // A cada 2 produtos, abrir uma nova div de linha
                if ($contador % 2 == 0):
            ?>
                    <div class="d-md-flex flex-md-equal w-100 my-md-3 ps-md-3">
                    <?php endif; ?>

                    <div class="<?php echo $bgClass; ?> me-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center overflow-hidden">
                        <div class="my-3 py-3">
                            <h2 class="display-5"><?php echo htmlspecialchars($produto['descricao']); ?></h2>
                            <p class="lead"><?php echo $valor_formatado; ?></p>
                            <a class="btn btn-outline-secondary" href="adicionar-carrinho.php?id=<?php echo $produto['id']; ?>">Adicionar</a>
                        </div>
                        <img src="<?php echo $imagem_src; ?>"
                            class="<?php echo $bgClassInverso; ?> shadow-sm mx-auto produto-imagem"
                            alt="<?php echo htmlspecialchars($produto['descricao']); ?>">
                    </div>

                    <?php
                    $contador++;
                    // A cada 2 produtos, fechar a div de linha
                    if ($contador % 2 == 0 || $contador == $result->num_rows):
                    ?>
                    </div>
            <?php
                    endif;
                endwhile;
            ?>
        <?php else: ?>
            <div class="container text-center my-5 py-5">
                <h3>Nenhum produto cadastrado</h3>
                <p class="text-muted">Adicione produtos para começar a vender!</p>
                <a href="cad_prod_labios.php" class="btn btn-black mt-3">Cadastrar Primeiro Produto</a>
            </div>
        <?php endif; ?>

    </main>

    <footer class="container py-5">
        <div class="row">
            <div class="col-12 col-md">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="d-block mb-2" role="img" viewBox="0 0 24 24">
                    <title>Product</title>
                    <circle cx="12" cy="12" r="10" />
                    <path d="M14.31 8l5.74 9.94M9.69 8h11.48M7.38 12l5.74-9.94M9.69 16L3.95 6.06M14.31 16H2.83m13.79-4l-5.74 9.94" />
                </svg>
                <small class="d-block mb-3 text-muted">&copy; 2025</small>
                <small class="d-block mb-3 text-muted">by Larielly Alves</small>
            </div>
        </div>
    </footer>

    <script src="js/bootstrap.bundle.min.js"></script>

</body>

</html>
<?php
$conn->close();
?>