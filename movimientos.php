<?php
/**
 * Gestión de movimientos de inventario
 */

require_once __DIR__ . '/config/config.php';
requireLogin();

if (!hasPermission('movimientos')) {
    die('No tiene permisos para acceder a esta sección');
}

$movimientoModel = new Movimiento();
$productoModel = new Producto();

$mensaje = '';
$error = '';

// Procesar registro de movimiento
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = (int)($_POST['producto_id'] ?? 0);
    $tipo = sanitize($_POST['tipo'] ?? '');
    $cantidad = (float)($_POST['cantidad'] ?? 0);
    $costo_unitario = (float)($_POST['costo_unitario'] ?? 0);
    $motivo = sanitize($_POST['motivo'] ?? '');
    
    if ($producto_id <= 0 || empty($tipo) || $cantidad <= 0 || empty($motivo)) {
        $error = 'Por favor, complete todos los campos obligatorios';
    } else {
        try {
            $data = [
                'producto_id' => $producto_id,
                'tipo' => $tipo,
                'cantidad' => $cantidad,
                'costo_unitario' => $costo_unitario,
                'motivo' => $motivo,
                'usuario_id' => $_SESSION['usuario_id'],
                'platillo_id' => null
            ];
            
            $movimientoModel->registrar($data);
            $mensaje = 'Movimiento registrado exitosamente';
            
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}

// Obtener filtros
$filtros = [];
if (!empty($_GET['producto_id'])) {
    $filtros['producto_id'] = (int)$_GET['producto_id'];
}
if (!empty($_GET['tipo'])) {
    $filtros['tipo'] = $_GET['tipo'];
}
if (!empty($_GET['fecha_desde'])) {
    $filtros['fecha_desde'] = $_GET['fecha_desde'];
}
if (!empty($_GET['fecha_hasta'])) {
    $filtros['fecha_hasta'] = $_GET['fecha_hasta'];
}

// Obtener movimientos
$movimientos = $movimientoModel->getAllWithRelations($filtros, 100);

// Obtener productos para el formulario
$productos = $productoModel->getAllWithRelations(true);

$pageTitle = 'Movimientos de Inventario';
$headerActions = '<button class="btn btn-primary" onclick="abrirModal()">+ Registrar Movimiento</button>';
include __DIR__ . '/views/header.php';
?>

<?php if ($mensaje): ?>
    <div class="alert alert-success"><?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<!-- Filtros -->
<div class="filters-panel">
    <form method="GET" class="filters-form">
        <div class="form-row">
            <div class="form-group">
                <label for="filtro_producto">Producto</label>
                <select id="filtro_producto" name="producto_id">
                    <option value="">Todos</option>
                    <?php foreach ($productos as $prod): ?>
                        <option value="<?php echo $prod['id']; ?>" 
                            <?php echo ($filtros['producto_id'] ?? '') == $prod['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($prod['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="filtro_tipo">Tipo</label>
                <select id="filtro_tipo" name="tipo">
                    <option value="">Todos</option>
                    <?php foreach (TIPOS_MOVIMIENTO as $key => $value): ?>
                        <option value="<?php echo $key; ?>" 
                            <?php echo ($filtros['tipo'] ?? '') == $key ? 'selected' : ''; ?>>
                            <?php echo $value; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="fecha_desde">Desde</label>
                <input type="date" id="fecha_desde" name="fecha_desde" 
                    value="<?php echo $filtros['fecha_desde'] ?? ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="fecha_hasta">Hasta</label>
                <input type="date" id="fecha_hasta" name="fecha_hasta" 
                    value="<?php echo $filtros['fecha_hasta'] ?? ''; ?>">
            </div>
            
            <div class="form-group">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-secondary">Filtrar</button>
                <a href="movimientos.php" class="btn btn-secondary">Limpiar</a>
            </div>
        </div>
    </form>
</div>

<!-- Tabla de movimientos -->
<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Producto</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Costo Unit.</th>
                <th>Total</th>
                <th>Motivo</th>
                <th>Usuario</th>
                <th>Platillo</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($movimientos)): ?>
                <tr>
                    <td colspan="9" class="text-center text-muted">No hay movimientos registrados</td>
                </tr>
            <?php else: ?>
                <?php foreach ($movimientos as $mov): ?>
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
                        <td><?php echo formatMoney($mov['costo_unitario']); ?></td>
                        <td><?php echo formatMoney(abs($mov['cantidad']) * $mov['costo_unitario']); ?></td>
                        <td><?php echo htmlspecialchars($mov['motivo']); ?></td>
                        <td><?php echo htmlspecialchars($mov['usuario_nombre']); ?></td>
                        <td><?php echo htmlspecialchars($mov['platillo_nombre'] ?? '-'); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal para registrar movimiento -->
<div id="modalMovimiento" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Registrar Movimiento</h2>
            <button class="modal-close" onclick="cerrarModal()">&times;</button>
        </div>
        <form method="POST" id="formMovimiento">
            <div class="form-group">
                <label for="producto_id">Producto *</label>
                <select id="producto_id" name="producto_id" required onchange="actualizarStockActual()">
                    <option value="">Seleccione un producto...</option>
                    <?php foreach ($productos as $prod): ?>
                        <option value="<?php echo $prod['id']; ?>"
                            data-stock="<?php echo $prod['stock_disponible'] ?? 0; ?>"
                            data-unidad="<?php echo htmlspecialchars($prod['unidad_medida']); ?>"
                            data-costo="<?php echo $prod['costo_unitario']; ?>">
                            <?php echo htmlspecialchars($prod['nombre']); ?>
                            (Stock: <?php echo number_format($prod['stock_disponible'] ?? 0, 2); ?>
                            <?php echo htmlspecialchars($prod['unidad_medida']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <small id="stockActual" class="form-help"></small>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="tipo">Tipo de Movimiento *</label>
                    <select id="tipo" name="tipo" required>
                        <option value="">Seleccione...</option>
                        <optgroup label="Entradas">
                            <option value="entrada_compra">Compra</option>
                            <option value="entrada_devolucion">Devolución</option>
                        </optgroup>
                        <optgroup label="Salidas">
                            <option value="salida_consumo">Consumo en cocina</option>
                            <option value="salida_merma">Merma</option>
                            <option value="salida_ajuste">Ajuste de inventario</option>
                        </optgroup>
                    </select>
                </div>

                <div class="form-group">
                    <label for="cantidad">Cantidad *</label>
                    <input type="number" id="cantidad" name="cantidad" step="0.01" min="0.01" required>
                </div>
            </div>

            <div class="form-group">
                <label for="costo_unitario">Costo Unitario</label>
                <input type="number" id="costo_unitario" name="costo_unitario" step="0.01" min="0" value="0">
            </div>

            <div class="form-group">
                <label for="motivo">Motivo *</label>
                <textarea id="motivo" name="motivo" rows="3" required></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="cerrarModal()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Registrar</button>
            </div>
        </form>
    </div>
</div>

<?php
$extraScripts = '
<script>
function abrirModal() {
    document.getElementById("modalMovimiento").style.display = "flex";
    document.getElementById("formMovimiento").reset();
}

function cerrarModal() {
    document.getElementById("modalMovimiento").style.display = "none";
}

function actualizarStockActual() {
    const select = document.getElementById("producto_id");
    const option = select.options[select.selectedIndex];
    const stockActual = document.getElementById("stockActual");
    const costoInput = document.getElementById("costo_unitario");

    if (option.value) {
        const stock = option.getAttribute("data-stock");
        const unidad = option.getAttribute("data-unidad");
        const costo = option.getAttribute("data-costo");

        stockActual.textContent = `Stock actual: ${parseFloat(stock).toFixed(2)} ${unidad}`;
        costoInput.value = costo;
    } else {
        stockActual.textContent = "";
        costoInput.value = "0";
    }
}

window.onclick = function(event) {
    const modal = document.getElementById("modalMovimiento");
    if (event.target == modal) {
        cerrarModal();
    }
}
</script>
';

include __DIR__ . '/views/footer.php';
?>

