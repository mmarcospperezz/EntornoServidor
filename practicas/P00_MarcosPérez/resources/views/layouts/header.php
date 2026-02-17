<header class="site-header">
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <a href="/public/index-new.php">
                    <h1>Figurines Store</h1>
                </a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="/public/index-new.php">Inicio</a></li>
                    <li><a href="#">Productos</a></li>
                    <li><a href="#">Figurines</a></li>
                    <li><a href="#">Sobre Nosotros</a></li>
                    <li><a href="#">Contacto</a></li>
                </ul>
            </nav>
            <div class="user-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span>Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Usuario'); ?></span>
                    <a href="/public/closesession.php" class="btn">Cerrar Sesión</a>
                <?php else: ?>
                    <a href="/public/login.php" class="btn">Iniciar Sesión</a>
                    <a href="/public/register.php" class="btn">Registrarse</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
