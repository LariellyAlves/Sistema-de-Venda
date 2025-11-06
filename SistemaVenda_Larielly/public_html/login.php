<?php session_start(); ?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/signin.css" rel="stylesheet">
</head>
<body class="text-center">

<main class="form-signin">
    <?php
    if (isset($_GET['msg'])) {
        if ($_GET['msg'] == 'sucesso') {
            echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    Cadastro realizado com sucesso! Faça login agora.
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                  </div>";
        } elseif ($_GET['msg'] == 'erro_login') {
            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    E-mail ou senha incorretos.
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                  </div>";
        }
    }
    ?>

    <form action="../public_html/php_backend/login_usuario.php" method="post">
        <img class="mb-4" src="imagens/logo.png" alt="" width="250" height="200">
        <h1 class="h3 mb-3 fw-normal">Login</h1>

        <div class="form-floating">
            <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com" required>
            <label for="floatingInput">Endereço de e-mail</label>
        </div>
        <div class="form-floating">
            <input type="password" name="senha" class="form-control" id="floatingPassword" placeholder="Password" required>
            <label for="floatingPassword">Senha</label>
        </div>

        <button class="w-100 btn btn-lg btn-primary mt-3" type="submit">Acessar</button>

        <p class="mt-3"><a href="cadastro.php">Ainda não sou cadastrado</a></p>
        <p><a href="index.html">Voltar</a></p>
        <p class="mt-5 mb-3 text-muted">&copy; 2025</p>
    </form>
</main>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
