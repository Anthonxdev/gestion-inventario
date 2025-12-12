<?php
/**
 * Gestión de productos
 */

require_once __DIR__ . '/config/config.php';
requireLogin();

if (!hasPermission('productos')) {
    die('No tiene permisos para acceder a esta sección');
}

$productoModel = new Producto();
$categoriaModel = new Categoria();
$proveedorModel = new Proveedor();

$mensaje = '';
$error = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    if ($accion === 'crear' || $accion === 'editar') {
        // Validar datos
        $nombre = sanitize($_POST['nombre'] ?? '');
        $categoria_id = (int)($_POST['categoria_id'] ?? 0);
        $unidad_medida = sanitize($_POST['unidad_medida'] ?? '');
        $stock_minimo = (float)($_POST['stock_minimo'] ?? 0);
        $costo_unitario = (float)($_POST['costo_unitario'] ?? 0);
        $proveedor_id = !empty($_POST['proveedor_id']) ? (int)$_POST['proveedor_id'] : null;
        $fecha_caducidad = !empty($_POST['fecha_caducidad']) ? $_POST['fecha_caducidad'] : null;
        
        if (empty($nombre) || $categoria_id <= 0 || empty($unidad_medida)) {
            $error = 'Por favor, complete todos los campos obligatorios';
        } else {
            $data = [
                'nombre' => $nombre,
                'categoria_id' => $categoria_id,
                'unidad_medida' => $unidad_medida,
                'stock_minimo' => $stock_minimo,
                'costo_unitario' => $costo_unitario,
                'proveedor_id' => $proveedor_id,
                'fecha_caducidad' => $fecha_caducidad
            ];
            
            try {
                if ($accion === 'crear') {
                    $productoModel->create($data);
                    $mensaje = 'Producto creado exitosamente';
                } else {
                    $id = (int)$_POST['id'];
                    $productoModel->update($id, $data);
                    $mensaje = 'Producto actualizado exitosamente';
                }
            } catch (Exception $e) {
                $error = 'Error: ' . $e->getMessage();
            }
        }
    } elseif ($accion === 'eliminar') {
        $id = (int)$_POST['id'];
        try {
            $productoModel->delete($id);
            $mensaje = 'Producto eliminado exitosamente';
        } catch (Exception $e) {
            $error = 'Error al eliminar: ' . $e->getMessage();
        }
    }
}

// Obtener productos
$filtro = $_GET['filtro'] ?? 'todos';
if ($filtro === 'stock_bajo') {
    $productos = $productoModel->getStockBajo();
} else {
    $productos = $productoModel->getAllWithRelations(true);
}

// Obtener categorías y proveedores para formularios
$categorias = $categoriaModel->getActivas();
$proveedores = $proveedorModel->getActivos();

$pageTitle = 'Productos';
$headerActions = '<button class="btn btn-primary" onclick="abrirModal()">+ Nuevo Producto</button>';
include __DIR__ . '/views/header.php';
?>

<?php if ($mensaje): ?>
    <div class="alert alert-success"><?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="filters">
    <a href="?filtro=todos" class="btn <?php echo $filtro === 'todos' ? 'btn-primary' : ''; ?>">
        Todos
    </a>
    <a href="?filtro=stock_bajo" class="btn <?php echo $filtro === 'stock_bajo' ? 'btn-primary' : ''; ?>">
        Stock Bajo
    </a>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Stock Actual</th>
                <th>Stock Mínimo</th>
                <th>Unidad</th>
                <th>Costo</th>
                <th>Proveedor</th>
                <th>Caducidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($productos)): ?>
                <tr>
                    <td colspan="9" class="text-center text-muted">No hay productos registrados</td>
                </tr>
            <?php else: ?>
                <?php foreach ($productos as $producto): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($producto['categoria_nombre'] ?? ''); ?></td>
                        <td class="<?php echo ($producto['stock_disponible'] ?? 0) <= $producto['stock_minimo'] ? 'text-danger' : ''; ?>">
                            <?php echo number_format($producto['stock_disponible'] ?? 0, 2); ?>
                        </td>
                        <td><?php echo number_format($producto['stock_minimo'], 2); ?></td>
                        <td><?php echo htmlspecialchars($producto['unidad_medida']); ?></td>
                        <td><?php echo formatMoney($producto['costo_unitario']); ?></td>
                        <td><?php echo htmlspecialchars($producto['proveedor_nombre'] ?? '-'); ?></td>
                        <td><?php echo $producto['fecha_caducidad'] ? formatDate($producto['fecha_caducidad']) : '-'; ?></td>
                        <td>
                            <button class="btn btn-sm btn-secondary" onclick="editarProducto(<?php echo $producto['id']; ?>)">
                                Editar
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarProducto(<?php echo $producto['id']; ?>)">
                                Eliminar
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal para crear/editar producto -->
<div id="modalProducto" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitulo">Nuevo Producto</h2>
            <button class="modal-close" onclick="cerrarModal()">&times;</button>
        </div>
        <form method="POST" id="formProducto">
            <input type="hidden" name="accion" id="accion" value="crear">
            <input type="hidden" name="id" id="producto_id">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="nombre">Nombre *</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>

                <div class="form-group">
                    <label for="categoria_id">Categoría *</label>
                    <select id="categoria_id" name="categoria_id" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>">
                                <?php echo htmlspecialchars($cat['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="unidad_medida">Unidad de Medida *</label>
                    <select id="unidad_medida" name="unidad_medida" required>
                        <option value="">Seleccione...</option>
                        <?php foreach (UNIDADES_MEDIDA as $key => $value): ?>
                            <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="stock_minimo">Stock Mínimo *</label>
                    <input type="number" id="stock_minimo" name="stock_minimo" step="0.01" min="0" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="costo_unitario">Costo Unitario *</label>
                    <input type="number" id="costo_unitario" name="costo_unitario" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <label for="proveedor_id">Proveedor</label>
                    <select id="proveedor_id" name="proveedor_id">
                        <option value="">Seleccione...</option>
                        <?php foreach ($proveedores as $prov): ?>
                            <option value="<?php echo $prov['id']; ?>">
                                <?php echo htmlspecialchars($prov['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="fecha_caducidad">Fecha de Caducidad</label>
                <input type="date" id="fecha_caducidad" name="fecha_caducidad">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="cerrarModal()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php
$extraScripts = '
<script>
const productos = ' . json_encode($productos) . ';

function abrirModal() {
    document.getElementById("modalProducto").style.display = "flex";
    document.getElementById("formProducto").reset();
    document.getElementById("accion").value = "crear";
    document.getElementById("modalTitulo").textContent = "Nuevo Producto";
}

function cerrarModal() {
    document.getElementById("modalProducto").style.display = "none";
}

function editarProducto(id) {
    const producto = productos.find(p => p.id == id);
    if (!producto) return;

    document.getElementById("modalProducto").style.display = "flex";
    document.getElementById("accion").value = "editar";
    document.getElementById("producto_id").value = producto.id;
    document.getElementById("modalTitulo").textContent = "Editar Producto";

    document.getElementById("nombre").value = producto.nombre;
    document.getElementById("categoria_id").value = producto.categoria_id;
    document.getElementById("unidad_medida").value = producto.unidad_medida;
    document.getElementById("stock_minimo").value = producto.stock_minimo;
    document.getElementById("costo_unitario").value = producto.costo_unitario;
    document.getElementById("proveedor_id").value = producto.proveedor_id || "";
    document.getElementById("fecha_caducidad").value = producto.fecha_caducidad || "";
}

function eliminarProducto(id) {
    if (!confirm("¿Está seguro de eliminar este producto?")) return;

    const form = document.createElement("form");
    form.method = "POST";
    form.innerHTML = `
        <input type="hidden" name="accion" value="eliminar">
        <input type="hidden" name="id" value="${id}">
    `;
    document.body.appendChild(form);
    form.submit();
}

// Cerrar modal al hacer clic fuera
window.onclick = function(event) {
    const modal = document.getElementById("modalProducto");
    if (event.target == modal) {
        cerrarModal();
    }
}
</script>
';

include __DIR__ . '/views/footer.php';
?>

