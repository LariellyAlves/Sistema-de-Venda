<?php
include("../public_html/php_backend/conexao.php");

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $descricao = test_input($_POST["descricao"]);
    $valor = test_input($_POST["valor"]);
    
    if ($id == 0 || empty($descricao) || empty($valor)) {
        header("Location: gerenciar_produtos.php");
        exit;
    }
    
    // Converter vÃ­rgula em ponto
    $valor = str_replace(',', '.', $valor);
    
    if (!is_numeric($valor) || $valor <= 0) {
        header("Location: editar_prod_labios.php?id=$id&msg=erro");
        exit;
    }
    
    // Verificar se uma nova imagem foi enviada
    $atualizar_imagem = false;
    $imagem_base64 = null;
    $nome_imagem = null;
    $tipo_imagem = null;
    
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == UPLOAD_ERR_OK) {
        
        $arquivo = $_FILES['imagem'];
        $nome_imagem = $conn->real_escape_string($arquivo['name']);
        $tipo_imagem = $arquivo['type'];
        $tamanho = $arquivo['size'];
        $tmp_name = $arquivo['tmp_name'];
        
        $tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($tipo_imagem, $tipos_permitidos)) {
            header("Location: editar_prod_labios.php?id=$id&msg=erro");
            exit;
        }
        
        if ($tamanho > 5 * 1024 * 1024) {
            header("Location: editar_prod_labios.php?id=$id&msg=erro");
            exit;
        }
        
        $info_imagem = getimagesize($tmp_name);
        if ($info_imagem === false) {
            header("Location: editar_prod_labios.php?id=$id&msg=erro");
            exit;
        }
        
        $imagem_conteudo = file_get_contents($tmp_name);
        if ($imagem_conteudo === false) {
            header("Location: editar_prod_labios.php?id=$id&msg=erro");
            exit;
        }
        
        $imagem_base64 = base64_encode($imagem_conteudo);
        $atualizar_imagem = true;
    }
    
    // Escapar dados
    $descricao = $conn->real_escape_string($descricao);
    $valor = $conn->real_escape_string($valor);
    
    // Montar SQL
    if ($atualizar_imagem) {
        $imagem_base64 = $conn->real_escape_string($imagem_base64);
        $tipo_imagem = $conn->real_escape_string($tipo_imagem);
        
        $sql = "UPDATE produtos_labios 
                SET descricao = '$descricao', 
                    valor = '$valor', 
                    imagem = '$imagem_base64', 
                    nome_imagem = '$nome_imagem', 
                    tipo_imagem = '$tipo_imagem' 
                WHERE id = $id";
    } else {
        $sql = "UPDATE produtos_labios 
                SET descricao = '$descricao', 
                    valor = '$valor' 
                WHERE id = $id";
    }
    
    if ($conn->query($sql) === TRUE) {
        header("Location: editar_prod_labios.php?id=$id&msg=sucesso");
        exit;
    } else {
        header("Location: editar_prod_labios.php?id=$id&msg=erro");
        exit;
    }
    
    $conn->close();
    
} else {
    header("Location: gerenciar_produtos.php");
    exit;
}
?>