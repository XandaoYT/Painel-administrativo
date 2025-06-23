<?php

// Verificar se o usuário está autenticado
require('../verificar-autenticacao.php');
// Iniciar a sessão

if($_POST){
  //conectar com banco de dados
  require("../conn.php");

  //receber os dados do formulário
  $id_banner = isset($_POST["id_banner"]) ? $_POST["id_banner"] : null;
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

if (is_numeric($id_banner)) {
  $sql = "
  UPDATE banners SET 
  titulo = :titulo, subtitulo = :subtitulo " . 
  ($novo_nome ? ", imagem = :imagem " : "") . 
  "WHERE id_banner = :id_banner
  ";
} else {
// Preparar o comando SQL
  $sql = "
  INSERT INTO banners (titulo, subtitulo, imagem) VALUES 
  (:titulo, :subtitulo, :imagem)
  ";
}

//preparar a consulta
$stmt = $conn->prepare($sql);
if (is_numeric($id_banner)) {
    // Associar o ID do banner
    $stmt->bindParam(":id_banner", $id_banner, PDO::PARAM_INT);
    if ($novo_nome != null){
        $stmt->bindParam(":imagem", $novo_nome);
    }
} else {
    // Se não for um ID de banner, definir o ID como nulo
    $stmt->bindParam(":imagem", $novo_nome);
    
    }
// Associar os parâmetros
$stmt->bindParam(":titulo", $titulo);
$stmt->bindParam(":subtitulo", $subtitulo);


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