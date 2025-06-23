<?php
session_start();

// Verificar se o usuário está autenticado
require('../verificar-autenticacao.php');

if ($_POST) {
    // Conectar com banco de dados
    require("../conn.php");

    // Receber os dados do formulário
    $id_produto = isset($_POST["id_produto"]) ? $_POST["id_produto"] : null;
    $produto = trim($_POST["produto"]);
    $quantidade = intval($_POST["quantidade"]);
    $descricao = trim($_POST["descricao"]);
    $marca = trim($_POST["marca"]);
    $preco = floatval($_POST["preco"]);
    $novo_nome = null;

    // Verificar se uma imagem foi enviada
    if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] !== 4) {
        if (!is_dir("./imagens")) {
            mkdir("./imagens", 0755, true);
        }

        $extensao = pathinfo($_FILES["imagem"]["name"], PATHINFO_EXTENSION);
        $novo_nome = sha1(uniqid() . time() . $_FILES["imagem"]["name"]) . "." . $extensao;

        move_uploaded_file($_FILES["imagem"]["tmp_name"], "./imagens/" . $novo_nome);
    }

    // Verificar se é edição ou inserção
    if (is_numeric($id_produto)) {
        $sql = "
        UPDATE produtos SET 
        produto = :produto,
        quantidade = :quantidade,
        descricao = :descricao,
        marca = :marca,
        preco = :preco " .
        ($novo_nome ? ", imagem = :imagem " : "") .
        "WHERE id_produto = :id_produto";
    } else {
        $sql = "
        INSERT INTO produtos (produto, quantidade, descricao, marca, preco, imagem) 
        VALUES (:produto, :quantidade, :descricao, :marca, :preco, :imagem)";
    }

    // Preparar a consulta
    $stmt = $conn->prepare($sql);

    if (is_numeric($id_produto)) {
        $stmt->bindParam(":id_produto", $id_produto, PDO::PARAM_INT);
        if ($novo_nome != null) {
            $stmt->bindParam(":imagem", $novo_nome);
        }
    } else {
        $stmt->bindParam(":imagem", $novo_nome);
    }

    // Associar os demais parâmetros
    $stmt->bindParam(":produto", $produto);
    $stmt->bindParam(":quantidade", $quantidade);
    $stmt->bindParam(":descricao", $descricao);
    $stmt->bindParam(":marca", $marca);
    $stmt->bindParam(":preco", $preco);

    // Executar a consulta
    if ($stmt->execute()) {
        $_SESSION['tipo_alerta'] = 'success';
        $_SESSION['mensagem_alerta'] = 'Produto salvo com sucesso!';
    } else {
        $_SESSION['tipo_alerta'] = 'danger';
        $_SESSION['mensagem_alerta'] = 'Erro ao salvar o produto. Tente novamente.';
    }

    header("Location: /produtos");
    
}
