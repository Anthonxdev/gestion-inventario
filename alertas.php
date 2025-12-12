<?php
/**
 * Gestión de alertas del sistema
 */

require_once __DIR__ . '/config/config.php';
requireLogin();

if (!hasPermission('alertas')) {
    die('No tiene permisos para acceder a esta sección');
}

$alertaModel = new Alerta();

$mensaje = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    if ($accion === 'marcar_leida') {
        $id = (int)$_POST['id'];
        $alertaModel->marcarLeida($id);
        $mensaje = 'Alerta marcada como leída';
    } elseif ($accion === 'marcar_todas_leidas') {
        $alertaModel->marcarTodasLeidas();
        $mensaje = 'Todas las alertas marcadas como leídas';
    }
}

// Obtener alertas
$filtro = $_GET['filtro'] ?? 'no_leidas';

if ($filtro === 'todas') {
    $alertas = $alertaModel->getAll([], 'created_at DESC');
} else {
    $alertas = $alertaModel->getNoLeidas(100);
}

// Agregar información del producto
foreach ($alertas as &$alerta) {
    if (!isset($alerta['producto_nombre'])) {
        $productoModel = new Producto();
        $producto = $productoModel->getById($alerta['producto_id']);
        $alerta['producto_nombre'] = $producto['nombre'] ?? 'Desconocido';
    }
}

$pageTitle = 'Alertas';
$headerActions = '<button class="btn btn-secondary" onclick="marcarTodasLeidas()">Marcar todas como leídas</button>';
include __DIR__ . '/views/header.php';
?>

<?php if ($mensaje): ?>
    <div class="alert alert-success"><?php echo $mensaje; ?></div>
<?php endif; ?>

<div class="filters">
    <a href="?filtro=no_leidas" class="btn <?php echo $filtro === 'no_leidas' ? 'btn-primary' : ''; ?>">
        No Leídas (<?php echo $alertaModel->contarNoLeidas(); ?>)
    </a>
    <a href="?filtro=todas" class="btn <?php echo $filtro === 'todas' ? 'btn-primary' : ''; ?>">
        Todas
    </a>
</div>

<div class="alertas-container">
    <?php if (empty($alertas)): ?>
        <div class="alert alert-info">No hay alertas</div>
    <?php else: ?>
        <?php foreach ($alertas as $alerta): ?>
            <div class="alerta-card alerta-<?php echo $alerta['tipo']; ?> <?php echo $alerta['leida'] ? 'leida' : ''; ?>">
                <div class="alerta-header">
                    <span class="alerta-tipo-badge">
                        <?php 
                        $iconos = [
                            'stock_bajo' => '⚠️',
                            'stock_agotado' => '❌',
                            'producto_caducado' => '🗑️',
                            'producto_por_caducar' => '📅'
                        ];
                        echo $iconos[$alerta['tipo']] ?? '🔔';
                        ?>
                        <?php echo ucfirst(str_replace('_', ' ', $alerta['tipo'])); ?>
                    </span>
                    <span class="alerta-fecha"><?php echo formatDateTime($alerta['created_at']); ?></span>
                </div>
                
                <div class="alerta-body">
                    <p class="alerta-mensaje"><?php echo htmlspecialchars($alerta['mensaje']); ?></p>
                    <p class="alerta-producto">
                        Producto: <strong><?php echo htmlspecialchars($alerta['producto_nombre']); ?></strong>
                    </p>
                </div>
                
                <?php if (!$alerta['leida']): ?>
                    <div class="alerta-footer">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="accion" value="marcar_leida">
                            <input type="hidden" name="id" value="<?php echo $alerta['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-secondary">Marcar como leída</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php 
$extraScripts = '
<script>
function marcarTodasLeidas() {
    if (!confirm("¿Marcar todas las alertas como leídas?")) return;
    
    const form = document.createElement("form");
    form.method = "POST";
    form.innerHTML = `<input type="hidden" name="accion" value="marcar_todas_leidas">`;
    document.body.appendChild(form);
    form.submit();
}
</script>
';

include __DIR__ . '/views/footer.php'; 
?>

