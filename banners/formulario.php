<?php
 //verificar se o login  foi realizado
require_once("../verificar-autenticacao.php"); 


?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> painel administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <?php require("../header.php"); ?>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2">
                <?php require("../menu.php"); ?>

            </div>
            <div class="col">
                <div class="card mt-4">
                    <div class="card-header">
                        <strong> Informações do Banner </strong>


                    </div>
                    <div class="card-body">
                        <form id="my-form" action="/banners/salvar.php" method="post" enctype="multipart/form-data">
                            <div class="row md-3">
                                <div class="col-md-2">
                                    <label for="id" class="form-label">Id</label>
                                    <input type="text" class="form-control" id="id_banner" name="id_banner" readonly>

                                </div>
                                <div class="col-md-10">
                                    <label for="Titulo" class="form-label">Titulo</label>
                                    <input type="text" class="form-control" id="titulo" name="titulo" required>
                                </div>
                            </div>
                            <div class="row md-3">
                                <div class="col-md-12">
                                    <label for="id" class="form-label">SubTitulo</label>
                                    <input type="text" class="form-control" id="subtitulo" name="subtitulo" required>
                                </div>

                            </div>
                            <div class="row md-3">
                                <div class="col-md-6">
                                    <label for="imagem" class="form-label">imagem</label>
                                    <input type="file" class="form-control" id="imagem" name="imagem">

                                </div>
                                <div class="col-md-6">
                                    <img src="https:/placehold.co/100x80" alt="imagem do banner" class="img-fluid  mt-3"
                                        id="preview-imagem">
                                </div>
                            </div>



                        </form>
                    </div>



                    <div class="card-footer">
                        <a href="/banners" class="btn  btn-outline-danger  rounded-pill">
                            <i class="bi bi-arrow-left"></i> Voltar

                        </a>
                        <button type="submit" form="my-form" class="btn btn-success rounded-pill">
                            <i class="bi bi-check2"></i> Salvar

                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require("../footer.php"); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
    </script>
</body>

</html>