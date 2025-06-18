<nav class="navbar navbar-expand-lg navbar-dark bg-light bg-gradient shadow header-navbar">
    <div class="container-fluid">
        <!-- Logotipo à esquerda -->
        <a class="navbar-brand" href="#">
            <img src="/imagens/logo_senac.png" alt="Logotipo" height="50" class="d-inline-block align-text-top">

        </a>
        <!-- Usuário à direita -->
        <div class="dropdown ms-auto">
            <a class="btn btn-secondary dropdown-toggle rounded-circle" href="/" role="button" id="userDropdown"
                data-bs-toggle="dropdown" aria-expanded="false"
                style="width:40px; height:40px; display:flex; align-items:center; justify-content:center; font-weight:bold;">
                <?php echo $_SESSION['sigla_usuario'] ?? ''; ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li><a class="dropdown-item" href="/minha_conta.php">Minha Conta</a></li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item" href="/logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>