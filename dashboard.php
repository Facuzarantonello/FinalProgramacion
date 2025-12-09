<?php
session_start();
require_once "controllers/AuthController.php";
require_once "models/AutoModel.php";
require_once "models/ReparacionModel.php";
require_once "models/ProveedorModel.php";

$authController = new AuthController();
$authController->checkAuth();

$autoModel = new AutoModel();
$reparacionModel = new ReparacionModel();
$proveedorModel = new ProveedorModel();

// Estadísticas básicas
$totalAutos = $autoModel->getTotalAutos();
$totalReparaciones = $reparacionModel->getTotalReparaciones();
$totalProveedores = $proveedorModel->getTotalProveedores();

// INGRESOS: Solo reparaciones
$ingresos = $reparacionModel->getTotalIngresos();

// EGRESOS: Calculado correctamente
$egresos = $proveedorModel->getTotalEgresos();

// Balance
$balance = $ingresos - $egresos;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Taller Mecánico</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include 'views/header.php'; ?>
    
    <div class="container">
        <h1>Dashboard</h1>
        
        <div class="stats-container">
            <div class="stat-card">
                <h3>Total Autos</h3>
                <p><?php echo $totalAutos; ?></p>
            </div>
            
            <div class="stat-card">
                <h3>Total Reparaciones</h3>
                <p><?php echo $totalReparaciones; ?></p>
            </div>
            
            <div class="stat-card">
                <h3>Total Proveedores</h3>
                <p><?php echo $totalProveedores; ?></p>
            </div>
            
            <div class="stat-card">
                <h3>Balance</h3>
                <p style="color: <?php echo $balance >= 0 ? '#27ae60' : '#e74c3c'; ?>; font-weight: bold;">
                    $<?php echo number_format($balance, 2); ?>
                </p>
            </div>
        </div>
        
        <div class="chart-container">
            <h2>Resumen Financiero</h2>
            <div class="chart-wrapper">
                <canvas id="financesChart"></canvas>
            </div>
        </div>
    </div>
    
    <?php include 'views/footer.php'; ?>
    
    <script>
        // Gráfico Ingresos vs Egresos
        const ctx = document.getElementById('financesChart').getContext('2d');
        const financesChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Ingresos', 'Egresos'],
                datasets: [{
                    data: [<?php echo $ingresos; ?>, <?php echo $egresos; ?>],
                    backgroundColor: [
                        'rgba(39, 174, 96, 0.8)', 
                        'rgba(231, 76, 60, 0.8)'  
                    ],
                    borderColor: [
                        'rgba(39, 174, 96, 1)',
                        'rgba(231, 76, 60, 1)'
                    ],
                    borderWidth: 2,
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 15,
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                let value = context.raw || 0;
                                
                                // Calcular porcentaje
                                let total = <?php echo $ingresos + $egresos; ?>;
                                let percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                
                                return `${label}: $${value.toLocaleString('es-AR', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                })} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>