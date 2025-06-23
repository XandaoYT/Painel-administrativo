<?php
require('../verificar-autenticacao.php');

// Verificar se o ID do produto foi passado
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_produto = $_GET['id'];

    // Conectar com o banco de dados
    require("../conn.php");

    // Preparar a consulta para excluir o produto
    $sql = "DELETE FROM produtos WHERE id_produto = :id_produto";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id_produto', $id_produto, PDO::PARAM_INT);

    // Executar a consulta
    if ($stmt->execute()) {
        $_SESSION['tipo_alerta'] = 'success';
        $_SESSION['mensagem_alerta'] = 'Produto excluído com sucesso!';
    } else {
        $_SESSION['tipo_alerta'] = 'danger';
        $_SESSION['mensagem_alerta'] = 'Erro ao excluir o produto. Tente novamente.';
    }

    header("Location:  /produtos");
   
}
