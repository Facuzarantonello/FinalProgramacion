<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($reparacion) ? 'Editar Reparación' : 'Nueva Reparación'; ?> - Taller Mecánico</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'views/header.php'; ?>
    
    <div class="container">
        <h1><?php echo isset($reparacion) ? 'Editar Reparación' : 'Nueva Reparación'; ?></h1>

        <?php if (isset($error)): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="auto_id">Auto *</label>
                    <select id="auto_id" name="auto_id" required>
                        <option value="">Seleccione un auto</option>
                        <?php foreach ($autos as $auto): ?>
                            <option value="<?php echo $auto['id']; ?>" 
                                <?php echo (isset($reparacion) && $reparacion['auto_id'] == $auto['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($auto['patente'] . ' - ' . $auto['marca'] . ' ' . $auto['modelo']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción del Problema *</label>
                    <textarea id="descripcion" name="descripcion" required><?php echo isset($reparacion) ? htmlspecialchars($reparacion['descripcion']) : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="acciones_realizadas">Acciones Realizadas *</label>
                    <textarea id="acciones_realizadas" name="acciones_realizadas" required><?php echo isset($reparacion) ? htmlspecialchars($reparacion['acciones_realizadas']) : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="costo">Costo *</label>
                    <input type="number" id="costo" name="costo" step="0.01" min="0" value="<?php echo isset($reparacion) ? $reparacion['costo'] : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="fecha_realizacion">Fecha de Realización *</label>
                    <input type="date" id="fecha_realizacion" name="fecha_realizacion" value="<?php echo isset($reparacion) ? $reparacion['fecha_realizacion'] : date('Y-m-d'); ?>" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?php echo isset($reparacion) ? 'Actualizar' : 'Crear'; ?></button>
                    <a href="reparaciones.php" class="btn btn-danger">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
    
    <?php include 'views/footer.php'; ?>
</body>
</html>