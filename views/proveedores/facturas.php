<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facturas - Taller Mecánico</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'views/header.php'; ?>
    
    <div class="container">
        <div class="table-header">
            <h1>Facturas - <?php echo htmlspecialchars($proveedor['nombre']); ?></h1>
            <a href="proveedores.php" class="btn btn-danger">Volver</a>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <!-- Resumen de saldo -->
        <div class="saldo-container">
            <div class="saldo-item saldo-debe">
                <h3>Total Debe</h3>
                <div class="valor">$<?php echo number_format($saldo['total_debe'] ?? 0, 2); ?></div>
            </div>
            <div class="saldo-item saldo-haber">
                <h3>Total Haber</h3>
                <div class="valor">$<?php echo number_format($saldo['total_haber'] ?? 0, 2); ?></div>
            </div>
            <div class="saldo-item saldo-total">
                <h3>Saldo</h3>
                <div class="valor">$<?php echo number_format(($saldo['total_debe'] ?? 0) - ($saldo['total_haber'] ?? 0), 2); ?></div>
            </div>
        </div>

        <!-- Formulario para nueva transacción -->
        <div class="form-container">
            <h2>Nueva Transacción</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="tipo">Tipo *</label>
                    <select id="tipo" name="tipo" required>
                        <option value="factura">Factura</option>
                        <option value="nota_credito">Nota de Crédito</option>
                        <option value="nota_debito">Nota de Débito</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="numero_factura">Número de Factura</label>
                    <input type="text" id="numero_factura" name="numero_factura" value="">
                </div>

                <div class="form-group">
                    <label for="monto">Monto *</label>
                    <input type="number" id="monto" name="monto" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <label for="fecha">Fecha *</label>
                    <input type="date" id="fecha" name="fecha" value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion"></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Registrar Transacción</button>
                </div>
            </form>
        </div>

        <!-- Lista de transacciones -->
        <div class="table-container">
            <h2>Historial de Transacciones</h2>
            
            <?php if (empty($transacciones)): ?>
                <p>No hay transacciones registradas para este proveedor.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>N° Factura</th>
                            <th>Descripción</th>
                            <th>Monto</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transacciones as $transaccion): ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($transaccion['fecha'])); ?></td>
                            <td>
                                <span class="tipo-<?php echo $transaccion['tipo']; ?>">
                                    <?php 
                                    $tipos = [
                                        'factura' => 'Factura',
                                        'nota_credito' => 'Nota Crédito',
                                        'nota_debito' => 'Nota Débito',
                                    ];
                                    echo $tipos[$transaccion['tipo']]; 
                                    ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($transaccion['numero_factura']); ?></td>
                            <td><?php echo htmlspecialchars($transaccion['descripcion']); ?></td>
                            <td>$<?php echo number_format($transaccion['monto'], 2); ?></td>
                            <td class="actions">
                                <a href="proveedores.php?action=delete_transaccion&id=<?php echo $proveedor['id']; ?>&transaccion_id=<?php echo $transaccion['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar esta transacción?')">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'views/footer.php'; ?>
</body>
</html>