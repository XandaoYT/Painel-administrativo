<?php
require('../verificar-autenticacao.php');

// Verificar se o ID do depoimento foi passado
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_depoimento = $_GET['id'];

    // Conectar com o banco de dados
    require("../conn.php");

    // Preparar a consulta para excluir o depoimento
    $sql = "DELETE FROM depoimentos WHERE id_depoimento = :id_depoimento";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id_depoimento', $id_depoimento, PDO::PARAM_INT);

    // Executar a consulta
    if ($stmt->execute()) {
        $_SESSION['tipo_alerta'] = 'success';
        $_SESSION['mensagem_alerta'] = 'Depoimento excluído com sucesso!';
    } else {
        $_SESSION['tipo_alerta'] = 'danger';
        $_SESSION['mensagem_alerta'] = 'Erro ao excluir o depoimento. Tente novamente.';
    }

    // Redirecionar para a listagem
    header("Location:  /depoimentos");
   
}
