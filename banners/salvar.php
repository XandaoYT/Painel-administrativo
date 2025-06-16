<?php

// Verificar se o usuário está autenticado
require('../verificar-autenticacao.php');
// Iniciar a sessão

if($_POST){
  //conectar com banco de dados
  require("../conn.php");

  //receber os dados do formulário
  $titulo = trim($_POST["titulo"]);
  $subtitulo = trim($_POST["subtitulo"]);
  $novo_nome = null;

// Existe um arquivo enviado?
if (isset($_FILES["imagem"] ) && $_FILES["imagem"]["error"] !== 4 ) {
  
 
  //  Verificar se o diretorio de imagens existe
   if(!is_dir("./imagens")) {
      mkdir("./imagens" , 0755, true);

}

   //  Separar a extensão do arquivo
     $extensao = pathinfo($_FILES["imagem"]["name"], PATHINFO_EXTENSION);
       // Gerar um novo nome unico para o arquivo
        $novo_nome = sha1(uniqid() . time() . $_FILES["imagem"]["name"]) . "." . $extensao;
         
    // Mover o arquivo para o diretório de imagens
            move_uploaded_file($_FILES["imagem"]["tmp_name"], "./imagens/" . $novo_nome);
}

// Preparar o comando SQL
$sql = "INSERT INTO banners (titulo, subtitulo, imagem) VALUES (:titulo, :subtitulo, :imagem)";

//preparar a consulta
$stmt = $conn->prepare($sql);
// Associar os parâmetros
$stmt->bindParam(":titulo", $titulo);
$stmt->bindParam(":subtitulo", $subtitulo);
$stmt->bindParam(":imagem", $novo_nome);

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