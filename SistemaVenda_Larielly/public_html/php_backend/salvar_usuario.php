<?php
include("conexao.php");


function test_input($data) {
  $data = trim($data);           
  $data = stripslashes($data);    
  $data = htmlspecialchars($data); 
  return $data;
}


$email = test_input($_POST["email"]);
$senha = test_input($_POST["senha"]);


if (empty($email) || empty($senha)) {
    header("Location: ../cadastro.php?msg=erro_campos");
    exit;
}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../cadastro.php?msg=erro_email_invalido");
    exit;
}


$senha_md5 = md5($senha);


$sql_verifica = "SELECT * FROM usuarios WHERE email = '$email'";
$result = $conn->query($sql_verifica);

if ($result->num_rows > 0) {
    header("Location: ../cadastro.php?msg=email_existente");
    exit;
}



$sql = "INSERT INTO usuarios (email, senha) VALUES ('$email', '$senha_md5')";
if ($conn->query($sql) === TRUE) {

    header("Location: ../login.php?msg=sucesso");
    exit;
} else {
    header("Location: ../cadastro.php?msg=erro_cadastro");
    exit;
}


$conn->close();
?>
