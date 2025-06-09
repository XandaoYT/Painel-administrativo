<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href=login.css rel="stylesheet">

</head>
<body> 
    <?php
    require('alerta.php');
    ?>
    

    <!-- vh-100 e a altura da tela e o vw-100 e a largura da tela -->
    <div class="d-flex align-items-center justify-content-center vh-100 vw-100">
       <div class="card col-10 col-md-5 shadow">
        <div class="card-header">
            <h3 class ="text-center">Painel Administrativo</h3>
            <div>
                <div class="card-body">
                    <form id="login" action="validar.login.php" method="post">
                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <div class="input-group">
                            <input type="text" class="form-control" id="email" name="email" placeholder="Digite seu E-mail" required>
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Senha</label>
                            <div class="input-group">
                            <input type="password" class="form-control" id="senha" name="senha" placeholder="Digite sua senha" required>
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            </div>
                        </div>
                        
                    </form>

                </div>
                <div class="card-footer text-end">
                    <button form="login" class="btn btn-primary" type="submit">
                        Entrar <i class="bi bi-arrow-right-square"></i>
                    </button>


                </div>              
            </div>     
        </div>
       </div>
    </div>



    
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>
</html>