<?php
session_start();

if (!isset($_SESSION['usuario_id'])){
    header("Location: ../login.php?msg=nao_logado");
    exit;
}

include("conexao.php");

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$senha_nova = test_input($_POST['senha_nova']);
$senha_confirmada = test_input($_POST['senha_confirmada']);
$usuario_id = $_SESSION['usuario_id'];
$usuario_senha = $_SESSION['usuario_senha'];



if (empty($senha_nova) || empty($senha_confirmada)) {
    header("Location: ../alterar_senha.php?msg=campos_vazios");
    exit;
}

if (md5($senha_nova) === $usuario_senha || md5($senha_confirmada) === $usuario_senha){
    header("Location: ../alterar_senha.php?msg=senha_existente");
    exit;
}

if ($senha_nova !== $senha_confirmada) {
    header("Location: ../alterar_senha.php?msg=senhas_diferentes");
    exit;
}

$senha_md5 = md5($senha_nova);

// Atualiza a senha no banco
$sql = "UPDATE usuarios SET senha = '$senha_md5' WHERE id = '$usuario_id'";

if ($conn->query($sql) === TRUE) {
    header("Location: ../carousel.php?msg=sucesso");
    $_SESSION['usuario_senha'] = $senha_md5;
    exit;

} else {
    header("Location: ../alterar_senha.php?msg=erro_bd");
    exit;
}

$conn->close();

?>