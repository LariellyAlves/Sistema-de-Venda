<?php
include("../public_html/php_backend/conexao.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id == 0) {
    header("Location: gerenciar_prod_labios.php");
    exit;
}

$sql = "DELETE FROM produtos_labios WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: gerenciar_prod_labios.php?msg=excluido");
    exit;
} else {
    header("Location: gerenciar_prod_labios.php?msg=erro_excluir");
    exit;
}

$conn->close();
?>