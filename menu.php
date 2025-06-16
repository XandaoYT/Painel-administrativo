<!-- Sidebar usando Bootstrap 5 -->
<nav class="d-flex flex-column flex-shrink-0 p-3 bg-light vh-100 " >
    <a href="/minha-conta" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-dark text-decoration-none">
        <span class="fs-6"> <?php echo $_SESSION['nome_usuario'];?></span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="/" class="nav-link <?php echo $_SERVER['REQUEST_URI'] == '/' ? 'active' : 'text-dark' ; ?>">
                <i class="bi bi-house-door"></i>
                Dashboard
            </a>
        </li>
        <li>
            <a href="/banners" class="nav-link <?php echo strpos($_SERVER ['REQUEST_URI'] , '/banners')  !== false   ?  'active' : 'text-dark' ; ?>">
                <i class="bi bi-images  me-2"></i>
                banners
            </a>
        </li>
        <li>
            <a href="/produtos" class="nav-link <?php echo strpos($_SERVER ['REQUEST_URI'] , '/produtos')  !== false   ?'active' : 'text-dark' ; ?>">
                <i class="bi bi-gift me-2"></i>
                Produtos
            </a>
        </li>
        <li>
            <a href="/depoimentos" class="nav-link <?php echo strpos($_SERVER ['REQUEST_URI'] , '/depoimentos')  !== false   ?'active' : 'text-dark' ; ?>">
                <i class="bi bi-chat-dots me-2"></i>
                depoimentos
            </a>
        </li>

        <li>
            <a href="/logout.php"   class="nav-link link-dark">
                  <i class="bi bi-box-arrow-right  me-2"></i>
                sair
            </a>
        </li>

    </ul>

</nav>