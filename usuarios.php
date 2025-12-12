<?php
/**
 * Gestión de usuarios (solo administrador)
 */

require_once __DIR__ . '/config/config.php';
requireLogin();

if ($_SESSION['rol'] !== 'administrador') {
    die('Solo administradores pueden acceder a esta sección');
}

$usuarioModel = new Usuario();

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    if ($accion === 'crear' || $accion === 'editar') {
        $nombre = sanitize($_POST['nombre'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $rol = sanitize($_POST['rol'] ?? '');
        
        if (empty($nombre) || empty($email) || empty($rol)) {
            $error = 'Complete todos los campos obligatorios';
        } elseif ($accion === 'crear' && empty($password)) {
            $error = 'La contraseña es obligatoria para nuevos usuarios';
        } else {
            // Verificar email único
            $id = $accion === 'editar' ? (int)$_POST['id'] : null;
            if ($usuarioModel->emailExists($email, $id)) {
                $error = 'El email ya está registrado';
            } else {
                $data = compact('nombre', 'email', 'rol');
                if (!empty($password)) {
                    $data['password'] = $password;
                }
                
                try {
                    if ($accion === 'crear') {
                        $usuarioModel->create($data);
                        $mensaje = 'Usuario creado exitosamente';
                    } else {
                        $usuarioModel->update($id, $data);
                        $mensaje = 'Usuario actualizado exitosamente';
                    }
                } catch (Exception $e) {
                    $error = 'Error: ' . $e->getMessage();
                }
            }
        }
    } elseif ($accion === 'eliminar') {
        $id = (int)$_POST['id'];
        if ($id === $_SESSION['usuario_id']) {
            $error = 'No puede eliminar su propio usuario';
        } else {
            try {
                $usuarioModel->delete($id);
                $mensaje = 'Usuario eliminado exitosamente';
            } catch (Exception $e) {
                $error = 'Error: ' . $e->getMessage();
            }
        }
    }
}

$usuarios = $usuarioModel->getAll([], 'nombre ASC');

$pageTitle = 'Usuarios';
$headerActions = '<button class="btn btn-primary" onclick="abrirModal()">+ Nuevo Usuario</button>';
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
                <th>Email</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Fecha Registro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td>
                        <span class="badge badge-info">
                            <?php echo ROLES[$user['rol']] ?? $user['rol']; ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-<?php echo $user['activo'] ? 'success' : 'danger'; ?>">
                            <?php echo $user['activo'] ? 'Activo' : 'Inactivo'; ?>
                        </span>
                    </td>
                    <td><?php echo formatDate($user['created_at']); ?></td>
                    <td>
                        <button class="btn btn-sm btn-secondary" onclick="editar(<?php echo $user['id']; ?>)">
                            Editar
                        </button>
                        <?php if ($user['id'] !== $_SESSION['usuario_id']): ?>
                            <button class="btn btn-sm btn-danger" onclick="eliminar(<?php echo $user['id']; ?>)">
                                Eliminar
                            </button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div id="modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitulo">Nuevo Usuario</h2>
            <button class="modal-close" onclick="cerrarModal()">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="accion" id="accion" value="crear">
            <input type="hidden" name="id" id="usuario_id">
            
            <div class="form-group">
                <label>Nombre *</label>
                <input type="text" name="nombre" id="nombre" required>
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" id="email" required>
            </div>
            
            <div class="form-group">
                <label>Contraseña <span id="passwordLabel">*</span></label>
                <input type="password" name="password" id="password">
                <small class="form-help">Dejar en blanco para mantener la actual (solo al editar)</small>
            </div>
            
            <div class="form-group">
                <label>Rol *</label>
                <select name="rol" id="rol" required>
                    <option value="">Seleccione...</option>
                    <?php foreach (ROLES as $key => $value): ?>
                        <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                    <?php endforeach; ?>
                </select>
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
const usuarios = ' . json_encode($usuarios) . ';

function abrirModal() {
    document.getElementById("modal").style.display = "flex";
    document.querySelector("form").reset();
    document.getElementById("accion").value = "crear";
    document.getElementById("modalTitulo").textContent = "Nuevo Usuario";
    document.getElementById("password").required = true;
    document.getElementById("passwordLabel").textContent = "*";
}

function cerrarModal() {
    document.getElementById("modal").style.display = "none";
}

function editar(id) {
    const user = usuarios.find(u => u.id == id);
    if (!user) return;
    
    document.getElementById("modal").style.display = "flex";
    document.getElementById("accion").value = "editar";
    document.getElementById("usuario_id").value = user.id;
    document.getElementById("modalTitulo").textContent = "Editar Usuario";
    document.getElementById("nombre").value = user.nombre;
    document.getElementById("email").value = user.email;
    document.getElementById("rol").value = user.rol;
    document.getElementById("password").required = false;
    document.getElementById("password").value = "";
    document.getElementById("passwordLabel").textContent = "";
}

function eliminar(id) {
    if (!confirm("¿Eliminar este usuario?")) return;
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

