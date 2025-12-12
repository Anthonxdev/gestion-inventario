<?php
/**
 * Gestión de proveedores (solo administrador)
 */

require_once __DIR__ . '/config/config.php';
requireLogin();

if ($_SESSION['rol'] !== 'administrador') {
    die('Solo administradores pueden acceder a esta sección');
}

$proveedorModel = new Proveedor();

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    if ($accion === 'crear' || $accion === 'editar') {
        $nombre = sanitize($_POST['nombre'] ?? '');
        $contacto = sanitize($_POST['contacto'] ?? '');
        $telefono = sanitize($_POST['telefono'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $direccion = sanitize($_POST['direccion'] ?? '');
        
        if (empty($nombre)) {
            $error = 'El nombre es obligatorio';
        } else {
            $data = compact('nombre', 'contacto', 'telefono', 'email', 'direccion');
            
            try {
                if ($accion === 'crear') {
                    $proveedorModel->create($data);
                    $mensaje = 'Proveedor creado exitosamente';
                } else {
                    $proveedorModel->update((int)$_POST['id'], $data);
                    $mensaje = 'Proveedor actualizado exitosamente';
                }
            } catch (Exception $e) {
                $error = 'Error: ' . $e->getMessage();
            }
        }
    } elseif ($accion === 'eliminar') {
        try {
            $proveedorModel->delete((int)$_POST['id']);
            $mensaje = 'Proveedor eliminado exitosamente';
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}

$proveedores = $proveedorModel->getAll([], 'nombre ASC');

$pageTitle = 'Proveedores';
$headerActions = '<button class="btn btn-primary" onclick="abrirModal()">+ Nuevo Proveedor</button>';
include __DIR__ . '/views/header.php';
?>

<?php if ($mensaje): ?>
    <div class="alert alert-success"><?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Contacto</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($proveedores as $prov): ?>
                <tr>
                    <td><?php echo htmlspecialchars($prov['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($prov['contacto'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($prov['telefono'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($prov['email'] ?? ''); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $prov['activo'] ? 'success' : 'danger'; ?>">
                            <?php echo $prov['activo'] ? 'Activo' : 'Inactivo'; ?>
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-secondary" onclick="editar(<?php echo $prov['id']; ?>)">Editar</button>
                        <button class="btn btn-sm btn-danger" onclick="eliminar(<?php echo $prov['id']; ?>)">Eliminar</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div id="modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitulo">Nuevo Proveedor</h2>
            <button class="modal-close" onclick="cerrarModal()">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="accion" id="accion" value="crear">
            <input type="hidden" name="id" id="proveedor_id">
            
            <div class="form-group">
                <label>Nombre *</label>
                <input type="text" name="nombre" id="nombre" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Contacto</label>
                    <input type="text" name="contacto" id="contacto">
                </div>
                <div class="form-group">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" id="telefono">
                </div>
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="email">
            </div>
            
            <div class="form-group">
                <label>Dirección</label>
                <textarea name="direccion" id="direccion" rows="2"></textarea>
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
const proveedores = ' . json_encode($proveedores) . ';
function abrirModal() {
    document.getElementById("modal").style.display = "flex";
    document.querySelector("form").reset();
    document.getElementById("accion").value = "crear";
}
function cerrarModal() { document.getElementById("modal").style.display = "none"; }
function editar(id) {
    const p = proveedores.find(x => x.id == id);
    if (!p) return;
    document.getElementById("modal").style.display = "flex";
    document.getElementById("accion").value = "editar";
    document.getElementById("proveedor_id").value = p.id;
    document.getElementById("nombre").value = p.nombre;
    document.getElementById("contacto").value = p.contacto || "";
    document.getElementById("telefono").value = p.telefono || "";
    document.getElementById("email").value = p.email || "";
    document.getElementById("direccion").value = p.direccion || "";
}
function eliminar(id) {
    if (!confirm("¿Eliminar?")) return;
    const f = document.createElement("form");
    f.method = "POST";
    f.innerHTML = `<input type="hidden" name="accion" value="eliminar"><input type="hidden" name="id" value="${id}">`;
    document.body.appendChild(f);
    f.submit();
}
</script>';
include __DIR__ . '/views/footer.php'; 
?>

