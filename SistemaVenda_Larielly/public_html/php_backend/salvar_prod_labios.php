<?php
include("conexao.php");

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Verificar se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Receber e validar dados do formulário
    $descricao = test_input($_POST["descricao"]);
    $valor = test_input($_POST["valor"]);
    
    // Validar campos obrigatórios
    if (empty($descricao) || empty($valor)) {
        header("Location: ../cad_prod_labios.php?msg=erro_campos");
        exit;
    }
    
    // Converter vírgula em ponto para decimal
    $valor = str_replace(',', '.', $valor);
    
    // Validar valor numérico
    if (!is_numeric($valor) || $valor <= 0) {
        header("Location: ../cad_prod_labios.php?msg=erro_valor");
        exit;
    }
    
    // Processar upload da imagem
    $imagem_base64 = null;
    $nome_imagem = null;
    $tipo_imagem = null;
    
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == UPLOAD_ERR_OK) {
        
        $arquivo = $_FILES['imagem'];
        $nome_imagem = $conn->real_escape_string($arquivo['name']);
        $tipo_imagem = $arquivo['type'];
        $tamanho = $arquivo['size'];
        $tmp_name = $arquivo['tmp_name'];
        
        // Validar tipo de imagem
        $tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($tipo_imagem, $tipos_permitidos)) {
            header("Location: ../cad_prod_labios.php?msg=erro_imagem");
            exit;
        }
        
        // Validar tamanho (máximo 5MB)
        if ($tamanho > 5 * 1024 * 1024) {
            header("Location: ../cad_prod_labios.php?msg=erro_imagem");
            exit;
        }
        
        // Validar se é realmente uma imagem
        $info_imagem = getimagesize($tmp_name);
        if ($info_imagem === false) {
            header("Location: ../cad_prod_labios.php?msg=erro_imagem");
            exit;
        }
        
        // Converter imagem para Base64
        $imagem_conteudo = file_get_contents($tmp_name);
        if ($imagem_conteudo === false) {
            header("Location: ../cad_prod_labios.php?msg=erro_imagem");
            exit;
        }
        
        $imagem_base64 = base64_encode($imagem_conteudo);
        
    } else {
        header("Location: ../cad_prod_labios.php?msg=erro_imagem");
        exit;
    }
    
    // Inserir produto no banco de dados
    $sql = "INSERT INTO produtos_labios (descricao, valor, imagem, nome_imagem, tipo_imagem) 
            VALUES ('$descricao', '$valor', '$imagem_base64', '$nome_imagem', '$tipo_imagem')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: ../cad_prod_labios.php?msg=sucesso");
        exit;
    } else {
        
        header("Location: ../cad_prod_labios.php?msg=erro_cadastro");
        exit;
    }
    
    $conn->close();
    
} else {
    header("Location: ../cad_prod_labios.php");
    exit;
}
?>