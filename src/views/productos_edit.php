<?php
require '../../config/database.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Producto no encontrado");
}

// Obtener datos del producto
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch();
if (!$producto) die("Producto no existe");
?>

<h2>Editar Producto</h2>
<form method="POST" action="../controllers/productos_edit_controller.php?id=<?= $id ?>">
    Código: <input type="text" name="codigo" value="<?= $producto['codigo'] ?>" required><br>
    Nombre: <input type="text" name="nombre" value="<?= $producto['nombre'] ?>" required><br>
    Categoría:
    <select name="categoria_id" required>
        <?php
        $stmt2 = $pdo->query("SELECT * FROM categorias");
        while ($row = $stmt2->fetch()) {
            $selected = $row['id'] == $producto['categoria_id'] ? 'selected' : '';
            echo "<option value='{$row['id']}' $selected>{$row['nombre']}</option>";
        }
        ?>
    </select><br>
    Precio: <input type="number" name="precio" step="0.01" value="<?= $producto['precio'] ?>" required><br>
    Stock mínimo: <input type="number" name="stock_minimo" value="<?= $producto['stock_minimo'] ?>"><br>
    <button type="submit">Actualizar</button>
</form>
