<?php
require '../../config/database.php';

// Obtener categorías para el SELECT
$stmt = $pdo->query("SELECT * FROM categorias ORDER BY nombre ASC");
$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre'] ?? '';
    $categoria_id = $_POST['categoria_id'] ?? '';
    $cantidad = $_POST['cantidad'] ?? 0;
    $precio = $_POST['precio'] ?? 0;

    if ($nombre != '' && $categoria_id != '') {

        $sql = "INSERT INTO productos (nombre, categoria_id, cantidad, precio) 
                VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $categoria_id, $cantidad, $precio]);

        $mensaje = "Producto '$nombre' registrado correctamente.";
    } else {
        $mensaje = "Todos los campos son obligatorios.";
    }
}
?>

<h2>Registrar Producto</h2>

<?php if (!empty($mensaje)) : ?>
    <p style="color:green;"><?= $mensaje ?></p>
<?php endif; ?>

<form method="POST" action="">
    <label>Nombre del producto:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Categoría:</label><br>
    <select name="categoria_id" required>
        <option value="">Sele

