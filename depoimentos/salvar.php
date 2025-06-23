<?php
session_start();

// Verificar se o usuário está autenticado
require('../verificar-autenticacao.php');

if ($_POST) {
    // Conectar com o banco de dados
    require("../conn.php");

    // Receber os dados do formulário
    $id_depoimento = isset($_POST["id_depoimento"]) ? $_POST["id_depoimento"] : null;
    $nome = trim($_POST["nome"]);
    $data = $_POST["data"];
    $depoimento = trim($_POST["depoimento"]);
    $nota = $_POST["nota"];
    $novo_nome = null;

    // Verificar se uma imagem foi enviada
    if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] !== 4) {
        // Verificar e criar a pasta se não existir
        if (!is_dir("./imagens")) {
            mkdir("./imagens", 0755, true);
        }

        // Obter extensão e gerar nome único
        $extensao = pathinfo($_FILES["imagem"]["name"], PATHINFO_EXTENSION);
        $novo_nome = sha1(uniqid() . time() . $_FILES["imagem"]["name"]) . "." . $extensao;

        // Mover o arquivo
        move_uploaded_file($_FILES["imagem"]["tmp_name"], "./imagens/" . $novo_nome);
    }

    // Se for edição (com id_depoimento)
    if (is_numeric($id_depoimento)) {
        $sql = "
            UPDATE depoimentos SET 
            nome = :nome, 
            data = :data, 
            depoimento = :depoimento, 
            nota = :nota " .
            ($novo_nome ? ", imagem = :imagem " : "") .
            "WHERE id_depoimento = :id_depoimento
        ";
    } else {
        // Inserção
        $sql = "
            INSERT INTO depoimentos (nome, data, depoimento, nota, imagem) 
            VALUES (:nome, :data, :depoimento, :nota, :imagem)
        ";
    }

    // Preparar a consulta
    $stmt = $conn->prepare($sql);

    if (is_numeric($id_depoimento)) {
        $stmt->bindParam(":id_depoimento", $id_depoimento, PDO::PARAM_INT);
        if ($novo_nome != null) {
            $stmt->bindParam(":imagem", $novo_nome);
        }
    } else {
        $stmt->bindParam(":imagem", $novo_nome);
    }

    // Parâmetros comuns
    $stmt->bindParam(":nome", $nome);
    $stmt->bindParam(":data", $data);
    $stmt->bindParam(":depoimento", $depoimento);
    $stmt->bindParam(":nota", $nota);

    // Executar e tratar resultado
    if ($stmt->execute()) {
        $_SESSION['tipo_alerta'] = 'success';
        $_SESSION['mensagem_alerta'] = 'Depoimento salvo com sucesso!';
    } else {
        $_SESSION['tipo_alerta'] = 'danger';
        $_SESSION['mensagem_alerta'] = 'Erro ao salvar o depoimento. Tente novamente.';
    }

    // Redirecionar para a lista
    header("Location: /depoimentos");
   
}
?>