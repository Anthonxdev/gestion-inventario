<?php
require '../../config/database.php'; // Conexión a la base de datos

// Obtener productos con stock actual menor o igual al stock mínimo
$stmt = $pdo->query("
    SELECT p.*, c.nombre AS categoria_nombre 
    FROM productos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE p.stock_actual <= p.stock_minimo
");
$productos_bajo_stock = $stmt->fetchAll();
?>

<h2>Productos con Bajo Inventario</h2>

<table border="1">
    <tr>
        <th>Código</th>
        <th>Nombre</th>
        <th>Categoría</th>
        <th>Stock Actual</th>
        <th>Stock Mínimo</th>
    </tr>
    <?php foreach($productos_bajo_stock as $p): ?>
    <tr>
        <td><?= $p['codigo'] ?></td>
        <td><?= $p['nombre'] ?></td>
        <td><?= $p['categoria_nombre'] ?></td>
        <td><?= $p['stock_actual'] ?></td>
        <td><?= $p['stock_minimo'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

