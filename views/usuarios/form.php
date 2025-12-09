<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($user) ? 'Editar Usuario' : 'Nuevo Usuario'; ?> - Taller Mecánico</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'views/header.php'; ?>
    
    <div class="container">
        <h1><?php echo isset($user) ? 'Editar Usuario' : 'Nuevo Usuario'; ?></h1>

        <?php if (isset($error)): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Usuario *</label>
                    <input type="text" id="username" name="username" value="<?php echo isset($user) ? htmlspecialchars($user['username']) : ''; ?>" required>
                </div>

                <?php if (!isset($user)): ?>
                <div class="form-group">
                    <label for="password">Contraseña *</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="nombre">Nombre Completo *</label>
                    <input type="text" id="nombre" name="nombre" value="<?php echo isset($user) ? htmlspecialchars($user['nombre']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?php echo isset($user) ? htmlspecialchars($user['email']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="rol">Rol *</label>
                    <select id="rol" name="rol" required>
                        <option value="empleado" <?php echo (isset($user) && $user['rol'] == 'empleado') ? 'selected' : ''; ?>>Empleado</option>
                        <option value="admin" <?php echo (isset($user) && $user['rol'] == 'admin') ? 'selected' : ''; ?>>Administrador</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?php echo isset($user) ? 'Actualizar' : 'Crear'; ?></button>
                    <a href="usuarios.php" class="btn btn-danger">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
    
    <?php include 'views/footer.php'; ?>
</body>
</html>