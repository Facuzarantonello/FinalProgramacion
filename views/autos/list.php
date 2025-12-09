<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Autos - Taller Mecánico</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'views/header.php'; ?>
    
    <div class="container">
        <div class="table-header">
            <h1>Gestión de Autos</h1>
            <a href="autos.php?action=create" class="btn btn-primary">Nuevo Auto</a>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <!-- Buscador -->
        <div class="search-container fade-in-up">
            <form method="GET" action="autos.php" class="search-box">
                <input type="text" 
                       name="buscar" 
                       class="search-input" 
                       placeholder="Buscar autos por patente, marca, modelo, dueño o color..."
                       value="<?php echo htmlspecialchars($_GET['buscar'] ?? ''); ?>"
                       autocomplete="off">
                <button type="submit" class="btn btn-primary">
                    <span>🔍</span> Buscar
                </button>
                <?php if (!empty($_GET['buscar'])): ?>
                    <a href="autos.php" class="clear-search">Limpiar búsqueda</a>
                <?php endif; ?>
            </form>
            
            <?php if (!empty($_GET['buscar'])): ?>
                <div class="search-results-info">
                    <span>🔍 Resultados de búsqueda para: "<strong><?php echo htmlspecialchars($_GET['buscar']); ?></strong>"</span>
                </div>
            <?php endif; ?>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Patente</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Año</th>
                        <th>Dueño</th>
                        <th>Fecha Ingreso</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($autos)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center;">No hay autos registrados</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($autos as $auto): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($auto['patente']); ?></td>
                            <td><?php echo htmlspecialchars($auto['marca']); ?></td>
                            <td><?php echo htmlspecialchars($auto['modelo']); ?></td>
                            <td><?php echo htmlspecialchars($auto['ano']); ?></td>
                            <td><?php echo htmlspecialchars($auto['dueno_nombre']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($auto['fecha_ingreso'])); ?></td>
                            <td>
                                <span class="estado estado-<?php echo $auto['estado']; ?>">
                                    <?php 
                                    $estados = [
                                        'ingresado' => 'Ingresado',
                                        'en_reparacion' => 'En Reparación',
                                        'reparado' => 'Reparado',
                                        'entregado' => 'Entregado'
                                    ];
                                    echo $estados[$auto['estado']]; 
                                    ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a href="autos.php?action=historial&id=<?php echo $auto['id']; ?>" class="btn btn-sm btn-primary">Historial</a>
                                <a href="autos.php?action=edit&id=<?php echo $auto['id']; ?>" class="btn btn-sm btn-warning">Editar</a>
                                <a href="autos.php?action=delete&id=<?php echo $auto['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar este auto?')">Eliminar</a>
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