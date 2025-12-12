<?php
/**
 * Reportes del sistema
 */

require_once __DIR__ . '/config/config.php';
requireLogin();

if (!hasPermission('reportes')) {
    die('No tiene permisos para acceder a esta sección');
}

$movimientoModel = new Movimiento();
$productoModel = new Producto();

// Fechas por defecto (último mes)
$fechaDesde = $_GET['fecha_desde'] ?? date('Y-m-01');
$fechaHasta = $_GET['fecha_hasta'] ?? date('Y-m-d');

// Obtener datos para reportes
$resumenPorTipo = $movimientoModel->getResumenPorTipo($fechaDesde, $fechaHasta);
$productosMasConsumidos = $movimientoModel->getProductosMasConsumidos($fechaDesde, $fechaHasta, 10);
$valorInventario = $productoModel->getValorTotal();
$stockBajo = $productoModel->getStockBajo();

// Calcular mermas
$mermas = $movimientoModel->getAllWithRelations([
    'tipo' => 'salida_merma',
    'fecha_desde' => $fechaDesde,
    'fecha_hasta' => $fechaHasta
], 100);

$totalMermas = 0;
foreach ($mermas as $merma) {
    $totalMermas += abs($merma['cantidad']) * $merma['costo_unitario'];
}

$pageTitle = 'Reportes';
include __DIR__ . '/views/header.php';
?>

<div class="reportes-container">
    <!-- Filtros de fecha -->
    <div class="filters-panel">
        <form method="GET" class="filters-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="fecha_desde">Desde</label>
                    <input type="date" id="fecha_desde" name="fecha_desde" value="<?php echo $fechaDesde; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="fecha_hasta">Hasta</label>
                    <input type="date" id="fecha_hasta" name="fecha_hasta" value="<?php echo $fechaHasta; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary">Generar Reporte</button>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Resumen general -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon stat-icon-success">💰</div>
            <div class="stat-content">
                <h3><?php echo formatMoney($valorInventario); ?></h3>
                <p>Valor Total del Inventario</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon stat-icon-danger">📉</div>
            <div class="stat-content">
                <h3><?php echo formatMoney($totalMermas); ?></h3>
                <p>Total en Mermas</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon stat-icon-warning">⚠️</div>
            <div class="stat-content">
                <h3><?php echo count($stockBajo); ?></h3>
                <p>Productos con Stock Bajo</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon stat-icon-info">📊</div>
            <div class="stat-content">
                <h3><?php echo array_sum(array_column($resumenPorTipo, 'total_movimientos')); ?></h3>
                <p>Total de Movimientos</p>
            </div>
        </div>
    </div>
    
    <!-- Resumen por tipo de movimiento -->
    <div class="reporte-section">
        <h2>Resumen por Tipo de Movimiento</h2>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tipo</th>
                        <th>Total Movimientos</th>
                        <th>Cantidad Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($resumenPorTipo)): ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">No hay movimientos en este período</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($resumenPorTipo as $resumen): ?>
                            <tr>
                                <td>
                                    <span class="badge badge-<?php echo strpos($resumen['tipo'], 'entrada') !== false ? 'success' : 'warning'; ?>">
                                        <?php echo TIPOS_MOVIMIENTO[$resumen['tipo']] ?? $resumen['tipo']; ?>
                                    </span>
                                </td>
                                <td><?php echo number_format($resumen['total_movimientos']); ?></td>
                                <td><?php echo number_format($resumen['cantidad_total'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Productos más consumidos -->
    <div class="reporte-section">
        <h2>Top 10 Productos Más Consumidos</h2>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Producto</th>
                        <th>Cantidad Consumida</th>
                        <th>Número de Movimientos</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($productosMasConsumidos)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">No hay datos de consumo</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($productosMasConsumidos as $index => $producto): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                <td>
                                    <?php echo number_format($producto['cantidad_consumida'], 2); ?> 
                                    <?php echo htmlspecialchars($producto['unidad_medida']); ?>
                                </td>
                                <td><?php echo number_format($producto['num_movimientos']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Detalle de mermas -->
    <div class="reporte-section">
        <h2>Detalle de Mermas</h2>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Costo Unitario</th>
                        <th>Total</th>
                        <th>Motivo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($mermas)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">No hay mermas registradas</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($mermas as $merma): ?>
                            <tr>
                                <td><?php echo formatDateTime($merma['fecha']); ?></td>
                                <td><?php echo htmlspecialchars($merma['producto_nombre']); ?></td>
                                <td class="text-danger">
                                    <?php echo number_format(abs($merma['cantidad']), 2); ?>
                                    <?php echo htmlspecialchars($merma['unidad_medida']); ?>
                                </td>
                                <td><?php echo formatMoney($merma['costo_unitario']); ?></td>
                                <td class="text-danger">
                                    <?php echo formatMoney(abs($merma['cantidad']) * $merma['costo_unitario']); ?>
                                </td>
                                <td><?php echo htmlspecialchars($merma['motivo']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/views/footer.php'; ?>

