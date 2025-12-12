<?php
require '../../config/database.php'; // conexión a la base de datos

// Procesar el formulario al enviarlo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    if ($nombre != '') {
        $stmt = $pdo->prepare("INSERT INTO categorias (nombre) VALUES (?)");
        $stmt->execute([$nombre]);
        $mensaje = "Categoría '$nombre' agregada correctamente.";
    } else {
        $mensaje = "El nombre de la categoría no puede estar vacío.";
    }
}
?>

<h2>Agregar Categoría</h2>

<?php if (!empty($mensaje)) : ?>
    <p style="color:green;"><?= $mensaje ?></p>
<?php endif; ?>

<form method="POST" action="">
    Nombre de la categoría: <input type="text" name="nombre" required>
    <button type="submit">Agregar</button>
</form>

<p><a href="../../index.php">Volver al inicio</a></p>

