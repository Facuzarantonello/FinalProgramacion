<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($proveedor) ? 'Editar Proveedor' : 'Nuevo Proveedor'; ?> - Taller Mecánico</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'views/header.php'; ?>
    
    <div class="container">
        <h1><?php echo isset($proveedor) ? 'Editar Proveedor' : 'Nuevo Proveedor'; ?></h1>

        <?php if (isset($error)): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nombre">Nombre *</label>
                    <input type="text" id="nombre" name="nombre" value="<?php echo isset($proveedor) ? htmlspecialchars($proveedor['nombre']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="contacto">Contacto</label>
                    <input type="text" id="contacto" name="contacto" value="<?php echo isset($proveedor) ? htmlspecialchars($proveedor['contacto']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" value="<?php echo isset($proveedor) ? htmlspecialchars($proveedor['telefono']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo isset($proveedor) ? htmlspecialchars($proveedor['email']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <textarea id="direccion" name="direccion"><?php echo isset($proveedor) ? htmlspecialchars($proveedor['direccion']) : ''; ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?php echo isset($proveedor) ? 'Actualizar' : 'Crear'; ?></button>
                    <a href="proveedores.php" class="btn btn-danger">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
    
    <?php include 'views/footer.php'; ?>
</body>
</html>