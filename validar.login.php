<?php

//Verificar se o formulario foi enviado
if ($_POST) {
    require("conn.php");

    //Obter os dados do formulario
    $email= trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    try {
         // preparar a consulta SQL para buscar o usuario
        $sql = "
        SELECT * 
        FROM usuario
        WHERE email = :email 
        AND senha = :senha
        ";
    
        // Preparar a consulta
        $stmt = $conn->prepare($sql);
        //BindParam - Substituir os parametros pelos valores fornecidos
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':senha', $senha, PDO::PARAM_STR);
        $stmt->execute();

         // Iniciar a sessao
            session_start();

        // Verificar se o usuario foi encontrado
        if ($stmt->rowCount() > 0) {
           
            $_SESSION['autenticado'] = true;
            // Redirecionar para pagina de painel administrativo
            header("Location: ./index.php");
        } else {
            // Exibir mensagem de erro
            $_SESSION['autenticado'] = false;
            $_SESSION['tipo_alerta'] = 'danger';
            $_SESSION['mensagem_alerta'] = 'E-mail ou senha invalidos';
            header("Location: ./tela.login.php");
            
        }
           

    } catch (PDOException $e) {
    die("Erro ao consultar o banco de dados: " . $e->getMessage());

    } 
    
} else {
    // Redirecionar para a tela de login se o formulario nao foi enviado
    header("Location: ./tela.login.php");
    exit();
}

?>