<?php
// Iniciar a sessão
 !isset($_SESSION) ? session_start() : null;
// Verificar se o usuário está autenticado
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
    // Redirecionar para a tela de login se não estiver autenticado
    header("Location: ./tela.login.php");
    exit;
}

?>