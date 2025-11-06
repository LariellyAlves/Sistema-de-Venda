<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.88.1">
    <title>Cadastro de Produto</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.1/examples/modals/">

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

        #preview-imagem {
            max-width: 100%;
            max-height: 300px;
            margin: 15px auto 30px auto;
            border-radius: 10px;
            display: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .preview-container {
            text-align: center;
            margin-top: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>

    <link href="css/modals.css" rel="stylesheet">
</head>

<body>

    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
        <symbol id="bootstrap" viewBox="0 0 118 94">
            <title>Bootstrap</title>
            <path fill-rule="evenodd" clip-rule="evenodd" d="M24.509 0c-6.733 0-11.715 5.893-11.492 12.284.214 6.14-.064 14.092-2.066 20.577C8.943 39.365 5.547 43.485 0 44.014v5.972c5.547.529 8.943 4.649 10.951 11.153 2.002 6.485 2.28 14.437 2.066 20.577C12.794 88.106 17.776 94 24.51 94H93.5c6.733 0 11.714-5.893 11.491-12.284-.214-6.14.064-14.092 2.066-20.577 2.009-6.504 5.396-10.624 10.943-11.153v-5.972c-5.547-.529-8.934-4.649-10.943-11.153-2.002-6.484-2.28-14.437-2.066-20.577C105.214 5.894 100.233 0 93.5 0H24.508zM80 57.863C80 66.663 73.436 72 62.543 72H44a2 2 0 01-2-2V24a2 2 0 012-2h18.437c9.083 0 15.044 4.92 15.044 12.474 0 5.302-4.01 10.049-9.119 10.88v.277C75.317 46.394 80 51.21 80 57.863zM60.521 28.34H49.948v14.934h8.905c6.884 0 10.68-2.772 10.68-7.727 0-4.643-3.264-7.207-9.012-7.207zM49.948 49.2v16.458H60.91c7.167 0 10.964-2.876 10.964-8.281 0-5.406-3.903-8.178-11.425-8.178H49.948z"></path>
        </symbol>
    </svg>

    <div class="modal modal-signin position-static d-block" tabindex="-1" role="dialog" id="modalSignin">
        <div class="modal-dialog" role="document">
            <div class="modal-content rounded-5 shadow">
                <div class="modal-header p-5 pb-4 border-bottom-0">
                    <h2 class="fw-bold mb-0">Cadastrar Produtos Labiais</h2>
                </div>

                <div class="modal-body p-5 pt-0">

                    <?php
                    if (isset($_GET['msg'])) {
                        if ($_GET['msg'] == 'sucesso') {
                            echo "<div class='alert alert-success'>Produto cadastrado com sucesso!</div>";
                        } elseif ($_GET['msg'] == 'erro_campos') {
                            echo "<div class='alert alert-danger'>Preencha todos os campos obrigatórios.</div>";
                        } elseif ($_GET['msg'] == 'erro_imagem') {
                            echo "<div class='alert alert-danger'>Erro ao processar a imagem. Apenas JPG, JPEG e PNG são permitidos.</div>";
                        } elseif ($_GET['msg'] == 'erro_cadastro') {
                            echo "<div class='alert alert-danger'>Erro ao cadastrar produto. Tente novamente.</div>";
                        } elseif ($_GET['msg'] == 'erro_valor') {
                            echo "<div class='alert alert-danger'>Digite um valor válido para o produto.</div>";
                        }
                    }
                    ?>

                    <form action="../public_html/php_backend/salvar_prod_labios.php" method="post" enctype="multipart/form-data" id="form-produto">
                        
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control rounded-4" name="descricao" id="descricao" placeholder="Descrição do produto" required>
                            <label for="descricao">Descrição do Produto</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="number" class="form-control rounded-4" name="valor" id="valor" placeholder="Valor" step="0.01" min="0" required>
                            <label for="valor">Valor (R$)</label>
                        </div>

                        <div class="mb-3">
                            <label for="imagem" class="form-label">Imagem do Produto</label>
                            <input type="file" class="form-control rounded-4" name="imagem" id="imagem" accept="image/jpeg,image/jpg,image/png" required>
                            <small class="text-muted">Formatos aceitos: JPG, JPEG, PNG</small>
                        </div>

                        <div class="preview-container">
                            <img id="preview-imagem" alt="Preview da imagem">
                        </div>

                        <button type="submit" class="w-100 mb-2 btn btn-lg rounded-4 btn-primary">Cadastrar Produto</button>
                        
                        <hr class="my-4">
                        
                        <a href="produtos.php" class="w-100 btn btn-lg rounded-4 btn-outline-secondary">Ver Produtos</a>

                        <hr class="my-4">

                        <a href="carousel.php" class="w-100 btn btn-lg rounded-4 btn-outline-secondary">Voltar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Preview da imagem antes de enviar
        document.getElementById('imagem').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('preview-imagem');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>

</body>

</html>