<?php

require('../verificar-autenticacao.php');

//Verificar se o ID do banner foi passado
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_banner = $_GET['id'];

    // Conectar com o banco de dados
    require("../conn.php");

    // Preparar a consulta para excluir o banner
    $sql = "DELETE FROM banners WHERE id_banner = :id_banner";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id_banner', $id_banner, PDO::PARAM_INT);

    // Executar a consulta
if($stmt->execute()){
    // Definir mensagem de sucesso
    $_SESSION['tipo_alerta'] = 'success';
    $_SESSION['mensagem_alerta'] = 'Banner cadastrado com sucesso!';
    
} else {
    // Definir mensagem de erro
    $_SESSION['tipo_alerta'] = 'danger';
    $_SESSION['mensagem_alerta'] = 'Erro ao cadastrar o banner. Tente novamente.';
    
    
} 

header("Location: /banners");    

}


