<?php
/**
 * Gestión de platillos y ventas
 */

require_once __DIR__ . '/config/config.php';
requireLogin();

if (!hasPermission('platillos') && !hasPermission('vender')) {
    die('No tiene permisos para acceder a esta sección');
}

$platilloModel = new Platillo();
$productoModel = new Producto();

$mensaje = '';
$error = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    if ($accion === 'crear' || $accion === 'editar') {
        $nombre = sanitize($_POST['nombre'] ?? '');
        $descripcion = sanitize($_POST['descripcion'] ?? '');
        $precio_venta = (float)($_POST['precio_venta'] ?? 0);
        $porciones = (int)($_POST['porciones'] ?? 1);
        
        if (empty($nombre) || $precio_venta <= 0) {
            $error = 'Por favor, complete todos los campos obligatorios';
        } else {
            $data = [
                'nombre' => $nombre,
                'descripcion' => $descripcion,
                'precio_venta' => $precio_venta,
                'porciones' => $porciones
            ];
            
            try {
                if ($accion === 'crear') {
                    $platilloModel->create($data);
                    $mensaje = 'Platillo creado exitosamente';
                } else {
                    $id = (int)$_POST['id'];
                    $platilloModel->update($id, $data);
                    $mensaje = 'Platillo actualizado exitosamente';
                }
            } catch (Exception $e) {
                $error = 'Error: ' . $e->getMessage();
            }
        }
    } elseif ($accion === 'eliminar') {
        $id = (int)$_POST['id'];
        try {
            $platilloModel->delete($id);
            $mensaje = 'Platillo eliminado exitosamente';
        } catch (Exception $e) {
            $error = 'Error al eliminar: ' . $e->getMessage();
        }
    } elseif ($accion === 'agregar_ingrediente') {
        $platillo_id = (int)$_POST['platillo_id'];
        $producto_id = (int)$_POST['producto_id'];
        $cantidad = (float)$_POST['cantidad'];
        $unidad = sanitize($_POST['unidad']);
        
        try {
            $platilloModel->agregarIngrediente($platillo_id, $producto_id, $cantidad, $unidad);
            $mensaje = 'Ingrediente agregado exitosamente';
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    } elseif ($accion === 'eliminar_ingrediente') {
        $platillo_id = (int)$_POST['platillo_id'];
        $producto_id = (int)$_POST['producto_id'];
        
        try {
            $platilloModel->eliminarIngrediente($platillo_id, $producto_id);
            $mensaje = 'Ingrediente eliminado exitosamente';
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    } elseif ($accion === 'vender') {
        $platillo_id = (int)$_POST['platillo_id'];
        $porciones = (int)$_POST['porciones'];
        
        try {
            $platilloModel->vender($platillo_id, $porciones, $_SESSION['usuario_id']);
            $mensaje = "Venta registrada exitosamente. Se descontaron los ingredientes del inventario.";
        } catch (Exception $e) {
            $error = 'Error al vender: ' . $e->getMessage();
        }
    }
}

// Obtener platillos
$platillos = $platilloModel->getActivos();

// Obtener productos para ingredientes
$productos = $productoModel->getAllWithRelations(true);

$pageTitle = 'Platillos';
$headerActions = hasPermission('platillos') ? '<button class="btn btn-primary" onclick="abrirModalPlatillo()">+ Nuevo Platillo</button>' : '';
include __DIR__ . '/views/header.php';
?>

<?php if ($mensaje): ?>
    <div class="alert alert-success"><?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="platillos-grid">
    <?php if (empty($platillos)): ?>
        <p class="text-muted">No hay platillos registrados</p>
    <?php else: ?>
        <?php foreach ($platillos as $platillo): ?>
            <div class="platillo-card">
                <div class="platillo-header">
                    <h3><?php echo htmlspecialchars($platillo['nombre']); ?></h3>
                    <span class="platillo-precio"><?php echo formatMoney($platillo['precio_venta']); ?></span>
                </div>
                
                <p class="platillo-descripcion">
                    <?php echo htmlspecialchars($platillo['descripcion'] ?? 'Sin descripción'); ?>
                </p>
                
                <p class="platillo-porciones">
                    Porciones: <?php echo $platillo['porciones']; ?>
                </p>
                
                <div class="platillo-actions">
                    <button class="btn btn-sm btn-primary" onclick="verReceta(<?php echo $platillo['id']; ?>)">
                        Ver Receta
                    </button>
                    
                    <?php if (hasPermission('vender') || hasPermission('platillos')): ?>
                        <button class="btn btn-sm btn-success" onclick="venderPlatillo(<?php echo $platillo['id']; ?>)">
                            Vender
                        </button>
                    <?php endif; ?>
                    
                    <?php if (hasPermission('platillos')): ?>
                        <button class="btn btn-sm btn-secondary" onclick="editarPlatillo(<?php echo $platillo['id']; ?>)">
                            Editar
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="eliminarPlatillo(<?php echo $platillo['id']; ?>)">
                            Eliminar
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Modal para crear/editar platillo -->
<div id="modalPlatillo" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTituloPlatillo">Nuevo Platillo</h2>
            <button class="modal-close" onclick="cerrarModalPlatillo()">&times;</button>
        </div>
        <form method="POST" id="formPlatillo">
            <input type="hidden" name="accion" id="accionPlatillo" value="crear">
            <input type="hidden" name="id" id="platillo_id">

            <div class="form-group">
                <label for="nombre_platillo">Nombre *</label>
                <input type="text" id="nombre_platillo" name="nombre" required>
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3"></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="precio_venta">Precio de Venta *</label>
                    <input type="number" id="precio_venta" name="precio_venta" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <label for="porciones">Porciones *</label>
                    <input type="number" id="porciones" name="porciones" min="1" value="1" required>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="cerrarModalPlatillo()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal para ver/editar receta -->
<div id="modalReceta" class="modal">
    <div class="modal-content modal-large">
        <div class="modal-header">
            <h2 id="modalTituloReceta">Receta</h2>
            <button class="modal-close" onclick="cerrarModalReceta()">&times;</button>
        </div>

        <div id="contenidoReceta">
            <!-- Se carga dinámicamente -->
        </div>
    </div>
</div>

<!-- Modal para vender platillo -->
<div id="modalVenta" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Vender Platillo</h2>
            <button class="modal-close" onclick="cerrarModalVenta()">&times;</button>
        </div>
        <form method="POST" id="formVenta">
            <input type="hidden" name="accion" value="vender">
            <input type="hidden" name="platillo_id" id="venta_platillo_id">

            <div id="infoVenta"></div>

            <div class="form-group">
                <label for="venta_porciones">Cantidad de Porciones *</label>
                <input type="number" id="venta_porciones" name="porciones" min="1" value="1" required>
            </div>

            <div id="verificacionStock"></div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="cerrarModalVenta()">Cancelar</button>
                <button type="submit" class="btn btn-success" id="btnConfirmarVenta">Confirmar Venta</button>
            </div>
        </form>
    </div>
</div>

<?php
$extraScripts = '
<script>
const platillos = ' . json_encode($platillos) . ';
const productos = ' . json_encode($productos) . ';

function abrirModalPlatillo() {
    document.getElementById("modalPlatillo").style.display = "flex";
    document.getElementById("formPlatillo").reset();
    document.getElementById("accionPlatillo").value = "crear";
    document.getElementById("modalTituloPlatillo").textContent = "Nuevo Platillo";
}

function cerrarModalPlatillo() {
    document.getElementById("modalPlatillo").style.display = "none";
}

function editarPlatillo(id) {
    const platillo = platillos.find(p => p.id == id);
    if (!platillo) return;

    document.getElementById("modalPlatillo").style.display = "flex";
    document.getElementById("accionPlatillo").value = "editar";
    document.getElementById("platillo_id").value = platillo.id;
    document.getElementById("modalTituloPlatillo").textContent = "Editar Platillo";

    document.getElementById("nombre_platillo").value = platillo.nombre;
    document.getElementById("descripcion").value = platillo.descripcion || "";
    document.getElementById("precio_venta").value = platillo.precio_venta;
    document.getElementById("porciones").value = platillo.porciones;
}

function eliminarPlatillo(id) {
    if (!confirm("¿Está seguro de eliminar este platillo?")) return;

    const form = document.createElement("form");
    form.method = "POST";
    form.innerHTML = `
        <input type="hidden" name="accion" value="eliminar">
        <input type="hidden" name="id" value="${id}">
    `;
    document.body.appendChild(form);
    form.submit();
}

function verReceta(id) {
    fetch("api/get_receta.php?id=" + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarReceta(data.platillo);
            } else {
                alert("Error al cargar la receta");
            }
        });
}

function mostrarReceta(platillo) {
    const modal = document.getElementById("modalReceta");
    const contenido = document.getElementById("contenidoReceta");

    let html = `
        <h3>${platillo.nombre}</h3>
        <p>${platillo.descripcion || ""}</p>

        <h4>Ingredientes</h4>
    `;

    if (platillo.ingredientes && platillo.ingredientes.length > 0) {
        html += `<table class="table">
            <thead>
                <tr>
                    <th>Ingrediente</th>
                    <th>Cantidad</th>
                    <th>Stock Disponible</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>`;

        platillo.ingredientes.forEach(ing => {
            html += `<tr>
                <td>${ing.producto_nombre}</td>
                <td>${parseFloat(ing.cantidad_necesaria).toFixed(2)} ${ing.unidad}</td>
                <td>${parseFloat(ing.stock_disponible || 0).toFixed(2)} ${ing.unidad_medida}</td>
                <td>
                    <button class="btn btn-sm btn-danger" onclick="eliminarIngrediente(${platillo.id}, ${ing.producto_id})">
                        Eliminar
                    </button>
                </td>
            </tr>`;
        });

        html += `</tbody></table>`;
    } else {
        html += `<p class="text-muted">No hay ingredientes en esta receta</p>`;
    }

    html += `
        <h4>Agregar Ingrediente</h4>
        <form method="POST" class="form-inline">
            <input type="hidden" name="accion" value="agregar_ingrediente">
            <input type="hidden" name="platillo_id" value="${platillo.id}">

            <select name="producto_id" required class="form-control">
                <option value="">Seleccione producto...</option>`;

    productos.forEach(prod => {
        html += `<option value="${prod.id}">${prod.nombre}</option>`;
    });

    html += `</select>
            <input type="number" name="cantidad" step="0.01" min="0.01" placeholder="Cantidad" required class="form-control">
            <input type="text" name="unidad" placeholder="Unidad" required class="form-control">
            <button type="submit" class="btn btn-primary">Agregar</button>
        </form>
    `;

    contenido.innerHTML = html;
    modal.style.display = "flex";
}

function cerrarModalReceta() {
    document.getElementById("modalReceta").style.display = "none";
}

function eliminarIngrediente(platilloId, productoId) {
    if (!confirm("¿Eliminar este ingrediente?")) return;

    const form = document.createElement("form");
    form.method = "POST";
    form.innerHTML = `
        <input type="hidden" name="accion" value="eliminar_ingrediente">
        <input type="hidden" name="platillo_id" value="${platilloId}">
        <input type="hidden" name="producto_id" value="${productoId}">
    `;
    document.body.appendChild(form);
    form.submit();
}

function venderPlatillo(id) {
    fetch("api/verificar_stock_platillo.php?id=" + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarModalVenta(data.platillo, data.verificacion);
            } else {
                alert("Error al verificar stock");
            }
        });
}

function mostrarModalVenta(platillo, verificacion) {
    document.getElementById("venta_platillo_id").value = platillo.id;

    let html = `<h3>${platillo.nombre}</h3>
                <p>Precio: ${formatMoney(platillo.precio_venta)}</p>`;

    document.getElementById("infoVenta").innerHTML = html;

    actualizarVerificacionStock(verificacion);

    document.getElementById("modalVenta").style.display = "flex";

    // Actualizar verificación al cambiar porciones
    document.getElementById("venta_porciones").addEventListener("input", function() {
        const porciones = parseInt(this.value) || 1;
        fetch(`api/verificar_stock_platillo.php?id=${platillo.id}&porciones=${porciones}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    actualizarVerificacionStock(data.verificacion);
                }
            });
    });
}

function actualizarVerificacionStock(verificacion) {
    const div = document.getElementById("verificacionStock");
    const btn = document.getElementById("btnConfirmarVenta");

    if (verificacion.disponible) {
        div.innerHTML = `<div class="alert alert-success">✓ Stock suficiente para preparar este platillo</div>`;
        btn.disabled = false;
    } else {
        let html = `<div class="alert alert-error">
            <strong>Stock insuficiente:</strong><ul>`;

        verificacion.faltantes.forEach(f => {
            html += `<li>${f.producto}: Requiere ${f.requerido.toFixed(2)} ${f.unidad},
                     disponible ${f.disponible.toFixed(2)} ${f.unidad}</li>`;
        });

        html += `</ul></div>`;
        div.innerHTML = html;
        btn.disabled = true;
    }
}

function cerrarModalVenta() {
    document.getElementById("modalVenta").style.display = "none";
}

function formatMoney(amount) {
    return "$" + parseFloat(amount).toFixed(2).replace(/\\d(?=(\\d{3})+\\.)/g, "$&,");
}

window.onclick = function(event) {
    if (event.target.classList.contains("modal")) {
        event.target.style.display = "none";
    }
}
</script>
';

include __DIR__ . '/views/footer.php';
?>

