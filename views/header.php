<header class="header">
    <div class="header-content">
        <div class="logo">Taller Mecánico</div>
        
        <nav class="nav">
            <ul>
                <li><a href="dashboard.php">Panel</a></li>
                <li><a href="autos.php">Autos</a></li>
                <li><a href="reparaciones.php">Reparaciones</a></li>
                <li><a href="proveedores.php">Proveedores</a></li>
                <?php if ($_SESSION['rol'] === 'admin'): ?>
                    <li><a href="usuarios.php">Usuarios</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        
        <div class="user-info">
            <span>Hola, <?php echo $_SESSION['nombre']; ?></span>
            <a href="logout.php" class="btn btn-sm btn-danger">Cerrar Sesión</a>
        </div>
    </div>
</header>