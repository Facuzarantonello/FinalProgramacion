<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Reparaciones - Taller Mecánico</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'views/header.php'; ?>
    
    <div class="container">
        <div class="table-header">
            <h1>Historial de Reparaciones</h1>
            <div>
                <a href="reparaciones.php?action=create&auto_id=<?php echo $auto['id']; ?>" class="btn btn-primary">Nueva Reparación</a>
                <a href="autos.php" class="btn btn-danger">Volver</a>
            </div>
        </div>

        <div class="auto-info">
            <h2>Información del Auto</h2>
            <p><strong>Patente:</strong> <?php echo htmlspecialchars($auto['patente']); ?></p>
            <p><strong>Marca/Modelo:</strong> <?php echo htmlspecialchars($auto['marca'] . ' ' . $auto['modelo']); ?></p>
            <p><strong>Año:</strong> <?php echo htmlspecialchars($auto['ano']); ?></p>
            <p><strong>Dueño:</strong> <?php echo htmlspecialchars($auto['dueno_nombre']); ?></p>
            <p><strong>Estado:</strong> 
                <?php 
                $estados = [
                    'ingresado' => 'Ingresado',
                    'en_reparacion' => 'En Reparación',
                    'reparado' => 'Reparado',
                    'entregado' => 'Entregado'
                ];
                echo $estados[$auto['estado']]; 
                ?>
            </p>
        </div>

        <div class="table-container">
            <h2>Reparaciones Realizadas</h2>
            
            <?php if (empty($reparaciones)): ?>
                <p>No hay reparaciones registradas para este auto.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Descripción</th>
                            <th>Acciones Realizadas</th>
                            <th>Costo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reparaciones as $reparacion): ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($reparacion['fecha_realizacion'])); ?></td>
                            <td><?php echo htmlspecialchars($reparacion['descripcion']); ?></td>
                            <td><?php echo htmlspecialchars($reparacion['acciones_realizadas']); ?></td>
                            <td>$<?php echo number_format($reparacion['costo'], 2); ?></td>
                            <td class="actions">
                                <a href="reparaciones.php?action=edit&id=<?php echo $reparacion['id']; ?>" class="btn btn-sm btn-warning">Editar</a>
                                <a href="reparaciones.php?action=delete&id=<?php echo $reparacion['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar esta reparación?')">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <?php 
                $totalReparaciones = array_sum(array_column($reparaciones, 'costo'));
                ?>
                <div class="total-reparaciones">
                    <h3>Total en Reparaciones: $<?php echo number_format($totalReparaciones, 2); ?></h3>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'views/footer.php'; ?>
</body>
</html>