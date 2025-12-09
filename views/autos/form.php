<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($auto) ? 'Editar Auto' : 'Nuevo Auto'; ?> - Taller Mecánico</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'views/header.php'; ?>
    
    <div class="container">
        <h1><?php echo isset($auto) ? 'Editar Auto' : 'Nuevo Auto'; ?></h1>

        <?php if (isset($error)): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="patente">Patente *</label>
                    <input type="text" id="patente" name="patente" value="<?php echo isset($auto) ? htmlspecialchars($auto['patente']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="marca">Marca *</label>
                    <input type="text" id="marca" name="marca" value="<?php echo isset($auto) ? htmlspecialchars($auto['marca']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="modelo">Modelo *</label>
                    <input type="text" id="modelo" name="modelo" value="<?php echo isset($auto) ? htmlspecialchars($auto['modelo']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="ano">Año</label>
                    <input type="number" id="ano" name="ano" value="<?php echo isset($auto) ? htmlspecialchars($auto['ano']) : ''; ?>" min="1900" max="<?php echo date('Y'); ?>">
                </div>

                <div class="form-group">
                    <label for="color">Color</label>
                    <input type="text" id="color" name="color" value="<?php echo isset($auto) ? htmlspecialchars($auto['color']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="dueno_nombre">Nombre del Dueño *</label>
                    <input type="text" id="dueno_nombre" name="dueno_nombre" value="<?php echo isset($auto) ? htmlspecialchars($auto['dueno_nombre']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="dueno_telefono">Teléfono del Dueño</label>
                    <input type="text" id="dueno_telefono" name="dueno_telefono" value="<?php echo isset($auto) ? htmlspecialchars($auto['dueno_telefono']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="fecha_ingreso">Fecha de Ingreso *</label>
                    <input type="date" id="fecha_ingreso" name="fecha_ingreso" value="<?php echo isset($auto) ? $auto['fecha_ingreso'] : date('Y-m-d'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="estado">Estado *</label>
                    <select id="estado" name="estado" required>
                        <option value="ingresado" <?php echo (isset($auto) && $auto['estado'] == 'ingresado') ? 'selected' : ''; ?>>Ingresado</option>
                        <option value="en_reparacion" <?php echo (isset($auto) && $auto['estado'] == 'en_reparacion') ? 'selected' : ''; ?>>En Reparación</option>
                        <option value="reparado" <?php echo (isset($auto) && $auto['estado'] == 'reparado') ? 'selected' : ''; ?>>Reparado</option>
                        <option value="entregado" <?php echo (isset($auto) && $auto['estado'] == 'entregado') ? 'selected' : ''; ?>>Entregado</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?php echo isset($auto) ? 'Actualizar' : 'Crear'; ?></button>
                    <a href="autos.php" class="btn btn-danger">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
    
    <?php include 'views/footer.php'; ?>
</body>
</html>