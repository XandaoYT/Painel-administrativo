<?php

    // Iniciar a sessão
    !isset($_SESSION) ? session_start() : null;
    

    // Verificar se há uma mensagem de alerta na sessão
    if(
        isset($_SESSION['tipo_alerta']) && 
        isset($_SESSION['mensagem_alerta'])
    ) {
        if ($_SESSION['tipo_alerta'] == 'danger') {
            $alert = 'alert-danger';
            $title = '<i class="bi bi-emoji-angry"></i> Ops!</h4>';
        } elseif($_SESSION['tipo_alerta'] == 'success') {
            $alert = 'alert-success';
            $title = '<i class="bi bi-emoji-heart-eyes"></i> Sucesso!</h4>';
        } else {
            $alert = 'alert-warning';
            $title = '<i class="bi bi-emoji-frown"></i> Atenção!</h4>';
        }
        echo'
        <div class="container-fluid">
           <div class="alert ' .$alert.' alert-dismissible fade show" role="alert">
           <h4 class="alert-heading">
              ' . $title . '
           <i class="bi bi-emoji-angry"></i> Ops!</h4>
           <button 
           type="button" 
           class="btn-close" 
           data-bs-dismiss="alert" 
           aria-label="Close">
           </button>
           <hr>
           <p class="mb-0">'. $_SESSION['mensagem_alerta'] .'</p>
           </div>
        </div>>';

        // Limpar a mensagem de alerta da sessão
        unset($_SESSION['tipo_alerta']);
        unset($_SESSION['mensagem_alerta']);
    }
    



