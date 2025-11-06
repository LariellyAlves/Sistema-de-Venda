<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <title>Lary Beauty Cosmetics</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.1/examples/carousel/">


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

        /* Posição do toast */
        .toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
        }
    </style>


    <!-- Custom styles for this template -->
    <link href="../public_html/css/carousel.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</head>

<body>

    <header>
        <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
            <div class="container-fluid">
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <ul class="navbar-nav me-auto mb-2 mb-md-0">
                        <li class="nav-item">
                            <a class="navbar-brand active" aria-current="page" href="index.html">Sair</a>
                        </li>
                    </ul>
                    <div class="d-flex align-items-center">
                        <!-- Dropdown do Perfil -->
                        <div class="dropdown">
                            <button class="btn btn-perfil rounded-circle dropdown-toggle" type="button" id="dropdownPerfil" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownPerfil">
                                <li><a class="dropdown-item" href="relatorio.php"><i class="bi bi-file-earmark-bar-graph me-2"></i>Relatórios</a></li>
                                <li><a class="dropdown-item" href="gerenciar_prod_labios.php"><i class="bi bi-gear-fill me-2"></i>Gerenciar Produtos Lábios</a></li>
                                <li><a class="dropdown-item" href="alterar_senha.php"><i class="bi bi-key me-2"></i>Alterar Senha</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>

        <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="imagens/mulherescarrossel.jpg" class="d-block w-100" alt="Mulheres Negras Skincare">
                    <div class="container">
                        <div class="carousel-caption text-start">
                            <h1>Essência</h1>
                            <p>O minimalismo encontra a máxima performance</p>
                            <!--<p><a class="btn btn-lg btn-primary" href="#">Comprar</a></p>-->
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="imagens/diversidadecarrossel.jpg" class="d-block w-100" alt="Mulheres Diversas Skincare">
                    <div class="container">
                        <div class="carousel-caption">
                            <h1>Skincare</h1>
                            <p>Natural, diversa e radiante — como toda pele deve ser</p>
                            <!--<p><a class="btn btn-lg btn-primary" href="#">Learn more</a></p>-->
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="imagens/idosascarrossel.jpg" class="d-block w-100" alt="Idosas Skincare">
                    <div class="container">
                        <div class="carousel-caption text-end">
                            <h1>Autocuidado</h1>
                            <p>Autocuidado não tem idade — tem essência.</p>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>


        <!-- Marketing messaging and featurettes
            ================================================== -->
        <!-- Wrap the rest of the page in another container to center all the content. -->

        <div class="container marketing">

            <!-- Three columns of text below the carousel -->
            <div class="row">
                <div class="col-lg-4">
                    <img src="imagens/produtosprosto.jpeg" class="bd-placeholder-img rounded-circle" width="140" height="140" alt="Produtos para Rosto">
                    <h2>Rosto</h2>
                    <p>Produtos de skincare para cuidar, hidratar e revitalizar sua pele.</p>
                    <p><a class="btn btn-secondary" href="rosto.html">Veja mais&raquo;</a></p>
                </div>
                <div class="col-lg-4">
                    <img src="imagens/kits.jpeg" class="bd-placeholder-img rounded-circle" width="140" height="140" alt="Kit Skincare">
                    <h2>Kits</h2>
                    <p>Seu kit de skincare completo e com tudo o que precisa para uma pele saudável e radiante.</p>
                    <p><a class="btn btn-secondary" href="kits.html">Veja mais &raquo;</a></p>
                </div><!-- /.col-lg-4 -->
                <div class="col-lg-4">
                    <img src="imagens/glosslabial.jpg" class="bd-placeholder-img rounded-circle" width="140" height="140" alt="Produtos para os lábios">
                    <h2>Lábios</h2>
                    <p>Cuide dos seus lábios com hidratação, proteção e maciez, mantendo-os sempre saudáveis e radiantes.</p>
                    <p><a class="btn btn-secondary" href="labios.php">Veja mais &raquo;</a></p>
                </div>
            </div>

            <hr class="featurette-divider">

        </div><!-- /.container -->


        <!-- FOOTER -->
        <footer class="container">
            <p class="float-end"><a href="#">Back to top</a></p>
            <p>&copy; 2025 Company, Inc. &middot; <a href="#">Privacy</a> &middot; <a href="#">Terms</a></p>
        </footer>
    </main>

    <!-- Toast de notificação -->
    <div class="toast-container">
        <div id="toastNotificacao" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <span id="toastMensagem">Senha alterada com sucesso!</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>

    <!-- Script para exibir o toast -->
    <script>
        // Verifica se há mensagem de sucesso na URL
        const urlParams = new URLSearchParams(window.location.search);
        const msg = urlParams.get('msg');
        
        if (msg === 'sucesso') {
            const toastElement = document.getElementById('toastNotificacao');
            const toast = new bootstrap.Toast(toastElement, {
                delay: 5000  // 5 segundos
            });
            toast.show();
            
            // Remove o parâmetro da URL sem recarregar a página
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>

</body>

</html>
