<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reparaciones - Taller Mecánico</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'views/header.php'; ?>
    
    <div class="container">
        <div class="table-header">
            <h1>Gestión de Reparaciones</h1>
            <a href="reparaciones.php?action=create" class="btn btn-primary">Nueva Reparación</a>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Auto</th>
                        <th>Descripción</th>
                        <th>Fecha</th>
                        <th>Costo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reparaciones)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No hay reparaciones registradas</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reparaciones as $reparacion): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($reparacion['patente'] . ' - ' . $reparacion['marca'] . ' ' . $reparacion['modelo']); ?></td>
                            <td><?php echo htmlspecialchars(substr($reparacion['descripcion'], 0, 50)) . '...'; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($reparacion['fecha_realizacion'])); ?></td>
                            <td>$<?php echo number_format($reparacion['costo'], 2); ?></td>
                            <td class="actions">
                                <a href="reparaciones.php?action=edit&id=<?php echo $reparacion['id']; ?>" class="btn btn-sm btn-warning">Editar</a>
                                <a href="reparaciones.php?action=delete&id=<?php echo $reparacion['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar esta reparación?')">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <?php include 'views/footer.php'; ?>
</body>
</html>