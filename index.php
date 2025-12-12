<?php
/**
 * Dashboard principal
 */

require_once __DIR__ . '/config/config.php';
requireLogin();

// Instanciar modelos
$productoModel = new Producto();
$alertaModel = new Alerta();
$movimientoModel = new Movimiento();

// Obtener datos del dashboard
$stockBajo = $productoModel->getStockBajo();
$porCaducar = $productoModel->getPorCaducar(7);
$alertasNoLeidas = $alertaModel->getNoLeidas(10);
$valorInventario = $productoModel->getValorTotal();

// Movimientos recientes
$movimientosRecientes = $movimientoModel->getAllWithRelations([], 10);

// Estadísticas rápidas
$totalAlertas = $alertaModel->contarNoLeidas();

$pageTitle = 'Dashboard';
include __DIR__ . '/views/header.php';
?>

<div class="dashboard">
    <!-- Tarjetas de resumen -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon stat-icon-warning">⚠️</div>
            <div class="stat-content">
                <h3><?php echo count($stockBajo); ?></h3>
                <p>Productos con stock bajo</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon stat-icon-danger">📅</div>
            <div class="stat-content">
                <h3><?php echo count($porCaducar); ?></h3>
                <p>Productos por caducar</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon stat-icon-info">🔔</div>
            <div class="stat-content">
                <h3><?php echo $totalAlertas; ?></h3>
                <p>Alertas pendientes</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon stat-icon-success">💰</div>
            <div class="stat-content">
                <h3><?php echo formatMoney($valorInventario); ?></h3>
                <p>Valor del inventario</p>
            </div>
        </div>
    </div>
    
    <!-- Contenido principal -->
    <div class="dashboard-grid">
        <!-- Alertas recientes -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>Alertas Recientes</h2>
                <a href="alertas.php" class="btn btn-sm">Ver todas</a>
            </div>
            
            <div class="alerts-list">
                <?php if (empty($alertasNoLeidas)): ?>
                    <p class="text-muted">No hay alertas pendientes</p>
                <?php else: ?>
                    <?php foreach ($alertasNoLeidas as $alerta): ?>
                        <div class="alert-item alert-<?php echo $alerta['tipo']; ?>">
                            <span class="alert-type"><?php echo ucfirst(str_replace('_', ' ', $alerta['tipo'])); ?></span>
                            <p><?php echo htmlspecialchars($alerta['mensaje']); ?></p>
                            <small><?php echo formatDateTime($alerta['created_at']); ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Productos con stock bajo -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>Stock Bajo</h2>
                <a href="productos.php?filtro=stock_bajo" class="btn btn-sm">Ver todos</a>
            </div>
            
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Stock</th>
                            <th>Mínimo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($stockBajo)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">No hay productos con stock bajo</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach (array_slice($stockBajo, 0, 5) as $producto): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                    <td class="text-danger">
                                        <?php echo number_format($producto['stock_disponible'], 2); ?> 
                                        <?php echo htmlspecialchars($producto['unidad_medida']); ?>
                                    </td>
                                    <td>
                                        <?php echo number_format($producto['stock_minimo'], 2); ?> 
                                        <?php echo htmlspecialchars($producto['unidad_medida']); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Movimientos recientes -->
        <div class="dashboard-section full-width">
            <div class="section-header">
                <h2>Movimientos Recientes</h2>
                <a href="movimientos.php" class="btn btn-sm">Ver todos</a>
            </div>
            
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Producto</th>
                            <th>Tipo</th>
                            <th>Cantidad</th>
                            <th>Usuario</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movimientosRecientes as $mov): ?>
                            <tr>
                                <td><?php echo formatDateTime($mov['fecha']); ?></td>
                                <td><?php echo htmlspecialchars($mov['producto_nombre']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo strpos($mov['tipo'], 'entrada') !== false ? 'success' : 'warning'; ?>">
                                        <?php echo TIPOS_MOVIMIENTO[$mov['tipo']] ?? $mov['tipo']; ?>
                                    </span>
                                </td>
                                <td class="<?php echo $mov['cantidad'] > 0 ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo $mov['cantidad'] > 0 ? '+' : ''; ?>
                                    <?php echo number_format($mov['cantidad'], 2); ?> 
                                    <?php echo htmlspecialchars($mov['unidad_medida']); ?>
                                </td>
                                <td><?php echo htmlspecialchars($mov['usuario_nombre']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/views/footer.php'; ?>

