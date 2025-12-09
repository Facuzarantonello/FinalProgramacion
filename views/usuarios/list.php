<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios - Taller Mecánico</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'views/header.php'; ?>
    
    <div class="container">
        <div class="table-header">
            <h1>Gestión de Usuarios</h1>
            <a href="usuarios.php?action=create" class="btn btn-primary">Nuevo Usuario</a>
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
                        <th>Usuario</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Fecha Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No hay usuarios registrados</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span class="estado estado-<?php echo $user['rol']; ?>">
                                    <?php echo ucfirst($user['rol']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($user['fecha_creacion'])); ?></td>
                            <td class="actions">
                                <a href="usuarios.php?action=edit&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning">Editar</a>
                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                    <a href="usuarios.php?action=delete&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar este usuario?')">Eliminar</a>
                                <?php endif; ?>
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