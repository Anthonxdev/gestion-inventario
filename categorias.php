<?php
/**
 * Gestión de categorías (solo administrador)
 */

require_once __DIR__ . '/config/config.php';
requireLogin();

if ($_SESSION['rol'] !== 'administrador') {
    die('Solo administradores pueden acceder a esta sección');
}

$categoriaModel = new Categoria();

$mensaje = '';
$error = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    if ($accion === 'crear' || $accion === 'editar') {
        $nombre = sanitize($_POST['nombre'] ?? '');
        $descripcion = sanitize($_POST['descripcion'] ?? '');
        
        if (empty($nombre)) {
            $error = 'El nombre es obligatorio';
        } else {
            $data = [
                'nombre' => $nombre,
                'descripcion' => $descripcion
            ];
            
            try {
                if ($accion === 'crear') {
                    $categoriaModel->create($data);
                    $mensaje = 'Categoría creada exitosamente';
                } else {
                    $id = (int)$_POST['id'];
                    $categoriaModel->update($id, $data);
                    $mensaje = 'Categoría actualizada exitosamente';
                }
            } catch (Exception $e) {
                $error = 'Error: ' . $e->getMessage();
            }
        }
    } elseif ($accion === 'eliminar') {
        $id = (int)$_POST['id'];
        try {
            $categoriaModel->delete($id);
            $mensaje = 'Categoría eliminada exitosamente';
        } catch (Exception $e) {
            $error = 'Error al eliminar: ' . $e->getMessage();
        }
    }
}

$categorias = $categoriaModel->getAll([], 'nombre ASC');

$pageTitle = 'Categorías';
$headerActions = '<button class="btn btn-primary" onclick="abrirModal()">+ Nueva Categoría</button>';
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
                <th>Descripción</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categorias as $cat): ?>
                <tr>
                    <td><?php echo htmlspecialchars($cat['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($cat['descripcion'] ?? ''); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $cat['activo'] ? 'success' : 'danger'; ?>">
                            <?php echo $cat['activo'] ? 'Activa' : 'Inactiva'; ?>
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-secondary" onclick="editar(<?php echo $cat['id']; ?>)">
                            Editar
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="eliminar(<?php echo $cat['id']; ?>)">
                            Eliminar
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div id="modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitulo">Nueva Categoría</h2>
            <button class="modal-close" onclick="cerrarModal()">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="accion" id="accion" value="crear">
            <input type="hidden" name="id" id="categoria_id">
            
            <div class="form-group">
                <label for="nombre">Nombre *</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3"></textarea>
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
const categorias = ' . json_encode($categorias) . ';

function abrirModal() {
    document.getElementById("modal").style.display = "flex";
    document.querySelector("form").reset();
    document.getElementById("accion").value = "crear";
    document.getElementById("modalTitulo").textContent = "Nueva Categoría";
}

function cerrarModal() {
    document.getElementById("modal").style.display = "none";
}

function editar(id) {
    const cat = categorias.find(c => c.id == id);
    if (!cat) return;
    
    document.getElementById("modal").style.display = "flex";
    document.getElementById("accion").value = "editar";
    document.getElementById("categoria_id").value = cat.id;
    document.getElementById("modalTitulo").textContent = "Editar Categoría";
    document.getElementById("nombre").value = cat.nombre;
    document.getElementById("descripcion").value = cat.descripcion || "";
}

function eliminar(id) {
    if (!confirm("¿Eliminar esta categoría?")) return;
    const form = document.createElement("form");
    form.method = "POST";
    form.innerHTML = `<input type="hidden" name="accion" value="eliminar"><input type="hidden" name="id" value="${id}">`;
    document.body.appendChild(form);
    form.submit();
}
</script>
';
include __DIR__ . '/views/footer.php'; 
?>

