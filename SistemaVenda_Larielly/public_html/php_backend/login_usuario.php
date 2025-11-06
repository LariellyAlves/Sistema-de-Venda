<?php
session_start();
include("conexao.php");

function test_input($data) {
  $data = trim($data);           
  $data = stripslashes($data);    
  $data = htmlspecialchars($data); 
  return $data;
}

$email = test_input($_POST['email']);
$senha = test_input($_POST['senha']);

if (empty($email) || empty($senha)) {
    header("Location: login.php?msg=erro_login");
    exit;
}

$senha_md5 = md5($senha);

$sql = "SELECT * FROM usuarios WHERE email = '$email' AND senha = '$senha_md5'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
    
    //guarda na sessào os dados
    
    $usuario = $result->fetch_assoc();
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_email'] = $usuario['email'];
    $_SESSION['usuario_senha'] = $usuario['senha'];
    header("Location: ../carousel.php");
    exit;
} else {
    
    header("Location: ../login.php?msg=erro_login");
    exit;
}

$conn->close();
?>
